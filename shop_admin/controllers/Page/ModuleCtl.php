<?php if (!defined('ROOT_PATH')) exit('No Permission');
class Page_ModuleCtl extends AdminController
{
    /**
     * 页面模块-用户获取最终的广告首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 页面模块-用户获取最终的广告管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->setMet(s('module_id'));
        
        $this->render('manage');
    }
    
    public function editImage()
    {
        $this->render('manage');
    }
    
    
    public function editItem()
    {
        $this->render('manage');
    }
}
