<?php

namespace dcsol\forgotusername\migrations;

class install extends \phpbb\db\migration\migration
{
	public static function depends_on()
	{
		return ['\\phpbb\\db\\migration\\data\\v330\\v330'];
	}

	public function update_schema()
	{
		return [
			'add_tables' => [
				$this->table_prefix . 'fu_limits' => [
					'COLUMNS' => [
						'bucket' => ['VCHAR:64', ''],
						'expires' => ['TIMESTAMP', 0]
					],
					'PRIMARY_KEY' => 'bucket',
					'KEYS' => [
						'expiry' => ['INDEX', 'expires']
					]
				]
			]
		];
	}

	public function revert_schema()
	{
		return [
			'drop_tables' => [
				$this->table_prefix . 'fu_limits'
			]
		];
	}
}
