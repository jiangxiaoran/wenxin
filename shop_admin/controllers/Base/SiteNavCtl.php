<?php if (!defined('ROOT_PATH')) exit('No Permission');
class Base_SiteNavCtl extends AdminController
{
    /**
     * 页面导航首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 页面导航管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }
}
