<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Stock_BillItemCtl extends InvoicingAdminController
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

    public function detail()
    {


        $data = $this->getUrl('Warehouse_Base', 'lists');

        $this->render('default', $data['data'], $data['msg'], $data['status']);

    }
}
?>