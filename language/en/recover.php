<?php

if (!defined('IN_PHPBB'))
{
	exit;
}

$lang = array_merge($lang ?? [], [
	'FU_LINK' => 'I forgot my username',
	'FU_TITLE' => 'Recover username',
	'FU_EXPLAIN' => 'Enter the email address associated with your account. Your username will be sent to that address.',
	'FU_SENT' => 'If eligible accounts are associated with the email address you entered, their usernames will be sent to that address. Please check your inbox and spam folder.',
	'LOG_FU_FAILURE' => 'Username recovery: %s',
	'FU_DISABLED' => 'Username recovery is currently unavailable. Please contact the board administrator.',
]);
