<?php if (!defined('ROOT_PATH')) exit('No Permission');
class Wechat_KeywordCtl extends MobileAdminController
{
    /**
     * 微信魔法关键字首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 微信魔法关键字管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }
}
