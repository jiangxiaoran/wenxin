<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
class Zero_Plugin_Log implements Zero_Plugin_Interface
{
	static public $logActionModel;

	public function __construct()
	{
		Zero_Plugin_Manager::getInstance()->register('log', $this, 'addLog');
		Zero_Plugin_Manager::getInstance()->register('sys_test_str', $this, 'test8');
		Zero_Plugin_Manager::getInstance()->registerFilter('sys_test_str', $this, 'test3', 1024);
	}

	static public function desc()
	{
		return 'this is a log plugin! 开启日志,则会记录登录用户的操作记录,但会轻微加重系统负担.';
	}

	static public function isBuildIn()
	{
		return false;
	}

	static public function isAllowDisabled()
	{
		return true;
	}

	public function test8($data = array())
	{
		$data[] = 8;
		return $data;
	}

	public function test3($data = array())
	{
		$data[] = 8;
		return $data;
	}

	public function addLog()
	{
		return;
	}
}

?>
