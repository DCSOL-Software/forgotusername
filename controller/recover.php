<?php
/**
 * @copyright MikeFairbanks
 * @license GPL-2.0-only
 */
namespace dcsol\forgotusername\controller;

class recover
{
	private $helper, $template, $language, $config, $request, $user, $db, $root, $ext, $prefix, $log, $manager;

	public function __construct($helper, $template, $language, $config, $request, $user, $db, $root, $ext, $prefix, $log, $manager)
	{
		$this->helper = $helper;
		$this->template = $template;
		$this->language = $language;
		$this->config = $config;
		$this->request = $request;
		$this->user = $user;
		$this->db = $db;
		$this->root = $root;
		$this->ext = $ext;
		$this->prefix = $prefix;
		$this->log = $log;
		$this->manager = $manager;
	}

	/** Execute a query without exposing database errors to visitors. */
	private function query($sql)
	{
		$this->db->sql_return_on_error(true);
		try
		{
			return $this->db->sql_query($sql);
		}
		finally
		{
			$this->db->sql_return_on_error(false);
		}
	}

	private function report($operation)
	{
		error_log('dcsol/forgotusername: ' . $operation);
		$this->db->sql_return_on_error(true);
		try
		{
			$this->log->add('critical', ANONYMOUS, '', 'LOG_FU_FAILURE', false, [$operation]);
		}
		finally
		{
			$this->db->sql_return_on_error(false);
		}
	}

	/** Reserve a unique slot; the primary key arbitrates concurrent requests. */
	private function reserve($key, $seconds, $slots, $now)
	{
		$table = $this->prefix . 'fu_limits';
		$buckets = [];
		for ($i = 0; $i < $slots; $i++)
		{
			$buckets[] = hash_hmac('sha256', $key . ':' . $i, $this->config['fu_secret']);
		}
		$result = $this->query('SELECT bucket FROM ' . $table . ' WHERE ' . $this->db->sql_in_set('bucket', $buckets));
		if ($result === false)
		{
			$this->report('rate-limit lookup failed');
			return false;
		}
		$occupied = [];
		while ($row = $this->db->sql_fetchrow($result))
		{
			$occupied[$row['bucket']] = true;
		}
		$this->db->sql_freeresult($result);
		foreach ($buckets as $bucket)
		{
			if (isset($occupied[$bucket]))
			{
				continue;
			}
			$result = $this->query('INSERT INTO ' . $table . ' ' . $this->db->sql_build_array('INSERT', ['bucket' => $bucket, 'expires' => $now + $seconds]));
			if ($result !== false)
			{
				return true;
			}
			$check = $this->query('SELECT bucket FROM ' . $table . " WHERE bucket = '" . $this->db->sql_escape($bucket) . "'");
			if ($check === false)
			{
				$this->report('rate-limit verification failed');
				return false;
			}
			$exists = $this->db->sql_fetchrow($check);
			$this->db->sql_freeresult($check);
			if (!$exists)
			{
				$this->report('rate-limit reservation failed');
				return false;
			}
		}
		return false;
	}

	public function recover()
	{
		$this->language->add_lang('recover', 'dcsol/forgotusername');
		if (!$this->config['email_enable'])
		{
			return $this->helper->message($this->language->lang('FU_DISABLED'));
		}
		add_form_key('dcsol_forgotusername');
		if ($this->request->is_set_post('submit'))
		{
			if (!check_form_key('dcsol_forgotusername'))
			{
				return $this->helper->message('FORM_INVALID');
			}
			$email = strtolower(trim(htmlspecialchars_decode($this->request->variable('email', ''), ENT_QUOTES)));
			if (strlen($email) <= 100 && filter_var($email, FILTER_VALIDATE_EMAIL))
			{
				$now = time();
				if (empty($this->config['fu_secret']))
				{
					$this->report('rate-limit secret missing');
				}
				else if ($this->query('DELETE FROM ' . $this->prefix . 'fu_limits WHERE expires <= ' . (int) $now) === false)
				{
					$this->report('rate-limit cleanup failed');
				}
				else if ($this->reserve('ip:' . $this->user->ip, 900, 5, $now)
					&& $this->reserve('email:' . $email, 900, 1, $now)
					&& $this->reserve('global', 3600, 100, $now))
				{
					$this->deliver($email);
				}
			}
			return $this->helper->message($this->language->lang('FU_SENT'));
		}
		$this->template->assign_vars([
			'U_FU_ACTION' => $this->helper->route('dcsol_forgotusername_recover'),
		]);
		return $this->helper->render('forgot_username.html', $this->language->lang('FU_TITLE'));
	}

	private function deliver($email)
	{
		$sql = 'SELECT username, user_email, user_lang FROM ' . $this->prefix . "users WHERE user_email = '" . $this->db->sql_escape($email) . "' AND " . $this->db->sql_in_set('user_type', [USER_NORMAL, USER_FOUNDER]) . ' ORDER BY user_id';
		$result = $this->query($sql);
		if ($result === false)
		{
			$this->report('account lookup failed');
			return;
		}
		$names = [];
		$address = '';
		$lang = 'en';
		while ($row = $this->db->sql_fetchrow($result))
		{
			if (!$names)
			{
				$address = $row['user_email'];
				$lang = basename($row['user_lang']);
			}
			$names[] = html_entity_decode($row['username'], ENT_QUOTES, 'UTF-8');
		}
		$this->db->sql_freeresult($result);
		if (!$names)
		{
			return;
		}
		$path = $this->manager->get_extension_path('dcsol/forgotusername') . 'language/';
		if (!is_file($path . $lang . '/email/dcsol_username_recovery.txt'))
		{
			$lang = 'en';
		}
		if (!class_exists('messenger'))
		{
			include($this->root . 'includes/functions_messenger.' . $this->ext);
		}
		$messenger = new \messenger(true);
		$messenger->template('dcsol_username_recovery', $lang, $path . $lang . '/email');
		$messenger->to($address);
		$messenger->anti_abuse_headers($this->config, $this->user);
		$messenger->assign_vars(['RECOVERED_USERNAMES' => implode("\n", $names), 'S_MULTIPLE_USERNAMES' => count($names) > 1]);
		if (!$messenger->send(NOTIFY_EMAIL))
		{
			$this->report('recovery email delivery failed');
		}
		else
		{
			$messenger->save_queue();
		}
	}
}
