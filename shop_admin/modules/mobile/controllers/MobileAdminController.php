<?php if (!defined('ROOT_PATH')){exit('No Permission');}
/**
 * @author     Javi <javi@xunyou021.com>
 */
class MobileAdminController extends AdminController
{
    public function __construct(&$ctl, $met, $typ)
    {
        $this->key = Base_ConfigModel::getConfig('shop_app_key');;
        $this->url = Base_ConfigModel::getConfig('shop_app_url');
        $this->appId = Base_ConfigModel::getConfig('shop_app_id');
        
        parent::__construct($ctl, $met, $typ);
        
    
    }
    
}

?>