<?php if (!defined('ROOT_PATH')) exit('No Permission');
class Order_ReturnCtl extends AdminController
{
    /**
     * 退款退货-未发货退款，发货退货,卖家也可以决定不退货退款，买家申请退款不支持。卖家可以主动退款。首页
     *
     * @access public
     */
    public function index()
    {
        $data = $this->getUrl('Store_Config', 'get', null);

        $this->render('default', $data['data'], $data['msg'], $data['status']);
    }

    /**
     * 退款退货-未发货退款，发货退货,卖家也可以决定不退货退款，买家申请退款不支持。卖家可以主动退款。管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }


    /**
     * 退款退货详情
     *
     * @access public
     */
    public function detail()
    {
        $data = $this->getUrl('Store_Config', 'get', null);

        $this->render('default', $data['data'], $data['msg'], $data['status']);
    }


    /**
     * 退货单审核
     *
     * @access public
     */
    public function reviewManage()
    {
        $this->render('manage');
    }
    public function push()
    {
        $column_row = array();
        $order_id = s('order_id');
        if ($order_id!="undefined")
        {
            $column_row['order_id:LIKE'] =  '%' . $order_id . '%';
        }
        $return_id = s('return_id');
        if ($return_id!="undefined")
        {
            $column_row['return_id:LIKE'] =  '%' . $return_id . '%';
        }
        $return_state_id = s('return_state_id');
        if($return_state_id!="undefined"){

            $column_row['return_state_id'] =  $return_state_id;
        }
        if($start_datetime = s('start_datetime')){
            $column_row['return_add_time:>='] = $start_datetime;
        }

        if($end_datetime = s('end_datetime')){
            $column_row['return_add_time:<='] = $end_datetime;
        }
        $data=Order_ReturnModel::getInstance()->getAll($column_row);
           
        $filename = "Refund export";
        header("Content-type: application/vnd.ms-excel; charset=utf-8");
        header("Content-Disposition: attachment; filename=$filename.xls");
        

        $this->render('default', $data, $data['msg'], $data['status']);
    }


}
