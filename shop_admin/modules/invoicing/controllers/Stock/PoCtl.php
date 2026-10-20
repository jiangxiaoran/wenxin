<?php if (!defined('ROOT_PATH')) exit('No Permission');

class Stock_PoCtl extends InvoicingAdminController
{

    /**
     * 采购订单首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 采购订单首页
     *
     * @access public
     */
    public function verify()
    {
        $this->render('default');
    }
    /**
     * 采购订单管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

}
