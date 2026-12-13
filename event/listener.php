<?php

namespace dcsol\forgotusername\event;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class listener implements EventSubscriberInterface
{
	private $helper, $template, $language, $config;

	public function __construct($helper, $template, $language, $config)
	{
		$this->helper = $helper;
		$this->template = $template;
		$this->language = $language;
		$this->config = $config;
	}

	public static function getSubscribedEvents()
	{
		return [
			'core.page_header' => 'header',
			'core.user_setup' => 'setup'
		];
	}

	public function setup($event)
	{
		$lang = $event['lang_set_ext'];
		$lang[] = [
			'ext_name' => 'dcsol/forgotusername',
			'lang_set' => 'recover'
		];
		$event['lang_set_ext'] = $lang;
	}

	public function header($event)
	{
		$this->language->add_lang('recover', 'dcsol/forgotusername');

		if ($this->config['email_enable'])
		{
			$this->template->assign_var('U_FORGOT_USERNAME', $this->helper->route('dcsol_forgotusername_recover'));
		}
	}
}
