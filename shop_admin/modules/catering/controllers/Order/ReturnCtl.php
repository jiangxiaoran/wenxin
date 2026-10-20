<?php if (!defined('ROOT_PATH')) exit('No Permission');
class Order_ReturnCtl extends CateringAdminController
{
    /**
     * Constructor
     *
     * @param  string $ctl 控制器目录
     * @param  string $met 控制器方法
     * @param  string $typ 返回数据类型
     * @access public
     */
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);

        $this->orderReturnModel = Catering_Order_ReturnModel::getInstance();

        $this->model = $this->orderReturnModel;
    }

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
     * 列表数据
     *
     * @access public
     */
    public function lists()
    {
        $page = i('page', 1);
        $rows = i('rows', 500);
        $sort = grid_sort();
        $cond_row = array();
        if($return_id = s('return_id')){
            $cond_row['return_id'] = $return_id;
        }
        if($order_id = s('order_id')){
            $cond_row['order_id'] = $order_id;
        }
        if($store_name = s('store_name')){
            $storeIds = Catering_Store_BaseModel::getInstance()->findKey(['store_name:LIKE' => '%'.$store_name.'%']);
            $cond_row['store_id'] = $storeIds;
        }
        $data = $this->orderReturnModel->getReturnLists($cond_row,$sort,$page,$rows);
        $this->render('default', $data);
    }

    /**
     * 详情数据
     *
     * @access public
     */
    public function info()
    {
        $return_id = s('return_id');

        $data = $this->orderReturnModel->getReturnDetail( $return_id );

        $this->render('default', $data);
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
        $this->render('default');
    }



}
