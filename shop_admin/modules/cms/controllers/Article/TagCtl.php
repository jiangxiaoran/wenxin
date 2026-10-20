<?php if (!defined('ROOT_PATH')) exit('No Permission');
class Article_TagCtl extends AdminController
{
    /**
     * 文章标签首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 文章标签管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

}
