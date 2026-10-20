<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 商品出入库单据-所有商品变动模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-14, Javi
 * @version    1.0
 * @todo
 */
class Stock_BillModel extends Zero_Model
{
    public $_cacheName       = 'stock';
    public $_tableName       = 'stock_bill';
    public $_tablePrimaryKey = 'stock_bill_id';
    public $_useCache        = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'stock_bill_cond'=>array(
            'user_id'  => null,
            'order_id' => null,
            'bill_type_id'  => null,
            'store_id' => null,
            'warehouse_id' => null,
            'stock_transport_type_id' => null,
            'stock_bill_checked' => null,
            'stock_bill_enable' => null,
//            'stock_bill_id' => null
        )
    );

    public $_validateRules = array('integer'=>array('stock_bill_checked', 'bill_type_id', 'stock_transport_type_id'), 'date'=>array('stock_bill_date'));

    public $_validateLabels= array();


    /**
     * @param string $user  User Object
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id='invoicing', &$user=null)
    {
        $this->_useCache  = false;

        $this->_tabelPrefix  = TABLE_INVOICING_PREFIX;
        parent::__construct($db_id, $user);
    }

    /**
     * 读取分页列表
     *
     * @param  array $column_row where查询条件
     * @param  array $sort  排序条件order by
     * @param  int $page 当前页码
     * @param  int $rows 每页显示记录数
     * @return array $data 返回的查询内容
     * @access public
     */
    public function getLists($column_row=array(), $sort=array(), $page=1, $rows=500)
    {
        //修改值 $column_row
        $data = $this->lists($column_row, $sort, $page, $rows);

        $warehouse_id_row = array_column_unique($data['items'], 'warehouse_id');
        $warehouse_item_rows = Warehouse_BaseModel::getInstance()->get($warehouse_id_row);


        $Supplier_BaseModel = Supplier_BaseModel::getinstance();

        $supplier_rows = $Supplier_BaseModel->get(array_column_unique($data['items'],'user_id'));

        $User_BaseModel = User_BaseModel::getInstance();
        $user_rows = $User_BaseModel->get(array_column_unique($data['items'],'admin_id'));


        $Stock_BillItemModel = Stock_BillItemModel::getInstance();

        foreach($data['items'] as $key => $val)
        {
            $data['items'][$key]['warehouse_name'] = @$warehouse_item_rows[$val['warehouse_id']]['warehouse_name'];
            $data['items'][$key]['supplier_name']  = @$supplier_rows[$val['user_id']]['supplier_name'];
            $data['items'][$key]['user_name']  = @$user_rows[$val['admin_id']]['user_account'];

            $bill_item_rows = $Stock_BillItemModel->find(array('stock_bill_id' => $val['stock_bill_id']));

            $data['items'][$key]['item_quantity'] = array_sum(array_column($bill_item_rows,'bill_item_quantity'));

        }

        return $data;
    }
    
    
    /**
     * 读取出库单及商品
     * 1.invoicing_stock_bill中对应订单的出库单
     * 2.invoicing_stock_bill_item中对应出库详情单
     * 3.shop_order_logistics中对应的物流信息
     *
     * @param  string $order_id 订单id
     * @return array $data 返回的查询内容
     * @access public
     */
    public function getByOrderId($order_id)
    {
        $bill_item_map_rows = array();
        
        //修改值 $column_row
        $stock_bill_rows = $this->find(array('order_id'=>$order_id));
        $stock_bill_id_row = array_keys($stock_bill_rows);
         //订单商品信息
        $order_item_rows = Order_ItemModel::getInstance()->find(array('order_id'=>$order_id));

        //读取物流信息
        $stock_bill_logistics_rows = Order_LogisticsModel::getInstance()->find(array('order_id' => $order_id, 'stock_bill_id:in'=>$stock_bill_id_row));

        //供应商分销使用 分销商没有同步供应商的出库记录 直接使用供应商的出库记录
        if( Order_BaseModel::isSource($order_id) ){
            $stock_bill_logistics_rows = Order_LogisticsModel::getInstance()->find(array('order_id' => $order_id));
            $stock_bill_id_row = array_column_unique($stock_bill_logistics_rows,'stock_bill_id');
            $stock_bill_rows = $this->get($stock_bill_id_row);
        }


       
        foreach ($stock_bill_logistics_rows as $stock_bill_logistics_row){
            $stock_bill_rows[$stock_bill_logistics_row['stock_bill_id']]['logistics'] = $stock_bill_logistics_row;
        }
        //读取仓库名称
        $warehouse_id_row = array_column_unique($stock_bill_rows, 'warehouse_id');
        $warehouse_item_rows = Warehouse_BaseModel::getInstance()->get($warehouse_id_row);
        
        
        //$Supplier_BaseModel = Supplier_BaseModel::getinstance();
        //$supplier_rows = $Supplier_BaseModel->get(array_column_unique($stock_bill_rows,'user_id'));
        
        //$User_BaseModel = User_BaseModel::getInstance();
        //$user_rows = $User_BaseModel->get(array_column_unique($stock_bill_rows,'admin_id'));
    
        
        $Stock_BillItemModel = Stock_BillItemModel::getInstance();

        if ($stock_bill_id_row)
        {
            $bill_item_rows = $Stock_BillItemModel->find(array('stock_bill_id' => $stock_bill_id_row));
            $unit_rows = Base_ProductUnitModel::getInstance()->get(array_column_unique($bill_item_rows,'unit_id'));

            foreach ($bill_item_rows as $stock_bill_item_id=>$bill_item_row)
            {
                @$bill_item_row['unit_name'] = $unit_rows[$bill_item_row['unit_id']]["unit_name"];
                @$bill_item_row['order_item_image'] = $order_item_rows[$bill_item_row['order_item_id']]["order_item_image"];

                if( !$bill_item_row['order_item_image'] ){
                    $order_item_row = Order_ItemModel::getInstance()->getOne($bill_item_row['order_item_id']);
                    $bill_item_row['order_item_image'] = $order_item_row['order_item_image'];
                }

                $bill_item_map_rows[$bill_item_row['stock_bill_id']][] = $bill_item_row;
            }
        }

        //用于重新排序
        $new_stock_bill_rows = array();
        $new_stock_bill_logistics_rows = array();
        $new_stock_bill_logistics_disabled_rows = array();

        foreach($stock_bill_rows as $key => $val)
        {
            @$stock_bill_rows[$key]['warehouse_name'] = $warehouse_item_rows[$val['warehouse_id']]['warehouse_name'];
            //$stock_bill_rows[$key]['supplier_name']  = $supplier_rows[$val['user_id']]['supplier_name'];
            //$stock_bill_rows[$key]['user_name']  = $user_rows[$val['admin_id']]['user_account'];
            

            $stock_bill_rows[$key]['item_quantity'] = @array_sum(array_column($bill_item_map_rows[$val['stock_bill_id']],'bill_item_quantity'));
    
    
            $stock_bill_rows[$key]['items'] = @$bill_item_map_rows[$val['stock_bill_id']];


            //出库记录
            if (!isset($stock_bill_rows[$key]['logistics'])) {

                $stock_bill_rows[$key]['logistics'] = array();
                array_push($new_stock_bill_rows, $stock_bill_rows[$key]);

            } else {

                //发货记录
                if ($stock_bill_rows[$key]['logistics']['logistics_enable']){
                    array_push($new_stock_bill_logistics_rows, $stock_bill_rows[$key]);
                } else {//作废的发货记录
                    array_push($new_stock_bill_logistics_disabled_rows, $stock_bill_rows[$key]);
                }
            }

        }


        return array_merge($new_stock_bill_rows, $new_stock_bill_logistics_rows, $new_stock_bill_logistics_disabled_rows);
    }

    /**
     * 新增记录
     *
     * @param  array $data 添加的记录
     * @return bool $flag 添加结果
     * @access public
     */
    public function addBill($data)
    {
        $rs_row = array();

        $type_code =  StateCode::getCode($data['bill']['bill_type_id']);
        $stock_bill_id = Number_SeqModel::getInstance()->createNextSeq(sprintf('%s-%s-', $type_code, date('Ymd')));
        $data['bill']['stock_bill_id']           = $stock_bill_id;
        $data['bill']['stock_bill_number']       =  $data['bill']['stock_bill_id'];


        $data['bill']['stock_bill_checked']      = 0                               ; // 是否审核  - 1:checked:已审核  0:non-checked:未审核
        $data['bill']['stock_bill_modify_time']  = date('Y-m-d H:i:s',time())      ; // 更新时间
        $data['bill']['stock_bill_time']         = date('Y-m-d H:i:s',time())      ; // 创建时间

        $data['bill']['stock_bill_checked']  = 1;
        unset($data['bill']['order_id']);


        $flag = $this->add($data['bill']);

        if (false === check_rs($flag, $rs_row))
        {
            throw new Zero_Exception_Db(__('保存出库单基础数据失败!'));
        }


        $item_id_row = array_column_unique($data['item'], 'item_id');
        $product_item_rows = Product_ItemModel::getInstance()->get($item_id_row);
        $product_rows = Product_BaseModel::getInstance()->get(array_column_unique($product_item_rows, 'product_id'));


        //修改warehouse_item, 调用库存封装
        /* @var $Warehouse_ItemModel Warehouse_ItemModel */
        $Warehouse_ItemModel = Warehouse_ItemModel::getInstance();

        foreach ($data['item'] as $k=>$item)
        {
            $item['stock_bill_id'] = $data['bill']['stock_bill_id'];

            //计算数据
            $item['order_item_id'] = 0;
            $item['product_id'] = $product_item_rows[$item['item_id']]['product_id'];
            $item['product_name'] = $product_rows[$item['product_id']]['product_name'];
            $item['item_name'] = $item['product_name'] . implode(' ', $product_item_rows[$item['item_id']]['item_name']);
            $item['bill_item_unit_price'] = $product_item_rows[$item['item_id']]['item_unit_price'];
            $item['bill_item_subtotal'] = $item['bill_item_unit_price'] * $item['bill_item_quantity'];
            $item['unit_id'] = $product_rows[$item['product_id']]['unit_id'];

            $item['warehouse_item_quantity'] = 0;

            //是否需要审核
            //读取仓库数据, 判断是否需要审核
            if($data['bill']['stock_transport_type_id'] == StateCode::STOCK_IN_PURCHASE)
            {
            }
            else
            {
            }

            $warehouse_item_change_row = $item;

            // 考虑为不同的仓库
            // 由于不是根据订单来的，及订货流程，一定开启了库存管理

            $column_row = array();
            $column_row['warehouse_id'] = $item['warehouse_id'];
            $column_row['item_id']      = $item['item_id']              ;

            $warehouse_item_row = $Warehouse_ItemModel->findOne($column_row);

            if ($warehouse_item_row)
            {
                if ($data['bill']['bill_type_id'] == StateCode::STOCK_OUT_ALL)
                {
                    $item['warehouse_item_quantity'] = $warehouse_item_row['warehouse_item_quantity'] - $item['bill_item_quantity'];

                    $warehouse_item_change_row['warehouse_item_quantity'] = $item['bill_item_quantity'] * -1;
                }
                else
                {
                    $item['warehouse_item_quantity'] = $warehouse_item_row['warehouse_item_quantity'] + $item['bill_item_quantity'];

                    $warehouse_item_change_row['warehouse_item_quantity'] = $item['bill_item_quantity'];
                }
            }


            //$flag = $Warehouse_ItemModel->addItem($data['item']);

            $flag = $Warehouse_ItemModel->addItem($warehouse_item_change_row);

            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('商品入库操作失败!'));
            }



            //todo 更新商城数量， 和仓库一起封装
            // 目前出库不放入冻结数量
            $flag = Product_ItemModel::getInstance()->edit($item['item_id'], array('item_quantity'=>$warehouse_item_change_row['warehouse_item_quantity']), true);
            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('更新商城商品数量失败!'));
            }


            $data['item'][$k] = $item;

            $stock_bill_item_id = Stock_BillItemModel::getInstance()->add($item, true);

            if (false === check_rs($stock_bill_item_id, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存订单商品数据失败!'));
            }

        }

        return is_ok($rs_row) ? $stock_bill_id : false;
    }
    
    /**
     * 新增订单的出库记录
     *
     * @param  array $data 添加的记录
     * @return bool $flag 添加结果
     * @access public
     */
    public function addOrderBill($data)
    {
        $rs_row = array();
        
        $type_code =  StateCode::getCode($data['bill']['bill_type_id']);
        $stock_bill_id = Number_SeqModel::getInstance()->createNextSeq(sprintf('%s-%s-', $type_code, date('Ymd')));
        $data['bill']['stock_bill_id']           = $stock_bill_id;
        $data['bill']['stock_bill_number']       =  $data['bill']['stock_bill_id'];
    
    
        $data['bill']['stock_bill_checked']      = 0                               ; // 是否审核  - 1:checked:已审核  0:non-checked:未审核
        $data['bill']['stock_bill_modify_time']  = date('Y-m-d H:i:s',time())      ; // 更新时间
        $data['bill']['stock_bill_time']         = date('Y-m-d H:i:s',time())      ; // 创建时间
    
        $data['bill']['stock_bill_checked']  = 1;
        $order_id = $data['bill']['order_id'];



        $flag = $this->add($data['bill']);
        
       
        
        if (false === check_rs($flag, $rs_row))
        {
            throw new Zero_Exception_Db(__('保存出库单基础数据失败!'));
        }
    
    
        $order_item_id_row = array_column_unique($data['item'], 'order_item_id');

        $order_item_rows = Order_ItemModel::getInstance()->get($order_item_id_row);
        $product_rows    = Product_BaseModel::getInstance()->get(array_column_unique($order_item_rows, 'product_id'));

        
        //修改warehouse_item, 调用库存封装
        /* @var $Warehouse_ItemModel Warehouse_ItemModel */
        $Warehouse_ItemModel = Warehouse_ItemModel::getInstance();

        $stock_bill_item_id_row = array();
        foreach ($data['item'] as $k=>$item)
        {
            $item['stock_bill_id'] = $data['bill']['stock_bill_id'];
            
            //计算数据

            $item['product_id'] = $order_item_rows[$item['order_item_id']]['product_id'];
            $item['product_name'] = $product_rows[$item['product_id']]['product_name'];
            $item['item_name'] =  $order_item_rows[$item['order_item_id']]['item_name'];
            $item['bill_item_unit_price'] = $order_item_rows[$item['order_item_id']]['order_item_unit_price'];
            $item['bill_item_subtotal'] = $order_item_rows[$item['order_item_id']]['order_item_unit_price'] * $item['bill_item_quantity'];
            $item['unit_id'] = $product_rows[$item['product_id']]['unit_id'];

            $item['warehouse_item_quantity'] = 0;

            //是否需要审核
            //读取仓库数据, 判断是否需要审核
            if($data['bill']['stock_transport_type_id'] == StateCode::STOCK_IN_PURCHASE)
            {
            }
            else
            {
            }
    
            $warehouse_item_change_row = $item;

            $chain_id = Zero_Perm::getChainId();
            if (!$chain_id) {
                // 不开启仓库库存的时候直接修改商品的item_quantity
                if (Store_ConfigModel::ifEnabledInvoicing(current($order_item_rows)['store_id'])) {
                    //考虑为不同的仓库
                    $column_row = array();
                    $column_row['warehouse_id'] = $item['warehouse_id'];
                    $column_row['item_id']      = $item['item_id']              ;

                    $warehouse_item_row = $Warehouse_ItemModel->findOne($column_row);

                    if ($warehouse_item_row)
                    {
                        if ($data['bill']['bill_type_id'] == StateCode::STOCK_OUT_ALL)
                        {
                            $item['warehouse_item_quantity'] = $warehouse_item_row['warehouse_item_quantity'] - $item['bill_item_quantity'];

                            $warehouse_item_change_row['warehouse_item_quantity'] = $item['bill_item_quantity'] * -1;

                        }
                        else
                        {
                            $item['warehouse_item_quantity'] = $warehouse_item_row['warehouse_item_quantity'] + $item['bill_item_quantity'];

                            $warehouse_item_change_row['warehouse_item_quantity'] = $item['bill_item_quantity'];
                        }
                        $item_change_quantity = $warehouse_item_change_row['warehouse_item_quantity'];
                    }

                    //$flag = $Warehouse_ItemModel->addItem($data['item']);

                    $flag = $Warehouse_ItemModel->addItem($warehouse_item_change_row);

                    if (false === check_rs($flag, $rs_row))
                    {
                        throw new Zero_Exception_Db(__('商品入库操作失败!'));
                    }

                } else {

                    $item_change_quantity = $item['bill_item_quantity'] * -1;
                }

                //todo 更新商城数量， 和仓库一起封装
                // 目前出库不放入冻结数量
                $flag = Product_ItemModel::getInstance()->edit($item['item_id'], array('item_quantity'=>$item_change_quantity), true);
                if (false === check_rs($flag, $rs_row))
                {
                    throw new Zero_Exception_Db(__('更新商城商品数量失败!'));
                }
            } else {
                // 修改门店数据
                $item_change_quantity = $item['bill_item_quantity'] * -1;
                $flag = Chain_ItemModel::getInstance()->editCond(array('item_id' => $item['item_id'], 'chain_id' => $chain_id), array('chain_item_quantity'=>$item_change_quantity), true);
                if (false === check_rs($flag, $rs_row))
                {
                    throw new Zero_Exception_Db(__('更新商城商品数量失败!'));
                }
            }


    
            
            $data['item'][$k] = $item;
            
            $stock_bill_item_id = Stock_BillItemModel::getInstance()->add($item, true);

            $stock_bill_item_id_row[] = $stock_bill_item_id;
            
    
            if (false === check_rs($stock_bill_item_id, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存订单商品数据失败!'));
            } 
        }



        //是否需要进行出库审核
        if ($order_id && $this->checkOrderItemStock($order_id)){

            $flag = Order_BaseModel::getInstance()->editNextState($data['bill']['order_id'], StateCode::ORDER_STATE_PICKING);


            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('订单出库审核失败!'));
            }

            $REQUEST['stock_bill_id'] = $stock_bill_id;//这里不能请去掉
            $REQUEST['stock_bill_item_id'] = implode(",", $stock_bill_item_id_row);
            $flag = Order_BaseModel::getInstance()->synDistributorOrder($data['bill']['order_id'], StateCode::ORDER_STATE_PICKING);

            
            check_rs($flag, $rs_row);

        }           
  
        return is_ok($rs_row) ? $stock_bill_id : false;
    }

    public function getBillOne($stock_bill_id)
    {

        $stock_row = $this->getOne($stock_bill_id);


        $user_row = User_BaseModel::getInstance()->getOne($stock_row['admin_id']);

        $supplier_row = Supplier_BaseModel::getInstance()->getOne($stock_row['user_id']);


        $data['admin_name'] = $user_row['user_account'];
        $data['order_id'] = $stock_row['order_id'];
        $data['stock_bill_time']   = $stock_row['stock_bill_time'];
        $data['stock_bill_remark'] = $stock_row['stock_bill_remark'];
        $data['supplier_name'] = $supplier_row['supplier_name'];
        $data['stock_bill_checked'] = $stock_row['stock_bill_checked'] == 1? '已入库':'未入库';
        $data['stock_bill_amount'] = $stock_row['stock_bill_amount'];

        return $data;

    }

    public function editBill($stock_bill_id,$data)
    {
        $rs_row = array();

        $flag = $this->edit($stock_bill_id,$data['bill']);

        if (false === check_rs($flag, $rs_row))
        {
            throw new Zero_Exception_Db(__('修改订单基础数据失败!'));
        }

        $item_id_row = array_column_unique($data['item'], 'item_id');
        $product_item_rows = Product_ItemModel::getInstance()->get($item_id_row);
        $product_rows = Product_BaseModel::getInstance()->get(array_column_unique($product_item_rows, 'product_id'));

        $Stock_BillItemModel = Stock_BillItemModel::getInstance();

        foreach ($data['item'] as $k=>$item)
        {

            $item['stock_bill_id'] = $stock_bill_id;

            if($item['stock_bill_item_id'])
            {
                $stock_bill_item_id = $item['stock_bill_item_id'];

                unset($item['stock_bill_item_id']);

                $flag = $Stock_BillItemModel->edit($stock_bill_item_id,$item);

            }
            else
            {
                $item['unit_id'] = $product_rows[$item['product_id']]['unit_id'];
                $item['warehouse_item_quantity'] = $item['bill_item_quantity'];
                $item['product_id'] = $product_item_rows[$item['item_id']]['product_id'];
                $item['product_name'] = $product_rows[$item['product_id']]['product_name'];


                $flag = $Stock_BillItemModel->add($item,true);

            }


            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('修改订单商品数据失败!'));
            }

            if($data['bill']['stock_bill_checked'] == 1)
            {

                $Warehouse_ItemModel = Warehouse_ItemModel::getInstance();

                $Warehouse_ItemModel->addItem($data['item']);

                $flag = Product_ItemModel::getInstance()->edit($item['item_id'], array('item_quantity'=>$item['warehouse_item_quantity']), true);

                if (false === check_rs($flag, $rs_row))
                {
                    throw new Zero_Exception_Db(__('更新商城商品数量失败!'));
                }

            }

            $data['item'][$k] = $item;

        }

        return is_ok($rs_row) ? $flag : false;

    }


    /**
     * 获取出货单及出货单详情
     */
    public function getItem($stock_bill_id)
    {
        $data = $this->getOne($stock_bill_id);

        $user_row = User_BaseModel::getInstance()->getOne($data['admin_id']);
        $warehouse_row = Warehouse_BaseModel::getInstance()->getOne($data['warehouse_id']);
        $delivery_row= Order_DeliveryAddressModel::getInstance()->getOne($data['order_id']);
        $stock_bill_logistics_rows = Order_LogisticsModel::getInstance()->find(array('order_id' => $data['order_id'], 'stock_bill_id:in'=>$stock_bill_id));


        $data['logistics_row'] = $stock_bill_logistics_rows;

        $data = array_merge($data, $warehouse_row, $delivery_row);

        @$data['user_name'] = $user_row['user_account'];

        $items = Stock_BillItemModel::getInstance()->find(array('stock_bill_id' => $stock_bill_id));

        $unit_rows = Base_ProductUnitModel::getInstance()->get(array_column_unique($items,'unit_id'));

        foreach ($items as $key=>$item) {
            @$items[$key]['unit_name'] = $unit_rows[$item['unit_id']]['unit_name'];
        }

        $data['items'] = array_values($items);

        return $data;
    }

    /**
     * 获取商品在某个仓库的的库存详情信息
     * @param array $item_rows 订单商品items
     * @param int $warehouse_id 仓库ID
     * @param boolean $used_warehouse 是否启用了仓库
     *
     * @access public
     * @return array
     */
    public function fixProductItemInvoicing($item_rows, $warehouse_id = 0, $used_warehouse)
    {
        if (!$item_rows){
            return array();
        }
    
    
        if (!isset(current($item_rows)['store_id'])){
            throw new Zero_Exception_Db(__('缺少店铺ID!'));
        }
        
        
        $item_ids = array_column_unique($item_rows, 'item_id');



        $warehouse_item_tmp_rows =array();

        // 是否启用仓库
        if ($used_warehouse) {
            // 从仓库中获取剩余库存，并以item_id为键保存在$warehouse_item_tmp_rows里面
            if (!$warehouse_id){
                $warehouse_row = Warehouse_BaseModel::getInstance()->findOne(array('warehouse_enable' => 1, 'store_id' => $item_rows[0]['store_id']), array('warehouse_is_default' => 'DESC'));
                $warehouse_id = $warehouse_row['warehouse_id'];
            } else {
                throw new Zero_Exception_Db(__('没有可用的仓库!'));
            }
            $warehouse_item_rows = Warehouse_ItemModel::getInstance()->find(array('warehouse_id'=>$warehouse_id, 'item_id:in'=>$item_ids));

            // 将商品库存信息的item_id作为主键保存
            foreach ($warehouse_item_rows as $id=>$warehouse_item_row){
                $warehouse_item_tmp_rows[$warehouse_item_row['item_id']] = $warehouse_item_row;
            }
        } else {
            // 从product_item表中获取剩余库存
            $product_item_rows = Product_ItemModel::getInstance()->get($item_ids);
            foreach ($product_item_rows as $item_id => $product_item_row) {
                $warehouse_item_tmp_rows[$item_id]['warehouse_item_quantity'] = $product_item_row['item_quantity'];
            }

        }




        //添加库存数到item_rows
        foreach ($item_rows as $key=>$item_row){
            $item_rows[$key]['warehouse_item_quantity'] = 0;
            if (isset($warehouse_item_tmp_rows[$item_row['item_id']]) && $warehouse_item_tmp_rows[$item_row['item_id']]) {
                $item_rows[$key]['warehouse_item_quantity'] = $warehouse_item_tmp_rows[$item_row['item_id']]['warehouse_item_quantity'];
            }
        }
        return $item_rows;
    }

    /**
     * 计算订单的商品已出库数量到对应商品item中
     * 1.出库单中的stock_bill_rows按照item_id作为键值组成数组，相同item_id的商品进行累加
     * 2.item_id
     */
    public function calOrderOutStockInfo($item_rows, $stock_bill_rows)
    {

        $stock_tmp_bill_rows = array();

        //将同一order_item_id以order_item_id作为键值的商品组合到$stock_tmp_bill_rows中
        foreach ($stock_bill_rows as $stock_bill_row) {
            if ($stock_bill_row['items']){
                foreach ($stock_bill_row['items'] as $stock_bill_item_row) {
                    !isset($stock_tmp_bill_rows[$stock_bill_item_row['order_item_id']]['out_of_warehouse_num']) && $stock_tmp_bill_rows[$stock_bill_item_row['order_item_id']]['out_of_warehouse_num'] = 0;
                    $stock_tmp_bill_rows[$stock_bill_item_row['order_item_id']]['out_of_warehouse_num'] += $stock_bill_item_row['bill_item_quantity'];
                }
            }
        }


        foreach ($item_rows as $key => $item_row){
            $item_rows[$key]['out_of_warehouse_num'] = 0;
            $item_rows[$key]['not_out_of_warehouse_num'] = $item_row['order_item_quantity'];

            //该条记录的商品是否有出库
            if (isset($stock_tmp_bill_rows[$item_row['order_item_id']]['out_of_warehouse_num'])){
                $item_rows[$key]['out_of_warehouse_num'] = $stock_tmp_bill_rows[$item_row['order_item_id']]['out_of_warehouse_num'];
                $item_rows[$key]['not_out_of_warehouse_num'] = $item_row['order_item_quantity'] - $stock_tmp_bill_rows[$item_row['order_item_id']]['out_of_warehouse_num'];
            }
        }
        
        return $item_rows;
    }


    /**
     * 检查是否全部出库完毕。
     */
    public function checkOrderItemStock($order_id)
    {
        $stock_bill_rows = $this->getByOrderId($order_id);
        $order_item_rows = Order_ItemModel::getInstance()->find(array('order_id'=>$order_id));
        //var_dump($stock_bill_rows);die();
        $order_item_rows = $this->calOrderOutStockInfo($order_item_rows, $stock_bill_rows);

        foreach ($order_item_rows as $order_item_row){

            if ($order_item_row['out_of_warehouse_num'] != $order_item_row['order_item_quantity']){
                return false;
            }
        }
        return true;
    }

    public function removeItem($stock_bill_id)
    {
        $rs_row = array();

        $flag = $this->remove($stock_bill_id);

        check_rs($flag, $rs_row);

        $bill_item_rows = Stock_BillItemModel::getInstance()->find(array('stock_bill_id'=>$stock_bill_id));

        $bill_item_id_rows = array_column_unique($bill_item_rows,'stock_bill_item_id');

        $flag = Stock_BillItemModel::getInstance()->remove($bill_item_id_rows);

        check_rs($flag, $rs_row);

        return is_ok($rs_row);

    }
}
