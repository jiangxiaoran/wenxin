<?php if (!defined('ROOT_PATH')) exit('No Permission');
class Wechat_TplmsgCtl extends MobileAdminController
{
    /**
     * 消息模板首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 消息模板管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }
}
