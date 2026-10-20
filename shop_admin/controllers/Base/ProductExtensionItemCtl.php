<?php if (!defined('ROOT_PATH')) exit('No Permission');
class Base_ProductExtensionItemCtl extends AdminController
{
    /**
     * 商品扩展属性值首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 商品扩展属性值管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }
}
