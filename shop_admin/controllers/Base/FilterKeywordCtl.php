<?php if (!defined('ROOT_PATH')) exit('No Permission');
class Base_FilterKeywordCtl extends AdminController
{
    /**
     * 敏感词过滤-启用api首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 敏感词过滤-启用api管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }
}
