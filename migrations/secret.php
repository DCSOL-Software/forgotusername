<?php
/**
 * @copyright MikeFairbanks
 * @license GPL-2.0-only
 */
namespace dcsol\forgotusername\migrations;

class secret extends \phpbb\db\migration\migration
{
	public static function depends_on()
	{
		return ['\\dcsol\\forgotusername\\migrations\\install'];
	}

	public function update_data()
	{
		return [['config.add', ['fu_secret', bin2hex(random_bytes(32))]]];
	}
}
