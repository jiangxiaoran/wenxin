<?php if (!defined('ROOT_PATH')){exit('No Permission');}
/**
 * @author     Javi <javi@xunyou021.com>
 */
class CateringAdminController extends AdminController
{
	public function __construct(&$ctl, $met, $typ)
	{
		
		//本地读取远程信息
		$this->key = Base_ConfigModel::getConfig('passport_app_key');
		$this->url = Base_ConfigModel::getConfig('passport_app_url');
		$this->appId =  Base_ConfigModel::getConfig('passport_app_id');

		parent::__construct($ctl, $met, $typ);
	}
    

}

?>