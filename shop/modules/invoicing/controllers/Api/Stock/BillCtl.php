<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 商品出入库单据-所有商品变动控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-14, Javi
 * @request string $stock_bill_id 购货(退货)单id
 * @request string $stock_bill_number 购货(退货)编号
 * @request int $stock_bill_checked 是否审核  - 1:checked:已审核  0:non-checked:未审核
 * @request string $stock_bill_date 单据日期
 * @request int $stock_bill_modify_time 更新时间
 * @request int $stock_bill_time 创建时间
 * @request int $bill_type_id 业务类别purchase_type_id, sale_type_id(ENUM):1-入库;2-出库
 * @request int $stock_transport_type_id 库存类型(ENUM):4001-采购入库;
 * @request string $order_id 源单号码:一个订单一个出入库记录可以拆单
 */
class Api_Stock_BillCtl extends Api_Controller
{
    /* @var $stockBillModel Stock_BillModel */
    public $stockBillModel = null;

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

        //$this->stockBillModel = new Stock_BillModel();
        $this->stockBillModel = Stock_BillModel::getInstance();

        $this->model = $this->stockBillModel;
    }

    /**
     * 商品出入库单据-所有商品变动首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 商品出入库单据-所有商品变动管理界面
     *
     * @access public
     */
    public function manage()
    {

        $this->render('manage');
    }

    /**
     * 商品出入库单据-所有商品变动列表数据
     *
     * @access public
     */
    public function lists()
    {

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        //权限判断
        if ($bill_type_id = i('bill_type_id'))
        {
            $column_row['bill_type_id'] = $bill_type_id;
        }

        if ($warehouse_id = i('warehouse_id'))
        {
            $column_row['warehouse_id'] = $warehouse_id;
        }

        if($stock_transport_type_id = i('stock_transport_type_id'))
        {
            $column_row['stock_transport_type_id'] = $stock_transport_type_id;
        }

        // 按照商品ID查询
        if ($item_id = i('item_id'))
        {
            $column_row['item_id'] = $item_id;
        }


        /*
        $stock_bill_checked = i('stock_bill_checked');

        if($stock_bill_checked == 0)
        {
            $column_row['stock_bill_checked'] = 0;
        }

        if($stock_bill_checked == 1)
        {
            $column_row['stock_bill_checked'] = 1;
        }
       */

        $store_id = null;

        if (Zero_Api_Controller::getPlantformRole())
        {
            if ($store_id = i('store_id'))
            {
                $column_row['store_id'] = $store_id;
            }
        }
        else
        {
            $store_id = Zero_Perm::getStoreId();
            $column_row['store_id'] = $store_id;
        }
        
        $data = $this->stockBillModel->getLists($column_row, $sort, $page, $rows);
        
        $this->render('default', $data);
    }

    /**
     * 读取商品出入库单据-所有商品变动
     *
     * @access public
     */
    public function get()
    {
        $stock_bill_id = s('stock_bill_id'); //购货(退货)单id ","分割

//        $column_row['stock_bill_id'] = $stock_bill_id;

        $rows = $this->stockBillModel->getItem($stock_bill_id);


        $this->render('default', $rows);
    }

    /**
     * 商品出入库接口，订单出库接口mdu=seller&ctl=Order_Base&met=picking
     * 添加商品出入库单据-所有商品变动
     *
     * @access public
     */
    public function add()
    {
        $store_id = Zero_Perm::getStoreId();
        $data['bill']['stock_bill_date']         = get_date();//s('stock_bill_date')            ; // 单据日期
        $data['bill']['bill_type_id']            = i('bill_type_id')               ; // 业务类别purchase_type_id, sale_type_id(ENUM):1-入库;2-出库
        $data['bill']['stock_transport_type_id'] = i('stock_transport_type_id')    ;
        $data['bill']['warehouse_id']            = i('warehouse_id')               ;
        $data['bill']['store_id']                = $store_id         ;
        $data['bill']['employee_id']             = Zero_Perm::getUserId()          ;


        // 出入库没有订单ID
        $order_id                                = 0               ; // s('order_id')
        $data['bill']['order_id']                = $order_id;

        $data['bill']['stock_bill_amount'] = 0;

        if (!$data['bill']['bill_type_id'])
        {
            throw new Exception(__('错误的业务类别！'));
        }

        if (!$data['bill']['stock_transport_type_id'])
        {
            throw new Exception(__('错误的stock_transport_type_id！'));
        }

        //todo 订单信息验证。  $data['bill']['order_id']
        if ($order_id) {
            $Order_BaseModel = Order_BaseModel::getInstance();
            $order_data_row = $Order_BaseModel->getOne($order_id);
            if (Zero_Perm::checkDataRights( $data['bill']['store_id'], $order_data_row, 'store_id')) {
                if (!Order_BaseModel::ifPicking($order_data_row['order_state_id'])) {
                    throw new Exception(__('该状态不可进行出库审核！'));
                }
            } else {
                throw new Exception(__('没有操作权限！'));
            }
        }

        if (Store_ConfigModel::ifEnabledInvoicing($store_id) && !$data['bill']['warehouse_id'])
        {
            throw new Exception(__('请选择仓库！'));
        }

        $data['item'] = array();

        foreach (r('items') as $item)
        {
            if (isset($item['order_item_unit_price'])){
                $item['bill_item_subtotal'] = $item['order_item_unit_price'] * $item['bill_item_quantity'];
            }
            else
            {
                $item['bill_item_subtotal'] = 0;
            }


            if ($order_id){
                if (!isset($item['order_item_id'])){
                    throw new Exception(__('order_item_id is dismiss！'));
                }
            }
            $item_row = array(
                'item_id'      => $item['item_id'],
                'order_item_id' => @intval($item['order_item_id']),
                'bill_item_quantity' => $item['bill_item_quantity'],
                'bill_type_id' => $data['bill']['bill_type_id'],
                'stock_transport_type_id' => $data['bill']['stock_transport_type_id'],
                'warehouse_id' => $data['bill']['warehouse_id'],
                'store_id' => $data['bill']['store_id'],
                'bill_item_remark' => s('bill_item_remark'),
                'bill_item_subtotal'=> $item['bill_item_subtotal']
            );

            $data['bill']['stock_bill_amount'] += $item['bill_item_subtotal'];
            if ($item_row['bill_item_quantity'] > 0){
                $data['item'][] = $item_row;
            }
        }

        //判断出库是否为空
        if (!empty($data['item'])) {
            $this->stockBillModel->sql->startTransactionDb();

            //存入stock_bill
            if (!$order_id){
                $stock_bill_id = $this->stockBillModel->addBill($data, true);
            } else {
                $stock_bill_id = $this->stockBillModel->addOrderBill($data, true);
            }

            if ($stock_bill_id && $this->stockBillModel->sql->commitDb()) {
                $msg = __('操作成功');
                $status = 200;
            } else {
                $this->stockBillModel->sql->rollBackDb();

                $msg = __('操作失败');
                $status = 250;
            }

            $data['bill']['stock_bill_id'] = $stock_bill_id;

        } else {
            $msg = __('请选择出库商品');
            $status = 250;
        }
        $this->render('default', $data['bill'], $msg, $status);
    }

    /**
     * 删除商品出入库单据-所有商品变动
     *
     * @access public
     */
    public function remove()
    {
        $stock_bill_id = s('stock_bill_id'); //购货(退货)单id ","分割
//        $stock_bill_id_row = explode(',', $stock_bill_id_str);

        //权限判断
        $store_id = Zero_Perm::getStoreId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $row=$this->stockBillModel->getOne($stock_bill_id), 'store_id'))
        {
            $row = $this->stockBillModel->getOne($stock_bill_id);

            if(!$row['stock_bill_checked'])
            {
                $flag = $this->stockBillModel->removeItem($stock_bill_id);

                if ($flag !== false)
                {
                    $msg = __('操作成功');
                    $status = 200;
                }
                else
                {
                    $msg = __('操作失败');
                    $status = 250;
                }
            }
            else
            {
                $msg = __('操作失败');
                $status = 250;
            }

        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['stock_bill_id'][] = $stock_bill_id;

        $this->render('default', $data, $msg, $status);
    }


    /**
     * 修改商品出入库单据-所有商品变动
     *
     * @access public
     */
    public function edit()
    {
        $data['bill']['stock_bill_id']          = s('stock_bill_id')              ; // 购货(退货)单id
        $data['bill']['stock_bill_checked']     = i('stock_bill_checked')         ;
        $data['bill']['stock_bill_modify_time'] = date('Y-m-d H:i:s',time())      ; // 更新时间
        $data['bill']['stock_bill_time']        = s('stock_bill_time')            ;
        $data['bill']['warehouse_id']           = i('warehouse_id')               ;

        $data['bill']['stock_bill_remark']      = i('stock_bill_remark')          ;

        $stock_bill_id = $data['bill']['stock_bill_id'];


        if($data['bill']['stock_bill_checked'] && !$data['bill']['warehouse_id'])
        {
                throw new Exception(__('请选择入库仓！'));
        }

        if($data['bill']['stock_bill_checked'] && !$data['bill']['stock_bill_time'])
        {
            throw new Exception(__('请选择单据日期！'));
        }



        unset($data['stock_bill_id']);

        $data['item'] = array();

        foreach (r('items') as $item)
        {
            $item_row = array(
                'stock_bill_item_id' => $item['stock_bill_item_id'],
                'item_id' => $item['item_id'],
                'bill_item_quantity' => $item['bill_item_quantity'],
                'bill_item_unit_price' => $item['bill_item_unit_price'],
                'bill_item_subtotal' => $item['bill_item_subtotal'],
                'warehouse_id' => $data['bill']['warehouse_id'],
                'store_id' => $data['bill']['store_id'],
                'bill_item_remark' => s('bill_item_remark'),
            );

            $data['bill']['stock_bill_amount'] += $item['bill_item_subtotal'];
            $data['item'][] = $item_row;
        }

        $data_rs = $data;
//        权限判断
        $store_id = Zero_Perm::getStoreId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->stockBillModel->get($stock_bill_id), 'user_id'))
        {

            $row = $this->stockBillModel->getOne($stock_bill_id);

            if(!$row['stock_bill_checked'])
            {
                $this->stockBillModel->sql->startTransactionDb();

                $flag = $this->stockBillModel->editBill($stock_bill_id, $data);

                if ($flag && $this->stockBillModel->sql->commitDb())
                {
                    $msg = __('操作成功');
                    $status = 200;
                }
                else
                {
                    $this->stockBillModel->sql->rollBackDb();

                    $msg = __('操作失败');
                    $status = 250;
                }
            }
            else
            {
                $this->stockBillModel->sql->rollBackDb();

                $msg = __('操作失败');
                $status = 250;

            }

        } else {
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data_rs, $msg, $status);
    }

    

    public function show()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $row = array();

        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();
            $row['store_id'] = $store_id;
        }

        $data = $this->stockBillModel->getAddInfo($row);

        $this->render('default',$data);
    }


    public function purchase()
    {
        $this->render('default');
    }

    public function in()
    {
        $this->render('default');
    }

    public function storage()
    {

        $this->render('default');
    }

}