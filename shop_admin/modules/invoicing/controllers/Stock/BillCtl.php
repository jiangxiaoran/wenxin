<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Stock_BillCtl extends InvoicingAdminController
{
    /**
     * 首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');

    }

    public function in()
    {
        $this->render('default');
    }

    public function storage()
    {

        $this->render('manage');
    }

}
?>