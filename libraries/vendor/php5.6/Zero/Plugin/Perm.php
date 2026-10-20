<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
class Zero_Plugin_Perm implements Zero_Plugin_Interface
{
	static public $noPermRow = array('Login', 'Api');
	public function __construct()
	{
		Zero_Plugin_Manager::getInstance()->register('perm', $this, 'checkPerm');
		Zero_Plugin_Manager::getInstance()->register('server_state', $this, 'checkServerState');
	}
	static public function setNoPermRow($role)
	{
		self::$noPermRow = $role;
	}
	static public function getNoPermRow()
	{
		return self::$noPermRow;
	}
	static public function desc()
	{
		return '<b>用户登录认证!</b>';
	}
	static public function isBuildIn()
	{
		return true;
	}
	static public function isAllowDisabled()
	{
		return false;
	}
    public function checkPerm()
    {
        if(Zero_Perm::checkUserPerm())
        {
            return true;
        }
        else
        {
            return false;
        }

    }

	public function outputError($data)
	{
	    $d = $data->getDataRows();
		$data = Zero_Data::encodeProtocolData($d);
		exit(jsonpCallback . '(' . $data . ')');

	}
}
?>