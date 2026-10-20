<?php if (!defined('ROOT_PATH')) exit('No Permission');
class Order_SettlementCtl extends SellerAdminController
{

    /**
     * 结算单首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 结算单管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 结算单详情
     * 
     * @access public
     */
    public function detail()
    {
        $this->render('default');
    }

}
