<?php if (!defined('ROOT_PATH')) exit('No Permission');
class Wechat_MenuCtl extends MobileAdminController
{
    /**
     * 微信菜单首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 微信菜单管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }
}
