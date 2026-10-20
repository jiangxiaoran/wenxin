<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Customer_BaseCtl extends InvoicingAdminController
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

    /**
     * 管理界面
     *
     * @access public
     */
    public function manageAddress()
    {
        $this->render('manage');
    }
    /**
     * 管理界面
     *
     * @access public
     */
    public function closeManage()
    {
        $this->render('manage');
    }

    /**
     * 管理界面
     *
     * @access public
     */
    public function verifyManage()
    {
        $this->render('manage');
    }
    public function details()
    {
        $this->render('manage');
    }
}
?>