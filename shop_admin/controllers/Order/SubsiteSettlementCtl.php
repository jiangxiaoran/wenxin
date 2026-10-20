<?php if (!defined('ROOT_PATH')) exit('No Permission');
class Order_SettlementCtl extends AdminController
{
    /**
     * 订单结算首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 订单结算管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

     /**
     * 订单结算管理界面
     * 
     * @access public
     */
    public function detail()
    {
        $this->render('default');
    }
}
