<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 出入库单据item控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-15, Javi
 * @request string $stock_bill_item_id id
 * @request string $stock_bill_id 订单Id
 * @request int $product_id 产品ID
 * @request string $product_name 商品名称
 * @request string $item_id 货品id
 * @request string $item_name 商品名称
 * @request int $bill_item_quantity 商品数量
 * @request float $bill_item_unit_price 单价
 * @request int $unit_type_id 单位id
 * @request int $warehouse_item_quantity 库存量
 */
class Api_Stock_BillItemCtl extends Api_Controller
{
    /* @var $stockBillItemModel Stock_BillItemModel */
    public $stockBillItemModel = null;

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

        //$this->stockBillItemModel = new Stock_BillItemModel();
        $this->stockBillItemModel = Stock_BillItemModel::getInstance();

        $this->model = $this->stockBillItemModel;
    }

    /**
     * 出入库单据item首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 出入库单据item管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 出入库单据item列表数据
     *
     * @access public
     */
    public function lists()
    {

        $item_id = i('item_id');
        $warehouse_id = i('warehouse_id');
        
        $column_row = array();
        
        if($item_id)
        {
            $column_row['item_id'] = $item_id;
        }
        
        if($warehouse_id)
        {
            $column_row['warehouse_id'] = $warehouse_id;
        }
        
        if($stock_bill_id = s('stock_bill_id'))
        {
            $column_row['stock_bill_id'] = $stock_bill_id;
        }
        
        if($stock_transport_type_id = i('stock_transport_type_id'))
        {
            $column_row['stock_transport_type_id'] = $stock_transport_type_id;
        }
        
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();
        
            $column_row['store_id'] = $store_id;
        
        }

        $data = $this->stockBillItemModel->getLists($column_row);
        
        $this->render('default', $data);
    }

    /**
     * 读取出入库单据item
     *
     * @access public
     */
    public function get()
    {
        $stock_bill_item_id_str = s('stock_bill_item_id'); //id ","分割
        $stock_bill_item_id_row = explode(',', $stock_bill_item_id_str);

        $rows = $this->stockBillItemModel->get($stock_bill_item_id_row);

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $user_id = Zero_Perm::getUserId();

            if (!Zero_Perm::checkDataRights($user_id, $rows, 'user_id'))
            {
                $rows = array();
            }
        }


        $this->render('default', $rows);
    }

    /**
     * 添加出入库单据item
     *
     * @access public
     */
    public function add()
    {
        $data['stock_bill_item_id']     = s('stock_bill_item_id')         ; // id
        $data['stock_bill_id']          = s('stock_bill_id')              ; // 订单Id
        $data['product_id']             = i('product_id')                 ; // 产品ID
        $data['product_name']           = s('product_name')               ; // 商品名称
        $data['item_id']                = s('item_id')                    ; // 货品id
        $data['item_name']              = s('item_name')                  ; // 商品名称
        $data['bill_item_quantity']     = i('bill_item_quantity')         ; // 商品数量
        $data['bill_item_unit_price']   = f('bill_item_unit_price')       ; // 单价
        $data['unit_type_id']           = i('unit_type_id')               ; // 单位id
        $data['warehouse_item_quantity'] = i('warehouse_item_quantity')    ; // 库存量

        unset($data['stock_bill_item_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $data['user_id'] = $user_id;

        $stock_bill_item_id = $this->stockBillItemModel->add($data, true);

        if ($stock_bill_item_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['stock_bill_item_id'] = $stock_bill_item_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除出入库单据item
     *
     * @access public
     */
    public function remove()
    {
        $stock_bill_item_id_str = s('stock_bill_item_id'); //id ","分割
        $stock_bill_item_id_row = explode(',', $stock_bill_item_id_str);

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->stockBillItemModel->get($stock_bill_item_id_row), 'user_id'))
        {
            $flag = $this->stockBillItemModel->remove($stock_bill_item_id_row);

//            if ($flag !== false)
//            {
//                $msg = __('操作成功');
//                $status = 200;
//            }
//            else
//            {
//                $msg = __('操作失败');
//                $status = 250;
//            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['stock_bill_item_id'] = $stock_bill_item_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改出入库单据item
     *
     * @access public
     */
    public function edit()
    {
        $data['stock_bill_item_id']     = s('stock_bill_item_id')         ; // id
        $data['stock_bill_id']          = s('stock_bill_id')              ; // 订单Id
        $data['product_id']             = i('product_id')                 ; // 产品ID
        $data['product_name']           = s('product_name')               ; // 商品名称
        $data['item_id']                = s('item_id')                    ; // 货品id
        $data['item_name']              = s('item_name')                  ; // 商品名称
        $data['bill_item_quantity']     = i('bill_item_quantity')         ; // 商品数量
        $data['bill_item_unit_price']   = f('bill_item_unit_price')       ; // 单价
        $data['unit_type_id']           = i('unit_type_id')               ; // 单位id
        $data['warehouse_item_quantity'] = i('warehouse_item_quantity')    ; // 库存量


        $stock_bill_item_id = $data['stock_bill_item_id'];
        $data_rs = $data;
        unset($data['stock_bill_item_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->stockBillItemModel->get($stock_bill_item_id), 'user_id'))
        {
            $flag = $this->stockBillItemModel->edit($stock_bill_item_id, $data);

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

        $this->render('default', $data_rs, $msg, $status);
    }


    public function detail()
    {



        $this->render('default');
    }
}