<?php if (!defined('ROOT_PATH')) exit('No Permission');
class Base_ProductExtensionCtl extends AdminController
{
    /**
     * 商品扩展属性首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 商品扩展属性管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }
}
