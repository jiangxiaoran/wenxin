<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
class Zero_Plugin_Lock implements Zero_Plugin_Interface
{
	private $lock;
	public function __construct()
	{
		Zero_Plugin_Manager::getInstance()->register('init', $this, 'startLock');
		Zero_Plugin_Manager::getInstance()->register('end', $this, 'endLock');
	}
	static public function desc($name = NULL)
	{
		return '<b>Lock插件的实现!</b>';
	}
	static public function isBuildIn()
	{
		return false;
	}
	static public function isAllowDisabled()
	{
		return true;
	}
	public function startLock($data = NULL)
	{
	    if(isset($_COOKIE['uid']))
        {
            $id = $_COOKIE['uid'];
            $name = sprintf('%s-%s-%s', $_REQUEST['ctl'], $_REQUEST['met'], $id);
            $path = DATA_PATH . DS . 'lock';
            $this->lock = Zero_Lock::create($name, $path);
            $flag = $this->lock->lock();
            return $flag;
        }
	}
	public function endLock($data = NULL)
	{
        Zero_Registry::set('licence_check', false);
		$flag = true;
		return $flag;
	}
}
?>