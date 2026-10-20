<?php if (!defined('ROOT_PATH')) exit('No Permission');
class Base_ProductUnitCtl extends AdminController
{        

    /**
     * 商品计量单位-提供修改新增类别功能 - 530首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 商品计量单位-提供修改新增类别功能 - 530管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }
}
