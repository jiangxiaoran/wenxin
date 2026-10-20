<?php if (!defined('ROOT_PATH'))
{
	exit('No Permission');
}

/**
 * Api接口, 让App等调用
 *
 *
 * @category   Game
 * @package    User
 * @author     Javi <javi@xunyou021.com>
 * @copyright  Copyright (c) 2015, 讯有公司
 * @version    1.0
 * @todo
 */
class Api_Controller extends Zero_Api_Controller
{
	/**
	 * Constructor
	 *
	 * @param  string $ctl 控制器目录
	 * @param  string $met 控制器方法
	 * @param  string $typ 返回数据类型
	 * @access public
	 */
	public function __construct(&$ctl, $met, $typ)
	{
		//API PERM
		$this->key = Base_ConfigModel::getConfig('shop_app_key');
		
		parent::__construct($ctl, $met, $typ);
	}

	public function config()
    {
        die(Base_ConfigModel::getConfig('admin_logo'));
    }
}

?>