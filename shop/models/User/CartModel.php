<?php if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 购物车-商品名称及价格是否需要冗余？模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2016-12-31, Javi
 * @version    1.0
 * @todo
 */
class User_CartModel extends Zero_Model {
    public $_cacheName       = 'user';
    public $_tableName       = 'user_cart';
    public $_tablePrimaryKey = 'cart_id';
    public $_useCache        = false;


    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'user_cart_cond' => array(
            'user_id' => null,
            'store_id' => null,
            'item_id' => null,
            'activity_id' => null,
            'activity_item_id' => null,
            'cart_select' => null,
            'cart_type' => null,
            'cart_id' => null,
            'is_mp'=>null,
            'micro_store_id'=>null
        )
    );

    public $_validateRules = array(
        'integer' => array(
            'user_id',
            'store_id',
            'cart_quantity',
            'cart_type'
        )
    );

    public $_validateLabels = array();

    const CART_TYPE_BUY      = 1;    //购买
    const CART_TYPE_POINT   = 2;    //积分兑换
    const CART_TYPE_GIFT       = 3;    //赠品

    /**
     * @param string $user  User Object
     *
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id = 'shop_data', &$user = null)
    {
        $this->_useCache = CHE;

        $this->_tabelPrefix = TABLE_SHOP_DATA_PREFIX;
        parent::__construct($db_id, $user);
    }


    /**
     * 读取分页列表
     *
     * @param  array $column_row where查询条件
     * @param  array $sort       排序条件order by
     * @param  int   $page       当前页码
     * @param  int   $rows       每页显示记录数
     *
     * @return array $data 返回的查询内容
     * @access public
     */
    public function getLists($column_row = array(), $sort = array(), $page = 1, $rows = 500)
    {
        //需要整理数据
        $cart_rows = $this->find($column_row, $sort, $page, $rows);
        $order_base = Order_BaseModel::getInstance()->find(array('order_state_id:>'=>2010,'order_state_id:<'=>2070,'buyer_user_id'=>$column_row['user_id']));

        if(!empty($order_base)){
            $order_id_row = array_column($order_base,'order_id');
        }else{
            $order_id_row = [-1];
        }
        //判断商品是否存在
        //todo 删除商品没有删除后遗症
        $item_id_row = array_column_unique($cart_rows, 'item_id');
        $item_rows         = Product_ItemModel::getInstance()->getItem($item_id_row, false);

        foreach ($cart_rows as $cart_id=>$cart_row)
        {
            if (isset($item_rows[$cart_row['item_id']]))
            {

            }
            else
            {
                //删除购物车数据
                $this->remove($cart_id);
                unset($cart_rows[$cart_id]);
            }
        }

        $data = $this->formatCartRows($cart_rows);
        return $data;
    }

    public static function ifSingleActivity()
    {
        /*
         * ac_id 砍价
         * gb_id 团购
         */
        if (i('activity_id'))
        {
            if (isset($_REQUEST['ac_id']) || isset($_REQUEST['gb_id']))
            {
                return true;
            }
        }

        return false;
    }

//    function filter_by_value ($array, $index, $value){
//        $newarray = array();
//        if(is_array($array) && count($array)>0)
//        {
//            foreach(array_keys($array) as $key){
//                $temp[$key] = $array[$key][$index];
//
//                if ($temp[$key] == $value){
//                    $newarray[$key] = $array[$key];
//                }
//            }
//        }
//        return $newarray;
//    }

    /**
     * 生成订单数据，结算checkout预览及生成订单
     *
     * 1、购物车中商品基本信息读取
     * 2、店铺数据分组，商品仓库分组
     * 3、活动数据、优惠折扣、团购、（阶梯价计算）等等
     * 4、活动商品数据满赠、兑换等等
     * 5、根据选择，计算订单信息，将上一步权限验证并将结果计入数据中, 店铺商品总价 = 加价购商品总价 + 购物车非活动商品总价（按照限时折扣和团购价计算）
     * 6、
     *
     * @param  array $cart_rows 购物车数据
     *
     * @return array $data_rows 格式化后的数据
     * @access public
     */
    public function formatCartRows($cart_rows = array())
    {
        // 判断一下，如果是plus会员销售价格显示plus会员价格
        $user_id = Zero_Perm::getUserId();
        $Plus_UserModel = new Plus_UserModel();
        $isplusUser  = 2 ; // 1 是plus会员 2 不是plus会员
        if($user_id >0){
            $where = [];
            $where["user_id"] = $user_id ;
            $where["status"] = 1 ;
            $plususerInfo = $Plus_UserModel -> findOne($where);
            if($plususerInfo){
                $isplusUser  = 1 ;
            }
        }



        $data_rows = array();
        //判断是否为单一活动。
        $single_item = count($cart_rows) == 1 ? true : false;
        $single_activity = false;
        $orderSelMoneyAmount = 0;
        $orderSelPointsAmount = 0;

        $data_rows['orderSelMoneyAmount'] = 10.00;
        $data_rows['items']               = array();

        //获取所有店铺信息
        $store_id_row = array_column_unique($cart_rows, 'store_id');
        $store_rows   = Store_BaseModel::getInstance()->get($store_id_row);

        //店铺购物券

        $item_id_row  = array_column_unique($cart_rows, 'item_id');
        $chain_id_row = array_column_unique($cart_rows, 'chain_id');

        //获取所有商品信息
        /* @var $Product_BaseModel Product_BaseModel */
        $Product_BaseModel = Product_BaseModel::getInstance();
        //$item_rows         = $Product_BaseModel->getProductItem($item_id_row);
        $item_rows         = Product_ItemModel::getInstance()->getItem($item_id_row, false);



        $Store_ActivityBaseModel = Store_ActivityBaseModel::getInstance();
        $Store_ActivityItemModel = Store_ActivityItemModel::getInstance() ;

        $Plus_ProductItemModel = new Plus_ProductItemModel();

        if ($chain_id_row) {
            // 得到有该商品的门店
            $chain_rows = Chain_BaseModel::getInstance()->getOne($chain_id_row);
            // 获取该商品在chain_id下的
            $chain_item_row = Chain_ItemModel::getInstance()->findOne(array('chain_id' => $chain_id_row, 'item_id' => $item_id_row));
        }


        $store_items_rows = array();

        $data_rows['cart_select'] = 1;


        if ($cart_rows && $item_rows && $store_rows)
        {

            //print_r($cart_rows);die;
            //格式化数据 店铺数据分组，商品仓库分组
            foreach ($cart_rows as $row)
            {
                $stand_item_row     = self::fixCartItemRow((array)$item_rows[$row['item_id']] + (array)$row, @$chain_item_row);

                if($stand_item_row['is_step_saleprice'] == 1){
                    $where = [] ;
                    $where["product_id"] = $stand_item_row['product_id'];
                    $where["mininums:<="] = $stand_item_row['cart_quantity'];
                    $steppriceinfo = Product_StepSalepriceModel::getInstance()->getStepPriceOne($where);
                    if($steppriceinfo){
                        $stand_item_row['item_unit_price'] = $steppriceinfo["product_sales_price"];
                        $stand_item_row['product_unit_price'] = $steppriceinfo["product_sales_price"];
                        $stand_item_row['item_sale_price'] = $steppriceinfo["product_sales_price"];
                    }
                    $cart_quantity = $stand_item_row['cart_quantity'];
                    $addcartnums = i("cart_quantity",i('quantity'));
                    if($addcartnums){
                        $cart_quantity += $addcartnums ;
                    }

                    if(s("met") =="checkout" || s("met") =="add"){
                        if($cart_quantity < $stand_item_row["startsalenums"]){
                            throw new Zero_Exception_Db(__($stand_item_row["startsalenums"].'件起批!'));
                        }
                    }

                }


                //非供应链商品，需要判断库存
                if(empty($stand_item_row['sku_ids']))
                {
                    // 验证一下商品库存，商品库存不足，提示
                    if(isset($_POST["useract"]) && $_POST["useract"] =="settle" ){
                        // 去结算，需要验证一下库存
                        $item_quantity = $stand_item_row["item_quantity"];
                        $cart_quantity = $row["cart_quantity"];
                        if($cart_quantity >$item_quantity){
                            throw new Zero_Exception_Db(__('商品库存不足!'));
                        }
                    }
                }




                //单一活动判断，处理单一活动数据。 $single_activity 和下面店铺处理费单一活动处理逻辑相反
                //se
                //$activity_data = do_action('store_activity_item_data', $store_id_row, 'Activity');
                //获取店铺的活动信息 - 根据店铺检索数据，暂时没有，目前店铺活动需要绑定商品
                //活动数据，修正购物车内容
                //$store_rows = apply_filters('activity_cart_info', $store_rows, $activity_data);

                $single_activity = isset($stand_item_row['single_activity']) && $stand_item_row['single_activity'] ? true : false;



                // 处理 单个活动商品购买时
                if (  ($single_activity && $single_item) ) {

                    //$stand_item_row = do_action('deal_single_activity_item_data', $stand_item_row, 'Activity');
                    $stand_item_row = $Store_ActivityBaseModel->delSingleActivity( $stand_item_row );
                }

                //
                if (!isset($stand_item_row['activitys']))
                {
                    $stand_item_row['activitys'] = array();
                }
                //根据店铺分组数据
                $store_items_rows[$row['store_id']][] = $stand_item_row;
            }



            //根据店铺分组数据
            foreach ($store_rows as $key_id => $store_row)
            {
                // 店铺的ID
                $store_id = $store_row["store_id"] ;
                $store_row['items'] = $store_items_rows[$store_id];

                $cart_select_row = array_column($store_row['items'], 'cart_select');

                if (in_array(0, $cart_select_row))
                {
                    $store_row['cart_select']    = 0;
                    $data_rows['cart_select'] = 0;
                }
                else
                {
                    $store_row['cart_select']    = 1;
                }

                $store_row['uuid']             = '1486449179.7034:58996a1babba44.74970832';
                $store_row['totalWithoutGift'] = array_sum(array_column($store_row['items'], 'num'));
                $store_row['totalSelGoods']    = $store_row['totalWithoutGift'];
                $store_row['hasTv']            = true;
                $store_row['shipmentDesc']     = '';
                $store_row['max_push_days']    = 21;


                //封装读取活动信息
                $activitys              = array();
                $activitys["gift"]      = array();
                $activitys["reduction"] = array();
                $activitys["coupons"]   = array();
                $activitys["postFree"]  = array();

                $store_row['activitys'] = $activitys;

                //促销，活动商品通过SKU商品，存入SPU管理数据方便？
                //如果加价购只属于一个商品，则商品内部显示，参见items pulse_bargains，这个基于配件方式，配件属于某商品专用，可在添加商品时候指定完成， 在数据库实现上， 采用促销活动实现。
                //促销活动信息,加价购针对整个店铺或者多个商品，和具体商品无关
                $store_row['bargains']   = array(); //促销商品选项
                $store_row['bargainDiv'] = array(); //活动促销商品选择列表信息
                $store_row["giftsDiv"]               = array();
                $store_row["activityDiscountMoney"]  = 0;
                $store_row["productMoney"]           = 28971.9;
                $store_row["orderMoney"]             = 28971.9;
                $store_row["productMoneySelGoods"]   = 28971.9;
                $store_row["order_money_select_items"]     = array_sum(array_column($store_row['items'], 'subtotal'));


                $store_row["postFree"]               = true;  //是否免运费
                $store_row["freight"]                = '';  //节省运费
                $store_row["postFreeBalance"]        = 0;     //还需 postFreeBalance 元即可免邮费

                $store_row["coudan_items"] = array(); //立即凑单 postFreeBalance > 0

                //处理店铺商品数据 $store_items_rows[$store_id]， 封装方法
                $store_rows[$key_id] = $store_row;
            }


            //根据店铺读取活动
            $activity_rows      = array();
            if (!$single_item || !$single_activity) {
                //$activity_rows = do_action('store_activity_rows', $store_id_row, 'Activity');

                // $activity_data = do_action('store_activity_item_data', $store_id_row, 'Activity');
                $activity_data = $Store_ActivityBaseModel->getStoreActivityItmeData( $store_id_row );
                 
                //获取店铺的活动信息 - 根据店铺检索数据，暂时没有，目前店铺活动需要绑定商品
                //活动数据，修正购物车内容
                // $store_rows = apply_filters('activity_cart_info', $store_rows, $activity_data);
                //获取购物车选中的商品id
                foreach ($store_rows as $key_id => $store_row)
                {
                foreach ($store_row['items'] as $item_index=>$item_row)
                {
                  if ($item_row['cart_select'] && $item_row['is_on_sale'])
                    {
                        $ChoseItem_id[]= $item_row['item_id'];
                    }
                }
               }
                $store_rows = $Store_ActivityBaseModel->getCartInfo($store_rows, $activity_data,$ChoseItem_id);
              
                //file_put_contents("1111.txt",json_encode($store_rows), FILE_APPEND);
                //阶梯价
            }
        }


        //活动可能影响，重新计算价格

        if ($cart_rows && $item_rows && $store_rows)
        {
            //会员折扣
            $user_level_rate = User_InfoModel::getInstance()->getUserLevelRate( Zero_Perm::getUserId() );

            if (  ($single_activity && $single_item) ) {

                //$stand_item_row = do_action('deal_single_activity_item_data', $stand_item_row, 'Activity');
                $user_level_rate = 1;
            }



            foreach ($store_rows as $key_id => $store_row)
            {
                 // 店铺的ID
                $store_id = $store_row["store_id"] ;

                //读取商家客户等级 for 价格策略
                $customer_row = Customer_BaseModel::getInstance()->findOne(array('store_id'=>$store_row['store_id'], 'user_id'=>$store_row['items'][0]['user_id']));
                $customer_level_id = @$customer_row['customer_level_id'];

                //冗余存储所有选中的item_id
                $store_row['ids'] = array();
                $store_row['tt_ids'] = array();

                $store_total = 0;
                $store_points_total = 0;
                $order_user_discount_amount = 0; //会员折扣

                $has_self    = 0;
                $has_wy      = 0;
                $has_benlai  = 0;



                foreach ($store_row['items'] as $item_index=>$item_row)
                {
                    $source = $item_row['goods_source_id'];

                    if ($source == 0) {
                        $has_self = 1;
                    } elseif ($source == 1) {
                        $has_wy = 1;
                    } elseif ($source == 2) {
                        $has_benlai = 1;
                    }


                    // 是plus会员
                    // 计算plus会员价格
                    if($isplusUser == 1){
                        $item_id = $item_row["item_id"] ;
                        $where = [];
                        $where["item_id"] = $item_id ;
                        $plusproduct = $Plus_ProductItemModel ->findOne($where);
                        if($plusproduct["plus_item_price"]>0&&$plusproduct["plus_item_price"]<$item_row["item_unit_price"]){
                            $item_row["item_unit_price"] = $plusproduct["plus_item_price"] ;
                            $item_row["item_sale_price"] = $plusproduct["plus_item_price"] ;
                        }
                    }


                    //商品本省小计
                    $store_row['items'][$item_index]['subtotal']          = $item_row['item_sale_price'] * $item_row['cart_quantity'];

                    $store_row['items'][$item_index]['order_user_discount_amount'] = 0;

                    if( $user_level_rate ){

                        $user_discounted_amount = round($store_row['items'][$item_index]['subtotal'] * $user_level_rate,2);

                        $store_row['items'][$item_index]['order_user_discount_amount'] = $store_row['items'][$item_index]['subtotal'] - $user_discounted_amount;
                        $store_row['items'][$item_index]['subtotal'] = $user_discounted_amount;

						$store_row['items'][$item_index]['product_market_price']  =  round($store_row['items'][$item_index]['product_market_price'] * $user_level_rate,2);
						$store_row['items'][$item_index]['product_unit_price']    =  round($store_row['items'][$item_index]['product_unit_price'] * $user_level_rate,2);
						$store_row['items'][$item_index]['item_market_price']     =  round($store_row['items'][$item_index]['item_market_price'] * $user_level_rate,2);
						$store_row['items'][$item_index]['item_unit_price']       =  round($store_row['items'][$item_index]['item_unit_price'] * $user_level_rate,2);
						$store_row['items'][$item_index]['item_sale_price']       =  round($store_row['items'][$item_index]['item_sale_price'] * $user_level_rate,2);

												
                        $order_user_discount_amount += $store_row['items'][$item_index]['order_user_discount_amount'];
                    }


                    $store_row['items'][$item_index]['points_subtotal']   = $item_row['item_unit_points'] * $item_row['cart_quantity'];

                    if ($item_row['cart_select'] && $item_row['is_on_sale'])
                    {
                        $store_row['ids'][] = $item_row['item_id'];
                        $Store_TransportTypeModel = Store_TransportTypeModel::getInstance();


                        //修正价格策略影响
                        $store_row['items'][$item_index] = self::fixPricePolicy($store_row['items'][$item_index], $customer_level_id);


                        $store_total = $store_total + $store_row['items'][$item_index]['subtotal'];
                        $store_points_total = $store_points_total + $store_row['items'][$item_index]['points_subtotal'];


                        //礼品
                        if (isset($item_row['pulse_gift_cart']) && $item_row['pulse_gift_cart'])
                        {
                            foreach ($item_row['pulse_gift_cart'] as $id=>$pulse_gift_cart)
                            {
                                $store_row['ids'][] = $pulse_gift_cart['item_id'];
                                @$store_row['tt_ids'][$pulse_gift_cart['transport_type_id']] = @$store_row['tt_ids'][$pulse_gift_cart['transport_type_ids']] + $pulse_gift_cart['cart_quantity'];

                                //修正价格策略影响
                                $store_row['items'][$item_index]['pulse_gift_cart'][$id] = self::fixPricePolicy($store_row['items'][$item_index]['pulse_gift_cart'][$id], $customer_level_id);
                                $store_row['items'][$item_index]['pulse_gift_cart'][$id]['subtotal']          = $pulse_gift_cart['item_sale_price'] * $pulse_gift_cart['cart_quantity'];
                                $store_row['items'][$item_index]['pulse_gift_cart'][$id]['points_subtotal']          = $pulse_gift_cart['item_unit_points'] * $pulse_gift_cart['cart_quantity'];

                            }
                        }


                        //活动满减
                        if (isset($item_row['pulse_reduction']) && $item_row['pulse_reduction'])
                        {

                            foreach ($item_row['pulse_reduction'] as $id=>$pulse_reduction)
                            {
                                $store_row['activityDiscountMoney'] = $store_row['activityDiscountMoney'] + $pulse_reduction['reduceMoney'];

                                $store_row['items'][$item_index]['subtotal'] -= $pulse_reduction['reduceMoney'];

                            }
                        }
                    }


                    //单品加价购
                    if (isset($item_row['pulse_bargains_cart']) && $item_row['pulse_bargains_cart'])
                    {
                        foreach ($item_row['pulse_bargains_cart'] as $id=>$pulse_bargains_cart)
                        {
                            $store_row['items'][$item_index]['pulse_bargains_cart'][$id]['subtotal']          = $pulse_bargains_cart['item_sale_price'] * $pulse_bargains_cart['cart_quantity'];
                            $store_row['items'][$item_index]['pulse_bargains_cart'][$id]['points_subtotal']          = $pulse_bargains_cart['item_unit_points'] * $pulse_bargains_cart['cart_quantity'];

                            if ($item_row['cart_select']  && $item_row['is_on_sale'])
                            {
                                $store_row['ids'][] = $pulse_bargains_cart['item_id'];
                                $store_row['tt_ids'][$pulse_bargains_cart['transport_type_id']] = @$store_row['tt_ids'][$pulse_bargains_cart['transport_type_ids']] + $pulse_bargains_cart['cart_quantity'];


                                //修正价格策略影响
                                $store_row['items'][$item_index]['pulse_bargains_cart'][$id] = self::fixPricePolicy($store_row['items'][$item_index]['pulse_bargains_cart'][$id], $customer_level_id);
                                $store_total = $store_total + $store_row['items'][$item_index]['pulse_bargains_cart'][$id]['subtotal'];
                                $store_points_total = $store_points_total + $store_row['items'][$item_index]['pulse_bargains_cart'][$id]['points_subtotal'];

                            }
                        }
                    }
                }

                // 计算 2的幂 组合标记
                $order_source_flag = 0;
                if ($has_self)    $order_source_flag += 1;
                if ($has_wy)   {
                    $order_source_flag += 2;
                }
                if ($has_benlai)  $order_source_flag += 4;

                $store_row['has_self_order']   = $has_self;
                $store_row['has_wy_order']     = $has_wy;
                $store_row['has_benlai_order'] = $has_benlai;
                $store_row['order_source_flag']= $order_source_flag;




                $store_row['order_user_discount_amount'] = $order_user_discount_amount;

                //店铺满减
                foreach ($store_row['activitys']['reduction'] as $reduction_row)
                {
                    $store_row['activityDiscountMoney'] = $store_row['activityDiscountMoney'] + $reduction_row['reduceMoney'];
                }

                //优惠券处理
                $store_row["productMoney"]           = 0;
                $store_row["orderMoney"]             = 0;
                $store_row["productMoneySelGoods"]   = $store_total;


                $store_row["orderUserDiscount"]      = array_sum(array_column($store_row['items'],'order_user_discount_amount'));
                $store_row["order_money_select_items"]    = $store_total - $store_row["activityDiscountMoney"];
                $store_row["postFree"]               = true;  //是否免运费
                $store_row["freight"]                = '';  //节省运费
                $store_row["postFreeBalance"]        = 0;     //还需 postFreeBalance 元即可免邮费

                //$store_row["activityDiscountMoney"]  = 0;

                $store_row["store_order_money_select_items"] = $store_row["order_money_select_items"]; //拆单时有用

                $orderSelMoneyAmount  += $store_row["order_money_select_items"];
                $orderSelPointsAmount += $store_points_total;
                //预售只改变支付价格
                if($item_row['pulse_discount']['activity_type_id']==StateCode::ACTIVITY_TYPE_PRE){
                     $store_row['deposit_price'] = $item_row['deposit_price'];
                     $store_row['balance_price'] = $item_row['balance_price'];
                     $store_row['expand_price'] = $item_row['expand_price'];
                     $store_row['is_expand'] = $item_row['is_expand'];
                     $orderSelMoneyAmount = $item_row['deposit_price'];
                }
                $store_row['ids'] = array_unique($store_row['ids']);

                $store_rows[$key_id] = $store_row;

            }
        }
        //计算运费，根据配送地址计算。独立封装方法。


        $data_rows['orderSelMoneyAmount'] = $orderSelMoneyAmount;
        $data_rows['orderSelPointsAmount'] = $orderSelPointsAmount;

        //
        if ($store_rows)
        {
            $data_rows['items'] = (array)array_values($store_rows);
        }
        else
        {
            $data_rows['items'] = array();
        }


        // 可自提的门店信息
        $data_rows['chain_info'] = ($chain_id_row && isset($chain_rows) && $chain_rows) ? $chain_rows : array();



        return $data_rows;

    }

    /**
     * 配送区域判断及运费, 并修正最终数据
     *
     * 1、单品在一个订单中，运费规则计算
     * 2、配送区域问题
     *
     * @param  array $data_rows 最总数据
     * @param  int  $district_id  配送地区
     *
     * @return array $data_rows 格式化后的数据
     * @access public
     */
    public function calTransportFreight($data_rows = array(), $district_id = 0 ,$isfree = 0)
    {

        //@todo 频繁请求处理

        //$flag = $User_DeliveryAddressModel->setDefaultAddress($ud_id, $user_id);

        //@todo 是否在配送区域内
        $Store_TransportTypeModel = Store_TransportTypeModel::getInstance();

        //todo 京东
        $Product_JingDongModel    = Product_JingDongModel::getInstance();
        $Product_BaseModel        = Product_BaseModel::getInstance();

        //不可以配送的 运费设置
        $data_rows['transport_type_none_ids'] = array();
        $data_rows['delivery_item_none_row']  = array();

        //todo 地址转京东地址
        $delivery_address_row  = $data_rows['delivery_address_row'];
        if(!$delivery_address_row){
            $delivery_address_row  = $data_rows['address_row'];
        }

        $dressDetail           = $delivery_address_row['ud_province'].$delivery_address_row['ud_city'].$delivery_address_row['ud_county'].$delivery_address_row['ud_address'];

        $JDdress               = JD::getJDAddressFromAddress($dressDetail);

        $JDProvinceid          = $JDdress['provinceId'];
        $JDCityid              = $JDdress['cityId'];
        $JDCountyid            = $JDdress['countyId'];
        $JDTownid              = $JDdress['townId'];

        $data_rows['delivery_address_row']['jd_dress']       = $JDdress['detailed'];
        $data_rows['delivery_address_row']['jd_provinceId']  = $JDdress['provinceId'];
        $data_rows['delivery_address_row']['jd_province']    = $JDdress['province'];
        $data_rows['delivery_address_row']['jd_cityId']      = $JDdress['cityId'];
        $data_rows['delivery_address_row']['jd_city']        = $JDdress['city'];
        $data_rows['delivery_address_row']['jd_countyId']    = $JDdress['countyId'];
        $data_rows['delivery_address_row']['jd_county']      = $JDdress['county'];
        $data_rows['delivery_address_row']['jd_townId']      = $JDdress['townId'];
        $data_rows['delivery_address_row']['jd_town']        = $JDdress['town'];
        $data_rows['delivery_address_row']['jd_nation']      = $JDdress['nation'];
        $data_rows['delivery_address_row']['jd_nationId']    = $JDdress['nationId'];
        //todo 京东 END



        //活动可能影响，重新计算价格
        foreach ($data_rows['items'] as $i => $store_row)
        {
            //不配送区域
            $transport_type_id_none_row = array();
            $delivery_item_none_row     = array();

            $freight = 0;

            //todo 此处免运费，传递的是$transport_type中的设置， 则默认代表为订单了， 未来可以优化。
            $post_free_max = 0;
            $freightList = array();
            // 计算运费的
            // 每个商品按照单独设置的计算方式计算运费
            foreach($store_row["items"] as $itemk=>$itemv){


                //todo 京东商品计算运费
                if($itemv['is_jd'] == Product_JingDongModel::JINGDONG_YES){
                    //todo 京东商品上下架状态
                    $Product_JingDongModel->getProductState($itemv['sku_ids']);
                    //todo 京东购买区域限制查询
                    $Product_JingDongModel->getProductCheckArea($itemv['sku_ids'], $JDProvinceid, $JDCityid, $JDCountyid, $JDTownid);
                    //todo 京东商品库存查询
                    $JdStoreSku = array();
                    $JdStoreSku[$itemk]['skuId']       = $itemv['sku_ids'];
                    $JdStoreSku[$itemk]['num']         = $itemv["cart_quantity"];
                    $Product_JingDongModel->getProductStock($JdStoreSku, $JDProvinceid, $JDCityid, $JDCountyid, $JDTownid);
                    //todo 京东商品计算运费
                    $JDSkuNumsFreight[$itemk]['skuId'] = $itemv['sku_ids'];
                    $JDSkuNumsFreight[$itemk]['num']   = $itemv["cart_quantity"];

                    $freightList["jdong"] = 0 ;

                }else{
                    if($itemv["transport_type"] == "1"){
                        // 按照固定运费
                        $itemv["fixfreightfee"] = $itemv["fixfreightfee"] >=0 ? $itemv["fixfreightfee"] : 0 ;
                        $fixfreightfee = $itemv["fixfreightfee"] * $itemv["cart_quantity"]; // 固定运费 X 数量
                        //$freight += $fixfreightfee ;
                        $freight = ($fixfreightfee > $freight) ? $fixfreightfee : $freight;
                        $freightList[$itemv["item_id"]] = $fixfreightfee ;
                    }elseif($itemv["transport_type"] == "2"){
                        // 运费模板
                        $transport_type_id = $itemv["transport_type_id"] ; // 产品的运费模板的ID
                        $quantity   = $Store_TransportTypeModel->calTransportQuantuty($itemv);
                        $type_freight = $Store_TransportTypeModel->calFreight($transport_type_id, $district_id, $quantity, $store_row["order_money_select_items"], $post_free_max);

                        if (false === $type_freight)
                        {
                            //配送不到这个区域，提示删除商品
                            $transport_type_id_none_row[] = $transport_type_id;
                        }
                        else
                        {
                            $freight = ($type_freight > $freight) ? $type_freight : $freight;

                            $freightList[$itemv["item_id"]] = $type_freight ;
                        }

                    }else{
                        // 其他方式
                    }
                }

            }

            //todo 京东运费　
            if($JDSkuNumsFreight){

                $JDFreightData         = $Product_JingDongModel->getProductOrderFreight($JDSkuNumsFreight, $paymentType = 101, $JDProvinceid, $JDCityid, $JDCountyid, $JDTownid);

                if($JDFreightData['falg'] && $JDFreightData['result']['freight'] > 0){
                    $freight = $freight + $JDFreightData['result']['freight'];

                     $freightList["jdong"] = $JDFreightData['result']['freight'] ;

                }


                $is_jd_order = true;
            }

            $store_row['is_jd_order'] = $is_jd_order;
            $store_row['jd_skuNums']  = $JDSkuNumsFreight;
            //todo 京东运费 END
            

            // 取出所有的商品最大的运费
             
            /*****
            $maxfrient = 0;
            foreach($freightList as $frek=>$frev){
                 if($frev >$maxfrient){
                    $maxfrient = $frev ;
                 }
            }
            $freight = $maxfrient ;

            ****/
           
           
            {
                //配送区域无货设置；
                if ($transport_type_id_none_row)
                {
                    foreach ($store_row['items'] as $item_index=>$item_row)
                    {
                        if ($item_row['cart_select'] && $item_row['is_on_sale'])
                        {
                            //配送区域 库存问题。
                            $store_row['items'][$item_index]['show_oos']          = in_array($item_row['transport_type_id'], $transport_type_id_none_row);
                            $delivery_item_none_row[] = $store_row['items'][$item_index];


                            //礼品
                            if (isset($item_row['pulse_gift_cart']) && $item_row['pulse_gift_cart'])
                            {
                                foreach ($item_row['pulse_gift_cart'] as $id=>$pulse_gift_cart)
                                {
                                    //配送区域 库存问题。
                                    $store_row['items'][$item_index]['pulse_gift_cart'][$id]['show_oos']          = in_array($pulse_gift_cart['transport_type_id'], $transport_type_id_none_row);
                                    $delivery_item_none_row[] = $store_row['items'][$item_index]['pulse_gift_cart'][$id];
                                }
                            }
                        }

                        //单品加价购
                        if (isset($item_row['pulse_bargains_cart']) && $item_row['pulse_bargains_cart'])
                        {
                            foreach ($item_row['pulse_bargains_cart'] as $id=>$pulse_bargains_cart)
                            {
                                $store_row['items'][$item_index]['pulse_bargains_cart'][$id]['subtotal']          = $pulse_bargains_cart['item_sale_price'] * $pulse_bargains_cart['cart_quantity'];

                                if ($item_row['cart_select'] && $item_row['is_on_sale'])
                                {
                                    $store_row['items'][$item_index]['pulse_bargains_cart'][$id]['show_oos']          = in_array($pulse_bargains_cart['transport_type_id'], $transport_type_id_none_row);
                                    $delivery_item_none_row[] = $store_row['items'][$item_index]['pulse_bargains_cart'][$id];
                                }
                            }
                        }

                    }
                }
            }
            
            if($isfree == 1){
               // 如果等于1 免去运费
               $freight = 0;
           }

            if (!$freight)
            {
                $store_row["postFree"]               = true;  //是否免运费
            }
            else
            {
                $store_row["postFree"]               = false;  //是否免运费

                $store_row["postFreeBalance"]        = abs($store_row["order_money_select_items"] - $post_free_max);     //还需 postFreeBalance 元即可免邮费
            }



            $store_row["freight"]                = $freight;  //节省运费
            $store_row["freightList"]                = $freightList; 

            

            $data_rows['items'][$i] = $store_row;

            $data_rows['transport_type_none_ids'] = $data_rows['transport_type_none_ids'] + $transport_type_id_none_row;
            $data_rows['delivery_item_none_row'] = $data_rows['delivery_item_none_row'] + $delivery_item_none_row;
        }

        @$data_rows['can_delivery'] = !count($transport_type_id_none_row);

        return $data_rows;
    }


    /**
     * 配送区域判断及运费, 并修正最终数据
     *
     * 1、单品在一个订单中，运费规则计算
     * 2、配送区域问题
     *
     * @param  array $data_rows 最总数据
     * @param  int  $district_id  配送地区
     *
     * @return array $data_rows 格式化后的数据
     * @access public
     */
    public function calTransportFreight2($data_rows = array(), $district_id)
    {

        //@todo 频繁请求处理

        //$flag = $User_DeliveryAddressModel->setDefaultAddress($ud_id, $user_id);

        //@todo 是否在配送区域内
        $Store_TransportTypeModel = Store_TransportTypeModel::getInstance();

        //不可以配送的 运费设置
        $data_rows['transport_type_none_ids'] = array();
        $data_rows['delivery_item_none_row']  = array();

        //1、使用同一个运费模板的商品，将件数/数量/体积累加之后再计算运费
        //当我同时购买2件商品A和2件商品B，因为这两款商品都使用同一个运费模板，则只使用其中一款商品的首件运费，其余商品直接按照续件的运费进行计算

        //2、采用不同运费模板，但采用相同计费方式，如同为按件数/数量/体积计费
        //当我同时购买2件商品A和2件商品C，这两款商品都是按照件数计算运费，但使用的是不同的运费模板，则淘宝会比较这两款商品中首件的运费，选择首件运费最大的费用作为首件费用（商品C首件运费20元），然后忽略商品A的首件运费，商品A全部按照该商品的续件费用进行计算运费

        //3、采用不同的运费模板和不同的计费方法
        //当我同时购买2件商品A和2kg商品D，商品A按照件数计算运费，商品D按照重量计算运费，则淘宝会比较这两款商品中首件（首公斤）的运费，选择首件（首公斤）运费最大的费用作为首件（首公斤）费用（商品D首公斤运费12元）然后忽略商品A的首件运费，商品A全部按照该商品的续件费用进行计算运费,



        //活动可能影响，重新计算价格
        foreach ($data_rows['items'] as $i => $store_row)
        {
            //不配送区域
            $transport_type_id_none_row = array();
            $delivery_item_none_row     = array();

            $freight = 0;

            //todo 此处免运费，传递的是$transport_type中的设置， 则默认代表为订单了， 未来可以优化。
            $post_free_max = 0;

            //数据处理，将采用统一运费模板的商品合并
            $transport_type_row = array();

            foreach ($store_row['tt_ids'] as $transport_type_id=> $quantity )
            {

                $type_freight = $Store_TransportTypeModel->calFreight($transport_type_id, $district_id, $quantity, $store_row["order_money_select_items"], $post_free_max);

                if (false === $type_freight)
                {
                    //配送不到这个区域，提示删除商品
                    $transport_type_id_none_row[] = $transport_type_id;
                }
                else
                {
                    $freight = $freight + $type_freight;
                }
            }

            {
                //配送区域无货设置；
                if ($transport_type_id_none_row)
                {
                    foreach ($store_row['items'] as $item_index=>$item_row)
                    {
                        if ($item_row['cart_select'] && $item_row['is_on_sale'])
                        {
                            //配送区域 库存问题。
                            $store_row['items'][$item_index]['show_oos']          = in_array($item_row['transport_type_id'], $transport_type_id_none_row);
                            $delivery_item_none_row[] = $store_row['items'][$item_index];


                            //礼品
                            if (isset($item_row['pulse_gift_cart']) && $item_row['pulse_gift_cart'])
                            {
                                foreach ($item_row['pulse_gift_cart'] as $id=>$pulse_gift_cart)
                                {
                                    //配送区域 库存问题。
                                    $store_row['items'][$item_index]['pulse_gift_cart'][$id]['show_oos']          = in_array($pulse_gift_cart['transport_type_id'], $transport_type_id_none_row);
                                    $delivery_item_none_row[] = $store_row['items'][$item_index]['pulse_gift_cart'][$id];
                                }
                            }
                        }

                        //单品加价购
                        if (isset($item_row['pulse_bargains_cart']) && $item_row['pulse_bargains_cart'])
                        {
                            foreach ($item_row['pulse_bargains_cart'] as $id=>$pulse_bargains_cart)
                            {
                                $store_row['items'][$item_index]['pulse_bargains_cart'][$id]['subtotal']          = $pulse_bargains_cart['item_sale_price'] * $pulse_bargains_cart['cart_quantity'];

                                if ($item_row['cart_select'] && $item_row['is_on_sale'])
                                {
                                    $store_row['items'][$item_index]['pulse_bargains_cart'][$id]['show_oos']          = in_array($pulse_bargains_cart['transport_type_id'], $transport_type_id_none_row);
                                    $delivery_item_none_row[] = $store_row['items'][$item_index]['pulse_bargains_cart'][$id];
                                }
                            }
                        }

                    }
                }
            }


            if (!$freight)
            {
                $store_row["postFree"]               = true;  //是否免运费
            }
            else
            {
                $store_row["postFree"]               = false;  //是否免运费

                $store_row["postFreeBalance"]        = abs($store_row["order_money_select_items"] - $post_free_max);     //还需 postFreeBalance 元即可免邮费
            }

            $store_row["freight"]                = $freight;  //节省运费



            $data_rows['items'][$i] = $store_row;

            $data_rows['transport_type_none_ids'] = $data_rows['transport_type_none_ids'] + $transport_type_id_none_row;
            $data_rows['delivery_item_none_row'] = $data_rows['delivery_item_none_row'] + $delivery_item_none_row;
        }

        @$data_rows['can_delivery'] = !count($transport_type_id_none_row);

        return $data_rows;
    }
    /**
     * 计算免单金额
     *
     * 1、单品在一个订单中，运费规则计算
     * 2、配送区域问题
     *
     * @param  array $data_rows 最总数据
     * @param  int  $ud_id  配送地区
     *
     * @return array $data_rows 格式化后的数据
     * @access public
     */
    public function calFreeFreight($data_rows = array())
    {

        //@todo 频繁请求处理

        //$flag = $User_DeliveryAddressModel->setDefaultAddress($ud_id, $user_id);

        //@todo 是否在配送区域内
        $Store_TransportTypeModel = Store_TransportTypeModel::getInstance();

        //活动可能影响，重新计算价格
        foreach ($data_rows['items'] as $i => $store_row)
        {

            //todo 此处免运费，传递的是$transport_type中的设置， 则默认代表为订单了， 未来可以优化。
            $post_free_max = 0;

            foreach ($store_row['tt_ids'] as $transport_type_id=>$quantity)
            {
                $transport_type_row = $Store_TransportTypeModel->getOne($transport_type_id);

                if ($transport_type_row['transport_type_free'])
                {
                    $post_free_max = max($post_free_max, 0);
                }
                else
                {
                    $post_free_max = max($post_free_max, $transport_type_row['transport_type_freight_free']);
                }
            }




            if ($post_free_max <= $store_row["order_money_select_items"])
            {
                $store_row["postFree"]               = true;  //是否免运费
            }
            else
            {
                $store_row["postFree"]               = false;  //是否免运费

                $store_row["postFreeBalance"]        = abs($store_row["order_money_select_items"] - $post_free_max);     //还需 postFreeBalance 元即可免邮费
            }

            $store_row["freight"]                = 0;  //节省运费


            $data_rows['items'][$i] = $store_row;
        }

        return $data_rows;
    }

    public function calUnUsedVoucher($data_rows, $user_id)
    {
        //优惠券
        $column_row                     = array();
        $column_row['user_id']          = $user_id;

        //
        $store_ids = array();
        $store_order_money_row = array(); //订单金额

        foreach ($data_rows['items'] as $store_item){
            $store_ids[] = $store_item['store_id'];
            $store_order_money_row[$store_item['store_id']] = $store_item['productMoneySelGoods'];
        }

        $column_row['store_id']          = array_unique($store_ids);
        $column_row['voucher_state_id'] = StateCode::VOUCHER_STATE_UNUSED;//可用的的优惠券
        $User_VoucherModel              = User_VoucherModel::getInstance();
        $voucher_list                 = $User_VoucherModel->getLists($column_row, array('voucher_subtotal'=>'DESC'));


        //趁着机会，格式化到店铺下面。
        $store_voucher_rows = array();

        //过滤掉不可使用的优惠券，
        foreach ($voucher_list['items'] as $key=>$item) {

            if ($item['voucher_state_id'] != StateCode::VOUCHER_STATE_UNUSED || $store_order_money_row[$item['store_id']] < $item['voucher_subtotal'])
            {
                unset($voucher_list['items'][$key]);
            }
            else
            {
                $store_voucher_rows[$item['store_id']][] = $item;
            }
        }

        $data = $this->calUnUsedRedenvelopes($data_rows, $user_id);

        foreach ($data as $k=>$v)
        {
//            $data[$v['store_id']][] = $v;
//            unset($data[$k]);//这只写法是为了过滤掉一些店铺ID刚好等于K值的么？
            $newdata[$v['store_id']][] = $v;
        }

        //是否满足使用额度过滤判断
        foreach ($data_rows['items'] as $id=>$store_item){
            if (isset($store_voucher_rows[$store_item['store_id']]))
            {
                $data_rows['items'][$id]['voucher_items'] = $store_voucher_rows[$store_item['store_id']];
            }
            else
            {
                $data_rows['items'][$id]['voucher_items'] = array();
            }
            if (isset($newdata[$store_item['store_id']]))
            {
                $data_rows['items'][$id]['new_voucher_items'][] = $newdata[$store_item['store_id']];
            }
            else
            {
                $data_rows['items'][$id]['new_voucher_items'][] = [];
            }
            $data_rows['items'][$id]['new_voucher_items'][] = $newdata[10001];
            $data_rows['items'][$id]['new_voucher_items'] = array_merge( $data_rows['items'][$id]['new_voucher_items'][0], @$data_rows['items'][$id]['new_voucher_items'][1]);
        }
        // print_r($data);die;
        $data_rows['items'][0]['new_voucher_items'] = $data;
        $data_rows['voucher_items'] = array_values(array_filter($voucher_list['items']));
        return $data_rows;
    }

    public function calUnUsedRedenvelopes($data_rows, $user_id)
    {
        //红包
        $column_row                     = array();
        $column_row['user_id']          = $user_id;
        //
        $store_ids = array();
        $store_order_money_row = array(); //订单金额

        foreach ($data_rows['items'] as $store_item){
            $store_ids[] = $store_item['store_id'];
            $store_order_money_row[$store_item['store_id']] = $store_item['productMoneySelGoods'];
            $store_order_money_row_s[10001]=$store_item['productMoneySelGoods'];
        }

        $column_row['redenvelopes_state_id'] = StateCode::VOUCHER_STATE_UNUSED;//可用的红包
        $column_row['redenvelopes_end_date:>='] = date("Y-m-d H:i:s");//可用的红包
        $User_RedenvelopesModel             = User_RedenvelopesModel::getInstance();
        $redenvelopes_list                 = $User_RedenvelopesModel->getLists($column_row);

        //趁着机会，格式化到店铺下面。
        $store_redenvelopes_rows = array();
        $store_id=  array_column($redenvelopes_list['items'], 'store_id');

        // print_r($redenvelopes_list);die;
        //过滤掉不可使用的红包，
        foreach ($redenvelopes_list['items'] as $key=>$item)
        {
            if ($item['redenvelopes_state_id'] != StateCode::VOUCHER_STATE_UNUSED)
            {
                unset($redenvelopes_list['items'][$key]);
                continue;
            }
            if($item['store_id'] == 0 && $data_rows['orderSelMoneyAmount']< $item['redenvelopes_subtotal'])
            {
                unset($redenvelopes_list['items'][$key]);
                continue;
            }


            if( $item['store_id'] != 10001  && $item['store_id'] != 0 && $store_order_money_row[$item['store_id']] < $item['redenvelopes_subtotal'])
            {
                // 店铺优惠券
                unset($redenvelopes_list['items'][$key]);
                continue;
            }

            if( $item['store_id'] == 10001 && $store_order_money_row_s[$item['store_id']] < $item['redenvelopes_subtotal'] )
            {

                unset($redenvelopes_list['items'][$key]);
                continue;
            }

            $store_redenvelopes_rows[$item['store_id']][] = $store_order_money_row;
        }

        //是否满足使用额度过滤判断
        foreach ($data_rows['items'] as $id=>$store_item){
            if (isset($store_redenvelopes_rows[$store_item['store_id']]))
            {
                $data_rows['items'][$id]['redenvelopes_items'] = $store_redenvelopes_rows[$store_item['store_id']];
            }
            else
            {
                $data_rows['items'][$id]['redenvelopes_items'] = array();
            }
        }
        // //订单是否属于所属商品分类过滤判断
        foreach ($redenvelopes_list['items'] as $key=>$item)
        {
            $activity_ids[]=$item['activity_id'];
        }

        $redenvelopes['activity_id']=$activity_ids;
        $data_activity= Store_ActivityBaseModel::getInstance()->getLists($redenvelopes);
        //取出product_id
        foreach ($data_rows['items'] as $table ) {foreach ($table['items'] as $row) {$arr[]=$row;}}
        $product_id = array_column($arr, 'product_id');
        $product_rows      = Product_IndexModel::getInstance()->get($product_id);
        //获取商品所属分类
        foreach ($product_id as $id)
        {
            $category_id[$product_rows[$id]['store_id']][]=$product_rows[$id]['category_id'];
        }
        //获取活动限制的分类id
        foreach ($data_activity['items'] as $activity_rule)
        {
            if($activity_rule['activity_rule']['store_category_ids']){

                $store_category_ids=explode(',',$activity_rule['activity_rule']['store_category_ids']);
                $cate_ids_can=Base_ProductCategoryModel::getInstance()->getCategoryIdByParentId($store_category_ids);
                $cate_ids_can+=$store_category_ids;
                //获取活动限制的分类id
                if($activity_rule['store_id']==0){
                    $like_cate=array_intersect(current($category_id),$cate_ids_can);
                    //可用分类不存在就释放优惠券
                    if(!$like_cate)
                    {
                        foreach($redenvelopes_list['items'] as $key_num=>$val_num){
                            if($val_num['activity_id']==$activity_rule['activity_id']){
                                unset($redenvelopes_list['items'][$key_num]);
                            }
                        }
                    }
                }else{
                    $like_cate=array_intersect($category_id[$activity_rule['store_id']],$cate_ids_can);
                    //可用分类不存在就释放优惠券
                    if(!$like_cate)
                    {
                        foreach($redenvelopes_list['items'] as $key_num=>$val_num){
                            if($val_num['activity_id']==$activity_rule['activity_id']){
                                unset($redenvelopes_list['items'][$key_num]);
                            }
                        }
                    }
                }
            }
        }
        $data_rows= array_values(array_filter($redenvelopes_list['items']));

        return $data_rows;
    }
    /**
     * item info 基础数据， 活动的通过活动修正。
     *
     * @param  array $item_row SKU数据
     * @param  array $chain_item_rows 门店商品信息
     *
     * @return array $data 返回的查询内容
     * @access public
     */
    public static function fixCartItemRow($item_row=array(), $chain_item_row = array())
    {
        /*
        product_id    ：  product_id
        cart_type    ：  cart_type
        product_image    ：  product_image
        product_url    ：  product_url
        item_id    ：  item_id
        show_product_cart_ttl    ：  show_product_cart_ttl        //显示购物车下单有效时间
        cart_ttl    ：  cart_ttl
        item_sale_price    ：  item_sale_price                           //促销后销售单价
        item_key    ：  item_str_id
        num    ：  cart_quantity
        cart_select    ：  cart_select
        subtotal    ：  subtotal
        show_oos    ：  show_oos       //售罄  out of stock  无库存
        show_open_activity_status    ：  show_open_activity_status
        show_open_activity_time    ：  show_open_activity_time
        is_over_ttl    ：  is_over_ttl
        no_link    ：  no_link
        show_type    ：  show_type
        show_typename    ：  show_type_name
        adapt_str    ：  adapt_str
        */


        $item_row['product_id']      = $item_row['product_id'];
        //$item_row['product_item_name']      = $item_row['product_name'] . ' ' .  implode(' ', (array)$item_row['item_name']);
        $item_row['product_item_name']      = implode(' ', (array)$item_row['item_name']);
        //$item_row['product_name']      = $item_row['product_name'] . implode(' ', (array)$item_row['item_name']);

        $item_row['cart_type_id']           = $item_row['cart_type'];
        $item_row['cart_type']           = "buy";//$item_row['cart_type'];
        $item_row['product_image']         = $item_row['product_image'];
        $item_row['product_url']          = url('Product', 'detail', null, '', array('item_id'=>$item_row['item_id']));
        $item_row['item_id']           = $item_row['item_id'];
        $item_row['show_product_cart_ttl'] = false;   //显示购物车下单有效时间
        $item_row['cart_ttl']           = @$item_row['cart_ttl'];


        $item_row['item_sale_price']     = $item_row['item_unit_price']; //促销后销售单价
        $item_row['buy_limit']           = $item_row['item_quantity'];
        if ($chain_item_row) {
            $item_row['item_sale_price'] = $chain_item_row['chain_item_unit_price'];
            $item_row['buy_limit']       = $chain_item_row['chain_item_quantity'];
        }

        //供应链商品
        if(!empty($item_row['sku_ids'])){
            $item_row['buy_limit']       = 1000;
        }

        //file_put_contents("88889.txt",json_encode($item_row), FILE_APPEND);


        $item_row['can_change_num']    = true;
        $item_row['item_key']            = sprintf("%d_0_%s", $item_row['item_id'], $item_row['cart_type']);  //"8888888_0_bargain_2794_per_1_sale_2160300025";
        $item_row['num']               = $item_row['cart_quantity'];

        $item_row['is_on_sale']        = Product_BaseModel::ifOnSale($item_row);
        $item_row['cart_select']        = $item_row['is_on_sale'] ? @$item_row['cart_select'] : 0;

        //$item_row['buy_limit']         = min(max(1, intval(@$item_row['product_buy_limit'])), $item_row['item_quantity']);
        $item_row['subtotal']          = $item_row['item_sale_price'] * $item_row['cart_quantity'];  //活动修正
        $item_row['can_delete']        = true;


        $item_row['policy_discountrate']   = 100; // 价格策略折扣率%
        $item_row['policy_discount_amount']  = 0; // 价格策略优惠  负数
        $item_row['item_discount_amount']  = 0; // 优惠金额  负数   // 总优惠金额， 可以使用原价*数量 - 最终subtotal

        $item_row['show_oos']           = false;  //售罄  out of stock  无库存
        $item_row['show_open_activity_status'] = false;
        $item_row['show_open_activity_time']   = false;
        $item_row['is_over_ttl']     = false;
        $item_row['show_type']          = "buy";
        $item_row['no_link']            = false;
        $item_row['show_typename']      = "";
        $item_row['adapt_str']          = "";

        $item_row['del_confirm'] = "确定删除吗？";
        $item_row['show_sub'] = false;  // 在pulse中显示

        $item_row['pulse_discount'] = array();
        $item_row['pulse_gift'] = array();
        $item_row['pulse_reduction'] = array();
        $item_row['pulse_bargains'] = array();

        $item_row['pulse_bargains_cart'] = array();
        $item_row['pulse_gift_cart'] = array();




        /*
        $item_row["phoneCartConfig"] = false;
        $item_row["isContract"] = false;
        $item_row["del_confirm"] = "该商品参与了优惠活动，删除后有可能无法获得优惠商品，确定删除吗？";
        $item_row["properties"] = [
            "waterTap" =>  null,
            "wallMount" => null,
            "parent_item_key" => "2163100006_0_buy"
        ];
        */

        return $item_row;
    }

    /**
     * 计算价格策略影响的折扣
     *
     * @param  array $item_row SKU数据
     * @param  int $customer_level_id 商家客户等级
     *
     * @return array $item_row SKU数据
     * @access public
     */
    public static function fixPricePolicy($item_row, $customer_level_id)
    {
        //启用进销存客户管理
        if ($customer_level_id)
        {
            //计算用户价格策略
            $item_id = $item_row['item_id'];
            $store_id = isset($item_row['store_id']) ? $item_row['store_id'] : 0;
            $customer_level_id;

            $policy_row = array();

            if ($store_id)
            {
                $policy_row = Product_PricingPolicyLevelModel::getInstance()->findOne(array('item_id'=>$item_id, 'store_id'=>$store_id, 'customer_level_id'=>$customer_level_id));
            }

            if ($policy_row && $policy_row['policy_level_discountrate']>0)
            {
                //不同价格策略取最少，目前只考虑等级价格策略
                $item_row['policy_discountrate']   = $policy_row['policy_level_discountrate']; // 价格策略折扣率%
            }
            else
            {
                //采用默认优惠等级,
                $policy_row = Customer_LevelModel::getInstance()->getOne($customer_level_id);

                if ($policy_row && $policy_row['customer_level_discountrate']>0)
                {
                    $item_row['policy_discountrate']   = $policy_row['customer_level_discountrate']; // 等级折扣
                }
                else
                {
                    $item_row['policy_discountrate']   = 100; // 默认
                }

            }

            $policy_discountrate = max(0, min(100, $item_row['policy_discountrate']));


            $policy_discount_amount = $item_row['subtotal'] * abs(100 - $policy_discountrate) / 100; // 优惠金额
            $item_row['policy_discount_amount'] = $policy_discount_amount; // 优惠金额  负数
            $item_row['item_discount_amount'] = @$item_row['item_discount_amount'] + $policy_discount_amount; // 总优惠金额， 可以使用原价*数量 - 最终subtotal

            $item_row['subtotal'] = $item_row['subtotal'] - $policy_discount_amount;
            //end 计算用户价格策略
        }

        return $item_row;
    }



    /**
     * 批发市场分销商品信息修正。
     *
     * @param  array $cart_rows 购物车数据
     * @param  bool  $fix_flag  false 只修订价格，不重组数据 true 需要重组数据 进行拆单处理
     * @return array $cart_rows 返回的查询内容
     * @access public
     */
    public static function fixDistributorCartRows($cart_rows = array(),$fix_flag = false ){

        foreach ($cart_rows['items'] as $store_key => $cart_row)
        {
            $store_rows = array(); //重新构造的数据
            $store_row_tmp = $cart_row;
            unset( $store_row_tmp['items'] );
            foreach($cart_row['items'] as $item_key => $product_item_row)
            {
                //判断是否为一键代发货商品
                if($product_item_row['product_parent_id'] && $product_item_row['item_parent_id'] && $product_item_row['product_is_distribution'] == 1)
                {
                    $product_row = Product_BaseModel::getInstance()->getOne( $product_item_row['product_parent_id'] );
                    $store_id    = $product_row['store_id'];
                    //修正运费模板 应该为供应商的运费模板
                    if( !$store_rows[$store_id] ){
                        $store_rows[$store_id] = $store_row_tmp;
                    }
                    $product_item_row['transport_type_id'] = $product_row['transport_type_id'];
                    $store_rows[$store_id]['items'][] = $product_item_row;

                    //修正运费模板 应该为供应商的运费模板
                    $cart_rows['items'][$store_key][$item_key]['transport_type_id'] = $cart_row[$item_key]['transport_type_id'];

                }else{
                    if( !$store_rows[$cart_row['store_id']] ){
                        $store_rows[$cart_row['store_id']] = $store_row_tmp;
                    }
                    $store_rows[$cart_row['store_id']]['items'][] = $product_item_row;
                }
            }
            //如果一个店铺里面的商品来源于多个供应商 需要拆单处理
            if( $store_rows && count($store_rows) > 1 ){
                foreach ($store_rows as $key_id => $store_row)
                {
                    //冗余存储所有选中的item_id
                    $store_row['ids'] = array();
                    $store_row['tt_ids'] = array();
                    $store_row['activityDiscountMoney']  = 0;

                    $store_total = 0;
                    $store_points_total = 0;
                    $order_user_discount_amount = 0; //会员折扣
                    foreach ($store_row['items'] as $item_index=>$item_row)
                    {
                        if ($item_row['cart_select'] && $item_row['is_on_sale'])
                        {
                            $store_row['ids'][] = $item_row['item_id'];
                            $store_total = $store_total + $item_row['subtotal'];
                            $store_points_total = $store_points_total + $item_row['points_subtotal'];
                            $order_user_discount_amount += $item_row['order_user_discount_amount'];
                            //礼品
                            if (isset($item_row['pulse_gift_cart']) && $item_row['pulse_gift_cart'])
                            {
                                foreach ($item_row['pulse_gift_cart'] as $id=>$pulse_gift_cart)
                                {
                                    $store_row['ids'][] = $pulse_gift_cart['item_id'];
                                }
                            }

                            //活动满减
                            if (isset($item_row['pulse_reduction']) && $item_row['pulse_reduction'])
                            {
                                foreach ($item_row['pulse_reduction'] as $id=>$pulse_reduction)
                                {
                                    $store_row['activityDiscountMoney'] = $store_row['activityDiscountMoney'] + $pulse_reduction['reduceMoney'];
                                }
                            }
                        }
                        //单品加价购
                        if (isset($item_row['pulse_bargains_cart']) && $item_row['pulse_bargains_cart'])
                        {
                            foreach ($item_row['pulse_bargains_cart'] as $id=>$pulse_bargains_cart)
                            {
                                if ($item_row['cart_select']  && $item_row['is_on_sale'])
                                {
                                    $store_row['ids'][] = $pulse_bargains_cart['item_id'];
                                    $store_row['tt_ids'][$pulse_bargains_cart['transport_type_id']] = @$store_row['tt_ids'][$pulse_bargains_cart['transport_type_ids']] + $pulse_bargains_cart['cart_quantity'];
                                }
                            }
                        }
                    }

                    $store_row['order_user_discount_amount'] = $order_user_discount_amount;

                    //店铺满减
                    foreach ($store_row['activitys']['reduction'] as $reduction_row)
                    {
                        $store_row['activityDiscountMoney'] = $store_row['activityDiscountMoney'] + $reduction_row['reduceMoney'] * $store_total / $cart_row['order_money_select_items'];
                    }

                    //优惠券处理
                    $store_row["productMoney"]           = 0;
                    $store_row["orderMoney"]             = 0;
                    $store_row["productMoneySelGoods"]   = $store_total;
                    $store_row["orderUserDiscount"]      = array_sum(array_column($store_row['items'],'order_user_discount_amount'));
                    $store_row["order_money_select_items"]  = $store_total;
                    $store_row["postFree"]               = true;  //是否免运费
                    $store_row["freight"]                = '';  //节省运费
                    $store_row["postFreeBalance"]        = 0;     //还需 postFreeBalance 元即可免邮费
                    $store_row["store_order_money_select_items"] = $store_row["order_money_select_items"]; //拆单时有用
                    $store_row['ids'] = array_unique($store_row['ids']);

                    $store_rows[$key_id] = $store_row;

                }

                //确认订单页面不需要拆单 只需要重新计算运费和价格 在生成订单时才开始拆单 flag为true时 代表的是生成订单
                if( $fix_flag ){
                    unset( $cart_rows['items'][$store_key] ); //删除当前的数组
                    foreach ($store_rows as $data_row){
                        array_push($cart_rows['items'],$data_row);
                    }
                } else {
                    //因为存在保留小数位问题 似乎需要重新计算价格 这样可以保证确认订单页面和付款页面的价格没有误差  这里省略......
//                    $cart_rows['items'][$store_key]['activityDiscountMoney'] = array_sum(array_column($data_rows,'activityDiscountMoney'));
//                    $cart_rows['items'][$store_key]['productMoneySelGoods'] = array_sum(array_column($data_rows,'productMoneySelGoods'));
//                    $cart_rows['items'][$store_key]['orderUserDiscount']    = array_sum(array_column($data_rows,'orderUserDiscount'));
//                    $cart_rows['items'][$store_key]['order_money_select_items']    = array_sum(array_column($data_rows,'order_money_select_items'));
                }
            }
        }

        $cart_rows['items'] = array_values($cart_rows['items']);
        return $cart_rows;
    }

    /**
     * 添加购物车，一次添加一条。
     *
     * @param  int $user_id       用户id
     * @param  int $item_id       物品Id
     * @param  int $cart_quantity 数量
     * @param  int $cart_type     1:购买  2:积分兑换
     * @param  int $activity_id   活动id来源
     * @param  int $activity_item_id   活动前置条件商品id
     * @param  int $declare_id   申报关联订单
     *
     * @return bool $flag 是否成功
     * @access public
     */
    public function addCart($user_id, $item_id, $cart_quantity = 1, $cart_type = 1, $activity_id = 0, $activity_item_id=0,$is_mp,$micro_store_id,$declare_id = 0)
    {
        $flag = false;

        if ($product_row = $this->checkCartData($user_id, $item_id, $cart_quantity, $cart_type, $activity_id))
        {
            //判断是新增还是更新

            //赠品只能选一个SKU
            if ($cart_type == User_CartModel::CART_TYPE_GIFT)
            {
                $cart_row = $this->findOne(array('user_id'=>$user_id, 'activity_id'=>$activity_id, 'activity_item_id'=>$activity_item_id));
            }
            else
            {
                $cart_row = $this->findOne(array('user_id'=>$user_id, 'item_id'=>$item_id, 'activity_id'=>$activity_id, 'activity_item_id'=>$activity_item_id));
            }
            
            $Product_ItemModel = new Product_ItemModel();
            $where = array();
            $where["item_id"] =  $item_id;
            $item = $Product_ItemModel -> findOne($where);
            if($item){

            }else{
                throw new Exception(__('商品已下架或不存在'));
                return false ;
            }
            $item_quantity = $item["item_quantity"] ;

           
            if($item_quantity>0){

            }else{
                throw new Exception(__('商品库存不足'));
                return false ;
            }
            


            if ($cart_row)
            {
                $cart_id       = $cart_row['cart_id'];

                //赠品只能选一个SKU
                if ($cart_type == User_CartModel::CART_TYPE_GIFT)
                {
                    $data_row['item_id']   = $item_id;
                    $data_row['cart_select']   = 1;

                    if ($cart_quantity)
                    {
                        $data_row['cart_quantity'] = $cart_quantity;
                    }
                }
                else
                {
                    $data_row['cart_quantity'] = $cart_quantity + $cart_row['cart_quantity'];
                    $data_row['cart_select']   = 1;
                }
                
                if($data_row['cart_quantity'] > $item_quantity){
                    throw new Exception(__('商品库存不足'));
                    return false ;
                    $data_row['cart_quantity'] = $item_quantity ;
                }


                $flag = $this->edit($cart_id, $data_row);
            }
            else
            {
                $data_row['user_id']       = $user_id;
                $data_row['store_id']      = $product_row['store_id'];
                $data_row['item_id']       = $item_id;
                $data_row['cart_quantity'] = $cart_quantity;
                $data_row['cart_type']     = $cart_type;
                $data_row['activity_id']   = $activity_id;
                $data_row['activity_item_id']   = $activity_item_id;
                $data_row['cart_select']   = 1;
                $data_row['cart_time']     = time();
                $data_row['is_mp']      = $is_mp;
                $data_row['micro_store_id'] = $micro_store_id;
                //TODO 2024-12-24 购物车添加申报订单id
                $data_row['declare_id'] = $declare_id;
                unset($data_row['cart_id']);
              
                if($data_row['cart_quantity'] > $item_quantity){
                    throw new Exception(__('商品库存不足'));
                    return false ;
                    $data_row['cart_quantity'] = $item_quantity ;
                }
                

                $flag = $this->add($data_row, true);
            }
        }

        return $flag;
    }



    public function addDeclareCart($user_id, $item_id, $cart_quantity = 1, $cart_type = 1, $activity_id = 0, $activity_item_id=0,$is_mp,$micro_store_id,$declare_id = 0)
    {
        $flag = false;

        if ($product_row = $this->checkCartData($user_id, $item_id, $cart_quantity, $cart_type, $activity_id))
        {
            //判断是新增还是更新

            //赠品只能选一个SKU

            $cart_row = $this->findOne(array('user_id'=>$user_id, 'item_id'=>$item_id, 'activity_id'=>$activity_id, 'activity_item_id'=>$activity_item_id));


            $Product_ItemModel = new Product_ItemModel();
            $where = array();
            $where["item_id"] =  $item_id;
            $item = $Product_ItemModel -> findOne($where);
//            if($item){
//
//            }else{
//                throw new Exception(__('商品已下架或不存在'));
//                return false ;
//            }
            $item_quantity = $item["item_quantity"] ;

            //非供应链商品
//            if(empty($product_row['sku_ids']))
//            {
//                if($item_quantity>0){
//
//                }else{
//                    throw new Exception(__('商品库存不足'));
//                    return false ;
//                }
//            }


            if ($cart_row)
            {
                $cart_id       = $cart_row['cart_id'];

                //赠品只能选一个SKU

                    $data_row['cart_quantity'] = $cart_quantity + $cart_row['cart_quantity'];
                    $data_row['cart_select']   = 1;


//                if(empty($product_row['sku_ids']))
//                {
//                    if($data_row['cart_quantity'] > $item_quantity){
//                        throw new Exception(__('商品库存不足'));
//                        return false ;
//                        $data_row['cart_quantity'] = $item_quantity ;
//                    }
//                }


                $flag = $this->edit($cart_id, $data_row);
            }
            else
            {
                $data_row['user_id']       = $user_id;
                $data_row['store_id']      = $product_row['store_id'];
                $data_row['item_id']       = $item_id;
                $data_row['cart_quantity'] = $cart_quantity;
                $data_row['cart_type']     = $cart_type;
                $data_row['activity_id']   = $activity_id;
                $data_row['activity_item_id']   = $activity_item_id;
                $data_row['cart_select']   = 1;
                $data_row['cart_time']     = time();
                $data_row['is_mp']      = $is_mp;
                $data_row['micro_store_id'] = $micro_store_id;
                //TODO 2024-12-24 购物车添加申报订单id
                $data_row['declare_id'] = $declare_id;
                unset($data_row['cart_id']);
//                if(empty($product_row['sku_ids'])){
//                    if($data_row['cart_quantity'] > $item_quantity){
//                        throw new Exception(__('商品库存不足'));
//                        return false ;
//                        $data_row['cart_quantity'] = $item_quantity ;
//                    }
//                }

                $flag = $this->add($data_row, true);
            }
        }

        return $flag;
    }

    /**
     * 更改购物车数量， 判断数据合法性
     *
     * @param mix   $cart_id   主键
     * @param array $field_row key=>value数组
     *
     * @return array $product_row 商品信息
     * @access public
     */
    public function checkCartData($user_id, $item_id, $cart_quantity = 1, $cart_type = 1, $activity_id = 0)
    {
        $product_row = Product_BaseModel::getInstance()->getProductItemOne($item_id);

        //添加检测逻辑，判断一遍。

        //判断该件商品是否为虚拟商品，若为虚拟商品则加入购物车失败
        if ($product_row['is_virtual'])
        {
            throw new Exception(__('服务类商品不可以添加到购物车'));
        }

        //判断购物车中是否存在该商品

        //查询该用户是否已购买过该商品

        //如果有限购数量就计算还剩多少可购买的商品数量
        //$ProductModel->checkBuyLimit($item_id, $cart_quantity);

        //throw new Exception(sprintf(_('每人最多可购买%s件该商品'), $common_base['common_limit']));

        return $product_row;
    }



    /**
     * 更改购物车数量， 将最终数据传递过来
     *
     * @param  int $user_id       用户id
     * @param  int $item_id       物品Id
     * @param  int $cart_quantity 数量
     * @param  int $cart_type     1:购买  2:积分兑换
     * @param  int $activity_id   活动id来源
     * @param  int $activity_item_id   活动前置条件商品id
     *
     * @return bool $flag 是否成功
     * @access public
     */
    public function editGiftQuantity($user_id, $item_id, $cart_quantity = null, $cart_type = 1, $activity_id = 0, $activity_item_id=0)
    {
        $flag = false;

        if ($product_row = $this->checkCartData($user_id, $item_id, $cart_quantity, $cart_type, $activity_id))
        {
            //判断是新增还是更新

            //赠品只能选一个SKU
            $cart_row = $this->findOne(array('user_id'=>$user_id, 'activity_id'=>$activity_id, 'activity_item_id'=>$activity_item_id));

            if ($cart_row)
            {
                $cart_id       = $cart_row['cart_id'];

                $data_row['item_id']   = $item_id;
                $data_row['cart_select']   = 1;

                if (null !== $cart_quantity)
                {
                    $data_row['cart_quantity']   = $cart_quantity;
                }

                $flag = $this->edit($cart_id, $data_row);
            }
            else
            {
                $data_row['user_id']       = $user_id;
                $data_row['store_id']      = $product_row['store_id'];
                $data_row['item_id']       = $item_id;
                $data_row['cart_quantity'] = $cart_quantity;
                $data_row['cart_type']     = $cart_type;
                $data_row['activity_id']   = $activity_id;
                $data_row['activity_item_id']   = $activity_item_id;
                $data_row['cart_select']   = 1;
                $data_row['cart_time']     = time();

                $flag = $this->add($data_row, true);
            }
        }

        return $flag;
    }

    /**
     * 更改购物车数量， 将最终数据传递过来， 可以取代addCart。
     *
     * @param mix   $cart_id   主键
     * @param array $field_row key=>value数组
     *
     * @return bool $update_flag 是否成功
     * @access public
     */
    public function saveCart($field_row = array(), $flag = true)
    {
        //前台设定数据不能为0， 如果为0，则前台提示走删除请求

        //添加检测逻辑，判断一遍。

        if ($product_row = $this->checkCartData($user_id, $item_id, $cart_quantity, $cart_type, $activity_id))
        {
            $product_row['store_id'];

            $update_flag = $this->save($field_row);
        }


        return $update_flag;
    }


    /**
     * 删除操作
     *
     * @param int $config_key
     *
     * @return bool $del_flag 是否成功
     * @access public
     */
    public function removeCart($cart_id)
    {
        $del_flag = $this->remove($cart_id);

        return $del_flag;
    }

    /**
     * 生成订单数据，结算checkout预览及生成订单, 理论上属于订单模块
     *
     * 1、购物车中商品基本信息读取
     * 2、格式化数据（阶梯价计算等等），店铺数据分组，商品仓库分组
     * 3、活动数据、优惠折扣团购等等
     * 4、活动商品数据满赠满减、加价购、换购等等
     * 5、根据选择，计算订单信息，将上一步权限验证并将结果计入数据中, 店铺商品总价 = 加价购商品总价 + 购物车非活动商品总价（按照限时折扣和团购价计算）
     * 6、
     * 7、结算使用部分
     * 7.1、可用店铺优惠券、店铺礼品卡、店铺红包
     * 7.2、可用平台红包、平台优惠券、礼品卡
     * 7.3、最终折扣计算(最终支付价格打折)
     * 7.4、计算每样商品的佣金
     * 7.5、计算最终运费，运费根据重量计费，同一店铺一次发货，商品独立计算快递费用不合理。
     * 9、计算总价
     * 9、
     *
     * @param  array $cart_id_row 选中的购物车id
     *
     * @access public
     */
    public function checkout($cart_id_row = array())
    {
        $rows = $this->get($cart_id_row);

        $data = $this->formatCartRows($rows);
        //阶梯价

        //
        return $data;
    }

    /**
     * 检测商品限购
     * @param  int $item_id 商品ID
     * @param  int $cart_quantity 购买数量
     * @access public
     */
    public function checkBuyLimit($item_id, $cart_quantity = 0 ,$item_limit = 0,$activity_id = 0){
        $user_id = Zero_Perm::getUserId();

        $actype = 1 ; // 默认
        if(s("ctl") == "User_Order" && s("met") == "add"){
            $actype = 2 ; // 提交订单的操作
        }
        $order_time = "";
         // 如果有活动就用活动的开始时间 和结束时间为准
        // 以编辑商品的最新时间为准
        $item_row = Product_ItemModel::getInstance()->getOne($item_id);
        $index_row = Product_BaseModel::getInstance()->getOne($item_row['product_id']);
        $product_add_time = $index_row["product_sale_time"] ;
        if(!$product_add_time ){
             $product_add_time = $index_row["product_add_time"] ;
        }
        $order_time = $product_add_time ;

        if($activity_id >0){

        }else{
          // 如果活动ID不存在
            $info_row = Product_InfoModel::getInstance()->getOne($item_row['product_id']);
           // 限购的商品数量
            $product_buy_limit = $info_row['product_buy_limit'];

            $curtime = date("Y-m-d H:i:s");
            $where = array();
            $where["item_id"] = $item_id;
            $where["activity_item_starttime:<="] =  $curtime;
            $where["activity_item_endtime:>="] =  $curtime;
            $activity_item = Store_ActivityItemModel::getInstance()->findOne($where);

            if($activity_item){
                 $actid =$activity_item["activity_id"];
                 $where = array();
                 $where["activity_id"] = $actid;
                 $activity_base = Store_ActivityBaseModel::getInstance()->findOne($where);
                 if($activity_base){

                   if($activity_base["activity_type_id"] == StateCode::ACTIVITY_TYPE_FLASHSALE){
                       // 限时秒杀
                     // 限时秒杀有个时间专场的问题
                        $activity_period = $activity_base["activity_period"];
                        $activity_rule = $activity_base["activity_rule"];
                        $actDuration = $activity_rule["actDuration"] ;
                        if($activity_period != "00:00"){
                           $activity_period = strpos($activity_period,":00") >0 ? $activity_period : $activity_period.":00";
                        }
                        // 时间段
                        $prochtimes = Store_ActivityBaseModel::getPeriodByTime();
                        $stime = $activity_item["activity_item_starttime"];
                        $etime = $activity_item["activity_item_endtime"];
                        if(isset($prochtimes[$activity_period])){
                            // 开始时间
                            $stime =  strtotime(date("Y-m-d ". $prochtimes[$activity_period]["stime"]));
                            // 结束时间
                            $etime =  strtotime(date("Y-m-d ". $prochtimes[$activity_period]["etime"]));
                            if($activity_rule["actDuration"] >0){
                                // 如果秒杀时长设置了，结束时间以秒杀时长为准
                                $etime = $stime + $activity_rule["actDuration"]*60*60;
                            }
                        }
                        $ctime = time();
                        if(isset($activity_base["activity_rule"]) && $ctime <=$etime && $ctime>=$stime){
                            if($activity_rule["limitType"] && $activity_rule["limitType"] == "2" && $activity_rule["limitQuantity"])
                            {
                                // 活动的限购数量
                                $product_buy_limit = $activity_rule["limitQuantity"] ;
                                $activity_id =  $actid  ;

                            }
                        }

                    }

               }
            }
        }
        
        // 限购的数量
        $sum_item_limit = 0 ;

        if($item_limit >0){
             $product_buy_limit = $item_limit ; 
        }
        if($product_buy_limit >0){
            $sum_item_limit =  $product_buy_limit  ;
        }else{
            // 不需要限购
            return true ;
        }

        if($activity_id >0){

            $Store_ActivityItemModel = Store_ActivityItemModel::getInstance();
            $where = array();
            $where["item_id"] = $item_id ;
            $where["activity_id"] = $activity_id ;
            $activity_item_rows = $Store_ActivityItemModel->findOne($where);
            if($activity_item_rows){
                $order_time = $activity_item_rows["activity_item_starttime"];
            }

        }

        //已经购买数量 已经删除的订单不予考虑 退款退货的订单不予考虑
        $purchased_num = 0;
        $where = array();
        $where["item_id"] = $item_id ;
        $where["buyer_id"] = $user_id ;
        $where["activity_id"] = $activity_id;
        $order_item_rows = Order_ItemModel::getInstance()->find($where);
        if($order_item_rows ){
            $order_id_rows = array_column_unique($order_item_rows,'order_id');
            $where = array();
            $where["order_id"] =  $order_id_rows ;
            $where["order_state_id:!="] =  StateCode::ORDER_STATE_CANCEL ;
            if($order_time){
               $where["order_time:>="] =$order_time ;
            }
            $order_rows = Order_BaseModel::getInstance()->find($where);
            foreach ($order_item_rows as $key => $item_row) {
                if( $order_rows[$item_row['order_id']] ){
                    // 订单中，有效的数量
                    $purchased_num += $item_row['order_item_quantity'];
                }
            }
        }
        
        // 如果结算付款，不计算购物车数量
        if($actype == "2"){
              $total_num = $purchased_num + $cart_quantity;
              if($total_num >$sum_item_limit && $sum_item_limit >0){
                // 下单的时候超出了购买数量
                return false;
              }
            return true ;
        }

        //购物车里的数量
        $cart_num = 0;
        $where = array();
        $where["item_id"] = $item_id ;
        $where["user_id"] = $user_id ;
        $cart_row = $this->findOne( $where);
        if( $cart_row ){
            $cart_num = $cart_row['cart_quantity'];
        }
        $total_num = $purchased_num + $cart_num + $cart_quantity;
        if($total_num >$sum_item_limit && $sum_item_limit >0){
                // 下单的时候超出了购买数量
                return false;
        }
        return  true ;

    }
    public function checkBuyItemOneLimit($item_id, $cart_quantity = 0 ){
        $user_id = Zero_Perm::getUserId();
         $order_item_rows = Order_ItemModel::getInstance()->find(array('item_id'=>$item_id,'buyer_id'=>$user_id));
        //已经购买数量 已经删除的订单不予考虑 退款退货的订单不予考虑
        $purchased_num = 0;
     if( $order_item_rows ){
         $order_id_rows = array_column_unique($order_item_rows,'order_id');
          $order_info_rows=Order_InfoModel::getInstance()->find(array('order_id'=>$order_id_rows,'buyer_user_id'=>$user_id,'order_is_paid'=>'3013'));
            $order_ids= array_column_unique($order_info_rows,'order_id');
            $order_rows = Order_BaseModel::getInstance()->find(array('order_id' => $order_ids));

            foreach ($order_item_rows as $key => $item_row) {
                if( $order_rows[$item_row['order_id']] ){
                    $purchased_num += $item_row['order_item_quantity'];
                }
            }
        }
        if($purchased_num>$cart_quantity)
        {
            return true;
         //return $purchased_num;
        }else{
            return false;
        }
   
    }

    public function checkBuyItemStock($item_id, $activity_id = 0 , $buy_limit = 0 ,$activity_starttime)
    {
        if($item_id && $activity_id && $buy_limit){

        }else{

            return true ;
        }
        if($buy_limit >0){

        }else{
            return true ;
        }
        //获取购买的秒杀商品总数量
        $total_num = 0;
        $purchased_num = 0;
        $order_item_rows=Order_ItemModel::getInstance()->find(array('item_id'=>$item_id,'activity_type_id'=>StateCode::ACTIVITY_TYPE_FLASHSALE,'order_item_time:>='=>$activity_starttime));
        if( $order_item_rows ){
            $order_id_rows = array_column_unique($order_item_rows,'order_id');
            $where = array();
            $where["order_id"] =  $order_id_rows ;
            $where["order_state_id:!="] =  StateCode::ORDER_STATE_CANCEL ;

            $order_rows = Order_BaseModel::getInstance()->find($where);

            foreach ($order_item_rows as $key => $item_row) {
                if( $order_rows[$item_row['order_id']] ){
                    $purchased_num += $item_row['order_item_quantity'];
                }
            }
        }
        //已购数量
        $total_num = $purchased_num;

        //如果库存大于0
        if( $buy_limit > 0 ){
            //$flag =  $total_num < $buy_limit ? true : false;
            $flag = true;
        } else {
            $flag = false;
        }
        return $flag;

    }

    public function checkBuyItemOneLimit2($item_id){
        $user_id = Zero_Perm::getUserId();
        $order_item_rows = Order_ItemModel::getInstance()->find(array('item_id'=>$item_id));
        //已经购买数量 已经删除的订单不予考虑 退款退货的订单不予考虑
        $purchased_num = 0;
        if( $order_item_rows ){
            $order_id_rows = array_column_unique($order_item_rows,'order_id');
            $order_info_rows=Order_InfoModel::getInstance()->find(array('order_id'=>$order_id_rows));
            $order_ids= array_column_unique($order_info_rows,'order_id');
        
            $order_rows = Order_BaseModel::getInstance()->find(array('order_id' => $order_ids,'order_state_id:!=' => StateCode::ORDER_STATE_CANCEL));

            foreach ($order_item_rows as $key => $item_row) {
                if( $order_rows[$item_row['order_id']] ){
                    $purchased_num += $item_row['order_item_quantity'];
                }
            }
        }
        return $purchased_num;

    }

}

