<?php if (!defined('ROOT_PATH')) exit('No Permission');
class Store_ExpenseCtl extends Zero_AppController
{
    /**
     * 店铺费用-先花费，统一结算首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 店铺费用-先花费，统一结算管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }
}
