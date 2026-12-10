<?php if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 订单详细信息-检索不分也行，cache模型
 *
 * @category   Framework
 * @package    Model
 * @author     Xinze <i@xinze.me>
 * @copyright  Copyright (c) 2017-05-10, Xinze
 * @version    1.0
 * @todo
 */
class Order_BaseModel extends Zero_Model
{
    public $_cacheName       = 'order';
    public $_tableName       = 'order_base';
    public $_tablePrimaryKey = 'order_id';
    public $_useCache        = false;
    
    public $fieldType = array();
    const CANCEL_TIME     = 24; // 默认取消时间 单位小时 24 小时 单位是小时
    const DEAD_RETURN_TIME  = 7; // 这个时间过后不能再申请售后操作了 单位是天

    
    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'order_base_cond' => array(
            'store_id' => null,
            'buyer_user_id' => null,
            'store_name' => null,
            'order_state_id' => null,
            'order_id' => null,
            'order_source_id' => null,
            'order_time' => null,
            'order_deal_time'=>null,
            'state_type'=>null,
            'is_jd_order' => null,
            'jd_tk_status' => null,
            'is_micro_order'=>null,
            'channel_id'=>null,
        )
    );
    
    public $_validateRules = array(
        'numeric' => array('order_payment_amount'),
        'date' => array('order_time'),
        'integer' => array(
            'store_id',
            'buyer_user_id'
        )
    );
    
    public $_validateLabels = array();
    
    
    /**
     * @param string $user User Object
     *
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id = 'shop_data', &$user = null)
    {
        $this->_useCache = false;
        
        $this->_tabelPrefix = TABLE_SHOP_DATA_PREFIX;
        parent::__construct($db_id, $user);
    }

    
    function getLatLng($address){
        $headerArray =array("Content-type:application/json;","Accept:application/json");
        $url = "https://apis.map.qq.com/ws/geocoder/v1/?address=.$address.&key=D7ABZ-QT6C6-N3OSG-MDWPA-PHHIT-6LBZB";
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch,CURLOPT_HTTPHEADER,$headerArray);
        $output = curl_exec($ch);
        curl_close($ch);
        $output = json_decode($output,true);
        return $output['result']['location'];
    }
    public function getAll($column_row)
    {
      $sql = 'SELECT * FROM '.$this->_tableName.' WHERE 1=1 ';

        if(!empty($column_row))
        {
            foreach ($column_row as $key=>$val){
                if($val){
                    if(strpos($key,':') !== false){
                        $cond = explode(':',$key);
                        if($cond[1] && $cond[1] != 'IN'){
                            $sql .= ' AND '.$cond[0].$cond[1].' "'.$val.'"';
                        }

                        if($cond[1] && $cond[1] == 'IN'){
                            if(empty($val)){
                                $val = -1;
                            }else{
                                $val = implode(',',$val);
                            }
                            $sql.= ' AND '.$cond[0].' IN ('.$val.')';
                        }
                    }else{
                        if(is_numeric($val)){
                            $sql .= ' AND '.$key.' = '.$val;
                        }if(is_array($val)){
                            $val = array_map('untrim', $val);
                            $val = implode(',',$val);
                            $sql .= " AND ".$key." IN (".$val.")";
                        }else{
                            $sql .= " AND ".$key." = '".$val."'";
                        }
                    }
                }
            }
        }

        $sql.='LIMIT 5000';
        $result = $this->sql->getAll($sql);
        // $field = '*';
        // $table="order_base";
        // $sql = "SELECT * FROM  {$this->_tableName}   WHERE order_time LIKE '%{$start_time}%'  LIMIT 5000";
        // $result = $this->sql->getAll($sql);
         $item_sql="SELECT * FROM  shop_order_item LIMIT 8000";
        $order_item = $this->sql->getAll($item_sql);
    
        // echo "<pre>"; print_r($order_item);die;
        foreach ($order_item as $key => &$row) { 
                $rs[$row['order_id']] = $row;
         }
        foreach ($result as $key => $value) {
           $result[$key]['item_name']=$rs[$value['order_id']]['item_name'];
        }
        return $result ;
    }

    /**
     *
     * @param array $cart_data 信息
     *
     * @param bool  $return_insert_id
     * @param bool  $replace
     * @return bool  是否成功
     * @throws Exception
     * @access public
     */
    public function addOrder(&$cart_data = array(), $return_insert_id = true, $replace = false)
    {
        $micro_store_id = s('micro_store_id');
        $rs_row   = array();
        $cart_data['is_paid'] = false;
        $store_message = r("store_message",array());


        //判断积分支付的积分是否足够，不够则提示。 使用第一种资源扩展字段。
        // 只有真的选了积分（>0）才走积分扣减；普通下单也会带 orderSelPointsAmount=0，此时 points(0) 返回 false 会误报「积分总换操作失败」
        if (isset($cart_data['orderSelPointsAmount']) && floatval($cart_data['orderSelPointsAmount']) > 0)
        {
            //
            $order_resource_ext1 = $cart_data['orderSelPointsAmount'];
            //判断资源是否足够
            $user_resource_row = User_ResourceModel::getInstance()->getOne($cart_data['buyer_user_id']);
            if ($user_resource_row['user_points'] >= $cart_data['orderSelPointsAmount'])
            {
                //扣除积分
                $desc = sprintf(__('%s 积分兑换'), $cart_data['orderSelPointsAmount'], $cart_data['orderSelPointsAmount']);
                $flag = User_ResourceModel::points($cart_data['buyer_user_id'], -$cart_data['orderSelPointsAmount'], PointsTypeModel::POINTS_TYPE_EXCHANGE_PRODUCT, $desc);
                //给对饮店铺添加积分
                $consume_row['store_id']=$cart_data['items'][0]['store_id'];
                $res=Store_BaseModel::getInstance()->getLists($consume_row);
//            file_put_contents('66.txt',json_encode($res['items'][0]['user_id']));
                $desc = sprintf(__('%s 积分兑换'), $cart_data['orderSelPointsAmount'], $cart_data['orderSelPointsAmount']);
                $flag = User_ResourceModel::points($res['items'][0]['user_id'], +$cart_data['orderSelPointsAmount'], PointsTypeModel::POINTS_TYPE_EXCHANGE_PRODUCT, $desc);

                if (false === check_rs($flag, $rs_row))
                {


                    throw new Zero_Exception_Db(__('积分总换操作失败!'));
                }
    
                $order_resource_ext1_use = $order_resource_ext1;
            }
            else
            {
                $order_resource_ext1_use = 0;
                throw new Exception(__('积分不足，无法下单！'));
            }
        }
        else
        {
            //
            $order_resource_ext1 = 0;
            $order_resource_ext1_use = 0;
        }


        $cart_ids = array();
        
        $time              = time();
        $category_rate_row = array();
        
        $order_id_row = array();
        
        $checkout_row = $cart_data['checkout_row'];
        
        $order_request_rows = $cart_data['info'];


        // 添加info
        /* @var $Order_InfoModel Order_InfoModel */
        $Order_InfoModel = Order_InfoModel::getInstance();
        
        /* @var $Order_ItemModel Order_ItemModel */
        $Order_ItemModel = Order_ItemModel::getInstance();
        
        /* @var $Order_DataModel Order_DataModel */
        $Order_DataModel = Order_DataModel::getInstance();

        /* @var $Order_DeliveryAddressModel Order_DeliveryAddressModel */
        $Order_DeliveryAddressModel = Order_DeliveryAddressModel::getInstance();
        
        /* @var $User_VoucherModel User_VoucherModel */
        $User_VoucherModel = User_VoucherModel::getInstance();
        
        /* @var $User_CartModel User_CartModel */
        $User_CartModel = User_CartModel::getInstance();
    
        $Subsite_BaseModel = Subsite_BaseModel::getInstance();
        
        // sku产品信息
        $Product_ItemModel = Product_ItemModel::getInstance();


        //未使用红代金券计算
        if ($cart_data['user_voucher_ids'])
        {
            $cart_data = $User_CartModel->calUnUsedVoucher($cart_data, $cart_data['buyer_user_id']);
        }
        $is_virtual= false;  //是否虚拟服务类商品
    
        //判断是否为虚拟订单。
        if (1==count($cart_data['items']) && 1==count($cart_data['items'][0]['items']) && (StateCode::PRODUCT_KIND_FUWU==$cart_data['items'][0]['items'][0]['kind_id'] || StateCode::PRODUCT_KIND_CARD==$cart_data['items'][0]['items'][0]['kind_id']))
        {
            $is_virtual = true;
        }
            // 是否需要免运费
        $isfree = 0 ;
        if(@$checkout_row['delivery_type_id'] == StateCode::DELIVERY_TYPE_SELF_PICK_UP){
                // 如果是自提// 运费等于0
              $isfree = 1 ;
        }

        $is_delivery= true;
        //是否需要配送地址
        if ($is_virtual)
        {
            if (1002 != @$cart_data['items'][0]['items'][0]['product_valid_type'])
            {
                $is_delivery= false;
            }
        }


         //处理分销商品数据 必须要放在计算运费的前面
        if( Base_ConfigModel::ifSupplier() )
        {
            $cart_data = $User_CartModel->fixDistributorCartRows( $cart_data,true );
        }
//        print_r($cart_data);die;

        //是否需要配送地址， 自提及虚拟到店服务，不需要配送地址。
        if ($is_delivery)
        {
            //计算运费
    
            //是否需要地址
            if (!isset($cart_data['address_row']))
            {
        
                //默认配送地址
                $cart_data['address_row'] = User_DeliveryAddressModel::getInstance()->findOne(array('ud_is_default'=>1, 'user_id'=>$cart_data['buyer_user_id']));
        
                //如果没有配送地址，则忽略地址选择问题。
                if ($cart_data['address_row'] &&  $district_id = $cart_data['address_row']['ud_city_id'])
                {
                    $cart_data = $User_CartModel->calTransportFreight($cart_data, $district_id,$isfree);//配送检测
                }
                else
                {
                    throw new Exception(__('请选择正确的收货地址！'));
                }
            } else {
                if ( $district_id = $cart_data['address_row']['ud_city_id'])
                {
                    $cart_data = $User_CartModel->calTransportFreight($cart_data, $district_id,$isfree);//配送检测
                } 
            }
        }




        //error_log(var_export($cart_data['items'],true),3,__FILE__.'.log');
        foreach ($cart_data['items'] as  $store_row)
        {
            foreach($store_row['items'] as $product_item_row)
            {
                
                if($product_item_row['single_buy_limit']>0)
                  {
                 $f = $User_CartModel -> checkBuyItemOneLimit($product_item_row['item_id'],$product_item_row['single_buy_limit'] ) ;
                if($f){
                    throw new Exception(__('每人限购'.$product_item_row["single_buy_limit"]."件!"));
                    return  true ;
                  }

                 }
               
                if($product_item_row["item_limit"] > 0){
                    $f = $User_CartModel -> checkBuyLimit($product_item_row['item_id'], $product_item_row['cart_quantity'],
                        $product_item_row["item_limit"], $product_item_row['activity_id'] ) ;
                    if(!$f){
                        throw new Exception(__('产品限购'.$product_item_row["item_limit"]."件"));
                        return  true ;
                    }
                }
                //总限购数量大于0，验证秒杀商品是销售完
              if($product_item_row["item_stock"] > 0 && $product_item_row['pulse_discount']['activity_type_id']==1122 ){

                    $f = $User_CartModel -> checkBuyItemStock($product_item_row['item_id'], $product_item_row['pulse_discount']['activity_id'] , $product_item_row['item_stock'],$product_item_row['pulse_discount']['activity_starttime'] ) ;

                    if(!$f){
                         throw new Exception(__("秒杀商品已售完"));
                        return  true ;
                    }

                }

                 /******
                 *****/
                 // 库存验证信息，这里已作废，千万别打开
                //非供应链商品，需要验证库存
                // 验证库存
                if(empty($product_item_row['sku_ids']))
                {
                    if($product_item_row['buy_limit'] < $product_item_row['cart_quantity'])
                    {
                        throw new Exception(__('商品库存不足'));
                    }
                }

            }
        }


        foreach ($cart_data['items'] as $id => $store_item)
        {
//            print_r($store_item);die;
            //判断是否为虚拟订单。
            $kind_id = $store_item['items'][0]['kind_id'];
            
            if (in_array($kind_id, array(StateCode::PRODUCT_KIND_FUWU, StateCode::PRODUCT_KIND_CARD)))
            {
               
                if (count($store_item['items']) > 1)
                {
                    throw new Exception(__('服务类商品每单只可以购买一种商品'));
                }
            }
            //订单的一些总费用
            $order_total_data = array();
            
            /*$order_total_data['order_shipping_fee'] = 0;//运费实付
            $order_total_data['voucher_total_price'] = 0;//优惠券金额



            if ($store_item['postFree'] || ($store_item['order_money_select_items'] > $store_item['postFreeBalance'])){
                $order_total_data['order_shipping_fee'] = 0;
            } else {
                $order_total_data['order_shipping_fee'] = $store_item['freight'];
            }*/
            
            
            $base_row           = array();
            $info_row           = array();
            $item_rows          = array();
            $data_row           = array();
            $order_voucher_row  = array();
            $order_redenvelopes_row  = array();
            $consume_trade_rows = array();  //for pays
            $delivery_row       = array();
            
            $type_code = StateCode::getCode(StateCode::ORDER_TYPE_DD);
            $order_id  = Number_SeqModel::getInstance()->createNextSeq(sprintf('%s-%s-', $type_code, date('Ymd')));

            //订单信息
            if ($order_id)
            {
                $base_row['order_id'] = $order_id;

                //快递信息更新
                $delivery_row['order_id'] = $order_id;
                
                $address = @$cart_data['address_row'];

                if ($address)
                {
                    /**
                     * 收货地址控制器
                     *
                     * @package    Controller
                     * @author     Xinze <i@xinze.me>
                     * @copyright  Copyright (c) 2017-08-14, Xinze
                     * @request    string $order_id 订单Id
                     * @request    string $da_name 地址简称
                     * @request    string $da_mobile 手机号码
                     * @request    string $da_telephone 联系电话
                     * @request    string $da_contacter 联系人
                     * @request    string $da_im 联系IM:QQ
                     * @request    int $da_province_id 省id
                     * @request    string $da_province 省份
                     * @request    int $da_city_id 市id
                     * @request    string $da_city 市
                     * @request    int $da_county_id 县
                     * @request    string $da_county 县区
                     * @request    string $da_address 详细地址
                     * @request    string $da_postalcode 邮政编码
                     * @request    string $da_tag_name 地址标签：家里、公司等等
                     * @request    string $da_time 添加时间
                     */

                    $delivery_row['da_name']        = $address['ud_name'];
                    $delivery_row['da_mobile']      = $address['ud_mobile'];
                    $delivery_row['da_telephone']   = $address['ud_telephone'];
                    $delivery_row['da_contacter']   = $address['ud_contacter'];
                    $delivery_row['da_im']          = $address['ud_im'];
                    $delivery_row['da_province_id'] = $address['ud_province_id'];
                    $delivery_row['da_province']    = $address['ud_province'];
                    $delivery_row['da_city_id']     = $address['ud_city_id'];
                    $delivery_row['da_city']        = $address['ud_city'];
                    $delivery_row['da_county_id']   = $address['ud_county_id'];
                    $delivery_row['da_county']      = $address['ud_county'];
                    $delivery_row['da_address']     = $address['ud_address'];
                    $delivery_row['da_postalcode']  = $address['ud_postalcode'];
                    $delivery_row['da_tag_name']    = $address['ud_tag_name'];
                    
                    $address_dz=$delivery_row['da_province'].$delivery_row['da_city'].$delivery_row['da_county'].$delivery_row['da_address'];
                    $address_lng_lat=$this->getLatLng($address_dz);
                    $delivery_row['da_lng']  = $address_lng_lat['lng'];  //经度
                    $delivery_row['da_lat']    = $address_lng_lat['lat'];    //纬度

                    $delivery_row['da_time']        = date('Y-m-d H:i:s');


                    //todo 京东
                    $dressDetail           = $address['ud_province'].$address['ud_city'].$address['ud_county'].$address['ud_address'];
                    $JDdress               = JD::getJDAddressFromAddress($dressDetail);

                    $delivery_row['jd_dress']       = $JDdress['detailed'];
                    $delivery_row['jd_provinceId']  = $JDdress['provinceId'];
                    $delivery_row['jd_province']    = $JDdress['province'];
                    $delivery_row['jd_cityId']      = $JDdress['cityId'];
                    $delivery_row['jd_city']        = $JDdress['city'];
                    $delivery_row['jd_countyId']    = $JDdress['countyId'];
                    $delivery_row['jd_county']      = $JDdress['county'];
                    $delivery_row['jd_townId']      = $JDdress['townId'];
                    $delivery_row['jd_town']        = $JDdress['town'];
                    $delivery_row['jd_nation']      = $JDdress['nation'];
                    $delivery_row['jd_nationId']    = $JDdress['nationId'];

                    $flag = $Order_DeliveryAddressModel->add($delivery_row);
                    //todo 京东END


                    //$flag = $Order_DeliveryAddressModel->add($delivery_row);

                    if (false === check_rs($flag, $rs_row))
                    {
                        throw new Zero_Exception_Db(__('保存订单配送地址数据失败!'));
                    }
            
                }
                else
                {
                    
                    //throw new Zero_Exception_Db(__('未选择配送地址!'));
                }
                //end 快递信息更新
            }
            else
            {
                throw new Zero_Exception_Db(__('生成订单Id异常!'));
            }
            
            
            $order_voucher_row['id']            = 0;
            $order_voucher_row['voucher_price'] = 0;
            $order_voucher_row['voucher_code']  = "";//$voucher['voucher_code'];
            $order_voucher_row['platform_voucher_id']            = 0;//平台优惠券id
            $order_voucher_row['platform_voucher_number']            = "";//平台优惠券编号
            $order_voucher_row['platform_voucher_price']  = 0 ; // 平台优惠券面额
            $order_voucher_row['platform_order_price']  = 0 ; // 平台优惠券抵扣金额




            //优惠券使用标记更新
            if (count($cart_data['user_voucher_ids']))
            {
                
                foreach ($cart_data['voucher_items'] as $id => $voucher_row)
                {
                    if (in_array($voucher_row['user_voucher_id'], $cart_data['user_voucher_ids']))
                    {
                        if ($voucher_row['store_id'] == $store_item['store_id'])
                        {
                            
                            if (isset($order_voucher_row['voucher_price']) && $order_voucher_row['voucher_price'])
                            {
                                break;
                            }
                            
                            $order_voucher_row['id']            = $voucher_row['user_voucher_id'];
                            $order_voucher_row['voucher_price'] = $voucher_row['voucher_price'] * $store_item['order_money_select_items'] / $store_item['store_order_money_select_items'];
                            $order_voucher_row['voucher_code']  = '';
                            
                            
                            $data                            = array();
                            $data['voucher_state_id']        = StateCode::VOUCHER_STATE_USED;
                            $data['order_id']                = $order_id;
                            $data['user_voucher_activetime'] = get_datetime();
                            
                            //拆单的时候应该要保存多个订单ID的
                            $flag = $User_VoucherModel->edit($voucher_row['user_voucher_id'], $data);
                            if (false === check_rs($flag, $rs_row))
                            {
                                throw new Zero_Exception_Db(__('订单优惠券信息失败'));
                            }
                        }elseif($voucher_row['store_id'] == 0){
                            // 平台的优惠券

                            $order_voucher_row['platform_voucher_id']            = $voucher_row['user_voucher_id'];
                            $order_voucher_row['platform_order_price'] = $voucher_row['voucher_price'] * $store_item['order_money_select_items'] / $store_item['store_order_money_select_items'];
                            $order_voucher_row['platform_voucher_number']  = '';
                            $order_voucher_row['platform_voucher_price']  = $voucher_row['voucher_price'] ;

                            $data                            = array();
                            $data['voucher_state_id']        = StateCode::VOUCHER_STATE_USED;
                            $data['order_id']                = $order_id;
                            $data['user_voucher_activetime'] = get_datetime();
                            //拆单的时候应该要保存多个订单ID的
                            // 此处待优化
                            $flag = $User_VoucherModel->edit($voucher_row['user_voucher_id'], $data);
                            if (false === check_rs($flag, $rs_row))
                            {
                                throw new Zero_Exception_Db(__('订单优惠券信息失败'));
                            }

                        }
                        else
                        {
                            $order_voucher_row['id']            = 0;
                            $order_voucher_row['voucher_price'] = 0;
                            $order_voucher_row['voucher_code']  = "";//$voucher['voucher_code'];
                        }
                    }
                }
            }
            else
            {
            }





            //end 优惠券使用标记更新
            $order_redenvelopes_row['id']            = 0;
            $order_redenvelopes_row['redenvelopes_price'] = 0;
            $order_redenvelopes_row['redenvelopes_code']  = "";//$voucher['voucher_code'];
            //红包使用标记更新

            if (count($cart_data['user_redenvelopes_ids']))
            {
                $User_RedenvelopesModel             = User_RedenvelopesModel::getInstance();
                $cart_data['redenvelopes_items']  =$User_RedenvelopesModel->get($cart_data['user_redenvelopes_ids']);
                foreach ($cart_data['redenvelopes_items'] as $id => $redenvelopes_row)
                {
                    if (in_array($redenvelopes_row['user_redenvelopes_id'], $cart_data['user_redenvelopes_ids']))
                    {
                        if ($redenvelopes_row['store_id'] == $store_item['store_id'] || $redenvelopes_row['store_id']=="10001"  )
                        {

                            if (isset($order_redenvelopes_row['redenvelopes_price']) && $order_redenvelopes_row['redenvelopes_price'])
                            {
                                break;
                            }

                            $order_redenvelopes_row['id']            = $redenvelopes_row['user_redenvelopes_id'];
                            $order_redenvelopes_row['redenvelopes_price'] = $redenvelopes_row['redenvelopes_price'] * $store_item['order_money_select_items'] / $store_item['store_order_money_select_items'];
                            $order_redenvelopes_row['redenvelopes_code']  = '';


                            $data                            = array();
                            $data['redenvelopes_state_id']        = 1503;
                            $data['order_id']                = $order_id;
                            $data['user_redenvelopes_activetime'] = get_datetime();
                            $User_RedenvelopesModel             = User_RedenvelopesModel::getInstance();
                            //拆单的时候应该要保存多个订单ID的
                            $flag = $User_RedenvelopesModel->edit($redenvelopes_row['user_redenvelopes_id'], $data);
                            if (false === check_rs($flag, $rs_row))
                            {
                                throw new Zero_Exception_Db(__('订单优惠券信息失败'));
                            }
                        }
                        else
                        {
                            $order_redenvelopes_row['id']            = 0;
                            $order_redenvelopes_row['redenvelopes_price'] = 0;
                            $order_redenvelopes_row['redenvelopes_code']  = "";//$voucher['voucher_code'];
                        }
                    }
                }
            }
            else
            {
            }
            //end 红包使用标记更新
            //todo 订单金额检查
            
            //$base_row['order_state_id'] = StateCode::ORDER_STATE_WAIT_REVIEW;
            //判断支付方式为在线支付还是货到付款,如果是货到付款则订单状态直接为待发货状态，如果是在线支付则订单状态为待付款

            if( $checkout_row['payment_type_id'] == StateCode::PAYMENT_TYPE_DELIVER ){
                $base_row['order_state_id'] = StateCode::ORDER_STATE_PICKING;
            } else {
                $base_row['order_state_id'] = StateCode::ORDER_STATE_WAIT_PAY;
            }
            
    
            //需要ext1，但是ext1不足， 将ext1变为money使用
            if ($order_resource_ext1 && !$order_resource_ext1_use)
            {
                $store_item['order_money_select_items'] = $store_item['order_money_select_items'] + $order_resource_ext1;
            }
            

           

            //是否有满减总额已经计算，这里不需要加
            $base_row['order_payment_amount'] = $store_item['order_money_select_items'] + $store_item['freight'] - @$order_voucher_row['voucher_price']- @$order_redenvelopes_row['redenvelopes_price'];//总金额 - 满减
            $base_row['order_payment_amount'] = $base_row['order_payment_amount'] - $order_voucher_row['platform_order_price'] ;  // 减去平台抵扣的优惠券
            // 家乡文明积分兑换商品：仅由服务端 HometownCivilGoodsService 设置此标记（不读请求参数），货款和运费由村级店铺承担，应付 0 元，下面按 0 元订单自动置为已支付
            $hx_civil_adjust = 0;
            if (!empty($cart_data['hx_civil_exchange_id']))
            {
                $hx_civil_adjust = $base_row['order_payment_amount'];
                $base_row['order_payment_amount'] = 0;
            }

            //微店
            if($micro_store_id){
                $Store_MicroBaseModel = new Store_MicroBaseModel();
                //这里应该接收微店ID 但实际接收的是微店用户ID
                $MicroProduct = $Store_MicroBaseModel->findOne(['user_id' => $micro_store_id]);
                if($MicroProduct){
                   
                   
                    $base_row['is_micro_order']            = 2;  //是否是 微店订单 1-否 2-是
                    $base_row['micro_store_id']            = $MicroProduct['store_id'];
                    $base_row['micro_user_id']             = $MicroProduct['user_id'];
                    
                }
            }

            $cart_type_id = 1;
            
            //积分兑换
            if (2 == $store_item['items'][0]['cart_type_id'])
            {
                //积分换购只允许每次一个。
                if (count($store_item['items']) > 1)
                {
                    throw new Exception(__('积分兑换每单只可以换购一种商品'));
                }
                
                $cart_type_id = 2;
                $activity_item_id = $order_request_rows['activity_item_id'];
                $activity = Store_ActivityItemModel::getInstance()->findOne(['activity_item_id'=>$activity_item_id]);
                $base_row['order_payment_amount'] = $activity['activity_item_price'] * $order_request_rows['buynum'];//0;
                $store_item['freight'] = 0;


            }
            else
            {
            }
            
            //应付金额/应支付金额:order_goods_amount - order_discount_amount + order_shipping_fee - order_voucher_price - order_points_fee - order_adjust_fee
            //手工调整默认为0，order_points_fee积分折扣暂未开启
            $base_row['order_time']      = get_datetime($time);
            
            
            $base_row['store_id']        = $store_item['store_id'];                   // 卖家店铺id
            $base_row['store_name']      = $store_item['store_name'];                // 卖家店铺名称
            
            $base_row['buyer_user_id']   = $cart_data['buyer_user_id'];
            $base_row['buyer_user_name'] = $cart_data['buyer_user_name'];
            if($cart_data['pre']){
                    $base_row['pre_status'] = 0;
                    $base_row['deposit_price'] = $store_item['deposit_price'];
                    $base_row['balance_price'] = $store_item['balance_price'];
                    $base_row['is_pre'] = 1;
                    $base_row['is_expand'] = $store_item['is_expand'];
                    $base_row['expand_price'] = $store_item['expand_price'];
            }
            /*
            $data['order_number']           = s('order_number')               ; // 订单编号，商城内部使用
            $data['order_state_id']         = i('order_state_id')             ; // 订单状态(LIST):2011-待订单审核;2013待财务审核;2020-待配货/待出库审核;2030-待发货;2040-已发货/待收货确认;2060-已完成/已签收;2070-已取消/已作废;
            $data['order_payment_amount']   = f('order_payment_amount')       ; // 应付金额/应支付金额=order_goods_amount - order_discount_amount + order_shipping_fee - order_voucher_price - order_points_fee - order_adjust_fee
            $data['order_time']             = s('order_time')                 ; // 订单生成时间
            $data['store_id']               = i('store_id')                   ; // 卖家店铺id
            $data['store_name']             = s('store_name')              ; // 买家姓名
         ; // 卖家店铺名称
            $data['buyer_user_id']          = i('buyer_user_id')              ; // 买家id
            $data['buyer_user_name']        = s('buyer_user_name')      
            $info['order_state_id']         = i('order_state_id')             ; // 订单状态(LIST):2011-待订单审核;2013待财务审核;2020-待配货/待出库审核;2030-待发货;2040-已发货/待收货确认;2060-已完成/已签收;2070-已取消/已作废;
            $info['order_is_review']        = i('order_is_review')            ; // 订单审核(BOOL):0-未审核;1-已审核;
            $info['order_finance_review']   = i('order_finance_review')       ; // 财务状态(BOOL):0-未审核;1-已审核
            $info['order_is_paid']          = i('order_is_paid')              ; // 付款状态(BOOL):0-未付款;6-付款待审核;7-部分付款;1-已付款
            $info['order_is_out']           = i('order_is_out')               ; // 出库状态(LIST):0-未出库;1-已出库;6-部分出库通过拆单解决这种问题
            $info['order_is_received']      = i('order_is_received')          ; // 收货状态(BOOL):0-未收货;1-已收货
            */
            //订单基础信息保存

            $base_row['channel_id']        = $cart_data['channel_id'];
            $base_row['has_self_order']    = $store_item['has_self_order'];
            $base_row['has_wy_order']      = $store_item['has_wy_order'];
            $base_row['has_benlai_order']  = $store_item['has_benlai_order'];
            $base_row['order_source_flag'] = $store_item['order_source_flag'];

            
            $flag = $this->add($base_row, $return_insert_id, $replace);

   
            //订单信息保存处理
            if (false !== check_rs($flag, $rs_row))
            {
                $info_row['order_id'] = $order_id;
                 // file_put_contents('77.txt', json_encode($store_item['items']));
                $info_row['order_title']                    = implode('|', array_column($store_item['items'], 'product_item_name')); // 订单标题
                $info_row['store_id']                       = $base_row['store_id']; // 卖家店铺id
                $info_row['buyer_user_id']                  = $base_row['buyer_user_id']; // 买家id
                $info_row['kind_id']                        = $kind_id; // 订单种类(ENUM): 1201-实物 ; 1202-虚拟
                $info_row['order_lock_status']              = 0; // 锁定状态(BOOL):0-是正常;1-锁定
                $info_row['order_is_settlemented']          = 0; // 订单是否结算(BOOL): 1-已结算; 0-未结算
                $info_row['order_settlement_time']          = ''; // 订单结算时间
                $info_row['order_buyer_evaluation_status']  = 0; // 买家针对订单对店铺评价(ENUM): 0-未评价;1-已评价;  2-已过期未评价
                $info_row['order_seller_evaluation_status'] = 0; // 卖家评价状态(ENUM):0-未评价;1-已评价;  2-已过期未评价
                $info_row['order_year']                     = date('Y', $time); // 订单年份-索引查询
                $info_row['order_month']                    = date('n', $time); // 订单月份-索引查询
                $info_row['order_day']                      = date('j', $time); // 订单日-索引查询

                $info_row['channel_id']     = $cart_data['channel_id'];

                $info_row['order_time'] = $time;
                
                $info_row['order_buyer_hidden'] = 0; // 买家删除(BOOL): 1-是; 0-否
                $info_row['order_shop_hidden']  = 0; // 店铺删除(BOOL): 1-是; 0-否
                $info_row['payment_type_id']    = $checkout_row['payment_type_id']; // 支付方式(ENUM):2-到付;1-在线支付
                //$info_row['payment_time']           = ''              ; // 付款时间
                
                $info_row['order_state_id']       = $base_row['order_state_id'];
                $info_row['order_deal_time']      = $time;
                $info_row['order_is_review']      = 0; // 订单审核(BOOL):0-未审核;1-已审核;
                $info_row['order_finance_review'] = 0; // 财务状态(BOOL):0-未审核;1-已审核
                $info_row['order_is_paid']        = StateCode::ORDER_PAID_STATE_NO; // 付款状态(BOOL):0-未付款;6-付款待审核;7-部分付款;1-已付款
                $info_row['order_is_out']         = StateCode::ORDER_PICKING_STATE_NO; //
                $info_row['order_is_shipped']     = StateCode::ORDER_SHIPPED_STATE_NO; //
                $info_row['order_is_received']    = 0; // 收货状态(BOOL):0-未收货;1-已收货
                $info_row['chain_id']    = @$order_request_rows['chain_id'];
                $info_row['delivery_type_id']      = $checkout_row['delivery_type_id']; // 配送方式
                $info_row['order_is_offline']      = isset($order_request_rows['order_is_offline']) ? $order_request_rows['order_is_offline'] : 0; // 线下订单
                $info_row['cart_type_id']      = $cart_type_id; // 类型
                $info_row['bag_level'] = $cart_data['bag'];
                if($info_row['payment_type_id'] == StateCode::PAYMENT_TYPE_DELIVER){
                    // 货到付款，需要审核确认收款
                    $info_row['order_is_review']      = 3;// 3-待审核 0-未审核;1-审核通过; 2:审核没通过',
                }
                //订单付款时间默认为30分钟 超过这个时间订单自动取消 如果订单中存在秒杀时间 参考秒杀付款时间 如果小于30分钟 则已秒杀时间为准
                $order_pay_deadline = 1800;
                foreach ($store_item['items'] as $i=>$item){
                    if( $item['pulse_discount'] && $item['pulse_discount']['activity_rule'] && $item['pulse_discount']['activity_rule']['payDuration']>0 ){
                        $order_pay_deadline = min($item['pulse_discount']['activity_rule']['payDuration']*60,$order_pay_deadline);
                    }
                }
                $info_row['order_pay_deadline'] = date('Y-m-d H:i:s',time() + $order_pay_deadline);//30分钟
                //存入预售信息
               if($cart_data['pre']){
                    $info_row['pre_status'] = 0;
                    $info_row['deposit_price'] = $store_item['deposit_price'];
                    $info_row['balance_price'] = $store_item['balance_price'];
                    $info_row['expand_price'] =  $store_item['expand_price'];
                    $info_row['is_expand'] = $store_item['is_expand'];
                    $info_row['is_pre'] = 1;
                }

                 //微店
            if($micro_store_id){
                $Store_MicroBaseModel = new Store_MicroBaseModel();
                $MicroProduct = $Store_MicroBaseModel->findOne(['user_id' => $micro_store_id]);
                if($MicroProduct){
                   
                  
                    $info_row['is_micro_order']            = 2;  //是否是 微店订单 1-否 2-是
                    $info_row['micro_store_id']            = $MicroProduct['store_id'];
                    $info_row['micro_user_id']             = $MicroProduct['user_id'];
                    
                }
            }

                if($info_row['payment_type_id'] == StateCode::PAYMENT_TYPE_DELIVER){
                    // 货到付款，需要审核确认收款
                    $info_row['order_is_review']      = 3;// 3-待审核 0-未审核;1-审核通过; 2:审核没通过',
                }


                $info_row['has_self_order']    = $store_item['has_self_order'];
                $info_row['has_wy_order']      = $store_item['has_wy_order'];
                $info_row['has_benlai_order']  = $store_item['has_benlai_order'];
                $info_row['order_source_flag'] = $store_item['order_source_flag'];

                //订单基本info信息保存
                $flag = $Order_InfoModel->add($info_row);

                if (false === check_rs($flag, $rs_row))
                {
                    throw new Zero_Exception_Db(__('保存订单基础数据失败!'));
                }
            }
            else
            {
                throw new Zero_Exception_Db(__('保存订单基础数据失败!'));
            }
            //end 订单信息保存处理
            
            
            if ($flag)
            {
                // 服务类虚拟订单数据
                if (StateCode::PRODUCT_KIND_ENTITY != $kind_id)
                {
                   

                    if (count($store_item['items']) > 1) {
                        throw new Exception(__('服务类商品每单只可以购买一种商品'));
                    }

                    if (StateCode::PRODUCT_KIND_CARD)
                    {
                        //卡券类，发送code， 则代表交易完成，类似充话费、虚拟卡号等等
                        //todo 具体业务逻辑， 在支付完成处理。
                    }
                    else
                    {

                    }

                    //发送虚拟码，并记录客户递交的数据。
                    $Order_ChainCodeModel = Order_ChainCodeModel::getInstance();
                    
                    $virtual_row = array();
                    
                    $virtual_row['chain_code']         = '';
                    $virtual_row['order_id']             = $order_id;
                    $virtual_row['item_id']              = $store_item['items'][0]['item_id'];
                    $virtual_row['chain_code_status']  = 0;
                    $virtual_row['virtual_service_date'] = @$order_request_rows['virtual_service_date'];
                    $virtual_row['virtual_service_time'] = @$order_request_rows['virtual_service_time'];;
                    $virtual_row['chain_id'] = @$order_request_rows['chain_id'];
                    $virtual_row['user_id'] = $base_row['buyer_user_id'];
                    $virtual_row['store_id'] = $base_row['store_id'];

                    $flag = $Order_ChainCodeModel->add($virtual_row);
                    
                    if (false === check_rs($flag, $rs_row)) {
                        throw new Zero_Exception_Db(__('保存服务订单数据失败!'));
                    }
                }

                // 自提码数据
                if (StateCode::PRODUCT_KIND_ENTITY == $kind_id && @$checkout_row['delivery_type_id'] == StateCode::DELIVERY_TYPE_SELF_PICK_UP)
                {
                    /*
                    if (count($store_item['items']) > 1) {
                        throw new Exception(__('自提商品只可以购买一种商品'));
                    }
                    */

                    //发送虚拟码，并记录客户递交的数据。
                    $Order_ChainCodeModel = Order_ChainCodeModel::getInstance();

                    $chain_code_row = array();


                    $chain_code_row['chain_code']         = '';
                    $chain_code_row['order_id']             = $order_id;
                    $chain_code_row['item_id']              = $store_item['items'][0]['item_id'];
                    $chain_code_row['chain_code_status'] = @$order_request_rows['virtual_service_date'];
                    $chain_code_row['chain_code_usetime'] = @$order_request_rows['virtual_service_time'];;
                    $chain_code_row['chain_id'] = @$order_request_rows['chain_id'];
                    $chain_code_row['user_id'] = $base_row['buyer_user_id'];
                    $chain_code_row['store_id'] = $base_row['store_id'];

                    $flag = $Order_ChainCodeModel->add($chain_code_row);

                    if (false === check_rs($flag, $rs_row)) {
                        throw new Zero_Exception_Db(__('保存自提码数据失败!'));
                    }
                }
                

				$voucher_price = 0;
                $redenvelopes_price = 0;
                $store_item_count = count($store_item['items']);
                //店铺商品信息$item_rows

                foreach ($store_item['items'] as $i=>$item)
                {
                     
                     // 活动的id号
                     $activity_id = $item["activity_id"] ;

                    //需要ext1，但是ext1不足， 将ext1变为money使用
                    if ($order_resource_ext1 && !$order_resource_ext1_use)
                    {
                        $item['subtotal'] = $item['subtotal'] + $item['item_unit_points'] * $item['cart_quantity'];
                        $item['item_unit_points'] = 0;
                    }
    
                    
                    if (isset($item['cart_id']))
                    {
                        $cart_ids[] = $item['cart_id'];
                    }
                    if ($item['is_on_sale'])
                    {
                        $item_row             = array();
                        $item_row['declare_id'] = $item['declare_id'];
                        $item_row['order_id'] = $order_id;
                        $item_row['buyer_id']   = $base_row['buyer_user_id']; // 买家user_id  冗余
                        $item_row['store_id']   = $base_row['store_id']; // 店铺ID
                        $item_row['product_id'] = $item['product_id']; // 产品id

                        if($activity_id  >0){
                           $item_row['activity_id']  = $activity_id ;
                           $item_row['activity_type_id'] = $item["activity_type_id"] ;
                           $item_row['activity_rule'] = $item['activity_rule'];
                        }else{
                           $item_row['activity_type_id'] = 0;
                           $item_row['activity_id']      = 0;
                           $item_row['activity_rule'] = $item['activity_rule'];
                        }

                        $item_row['item_id']    = $item['item_id']; // 货品id
                        //$item_row['item_name']  = $item['product_item_name']; // 商品名称
                        $item_row['item_name']  = $item['product_name']; // 商品名称
                        $item_row['category_id'] = @$item['category_id']; // 商品对应的类目ID
                        $item_row['spec_id']     = @$item['spec_id']; // 规格id
                        // $item_row['spec_info']   = @$item['spec_info']; // 规格描述
                         $item_row['spec_info']   = @$item['item_spec_name']; // 规格描述
                        $item_row['item_unit_price']            = $item['item_unit_price']; // 商品价格单价
                        $item_row['item_unit_points']            = $item['item_unit_points']; // 商品价格单价
                        // $item_row['order_item_unit_price']      = $item['item_sale_price']; // 商品实际成交价单价
                        $item_row['order_item_quantity']        = $item['cart_quantity']; // 商品数量
                        $item_row['order_item_image']           = $item['product_image']; // 商品图片
                        $item_row['order_item_return_num']      = 0; // 退货数量
                        // $item_row['order_item_amount']          = $item['subtotal']; // 商品实际总金额 =  goods_pay_unit_price * goods_quantity
                        $item_row['order_item_discount_amount'] = $item['item_discount_amount'] + $item['order_user_discount_amount']; // 优惠金额  负数
                        $item_row['policy_discountrate']        = $item['policy_discountrate']; // 价格策略折扣率%
                        $item_row['order_item_time']             = get_datetime(); // 价格策略折扣率%
                        //@todo 积分费用
                        $item_row['order_item_adjust_fee'] = 0; // 手工调整金额 负数
                        $item_row['order_item_points_fee'] = 2 == $cart_type_id ? $item['points_amount'] : 0; // 积分费用

                        // $item_row['order_item_payment_amount']    = $item['subtotal']; // 实付金额 : goods_payment_amount =  goods_amount + goods_discount_amount + goods_adjust_fee + goods_point_fee
                        $item_row['order_item_evaluation_status'] = 0; // 评价状态: 0-未评价;1-已评价
						
                        $item_row['order_item_unit_price']      = round(((($item['subtotal'] / $store_item['order_money_select_items']) * $base_row['order_payment_amount'])/$item['cart_quantity']),2); // 商品实际成交价单价
                        $item_row['order_item_payment_amount']    = $item_row['order_item_unit_price'] * $item_row['order_item_quantity'] ;
                        $item_row['order_item_amount']           = $item_row['order_item_unit_price']*$item_row['order_item_quantity'];

                        //积分兑换 支付金额为0
                        if( $cart_type_id == 2 ){
                            $item_row['order_item_unit_price'] = $item['item_sale_price'];
                            $item_row['order_item_payment_amount'] = 0;
                            $item_row['order_item_amount'] = 0;
                        }
      //                   var_dump($store_item['order_money_select_items']);
      //                   var_dump($base_row['order_payment_amount']);
						// var_dump($item['subtotal']);die;
						//NMD 店铺代金券平均
                        if($order_voucher_row['voucher_price'] > 0){
                            if($i+1 == $store_item_count){
                                $item_voucher = $order_voucher_row['voucher_price'] - $voucher_price;
                                $item_voucher_price = round($item_voucher/$item['cart_quantity'],2);
                            }else{
                                $voucher_rate = $order_voucher_row['voucher_price']/$store_item['order_money_select_items'];
                                //单个商品减去的金额
                                $item_voucher_price = round($item['item_sale_price']*$voucher_rate,2);
                                $item_voucher = $item_voucher_price*$item['cart_quantity'];
                                $voucher_price += $item_voucher; //已经分出去的代金券金额
                            }

                            // $item_row['order_item_unit_price'] = $item['item_sale_price'] - $item_voucher_price;
                            // $item_row['order_item_payment_amount'] = $item_row['order_item_payment_amount'] - $item_voucher;
                            $item_row['item_voucher_price']    = $item_voucher_price;
                            // $item_row['order_item_amount']     = $item_row['order_item_unit_price']*$item_row['order_item_quantity'];
                        }
						//END NMD 店铺代金券平均
                        //NMD 店铺红包平均
                        if($order_redenvelopes_row['redenvelopes_price'] > 0){
                            if($i+1 == $store_item_count){
                                $item_redenvelopes = $order_redenvelopes_row['redenvelopes_price'] - $redenvelopes_price;
                                $item_redenvelopes_price = round($item_redenvelopes/$item['cart_quantity'],2);
                            }else{
                                $redenvelopes_rate = $order_redenvelopes_row['redenvelopes_price']/$store_item['order_money_select_items'];
                                //单个商品减去的金额
                                $item_redenvelopes_price = round($item['item_sale_price']*$redenvelopes_rate,2);
                                $item_redenvelopes = $item_redenvelopes_price*$item['cart_quantity'];
                                $redenvelopes_price += $item_redenvelopes; //已经分出去的代金券金额
                            }

                            // $item_row['order_item_unit_price'] = $item['item_sale_price'] - $item_voucher_price;
                            // $item_row['order_item_payment_amount'] = $item_row['order_item_payment_amount'] - $item_voucher;
                            $item_row['item_redenvelopes_price']    = $item_redenvelopes_price;
                            // $item_row['order_item_amount']     = $item_row['order_item_unit_price']*$item_row['order_item_quantity'];
                        }




                 

                        //END NMD 店铺红包平均
                    
                        

                        if (isset($item['pulse_gift_cart']) && !empty($item['pulse_gift_cart']))
                        {
                            $item_row['activity_type_id'] = StateCode::ACTIVITY_TYPE_GIFT; // 活动类型:0-默认;1101-加价购=搭配宝;1102-店铺满赠-小礼品;1103-限时折扣;1104-优惠套装;1105-店铺优惠券coupon优惠券;1106-拼团;1107-满减送;1108-阶梯价
                            $item_row['activity_id']      = $item['pulse_gift_cart'][0]['actId']; // 促销活动ID:与activity_type_id搭配使用, 团购ID/限时折扣ID/优惠套装ID
                        }
                        elseif (isset($item['pulse_bargains_cart']) && !empty($item['pulse_bargains_cart']))
                        {
                            $item_row['activity_type_id'] = StateCode::ACTIVITY_TYPE_BARGAIN;; // 活动类型:0-默认;1101-加价购=搭配宝;1102-店铺满赠-小礼品;1103-限时折扣;1104-优惠套装;1105-店铺优惠券coupon优惠券;1106-拼团;1107-满减送;1108-阶梯价
                            $item_row['activity_id'] = $item['pulse_bargains_cart'][0]['actId']; // 促销活动ID:与activity_type_id搭配使用, 团购ID/限时折扣ID/优惠套装ID
                        }
                        elseif (isset($item['pulse_reduction']) && !empty($item['pulse_reduction']))
                        {
                            $item_row['activity_type_id'] = StateCode::ACTIVITY_TYPE_REDUCTION; // 活动类型:0-默认;1101-加价购=搭配宝;1102-店铺满赠-小礼品;1103-限时折扣;1104-优惠套装;1105-店铺优惠券coupon优惠券;1106-拼团;1107-满减送;1108-阶梯价
                            $item_row['activity_id']      = $item['pulse_reduction'][0]['actId']; // 促销活动ID:与activity_type_id搭配使用, 团购ID/限时折扣ID/优惠套装ID
                        }
                        elseif (isset($item['pulse_discount']) && !empty($item['pulse_discount']))
                        {
                           
                            $item_row['activity_type_id'] = StateCode::ACTIVITY_TYPE_FLASHSALE; // 活动类型:0-默认;1101-加价购=搭配宝;1102-店铺满赠-小礼品;1103-限时折扣;1104-优惠套装;1105-店铺优惠券coupon优惠券;1106-拼团;1107-满减送;1108-阶梯价
                            $item_row['activity_id'] = $item['pulse_discount']["activity_id"]; // 促销活动ID:与activity_type_id搭配使用, 团购ID/限时折扣ID/优惠套装ID
                            if($item_row['activity_id'] >=0){
                            }else{
                              throw new Zero_Exception_Db(__('活动ID不存在!'));
                            }

                        
                        }
                        elseif (isset($item['pulse_groupbooking']) && !empty($item['pulse_groupbooking']) && isset($cart_data['gb_id']) && $_REQUEST['buytype'] == 'group')
                        {
                            //商品可以拼团，需要额外判断用户是否拼团购买
                            $item_row['activity_type_id'] = StateCode::ACTIVITY_TYPE_GROUPBOOKING; // 活动类型:0-默认;1101-加价购=搭配宝;1102-店铺满赠-小礼品;1103-限时折扣;1104-优惠套装;1105-店铺优惠券coupon优惠券;1106-拼团;1107-满减送;1108-阶梯价
                            $item_row['activity_id']      = $item['pulse_groupbooking']['activity_id']; // 促销活动ID:与activity_type_id搭配使用, 团购ID/限时折扣ID/优惠套装ID
                            
                           
                            $flag = Activity_GroupbookingModel::getInstance()->doGroupBooking($order_id, $cart_data['gb_id'], $item['pulse_groupbooking']);
                            if (FALSE === check_rs($flag, $rs_row)) {
                                throw new Zero_Exception_Db(__('拼团数据写入失败!'));
                            }
                        }
                        elseif (isset($item['pulse_cutprice']) && !empty($item['pulse_cutprice']) && isset($cart_data['ac_id']))
                        {
                            //商品可以拼团，需要额外判断用户是否拼团购买
                            $item_row['activity_type_id'] = StateCode::ACTIVITY_TYPE_CUTPRICE; // 活动类型:0-默认;1101-加价购=搭配宝;1102-店铺满赠-小礼品;1103-限时折扣;1104-优惠套装;1105-店铺优惠券coupon优惠券;1106-拼团;1107-满减送;1108-阶梯价
                            $item_row['activity_id']      = $item['pulse_cutprice']['activity_id']; // 促销活动ID:与activity_type_id搭配使用, 团购ID/限时折扣ID/优惠套装ID

                            $flag = Activity_CutpriceModel::getInstance()->edit($cart_data['ac_id'], array('order_id' => $order_id,'ac_status'=>StateCode::CUTPRICE_ACTYVITY_PAY));
                            if (FALSE === check_rs($flag, $rs_row)) {
                                throw new Zero_Exception_Db(__('砍价订单数据写入失败!'));
                            }
                        }
                        
                
                        
                        /******
                        if( $item_row['activity_id'] ){
                            $activity_row = Store_ActivityBaseModel::getInstance()->getOne( $item_row['activity_id'] );
                            $item_row['activity_type_id'] = $activity_row["activity_type_id"] ;
                            $item_row['activity_rule'] = $activity_row['activity_rule'];
                        }
                        ****/

                        
                        //根据分类获取category_commission_rate
                        if (isset($category_rate_row[$item_row['category_id']]))
                        {
                        
                        }
                        else
                        {
                            $category_row                                = Base_ProductCategoryModel::getInstance()->getOne($item_row['category_id']);
                            $category_rate_row[$item_row['category_id']] = $category_row['category_commission_rate'];
                        }
                        
                        $item_row['order_item_commission_rate'] = $category_rate_row[$item_row['category_id']]; // 分佣金比例
                        $item_row['order_item_commission_fee']  = $item_row['order_item_payment_amount'] * $item_row['order_item_commission_rate'] / 100; // 分佣金
                        $item_row['external_sku_id']                     = $item['external_sku_id'];
                        $item_row['goods_source_id']                     = $item['goods_source_id'];


                        $item_rows[] = $item_row;
                        $pulses      = @array_merge(@(array)$item['pulse_gift_cart'], @(array)$item['pulse_bargains_cart']);
                        
                         // var_dump($pulses);die;
                        //todo 是否有满减
                        //判断是否有 pulse_reduction 满减
                        //$item_row['pulse_bargains_cart']
                        //店铺活动商品 加价购和满赠
                        if (!empty($pulses))
                        {
                            foreach ($pulses as $pulse)
                            {
                                //需要ext1，但是ext1不足， 将ext1变为money使用
                                if ($order_resource_ext1 && !$order_resource_ext1_use)
                                {
                                    $pulse['subtotal'] = $pulse['subtotal'] + $pulse['item_unit_points'] * $pulse['cart_quantity'];
                                    $pulse['item_unit_points'] = 0;
                                }
                                
                                if (isset($pulse['is_on_sale']))
                                {
                                    if ($pulse['is_on_sale'])
                                    {
                                    
                                    }
                                    else
                                    {
                                        continue;
                                    }
                                }
                                
                                $item_row             = array();
                                $item_row['order_id'] = $order_id;
                                
                                $item_row['buyer_id']   = $base_row['buyer_user_id']; // 买家user_id  冗余
                                $item_row['store_id']   = $base_row['store_id']; // 店铺ID
                                $item_row['product_id'] = $pulse['product_id']; // 产品id
                                $item_row['item_id']    = $pulse['item_id']; // 货品id
                                $item_row['item_name']  = $pulse['product_item_name']; // 商品名称
                                
                                $item_row['category_id'] = @$pulse['category_id']; // 商品对应的类目ID
                                $item_row['spec_id']     = @$pulse['spec_id']; // 规格id
                                $item_row['spec_info']   = @$pulse['spec_info']; // 规格描述

                                $item_row['item_unit_price']       = $pulse['item_unit_price']; // 商品价格单价
                                $item_row['item_unit_points']       = $pulse['item_unit_points']; // 商品价格单价
                                $item_row['order_item_unit_price'] = $pulse['item_sale_price']; // 商品实际成交价单价
                                $item_row['order_item_quantity']   = $pulse['cart_quantity']; // 商品数量
                                $item_row['order_item_image']      = $pulse['product_image']; // 商品图片
                                $item_row['order_item_return_num'] = 0; // 退货数量
                                $item_row['order_item_amount']     = $pulse['subtotal']; // 商品实际总金额 =  goods_pay_unit_price * goods_quantity

                                $item_row['order_item_discount_amount'] = $item['item_discount_amount']; // 优惠金额  负数
                                $item_row['policy_discountrate']        = $item['policy_discountrate']; // 价格策略折扣率%

                                $item_row['order_item_adjust_fee']        = 0; // 手工调整金额 负数
                                $item_row['order_item_points_fee']        = 0; // 积分费用
                                $item_row['order_item_payment_amount']    = $pulse['subtotal']; // 实付金额 : goods_payment_amount =  goods_amount + goods_discount_amount + goods_adjust_fee + goods_point_fee
                                $item_row['order_item_evaluation_status'] = 0; // 评价状态: 0-未评价;1-已评价
                                $item_row['activity_type_id']             = @$pulse['activity_type_id']; // 活动类型:0-默认;1101-加价购=搭配宝;1102-店铺满赠-小礼品;1103-限时折扣;1104-优惠套装;1105-店铺优惠券coupon优惠券;1106-拼团;1107-满减送;1108-阶梯价
                                $item_row['activity_id']                  = @$pulse['activity_id']; // 促销活动ID:与activity_type_id搭配使用, 团购ID/限时折扣ID/优惠套装ID
                                
                                if( !$item_row['activity_id'] ){
                                    $item_row['activity_id'] = $pulse['actId'];
                                    $activity_row = Store_ActivityBaseModel::getInstance()->getOne( $item_row['activity_id'] );
                                    $item_row['activity_type_id']             = @$activity_row['activity_type_id'];
                                    $item_row['activity_rule'] = @$activity_row['activity_rule'];
                                }


                                $item_row['order_item_unit_price']      = round(((($pulse['subtotal'] / $store_item['order_money_select_items']) * $base_row['order_payment_amount'])/$pulse['cart_quantity']),2); // 商品实际成交价单价
                                $item_row['order_item_payment_amount']    = $item_row['order_item_unit_price'] * $item_row['order_item_quantity'] ;
                                $item_row['order_item_amount']           = $item_row['order_item_unit_price']*$item_row['order_item_quantity'];


                                //根据分类获取category_commission_rate
                                if (isset($category_rate_row[$item_row['category_id']]))
                                {

                                }
                                else
                                {
                                    $category_row                                = Base_ProductCategoryModel::getInstance()->getOne($item_row['category_id']);
                                    $category_rate_row[$item_row['category_id']] = $category_row['category_commission_rate'];
                                }
                                
                                $item_row['order_item_commission_rate'] = $category_rate_row[$item_row['category_id']]; // 分佣金比例
                                $item_row['order_item_commission_fee']  = $item_row['order_item_payment_amount'] * $item_row['order_item_commission_rate'] / 100; // 分佣金



                                $item_rows[] = $item_row;
                            }
                        }
                    }
                }

               

                //修正一下金额
                if( ($order_item_payment_amount = array_sum(array_column($item_rows,'order_item_payment_amount'))) !=  $base_row['order_payment_amount'] ){
                    $item_rows[count($item_rows) - 1 ]['order_item_payment_amount'] += $base_row['order_payment_amount'] - $order_item_payment_amount;
                    $item_rows[count($item_rows) - 1 ]['order_item_amount'] = $item_rows[count($item_rows) - 1 ]['order_item_payment_amount'];
                }

               if($item_rows){
               
               }else{
                  throw new Zero_Exception_Db(__('商品信息有误或商品不可售卖!'));
               }
              
               foreach ($item_rows as $item_row)
               {
                   // 下单减去库存，暂时在这个地方处理吧
                   $flag1 =  $Product_ItemModel -> reduceStock($item_row,$info_row['chain_id']);
                   $flag  =  $flag && $flag1 ;

                   $flag = $Order_ItemModel->add($item_row);

                   if (false === check_rs($flag, $rs_row))
                   {
                       /*print_r($rs_row);die;*/
                       throw new Zero_Exception_Db(__('保存订单信息数据失败!'));
                   }

               }

                //file_put_contents("878.txt",json_encode($item_rows));
                $data_row['order_id']              = $order_id; // 订单Id
                $data_row['order_desc']            = ''; // 订单描述
                $data_row['order_delay_time']      = 0; // 延迟时间,默认为0 - 收货确认
                $data_row['delivery_type_id']      = $checkout_row['delivery_type_id']; // 配送方式
                $data_row['delivery_time_id']      = $checkout_row['delivery_time_id']; // 配送时间:要求，不限、周一~周五、周末等等
                $data_row['invoice_type_id']       = $checkout_row['invoice_type_id']; // 发票类型(ENUM):0-none; 1-普通; 2-电子;3-增值
                $data_row['order_invoice_title']   = $checkout_row['order_invoice_title']; // 发票信息
                if($data_row['order_invoice_title']){

                }else{
                    $data_row['order_invoice_title'] ="";
                }
                $data_row['piao']   = $checkout_row['piao']; // 是否显示发票 1 不要发票 2 要开发票信息
                if( $data_row['piao']==2 && $checkout_row['invoice_company_code'] )
                {
                    $data_row['order_invoice_title']=$data_row['order_invoice_title']."&".$checkout_row['invoice_company_code']."&".$checkout_row['invoice_beizhu'];
                }

                $data_row['order_message']         = $store_message[$base_row['store_id']];
                 if($data_row['order_message']){

                }else{
                    $data_row['order_message'] ="";
                }


                $data_row['order_item_amount']     = $store_item['order_money_select_items']; // 商品总价格/商品金额, 不包含运费
                $data_row['order_adjust_fee']      = $hx_civil_adjust; // 手工调整费用店铺优惠（文明积分兑换时为店铺承担的全部金额）
                $data_row['order_points_fee']      = 2 == $cart_type_id ? $item['points_amount'] : 0; // 积分费用, 只考虑每次兑换一个，此处直接复用item变量，反正只有一个
                ; // 积分抵扣费用 是否采用负数？
               
                $data_row['order_discount_amount']      = $store_item['activityDiscountMoney'] + $store_item['order_user_discount_amount']; // 折扣价格/优惠总金额
                $data_row['order_shipping_fee_amount']  = $store_item['freight']; // 运费价格/运费金额
                $data_row['order_shipping_fee']         = $store_item['freight']; // 实际运费金额-卖家可修改
                $data_row['voucher_id']                 = @$order_voucher_row['voucher_id']; // 优惠券id/优惠券/返现:发放选择使用
                $data_row['voucher_number']             = @$order_voucher_row['voucher_code']; // 优惠券编码
                $data_row['voucher_price']              = @$order_voucher_row['voucher_price']; // 优惠券面额
                $data_row['platform_voucher_id']        = @$order_voucher_row['platform_voucher_id'];
                $data_row['platform_order_price']       = @$order_voucher_row['platform_order_price']; // 实际抵扣金额
                $data_row['platform_voucher_number']    = @$order_voucher_row['platform_voucher_number'];
                $data_row['platform_voucher_price']     = @$order_voucher_row['platform_voucher_price'];


                //@todo 红包
                $data_row['redpacket_id']          = @$order_redenvelopes_row['redenvelopes_id'];// 红包id-平台优惠券
                $data_row['redpacket_number']      = @$order_redenvelopes_row['redenvelopes_code']; // 红包编码
                $data_row['redpacket_price']       = @$order_redenvelopes_row['redenvelopes_price']; // 红包面额
                $data_row['order_redpacket_price'] = 0; // 红包抵扣订单金额
                $data_row['order_resource_ext1'] = $order_resource_ext1_use; //
                $data_row['order_refund_status']   = 0; // 退款状态:0-是无退款;1-是部分退款;2-是全部退款
                $data_row['order_return_status'] = 0; // 退货状态(ENUM):0-是无退货;1-是部分退货;2-是全部退货
                $data_row['order_return_num']    = 0; // 退货数量
                $data_row['order_commission_fee']        = array_sum(array_column($item_rows, 'order_item_commission_fee')); // 平台交易佣金
                $data_row['order_commission_fee_refund'] = 0; // 平台交易佣金-退款
                $data_row['order_points_add']            = 0; // 订单赠送积分
                $data_row['order_bp_add']            = 0; // 订单赠送积分
                $data_row['order_promotion_info']        = 0; // 促销信息
                $data_row['order_cancel_identity']       = 1; // 订单取消者身份(ENUM):1-买家; 2-卖家; 3-系统
                $data_row['order_cancel_reason']         = ''; // 订单取消原因
                //$data_row['order_cancel_time']      = 0          ; // 订单取消时间
                
                //$data_row['chain_id'] = @$order_request_rows['chain_id']; // 门店id
                $flag                 = $Order_DataModel->add($data_row);

                if (false === check_rs($flag, $rs_row))
                {
                    throw new Zero_Exception_Db(__('保存订单数据失败!'));
                }

                if($data_row['redpacket_id'] > 0)
                {
                    // 添加红包使用通知
                    $message_id = 'red-packet-use-reminding';
                    $args = array(
                        'order_id' => $order_id,
                    );
                    Message_TemplateModel::getInstance()->sendNoticeMsg($base_row['buyer_user_id'], 0, $message_id, $args);
                }
                
            }
            
            $order_id_row[] = $order_id;
            
            //获取店铺主账号
            $store_base_row = Store_BaseModel::getInstance()->getOne($base_row['store_id']);
            $seller_id      = $store_base_row['user_id'];
            
            if (!$seller_id)
            {
                throw  new Exception(sprintf(__('商家信息有误！商家主账号Id: %s'), $seller_id));
            }
            
            if (2 == $cart_type_id && ture == false)//针对积分兑换订单之前是不写入pay_consum_trade,现调整为和常规订单一样流程
            {

            }
            else
            {

                //或者通过API
                $consume_trade_row['order_id']                    = $order_id; // 商户订单id
                $consume_trade_row['buyer_id']                    = $base_row['buyer_user_id']; // 买家id
                $consume_trade_row['seller_id']                   = $seller_id; // 卖家id, 店铺主账号
                $consume_trade_row['store_id']                    = $base_row['store_id']; // 卖家id
                $consume_trade_row['chain_id']                    = @$order_request_rows['chain_id']; // 卖家id
                $consume_trade_row['order_state_id']              = $info_row['order_state_id']; // 订单状态
                $consume_trade_row['trade_is_paid']               = StateCode::ORDER_PAID_STATE_NO; // 未支付
                $consume_trade_row['trade_type_id']               = StateCode::TRADE_TYPE_SHOPPING; // 交易类型
                $consume_trade_row['payment_channel_id']          = 0; // 支付渠道
                $consume_trade_row['app_id']                      = 0; // app_id
                $consume_trade_row['server_id']                   = 0; // 服务器id
                $consume_trade_row['trade_mode_id']               = 1; // 交易类型:1-担保交易;  2-直接交易
                $consume_trade_row['order_payment_amount']        = $base_row['order_payment_amount']; // 总付款额度: trade_payment_amount + trade_payment_money + trade_payment_recharge_card + trade_payment_points
                $consume_trade_row['order_commission_fee']        = $data_row['order_commission_fee']; // 平台交易佣金
                $consume_trade_row['trade_payment_amount']        = $base_row['order_payment_amount']; // 实付金额:在线支付金额
                $consume_trade_row['trade_payment_money']         = 0; // 余额支付
                $consume_trade_row['trade_payment_recharge_card'] = 0; // 充值卡余额支付
                $consume_trade_row['trade_payment_points']        = 0; // 积分支付
                $consume_trade_row['trade_payment_credit']        = 0; // 信用支付
                $consume_trade_row['trade_payment_redpack']       = 0; // 红包支付
                $consume_trade_row['trade_discount']              = $data_row['order_discount_amount']+ $data_row['voucher_price']+$data_row['redpacket_price']; // 折扣优惠
                $consume_trade_row['trade_amount']                = $store_item['order_money_select_items']; // 总额虚拟:trade_order_amount + trade_discount

                $consume_trade_row['trade_date']                  = get_date($time); // 年-月-日
                $consume_trade_row['trade_year']                  = $info_row['order_year']; // 年
                $consume_trade_row['trade_month']                 = $info_row['order_month']; // 月
                $consume_trade_row['trade_day']                   = $info_row['order_day']; // 日
                $consume_trade_row['trade_title']                 = $info_row['order_title']; // 标题
                $consume_trade_row['trade_remark']                 = $data_row['order_message']; // 备注

                

                $Consume_TradeModel = Consume_TradeModel::getInstance();
                $flag               = $Consume_TradeModel->add($consume_trade_row);

                if (false === check_rs($flag, $rs_row))
                {
                    throw new Zero_Exception_Db(__('订单支付信息失败!'));
                }
                else
                {

                    if ($base_row['order_payment_amount'] <= 0  )
                    {
                        //订单付款状态处理，
                        // 不需要添加收款记录，直接修改订单状态
                        $order_id_row_temp = array($order_id);
                        $flag = Order_BaseModel::getInstance()->setPaidYes($order_id_row_temp);

                        if (false === check_rs($flag, $rs_row))
                        {
                            throw new Zero_Exception_Db(__('订单支付状态修改失败!'));
                        }
                        else
                        {
                            $cart_data['is_paid'] = true;
                        }

                        //修改consume_trade
                        // $consume_trade_rows = $Consume_TradeModel->find(array('order_id'=>$order_id));
                        // $consume_trade_id_row = array_column($consume_trade_rows, 'consume_trade_id');
                        // $flag = $Consume_TradeModel->edit($consume_trade_id_row,array('trade_is_paid'=>StateCode::ORDER_PAID_STATE_YES));

                        // if (false === check_rs($flag, $rs_row))
                        // {
                        //     throw new Zero_Exception_Db(__('订单支付状态修改失败!'));
                        // }
                        
                    }

                    //分销用户来源 - 平台推广员功能，佣金平台出
                    if (Base_ConfigModel::ifPlantformFx() || Base_ConfigModel::ifStoreFx())
                    {
                        $base_row['order_commission_fee']        = $data_row['order_commission_fee']; // 实付金额:在线支付金额
                        
                        Distribution_UserOrderModel::getInstance()->initDistributionUserOrder($base_row, $item_rows);
                        //Distribution_UserOrderModel::getInstance()->settleDistributionUserOrder2($order_id);//千万别打开，用不到
                    }

                     //城市分站
                    if( Base_ConfigModel::ifSubsite() ){

                        $order_row = $base_row + $data_row;
                        $flag = $this->initSubsiteOrderCommission($order_row);

                        if (false === check_rs($flag, $rs_row))
                        {
                            throw new Zero_Exception_Db(__('订单提交信息失败!'));
                        }

                    }

                    //批发商品订单 判断是否开启批发市场 
                    if( Base_ConfigModel::ifSupplier() )
                    {
                        $flag = $this->addDistributorOrder( $store_item,$checkout_row,$cart_data['address_row'],$cart_data['info'],$order_id );

                        if (false === check_rs($flag, $rs_row))
                        {
                            throw new Zero_Exception_Db(__('订单提交信息失败!'));
                        }
                    }

                    //todo 京东下单 预存款下单 支付后确认订单 直接扣京东预存款
                    if($store_item['is_jd_order'] && $store_item['jd_skuNums'] && (false !== check_rs($flag, $rs_row))){

                        //商品
                        $skuNumInfo   = $store_item['jd_skuNums'];
                        //收货地址
                        $user_address                   = array();
                        $address                        = $delivery_row['da_province'] . $delivery_row['da_city'] . $delivery_row['da_county'] . $delivery_row['da_address'];
                        $user_address['ud_name']        = $delivery_row['da_name'];
                        $user_address['da_mobile']      = $delivery_row['da_mobile'];
                        $user_address['jd_provinceId']  = $delivery_row['jd_provinceId'];
                        $user_address['jd_cityId']      = $delivery_row['jd_cityId'];
                        $user_address['jd_countyId']    = $delivery_row['jd_countyId'];
                        $user_address['jd_townId']      = $delivery_row['jd_townId'];
                        $user_address['address']        = $address;
                        //订单信息
                        $jd_order_row                   = array();
                        $jd_order_row['remark']         = '';         //备注
                        $jd_order_row['store_id']       = $store_item['store_id'];         //
                        $jd_order_row['buyer_user_id']  = $cart_data['buyer_user_id'];     //

                        /*------------------------------start----------------------------------*/
                       // $plantform_store_price = 0;//平台给店铺的价格;
                      //  $plantform_store_price_freight = 0;//运费
                        //京东商品手续费
                       // $charge = Base_ConfigModel::getConfig('site_jd_service_charge'); //获取手续费比例


//                        $service_charge_money        = 0;
//
//                        foreach ($store_item['items'] as $i=>$item)
//                        {
//                            $plantform_store_price+=$item['plantform_store_price'];
//                        }
//
//                        //增加运费
//                        $plantform_store_price_freight += $store_item['freight'];

//                        if($charge){
//                            $service_charge_money = $base_row['order_payment_amount']*(float)$charge/100;//该笔订单的手续费;
//                        }else{
//                            $service_charge_money = 0;//该笔订单的手续费;
//                        }


                        /*-------------------------------end---------------------------------*/

                        //备注，一个订单有多个商品，存储到最终订单里面是，多个商品（平台给的店铺价之和）；手续费也是同样的逻辑

                        $jdData        = JD::submitOrderToJD($order_id, $jd_order_row, $skuNumInfo, $user_address);
                        // print_r($user_address);die;

                        if(is_array($jdData) && $jdData){
                            $base_edit_row['is_jd_order']     = StateCode::JD_ORDER_YES;   //京东订单
                            $base_edit_row['third_order_id']  = $jdData['jdOrderId'];        //京东订单
                            $flag = $this->edit($order_id, $base_edit_row);
                        }else{

                            $flag = false;
                            $message = JD::$message;
                            throw new Zero_Exception_Db(__('保存京东订单基础数据失败:!'.$message));

                        }


                        if (false === check_rs($flag, $rs_row))
                        {
                            throw new Zero_Exception_Db(__('保存订单基础数据失败!jd'));
                        }

                    }


                    if ($cart_ids)
                    {
                        //这里改写cart_ids,是为了解决以上代码中对购物车数据封装后丢失cart_id的问题，后期根据具体情况再做处理
                        $column_row = array();
                        //权限判断
                        $column_row['user_id']     = Zero_Perm::getUserId();
                        $column_row['cart_select'] = 1;
                        $cart_data2 = $User_CartModel->find($column_row);
                        $cart_ids = array_keys($cart_data2);

                        $User_CartModel->remove($cart_ids);
                    }
                }
            }
        }

        
        return is_ok($rs_row) ? $order_id_row : false;
    }
    
    /**
     * 读取分页列表
     *
     * @param  array $column_row where查询条件
     * @param  array $sort 排序条件order by
     * @param  int $page 当前页码
     * @param  int $rows 每页显示记录数
     *
     * @return array $data_rows 返回的查询内容
     * @access public
     */
    public function getLists($column_row = array(), $sort = array(), $page = 1, $rows = 500)
    {

        $column_row = self::fixColumn($column_row);
        
        $Order_InfoModel = Order_InfoModel::getInstance();
        $order_rows      = $Order_InfoModel->getLists($column_row, $sort, $page, $rows);

        $channel_rows = Base_ExternalChannelModel::getInstance()->find();
        $channel_name_map = array_column($channel_rows, 'channel_name','channel_id');

        $channelList = Payment_ChannelModel::$channelList;
        
        $order_id_row = array_column($order_rows['items'], 'order_id');

        //修正门店自提数据快捷显示。
        $chain_order_ids = array();
        $chain_order_item_rows = array();

        foreach ($order_rows['items'] as $key => $order_info_row)
        {
            $order_rows['items'][$key]['payment_channel_name'] = "";// 支付渠道
            $payment_channel_code = $order_info_row["payment_channel_code"];
            if(isset($channelList["$payment_channel_code"])){
                 $order_rows['items'][$key]['payment_channel_name'] = $channelList["$payment_channel_code"] ;// 支付渠道
            }

            //虚拟或者自提订单id  或者门店订单
            if (($order_info_row['kind_id'] != StateCode::PRODUCT_KIND_ENTITY) || ($order_info_row['kind_id'] == StateCode::PRODUCT_KIND_ENTITY && $order_info_row['delivery_type_id'] == StateCode::DELIVERY_TYPE_SELF_PICK_UP) || 
                $order_info_row['chain_id'] >0 )
            {
                $chain_order_ids[] = $order_info_row['order_id'];
            }

            $order_rows['items'][$key]['order_time'] = date('Y-m-d H:i:s',$order_info_row['order_time']);
            $order_rows['items'][$key]['order_deal_time'] = date('Y-m-d H:i:s',$order_info_row['order_deal_time']);

            $order_rows['items'][$key]['channel_name'] = isset($channel_name_map[$order_info_row['channel_id']])?$channel_name_map[$order_info_row['channel_id']]:'';
        }

        if ($chain_order_ids)
        {
            $OrderItemModel  = Order_ItemModel::getInstance();
            $order_item_rows = $OrderItemModel->find(array('order_id' => $chain_order_ids));

            foreach ($order_item_rows as $order_item_row)
            {
                $chain_order_item_rows[$order_item_row['order_id']] = $order_item_row;
            }
        }
        

        $Order_DataModel = Order_DataModel::getInstance();
        $order_data_rows = $Order_DataModel->get($order_id_row);

        $base_rows = $this->get($order_id_row);

        $buyer_user_ids = array_column($order_rows['items'],'buyer_user_id');
        $User_BaseModel = User_BaseModel::getInstance();
        $user_rows = $User_BaseModel->get( $buyer_user_ids );

        
        foreach ($order_rows['items'] as $key => $order_info_row)
        {

            $order_rows['items'][$key] = $order_info_row + (array)$base_rows[$order_info_row['order_id']] + (array)$order_data_rows[$order_info_row['order_id']];
            $order_rows['items'][$key]['order_state_name'] = StateCode::getText($order_info_row['order_state_id']);

            //修正门店订单数据
            if (isset($chain_order_item_rows[$order_info_row['order_id']]))
            {
                $order_rows['items'][$key] = $order_info_row + $chain_order_item_rows[$order_info_row['order_id']]  +  $order_rows['items'][$key] ;
            }

            $order_rows['items'][$key]['buyer_user_name'] = $user_rows[$order_info_row['buyer_user_id']]['user_account'];
            $store_info = Store_BaseModel::getInstance()->get($order_info_row['store_id']);
            $order_rows['items'][$key]['store_name'] = $store_info[$order_info_row['store_id']]['store_name'];
        }

        return $order_rows;
    }

    /**
     * 加入订单item信息
     * @param array $data
     */
    public function fixChainOrderItem($data = array())
    {
        $tmp_rows = array();
        $isMultiple = Zero_Utils_Array::isMultiple($data);

        if ($data)
        {
            if (!$isMultiple) {
                $tmp_rows[] = $data;
            } else {
                $tmp_rows = $data;
            }
            $order_ids = array_column_unique($tmp_rows, 'order_id');

            $order_item_rows = Order_ItemModel::getInstance()->find(array('order_id' => $order_ids));

            foreach ($tmp_rows as $key=>$tmp_row) {
                foreach ($order_item_rows as $k => $order_item_row) {
                    if ($order_item_row['order_id'] == $tmp_row['order_id']) {
                        $tmp_rows[$key] = array_merge($tmp_row, $order_item_row);
                    }
                }
            }
        }

        return $data = $isMultiple ? $tmp_rows : $tmp_rows[0];
    }
    
    public static function fixColumn($column_row = array())
    {
        if (isset($column_row['order_state_id']))
        {
            //未付款
            if ($column_row['order_state_id'] == StateCode::ORDER_STATE_WAIT_PAY)
            {
                unset($column_row['order_state_id']);
                $column_row['order_is_paid']     = array(
                    StateCode::ORDER_PAID_STATE_NO,
                    StateCode::ORDER_PAID_STATE_PART
                );
                $column_row['order_state_id:!='] = StateCode::ORDER_STATE_CANCEL;
            }
            
            //已付款
            elseif ($column_row['order_state_id'] == StateCode::ORDER_STATE_WAIT_PAID)
            {
                unset($column_row['order_state_id']);
                $column_row['order_is_paid'] = StateCode::ORDER_PAID_STATE_YES;
            }
            
            //店铺未评价
            elseif ($column_row['order_state_id'] == 'state_noeval')
            {
                $column_row['order_state_id']                = StateCode::ORDER_STATE_FINISH;
                $column_row['order_buyer_evaluation_status'] = 0;
                $column_row['order_return_state_id'] = [0,1];

            }

            elseif ($column_row['order_state_id'] == 'state_noevaled')
            {
                $column_row['order_state_id']                = StateCode::ORDER_STATE_FINISH;
                $column_row['order_buyer_evaluation_status'] = 1;
                $column_row['order_return_state_id'] = [0,1];
            }

            //待自提
            elseif ($column_row['order_state_id'] == StateCode::ORDER_STATE_SELF_PICKUP)
            {
                $column_row['order_state_id']                = StateCode::ORDER_STATE_WAIT_SHIPPING;
                $column_row['delivery_type_id'] = StateCode::DELIVERY_TYPE_SELF_PICK_UP;
            }
            
        }
        
        if (isset($column_row['order_search_key']))
        {
            $column_row['order_id'] = $column_row['order_search_key'];
            
            //或者搜索订单名称 order_data
            //$column_row['order_title:LIKE'] = '%' . $order_key . '%';
        }

        return $column_row;
    }
    
    public function getOrderInfoLists($column_row = array(), $sort = array(), $page = 1, $rows = 500)
    {
        $column_row = self::fixColumn($column_row);

        /* @var $Order_InfoModel Order_InfoModel */
        $Order_InfoModel = Order_InfoModel::getInstance();
        $order_rows      = $Order_InfoModel->getLists($column_row, $sort, $page, $rows);
        
        
        $order_id_row = array_column($order_rows['items'], 'order_id');
        
        if ($order_id_row)
        {
            $store_id_row = array_column_unique($order_rows['items'], 'store_id');
            
            if (isset($column_row['kind_id']) && $column_row['kind_id'] == StateCode::PRODUCT_KIND_FUWU)
            {
                /* @var $Order_ChainCodeModel Order_ChainCodeModel */
                //$Order_ChainCodeModel = Order_ChainCodeModel::getInstance();
                //$chain_code_rows      = $Order_ChainCodeModel->find(array('order_id' => $order_id_row));
            }
            
            //$OrderDataModel  = Order_DataModel::getInstance();
            $order_base_rows = $this->get($order_id_row);
            
            $StoreBaseModel = Store_BaseModel::getInstance();
            $store_rows     = $StoreBaseModel->get($store_id_row);
            
            $OrderItemModel  = Order_ItemModel::getInstance();
            $order_item_rows = $OrderItemModel->find(array('order_id' => $order_id_row));

            /* 邮费 */
            $Order_DataModel  = Order_DataModel::getInstance();
            $order_data_rows = $Order_DataModel->find(array('order_id' => $order_id_row));
            
            //订单活动类型
            $activity_type_ids      = array_column_unique($order_item_rows, 'activity_type_id');
            $Base_ActivityTypeModel = Base_ActivityTypeModel::getInstance();
            $activity_rows          = $Base_ActivityTypeModel->get($activity_type_ids);
            
            
            //订单商品
            $order_item_temp_rows = array();
            
            //订单活动状态
            foreach ($order_item_rows as $order_item_id => $order_item_row)
            {
                if ($order_item_row['activity_type_id'])
                {
                    $order_item_rows[$order_item_id]['activity_type_name'] = @$activity_rows[$order_item_row['activity_type_id']]['activity_type_name'];
                }
                
                $order_item_temp_rows[$order_item_row['order_id']][] = $order_item_row;
            }
            
            
            foreach ($order_rows['items'] as $key => $order_info_row)
            {
                
             

            $order_rows['items'][$key]                 = $order_info_row + (array)$order_base_rows[$order_info_row['order_id']] + (array)$order_data_rows[$order_info_row['order_id']];



            // 超时没有支付，自动取消订单
            $spacetime = time() - $order_info_row["order_time"];

           
            if($order_row["order_state_id"] == StateCode::ORDER_STATE_WAIT_PAY && $order_row["order_is_paid"] == StateCode::ORDER_PAID_STATE_NO  &&  $spacetime > Order_BaseModel::CANCEL_TIME*60*60){
              // 取消订单                   
                $this->sql->startTransactionDb();
                $order_id_cancel =  array();
                $order_id_cancel[] = $order_info_row["order_id"] ;
              
                $order_row_temp = array();
                $order_row_temp["handleAct"] = "1" ;// 自动取消
                $order_row_temp[$order_info_row["order_id"]] = $order_info_row ;
                $flag = $this->cancel($order_id_cancel, $order_row_temp);
                if($flag && $this->sql->commitDb()){
                   $order_info_row["order_state_id"] = StateCode::ORDER_STATE_CANCEL ;
                   $order_rows['items'][$key]["order_state_id"] = StateCode::ORDER_STATE_CANCEL ;
                }else{
                   $this->sql->rollBackDb();
                }
            }


                $order_rows['items'][$key]['item']         = (array)@$order_item_temp_rows[$order_info_row['order_id']];
                $order_rows['items'][$key]['self_support'] = @$store_rows[$order_info_row['store_id']]['store_is_selfsupport'];
                
                $order_rows['items'][$key]['order_state_name'] = StateCode::getText($order_info_row['order_state_id']);

                $order_return = Order_ReturnModel::getInstance()->findOne(['order_id' => $order_info_row['order_id']]);
                if(!empty($order_return))
                    $order_rows['items'][$key]['order_state_name'] = StateCode::getText($order_return['return_state_id']);
                
                $order_rows['items'][$key]['if_buyer_cancel']    = self::ifCancel($order_info_row['order_state_id'], $order_info_row['order_is_paid']);
                $order_rows['items'][$key]['if_logistics']       = self::ifLogistics($order_info_row['order_state_id']);
                $order_rows['items'][$key]['order_shipping_fee'] = intval(@$order_data_rows[$order_info_row['order_id']]['order_shipping_fee']);
                $order_rows['items'][$key]['order_payment_name'] = StateCode::getText($order_info_row['payment_type_id']);

                $order_rows['items'][$key]['if_edit_fee'] = self::ifEditFee($order_info_row['order_state_id'], $order_info_row['order_is_paid']);

                
                $order_rows['items'][$key]['is_virtual'] = StateCode::PRODUCT_KIND_ENTITY != $order_info_row['kind_id'] ? 1 : 0;

            
                $order_rows['items'][$key]['can_cancel'] = self::canCancel( $order_info_row['order_id'],$order_info_row );

                $order_rows['items'][$key]['can_remove'] = self::canRemove( $order_info_row['order_id'],$order_info_row );

                $order_rows['items'][$key]['can_paid']   = self::canPaid( $order_info_row['order_id'],$order_info_row );

                $order_rows['items'][$key]['can_receive']= self::canReceive($order_info_row['order_id'],$order_info_row );

                $order_rows['items'][$key]['can_return']= self::canReturn( $order_info_row['order_id'],$order_info_row );

              
                $order_rows['items'][$key]['can_picking']       = self::canPicking($order_info_row['order_id'],$order_info_row['order_state_id']);
                $order_rows['items'][$key]['can_shipping']      = self::canShipping($order_info_row['order_id'],$order_info_row['order_state_id']);

            }
        }
        
        
        return $order_rows;
        
    }


    /**
     * 修改订单为下一个待处理状态，默认个人根据流程获取下一状态 
     * 简化了下单流程 去掉了商家审核，平台审核等鸡肋操作 下单 付款 发货 确认收货 订单状态(LIST):2011-待订单审核;2013-待财务审核;2020-待配货/待出库审核;2030-待发货;2040-已发货/待收货确认;2060-已完成/已签收;2070-已取消/已作废;
     *
     * @param  int $order_id_row 订单id
     * @param  int $order_state_id 当前订单状态
     *
     * @param array $order_row 订单数据
     * @param int $order_next_state_id 下一状态
     * @return bool|int
     * @access public
     */
    public function editNextState(&$order_id_row, $order_state_id, $order_row = array(),$order_next_state_id = 0)
    {   
        $rs_row = array();

        if (!$order_next_state_id) {
            //获取订单的下一条状态
            switch ( $order_state_id ) {
                case StateCode::ORDER_STATE_WAIT_PAY:
                     $order_next_state_id = StateCode::ORDER_STATE_PICKING;
                    //$order_next_state_id = StateCode::ORDER_STATE_WAIT_SHIPPING;
                    break;
                case StateCode::ORDER_STATE_PICKING:
                    $order_next_state_id = StateCode::ORDER_STATE_WAIT_SHIPPING;
                    break;
                case StateCode::ORDER_STATE_WAIT_SHIPPING:
                    $order_next_state_id = StateCode::ORDER_STATE_SHIPPED;
                    break;
                case StateCode::ORDER_STATE_SHIPPED:
                    $order_next_state_id = StateCode::ORDER_STATE_FINISH;
                    break;
            }
        }



        if($order_next_state_id == StateCode::ORDER_STATE_PICKING){
            // 待出库配货的，直接修改成待发货，因为已经去掉了出库的功能
            // 20200624
            $order_next_state_id = StateCode::ORDER_STATE_WAIT_SHIPPING ;
        }
        
       
        $flag = $this->editOrderBaseNextState($order_id_row, $order_state_id, $order_next_state_id);
        check_rs($flag, $rs_row);
        
        $flag = $this->editOrderInfoNextState($order_id_row, $order_state_id, $order_next_state_id);
        check_rs($flag, $rs_row);
        
        
        //添加日志
        $flag = $this->addOrderStateLog($order_id_row, $order_state_id, $order_next_state_id, $order_row);
        check_rs($flag, $rs_row);
        
       
        return is_ok($rs_row) ? $order_id_row : false;
    }
    
    
    /**
     * 修改订单为下一个待处理状态
     *
     * @param  int $order_id_row 订单id
     * @param  int $order_state_id 当前订单状态
     * @param  int $order_next_state_id 下一个状态
     *
     * @access public
     */
    public function editOrderBaseNextState(&$order_id_row, $order_state_id, $order_next_state_id)
    {
       
        $flag = $this->edit($order_id_row, array('order_state_id' => $order_next_state_id), null, array('order_state_id' => $order_state_id));
        
        return $flag;
        
    }
    
    /**
     * 1.修改订单为下一个待处理状态,并几率当前状态处理时间
     *
     *
     * @param  int $order_id_row 订单id
     * @param  int $order_state_id 当前订单状态
     * @param  int $order_next_state_id 下一个状态
     *
     * @access public
     */
    public function editOrderInfoNextState(&$order_id_row, $order_state_id, $order_next_state_id)
    {


        //当前状态
        $time = time();
        
        if ($order_state_id == StateCode::ORDER_STATE_WAIT_PAY)
        {   
            
        
            $fieldrow = array();
            $fieldrow["order_state_id"] =  $order_next_state_id ;
            $fieldrow["order_is_paid"] =  StateCode::ORDER_PAID_STATE_YES ;
            $fieldrow["order_deal_time"] =   $time ;
            $fieldrow["payment_time"] =  get_datetime() ;
            if(isset($_POST["paymentchannelcode"]) && $_POST["paymentchannelcode"]){
                // 支付渠道编码，区分支付宝，微信，其他的.......
                $fieldrow["payment_channel_code"] =  $_POST["paymentchannelcode"] ;
            }


            $flag = Order_InfoModel::getInstance()->edit($order_id_row, $fieldrow, null, array('order_is_paid!' => StateCode::ORDER_PAID_STATE_YES));
        }
        else if($order_state_id == StateCode::ORDER_STATE_PICKING){
            $flag = Order_InfoModel::getInstance()->edit($order_id_row, array(
                                                                          'order_state_id' => $order_next_state_id,
                                                                          'order_is_out' => StateCode::ORDER_PICKING_STATE_YES,
                                                                          'order_deal_time' => $time
                                                                      ), null, array(
                                                             'order_state_id' => $order_state_id,
                                                             'order_is_out' => StateCode::ORDER_PICKING_STATE_NO
                                                         ));
        }
        else if ($order_state_id == StateCode::ORDER_STATE_WAIT_SHIPPING) //待发货
        {
            $flag = Order_InfoModel::getInstance()->edit($order_id_row, array(
                                                                          'order_state_id' => $order_next_state_id,
                                                                          'order_is_shipped' => StateCode::ORDER_SHIPPED_STATE_YES,
                                                                          'order_deal_time' => $time
                                                                      ), null, array(
                                                             'order_state_id' => $order_state_id,
                                                             'order_is_received' => 0
                                                         ));
            
        }
        else if ($order_state_id == StateCode::ORDER_STATE_SHIPPED) //待收获确认
        {
            $flag = Order_InfoModel::getInstance()->edit($order_id_row, array(
                                                                          'order_state_id' => $order_next_state_id,
                                                                          'order_is_received' => 1,
                                                                          'order_deal_time' => $time,
                                                                          'order_finished_time' => get_datetime()
                                                                      ), null, array(
                                                             'order_state_id' => $order_state_id,
                                                             'order_is_received' => 0
                                                         ));
            
        }
        return $flag;
    }

    /**
     * 编辑邮费等信息
     *
     * @param $order_id
     * @param array $order_data_row 订单data数据
     * @param float $fee_amount 修改的邮费
     *
     * @return bool
     * @access public
     */
    public function editFee($order_id, &$order_data_row, $fee_amount)
    {
        $Order_DataModel = Order_DataModel::getInstance();
        
        if (!$order_data_row)
        {
            $order_data_row = $Order_DataModel->getOne($order_id);
        }
        
        $order_shipping_fee_diff = $fee_amount - $order_data_row['order_shipping_fee'];
        
        if ($order_shipping_fee_diff)
        {
            $flag = $Order_DataModel->edit($order_id, array('order_shipping_fee' => $order_shipping_fee_diff), true);
            
            
            if ($flag)
            {
                $flag = Order_BaseModel::getInstance()->edit($order_id, array('order_payment_amount' => $order_shipping_fee_diff), true);
                
                if ($flag)
                {
                    $Consume_TradeModel = Consume_TradeModel::getInstance();
                    $flag               = $Consume_TradeModel->editCond(array('order_id' => $order_id), array(
                        'trade_payment_amount' => $order_shipping_fee_diff,
                        'order_payment_amount' => $order_shipping_fee_diff,
                        'trade_amount' => $order_shipping_fee_diff
                    ), true);
                }
            }
            
            if ($flag)
            {
                $order_data_row['order_shipping_fee']      = $fee_amount;
                $order_data_row['order_shipping_fee_diff'] = $order_shipping_fee_diff;
            }
        }
        
        
        return $flag;
    }
    

    
    /**
     * 出库审核
     *
     * @param  int $order_id_row 订单id
     * @param  array $order_rows 订单数据
     *
     * @access public
     */
    public function reviewPicking(&$order_id_row, $order_rows = array())
    {

        $rs_row              = array();
        $order_id_review_row = array();

        //检测数据是否合法,过滤允许修改的数据
        if ($order_id_row)
        {
            if (!is_array($order_id_row))
            {
                $order_id_row[] = $order_id_row;
            }

            //第一个数据不匹配，从数据库读取，如果传入数组，则一定要匹配
            if (!isset($order_rows[$order_id_row[0]]))
            {
                $order_rows = $this->get($order_id_row);
            }

            foreach ($order_id_row as $order_id)
            {
                if (self::ifPicking($order_rows[$order_id]['order_state_id']))
                {
                    $order_id_review_row[] = $order_id;
                }
            }

        }
        else
        {
            throw  new Exception(__('请选择需要出库审核的订单'));

        }

        if (!$order_id_review_row)
        {
            throw  new Exception(__('无符合审核条件的订单！'));
        }

        $order_id_row = $order_id_review_row;


        //修改订单状态, 随机去一个订单获取店铺id
        $order_row = current($order_rows);
        $order_state_id = $order_row['order_state_id'];
        //  StateCode::ORDER_STATE_PICKING
        $flag = $this->editNextState($order_id_row, StateCode::ORDER_STATE_PICKING,$order_rows);
        // 此处代码无用先去掉
        /******

        if( $flag ){
            $order_rows = Order_InfoModel::getInstance()->get( $order_id_row );
            $flag = $this->synReview( $order_id_row,$order_rows,StateCode::ORDER_STATE_PICKING);
        }

        *****/

        return $flag ? $order_id_row : false;

        /*        $flag = $this->edit($order_id_review_row, array('order_state_id'=>StateCode::ORDER_STATE_WAIT_SHIPPING), null, array('order_state_id'=>StateCode::ORDER_STATE_PICKING));
                check_rs($flag, $rs_row);


                $Order_InfoModel = Order_InfoModel::getInstance();
                $flag = $Order_InfoModel->edit($order_id_review_row, array('order_state_id'=>StateCode::ORDER_STATE_WAIT_SHIPPING, 'order_is_out'=>1), null, array('order_is_out'=>0));

                check_rs($flag, $rs_row);

                return is_ok($rs_row) ? $order_id_row : false;*/
    }

      /**
     * 订单自提审核
     *
     * @param  int $order_id_row 订单id
     * @param  array $order_rows 订单数据
     *
     * @access public
     * @return bool
     */
    public function reviewPickUp(&$order_id_row, $order_rows = array())
    {
        $rs_row              = array();
        $order_id_review_row = array();
        $flag = true ;
        //检测数据是否合法,过滤允许修改的数据
        if ($order_id_row)
        {
            if (!is_array($order_id_row))
            {
                $order_id_row[] = $order_id_row;
            }

            //第一个数据不匹配，从数据库读取，如果传入数组，则一定要匹配
            if (!isset($order_rows[$order_id_row[0]]))
            {
                $order_rows = $this->get($order_id_row);
            }
            $Order_ChainCodeModel = Order_ChainCodeModel::getInstance();
            $order_chain_code_rows = Order_ChainCodeModel::getInstance()->get($order_id_row);

            foreach ($order_id_row as $order_id)
            {
                $orderbase = $order_rows[$order_id] ;

                if (self::ifPickUp($order_rows[$order_id]['order_state_id'], $order_chain_code_rows[$order_id]['chain_code_status']))
                {
                    $flag1 = $Order_ChainCodeModel->edit($order_id, array('chain_code_status' => StateCode::ORDER_PICKUP_CODE_USED));
                    $flag = $flag1 && $flag ;

                    if (false === $flag1) {
                        throw  new Exception(__('修改自提码状态失败'));
                    }
                    
                    $firow = array();
                    $firow["order_state_id"] = StateCode::ORDER_STATE_FINISH ;
                    $flag1 =Order_BaseModel::getInstance()->edit($order_id, $firow);
                    $flag = $flag1 && $flag ;

                    $firow = array();
                    $firow["order_is_shipped"] = StateCode::ORDER_SHIPPED_STATE_YES ;
                    $firow["order_state_id"] = StateCode::ORDER_STATE_FINISH ;
                    $firow["order_is_received"] = 1 ;
                    $firow["order_finished_time"] = date("Y-m-d H:i:s") ;
                    $firow["can_settlemented"] = StateCode::CAN_SETTLEMENTED ;


                    $flag2 = Order_InfoModel::getInstance()->edit($order_id,$firow);
                    $flag = $flag2 && $flag ;

                    $where = array();
                    $where["order_id"] = $order_id ;
                    $orderItemList = Order_ItemModel::getInstance() -> lists($where);

                    foreach($orderItemList['items'] as $kk=>$vv){
                      
                      $order_item_id = $vv["order_item_id"] ;
                      $firow = array();
                      $firow["order_state_id"] = StateCode::ORDER_STATE_FINISH ;
                      $flag3 = Order_ItemModel::getInstance()->edit($order_item_id,$firow);
                      // $flag = $flag3 && $flag ;

                    }



                    //添加核销员

            $user_id=Zero_Perm::getUserId();
            $user_basees=User_BaseModel::getInstance()->getOne($user_id);
            Order_InfoModel::getInstance()->edit($order_id,array('verification_user'=>$user_basees['user_nickname']));

                    /**
                     *
                     * 添加积分
                     */
                    //$rowinfo = Order_InfoModel::getInstance()->getOne($order_id);
                    $order_data_row = Order_DataModel::getInstance()->getOne($order_id);
                    $order_points_add = $order_data_row['order_points_add'];
                    $buyeruserid = $orderbase["buyer_user_id"];
                    $stordid = $orderbase["store_id"];
                    $flag1 = User_ResourceModel::points($buyeruserid, $order_points_add, PointsTypeModel::POINTS_TYPE_CONSUME, sprintf(__('购物获取积分 %s'), $order_points_add), $stordid);
                    //check_rs($flag, $rs_row);



                    // file_put_contents('77.txt', json_encode($orderItemList['items']));
                    $order_id_review_row[] = $order_id;
                }
            }

        }
        else
        {
            throw  new Exception(__('请选择需要发货审核的订单'));

        }

        if (!$order_id_review_row)
        {
            throw  new Exception(__('无符合审核条件的订单!！'));
        }

        $order_id_row = $order_id_review_row;
       
          // 直接修改状态
          // 根据提货码核销直接修改订单的状态为完成
        return $flag ? $order_id_row : false;
        

       

        //每次只处理一个订单。
         /******
        if (1 != count($order_id_row))
        {
            throw  new Exception(__('每次只可以操作一个订单！'));
        }

        //修改订单状态, 随机去一个订单获取店铺id
        $order_row = current($order_rows);
        $store_id  = $order_row['store_id'];

        //执行订单状态修改操作。可以for循环，将订单执行到完成状态。

        $times = 0;
        while ($times < 7)
        {
            $times ++;

            //读取订单当前状态，逐步修改到完成。
            //重新读取订单信息
            $order_rows = $this->get($order_id_row);
            $order_row = current($order_rows);

            //当前订单
            $order_state_id = $order_row['order_state_id'];

            if (StateCode::ORDER_STATE_SHIPPED == $order_state_id)
            {
                $flag = true;
                break;
            }

            //获取订单的下一条状态
            $order_next_state_id = Store_ConfigModel::getNextOrderProcess($store_id, $order_state_id);

            //
            $flag = $this->editNextState($order_id_row,  $order_state_id, $order_rows, $order_next_state_id);
        }


        return $flag ? $order_id_row : false;

        *****/
        /*
                $flag = $this->edit($order_id_review_row, array('order_state_id'=>StateCode::ORDER_STATE_SHIPPED), null, array('order_state_id'=>StateCode::ORDER_STATE_WAIT_SHIPPING));
                check_rs($flag, $rs_row);


                $Order_InfoModel = Order_InfoModel::getInstance();
                $flag = $Order_InfoModel->edit($order_id_review_row, array('order_state_id'=>StateCode::ORDER_STATE_SHIPPED), null, array('order_is_out'=>1, 'order_is_received'=>0));

                check_rs($flag, $rs_row);

                return is_ok($rs_row) ? $order_id_row : false;*/
    }



     /**
     * 同步删除订单
     *
     */
    public function synRemove( $order_id_row){
        $Order_InfoModel = Order_InfoModel::getInstance();
        $remove_id_row   = array();
        $dis_id_row      = array();

        $rs_row          = array();
        //检测数据是否合法,过滤允许修改的数据
        if ($order_id_row)
        {
            if (!is_array($order_id_row))
            {
                $order_id_row[] = $order_id_row;
            }
            
            $dis_order_rows = $Order_InfoModel->find(array('order_source_id'=>$order_id_row));
            $dis_id_row     = array_column($dis_order_rows, 'order_id');
        }
       
        if( $dis_id_row ){
            $order_id_row = $dis_id_row;
            $order_rows   = $dis_order_rows;

            foreach ($order_id_row as $order_id)
            {   
                

                if (Order_BaseModel::ifRemove($order_rows[$order_id]['order_state_id']))
                {
                    $remove_id_row[] = $order_id;
                }
            }

            if (!$remove_id_row)
            {
                throw  new Exception(__('无符合取消条件的订单！'));
            }

            $order_id_row = $remove_id_row;
            $data['order_buyer_hidden'] = 1;
            $flag = $Order_InfoModel->edit($order_id_row, $data);

            return is_ok($rs_row) ? $order_id_row : false;
        }
        return true;
     }

    /**
     * 记录订单操作日志
     *
     * @param string $order_id 订单ID
     * @param int $order_state_pre_id 订单操作之前的状态
     * @param int $order_state_id 订单状态
     * @param array $user_row 用户信息
     *
     * @access public
     * @return bool
     */
    public function addOrderStateLog($order_id_row, $order_state_pre_id, $order_state_id, $order_rows)
    {
        if (!$order_rows)
        {
            if ($order_id_row)
            {
                $order_rows = Order_BaseModel::getInstance()->get($order_id_row);
            }
            else
            {
                return false;
            }
        }
        
        
        $column_rows = array();
        foreach ($order_rows as $order_id => $order_row)
        {
            if ($order_id)
            {
                $column_row                       = array();
                $column_row['order_id']           = $order_id;
                $column_row['order_state_id']     = $order_state_id;
                $column_row['order_state_pre_id'] = $order_state_pre_id;
                $column_row['order_state_type']   = StateCode::getText($order_state_id);
                $column_row['user_id']            = $order_row['buyer_user_id'];
                $column_row['user_nickname']      = @$order_row['buyer_user_name'];
                $column_row['order_state_note']   = $this->getOrderStateNote($order_state_pre_id, $order_state_id);
                $column_row['order_state_time']   = get_datetime();
                $column_rows[]                    = $column_row;
            }
        }
        
        
        $Order_StateLogModel = Order_StateLogModel::getInstance();
        $flag                = $Order_StateLogModel->add($column_rows);
        
        
        return $flag;
    }
    
    /**
     * 订单状态注释
     *
     * @param int $order_state_pre_id 订单操作之前的状态ID
     * @param int $order_state_id 订单状态ID
     *
     * @access public
     * @return string
     */
    public function getOrderStateNote($order_state_pre_id, $order_state_id)
    {
        $rtn            = '';
        $access         = '';
        $state_code_arr = array(
            StateCode::ORDER_STATE_CANCEL => -1,
            //取消订单
            StateCode::ORDER_PROCESS_SUBMIT => 0,
            //提交订单
            StateCode::ORDER_PROCESS_PAY => 1,
            //订单支付
            StateCode::ORDER_PROCESS_CHECK => 2,
            //订单审核
            StateCode::ORDER_PROCESS_FINANCE_REVIEW => 3,
            //财务审核
            StateCode::ORDER_PROCESS_OUT => 4,
            //订单出库
            StateCode::ORDER_PROCESS_SHIPPED => 5,
            //订单发货
            StateCode::ORDER_PROCESS_RECEIVED => 6,
            //确认收货
            StateCode::ORDER_STATE_RECEIVED => 7,
            //已签收
            StateCode::ORDER_STATE_FINISH => 8,
            //已完成
        );
        
        if (!in_array($order_state_id, array_keys($state_code_arr)))
        {
            throw new Exception(__('订单状态ID错误！'));
        }
        
        $state_msg_arr = array(
            StateCode::ORDER_PROCESS_SUBMIT => '提交订单',
            StateCode::ORDER_PROCESS_PAY => '支付',
            StateCode::ORDER_PROCESS_CHECK => '订单审核',
            StateCode::ORDER_PROCESS_FINANCE_REVIEW => '财务审核',
            StateCode::ORDER_PROCESS_OUT => '出库审核',
            StateCode::ORDER_PROCESS_SHIPPED => '确认发货',
            StateCode::ORDER_PROCESS_RECEIVED => '确认收货',
            StateCode::ORDER_STATE_RECEIVED => '签收',
            //已签收
            StateCode::ORDER_STATE_FINISH => '完成',
            //已完成
            StateCode::ORDER_STATE_CANCEL => '取消',
            //已取消
            StateCode::ORDER_PROCESS_FINISH => '完成',
        );
        if (!$order_state_pre_id && $order_state_id == StateCode::ORDER_PROCESS_SUBMIT)
        {
            $rtn = '已提交订单';
        }
        elseif ($order_state_id == StateCode::ORDER_STATE_CANCEL)
        {
            $rtn = '已提交取消';
        }
        else
        {
            if ($state_code_arr[$order_state_id] > $state_code_arr[$order_state_pre_id])
            {
                $access = '已';
            }
            else
            {
                $access = '未';
                $rtn    = '退回重审';
            }
            
            switch ($order_state_pre_id)
            {
                case StateCode::ORDER_PROCESS_CHECK:
                case StateCode::ORDER_PROCESS_FINANCE_REVIEW:
                case StateCode::ORDER_PROCESS_OUT:
                    $rtn = '订单' . $access . '通过' . $state_msg_arr[$order_state_pre_id];
                    break;
                case StateCode::ORDER_PROCESS_PAY:
                case StateCode::ORDER_PROCESS_SHIPPED:
                case StateCode::ORDER_PROCESS_RECEIVED:
                case StateCode::ORDER_PROCESS_FINISH:
                    $rtn = '订单' . $access . $state_msg_arr[$order_state_pre_id] . $rtn;
                    break;
            }
        }
        
        return $rtn;
        
    }
    
    
    /**
     * 付款状态
     *
     * @param int $order_id_row 订单id
     * @param array $order_rows 订单数据
     *
     * @access public
     */
    public function setPaidYes($order_id_row, $order_rows = array())
    {
        //判断订单类型
        foreach ($order_id_row as $order_id)
        {
            $prefix = substr($order_id, 0, 2);
            $Order_BaseModel = new Order_BaseModel();
            $Order_InfoModel = new Order_InfoModel();
            //预售订单处理
            $order_base = $Order_BaseModel->getOne($order_id);
            $order_info = $Order_InfoModel->getOne($order_id);
            if($order_base['is_pre']==1&&$order_base['pre_status']==1){
                //付尾款
               $Order_BaseModel->edit($order_id,array('pre_status'=>2));
               $Order_InfoModel->edit($order_id,array('pre_status'=>2));
            }
            if ('XX' == $prefix)
            {
                //线下消费，分佣处理
    
                //分销功能。
    
                $base_row = Consume_TradeModel::getInstance()->findOne(array('order_id'=>$order_id));
                $base_row['buyer_user_id'] = $base_row['buyer_id'];
                
                Distribution_UserOrderModel::getInstance()->initDistributionUserFavorable($base_row, array());
                Distribution_UserOrderModel::getInstance()->settleDistributionUserFavorable($order_id);
    
    
                //积分问题
                $order_payment_amount_for_points = $base_row['order_payment_amount'];
                $order_points_add = min(Base_ConfigModel::getConfig('points_consume_rate') * $order_payment_amount_for_points, Base_ConfigModel::getConfig('points_consume_max'));
    
                if ($order_points_add)
                {
                    $store_id = $base_row['store_id'];
                    $points_log_id = User_ResourceModel::points($base_row['buyer_user_id'],$order_points_add, PointsTypeModel::POINTS_TYPE_CONSUME, sprintf(__('线下消费赠送积分 %s'), $order_points_add), $store_id);
                }
                
                return true;
            }
            if ('HY' == $prefix)
            {
                //Plus会员
                $plus_user_card_row = Plus_UserCardModel::getInstance()->getOne($order_id);

                if($plus_user_card_row)
                {
                    //修改plus会员订单状态和plus会员状态
                    $Plus_UserCardRecordModel = new Plus_UserCardRecordModel();
                    $Plus_UserCardModel = new Plus_UserCardModel();
                    //添加plus会员，先查询用户有没有plus会员 如果没有就添加，有就修改到期时间和状态
                    $Plus_UserModel = new Plus_UserModel();
                    $plus_user = $Plus_UserModel->findOne(array('user_id'=>$plus_user_card_row['user_id']));

                    //$plus_user_card_row = $Plus_UserCardModel->findOne(array('id'=>$order_id));
                    $plus_user_card['pay_time'] = get_date();
                    $plus_user_card['status'] = 2;
                    
                    if(in_array($plus_user_card_row['user_id'],$plus_user)){
                        //已存在会员，续费
                        if($plus_user_card_row['card_id']==3){
                            //年卡 
                            $plus_user_card['start_time'] = $plus_user['end_time'];
                            $end_time = strtotime($plus_user['end_time'])+ 365*24*60*60;
                            $plus_user_card['end_time'] = date('Y-m-d H:i:s',$end_time); 

                        }
                        if($plus_user_card_row['card_id']==2){
                            //季卡
                            $plus_user_card['start_time'] = $plus_user['end_time'];
                            $end_time = strtotime($plus_user['end_time'])+  90*24*60*60;
                            $plus_user_card['end_time'] = date('Y-m-d H:i:s',$end_time);    
                        }
                        if($plus_user_card_row['card_id']==1){
                            //月卡 
                            $plus_user_card['start_time'] = $plus_user['end_time'];
                            $end_time = strtotime($plus_user['end_time'])+   30*24*60*60;
                            $plus_user_card['end_time'] = date('Y-m-d H:i:s',$end_time); 
                        }
                        if($plus_user['status']==1){
                            //有效会员 不改变card_id,续费
                            $plus_user_edit['end_time'] =  $plus_user_card['end_time'];
                        }else{
                            //无效会员，等于重新开通
                            $plus_user_edit['start_time'] =  get_date();
                            $plus_user_edit['end_time'] =  $plus_user_card['end_time'];
                            $plus_user_edit['card_ids'] =  $plus_user_card_row['card_id'];
                        }
                        $plus_user_edit['status'] == 1;
                        $Plus_UserModel->edit($plus_user['id'],$plus_user_edit);

                    }else{
                        //开通会员,改变card_id
                        if($plus_user_card_row['card_id']==3){
                            //年卡 
                            $plus_user_card['start_time'] = get_date();
                            $plus_user_card['end_time'] = date('Y-m-d H:i:s',strtotime('+1 year')); 

                        }
                        if($plus_user_card_row['card_id']==2){
                            //季卡
                            $plus_user_card['start_time'] = get_date();
                            $plus_user_card['end_time'] = date('Y-m-d H:i:s',strtotime('+3 month')); 
                        }
                        if($plus_user_card_row['card_id']==1){
                            //月卡 
                            $plus_user_card['start_time'] = get_date();
                            $plus_user_card['end_time'] = date('Y-m-d H:i:s',strtotime('+1 month')); 
                        }
                        $plus_user_add['user_id']     =  $plus_user_card_row['user_id'];
                        $plus_user_add['card_ids']    =  $plus_user_card_row['card_id'];
                        $plus_user_add['status']      =  1;
                        $plus_user_add['create_time'] =  get_date() ;
                        $plus_user_add['start_time']  =  $plus_user_card['start_time'];
                        $plus_user_add['end_time']    =  $plus_user_card['end_time'];
                        $Plus_UserModel->add($plus_user_add);
                       
                    }
                    

                    $plus_user_card['card_status'] = 1;
                    $flag = $Plus_UserCardModel->edit($order_id,$plus_user_card);
                    //添加流水
                    $plus_user_card_record['card_id'] = $plus_user_card_row['card_id'];
                    $plus_user_card_record['user_card_id'] = $plus_user_card_row['id'];
                    $plus_user_card_record['user_id'] = $plus_user_card_row['user_id'];
                    $plus_user_card_record['user_name'] = $plus_user_card_row['user_name'];
                    $plus_user_card_record['card_price'] = $plus_user_card_row['card_price'];
                    $plus_user_card_record['pay_time'] = get_date();
                    $plus_user_card_record['create_time'] = $plus_user_card_row['card_id'];
                    $plus_user_card_record['start_time'] = $plus_user_card['start_time'];
                    $plus_user_card_record['end_time'] = $plus_user_card['end_time'];
                    $plus_user_card_record['status'] = 2;
                    $Plus_UserCardRecordModel->add($plus_user_card_record);
                }

                return $flag;
            }
            if ('BZ' == $prefix)
            {
                $Consume_TradeModel = new Consume_TradeModel();
                $trade = $Consume_TradeModel->findOne(array('order_id'=>$order_id));
                $user_id = $trade['buyer_id'];
                $Store_BaseModel = new Store_BaseModel();
                $store_row = $Store_BaseModel->findOne(array('user_id'=>$user_id));
                $edit_row['store_is_pay'] = 1;
                $flag = $Store_BaseModel->edit($store_row['store_id'],$edit_row);
                //商家交钱 添加流水
                $store_bond_record['order_id'] = $order_id;
                $store_bond_record['user_id'] = $user_id;
                $store_bond_record['store_id'] = $store_row['store_id'];
                $store_bond_record['price'] = -1*$trade['order_payment_amount'];
                $store_bond_record['pay_time'] = date('Y-m-d H:i:s');
                $store_bond_record['record_title'] = '店铺缴纳保证金';
                $Store_BondModel = new Store_BondModel();
                $flag = $Store_BondModel->add($store_bond_record);
                 //商家交钱 添加流水
                $store_bond_record['order_id'] = $order_id;
                $store_bond_record['user_id'] = '10001';
                $store_bond_record['store_id'] = 0;
                $store_bond_record['price'] = $trade['order_payment_amount'];
                $store_bond_record['pay_time'] = date('Y-m-d H:i:s');
                $store_bond_record['record_title'] = '平台收取店铺保证金';
                $flag = $Store_BondModel->add($store_bond_record);

                return $flag;
            }

            if ('LV' == $prefix)
            {
                //VIP会员
                $level_user_row = User_LevelOrderModel::getInstance()->getOne($order_id);

                if($level_user_row)
                {
                    $vip_level_row = array();

                    $upgrade_user_level_id  = $level_user_row['user_level_id'];
                    $period_type            = $level_user_row['period_type'];//1,2,3,4 月，季度，半年，年
                    $upgrade_user_id        = $level_user_row['user_id'];

                    $user_base_row          = User_BaseModel::getInstance()->getOne($upgrade_user_id);
                    $current_user_level_id  = $user_base_row['user_level_id'];

                    //之前已经是会员，现在就是会员续费
                    if($current_user_level_id !== 0)
                    {
                        $current_user_level_end_time = $user_base_row['due_time'];
                        //之间的会员是否到期
                        if (empty($current_user_level_end_time) || $current_user_level_end_time === '0000-00-00 00:00:00') {
                            $start_timestamp = get_time();
                        } else {
                            $start_timestamp = strtotime($current_user_level_end_time);;
                        }
                    }
                    else
                    {
                        $start_timestamp = get_datetime();
                    }

                    switch ($period_type) {
                        case 4:
                            // 年卡：365天
                            $end_timestamp = $start_timestamp + 365 * 86400;
                            break;
                        case 3:
                            // 半年卡：180天
                            $end_timestamp = $start_timestamp + 180 * 86400;
                            break;
                        case 2:
                            // 季卡：90天
                            $end_timestamp = $start_timestamp + 90 * 86400;
                            break;
                        case 1:
                            // 月卡：30天
                            $end_timestamp = $start_timestamp + 30 * 86400;
                            break;
                        default:
                            throw new Exception("无效的周期类型：{$period_type}");
                    }

                    $vip_level_row['start_time'] = date('Y-m-d H:i:s',$start_timestamp);;
                    $vip_level_row['end_time']   = date('Y-m-d H:i:s',$end_timestamp);
                    $vip_level_row['pay_time']   = get_datetime();
                    $vip_level_row['status']     = 2;


                    $rs_row = array();
                    $flag1 = User_LevelOrderModel::getInstance()->edit($level_user_row['order_id'],$vip_level_row,false);
                    check_rs($flag1,$rs_row);

                    $flag2 = User_BaseModel::getInstance()->edit($upgrade_user_id,['user_level_id'=>$upgrade_user_level_id,'due_time'=>$vip_level_row['end_time']],false);
                    check_rs($flag2,$rs_row);

                    $flag3 = User_InfoModel::getInstance()->edit($upgrade_user_id,['user_level_id'=>$upgrade_user_level_id],false);
                    check_rs($flag3,$rs_row);
                    $flag = is_ok($rs_row);
                }
                else
                {
                    $flag = true;
                }

                return $flag;
            }
            


        }
      
        
        $Order_DataModel = Order_DataModel::getInstance();

        //远程读取 Consume_TradeModel ， 更新订单data信息。包含积分及积分方式等等。
        $trade_rows = Consume_TradeModel::getInstance()->find(array('order_id'=>$order_id_row));
        foreach ($trade_rows as $trade_row)
        {
            $trade_row['trade_payment_money'];
            $trade_row['trade_payment_recharge_card'];
            $trade_row['trade_payment_points'];
            $trade_row['trade_payment_credit'];
            $trade_row['trade_payment_redpack'];

            //修改订单数据信息，比如支付额度、赠送积分、优惠等等。
            $order_data_update_row = array();
            $order_data_update_row['trade_payment_money'] =  $trade_row['trade_payment_money'];
            $order_data_update_row['trade_payment_recharge_card'] =  $trade_row['trade_payment_recharge_card'];
            $order_data_update_row['trade_payment_credit'] =  $trade_row['trade_payment_credit'];
            $order_data_update_row['order_points_fee'] =  $trade_row['trade_payment_points'];
            $order_data_update_row['order_redpacket_price'] =  $trade_row['trade_payment_redpack'];

            $Order_DataModel->edit( $trade_row['order_id'], $order_data_update_row);
        }

        $rs_row        = array();
        $review_id_row = array();



         
        //检测数据是否合法,过滤允许修改的数据
        if ($order_id_row)
        {
            if (!is_array($order_id_row))
            {
                $order_id_row[] = $order_id_row;
            }
            
            //第一个数据不匹配，从数据库读取，如果传入数组，则一定要匹配
            if (!isset($order_rows[$order_id_row[0]]))
            {
                $order_rows = Order_InfoModel::getInstance()->get($order_id_row);
                //$order_rows = $this->get($order_id_row);
            }
            
         

            foreach ($order_id_row as $order_id)
            {
                $order_infos = $order_rows[$order_id];

                if($order_infos["payment_type_id"] == StateCode::PAYMENT_TYPE_OFFLINE){
                    // 线下支付的订单
                    $review_id_row[] = $order_id;
                }
                if (self::ifPaid($order_rows[$order_id]['order_is_paid']))
                {
                    $review_id_row[] = $order_id;
                }
            }
            
        }
        else
        {
            throw  new Exception(__('请选择需要设置支付的订单'));
            
        }
        if (!$review_id_row)
        {
            throw  new Exception(__('无符合审核条件的订单!!！'));
        }
        
        $order_id_row = $review_id_row;
       

        //修改订单状态, 随机去一个订单获取店铺id
        $order_row = current($order_rows);
        $store_id  = $order_row['store_id'];
        
        //判断是否可以读取到下一个状态，如果读不到，则为订货系统使用，可以不支付直接处理发货流程
        $order_next_state_id = null;
        
        try
        {
            // 虚拟设置为StateCode::ORDER_STATE_SHIPPED 待收货状态
            if (isset($order_row['kind_id']) && $order_row['kind_id'] == StateCode::PRODUCT_KIND_CARD && $order_row['delivery_type_id'] != StateCode::DELIVERY_TYPE_SELF_PICK_UP)
            {
                $order_next_state_id = StateCode::ORDER_STATE_SHIPPED;
            }
            else
            {
                // $order_next_state_id = Store_ConfigModel::getNextOrderProcess($store_id, StateCode::ORDER_STATE_WAIT_PAY);
                $order_next_state_id = StateCode::ORDER_STATE_PICKING;//已付款 代发货
                /*// 门店自提订单的下一状态设置到提货及待发货
                if ($order_row['chain_id'] && $order_row['delivery_type_id'] == StateCode::DELIVERY_TYPE_SELF_PICK_UP) {
                    $order_next_state_id = StateCode::ORDER_STATE_SHIPPED;
                } else {

                }*/
            }
        }
        catch (Exception $e)
        {
            //$e->getMessage();
        }

       
        if ($order_next_state_id)
        {
            $flag = $this->editNextState($order_id_row, StateCode::ORDER_STATE_WAIT_PAY, $order_rows, $order_next_state_id);
        }
        else
        {
            $flag = Order_InfoModel::getInstance()->edit($review_id_row, array(
                'order_is_paid' => StateCode::ORDER_PAID_STATE_YES,
                'payment_time' => get_datetime()
            ), null, array('order_is_paid!' => StateCode::ORDER_PAID_STATE_YES));
        }
        
        /* @var $Message_TemplateModel Message_TemplateModel */
        $Message_TemplateModel = Message_TemplateModel::getInstance();
        
        /* @var $Order_ChainCodeModel Order_ChainCodeModel */
        $Order_ChainCodeModel = Order_ChainCodeModel::getInstance();

        /* @var $Order_ChainCodeModel Order_ChainCodeModel */
        $Order_ChainCodeModel = Order_ChainCodeModel::getInstance();

        /* @var $Order_ItemModel Order_ItemModel */
        $Order_ItemModel = Order_ItemModel::getInstance();
        
		// 活动的商品信
		$Store_ActivityProductModel = Store_ActivityProductModel::getInstance();

        $Order_ThirdModel = Order_ThirdModel::getInstance();


        //触发订单付款完成事件
        if ($order_id_row)
        {
            $PluginManager = Zero_Plugin_Manager::getInstance();
            $PluginManager->trigger('order_paid', $order_id_row);
            
            $order_base_rows = $this->get($order_id_row);
            $order_data_rows = Order_DataModel::getInstance()->get($order_id_row);

            foreach ($order_id_row as $order_id)
            {
                // 处理拼团订单
                $groupbooking_order_row = $Order_ItemModel->findOne(array('order_id' => $order_id, 'activity_type_id' => StateCode::ACTIVITY_TYPE_GROUPBOOKING));

                if ($groupbooking_order_row) {
                    //处理拼团支付状态, Activity_GroupbookingModel写方法封装
                    /* @var $Activity_GroupbookingModel Activity_GroupbookingModel*/
                    $Activity_GroupbookingModel        = Activity_GroupbookingModel::getInstance();
                    $flag = $Activity_GroupbookingModel->setPaidYes($order_id, $groupbooking_order_row['buyer_id']);
                    if (check_rs($flag, $rs_row) === false )
                    {
                        throw  new Exception(__('处理团购支付状态失败！'));
                    }
                }

                //处理砍价订单
                $cutprice_order_row = $Order_ItemModel->findOne(array('order_id' => $order_id, 'activity_type_id' => StateCode::ACTIVITY_TYPE_CUTPRICE));

                if( $cutprice_order_row ){
                    $Activity_CutpriceModel        = Activity_CutpriceModel::getInstance();
                    $flag = $Activity_CutpriceModel->setPaidYes($order_id, $cutprice_order_row['buyer_id']);
                     
                    if (check_rs($flag, $rs_row) === false )
                    {
                        throw  new Exception(__('处理砍价支付状态失败！'));
                    }
                }

                $user_id              = $order_base_rows[$order_id]['buyer_user_id'];
                $order_payment_amount = $order_base_rows[$order_id]['order_payment_amount'];
                $store_id = $order_base_rows[$order_id]['store_id'];


                $order_data_update_row = array();

                //计算发放积分，需要扣除积分支付部分。
                $order_payment_amount_for_points = $order_payment_amount - $order_data_rows[$order_id]['order_points_fee'];

                if (2 == $order_rows[$order_id]['cart_type_id'])
                {
                    //积分兑换,不重复发积分。

                }
                else
                {
                    $order_points_add = min(Base_ConfigModel::getConfig('points_consume_rate') * $order_payment_amount_for_points, Base_ConfigModel::getConfig('points_consume_max'));

                    if ($order_points_add)
                    {
                        // 增加积分和经验, 临时记录
                        $order_data_update_row['order_points_add'] = $order_points_add;
                        //check_rs($flag, $rs_row);
                    }
    
    
                    $order_bp_add = 0;
                    
                    //自营店铺
                    //判断是否为自营店铺
                    $store_row = Store_BaseModel::getInstance()->getOne($store_id);
                    if ($store_row['store_is_selfsupport'])
                    {
                        $plantform_fx_pp_jinbao_rate = Base_ConfigModel::getConfig('plantform_fx_pp_jinbao_rate');
                        $order_bp_add = $order_payment_amount_for_points * $plantform_fx_pp_jinbao_rate;
                        $order_data_update_row['order_bp_add'] = $order_bp_add;
                    }
    
                    if ($order_points_add || $order_bp_add)
                    {
                        $flag = $Order_DataModel->edit($order_id, $order_data_update_row);
                    }
                }

                User_InfoModel::experience($user_id, min(Base_ConfigModel::getConfig('exp_consume_rate') * $order_payment_amount, Base_ConfigModel::getConfig('exp_consume_max')), Base_UserLevelModel::EXP_TYPE_CONSUME);
                
                {
                    // 付款成功，对用户进行提醒
                    $message_id = 'payment-success-reminding';
                    $args       = array(
                        'order_id' => $order_id,
                    );
                    $Message_TemplateModel->sendNoticeMsg($user_id, 0, $message_id, $args);
                }
                // 付款成功，对商家进行提醒
                $message_id = 'new_order_reminder';
                $args = array(
                    'order_id' => $order_id,
                    'order_price' => $order_payment_amount,
                );
                Message_TemplateModel::getInstance()->sendNoticeMsg(0, $store_id, $message_id, $args);




                //严选订单+本来订单  外部订单处理
                LogicFactory::confirmOrder($order_id,$order_rows[$order_id]['order_source_flag']);


                // 如果不为实物订单，发送提货码， // 自提订单发送自提码
                if (($order_rows[$order_id]['kind_id'] != StateCode::PRODUCT_KIND_ENTITY)  || ($order_rows[$order_id]['kind_id'] == StateCode::PRODUCT_KIND_ENTITY && $order_data_rows[$order_id]['delivery_type_id'] == StateCode::DELIVERY_TYPE_SELF_PICK_UP))
                {
                    if (StateCode::PRODUCT_KIND_CARD == $order_rows[$order_id]['kind_id'])
                    {
                        //卡券类，发送code， 则代表交易完成，类似充话费、虚拟卡号等等
                        //todo 具体业务逻辑
                    }
                    else
                    {

                    }

                    // 生成提货码
                    $chain_code_valid = false;
                    
                    $times = 0;
                    while (!$chain_code_valid && $times < 10)
                    {
                        $times ++;
                        $chain_code       = @Text_Password::create(6, 'unpronounceable', '0123456789');
                        $chain_code_valid = $Order_ChainCodeModel->findKey(array('chain_code' => $chain_code)) ? false : true;
                    }
                    
                    if (!isset($chain_code) || !$chain_code)
                    {
                        check_rs(false, $rs_row);
                        throw  new Exception(__('提货码生成失败！'));
                    }
                    
                    // 写入提货码
                    //$flag = $Order_ChainCodeModel->edit($order_id, array('chain_code' => $chain_code));
                    //var_dump($chain_code);die;
                    $flag = $Order_ChainCodeModel->save(array('order_id'=>$order_id, 'chain_code' => $chain_code));
    
                    if (!$flag)
                    {
                        check_rs($flag, $rs_row);
                        throw  new Exception(__('提货码修改失败！'));
                    }
    
                    // 读取门店信息
                    $order_chain_code_row = $Order_ChainCodeModel->getOne($order_id);
                    $chain_id               = $order_chain_code_row['chain_id'];
                    $chain_row              = Chain_BaseModel::getInstance()->getOne($chain_id);
                    
                    
                    $message_id = 'pickupcode-reminding';
                    $args       = array(
                        'order_id'   => $order_id,
                        'store_name' => $order_base_rows[$order_id]['store_name'],
                        'product_name' => $order_rows[$order_id]['order_title'],
                        'chain_code' => $chain_code,
                        'chain_name' => $chain_row['chain_name'] ? $chain_row['chain_name'] : $order_base_rows[$order_id]['store_name']
                    );
                    
                    $Message_TemplateModel->sendNoticeMsg($user_id, 0, $message_id, $args);
                }

                //分销功能。
                //Distribution_UserOrderModel::getInstance()->settleDistributionUserOrder($order_id);
                $Zero_Cache = Zero_Cache::create('order');
                $key = sprintf('%s|%s|%s|%d', 'c', DATA_ID, 'order_base',$order_id);
                $Zero_Cache->remove($key);
                $key = sprintf('%s|%s|%s|%d', 'c', DATA_ID, 'order_info',$order_id);
                $Zero_Cache->remove($key);
            }
              
            //读取订单商品，更新销量
            $order_item_rows = Order_ItemModel::getInstance()->find(array('order_id' => $order_id_row));

            foreach ($order_item_rows as $order_item_row)
            {
                //不理会更细结果。
                $up_flag = Product_AnalyticsModel::getInstance()->save(array('product_id'=>$order_item_row['product_id'], 'product_sale_num' => $order_item_row['order_item_quantity']), true, true);
    
                $up_flag = Product_IndexModel::getInstance()->edit($order_item_row['product_id'], array('product_sale_num' => $order_item_row['order_item_quantity']), true);
                
				// 活动的ID
				$activity_id =  $order_item_row["activity_id"] ;
				// 产品信息
				$product_id =  $order_item_row["product_id"] ;

                // 更新活动销量信息
			    if($product_id && $activity_id){
					$where = array();
					$where["product_id"] =  $product_id ;
					$where["activity_id"] =  $activity_id ;
					$activity_product_info = $Store_ActivityProductModel -> findOne($where) ;
					if($activity_product_info){
						$activity_salenum = $activity_product_info["activity_salenum"] +  $order_item_row['order_item_quantity'] ;
						$activity_product_id = $activity_product_info["activity_product_id"] ;
						$firow = array();
						$firow["activity_salenum"] = $activity_salenum ; 
						$upact_flag =$Store_ActivityProductModel ->edit($activity_product_id,$firow);
					}
				}

			


            }
            
        }

        if( $order_id_row ){

            $flag = $this->setDistributorOrderPaidYes( $order_id_row );

            if ( false === check_rs($flag, $rs_row))
            {
                throw new Exception(__('处理分销订单支付状态失败！'));
            }
        }
        return is_ok($rs_row) ? $order_id_row : false;

    }
    
    
    /**
     * 部分付款状态
     *
     * @param int $order_id_row 订单id
     * @param array $order_rows 订单数据
     *
     * @access public
     */
    public function setPaidPart(&$order_id_row, $order_rows = array())
    {
        foreach ($order_id_row as $key => $order_id) {
            $Order_BaseModel = new Order_BaseModel();
            $Order_InfoModel = new Order_InfoModel();
            //预售订单处理
            $order_base = $Order_BaseModel->getOne($order_id);
            $order_info = $Order_InfoModel->getOne($order_id);
            if($order_base['is_pre']==1&&$order_base['pre_status']==0){
                //付尾款
               $Order_BaseModel->edit($order_id,array('pre_status'=>1));
               $Order_InfoModel->edit($order_id,array('pre_status'=>1));
            }
        }
        
        $flag = Order_InfoModel::getInstance()->edit($order_id_row, array('order_is_paid' => StateCode::ORDER_PAID_STATE_PART), null, array('order_is_paid!' => StateCode::ORDER_PAID_STATE_YES));
        
        return $flag;
    }
    
    /**
     * 取消订单
     *
     * @param  int $order_id_row 订单id
     * @param  array $order_rows 订单数据
     *
     * @access public
     */

    public function cancel(&$order_id_row, $order_rows = array())
    {
        $Order_InfoModel = Order_InfoModel::getInstance();
        $Product_ItemModel = Product_ItemModel::getInstance();
        $Order_ItemModel = Order_ItemModel::getInstance();

        $rs_row          = array();
        $cancel_id_row   = array();

        $orderMsgList = array();

        //检测数据是否合法,过滤允许修改的数据
        if ($order_id_row)
        {

            if (!is_array($order_id_row))
            {
                $order_id_row[] = $order_id_row;
            }

            //第一个数据不匹配，从数据库读取，如果传入数组，则一定要匹配
            if (!isset($order_rows[$order_id_row[0]]))
            {
                $order_rows = $Order_InfoModel->get($order_id_row);
            }

            foreach ($order_id_row as $order_id)
            {
                //拼团订单付款之后可以取消
                $gbhRow = Activity_GroupbookingHistoryModel::getInstance()->findOne(['order_id' => $order_id]);
                if( $gbhRow && !$gbhRow['gb_enable'] && in_array($order_rows[$order_id]['order_state_id'], array(
                        StateCode::ORDER_STATE_WAIT_PAID,
                        StateCode::ORDER_STATE_WAIT_REVIEW,
                        StateCode::ORDER_STATE_WAIT_FINANCE_REVIEW,
                        StateCode::ORDER_STATE_PICKING,
                        StateCode::ORDER_STATE_WAIT_SHIPPING
                    )))
                {
                    $cancel_id_row[] = $order_id;

                    $orderMsgList[$order_id] = "拼团失败";
                }else{
                    if (self::ifCancel($order_rows[$order_id]['order_state_id'], $order_rows[$order_id]['order_is_paid']))
                    {
                        $cancel_id_row[] = $order_id;
                    }
                }
            }

        }
        else
        {
            throw new Zero_Exception_Db(__('请选择需要取消的订单!'));
        }

        if (!$cancel_id_row)
        {
            throw  new Exception(__('无符合取消条件的订单！'));
        }

        $order_id_row = $cancel_id_row;

        // todo 读取配置，获得下一状态
        $Store_ConfigModel = Store_ConfigModel::getInstance();

        $flag = $this->edit($cancel_id_row, array('order_state_id' => StateCode::ORDER_STATE_CANCEL));
        check_rs($flag, $rs_row);


        $flag = $Order_InfoModel->edit($cancel_id_row, array('order_state_id' => StateCode::ORDER_STATE_CANCEL));
        check_rs($flag, $rs_row);

        //积分退还 order_resource_ext1 默认为积分。
        $order_data_rows = Order_DataModel::getInstance()->get($order_id_row);



        foreach ($order_id_row as $order_id){

            $orderRow = Order_BaseModel::getInstance()->getOne($order_id);

            if( $orderRow['order_payment_amount'] > 0 && $order_rows[$order_id]['order_is_paid'] == StateCode::ORDER_PAID_STATE_YES ){

                $resource_data = array();
                $resource_data['user_money'] = $orderRow['order_payment_amount'];

                $seller_resource_data = array();
                $seller_resource_data['user_money'] = -$orderRow['order_payment_amount'];


                $message = "";
                if(isset($orderMsgList[$order_id])){
                 $message = $orderMsgList[$order_id] ;
                }


                //写入流水
                $time = time();
                $consume_record_rows = array();
                $seller_consume_record_rows = array();

                $consume_record_row = array();
                $consume_record_row['order_id'] = $orderRow['order_id'];
                $consume_record_row['user_id']  = $orderRow['buyer_user_id'];
                $consume_record_row['user_nickname']  = $orderRow['buyer_user_name'];
                $consume_record_row['record_date']  = date('Y-m-d', $time);
                $consume_record_row['record_year']  = date('Y', $time);
                $consume_record_row['record_month']  = date('n', $time);
                $consume_record_row['record_day']  = date('j', $time);
                $consume_record_row['record_title']  = __('退款:') . $orderRow['order_id'].$message;
                $consume_record_row['record_time']  = date('Y-m-d H:i:s', $time);
                $consume_record_row['payment_met_id']  = PaymentModel::PAYMENT_MET_MONEY;

                //增加流水
                $consume_record_row['record_money']  = $orderRow['order_payment_amount']; //佣金问题？
                $consume_record_row['trade_type_id']  = StateCode::TRADE_TYPE_REFUND_GATHERING;
                $consume_record_row['user_id']  = $orderRow['buyer_user_id'];
                $consume_record_row['user_nickname']  = $orderRow['buyer_user_name'];
                $consume_record_rows[] = $consume_record_row;

                //卖家流水记录
                $storeBase = Store_BaseModel::getInstance()->getOne($orderRow['store_id']);
                $storeUserBase = User_BaseModel::getInstance()->getOne($storeBase['user_id']);
                $consume_record_row['user_id']  = $storeUserBase['user_id'];
                $consume_record_row['user_nickname']  = $storeUserBase['user_account'];
                $consume_record_row['record_money'] = -$consume_record_row['record_money'];
                $consume_record_row['trade_type_id']  = StateCode::TRADE_TYPE_REFUND_PAY;
                $seller_consume_record_rows[] = $consume_record_row;

                //买家数据
                if ($consume_record_rows)
                {
                    $flag = Consume_RecordModel::getInstance()->add($consume_record_rows);
                    check_rs($flag, $rs_row);
                    $flag = User_ResourceModel::getInstance()->edit($orderRow['buyer_user_id'], $resource_data, true); //where
                    check_rs($flag, $rs_row);
                }

                if ($seller_consume_record_rows)
                {
                    $flag = Consume_RecordModel::getInstance()->add($seller_consume_record_rows);
                    check_rs($flag, $rs_row);

                    $gbhRow = Activity_GroupbookingHistoryModel::getInstance()->findOne(['order_id' => $order_id]);
                    if( $gbhRow && !$gbhRow['gb_enable'] && in_array($order_rows[$order_id]['order_state_id'], array(
                            StateCode::ORDER_STATE_WAIT_PAID,
                            StateCode::ORDER_STATE_WAIT_REVIEW,
                            StateCode::ORDER_STATE_WAIT_FINANCE_REVIEW,
                            StateCode::ORDER_STATE_PICKING,
                            StateCode::ORDER_STATE_WAIT_SHIPPING
                        ))  ){
                        $seller_resource_data['user_money_frozen'] = -$resource_data['user_money'];

                    }else{
                        $seller_resource_data['user_money'] = -$resource_data['user_money'];

                    }
                   $flag = User_ResourceModel::getInstance()->edit($storeBase['user_id'], $seller_resource_data, true);
                    check_rs($flag, $rs_row);
                }

            }

            //包含网易订单
            if($order_rows[$order_id]['has_wy_order'] == 1){
                WY_WYOrderModel::getInstance()->cancelWyOrder($order_id);
            }

        }


        //todo 京东
        $Order_ThirdModel = Order_ThirdModel::getInstance();

        foreach ($order_data_rows as $order_data_row)
        {
            //todo 取消京东订单
            $Order_Base  = $this->getOne($order_data_row['order_id']);

            if($Order_Base['is_jd_order'] == StateCode::JD_ORDER_YES) {
                $flag = $Order_ThirdModel->orderCancelToJd($order_data_row['order_id']);
                check_rs($flag, $rs_row);
            }
            //todo 取消京东订单 END

            $buyer_user_id = $order_rows[$order_data_row['order_id']]['buyer_user_id'];
            $order_resource_ext1 = $order_data_row['order_resource_ext1'];

            if ($order_resource_ext1 > 0 && $buyer_user_id)
            {
                $store_id = $order_rows[$order_data_row['order_id']]['store_id'];

                //扣除积分
                $desc = sprintf(__('%s 积分退还'), $order_resource_ext1);
                $flag = User_ResourceModel::points($buyer_user_id, $order_resource_ext1, PointsTypeModel::POINTS_TYPE_CONSUME_RETRUN, $desc, $store_id);
                check_rs($flag, $rs_row);

            }
        }


        // 库存恢复一下。
        // 取消订单恢复库存信息
        $where  = array();
        $where["order_id:IN"] = $order_id_row ;
        $orderItemList = $Order_ItemModel -> find($where);
        foreach($orderItemList as $k=>$v){



            $orderInfo = $order_rows[$v["order_id"]] ;
            if(!isset($orderInfo["chain_id"])){
                $where = array();
                $where["order_id"] = $v["order_id"] ;
                $orderInfo = $Order_InfoModel -> findOne($where);
            }

            $item = array();
            $item["product_id"] =$v["product_id"] ;
            $item["item_id"] =$v["item_id"] ;
            $item["store_id"] =$v["store_id"] ;
            $item["chain_id"] =$orderInfo['chain_id'] ;
            $item["order_item_quantity"] =$v["order_item_quantity"] ;


            $flag1 = $Product_ItemModel -> resumeStock($item) ;

            check_rs($flag1, $rs_row);
                    // 编辑一下状态
            $filerow = array();
            $filerow["isresum_stock"] = "2" ; // 表示已经处理2  ，  1 是待处理
            $filerow["resum_stock_time"] = date("Y-m-d H:i:s",time()) ; // 库存恢复时间
            $flag2 = $Order_ItemModel ->edit($v["order_item_id"],$filerow ) ;

            check_rs($flag2, $rs_row);


        }



        $flag = $this->synDistributorOrder( $order_id_row,$order_rows[$order_id]['order_state_id'],false,StateCode::ORDER_STATE_CANCEL);
        if (false === check_rs($flag, $rs_row))
        {

            if(isset($order_rows["handleAct"]) && $order_rows["handleAct"] == "1"){
             return false ;
            }
            throw  new Exception(__('同步取消订单失败！'));
        }
        return is_ok($rs_row) ? $order_id_row : false;
    }
    
    
    /**
     * 订单确认收货
     *
     * @param array|string $order_id_row 订单id
     * @param array $order_rows 订单数据
     *
     * @access public
     * @return array|false true-收货成功，false-确认收货失败
     */
    public function receive(&$order_id_row, $order_rows = array())
    {
        $rs_row         = array();
        $receive_id_row = array();
        
        //检测数据是否合法,过滤允许修改的数据
        if ($order_id_row)
        {
            if (!is_array($order_id_row))
            {
                $order_id_row[] = $order_id_row;
            }
            
            //第一个数据不匹配，从数据库读取，如果传入数组，则一定要匹配
            if (!isset($order_rows[$order_id_row[0]]))
            {
                $order_rows = $this->get($order_id_row);
            }

            //todo 京东
            $Order_ThirdModel = Order_ThirdModel::getInstance();

            foreach ($order_id_row as $order_id)
            {
                if (self::ifReceive($order_rows[$order_id]['order_state_id']))
                {
                    $receive_id_row[] = $order_id;
    
    
                    $store_id              = $order_rows[$order_id]['store_id'];
                    
                    // 增加积分和经验
                    // todo 目前付款支付积分，此处为收货后发放
                    $user_id              = $order_rows[$order_id]['buyer_user_id'];

                    $order_data_row = Order_DataModel::getInstance()->getOne($order_id);
                    $order_points_add = $order_data_row['order_points_add'];
                    $flag = User_ResourceModel::points($user_id, $order_points_add, PointsTypeModel::POINTS_TYPE_CONSUME, sprintf(__('购物获取积分 %s'), $order_points_add), $store_id);
                    check_rs($flag, $rs_row);
                    
    
                    $user_id              = $order_rows[$order_id]['buyer_user_id'];
    
                    $order_data_row = Order_DataModel::getInstance()->getOne($order_id);
                    $order_bp_add = $order_data_row['order_bp_add'];
                    
                    if ($order_bp_add)
                    {
                        $flag = User_ResourceModel::bp($user_id, $order_bp_add, BpTypeModel::BP_TYPE_BRAND_GIFT);
                        check_rs($flag, $rs_row);
                    }
                    

                    //城市分站发放佣金 不直接发放 定期结算
                    // $order_info_row = Order_InfoModel::getInstance()->getOne( $order_id );
                    // if( $order_data_row['subsite_order_commission_fee'] && ($subsite_id = $order_info_row['subsite_id']) ){
                    //     $subsite_user = Subsite_UserModel::getInstance()->findOne(array('subsite_id'=>$subsite_id,'user_is_admin'=>1));
                    //     $subsite_user_id = $subsite_user['user_id'];
                    //     $flag = User_ResourceModel::money($subsite_user_id,$order_data_row['subsite_order_commission_fee'],StateCode::TRADE_TYPE_COMMISSION);
                    //     check_rs($flag, $rs_row);
                    // }
                    // 
                    
                      // 确认收货，冻结资金转余额功能
                    /****
                    $order_row = array();
                    $order_row["order_id"] = $order_id ;
                    $store_row = Store_BaseModel::getInstance()->getOne($store_id);
                    $seller_id = $store_row['user_id'];
                    $flag =  Consume_TradeModel::getInstance()->freezenToBanks($seller_id,$order_row);
                    **/
                    // 确认收货，更新记录的时间
                    $flag =  Consume_RecordModel::getInstance()->updateFinishTime( $order_id);
                    check_rs($flag, $rs_row);

                    if( Base_ConfigModel::ifSupplier() ){
                        $flag = $this->synProductByOrder($order_id);
                    }
                    
                    if( Zero_Registry::get('pay_type') == Ptype::PTYPE_ALLINPAY){
                        $balance = GeneralFactory::create('Balance');
                        $flag = $balance->agentPay($order_id);
                    }else{
                        // todo 目前付款成功发放佣金，此处为收货后发放
                        //分销功能。
                        $flag = Distribution_UserOrderModel::getInstance()->settleDistributionUserOrder($order_id);
                        check_rs($flag, $rs_row);
                    }

                    $order_base_row = Order_BaseModel::getInstance()->getOne($order_id);

                    if($order_base_row['is_micro_order'] == 2 && $order_base_row['micro_is_sett'] == 1){
                        $Order_BaseModel = new Order_BaseModel();
                        $Order_InfoModel = new Order_InfoModel();
                        $flag =   $Order_BaseModel->edit($order_id,array('micro_is_sett'=>2));                   
                        check_rs($flag, $rs_row);
                        $flag1 =   $Order_InfoModel->edit($order_id,array('micro_is_sett'=>2));                   
                        check_rs($flag1, $rs_row);
                    }
                    //记录plus会员省了多少
                    $OrderItemModel = new Order_ItemModel();
                    $order_item_rows = $OrderItemModel->find(array('order_id'=>$order_id));
                    $item_ids = array_column($order_item_rows,'item_id');
                    $Product_ItemModel = new Product_ItemModel();
                    $item_rows = $Product_ItemModel->find(array('item_id:IN'=>$item_ids));
                    $item_unit_price_sum = array_sum(array_column($item_rows, 'item_unit_price'));
                    $Plus_ProductItemModel = new Plus_ProductItemModel();
                    $plus_item_row = $Plus_ProductItemModel->find(array('item_id'=>$item_ids));
                    $plus_item_price_sum = array_sum(array_column($plus_item_row, 'plus_item_price'));
                    $Plus_UserModel = new Plus_UserModel();
                    $save_money = $item_unit_price_sum-$plus_item_price_sum;
                    $flag = $Plus_UserModel->edit($user_id,array('save_money'=>$save_money),true);
                    // check_rs($flag, $rs_row);
                    //todo 京东订单确认收货
                    $jd_order_row = $this->getOne($order_id);
                    if($jd_order_row['is_jd_order'] == StateCode::JD_ORDER_YES){
                        $Order_Third = $Order_ThirdModel->getOne($order_id);
                        //已付款并且确认的京东订单才可以确认收货

                        if($Order_Third['order_is_pay'] == StateCode::JD_ORDER_PAY_YES && $Order_Third['order_state_id'] == Order_ThirdModel::ORDER_STATE_ID_PASS){
                            //确认收货后 只保留差价 给商家
                            $flag = $Order_ThirdModel->JDpriceDifferenceToStore($order_id);

                            if($flag){
                                //验证拆分订单的多个子订单是否相同;只有子订单全部收货，才能确认收货
                                $responseData = Product_JingDongModel::getInstance()->getOrderInfo($Order_Third['third_order_id']);

                                if($responseData['success']){
                                    $result  = $responseData['result'];
                                    if(!empty($result['cOrder'])){
                                        //提取订单状态；
                                        $jd_order_receive = true;
                                        foreach($result['cOrder'] as $key=>$val){

                                            //验证子订单的每个订单的状态：16-19；如果订单状态为16.或者19，则分别收货
                                            $sonOrderState = $val['jdOrderState'];
                                            if($sonOrderState ==16 || $sonOrderState ==19){
                                                $jd_order_receive = true;
                                            }else{
                                                $jd_order_receive = false;
                                            }

                                        }

                                        //检测每个商品都可以收货，则依次收货
                                        if($jd_order_receive){
                                            foreach($result['cOrder'] as $key=>$val) {
                                                $Jingdong_ConfigModel = Jingdong_ConfigModel::getInstance();
                                                $token = $Jingdong_ConfigModel->getAccessToken();
                                                $flag = JD::confirmReceived($token, $val['jdOrderId']);
                                            }
                                        }else{
                                            throw new Exception('必须要所有商品收货完，方能确认收货');
                                        }


                                    }
                                    else{
                                        $Jingdong_ConfigModel = Jingdong_ConfigModel::getInstance();
                                        $token                = $Jingdong_ConfigModel->getAccessToken();
                                        $flag                 = JD::confirmReceived($token, $Order_Third['third_order_id']);

                                    }
                                }


                            }
                        }else{
                            $flag = false;
                        }

                        check_rs($flag, $rs_row);
                    }

                    //todo 京东订单确认收货 END

                }
            }
            
        }
        else
        {
            throw  new Exception(__('请选择需要确认收货的订单'));
            
        }

        if (!$receive_id_row)
        {
            throw  new Exception(__('无符合确认收货条件的订单！'));
        }
        
        $order_id_row = $receive_id_row;
        
        
        //修改订单状态, 随机去一个订单获取店铺id
        $order_row = current($order_rows);
        $store_id  = $order_row['store_id'];
        
        $flag = $this->editNextState($order_id_row,StateCode::ORDER_STATE_SHIPPED, $order_rows);
        check_rs($flag, $rs_row);
        
        $flag = $this->synDistributorOrder( $order_id_row,StateCode::ORDER_STATE_SHIPPED,false);
        if (false === check_rs($flag, $rs_row))
        {
            throw  new Exception(__('同步确认收货失败！'));
        }

        // 确认收回完成，更新订单为可以参与结算
        $editrow = [] ;
        $editrow["order_deal_time"] = time() ;
        $editrow["can_settlemented"] = StateCode::CAN_SETTLEMENTED ;
        $flag = Order_InfoModel::getInstance()->edit($order_id_row,$editrow);
        check_rs($flag, $rs_row);
        
        return is_ok($rs_row) ? $order_id_row : false;
        
        /*        //ORDER_STATE_RECEIVED
                $flag = $this->edit($receive_id_row, array('order_state_id'=>StateCode::ORDER_STATE_FINISH), null, array('order_state_id'=>StateCode::ORDER_STATE_SHIPPED));
                check_rs($flag, $rs_row);
        
        
                $Order_InfoModel = Order_InfoModel::getInstance();
                $flag = $Order_InfoModel->edit($receive_id_row, array('order_state_id'=>StateCode::ORDER_STATE_FINISH, 'order_is_received'=>1), null, array('order_state_id'=>StateCode::ORDER_STATE_SHIPPED, 'order_is_received'=>0));
        
                check_rs($flag, $rs_row);
        
                return is_ok($rs_row) ? $order_id_row : false;*/
    }
    


    /**
     * 是否可以更改支付状态
     *
     * @param  int $order_is_paid 是否支付
     *
     * @access public
     * @return boolean true-是，false-否
     */
    public static function ifPaid($order_is_paid)
    {
        return $order_is_paid != StateCode::ORDER_PAID_STATE_YES;
    }
    
    /**
     * 是否可以更改支付状态
     *
     * @param  int $order_is_paid 是否支付
     *
     * @access public
     * @return boolean true-是，false-否
     */
    public static function canPaid( $order_id,$order_info = array() )
    {   
        if(empty($order_info) || $order_id != $order_info['order_id']){
            $order_info = Order_InfoModel::getInstance()->getOne($order_id);
        }
        return !$order_info['order_source_id'] && $order_is_paid != StateCode::ORDER_PAID_STATE_YES && $order_info['payment_type_id'] != StateCode::PAYMENT_TYPE_DELIVER;
    }

    /**
     * 是否可以出库审核
     *
     * @param  int $order_state_id 订单状态
     *
     * @access public
     * @return boolean true-可，false-不可
     */
    public static function ifPicking($order_state_id)
    {
        return $order_state_id == StateCode::ORDER_STATE_PICKING || $order_state_id == StateCode::ORDER_STATE_WAIT_SHIPPING;
    }
    

    /**
     * 是否可以出库审核
     *
     * @param  int $order_state_id 订单状态
     *
     * @access public
     * @return boolean true-可，false-不可
     */
    public static function canPicking($order_id,$order_state_id)
    {   

       $order_info = Order_InfoModel::getInstance()->findOne(array('order_source_id'=>$order_id));

       $flag = Activity_GroupbookingHistoryModel::getInstance()->checkGroupbookingOrder( $order_id );

       $order_base = Order_BaseModel::getInstance()->getOne($order_id);

        return !$order_info && ($order_state_id == StateCode::ORDER_STATE_PICKING || $order_state_id == StateCode::ORDER_STATE_WAIT_SHIPPING) && $flag && ($order_base['order_source_flag'] == 1);
    }

    
    /**
     * 是否可以发货
     *
     * @param  int $order_state_id 订单状态
     *
     * @access public
     * @return boolean true-可，false-不可
     */
    public static function ifShipping($order_state_id)
    {
        return $order_state_id == StateCode::ORDER_STATE_WAIT_SHIPPING || $order_state_id == StateCode::ORDER_STATE_PICKING;
    }
    
    
    /**
     * 是否可以发货
     *
     * @param  int $order_state_id 订单状态
     *
     * @access public
     * @return boolean true-可，false-不可
     */
    public static function canShipping($order_id,$order_state_id)
    {
        $order_info = Order_InfoModel::getInstance()->findOne(array('order_source_id'=>$order_id));
        $flag1 = true ;
        if($order_info){
            if($order_info["order_state_id"] == StateCode::ORDER_STATE_PICKING){
                $flag1 = false ;
            }elseif($order_info["order_state_id"] == StateCode::ORDER_STATE_WAIT_SHIPPING){
                $flag1 = false ;
            }elseif($order_info["order_state_id"] == StateCode::ORDER_STATE_CANCEL){
                $flag1 = false ;
            }elseif($order_info["order_state_id"] == StateCode::ORDER_STATE_WAIT_FINANCE_REVIEW){
                $flag1 = false ;
            }elseif($order_info["order_state_id"] == StateCode::ORDER_STATE_WAIT_REVIEW){
                $flag1 = false ;
            }elseif($order_info["order_state_id"] == StateCode::ORDER_STATE_WAIT_PAY){
                $flag1 = false ;
            }
        }

        $order_base = Order_BaseModel::getInstance()->getOne($order_id);

        $flag = Activity_GroupbookingHistoryModel::getInstance()->checkGroupbookingOrder( $order_id );
        return $flag1 && ($order_state_id == StateCode::ORDER_STATE_WAIT_SHIPPING || $order_state_id == StateCode::ORDER_STATE_PICKING) && $flag && ($order_base['order_source_flag'] == 1);
    }

    /**
     * 是否可以确认收货
     *
     * @param  int $order_state_id 订单状态
     *
     * @access public
     * @return boolean true-可，false-不可
     */
    public static function ifReceive($order_state_id)
    {
        return $order_state_id == StateCode::ORDER_STATE_SHIPPED;
    }

      /**
     * 是否可以确认收货
     *
     * @param  int $order_state_id 订单状态
     *
     * @access public
     * @return boolean true-可，false-不可
     */
    public static function canReceive($order_id,$order_info = array())
    {   
        if(empty($order_info) || $order_id != $order_info['order_id']){
            $order_info = Order_InfoModel::getInstance()->getOne($order_id);
        }
        return !$order_info['order_source_id'] && $order_is_paid != StateCode::ORDER_STATE_SHIPPED;
    }

    /**
     * 门店自提订单\门店核销
     *
     * @param  int $order_state_id 订单状态
     * @param  int $chain_code_status 自提码状态
     * @param  int $chain_pickup_code 自提码是否存在
     *
     * @access public
     * @return boolean true-可，false-不可
     */
    public static function ifPickUp($order_state_id, $chain_code_status)
    {
        //1、门店自提：未提货，，介于审核及发货之前的逻辑都可以提货

        //2、预约核销: 服务类订单，直接修改状态。

        $allow_row = array(StateCode::ORDER_STATE_WAIT_REVIEW, StateCode::ORDER_STATE_WAIT_FINANCE_REVIEW, StateCode::ORDER_STATE_PICKING, StateCode::ORDER_STATE_WAIT_SHIPPING);

        return in_array($order_state_id, $allow_row) && $chain_code_status == StateCode::ORDER_PICKUP_CODE_UNUSED;
    }

    /**
     * 虚拟订单是否需要进行送货
     *
     * @param  int $is_virtual 订单状态
     * @param  int $product_valid_type 订单状态
     *
     * @access public
     * @return boolean true-可，false-不可
     */
    public static function ifDelivery($is_virtual, $product_valid_type)
    {   

        return !$is_virtual || $product_valid_type == StateCode::DOOR_TO_DOOR_SERVICE;
    }
    
    /**
     * 是否可以取消
     *
     * @param  int $order_state_id 订单状态
     *
     * @access public
     * @return boolean true-可，false-不可
     */
    public static function ifCancel($order_state_id, $order_is_paid)
    {
        return in_array($order_state_id, array(
                StateCode::ORDER_STATE_WAIT_PAY,
                StateCode::ORDER_STATE_WAIT_REVIEW,
                StateCode::ORDER_STATE_WAIT_FINANCE_REVIEW,
                StateCode::ORDER_STATE_PICKING,
                StateCode::ORDER_STATE_WAIT_SHIPPING
            )) && $order_is_paid == StateCode::ORDER_PAID_STATE_NO;
    }
    
    /**
     * 是否可以取消
     *
     * @param  int $order_state_id 订单状态
     *
     * @access public
     * @return boolean true-可，false-不可
     */
    public static function canCancel($order_id,$order_info = array())
    {   
        if(empty($order_info) || $order_id != $order_info['order_id']){
            $order_info = Order_InfoModel::getInstance()->getOne($order_id);
        }
        
        return !$order_info['order_source_id'] &&   in_array($order_info['order_state_id'], array(
                                                        StateCode::ORDER_STATE_WAIT_PAY,
                                                        StateCode::ORDER_STATE_WAIT_REVIEW,
                                                        StateCode::ORDER_STATE_WAIT_FINANCE_REVIEW,
                                                        StateCode::ORDER_STATE_PICKING,
                                                        StateCode::ORDER_STATE_WAIT_SHIPPING
                                                    )) && $order_info['order_is_paid'] == StateCode::ORDER_PAID_STATE_NO;
    }

    
    /**
     * 是否可以删除
     *
     * @param  int $order_id 订单ID
     *
     * @access public
     * @return boolean true-可，false-不可
     */
    public static function ifRemove($order_state_id)
    {
        return in_array($order_state_id, array(
            StateCode::ORDER_STATE_FINISH,
            StateCode::ORDER_STATE_CANCEL
        ));
    }

    /**
     * 是否可以删除
     *
     * @param  int $order_id 订单ID
     *
     * @access public
     * @return boolean true-可，false-不可
     */
    public static function canRemove($order_id,$order_info = array())
    {
        return true;
    }

    
    /**
     * 是否有物流状态， 是否有物流单号。 -- todo 服务类订单类型判断
     *
     * @param  int $order_state_id 订单状态
     *
     * @access public
     * @return boolean true-可，false-不可
     */
    public static function ifLogistics($order_state_id)
    {
        return in_array($order_state_id, array(
            StateCode::ORDER_STATE_SHIPPED,
            StateCode::ORDER_STATE_RECEIVED,
            StateCode::ORDER_STATE_FINISH,
            StateCode::ORDER_STATE_SELF_PICKUP
        ));
    }

    /**
     * 是否可以退款退货
     *
     * @param  int $order_state_id 订单状态
     * @param  int $order_is_paid 订单是否已经支付
     *
     * @access public
     * @return boolean true-可，false-不可
     */
    public static function ifReturn($order_state_id, $order_is_paid)
    {
        return in_array($order_state_id, array(
                StateCode::ORDER_STATE_WAIT_PAID,
                StateCode::ORDER_STATE_WAIT_REVIEW,
                StateCode::ORDER_STATE_WAIT_FINANCE_REVIEW,
                StateCode::ORDER_STATE_PICKING,
                StateCode::ORDER_STATE_WAIT_SHIPPING,
                StateCode::ORDER_STATE_SHIPPED,
                StateCode::ORDER_STATE_RECEIVED,
                StateCode::ORDER_STATE_FINISH,
                StateCode::ORDER_STATE_SELF_PICKUP
            )) && $order_is_paid == StateCode::ORDER_PAID_STATE_YES;
    }

      /**
     * 是否可以退款退货
     *
     * @param  int $order_state_id 订单状态
     * @param  int $order_is_paid 订单是否已经支付
     *
     * @access public
     * @return boolean true-可，false-不可
     */
    public static function canReturn($order_id, $order_info = array())
    {
        if(empty($order_info) || $order_id != $order_info['order_id']){
            $order_info = Order_InfoModel::getInstance()->getOne($order_id);
        }

        return !$order_info['order_source_id'] &&   in_array($order_info['order_state_id'], array(
                StateCode::ORDER_STATE_WAIT_PAID,
                StateCode::ORDER_STATE_WAIT_REVIEW,
                StateCode::ORDER_STATE_WAIT_FINANCE_REVIEW,
                StateCode::ORDER_STATE_PICKING,
                StateCode::ORDER_STATE_WAIT_SHIPPING,
                StateCode::ORDER_STATE_SHIPPED,
                StateCode::ORDER_STATE_RECEIVED,
                StateCode::ORDER_STATE_FINISH,
                StateCode::ORDER_STATE_SELF_PICKUP
            )) && $order_info['order_is_paid'] == StateCode::ORDER_PAID_STATE_YES;
    }



    
    /**
     * 是否可以订单评价
     *
     * @param  int $order_state_id 订单状态
     * @param  int $order_buyer_evaluation_status 评价状态
     *
     * @access public
     * @return boolean
     */
    public static function ifBuyEvaluation($order_state_id, $order_buyer_evaluation_status)
    {
        return $order_state_id == StateCode::ORDER_STATE_FINISH && !$order_buyer_evaluation_status;
    }
    
    /**
     * 是否可以订单评价
     *
     * @param  int $order_state_id 订单状态
     * @param  int $order_buyer_evaluation_status 评价状态
     *
     * @access public
     * @return boolean
     */
    public static function ifBuyEvaluationAgain($order_state_id, $order_buyer_evaluation_status)
    {
        return $order_state_id == StateCode::ORDER_STATE_FINISH && ($order_buyer_evaluation_status == StateCode::ORDER_EVALUATION_YES && $order_buyer_evaluation_status != StateCode::ORDER_EVALUATION_TIMEOUT);
    }
    
    /**
     * 是否可修改邮费
     * @param  int $order_state_id 订单状态
     * @param  int $order_is_paid 支付状态
     *
     * @return boolean
     */
    public static function ifEditFee($order_state_id, $order_is_paid)
    {
        return !in_array($order_state_id, array(
                StateCode::ORDER_STATE_CANCEL,
                StateCode::ORDER_STATE_SELF_PICKUP,
            )) && StateCode::ORDER_PAID_STATE_YES != $order_is_paid;
    }
    

    /**
     * 是否有order_source_id
     * @param  int $order_id 订单ID
     * @param  array $order_row 订单信息
     *
     * @return boolean
     */
    public static function hasSource($order_id, $order_row = array())
    {
        if( $order_row && $order_row['order_id'] == $order_id ){
            
        } else {
            $order_row = Order_InfoModel::getInstance()->getOne($order_id);
        }

        return $order_row['order_source_id'] ? $order_row['order_source_id'] : false;
    }


    /**
     * 是否是order_source_id
     * @param  int $order_id 订单ID
     * @param  array $order_row 订单信息
     *
     * @return boolean
     */
    public static function isSource($order_id)
    {   
        $order_row = Order_InfoModel::getInstance()->findOne(array('order_source_id'=>$order_id));
        return $order_row ? true : false;
    }

    
    public function getOrderDetail($order_id, $base_row = array())
    {
        $StoreBaseModel = Store_BaseModel::getInstance();
        $StoreInfoModel = Store_InfoModel::getInstance();

        $Order_InfoModel            = Order_InfoModel::getInstance();
        $Order_DataModel            = Order_DataModel::getInstance();
        $Order_DeliveryAddressModel = Order_DeliveryAddressModel::getInstance();
        $Product_ItemModel = Product_ItemModel::getInstance();
        
        $Order_ItemModel = Order_ItemModel::getInstance();

        //todo 京东
        $Order_ThirdModel           = Order_ThirdModel::getInstance();
        $Product_BaseModel          = Product_BaseModel::getInstance();
        //todo 京东END

        if (!$base_row)
        {
            $base_row = $this->getOne($order_id);
        }
        
        $order_row = array_merge($base_row, $Order_InfoModel->getOne($order_id), $Order_DataModel->getOne($order_id));
        
       
        
        // 超时没有支付，自动取消订单
        
        $spacetime = time() - $order_row["order_time"];

        if($order_row["order_state_id"] == StateCode::ORDER_STATE_WAIT_PAY && $order_row["order_is_paid"] == StateCode::ORDER_PAID_STATE_NO &&  $spacetime > Order_BaseModel::CANCEL_TIME*60*60){
          // 取消订单                   
            $this->sql->startTransactionDb();
            $order_id_cancel =  array();
            $order_id_cancel[] = $order_row["order_id"] ;
          
            $order_row_temp = array();
            $order_row_temp["handleAct"] = "1" ;// 自动取消
            $order_row_temp[$order_row["order_id"]] = $order_row ;
            $flag = $this->cancel($order_id_cancel, $order_row_temp);
            if($flag && $this->sql->commitDb()){
               $order_row["order_state_id"] = StateCode::ORDER_STATE_CANCEL ;
            }else{
               $this->sql->rollBackDb();
            }
        }



        //是否为虚拟商品
        if (StateCode::PRODUCT_KIND_ENTITY != $order_row['kind_id'])
        {
            //$order_row               = array_merge($order_row, Order_ChainCodeModel::getInstance()->getOne($order_row['order_id']));
            $order_row['is_virtual'] = true;
    
            $order_row['virtual_qrcode'] = Base_ConfigModel::qrcode('vcode://' . $order_row['chain_code']);
        }
        else
        {
            $order_row['is_virtual'] = false;
        }
        if ($order_row['chain_id'])
        {
            $order_row = array_merge($order_row, Chain_BaseModel::getInstance()->getOne($order_row['chain_id']));
        }

        $chain_orderinfo =  Order_ChainCodeModel::getInstance()->getOne($order_row['order_id']) ;
        if($chain_orderinfo){
          $order_row               = array_merge($order_row,$chain_orderinfo);
          // 防止头部的0不显示
          $order_row["chain_code"] =  " ".$order_row["chain_code"]." " ;
        }
       

        $order_row['logistics'] = array();
        
        //运送中商品，需要添加读取物流单号
        if (true || $base_row['order_state_id'] == StateCode::ORDER_STATE_SHIPPED)
        {
            $order_row['logistics'] = array_values($this->getOrderLogistics($order_id));

            $order_row['shipping']  = Order_ShippingAddressModel::getInstance()->getOne( $order_id );
        }

        $order_row['delivery'] = $Order_DeliveryAddressModel->getOne($order_id);
        //file_put_contents("666.txt",json_encode($order_row['delivery']));
        $order_row['items']    = array_values($Order_ItemModel->find(array('order_id' => $order_id)));
        
        //unit_name
        $product_ids  = array_column($order_row['items'], 'product_id');
        $product_rows = Product_BaseModel::getInstance()->get($product_ids);
        $unit_ids     = array_column_unique($product_rows, 'unit_id');
        
        if ($unit_ids)
        {
            $unit_rows = Base_ProductUnitModel::getInstance()->get($unit_ids);
        }
        
      
        $if_action = false;
        
        // 是否可以退款退货操作 ，默认不可以
        $if_return = Order_BaseModel::ifReturn($order_row['order_state_id'], $order_row['order_is_paid']);
        if($order_row["order_finished_time"] && $order_row["order_finished_time"] != "0000-00-00 00:00:00"){
           $day = Order_BaseModel::DEAD_RETURN_TIME ;// 天
           $end_canreturn_time =  $day*24*60*60 + strtotime($order_row["order_finished_time"]) ;
           $curtime = time();
           if($end_canreturn_time > $curtime){
                $if_return = 1;
           }else{
                $if_return = 0;
           }
        }

    
       
        $order_item_activity_rows = array();

        foreach ($order_row['items'] as $k => $item_row)
        {   
            //是否是赠送商品 或者加价购商品   
            $gift_and_bargain_rows = array();
            $order_item = Order_ReturnItemModel::getInstance()->findOne(['order_id'=>$item_row['order_id'],'order_item_id'=>$item_row['order_item_id']]);
            //$order_item = current($order_item);
            $order_row['items'][$k]['return_info'] = Order_ReturnModel::getInstance()->getOne($order_item['return_id']);
            if( $item_row['activity_id'] ){
                $order_item_activity_rows[$item_row['activity_id']] = array();
                $order_item_activity_rows[$item_row['activity_id']]['activity_id'] = $item_row['activity_id'];
                $order_item_activity_rows[$item_row['activity_id']]['activity_type_id'] = $item_row['activity_type_id'];
                $order_item_activity_rows[$item_row['activity_id']]['activity_rule'] = $item_row['activity_rule'];

                $activity_rule = json_decode( $item_row['activity_rule'],true );
                $rule = $activity_rule['rule'];
                if( $item_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_GIFT ){

                    // {"requirement":{"buy":{"item":["519"],"subtotal":""}},"discount":[],"rule":[{"total":50,"max_num":1,"item":["520","521"]}]}
                    foreach ($rule as $key => $val ) {
                        if( in_array($item_row['item_id'],$val['item']) ){
                            $gift_and_bargain_rows[] = $item_row['order_item_id'];
                        }
                    }
                }
            }


            if ($unit_id = @$product_rows[$item_row['product_id']]['unit_id'])
            {
                $order_row['items'][$k]['unit_name'] = @$unit_rows[$unit_id]['unit_name'];
            }

       
            $order_row['items'][$k]['if_return']  =  $if_return ;

            //是否可以退货
            if ($item_row['order_item_quantity'] > $item_row['order_item_return_num']  && !in_array($item_row['order_item_id'],$gift_and_bargain_rows) && $if_return)
            {
                $order_row['items'][$k]['if_return'] = 1;
            }
            else
            {
                //已经取消退款，用户可以再一次重新提交退货操作
                $order_return=Order_ReturnModel::getInstance()->findOne(['order_id'=>$item_row['order_id']]);
          
                if($order_return['return_state_id']==StateCode::RETURN_PROCESS_REFUSED || $order_return['return_state_id']==StateCode::RETURN_PROCESS_CANCEL )
                {
                    $order_row['items'][$k]['if_return'] = 1;
                }else{
                    $order_row['items'][$k]['if_return'] = 0;
                }
            }

            if( $item_row['order_item_quantity'] > $item_row['order_item_return_num'] && !in_array($item_row['order_item_id'],$gift_and_bargain_rows)){
                $if_action = true;
            }


            


        }

       
        $order_row['if_action'] = $if_action;
        
        $store_row = $StoreBaseModel->getOne($order_row['store_id']);

        $StoreInfo = $StoreInfoModel->getOne($order_row['store_id']);
        $StoreInfo['chain_telephone'] = $StoreInfo['store_tel'];
        
        $order_row = $order_row + $store_row + $StoreInfo;
        
        $order_row['self_support'] = $store_row['store_is_selfsupport'];
        
        $order_row['order_state_name']   = StateCode::getText($order_row['order_state_id']);
        $order_row['order_is_paid_name'] = StateCode::getText($order_row['order_is_paid']);
       // $order_row['order_payment_name'] = StateCode::getText($order_row['payment_type_id'],1);
       // 暂时先这么修改
        $order_row['order_payment_name'] = "在线支付";
        if($order_row['payment_type_id'] == StateCode::PAYMENT_TYPE_DELIVER){
             $order_row['order_payment_name'] = "货到付款";
        }
        if($order_row['payment_type_id'] == StateCode::PAYMENT_TYPE_OFFLINE){
             $order_row['order_payment_name'] = "线下支付";
        }

       
        $order_row['delivery_time_name'] = StateCode::getText($order_row['delivery_time_id']);
        
        switch ($order_row['invoice_type_id'])
        {
            case 1:
                $order_row['invoice_type_name'] = '普通发票';
                break;
            case 2:
                $order_row['invoice_type_name'] = '电子发票';
                break;
            case 3:
                $order_row['invoice_type_name'] = '增值发票';
                break;
            default:
                $order_row['invoice_type_name'] = '其他';
                break;
        }
        
        /*$order_timestamp = strtotime($data['order']['order_time']);
        $differ = time() - $order_timestamp;
        $hour =  floor((2*60*60 - $differ)/3600);
        $min = floor((2*60*60 - $differ)/60 - $hour*60);

        if ($differ <= 60*60*2){
            $data['order']['time_remain'] = intval($hour) . '小时' . intval($min)  . '分钟';
        } else {
            $msg = '订单已超时';
        }*/
        // 如果是虚拟订单加入shop_product_valid_period表里的信息
        if ($order_row['is_virtual']) {
            $product_row = current($order_row['items']);
            $row = Product_ValidPeriodModel::getInstance()->getOne($product_row['product_id']);
            
            $order_row['items'][0] = (array)$order_row['items'][0] + $row;
            $order_row['if_delivery']      = Order_BaseModel::ifDelivery($order_row['is_virtual'], $row['product_valid_type']);

        } else {
            $order_row['if_delivery']      = true;
        }

        $order_row['if_lock']         = $order_row['order_lock_status'];
        $order_row['if_buyer_cancel'] = Order_BaseModel::ifCancel($order_row['order_state_id'], $order_row['order_is_paid']);
        $order_row['if_logistics']    = Order_BaseModel::ifLogistics($order_row['order_state_id']);
        $order_row['if_receive']      = Order_BaseModel::ifReceive($order_row['order_state_id']);

    
        $order_row['can_picking']     = Order_BaseModel::canPicking($order_row['order_id'],$order_row['order_state_id']);
        $order_row['can_shipping']    = Order_BaseModel::canShipping($order_row['order_id'],$order_row['order_state_id']);
        $order_row['can_return']      = Order_BaseModel::canReturn($order_row['order_id'],$order_row);

        $order_row['can_cancel']      = Order_BaseModel::canCancel( $order_row['order_id'],$order_row );
        $order_row['can_remove']      = Order_BaseModel::canRemove( $order_row['order_id'],$order_row );
        $order_row['can_paid']        = Order_BaseModel::canPaid( $order_row['order_id'],$order_row );
        $order_row['can_receive']     = Order_BaseModel::canReceive($order_row['order_id'],$order_row );

        $order_row['if_edit_fee'] = Order_BaseModel::ifEditFee($order_row['order_state_id'], $order_row['order_is_paid']);
        
        //无订单退款判断，根据商品
        $order_row['if_return'] = $if_return;
        
        $order_row['if_evaluation']       = Order_BaseModel::ifBuyEvaluation($order_row['order_state_id'], $order_row['order_buyer_evaluation_status']);
        $order_row['if_evaluation_again'] = Order_BaseModel::ifBuyEvaluationAgain($order_row['order_state_id'], $order_row['order_buyer_evaluation_status']);



        // todo 京东订单判断是否可以退款
        if($order_row['is_jd_order'] == StateCode::JD_ORDER_YES){
            $Order_Third = $Order_ThirdModel->getOne($order_row['order_id']);
            // 京东支付订单日志
            foreach ($order_row['items'] as $k => $v)
            {
                $Product_Base = $Product_BaseModel->getOne($v['product_id']);
                if($Product_Base['is_jd'] == StateCode::JD_ORDER_YES){
                    $param = array();
                    $param['jdOrderId'] = $Order_Third['third_order_id'];
                    $param['skuId']          = $Product_Base['sku_ids'];
                    $jdFlag = JD::getAvailableNumberComp($param);

                    if($jdFlag){
                        $if_return = true;
                    }else{
                        $if_return = false;
                    }
                    $order_row['items'][$k]['if_return'] = $if_return;
                }
            }


            // 判断是否处理接口
            if($Order_Third["platcode"] == 1003 ||  $Order_Third["platcode"] == 1004 || $Order_Third["platcode"] == 2001){
                //需要重新确认订单付款，走接口流程
                $Jingdong_ConfigModel           = Jingdong_ConfigModel::getInstance();
                $token   = $Jingdong_ConfigModel->getAccessToken();
                $Balance = JD::getUnionBalance($token);
                if($Balance['balance'] > $Order_Third['order_total_money']) {  //判断余额是否充足

                    if($Order_Third["platcode"] == 1003 || $Order_Third["platcode"] == 2001){

                        $header                         = JD::$REQUEST_HEADER;
                        $url                            = JD::OrderUrl('/confirmOrder');
                        $param                          = array();
                        $param['token']                 = $token;
                        $param['jdOrderId']             = $Order_Third['third_order_id'];
                        $text                           = JD::curlMethodResponse($url, $param, $header, true);
                        $jddata                           = json_decode($text, true);
                        if($jddata['success'] && $jddata['resultCode'] == '0003') {

                            $fieldrow = array();
                            $fieldrow["platcode"] = "1002";
                            $fieldrow["platmsg"] = "下单成功，支付成功";
                            $fieldrow["jdpayres"] = json_encode($jddata);
                            $fieldrow["resultcode"] = $jddata['resultCode'];
                            $fieldrow["resultmessage"] = $jddata['resultMessage'];
                            $fieldrow["order_state_id"] = Order_ThirdModel::ORDER_STATE_ID_PASS;
                            $fieldrow["order_is_pay"] = StateCode::JD_ORDER_PAY_YES;
                            $Order_ThirdModel->edit($order_row['order_id'], $fieldrow);
                        }else if($jddata['resultCode'] == '3103'){
                            // 已经确认过的京东订单
                            $fieldrow = array();
                            $fieldrow["platcode"] = "1002";
                            $fieldrow["platmsg"] = "下单成功，支付成功，订单已经确认";
                            $fieldrow["jdpayres"] = json_encode($jddata);
                            $fieldrow["resultcode"] = $jddata['resultCode'];
                            $fieldrow["resultmessage"] = $jddata['resultMessage'];
                            $fieldrow["order_state_id"] = Order_ThirdModel::ORDER_STATE_ID_PASS;
                            $fieldrow["order_is_pay"] = StateCode::JD_ORDER_PAY_YES;
                            $Order_ThirdModel->edit($order_row['order_id'], $fieldrow);
                        }else{
                            $fieldrow = array();
                            $fieldrow["platcode"] = $jddata['resultCode']  ;
                            $fieldrow["platmsg"] = "京东接口确认失败";
                            $fieldrow["jdpayres"] =  json_encode($jddata) ;
                            $fieldrow["resultcode"] =  $jddata['resultCode']  ;
                            $fieldrow["resultmessage"] = $jddata['resultMessage'];
                            $Order_ThirdModel->edit($order_row['order_id'], $fieldrow);

                        }

                    }elseif($Order_Third["platcode"] == 1004){

                        $jdflag = JD::doPay($token, $Order_Third['third_order_id']);   //发起支付接口
                        if($jdflag){
                            $fieldrow = array();
                            $fieldrow["platcode"] = "1002";
                            $fieldrow["platmsg"] = "下单成功，支付接口支付成功";
                            $fieldrow["jdpayres"] =  "" ;
                            $fieldrow["resultcode"] = "1002" ;
                            $fieldrow["resultmessage"] =  "下单成功，支付接口支付成功" ;
                            $fieldrow["order_state_id"] = Order_ThirdModel::ORDER_STATE_ID_PASS;
                            $fieldrow["order_is_pay"] = StateCode::JD_ORDER_PAY_YES;
                            $Order_ThirdModel->edit($order_row['order_id'], $fieldrow);

                        }else{
                            $fieldrow = array();
                            $fieldrow["platcode"] = "1004";
                            $fieldrow["platmsg"] = "下单成功，支付接口支付失败";
                            $fieldrow["jdpayres"] =  "" ;
                            $fieldrow["resultcode"] =  "1004"; ;
                            $fieldrow["resultmessage"] = "下单成功，支付接口支付失败" ;
                            $Order_ThirdModel->edit($order_row['order_id'], $fieldrow);
                        }



                    }

                }else{
                    $fieldrow = array();
                    $fieldrow["platcode"] = "1003";
                    $fieldrow["platmsg"] = "下单成功，支付失败";
                    $fieldrow["jdpayres"] =  json_encode($Balance) ;
                    $fieldrow["resultcode"] =  "1003"; ;
                    $fieldrow["resultmessage"] = "余额不足" ;
                    $Order_ThirdModel->edit($order_row['order_id'], $fieldrow);

                }




            }
        }
        // todo 京东订单判断是否可以退款 END

        //网易订单
        if($order_row['order_source_flag'] == 2){
            $wy_order_base = WY_WYOrderModel::getInstance()->findOne(array('order_id'=>$order_row['order_id']));
            $order_row['wy_order_id']       = $wy_order_base['wy_order_id'];
            $order_row['wy_order_state_id'] = $wy_order_base['wy_order_state_id'];
            $order_row['order_is_shipped']  = $wy_order_base['order_is_shipped'];
            $order_row['order_is_received'] = $wy_order_base['order_is_received'];
            $order_row['wy_status']            = $wy_order_base['status'];//下单状态
            $order_row['api_result']        = $wy_order_base['api_result'];//下单响应
            $order_row['confirmSuccess']    = $wy_order_base['confirmSuccess'];//确认状态
            $order_row['confirm_failInfo']  = $wy_order_base['confirm_failInfo'];//确认响应
        }

        if($order_row['order_source_flag'] == 4){
            $bl_order_base = BenLai_OrderModel::getInstance()->findOne(array('out_trade_no'=>$order_row['order_id']));
            $order_row['bl_order_id']               = $bl_order_base['order_id'];
            $order_row['bl_order_status']           = $bl_order_base['order_status'];
            $order_row['bl_order_status_remark']    = $bl_order_base['order_status_remark'];

            $order_row['bl_create_code']            = $bl_order_base['create_code'];//下单状态
            $order_row['bl_create_msg']        = $bl_order_base['create_msg'];//下单响应
            $order_row['bl_confirm_code']           = $bl_order_base['confirm_code'];//确认状态
            $order_row['bl_confirm_msg']          = $bl_order_base['confirm_msg'];//确认响应
            $order_row['bl_confirm_msg']          = $bl_order_base['confirm_msg'];//确认响应
            $order_row['bl_order_price']          = $bl_order_base['order_price'];//本来的运费
            $order_row['bl_ship_price']          = $bl_order_base['ship_price'];//本来的运费
        }

        //拼团订单成团之后才可以发货
        $Activity_GroupbookingHistoryModel = Activity_GroupbookingHistoryModel::getInstance();
        $gph_row = $Activity_GroupbookingHistoryModel->findOne( array('order_id'=>$order_id) );
        $order_row['order_is_gp'] = empty($gph_row) ? 0 : 1; 
        if( $gph_row ){
            $order_row['order_gb_enable'] = $gph_row['gb_enable'];
        }

        $buy_userinfo = User_InfoModel::getInstance()->getUserOne($order_row['buyer_user_id']);
        $order_row['imuid']= Zero_Model::getPlantformUid($order_row['buyer_user_id']);
        $order_row['user_avatar'] = $buy_userinfo['user_avatar'];
        $order_row['user_nickname'] = $buy_userinfo['user_nickname'];


        // 根据订单状态恢复订单的库存信息
        // 
        
        
        if($order_row['order_state_id'] == StateCode::ORDER_STATE_CANCEL){
            // 取消的的订单
           

            foreach($order_row['items'] as $k=>$v){
                
                if($v["isresum_stock"] == "1"){

                    $item = array();
                    $item["product_id"] =$v["product_id"] ;
                    $item["item_id"] =$v["item_id"] ;
                    $item["store_id"] =$v["store_id"] ;
                    $item["chain_id"] =$order_row['chain_id'] ;
                    $item["order_item_quantity"] =$v["order_item_quantity"] ;
                    $Product_ItemModel -> resumeStock($item) ;
                    // 编辑一下状态
                    $filerow = array();
                    $filerow["isresum_stock"] = "2" ; // 表示已经处理2  ，  1 是待处理
                    $filerow["resum_stock_time"] = date("Y-m-d H:i:s",time()) ; // 库存恢复时间
                    $Order_ItemModel ->edit($v["order_item_id"],$filerow ) ;

                }
          
            }

           
           
            
        }
      

        return $order_row;
        
    }
    
    
    /**
     * 订单item详情,用于退款申请
     * 1.获取订单基础及订单item
     * 2.获取订单所属店铺信息
     * 3.获取退款原因list
     * @param $order_item_id integer 订单明细id
     * @param $order_info array 订单信息
     * @return array
     */
    public function returnItem($order_item_id, $order_info = array())
    {
        $data = array();
        
        $Order_ItemModel = Order_ItemModel::getInstance();
        $Store_BaseModel = Store_BaseModel::getInstance();
        
        $order_item_row = $Order_ItemModel->getOne($order_item_id);
        
        
        if (!$order_info)
        {
            $Order_InfoModel = Order_InfoModel::getInstance();
            $order_info      = $Order_InfoModel->getOne($order_item_row['order_id']);
        }
        
        if ($order_item_row['order_id'] != $order_info['order_id'])
        {
            throw new Zero_Exception_Db(__('订单信息有误!'));
        }
        
        $data['order'] = $order_info;
        $data['order'] = $data['order'] + $Store_BaseModel->getOne($data['order']['store_id']);
        $data['order']['item'] = $order_item_row;
        
        //修正退货金额
        //支付方式
        
        if (StateCode::ORDER_PAID_STATE_NO == $order_info['order_is_paid'])
        {
            //未支付
        }
        else
        {
            $trade_row = Consume_TradeModel::getInstance()->findOne(array('order_id' => $order_info['order_id']));
            
            /*
            //todo 还需要支付金额
            trade_payment_amount

            //退还响应金额到响应账户
            trade_payment_money
            trade_payment_recharge_card
            trade_payment_points
            trade_payment_credit
            trade_payment_redpack
            */
            
        }

        $where = [] ;
        $where["order_item_id"] = $order_item_id ;
        $return_item_rows = Order_ReturnItemModel::getInstance()->find($where);
        $data['order']['item']['order_item_refund_amount'] = array_sum(array_column($return_item_rows, 'return_item_subtotal'));
        $data['order']['item']['order_item_return_num']    = array_sum(array_column($return_item_rows, 'return_item_num'));

        if( $data['order']['cart_type_id'] == 2 ){
            $data['order']['item']['order_item_can_refund_amount'] = $data['order']['item']['order_item_points_fee'] - $data['order']['item']['order_item_refund_amount'];
        } else {
            $data['order']['item']['order_item_can_refund_amount'] = $data['order']['item']['order_item_payment_amount'] - $data['order']['item']['order_item_refund_amount'];
        }
        //如果是预售并且有膨胀金的，重新计算退款金额
        if($data['order']['is_pre']==1&&$data['order']['is_expand']==1){
            $order_item_can_refund_amount = $data['order']['item']['order_item_can_refund_amount']-$data['order']['expand_price']+$data['order']['deposit_price'];
            // $data['order']['item']['order_item_can_refund_amount'] = $order_item_can_refund_amount;
            $data['order']['item']['order_item_amount'] = $order_item_can_refund_amount;
        }
        $data['order']['item']['order_item_can_return_num']    = $data['order']['item']['order_item_quantity'] - $data['order']['item']['order_item_return_num'];
        
        return $data;
    }
    
    /**
     * 获取店铺的评论
     * 1.获取买家订单评论数
     * 2.获取卖家订单未评论数
     * 3.根据$order_evaluation_status列出对应的商品
     *
     * @param int $user_id 买家ID
     * @param int $order_item_evaluation_status 状态ID，ORDER_ITEM_EVALUATION_xxx
     * @param string|null $order_id 订单ID
     *
     * @access public
     * @return array
     */
    public function getEvaluationItem($user_id, $order_item_evaluation_status, $order_id = null)
    {
        
        $Order_ItemModel = Order_ItemModel::getInstance();
        
        $where_row = array(
            'buyer_id' => $user_id,
            'order_item_evaluation_status' => $order_item_evaluation_status
        );
        
        // 如果传入订单则单个订单进行查询，否则查询出已完成的订单ID
        if ($order_id)
        {
            $where_row['order_id'] = $order_id;
        }
        else
        {
            // 限制自己已完成或者签收的订单
            $order_ids             = Order_InfoModel::getInstance()->findKey(array(
                                                                                 'buyer_user_id' => $user_id,
                                                                                 'order_state_id' => array(
                                                                                     StateCode::ORDER_STATE_FINISH,
                                                                                     StateCode::ORDER_STATE_RECEIVED,
                                                                                 ),
                                                                             ));
            $where_row['order_id'] = $order_ids;
        }
        
        $order_row['items'] = $Order_ItemModel->find($where_row);
        
        
        if (!$order_id)
        {
            $order_row['no']  = $Order_ItemModel->getNum(array(
                                                             'buyer_id' => $user_id,
                                                             'order_item_evaluation_status' => StateCode::ORDER_ITEM_EVALUATION_NO,
                                                             'order_id' => $order_ids
                                                         ),'product_id');
            $order_row['yes'] = $Order_ItemModel->getNum(array(
                                                             'buyer_id' => $user_id,
                                                             'order_item_evaluation_status' => StateCode::ORDER_ITEM_EVALUATION_YES,
                                                             'order_id' => $order_ids
                                                         ),'product_id');//
            
            
            // 根据product统计的评价
            $product_id_row = array_column_unique($order_row['items'], 'product_id');
            
            // product_evaluation_num
            $Product_AnalyticsModel = Product_AnalyticsModel::getInstance();
            $product_analytics_rows = $Product_AnalyticsModel->get($product_id_row);
            $order_row['analytics'] = $product_analytics_rows;
        }
        
        
        $item_ids = array();
        foreach ($order_row['items'] as $key => $order_item_row)
        {
            if (in_array($order_item_row['item_id'], $item_ids))
            {
                unset($order_row['items'][$key]);
            }
            else
            {
                array_push($item_ids, $order_item_row['item_id']);
            }
        }
        $order_row['items'] = array_values($order_row['items']);
        
        return $order_row;
        
    }
    
    
    /**
     * 获取店铺的评论
     * 1.获取买家订单评论数
     * 2.获取卖家订单未评论数
     * 3.根据$order_evaluation_status列出对应的商品，
     *
     * @param int $user_id 买家ID
     * @param int $order_evaluation_status 状态ID，ORDER_EVALUATION_xxx
     * @param string|null $order_id 订单ID
     *
     * @access public
     * @return array
     */
    public function getStoreEvaluation($user_id, $order_evaluation_status, $order_id = null)
    {
        $Order_InfoModel = Order_InfoModel::getInstance();
        
        $where_row = array(
            'buyer_user_id' => $user_id,
            'order_buyer_evaluation_status' => $order_evaluation_status
        );
        if ($order_id)
        {
            $where_row['order_id'] = $order_id;
        }
        
        $order_rows = $this->find(array('buyer_user_id' => $user_id));
        
        if (!$order_id)
        {
            $order_evaluation_rows['no']  = $Order_InfoModel->getNum(array(
                                                                         'buyer_user_id' => $user_id,
                                                                         'order_buyer_evaluation_status' => StateCode::ORDER_EVALUATION_NO
                                                                     ));
            $order_evaluation_rows['yes'] = $Order_InfoModel->getNum(array(
                                                                         'buyer_user_id' => $user_id,
                                                                         'order_buyer_evaluation_status' => StateCode::ORDER_EVALUATION_YES
                                                                     ));
            $where_row['order_id:in']     = array_column($order_rows, 'order_id');
        }
        
        $order_evaluation_rows['items'] = array_values($Order_InfoModel->findOne($where_row));
        
        return $order_evaluation_rows;
    }
    
    /**
     * 添加店铺评论信息
     * 1.添加商品评论信息
     * 2.添加订单评论信息
     * 3.添加店铺分析数据
     * 4.修改订单状态为已评论
     * @param $data array
     * @access public
     * @return array
    */
    public function addOrderComment($data)
    {
        $order_id    = $data['order_id'];
        $user_row    = Zero_Perm::getUserRow();
        $rs_row      = array();
        $data_column = array();
        
        $order_base_row = Order_BaseModel::getInstance()->getOne($data['order_id']);
        
        $order_comment_img = array();
        
        
        $Product_CommentModel = Product_CommentModel::getInstance();
        $Order_CommentModel   = Order_CommentModel::getInstance();
        $Store_AnalyticsModel = Store_AnalyticsModel::getInstance();
        
        $column_rows           = array();
        $order_comment_content = '';
        foreach ($data['item_column'] as $order_item_id => $value)
        {
            if ($value['order_item_id'])
            {
                $order_item_id = $value['order_item_id'];
            }
            $column_row = array();
            
            $column_row['order_id'] = $order_id;
            
            $column_row['user_id'] = $user_row['user_id'];
            if ( $value['comment_is_anonymous']==1)
            {
                $column_row['user_name']            = '匿名用户' . get_datetime();
                $column_row['comment_is_anonymous'] = 1;
            }
            else
            {
                $column_row['user_name']            = $user_row['user_nickname'];
                $column_row['comment_is_anonymous'] = 0;
            }
            
            
            $column_row['comment_enable']  = 1;
            $column_row['order_item_id']   = $order_item_id;
            $column_row['store_id']        = $order_base_row['store_id'];
            $column_row['store_name']      = $order_base_row['store_name'];
            $column_row['comment_content'] = $value['comment'];
            $column_row['comment_scores']  = $value['score'];
            $column_row['comment_image']   = @implode(',', array_filter($value['comment_image']));
            
            
            $order_comment_img = @array_merge($order_comment_img, array_filter($value['comment_image']));
            
            if (!$order_comment_content)
            {
                $order_comment_content = $column_row['comment_content'];
            }
            //商品评论信息
            $flag = $Product_CommentModel->addComment($column_row);
            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('商品评论失败!'));
            }
        }
        
        
        //添加订单评论
        $data_column['order_id'] = $order_id;
        
        $data_column['store_id']                      = $order_base_row['store_id'];
        $data_column['store_name']                    = $order_base_row['store_name'];
        $data_column['user_id']                       = $user_row['user_id'];
        $data_column['user_name']                     = $user_row['user_nickname'];
        $data_column['comment_content']               = isset($data['comment_content']) && $data['comment_content'] ? $data['comment_content'] : $order_comment_content;
        $data_column['comment_image']                 = isset($data['comment_image']) && $data['comment_image'] ? @implode(',', $data['comment_image']) : @implode(',', $order_comment_img);
        $data_column['comment_enable']                = 1;
        $data_column['comment_time']                  = get_datetime();
        $data_column['comment_store_desc_credit']     = $data['store_desccredit'];
        $data_column['comment_store_service_credit']  = $data['store_servicecredit'];
        $data_column['comment_store_delivery_credit'] = $data['store_deliverycredit'];
        $data_column['comment_is_anonymous'] =  $data['comment_is_anonymous'];
        $data_column['comment_scores']  = floor(array_sum(array(
                                                                            $data['store_deliverycredit'],
                                                                            $data['store_servicecredit'],
                                                                            $data['store_desccredit']
                                                                        )) / 3);
        $points_evaluate_good = Base_ConfigModel::getConfig('points_evaluate_good');
        $data_column['comment_points'] = $points_evaluate_good;//积分

        $order_comment_row = $Order_CommentModel->get($order_id);
        if ($order_comment_row)
        {
            throw new Zero_Exception_Db(__('该订单已评论!'));
        }
        else
        {
            $flag = $Order_CommentModel->add($data_column, true);
            
            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('订单评论信息保存失败!'));
            }
        }
        
        //添加店铺分析数据
        $analytics_column['store_desccredit']     = $data['store_desccredit'];
        $analytics_column['store_servicecredit']  = $data['store_servicecredit'];
        $analytics_column['store_deliverycredit'] = $data['store_deliverycredit'];
        $analytics_column['store_evaluation_num'] = 1;
        
        $flag = $Store_AnalyticsModel->edit($data_column['store_id'], $analytics_column, true);
        if (false === check_rs($flag, $rs_row))
        {
            throw new Zero_Exception_Db(__('店铺评论信息修改失败!'));
        }
        
        $order_info = Order_InfoModel::getInstance()->getOne($order_id);
        //修改订单状态
        $flag = Order_InfoModel::getInstance()->edit($order_id, array('order_buyer_evaluation_status' => StateCode::ORDER_EVALUATION_YES,'order_finished_time'=>$order_info['order_finished_time']));
        if (false === check_rs($flag, $rs_row))
        {
            throw new Zero_Exception_Db(__('订单评论状态修改失败!'));
        }
        
        Zero_Log::log(json_encode($order_info['order_finished_time']), 'order_finished_time', Zero_Log::INFO);
        User_ResourceModel::points($data_column['user_id'], $points_evaluate_good, PointsTypeModel::POINTS_TYPE_EVALUATE_PRODUCT, sprintf(__('评论获取积分 %s'), $points_evaluate_good), $data_column['store_id']);
        User_InfoModel::experience($data_column['user_id'], Base_ConfigModel::getConfig('exp_evaluate_good'), Base_UserLevelModel::EXP_TYPE_EVALUATE_PRODUCT);


        return is_ok($rs_row);
    }
    
    /**
     * 根据订单id, 获取订单及库存信息
     *
     * @param  int $order_id 订单
     * @param  int $warehouse_id 仓库id
     *
     * @access public
     * @return array 订单的出库情况
     */
    public function getOrderStock($order_id, $warehouse_id = 0, $is_chain = false)
    {

        /* @var $Stock_BillModel Stock_BillModel */
        $Stock_BillModel = Stock_BillModel::getInstance();
        
        $data                 = array();
        $data['order_detail'] = $this->getOrderDetail($order_id);
        $data['order_detail']['order_time'] = date("Y-m-d H:i:s", $data['order_detail']['order_time']);
        $store_id             = @$data['order_detail']['store_id'];
        $stock_bill_rows = $Stock_BillModel->getByOrderId($order_id);
        //$data['order_detail']['buy_user'] = User_BaseModel::getInstance()->getOne($data['order_detail']['buyer_user_id']);
        //$data['order_detail']['buy_userinfo'] = User_InfoModel::getInstance()->getUserOne($data['order_detail']['buyer_user_id']);
        //$data['order_detail']['buy_userinfo']['imuid']= Zero_Model::getPlantformUid($data['order_detail']['buyer_user_id']);
        $data['stock_bill'] = $stock_bill_rows;
        // return $data;
        if (!$is_chain) {


            $used_warehouse = Store_ConfigModel::ifEnabledInvoicing($store_id);
            if ($used_warehouse)
            {
                //获取默认仓库ID
                if (!$warehouse_id)
                {
                    $warehouse_row = Warehouse_BaseModel::getInstance()->findOne(array(
                        'warehouse_enable' => 1,
                        'store_id' => $store_id
                    ), array('warehouse_is_default' => 'desc'));
                    $warehouse_id  = $warehouse_row['warehouse_id'];

                    if (!$warehouse_id)
                    {
                        throw new Zero_Exception_Db(__('没有可用仓库!'));
                    }
                }
            }
            

            $data['warehouse_id'] = $warehouse_id;
            $data['order_detail']['items']    = $Stock_BillModel->fixProductItemInvoicing($data['order_detail']['items'], $warehouse_id, $used_warehouse);

        } else {

            $chain_id   = @$data['order_detail']['chain_id'];
            $item_ids = array_column_unique($data['order_detail']['items'], 'item_id');
            $chain_item_rows = Chain_ItemModel::getInstance()->find(array('chain_id' => $chain_id, 'item_id' => $item_ids));

            // 修改出库数量
            foreach ($data['order_detail']['items'] as $key => $value) {
                foreach ($chain_item_rows as $chain_item_row) {
                    if ($value['item_id'] == $chain_item_row['item_id']) {
                        $data['order_detail']['items'][$key]['warehouse_item_quantity'] = $chain_item_row['chain_item_quantity'];
                    }
                }
            }

        }

        $data['order_detail']['items']    = $Stock_BillModel->calOrderOutStockInfo($data['order_detail']['items'], $stock_bill_rows);
        $data['order_detail']['not_out_of_warehouse_total'] = array_sum(array_column($data['order_detail']['items'], 'not_out_of_warehouse_num'));
        $data['order_detail']['delivery'] = Order_DeliveryAddressModel::getInstance()->getOne($order_id);

        return $data;
    }

    /**
     * 根据订单id, 获取订单及库存信息
     *
     * @param  int $order_id 订单
     * @param  int $warehouse_id 仓库id
     *
     * @access public
     * @return array 订单的出库情况
     */
    public function getOrderLogistics( $order_id ){
        $orderLogisticsModel = Order_LogisticsModel::getInstance();
        $order_logistics_rows = $orderLogisticsModel->find(array('order_id'=>$order_id));

        if( $order_logistics_rows ){
            foreach ($order_logistics_rows as $key => $order_logistics_row ) {
                $logistics_id = $order_logistics_row['logistics_id'];
                $storeExpressLogisticsModel = Store_ExpressLogisticsModel::getInstance();
                $store_express_logistics_row = $storeExpressLogisticsModel->getOne( $logistics_id );
                $express_id = $store_express_logistics_row['express_id'];
                $baseExpressModel = Base_ExpressModel::getInstance();
                $base_express_row = $baseExpressModel->getOne($express_id);

                $order_logistics_row = array_merge($base_express_row,$store_express_logistics_row,$order_logistics_row);

                $order_logistics_rows[$key] = $order_logistics_row;
            }
           
        } 

        return $order_logistics_rows;
    }

    /**
     * 取得待付款订单数
     *
     * @param  int $user_id 用户Id
     * @param  int $store_id 店铺Id
     *
     * @param null $chain_id
     * @return int
     * @access public
     */
    public function getWaitPayNum($user_id = null, $store_id = null, $chain_id = null)
    {
        // $where = array(
        //     'order_is_paid:!' => StateCode::ORDER_PAID_STATE_YES,
        //     'order_state_id:!=' => StateCode::ORDER_STATE_CANCEL
        // );
        $where = array();
        if ($user_id)
        {
            $where['buyer_user_id'] = $user_id;
        }

        if ($chain_id)
        {
            $where['chain_id'] = $chain_id;
        }
        
        if ($store_id)
        {
            $where['store_id'] = $store_id;
        }
        $where['order_state_id'] = StateCode::ORDER_STATE_WAIT_PAY;
        $where = self::fixColumn($where);
        return Order_InfoModel::getInstance()->getNum($where);
    }


    /**
     * 取得待发货订单数
     *
     * @param  int $user_id 用户Id
     * @param  int $store_id 店铺Id
     *
     * @param null $chain_id
     * @return int
     * @access public
     */
    public function getWaitShippingNum($user_id = null, $store_id = null, $chain_id = null)
    {
        $where = array('order_state_id' => StateCode::ORDER_STATE_WAIT_SHIPPING);

        if ($user_id)
        {
            $where['buyer_user_id'] = $user_id;
        }

        if ($chain_id)
        {
            $where['chain_id'] = $chain_id;
        }

        if ($store_id)
        {
            $where['store_id'] = $store_id;
        }

        return Order_InfoModel::getInstance()->getNum($where);
    }


    /**
     * 取得已发货订单数
     *
     * @param  int $user_id 用户Id
     * @param  int $store_id 店铺Id
     *
     * @param null $chain_id
     * @return int
     * @access public
     */
    public function getShippedNum($user_id = null, $store_id = null, $chain_id = null)
    {
        //$where = array('order_state_id' => StateCode::ORDER_STATE_SHIPPED);
        $where = array();
        $where['order_is_shipped:IN'] = array(StateCode::ORDER_SHIPPED_STATE_PART,StateCode::ORDER_SHIPPED_STATE_YES);

        
        if ($user_id)
        {
            $where['buyer_user_id'] = $user_id;
        }

        if ($chain_id)
        {
            $where['chain_id'] = $chain_id;
        }
        
        if ($store_id)
        {
            $where['store_id'] = $store_id;
        }
        
        return Order_InfoModel::getInstance()->getNum($where);
    }


    /**
     * 取得已完成订单数
     *
     * @param  int $user_id 用户Id
     * @param  int $store_id 店铺Id
     *
     * @param null $chain_id
     * @return int
     * @access public
     */
    public function getFinishedNum($user_id = null, $store_id = null, $chain_id = null)
    {
        $where = array('order_state_id' => StateCode::ORDER_STATE_FINISH);
        
        if ($user_id)
        {
            $where['buyer_user_id'] = $user_id;
        }

        if ($chain_id)
        {
            $where['chain_id'] = $chain_id;
        }
        
        if ($store_id)
        {
            $where['store_id'] = $store_id;
        }
        
        return Order_InfoModel::getInstance()->getNum($where);
    }
    
    
    /**
     * 待评价商品
     *
     * @param  int $user_id 用户Id
     * @param  int $store_id 店铺Id
     *
     * @access public
     * @return int
     */
    public function getEvaNum($user_id = null, $store_id = null)
    {
       
        $cond = array();
        $cond = array('order_buyer_evaluation_status' => StateCode::ORDER_ITEM_EVALUATION_NO);
        if ($user_id)
        {
            // $where['buyer_id'] = $user_id;
            $cond['buyer_user_id'] = $user_id;
        }

        if ($store_id)
        {
            $cond['store_id'] = $store_id;
        }

        $cond['order_state_id'] = StateCode::ORDER_STATE_FINISH;

        return Order_InfoModel::getInstance()->getNum($cond);

        // $order_base = Order_BaseModel::getInstance()->find($cond);
        // if($order_base){
        //     $order_id = array_column($order_base,'order_id');
        //     $where['order_id:IN'] = $order_id;
        // }
        // if ($store_id)
        // {
        //     $where['store_id'] = $store_id;
        // }
        //var_dump($where);die;
        // return Order_ItemModel::getInstance()->getNum($where);
    }

    /**
     * 订单数量
     *
     * @param  int $order_state_id 订单状态
     * @param  int $store_id 店铺Id
     * @param  int $chain_id 门店ID
     * @param  int $day_flag true，读取当天，否则读取全部， 为数字，读取N天前
     *
     * @param null $month_flag
     * @return int
     * @access public
     */
    public function getOrderNum($order_state_id = null, $store_id = null, $chain_id = null, $day_flag = null, $month_flag = null)
    {
        $where = array();
        
        if (null !== $order_state_id)
        {
            $where['order_state_id'] = $order_state_id;
        }
        
        if (null !== $store_id)
        {
            $where['store_id'] = $store_id;
        }

        if (null !== $chain_id)
        {
            $where['chain_id'] = $chain_id;
        }
        
        if (null !== $day_flag && $day_flag)
        {
            if (is_numeric($day_flag))
            {
                $time_stamp = strtotime("-$day_flag days");

                $where['order_year']  = date('Y', $time_stamp); // 订单年份-索引查询;
                $where['order_month'] = date('n', $time_stamp); // 订单月份-索引查询
                $where['order_day']   = date('j', $time_stamp); // 订单日-索引查询
            }
            else
            {
                $where['order_year']  = date('Y'); // 订单年份-索引查询;
                $where['order_month'] = date('n'); // 订单月份-索引查询
                $where['order_day']   = date('j'); // 订单日-索引查询
            }
        }
        else
        {
            if (null !== $month_flag && $month_flag)
            {
                if (is_numeric($month_flag))
                {
                    $time_stamp = strtotime("-$month_flag months");

                    $where['order_year']  = date('Y', $time_stamp); // 订单年份-索引查询;
                    $where['order_month'] = date('n', $time_stamp); // 订单月份-索引查询
                }
                else
                {
                    $where['order_year']  = date('Y'); // 订单年份-索引查询;
                    $where['order_month'] = date('n'); // 订单月份-索引查询
                }
            }

        }

        return Order_InfoModel::getInstance()->getNum($where);
    }
    
    /**
     * 订单个数
     * @return int
     * @access public
     */
    public function getOrderNumByWhere($where = [])
    {
        return $this->getNum($where);
    }


    /**
     * 订单金额
     * @return float
     * @access public
     */
    public function getOrderSumByWhere($where = [])
    {
        return $this->getSum('order_payment_amount',$where);
    }



    /**
     * 订单总金额
     *
     * @param  int $order_state_id 订单状态
     * @param  int $store_id 店铺Id
     * @param  int $day_flag true，读取当天，否则读取全部， 为数字，读取N天前
     *
     * @access public
     * @return int
     */
    public function getOrderPaymentAmount($order_state_id = null, $store_id = null, $day_flag = null, $month_flag = null)
    {
        $where = array();
        
        if (null !== $order_state_id)
        {
            $where['order_state_id'] = $order_state_id;
        }
        
        if (null !== $store_id)
        {
            $where['store_id'] = $store_id;
        }
        
        if (null !== $day_flag && $day_flag)
        {
            if (is_numeric($day_flag))
            {
                $today_time_stamp = strtotime( date('Y-m-d'));
                $time_stamp = strtotime("-$day_flag days", $today_time_stamp); //$day_flag 天前
                
                $where['order_time:>=']  = date('Y-m-d H:i:s', $time_stamp); //
                $where['order_time:<']  = date('Y-m-d H:i:s', $today_time_stamp); //  不包括当天
            }
            else
            {
                $today_time_stamp = strtotime( date('Y-m-d'));
                $where['order_time:>=']  = date('Y-m-d H:i:s', $today_time_stamp); // 当天
            }
        }
        else
        {
            if (null !== $month_flag && $month_flag)
            {
                $mothon_time_stamp = strtotime( date('Y-m'));
                
                if (is_numeric($month_flag))
                {
                    $time_stamp = strtotime("-$month_flag months", $mothon_time_stamp); //$month_flag 月前
        
                    $where['order_time:>=']  = date('Y-m-d H:i:s', $time_stamp); //
                    $where['order_time:<']  = date('Y-m-d H:i:s', $mothon_time_stamp); //  不包括当月
                }
                else
                {
                    $where['order_time:>=']  = date('Y-m-d H:i:s', $mothon_time_stamp); // 当天
                }
            }
            
        }
        
        return $this->getSumOne('order_payment_amount', $where);
    }
    
    /**
     * 取得可以取消订单id: 订单必须为待付款状态 且 未付款 且 超时， 订货等等不是必须付款的忽略。
     *
     * @param  int $order_state_id 订单状态
     *
     * @access public
     * @return boolean true-可，false-不可
     */
    public static function getAutoCancelOrderId($now_time = null)
    {
        $where = array(
            'order_state_id' => StateCode::ORDER_STATE_WAIT_PAY,
            'order_is_paid' => StateCode::ORDER_PAID_STATE_NO
        );
        
        if ($now_time)
        {
            $time = $now_time - 60 * 60 * Order_BaseModel::CANCEL_TIME;
        }
        else
        {
            $time = time() - 60 * 60 * Order_BaseModel::CANCEL_TIME;
        }
    
        $where['order_time:<'] = $time;
        return Order_InfoModel::getInstance()->findKey($where);
        
    }
    
    
    /**
     * 取得可以取消订单id: 订单必须为待付款状态 且 未付款 且 超时， 订货等等不是必须付款的忽略。
     *
     * @param  int $now_time 订单状态
     *
     * @access public
     * @return boolean true-可，false-不可
     */
    public static function getAutoFinishOrderId($now_time = null)
    {
        $where = array(
            'order_state_id' => array(
                StateCode::ORDER_STATE_SHIPPED,
                StateCode::ORDER_STATE_RECEIVED
            )
        );
        
        if ($now_time)
        {
            $time = $now_time - 60 * 60 * 24 * 10;
        }
        else
        {
            $time = time() - 60 * 60 * 24 * 10;
        }
        
        $where['order_deal_time:<'] = $time;

        return Order_InfoModel::getInstance()->findKey($where);
    }
    
    
    /**
     * 取得未评价且已超时的订单
     * @param  int $now_time 订单状态
     *
     * @access public
     * @return array|false array-订单id数组，false-不可
     */
    public function getExpireEvaOrderId($now_time = null)
    {
        $Order_InfoModel = Order_InfoModel::getInstance();
        $where           = array(
            'order_state_id' => StateCode::ORDER_STATE_FINISH,
            'order_buyer_evaluation_status' => StateCode::ORDER_EVALUATION_NO,
        );
        
        if ($now_time)
        {
            $time = $now_time - 60 * 60 * 24 * 3;
        }
        else
        {
            $time = time() - 60 * 60 * 24 * 3;
        }
        
        $where['order_deal_time:<'] = $time;
        
        return $Order_InfoModel->findKey($where);
    }
    
    
    /**
     * 取得未评价且已超时的订单ITEM
     * @param  int $now_time 订单状态
     *
     * @access public
     * @return array|false array-订单order_item_id数组，false-不可
     */
    public function getExpireEvaOrderItemId($now_time = null)
    {
        $Order_InfoModel = Order_InfoModel::getInstance();
        // 已结算订单
        $where = array(
            'order_state_id' => StateCode::ORDER_STATE_FINISH,
        );
        
        if ($now_time)
        {
            $time = $now_time - 60 * 60 * 24 * 3;
        }
        else
        {
            $time = time() - 60 * 60 * 24 * 3;
        }
        
        $where['order_deal_time:<'] = $time;
        $order_id_row               = $Order_InfoModel->findKey($where);
        
        return $order_id_row ? Order_ItemModel::getInstance()->findKey(array(
                                                                           'order_id' => $order_id_row,
                                                                           'order_item_evaluation_status' => StateCode::ORDER_ITEM_EVALUATION_NO
                                                                       )) : false;
    }
    
    
    public static function formatTimeline($order_num_rows, $start_time, $time, $is_assoc = true)
    {
        foreach ($order_num_rows as $order_num_row)
        {
            $key                 = $order_num_row['order_year'] . '_' . sprintf("%02d",$order_num_row['order_month']) . '_' . sprintf("%02d",$order_num_row['order_day']);
            $timeline_rows[$key] = $order_num_row;
        }
        
        
        for ($start_time; $start_time < $time; $start_time = $start_time + 60 * 60 * 24)
        {
            $month = date('m', $start_time);
            $day   = date('d', $start_time);
            $year  = date('Y', $start_time);
            
            $key = $year . '_' . $month . '_' . $day;
            
            if (!isset($timeline_rows[$key]))
            {
                $timeline_rows[$key] = array(
                    'num' => 0,
                    'time' => $month . '/' . $day,
                    'order_year' => $year,
                    'order_month' => $month,
                    'order_day' => $day
                );
            }
            else
            {
                $timeline_rows[$key]['time'] = $month . '/' . $day;
            }
        }
        
     
        ksort($timeline_rows);
        
        if ($is_assoc)
        {
            return $timeline_rows;
        }
        else
        {
            return array_values($timeline_rows);
        }
    }

    /**
     * 以天为单位统计订单数量
     *
     * @param  int $days 天之前
     * @param $store_id
     * @param $chain_id
     * @param bool $is_assoc
     * @return array $rows 返回的查询内容
     * @access public
     */
    public function getOrderNumTimeline($days = 7, $store_id, $chain_id, $is_assoc = true)
    {
        $order_info_table = TABLE_PREFIX . 'order_info';
        $time             = time();
        $days_pre         = $days - 1;
        $start_time       = strtotime("-$days_pre days", strtotime(get_date()));
        
        $start_month = date('m', $start_time);
        $start_days  = date('d', $start_time);
        $statecode = StateCode::ORDER_STATE_CANCEL;

        $where_store = $store_id ? ('`store_id`=' . $store_id) : "1";
        $where_chain = $store_id ? ('`chain_id`=' . $chain_id) : "1";

        $sql = <<<SQL
SELECT
            count(*) AS num,
                order_year,
                order_month,
                order_day
            FROM
                {$order_info_table}
            WHERE
                `order_time` > {$start_time} AND `order_state_id`<>{$statecode} AND {$where_store} AND {$where_chain} 
            GROUP BY order_year, order_month, order_day
SQL;
        
        $order_num_rows = $this->sql->getAll($sql);
        
        $timeline_rows = self::formatTimeline($order_num_rows, $start_time, $time, $is_assoc);
        
        
        return $timeline_rows;
    }


    /**
     * 以天为单位统计客户数量
     *
     * @param  int $days 天之前
     * @param $store_id
     * @param $chain_id
     * @param bool $is_assoc
     * @return array $rows 返回的查询内容
     * @access public
     */
    public function getCustomerTimeline($days = 7, $store_id, $chain_id, $is_assoc = true)
    {
        $order_info_table = TABLE_PREFIX . 'order_info';
        $time             = time();
        $days_pre         = $days - 1;
        $start_time       = strtotime("-$days_pre days", strtotime(get_date()));
        
        $start_month = date('m', $start_time);
        $start_days  = date('d', $start_time);

        $where_store = $store_id ? ('`store_id`=' . $store_id) : "1";
        $where_chain = $store_id ? ('`chain_id`=' . $chain_id) : "1";
        
        $sql = "
            SELECT
                count(*) AS num,
                order_year,
                order_month,
                order_day
            FROM
                (
                    SELECT
                        count(*) AS num,
                        order_year,
                        order_month,
                        order_day,
                        buyer_user_id
                    FROM
                        {$order_info_table}
                    WHERE
                        order_time > {$start_time} AND {$where_store} AND {$where_chain} 
                    GROUP BY order_year, order_month, order_day, buyer_user_id
                )  temp
            GROUP BY order_year, order_month, order_day
            ";
        
        $order_num_rows = $this->sql->getAll($sql);
        
        $timeline_rows = self::formatTimeline($order_num_rows, $start_time, $time, $is_assoc);
        return $timeline_rows;
    }




    /**
     * 以天为单位统计订单金额
     *
     * @param  int $days 天之前
     * @param $store_id
     * @param $chain_id
     * @param bool $is_assoc
     * @return array $rows 返回的查询内容
     * @access public
     */
    public function getPaymentTimeline($days = 7, $store_id, $chain_id, $is_assoc = true)
    {
        $order_info_table = TABLE_PREFIX . 'order_info';
        $time             = time();
        $days_pre         = $days - 1;
        $start_time       = strtotime("-$days_pre days", strtotime(get_date()));
        
        $start_month = date('m', $start_time);
        $start_days  = date('d', $start_time);

        $where_store = $store_id ? ($order_info_table . '.`store_id`=' . $store_id) : "1";
        $where_chain = $store_id ? ($order_info_table . '.`chain_id`=' . $chain_id) : "1";

        
        $sql = "
                SELECT
                    count(*),
                    order_year,
                    order_month,
                    order_day,
                    sum(order_payment_amount) AS num
                FROM
                    {$order_info_table} LEFT JOIN {$this->_tableName} ON {$order_info_table}.order_id = {$this->_tableName}.order_id
                WHERE
                    {$order_info_table}.order_time > {$start_time} AND {$where_store} AND {$where_chain} 
                GROUP BY order_year, order_month, order_day
            ";
        
        $order_num_rows = $this->sql->getAll($sql);
        
        $timeline_rows = self::formatTimeline($order_num_rows, $start_time, $time, $is_assoc);
        
        return $timeline_rows;
    }
    
    
    /**
     * 加上产品信息
     * @return array
     */
    public static function fixOrderBase($rows = array())
    {
        if ($rows)
        {
            $order_ids  = array_column_unique($rows, 'order_id');
            $order_rows = Order_BaseModel::getInstance()->get($order_ids);
    
            //修正items
            $OrderItemModel  = Order_ItemModel::getInstance();
            $order_item_rows = $OrderItemModel->find(array('order_id' => $order_ids));
    
            //订单活动状态
            foreach ($order_item_rows as $order_item_id => $order_item_row)
            {
                $order_rows[$order_item_row['order_id']]['item'][] = $order_item_row;
            }
            
            foreach ($rows as $key => $row)
            {
                $rows[$key] = array_merge((array)$order_rows[$row['order_id']], $row);
            }
            
        }
        
        return $rows;
    }

    /**
     * 根据提货码获取订单信息
     * @return array
     */
    public function getOrderByPickUpCode($chain_code, $store_id=null, $chain_id=null)
    {
        $order_row = array();

        if (trim($chain_code) == '') {
            throw new Exception(__('提货码错误'));
        } else {
            $Order_ChainCodeModel = Order_ChainCodeModel::getInstance();

            $where = array('chain_code' => $chain_code);

            if ($store_id)
            {
                $where['store_id'] = $store_id;
            }

            if ($chain_id)
            {
                $where['chain_id'] = $chain_id;
            }

            $order_id = $Order_ChainCodeModel->findKey($where);
            //考虑退款退货
            $Order_ReturnModel = Order_ReturnModel::getInstance();
            $order_return = $Order_ReturnModel->findOne(array('order_id'=>$order_id));
            if($order_return){
                if($order_return['return_state_id']!=StateCode::RETURN_PROCESS_REFUSED&&$order_return['return_state_id']!=StateCode::RETURN_PROCESS_CANCEL){
                    throw  new Exception( __('退款中不可提货'));
                }
            }
            if ($order_id && $order_row = Order_BaseModel::getInstance()->getOrderDetail($order_id))
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $msg = __('提货码错误');
                $status = 250;
            }
        }

        return $order_row;
    }

    /**
     * 执行提货操作， 整体逻辑缺少库存扣减？
     * 1、服务类商品，直接修改状态
     * 2、实物类商品，需要出库，自动发货操作
     * 执行提货操作， 整体逻辑缺少库存扣减？
     * @return array
     */
    public function pickUp($order_id, $chain_code)
    {
        //todo， 需要判断是否为服务类商品，如果为服务类商品，则直接修改状态为已发货。
        $Order_ChainCodeModel = Order_ChainCodeModel::getInstance();
        $order_chain_code_row = $Order_ChainCodeModel->getOne($order_id);

        $order_rows=Order_BaseModel::getInstance()->getOne($order_id);

        if (!trim($order_chain_code_row['chain_code']))
        {
            throw  new Exception( __('该状态不可提货'));
        }
        elseif ($order_chain_code_row['chain_code_status'] == StateCode::ORDER_PICKUP_CODE_USED)
        {
            throw  new Exception( __('已提货'));
        }
        elseif ($order_chain_code_row['chain_code_status'] == StateCode::ORDER_PICKUP_CODE_TIMEOUT)
        {
            throw  new Exception( __('提货已被冻结'));
        }elseif( $order_rows['order_state_id']=="2070")
        {
          throw  new Exception( __('该订单已取消'));
        }
        else
        {
            if ((trim($order_chain_code_row['chain_code']) == $chain_code )) {


                $flag = $this->reviewPickUp($order_id);
            } else {
                $flag = false;
            }
        }

        return $flag;
    }



            /**
     * 添加分销商订单 
     *
     * @param  array  $store_rows    店铺及商品信息
     * @param  array  $checkout_row  支付及配送方式信息
     * @param  array  $address_row   配送地址信息
     * @param  array  $request_row   
     * @param  string $p_order_id   订单号
     * @return bool   $flag      
     * @access public
     */

    public function addDistributorOrder( $store_rows,$checkout_row, $address_row,$request_row,$p_order_id )
    {
        $cart_rows = array();
        foreach ($store_rows['items'] as $key => $item_row ) {
            if( $item_row['product_parent_id'] &&  $item_row['item_parent_id'] && $item_row['product_is_distribution'] == 1 ){
        
                $Product_BaseModel = Product_BaseModel::getInstance();
                $Product_ItemModel = Product_ItemModel::getInstance();
                $product_base      = $Product_BaseModel->getOne($item_row['product_parent_id']);
                $product_item      = $Product_ItemModel->getOne($item_row['item_parent_id']);

                if( !$product_base || !$product_item ){
                    throw new Zero_Exception_Db(__('保存订单数据失败!'));
                }
                if( $product_base['store_id'] ==  $item_row["store_id"]){
                    // 自己不能分销自己的商品
                    continue ;
                }

                $cart_rows[$key]['user_id']       = $store_rows['user_id'];
                $cart_rows[$key]['store_id']      = $product_base['store_id'];
                $cart_rows[$key]['item_id']       = $product_item['item_id'];
                $cart_rows[$key]['cart_quantity'] = $item_row['cart_quantity'];
                $cart_rows[$key]['cart_type']     = 1;
                $cart_rows[$key]['activity_id']   = 0;
                $cart_rows[$key]['single_activity'] = User_CartModel::ifSingleActivity();
                $cart_rows[$key]['cart_select']   = 1;
                $cart_rows[$key]['cart_ttl']      = 100000;
                $cart_rows[$key]['cart_time']     = time();
                // 分销商的id
                $cart_rows[$key]['fenxiao_storeid'] =  $item_row["store_id"] ;
            }
        }
     
        if( $cart_rows ){
            $rs_row   = array();
            $cart_data['is_paid'] = false;

            $cart_ids = array();
        
            $time              = time();
            $category_rate_row = array();
            
            $order_id_row = array();
            
            $checkout_row = $checkout_row;
            
            $address_row  = $address_row;

            $order_request_rows = $request_row;

            $User_CartModel  = User_CartModel::getInstance();
            $cart_data       = $User_CartModel->formatCartRows($cart_rows);

            /* @var $Order_InfoModel Order_InfoModel */
            $Order_BaseModel = Order_BaseModel::getInstance();

            /* @var $Order_InfoModel Order_InfoModel */
            $Order_InfoModel = Order_InfoModel::getInstance();
            
            /* @var $Order_ItemModel Order_ItemModel */
            $Order_ItemModel = Order_ItemModel::getInstance();
            
            /* @var $Order_DataModel Order_DataModel */
            $Order_DataModel = Order_DataModel::getInstance();

            /* @var $Order_DeliveryAddressModel Order_DeliveryAddressModel */
            $Order_DeliveryAddressModel = Order_DeliveryAddressModel::getInstance();
            
            /* @var $User_VoucherModel User_VoucherModel */
            $User_VoucherModel = User_VoucherModel::getInstance();
            
              /* @var $Store_DistributorModel Store_DistributorModel */
            $Store_DistributorModel      = Distribution_StoreDistributorModel::getInstance();

            /* @var $Stroe_DistributorLevelModel Stroe_DistributorLevelModel */
            $Store_DistributorLevelModel = Distribution_StoreDistributorLevelModel::getInstance();

            //计算运费
            $cart_data['address_row'] = $address_row;
            $district_id = $address_row['ud_city_id'];
            $cart_data   = $User_CartModel->calTransportFreight($cart_data, $district_id);//配送检测
          
            foreach ($cart_data['items'] as $id => $store_item ){
                // 分销商的id
                $fenxiaostoreid = 0;
                foreach ($store_item["items"] as $sskey=>$ssval){
                    $fenxiaostoreid = $ssval["fenxiao_storeid"];
                }
                 //判断是否为虚拟订单。
                $kind_id = $store_item['items'][0]['kind_id'];
                //订单的一些总费用
                $order_total_data   = array();
                $base_row           = array();
                $info_row           = array();
                $item_rows          = array();
                $data_row           = array();
                $order_voucher_row  = array();
                $consume_trade_rows = array(); 
                $delivery_row       = array();

                $type_code = StateCode::getCode(StateCode::ORDER_TYPE_FX);

                $order_id  = Number_SeqModel::getInstance()->createNextSeq(sprintf('%s-%s-', $type_code, date('Ymd')));

                file_put_contents('88.txt','1:'.$order_id.PHP_EOL,FILE_APPEND);

                //订单信息
                if( $order_id ){

                    $base_row['order_id'] = $order_id;
                    //快递信息更新
                    $delivery_row['order_id'] = $order_id;

                    //配送地址
                    $address = $cart_data['address_row'];
                    if ($address)
                    {
                        $delivery_row['da_name']        = $address['ud_name'];
                        $delivery_row['da_mobile']      = $address['ud_mobile'];
                        $delivery_row['da_telephone']   = $address['ud_telephone'];
                        $delivery_row['da_contacter']   = $address['ud_contacter'];
                        $delivery_row['da_im']          = $address['ud_im'];
                        $delivery_row['da_province_id'] = $address['ud_province_id'];
                        $delivery_row['da_province']    = $address['ud_province'];
                        $delivery_row['da_city_id']     = $address['ud_city_id'];
                        $delivery_row['da_city']        = $address['ud_city'];
                        $delivery_row['da_county_id']   = $address['ud_county_id'];
                        $delivery_row['da_county']      = $address['ud_county'];
                        $delivery_row['da_address']     = $address['ud_address'];
                        $delivery_row['da_postalcode']  = $address['ud_postalcode'];
                        $delivery_row['da_tag_name']    = $address['ud_tag_name'];
                        $delivery_row['da_time']        = date('Y-m-d H:i:s');
                        $flag = $Order_DeliveryAddressModel->add($delivery_row);
                        if (false === check_rs($flag, $rs_row))
                        {
                            throw new Zero_Exception_Db(__('保存订单配送地址数据失败!'));
                        }
                    }
                    else
                    {
                        
                        throw new Zero_Exception_Db(__('未选择配送地址!'));
                    }
                } else {
                     throw new Zero_Exception_Db(__('生成订单Id异常!'));
                }

                //订单默认状态
                $base_row['order_state_id'] = StateCode::ORDER_STATE_WAIT_PAY;
                $order_source_row = $Order_BaseModel->getOne( $p_order_id );
                

                //分销商等级
                $rate = 1;
                $where = [] ;
                $where["store_id"] = $store_item['store_id'] ;
                $where["distributor_id"] =  $fenxiaostoreid ;
                $where["distributor_enable"] = 1 ;

                $distributor =  $Store_DistributorModel->findOne($where);
                if( $distributor ){
                    $distributor_level_id  = $distributor['distributor_level_id'];
                    if( $distributor_level_id ){
                        $distributor_level = $Store_DistributorLevelModel->getOne( $distributor_level_id );
                        $rate = $distributor_level['distributor_level_discount_rate'] ? $distributor_level['distributor_level_discount_rate'] / 100 : 1;
                    }
                } else {
                    throw new Zero_Exception_Db(__('商家信息异常!'));
                }
                $store_item['order_money_select_items'] *= $rate;

                $base_row['order_payment_amount'] = $store_item['order_money_select_items'] + $store_item['freight'];//总金额 - 满减
                $base_row['order_time']      = get_datetime($time);
                
                $base_row['store_id']        = $store_item['store_id'];                   // 卖家店铺id
                $base_row['store_name']      = $store_item['store_name'];                // 卖家店铺名称

                $user_row                    = User_InfoModel::getInstance()->getOne($store_rows['user_id']);
                $base_row['buyer_user_id']   = $store_rows['user_id'];
                $base_row['buyer_user_name'] = $user_row['user_mobile'];

                $flag = $Order_BaseModel->add($base_row);

                if (false !== check_rs($flag, $rs_row)){
                    $info_row['order_id'] = $order_id;
                
                    $info_row['order_title']                    = implode('|', array_column($store_item['items'], 'product_item_name')); // 订单标题
                    $info_row['store_id']                       = $base_row['store_id']; // 卖家店铺id
                    $info_row['buyer_user_id']                  = $base_row['buyer_user_id']; // 买家id
                    $info_row['kind_id']                        = 1201; // 订单种类(ENUM): 1201-实物 ; 1202-虚拟
                    $info_row['order_lock_status']              = 0; // 锁定状态(BOOL):0-是正常;1-锁定
                    $info_row['order_is_settlemented']          = 0; // 订单是否结算(BOOL): 1-已结算; 0-未结算
                    $info_row['order_settlement_time']          = ''; // 订单结算时间
                    $info_row['order_buyer_evaluation_status']  = 0; // 买家针对订单对店铺评价(ENUM): 0-未评价;1-已评价;  2-已过期未评价
                    $info_row['order_seller_evaluation_status'] = 0; // 卖家评价状态(ENUM):0-未评价;1-已评价;  2-已过期未评价
                    $info_row['order_year']                     = date('Y', $time); // 订单年份-索引查询
                    $info_row['order_month']                    = date('n', $time); // 订单月份-索引查询
                    $info_row['order_day']                      = date('j', $time); // 订单日-索引查询
                    
                    $info_row['order_time'] = $time;
                    
                    $info_row['order_buyer_hidden'] = 0; // 买家删除(BOOL): 1-是; 0-否
                    $info_row['order_shop_hidden']  = 0; // 店铺删除(BOOL): 1-是; 0-否
                    $info_row['payment_type_id']    = $checkout_row['payment_type_id']; // 支付方式(ENUM):2-到付;1-在线支付
                    //$info_row['payment_time']           = ''              ; // 付款时间
                    
                    $info_row['order_state_id']       = $base_row['order_state_id'];
                    $info_row['order_deal_time']      = $time;
                    $info_row['order_is_review']      = 0; // 订单审核(BOOL):0-未审核;1-已审核;
                    $info_row['order_finance_review'] = 0; // 财务状态(BOOL):0-未审核;1-已审核
                    $info_row['order_is_paid']        = StateCode::ORDER_PAID_STATE_NO; // 付款状态(BOOL):0-未付款;6-付款待审核;7-部分付款;1-已付款
                    $info_row['order_is_out']         = StateCode::ORDER_PICKING_STATE_NO; //
                    $info_row['order_is_shipped']     = StateCode::ORDER_SHIPPED_STATE_NO; //
                    $info_row['order_is_received']    = 0; // 收货状态(BOOL):0-未收货;1-已收货
                    $info_row['chain_id']             = @$order_request_rows['chain_id'];
                    $info_row['delivery_type_id']      = $checkout_row['delivery_type_id']; // 配送方式
                    $info_row['order_is_offline']      = isset($order_request_rows['order_is_offline']) ? $order_request_rows['order_is_offline'] : 0; // 线下订单
                    $info_row['cart_type_id']         = 1; // 类型
                    $info_row['order_source_id']      = $p_order_id;

                    if($info_row['payment_type_id'] == StateCode::PAYMENT_TYPE_DELIVER){
                        // 货到付款，需要审核确认收款
                        $info_row['order_is_review']      = 3;// 3-待审核 0-未审核;1-审核通过; 2:审核没通过',
                    }


                     //城市分站
                    if( Base_ConfigModel::ifSubsite() ){
                        $subsite = Subsite_BaseModel::getInstance()->getSubsiteByStore( $info_row['store_id'] );
                        $subsite_id = @($subsite['subsite_id']);
                        $info_row['subsite_id']      = $subsite_id;
                    }



                    //订单基本info信息保存
                    $flag = $Order_InfoModel->add($info_row);
                    
                    if (false === check_rs($flag, $rs_row))
                    {
                        throw new Zero_Exception_Db(__('保存订单基础数据失败!'));
                    }
                } else {
                    throw new Zero_Exception_Db(__('保存订单基础数据失败!'));
                }

                if( $flag ){
                    // 服务类虚拟订单数据
                    if (StateCode::PRODUCT_KIND_ENTITY != $kind_id)
                    {
                      
                        if (count($store_item['items']) > 1) {
                            throw new Exception(__('服务类商品每单只可以购买一种商品'));
                        }

                        if (StateCode::PRODUCT_KIND_CARD)
                        {
                            //卡券类，发送code， 则代表交易完成，类似充话费、虚拟卡号等等
                            //todo 具体业务逻辑， 在支付完成处理。
                        }
                        else
                        {

                        }

                        //发送虚拟码，并记录客户递交的数据。
                        $Order_ChainCodeModel = Order_ChainCodeModel::getInstance();
                        
                        $virtual_row = array();
                        
                        $virtual_row['chain_code']         = '';
                        $virtual_row['order_id']             = $order_id;
                        $virtual_row['item_id']              = $store_item['items'][0]['item_id'];
                        $virtual_row['chain_code_status']  = 0;
                        $virtual_row['virtual_service_date'] = @$order_request_rows['virtual_service_date'];
                        $virtual_row['virtual_service_time'] = @$order_request_rows['virtual_service_time'];;
                        $virtual_row['chain_id'] = @$order_request_rows['chain_id'];
                        $virtual_row['user_id']  = $base_row['buyer_user_id'];
                        $virtual_row['store_id'] = $base_row['store_id'];

                        $flag = $Order_ChainCodeModel->add($virtual_row);
                        
                        if (false === check_rs($flag, $rs_row)) {
                            throw new Zero_Exception_Db(__('保存服务订单数据失败!'));
                        }
                    }

                    // 自提码数据
                    if (StateCode::PRODUCT_KIND_ENTITY == $kind_id && @$checkout_row['delivery_type_id'] == StateCode::DELIVERY_TYPE_SELF_PICK_UP)
                    {
                        /*
                        if (count($store_item['items']) > 1) {
                            throw new Exception(__('自提商品只可以购买一种商品'));
                        }
                        */

                        //发送虚拟码，并记录客户递交的数据。
                        $Order_ChainCodeModel = Order_ChainCodeModel::getInstance();

                        $chain_code_row = array();


                        $chain_code_row['chain_code']         = '';
                        $chain_code_row['order_id']             = $order_id;
                        $chain_code_row['item_id']              = $store_item['items'][0]['item_id'];
                        $chain_code_row['chain_code_status'] = @$order_request_rows['virtual_service_date'];
                        $chain_code_row['chain_code_usetime'] = @$order_request_rows['virtual_service_time'];;
                        $chain_code_row['chain_id'] = @$order_request_rows['chain_id'];
                        $chain_code_row['user_id'] = $base_row['buyer_user_id'];
                        $chain_code_row['store_id'] = $base_row['store_id'];

                        $flag = $Order_ChainCodeModel->add($chain_code_row);

                        if (false === check_rs($flag, $rs_row)) {
                            throw new Zero_Exception_Db(__('保存自提码数据失败!'));
                        }
                    }

                    //店铺商品信息$item_rows
                    foreach ($store_item['items'] as $item)
                    {
                        
                        if (isset($item['cart_id']))
                        {
                            $cart_ids[] = $item['cart_id'];
                        }
                        
                        if ($item['is_on_sale'])
                        {
                            $item_row             = array();
                            $item_row['order_id'] = $order_id;
                            
                            //
                            $item_row['buyer_id']   = $base_row['buyer_user_id']; // 买家user_id  冗余
                            $item_row['store_id']   = $base_row['store_id']; // 店铺ID
                            $item_row['product_id'] = $item['product_id']; // 产品id
                            $item_row['item_id']    = $item['item_id']; // 货品id
                            $item_row['item_name']  = $item['product_item_name']; // 商品名称
                            
                            $item_row['category_id'] = @$item['category_id']; // 商品对应的类目ID
                            $item_row['spec_id']     = @$item['spec_id']; // 规格id
                            $item_row['spec_info']   = @$item['spec_info']; // 规格描述
                            
                            $item_row['item_unit_price']            = $item['item_unit_price']; // 商品价格单价
                            $item_row['item_unit_points']           = $item['item_unit_points']; // 商品价格单价
                            $item_row['order_item_unit_price']      = $item['item_sale_price']; // 商品实际成交价单价
                            $item_row['order_item_quantity']        = $item['cart_quantity']; // 商品数量
                            $item_row['order_item_image']           = $item['product_image']; // 商品图片
                            $item_row['order_item_return_num']      = 0; // 退货数量
                            $item_row['order_item_amount']          = $item['subtotal']; // 商品实际总金额 =  goods_pay_unit_price * goods_quantity
                            $item_row['order_item_discount_amount'] = $item['item_discount_amount']; // 优惠金额  负数
                            $item_row['policy_discountrate']        = $item['policy_discountrate']; // 价格策略折扣率%
                            
                            //@todo 积分费用
                            $item_row['order_item_adjust_fee'] = 0; // 手工调整金额 负数
                            $item_row['order_item_points_fee'] = 2 == $cart_type_id ? $item['points_amount'] : 0; // 积分费用

                            $item_row['order_item_payment_amount']    = $item['subtotal']; // 实付金额 : goods_payment_amount =  goods_amount + goods_discount_amount + goods_adjust_fee + goods_point_fee
                            $item_row['order_item_evaluation_status'] = 0; // 评价状态: 0-未评价;1-已评价
                            
                            if (isset($item['pulse_gift_cart']) && !empty($item['pulse_gift_cart']))
                            {
                                $item_row['activity_type_id'] = StateCode::ACTIVITY_TYPE_GIFT; // 活动类型:0-默认;1101-加价购=搭配宝;1102-店铺满赠-小礼品;1103-限时折扣;1104-优惠套装;1105-店铺优惠券coupon优惠券;1106-拼团;1107-满减送;1108-阶梯价
                                $item_row['activity_id']      = $item['pulse_gift_cart'][0]['actId']; // 促销活动ID:与activity_type_id搭配使用, 团购ID/限时折扣ID/优惠套装ID
                            }
                            elseif (isset($item['pulse_bargains_cart']) && !empty($item['pulse_bargains_cart']))
                            {
                                $item_row['activity_type_id'] = StateCode::ACTIVITY_TYPE_BARGAIN;; // 活动类型:0-默认;1101-加价购=搭配宝;1102-店铺满赠-小礼品;1103-限时折扣;1104-优惠套装;1105-店铺优惠券coupon优惠券;1106-拼团;1107-满减送;1108-阶梯价
                                $item_row['activity_id'] = $item['pulse_bargains_cart'][0]['actId']; // 促销活动ID:与activity_type_id搭配使用, 团购ID/限时折扣ID/优惠套装ID
                            }
                            elseif (isset($item['pulse_reduction']) && !empty($item['pulse_reduction']))
                            {
                                $item_row['activity_type_id'] = StateCode::ACTIVITY_TYPE_REDUCTION; // 活动类型:0-默认;1101-加价购=搭配宝;1102-店铺满赠-小礼品;1103-限时折扣;1104-优惠套装;1105-店铺优惠券coupon优惠券;1106-拼团;1107-满减送;1108-阶梯价
                                $item_row['activity_id']      = $item['pulse_reduction'][0]['actId']; // 促销活动ID:与activity_type_id搭配使用, 团购ID/限时折扣ID/优惠套装ID
                            }
                            elseif (isset($item['pulse_discount']) && !empty($item['pulse_discount']))
                            {
                                $item_row['activity_type_id'] = StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT; // 活动类型:0-默认;1101-加价购=搭配宝;1102-店铺满赠-小礼品;1103-限时折扣;1104-优惠套装;1105-店铺优惠券coupon优惠券;1106-拼团;1107-满减送;1108-阶梯价
                                $item_row['activity_id']      = $item['pulse_discount'][0]['actId']; // 促销活动ID:与activity_type_id搭配使用, 团购ID/限时折扣ID/优惠套装ID
                            }
                            else
                            {
                                $item_row['activity_type_id'] = 0;
                                $item_row['activity_id']      = 0;
                            }
                            
                            //根据分类获取category_commission_rate
                            if (isset($category_rate_row[$item_row['category_id']]))
                            {
                            
                            }
                            else
                            {
                                $category_row                                = Base_ProductCategoryModel::getInstance()->getOne($item_row['category_id']);
                                $category_rate_row[$item_row['category_id']] = $category_row['category_commission_rate'];
                            }
                            
                            $item_row['order_item_commission_rate'] = $category_rate_row[$item_row['category_id']]; // 分佣金比例
                            $item_row['order_item_commission_fee']  = $item_row['order_item_payment_amount'] * $item_row['order_item_commission_rate'] / 100; // 分佣金
                            
                            
                            $item_rows[] = $item_row;
                            $pulses      = @array_merge(@(array)$item['pulse_gift_cart'], @(array)$item['pulse_bargains_cart']);


                            //todo 是否有满减
                            //判断是否有 pulse_reduction 满减
                            //$item_row['pulse_bargains_cart']
                            //店铺活动商品 加价购和满赠
                            if (!empty($pulses))
                            {

                                foreach ($pulses as $pulse)
                                {
                                    //需要ext1，但是ext1不足， 将ext1变为money使用
                                    if ($order_resource_ext1 && !$order_resource_ext1_use)
                                    {
                                        $pulse['subtotal'] = $pulse['subtotal'] + $pulse['item_unit_points'] * $pulse['cart_quantity'];
                                        $pulse['item_unit_points'] = 0;
                                    }
                                    
                                    if (isset($pulse['is_on_sale']))
                                    {
                                        if ($pulse['is_on_sale'])
                                        {
                                        
                                        }
                                        else
                                        {
                                            continue;
                                        }
                                    }
                                    
                                    $item_row             = array();
                                    $item_row['order_id'] = $order_id;
                                    
                                    $item_row['buyer_id']   = $base_row['buyer_user_id']; // 买家user_id  冗余
                                    $item_row['store_id']   = $base_row['store_id']; // 店铺ID
                                    $item_row['product_id'] = $pulse['product_id']; // 产品id
                                    $item_row['item_id']    = $pulse['item_id']; // 货品id
                                    $item_row['item_name']  = $pulse['product_item_name']; // 商品名称
                                    
                                    $item_row['category_id'] = @$pulse['category_id']; // 商品对应的类目ID
                                    $item_row['spec_id']     = @$pulse['spec_id']; // 规格id
                                    $item_row['spec_info']   = @$pulse['spec_info']; // 规格描述
                                    
                                    $item_row['item_unit_price']       = $pulse['item_unit_price']; // 商品价格单价
                                    $item_row['item_unit_points']       = $pulse['item_unit_points']; // 商品价格单价
                                    $item_row['order_item_unit_price'] = $pulse['item_sale_price']; // 商品实际成交价单价
                                    $item_row['order_item_quantity']   = $pulse['cart_quantity']; // 商品数量
                                    $item_row['order_item_image']      = $pulse['product_image']; // 商品图片
                                    $item_row['order_item_return_num'] = 0; // 退货数量
                                    $item_row['order_item_amount']     = $pulse['subtotal']; // 商品实际总金额 =  goods_pay_unit_price * goods_quantity
                                    
                                    $item_row['order_item_discount_amount'] = $item['item_discount_amount']; // 优惠金额  负数
                                    $item_row['policy_discountrate']        = $item['policy_discountrate']; // 价格策略折扣率%
                                    
                                    $item_row['order_item_adjust_fee']        = 0; // 手工调整金额 负数
                                    $item_row['order_item_points_fee']        = 0; // 积分费用
                                    $item_row['order_item_payment_amount']    = $pulse['subtotal']; // 实付金额 : goods_payment_amount =  goods_amount + goods_discount_amount + goods_adjust_fee + goods_point_fee
                                    $item_row['order_item_evaluation_status'] = 0; // 评价状态: 0-未评价;1-已评价
                                    $item_row['activity_type_id']             = @$pulse['activity_type_id']; // 活动类型:0-默认;1101-加价购=搭配宝;1102-店铺满赠-小礼品;1103-限时折扣;1104-优惠套装;1105-店铺优惠券coupon优惠券;1106-拼团;1107-满减送;1108-阶梯价
                                    $item_row['activity_id']                  = @$pulse['activity_id']; // 促销活动ID:与activity_type_id搭配使用, 团购ID/限时折扣ID/优惠套装ID
                                    
                                    //根据分类获取category_commission_rate
                                    if (isset($category_rate_row[$item_row['category_id']]))
                                    {
                                    
                                    }
                                    else
                                    {
                                        $category_row                                = Base_ProductCategoryModel::getInstance()->getOne($item_row['category_id']);
                                        $category_rate_row[$item_row['category_id']] = $category_row['category_commission_rate'];
                                    }
                                    
                                    $item_row['order_item_commission_rate'] = $category_rate_row[$item_row['category_id']]; // 分佣金比例
                                    $item_row['order_item_commission_fee']  = $item_row['order_item_payment_amount'] * $item_row['order_item_commission_rate'] / 100; // 分佣金
                                    
                                    $item_rows[] = $item_row;
                                }
                            }


                        }
                    }

                    $flag = $Order_ItemModel->add($item_rows);

                    if (false === check_rs($flag, $rs_row))
                    {
                        throw new Zero_Exception_Db(__('保存订单信息数据失败!'));
                    }


                    $data_row['order_id']              = $order_id; // 订单Id
                    $data_row['order_desc']            = ''; // 订单描述
                    $data_row['order_delay_time']      = 0; // 延迟时间,默认为0 - 收货确认
                    $data_row['delivery_type_id']      = $checkout_row['delivery_type_id']; // 配送方式
                    $data_row['delivery_time_id']      = $checkout_row['delivery_time_id']; // 配送时间:要求，不限、周一~周五、周末等等
                    $data_row['invoice_type_id']       = $checkout_row['invoice_type_id']; // 发票类型(ENUM):0-none; 1-普通; 2-电子;3-增值
                    $data_row['order_invoice_title']   = $checkout_row['order_invoice_title']; // 发票信息
                    if($data_row['order_invoice_title']){

                    }else{
                        $data_row['order_invoice_title'] = "";
                    }

                    $data_row['piao']   = $checkout_row['piao']; // 是否显示发票 1 不要发票 2 要开发票信息

                    $data_row['order_message']         = @$cart_data['order_message'][$base_row['store_id']]; // 买家订单留言
                    if($data_row['order_message']){
                    }else{
                        $data_row['order_message'] = "" ;
                    }
                    $data_row['order_item_amount']     = $store_item['order_money_select_items']; // 商品总价格/商品金额, 不包含运费
                    $data_row['order_adjust_fee']      = 0; // 手工调整费用店铺优惠
                    $data_row['order_points_fee']      = 2 == $cart_type_id ? $item['points_amount'] : 0; // 积分费用, 只考虑每次兑换一个，此处直接复用item变量，反正只有一个
                    ; // 积分抵扣费用 是否采用负数？
                    $data_row['order_discount_amount'] = $store_item['activityDiscountMoney']; // 折扣价格/优惠总金额
                    
                    $data_row['order_shipping_fee_amount'] = $store_item['freight']; // 运费价格/运费金额
                    $data_row['order_shipping_fee']        = $store_item['freight']; // 实际运费金额-卖家可修改
                    
                    $data_row['order_resource_ext1'] = $order_resource_ext1_use; //
                    $data_row['order_refund_status']   = 0; // 退款状态:0-是无退款;1-是部分退款;2-是全部退款
   
                    $data_row['order_return_status'] = 0; // 退货状态(ENUM):0-是无退货;1-是部分退货;2-是全部退货
                    $data_row['order_return_num']    = 0; // 退货数量
    //                $data_row['order_return_ids']       = ''           ; // 退货单Ids(DOT):冗余
                    $data_row['order_commission_fee']        = array_sum(array_column($item_rows, 'order_item_commission_fee')); // 平台交易佣金
                    $data_row['order_commission_fee_refund'] = 0; // 平台交易佣金-退款
                    $data_row['order_points_add']            = 0; // 订单赠送积分
                    $data_row['order_bp_add']                = 0; // 订单赠送积分
                    $data_row['order_promotion_info']        = 0; // 促销信息
                    $data_row['order_cancel_identity']       = 1; // 订单取消者身份(ENUM):1-买家; 2-卖家; 3-系统
                    $data_row['order_cancel_reason']         = ''; // 订单取消原因
                    
                    //城市分站
                    if( Base_ConfigModel::ifSubsite() &&  Zero_Perm::getSubsiteId()){
                        $data_row['subsite_id'] = Zero_Perm::getSubsiteId();
                        $subsite_commission_rate = Base_ConfigModel::getConfig('subsite_commission_rate');
                        $data_row['subsite_order_commission_fee'] = max(0,$data_row['order_commission_fee']*$subsite_commission_rate/100);
                    }

                    $flag                 = $Order_DataModel->add($data_row);
                   
                    if (false === check_rs($flag, $rs_row))
                    {
                        throw new Zero_Exception_Db(__('保存订单数据失败!'));
                    }
                }

                $order_id_row[] = $order_id;
            
                //获取店铺主账号
                $store_base_row = Store_BaseModel::getInstance()->getOne($base_row['store_id']);
                $seller_id      = $store_base_row['user_id'];
                
                if (!$seller_id)
                {
                    throw  new Exception(sprintf(__('商家信息有误！商家主账号Id: %s'), $seller_id));
                }

                //或者通过API
                $consume_trade_row['order_id']                    = $order_id; // 商户订单id
                $consume_trade_row['buyer_id']                    = $base_row['buyer_user_id']; // 买家id
                $consume_trade_row['seller_id']                   = $seller_id; // 卖家id, 店铺主账号
                $consume_trade_row['store_id']                    = $base_row['store_id']; // 卖家id
                $consume_trade_row['chain_id']                    = @$order_request_rows['chain_id']; // 卖家id
                $consume_trade_row['order_state_id']              = $info_row['order_state_id']; // 订单状态
                $consume_trade_row['trade_is_paid']               = StateCode::ORDER_PAID_STATE_NO; // 未支付
                $consume_trade_row['trade_type_id']               = StateCode::TRADE_TYPE_SHOPPING; // 交易类型
                $consume_trade_row['payment_channel_id']          = 0; // 支付渠道
                $consume_trade_row['app_id']                      = 0; // app_id
                $consume_trade_row['server_id']                   = 0; // 服务器id
                $consume_trade_row['trade_mode_id']               = 1; // 交易类型:1-担保交易;  2-直接交易
                $consume_trade_row['order_payment_amount']        = $base_row['order_payment_amount']; // 总付款额度: trade_payment_amount + trade_payment_money + trade_payment_recharge_card + trade_payment_points
                $consume_trade_row['order_commission_fee']        = $data_row['order_commission_fee']; // 平台交易佣金
                $consume_trade_row['trade_payment_amount']        = $base_row['order_payment_amount']; // 实付金额:在线支付金额
                $consume_trade_row['trade_payment_money']         = 0; // 余额支付
                $consume_trade_row['trade_payment_recharge_card'] = 0; // 充值卡余额支付
                $consume_trade_row['trade_payment_points']        = 0; // 积分支付
                $consume_trade_row['trade_payment_credit']        = 0; // 信用支付
                $consume_trade_row['trade_payment_redpack']       = 0; // 红包支付
                $consume_trade_row['trade_discount']              = $data_row['order_discount_amount']; // 折扣优惠
                $consume_trade_row['trade_amount']                = $store_item['order_money_select_items']; // 总额虚拟:trade_order_amount + trade_discount
                $consume_trade_row['trade_date']                  = get_date($time); // 年-月-日
                $consume_trade_row['trade_year']                  = $info_row['order_year']; // 年
                $consume_trade_row['trade_month']                 = $info_row['order_month']; // 月
                $consume_trade_row['trade_day']                   = $info_row['order_day']; // 日
                $consume_trade_row['trade_title']                 = $info_row['order_title']; // 标题

                $Consume_TradeModel = Consume_TradeModel::getInstance();
                $flag               = $Consume_TradeModel->add($consume_trade_row);

                if (false === check_rs($flag, $rs_row))
                {
                    throw new Zero_Exception_Db(__('订单支付信息失败!'));
                }
            }
            return is_ok($rs_row) ? $order_id_row : false;
        } 
        return true;
    }

    public function setDistributorOrderPaidYes( $order_id_row ){
   
        $dis_id_row = array();
        //触发订单付款完成事件
        $order_infos = Order_InfoModel::getInstance()->find(array('order_source_id'=>$order_id_row));
        
        if( $order_infos ){
            $dis_id_row = array_column($order_infos, 'order_id');
        }
        $order_id_row = $dis_id_row;
        
        if ($order_id_row)
        {   
            $order_rows = Order_InfoModel::getInstance()->get($order_id_row);

            foreach ($order_id_row as $order_id)
            {
                if (Order_BaseModel::ifPaid($order_rows[$order_id]['order_is_paid']))
                {
                    $review_id_row[] = $order_id;
                }
            }

            if (!$review_id_row)
            {
                throw  new Exception(__('无符合审核条件的订单!!!！'));
            }
            
            $order_id_row = $review_id_row;

            //修改订单状态, 随机去一个订单获取店铺id
            $order_row = current($order_rows);
            $store_id  = $order_row['store_id'];
        

            //判断是否可以读取到下一个状态，如果读不到，则为订货系统使用，可以不支付直接处理发货流程
            $order_next_state_id = Store_ConfigModel::getNextOrderProcess($store_id, StateCode::ORDER_STATE_WAIT_PAY);

            if ($order_next_state_id)
            {
                $flag[] = Order_BaseModel::getInstance()->editNextState($order_id_row,StateCode::ORDER_STATE_WAIT_PAY, $order_rows, $order_next_state_id);
            }
            else
            {
                $flag[] = Order_InfoModel::getInstance()->edit($order_id_row, array(
                    'order_is_paid' => StateCode::ORDER_PAID_STATE_YES,
                    'payment_time' => get_datetime()
                ), null, array('order_is_paid!' => StateCode::ORDER_PAID_STATE_YES));
            }

            /* @var $Order_ItemModel Order_ItemModel */
            $Order_ItemModel       = Order_ItemModel::getInstance();

            //触发订单付款完成事件
            if ($order_id_row )
            {

                $flag[]        = Consume_TradeModel::getInstance()->addTradeRecord( $order_id_row );
                $PluginManager = Zero_Plugin_Manager::getInstance();
                $PluginManager->trigger('order_paid', $order_id_row);
                
                $order_base_rows = $this->get($order_id_row);
                $order_data_rows = Order_DataModel::getInstance()->get($order_id_row);

                foreach ($order_id_row as $order_id)
                {

                    $user_id              = $order_base_rows[$order_id]['buyer_user_id'];
                    $order_payment_amount = $order_base_rows[$order_id]['order_payment_amount'];
                    
                    $order_data_update_row = array();

                    //计算发放积分，需要扣除积分支付部分。
                    $order_payment_amount_for_points = $order_payment_amount - $order_data_rows[$order_id]['order_points_fee'];

                    $order_points_add = min(Base_ConfigModel::getConfig('points_consume_rate') * $order_payment_amount_for_points, Base_ConfigModel::getConfig('points_consume_max'));

                    if ($order_points_add)
                    {
                        // 增加积分和经验, 临时记录
                        $order_data_update_row['order_points_add'] = $order_points_add;
                        //check_rs($flag, $rs_row);
                    }
    
                    $order_bp_add = 0;
                    
                    //自营店铺
                    //判断是否为自营店铺
                    $store_row = Store_BaseModel::getInstance()->getOne($store_id);

                    if ($store_row['store_is_selfsupport'])
                    {
                        $plantform_fx_pp_jinbao_rate = Base_ConfigModel::getConfig('plantform_fx_pp_jinbao_rate');
                        $order_bp_add = $order_payment_amount_for_points * $plantform_fx_pp_jinbao_rate;
                        $order_data_update_row['order_bp_add'] = $order_bp_add;
                    }
    
                    if ($order_points_add || $order_bp_add)
                    {
                        $flag[] = Order_DataModel::getInstance()->edit($order_id, $order_data_update_row);
                    }

                    User_InfoModel::experience($user_id, min(Base_ConfigModel::getConfig('exp_consume_rate') * $order_payment_amount, Base_ConfigModel::getConfig('exp_consume_max')), Base_UserLevelModel::EXP_TYPE_CONSUME);
                }
                
                //读取订单商品，更新销量
                $order_item_rows = Order_ItemModel::getInstance()->find(array('order_id' => $order_id_row));
        
                foreach ($order_item_rows as $order_item_row)
                {
                    //不理会更细结果。
                    $up_flag = Product_AnalyticsModel::getInstance()->save(array('product_id'=>$order_item_row['product_id'], 'product_sale_num' => $order_item_row['order_item_quantity']), true, true);
        
                    $up_flag = Product_IndexModel::getInstance()->edit($order_item_row['product_id'], array('product_sale_num' => $order_item_row['order_item_quantity']), true);
                }
                
            }
            return is_ok( $flag );
        }
        return true;
    }


     /**
     * 同步订单信息 批发市场分销订单使用
     *  
     * @param mix $order_id_row 订单号 衍生订单 （衍生订单为分销商对供应商的订单，用户对分销商的订单为源订单，衍生订单是和源订单同步生成的）
     * @param int $order_state_id 订单状态 当前订单的订单状态 并非要更改的订单状态 通过订单状态执行具体的操作
     * @param bool $reverse 是否逆向 TRUE：逆向  逆向为源订单同步衍生订单的信息：出库与发货；正向为衍生订单同步源订单的信息：确认收货 取消订单 
     * @param int $order_next_state_id 更新之后的订单状态 理论上所有的动作都应该根据$order_next_state_id来判断 
     * @return bool
     */
    public function synDistributorOrder( $order_id_row, $order_state_id, $reverse = true,$order_next_state_id = 0 ){
        $Order_InfoModel = Order_InfoModel::getInstance();
        $order_id_tmp_row   = $order_id_row; //临时数据

        $flag = true;
        $rs_row          = array();
        //检测数据是否合法,过滤允许修改的数据
        if ($order_id_row)
        {

            if (!is_array($order_id_row))
            {   
                $order_id_row = [$order_id_row];
            }
          
            if( $reverse ){
                $distribution_order_rows = $Order_InfoModel->get($order_id_row);
                $order_id_row = array_column_unique($distribution_order_rows, 'order_source_id');
                $order_rows = $Order_InfoModel->get($order_id_row);
                
            } else {
                $distribution_order_rows = $Order_InfoModel->find(array('order_source_id'=>$order_id_row));
                $order_id_row = array_column_unique($distribution_order_rows,'order_id');
                $order_rows   = $distribution_order_rows;
            }
        }


        if( $order_id_row ){

            if (!$order_next_state_id) {
                //获取订单的下一条状态
                switch ( $order_state_id ) {
                    case StateCode::ORDER_STATE_WAIT_PAY:
                        $order_next_state_id = StateCode::ORDER_STATE_PICKING;
                        break;
                    case StateCode::ORDER_STATE_PICKING:
                        $order_next_state_id = StateCode::ORDER_STATE_WAIT_SHIPPING;
                        break;
                    case StateCode::ORDER_STATE_WAIT_SHIPPING:
                        $order_next_state_id = StateCode::ORDER_STATE_SHIPPED;
                        break;
                    case StateCode::ORDER_STATE_SHIPPED:
                        $order_next_state_id = StateCode::ORDER_STATE_FINISH;
                        break;
                }
            }

            //正常购物的标准化处理 应该根据$order_next_state_id判断 这里没有做处理 TODO
            if( $order_state_id == StateCode::ORDER_STATE_PICKING ){
                foreach ($order_id_row as $order_id)
                {   
                    if (Order_BaseModel::ifPicking($order_rows[$order_id]['order_state_id']))
                    {
                        $syn_id_row[] = $order_id;
                    }
                }
            }
            elseif( $order_state_id == StateCode::ORDER_STATE_WAIT_SHIPPING ){
                foreach ($order_id_row as $order_id)
                {   
                    if (Order_BaseModel::ifShipping($order_rows[$order_id]['order_state_id']))
                    {
                        $syn_id_row[] = $order_id;
                    }
                }
            }
            elseif( $order_state_id == StateCode::ORDER_STATE_SHIPPED ){
//                Zero_Log::log( json_encode($order_rows ), '123', Zero_Log::INFO);
                foreach ($order_id_row as $order_id)
                {   
                    if (Order_BaseModel::ifReceive($order_rows[$order_id]['order_state_id']))
                    {
                        $syn_id_row[] = $order_id;
                    }
                }
            }
            elseif( $order_state_id == StateCode::ORDER_STATE_CANCEL ) {
                foreach ($order_id_row as $order_id)
                {   
                    if (Order_BaseModel::ifCancel($order_rows[$order_id]['order_state_id'], $order_rows[$order_id]['order_is_paid']))
                    {
                        $syn_id_row[] = $order_id;
                    }
                }
            } else {
                $syn_id_row = $order_id_row;
            }
            
            if (!$syn_id_row)
            {
               
                return true ;
                //throw  new Exception(__('无符合条件的订单！'));
            }


            $flag = Order_BaseModel::getInstance()->editNextState($syn_id_row, $order_state_id, $order_rows,$order_next_state_id);
            check_rs($flag, $rs_row);

            if( $order_next_state_id == StateCode::ORDER_STATE_WAIT_SHIPPING ){ //这里要不要同步出库信息呢 

                //修改商品库存
                
                /*********

                $stock_bill_id = s('stock_bill_id');
                $stock_bill_item_id = explode(',',s('stock_bill_item_id'));

                $Product_ItemModel = Product_ItemModel::getInstance();
                $Product_BaseModel = Product_BaseModel::getInstance();
                $Stock_BillModel   = Stock_BillModel::getInstance();
                $Stock_BillItemModel = Stock_BillItemModel::getInstance();
                $stock_bill_item_rows = $Stock_BillItemModel->get($stock_bill_item_id);
                $order_id = current($syn_id_row); //一次只可能有一个订单

                foreach ($stock_bill_item_rows as $item ) {
                    $product_base = $Product_BaseModel->findOne(array('product_parent_id'=>$item['product_parent_id'],'product_is_distribution'=>1));
                    $product_item = $Product_ItemModel->findOne(array('product_id'=>$product_base['product_id'],'item_parent_id'=>$item['item_id']));
                    $item_change_quantity = $item['bill_item_quantity'] * -1;
                    $flag = $Product_ItemModel->edit($product_item['item_id'], array('item_quantity'=>$item_change_quantity), true);
                    check_rs($flag, $rs_row);
                }

                ******/

            } 
            elseif( $order_next_state_id == StateCode::ORDER_STATE_SHIPPED ){ // 执行发货操作 同步发货信息 

                $Order_LogisticsModel = Order_LogisticsModel::getInstance();
                $Order_ShippingAddressModel = Order_ShippingAddressModel::getInstance();

                $order_id = current($syn_id_row); //一次只能给一个订单发货
                $distribution_order_row = $Order_InfoModel->findOne(array('order_source_id'=>$order_id));
                $order_distribution_id  = $distribution_order_row['order_id'];

                $logistics_row             = $Order_LogisticsModel->findOne(array('order_id'=>$order_distribution_id));
                $logistics_row['order_id'] = $order_id;
                unset($logistics_row['order_logistics_id'],$logistics_row['id']);
                $flag = Order_LogisticsModel::getInstance()->save($logistics_row);
                check_rs($flag, $rs_row);

                $order_shipping_row = $Order_ShippingAddressModel->getOne($order_distribution_id);
                $order_shipping_row['order_id']  = $order_id;
                
                unset($order_shipping_row['id']);
                $flag = $Order_ShippingAddressModel->save($order_shipping_row);
                check_rs($flag, $rs_row);

            } 
            elseif( $order_next_state_id == StateCode::ORDER_STATE_CANCEL ){

                $order_data_rows = Order_DataModel::getInstance()->get($syn_id_row);
                foreach ($order_data_rows as $order_data_row)
                {
                    $buyer_user_id = $order_rows[$order_data_row['order_id']]['buyer_user_id'];
                    $order_resource_ext1 = $order_data_row['order_resource_ext1'];

                    if ($order_resource_ext1 > 0 && $buyer_user_id)
                    {
            
                        $store_id = $order_rows[$order_data_row['order_id']]['store_id'];
                        
                        //扣除积分
                        $desc = sprintf(__('%s 积分退还'), $order_resource_ext1);
                        $flag = User_ResourceModel::points($buyer_user_id, $order_resource_ext1, PointsTypeModel::POINTS_TYPE_CONSUME_RETRUN, $desc, $store_id);
                        check_rs($flag, $rs_row);
                    }
                }
            }
           
            return is_ok($rs_row) ? $order_id_row : false;
        }
        return true;
    }

    public function synProductByOrder( $order_id ){
        
        $order_item_rows = Order_ItemModel::getInstance()->find(array('order_id'=>$order_id));

        $product_ids    = array_column($order_item_rows, 'product_id');

        $item_ids       = array_column($order_item_rows, 'item_id');

        $Product_BaseModel = Product_BaseModel::getInstance();
        $Product_ItemModel = Product_ItemModel::getInstance();

        $product_rows   = $Product_BaseModel->get($product_ids);
       
        $product_item   = $Product_ItemModel->get($item_ids);

        $order_item     = current( $order_item_rows );

        if( $product_base && $product_item ){
            $store_id       = $order_item['store_id'];

            $user_id        = $order_item['buyer_id'];
            
            $store_base     = Store_BaseModel::getInstance()->findOne(array('user_id'=>$user_id,'store_state_id'=>StateCode::STORE_STATE_YES));

            if( $store_base && $store_base['store_type'] == StateCode::STORE_TYPE_GENERAL ){
                $distributor = Distribution_StoreDistributorModel::getInstance()->findOne( array('store_id'=>$store_id,'distributor_id'=>$store_base['store_id'],'distributor_enable'=>1));

                if( $distributor ){
                   
                   foreach ($product_item as $key => $item_row ) {
                        if( $product_rows[$item_row['product_id']] ){
                            //商品库存为分销商购买的商品数量
                            $order_item_row = Order_ItemModel::getInstance()->findOne(array('order_id'=>$order_id,'item_id'=>$item_row['item_id']));
                            $item_row['item_quantity'] = $order_item_row['order_item_quantity'];
                            $product_rows[$item_row['product_id']]['items'][] = $item_row;
                        }
                   }

                   if( $product_rows ){
                        $rs_row = array();
                        foreach ($product_rows as $key => $product_row ) {
                            $item_rows   = $product_row['items'];
                            $product_row = $Product_BaseModel->getProductAllData( $product_row['product_id'] );
                            $product_row['base']['product_is_behalf_delivery'] = StateCode::PRODUCT_BEHALF_DELIVERY_FALSE;
                            $product_row['base']['product_is_distribution'] = 0;

                            $flag = Product_BaseModel::getInstance()->synProduct($product_row,$item_rows,$store_base['store_id']);
                        }
                   } 
                }
            }
        }
        
       return true;
    }


    /*
     *
     * 结算订单表
     */
    public function settleOrder($column_row = array(), $sort = array())
    {

        $Order_InfoModel = Order_InfoModel::getInstance();
        $Order_DataModel = Order_DataModel::getInstance(); 
        $order_info_rows = $Order_InfoModel->find($column_row, $sort); 
        $order_id_rows   = array_column($order_info_rows,'order_id');
        $order_base_rows = $this->get( $order_id_rows );
        $order_data_rows = $Order_DataModel->get( $order_id_rows );
        // var_dump( $order_info_rows );die;
        $data = [];
        foreach ($order_id_rows as $order_id ) {
            $data[$order_id] = array_merge($order_base_rows[$order_id],$order_data_rows[$order_id],$order_info_rows[$order_id]);
        }

        //订单金额
        $order_amount = 0;
        //运费
        $shipping_amount = 0;
        //佣金金额
        $commission_amount = 0;
        //红包金额
        $redpacket_amount = 0;
        //分站佣金
        $subsite_commission_amount = 0;

        //结算订单部分的费用
        $res = [
            'order_ids'    => $order_id_rows,
            'order_amount' => array_sum(array_column($data,'order_payment_amount')),
            'shipping_amount' => array_sum(array_column($data,'order_shipping_fee')),
            'commission_amount' => array_sum(array_column($data,'order_commission_fee')),
            'redpacket_amount' => array_sum(array_column($data,'order_redpacket_price')),
            'subsite_commission_amount' => array_sum(array_column($data,'subsite_order_commission_fee'))
        ];
        
        return $res;

    }

    public function getFieldSum( $field,$column_row ){
        $data = array_shift($this->getSum( $field,$column_row ));
        return $data[$field] ? number_format($data[$field],2) : 0;
    }

     /**
     * 设置城市分站的佣金
     *
     * @param  array $order_row 订单基础数据
     * @param  array $item_rows 订单商品数据
     *
     * @access public
     * @return int
     */
    public function initSubsiteOrderCommission( $order_row ){
        $Subsite_BaseModel = Subsite_BaseModel::getInstance();
        $store_id = $order_row['store_id'];
        $subsite = $Subsite_BaseModel->getSubsiteByStore( $store_id );

        if( !$subsite ){
            return true;
        }
        
        $order_id = $order_row['order_id'];
        $commission_rate = $Subsite_BaseModel->getCommissionRate( $store_id ); 
        $order_item_rows = Order_ItemModel::getInstance()->find(array('order_id' => $order_id));

        $rs_row = array();
        foreach ($order_item_rows as $key => $item_row) {
            $order_item_commission_fee = $item_row['order_item_commission_fee'];
            $order_item_data[$key]['subsite_order_item_commission_fee'] = $order_item_commission_fee * $commission_rate / 100;
            $order_item_data[$key]['order_item_id'] = $item_row['order_item_id'];
        }

        
        $data_row['subsite_order_commission_fee'] = array_sum(array_column($order_item_data, 'subsite_order_item_commission_fee'));
        $flag = Order_DataModel::getInstance()->edit( $order_id,$data_row);
        check_rs($flag, $rs_row);

        // if (false === check_rs($flag, $rs_row))
        // {
        //     throw new Zero_Exception_Db(__('分站佣金保存失败!'));
        // }

        $info_row['subsite_id'] = $subsite['subsite_id'];
        $flag = Order_InfoModel::getInstance()->edit($order_id,$info_row);
        check_rs($flag, $rs_row);
        // if (false === check_rs($flag, $rs_row))
        // {
        //     throw new Zero_Exception_Db(__('分站佣金保存失败!'));
        // }

        foreach ($order_item_data as $key => $value) {
            $flag = Order_ItemModel::getInstance()->save( $value );
            check_rs($flag, $rs_row);

            // if (false === check_rs($flag, $rs_row))
            // {
            //     throw new Zero_Exception_Db(__('分站佣金保存失败!'));
            // }
        }
        
        return is_ok( $rs_row ) ? true : false;
    }

    /**
     * 待发货的数量
     */
     
    public  function  countWaitShippedNumBy($w=[]){
        // 待发货的订单信息 order_state_id: 2030
        $w["order_state_id:IN"] = array(StateCode::ORDER_STATE_WAIT_SHIPPING) ; 
        $num = $this->getNum($w) ;
        return $num ? $num : 0;

    }


    /**
     * 根据sql语句查询数据信
     * @param  array  $column_row [description]
     * @return [type]             [description]
     */
    public function   getInfoBySql($column_row = array()){
     
        $sql = "SELECT * FROM  {$this->_tableName} WHERE 1=1 ";
       
        $where = " " ;
        foreach($column_row as $k=>$v){
            
            $sumble = explode(":",$k);
            $filed = $sumble[0] ;
            $simple = "=" ;


            if(isset($sumble[1])){
               $simple = $sumble[1] ;
               $simple = trim($simple) ;
            }
            switch($simple) {
                case '=':
                    $where .= " and {$filed} =  '".$v."'" ;
                    break;
                default:
                    $where .= " and {$filed}  {$simple} '".$v."'" ;
                    # code...
                    break;
            }
           
        }
         
        $sql .= $where ;
        $result = $this->sql->getAll($sql);
        return $result ;
    }


    /*
     *
     * 结算订单表
     */
    public function settleOrderByOdr($column_row = array(), $sort = array())
    {

        $Order_InfoModel = Order_InfoModel::getInstance();
        $Order_DataModel = Order_DataModel::getInstance();
        $order_info_rows = $Order_InfoModel->find($column_row, $sort);
        $order_id_rows   = array_column($order_info_rows,'order_id');
        $order_base_rows = $this->get( $order_id_rows );
        $order_data_rows = $Order_DataModel->get( $order_id_rows );
        $data = [];
        foreach ($order_id_rows as $order_id ) {
            $data[$order_id] = array_merge($order_base_rows[$order_id],$order_data_rows[$order_id],$order_info_rows[$order_id]);
        }

        //订单金额
        $order_amount = 0;
        //运费
        $shipping_amount = 0;
        //佣金金额
        $commission_amount = 0;
        //红包金额
        $redpacket_amount = 0;
        //分站佣金
        $subsite_commission_amount = 0;

        //退订单金额
        $return_ids = [] ;
        // 查询出所有的退款单记录信息
        // 这个地方必须要查询所有的估计要写sql语句查询了
        $listorder = [] ; // 可以参与结算的订单
        $listorderids = [] ; // 有效的订单id号
        foreach($data as $k=>$v){

            $order_id = $v["order_id"] ;
            $column_row = [] ;
            $column_row["order_id"] = $order_id ;
            $column_row["return_is_settlemented"] = 0 ; // 未结算

            $sort = [] ;
            $Order_ReturnModel = new Order_ReturnModel();
            $settle_return_list = $Order_ReturnModel ->find($column_row,$sort);
            //退订单金额
            $return_amount = 0;
            //退佣金金额
            $return_commision_amount = 0;
            //退的平台红包金额
            $return_redpacket_amount = 0;
            $return_subsite_commision_amount = 0 ;
            $waitdo = 0 ; // 待处理的退单数量
            foreach($settle_return_list as $kk=>$vv){
                $return_state_id = $vv["return_state_id"];
                // 如果有待处理的退单，
                // 则这个订单不处理
                // 等待下个处理周期处理
                $youxiap_status = [];
                $youxiap_status[] = StateCode::RETURN_PROCESS_FINISH ; // 完成
                $youxiap_status[] = StateCode::RETURN_PROCESS_REFUSED ; // 拒绝
                $youxiap_status[] = StateCode::RETURN_PROCESS_CANCEL ; // 取消
                if(!in_array($return_state_id,$youxiap_status)){
                    $waitdo += 1 ;
                }

                if($return_state_id == StateCode::RETURN_PROCESS_FINISH){
                    // 退单完成的加入到统计中去
                    $return_ids[] = $vv["return_id"];
                    $return_amount += $vv["return_refund_amount"];
                    $return_commision_amount += $vv["return_commision_fee"];
                    $return_redpacket_amount += $vv["return_redpacket_amount"];
                    $return_subsite_commision_amount += $vv["return_subsite_commision_fee"];
                }
            }
            /**
            $v["return_ids"] = $return_ids ;
            $v["return_amount"] = $return_amount ;
            $v["return_commision_amount"] = $return_commision_amount ;
            $v["return_redpacket_amount"] = $return_redpacket_amount ;
            $v["return_subsite_commision_amount"] = $return_subsite_commision_amount ;
             ***/
            if($waitdo == 0){
                // 参与结算 这个订单没有需要处理的退款的东西，此订单可以结算了。
                $v["return_ids"] = $return_ids ;
                $v["return_amount"] = $return_amount ;
                $v["return_commision_amount"] = $return_commision_amount ;
                $v["return_redpacket_amount"] = $return_redpacket_amount ;
                $v["return_subsite_commision_amount"] = $return_subsite_commision_amount ;

                $listorder[$k] = $v;
                $listorderids[] = $order_id ;
            }else{




              continue ;
            }

        }

        //结算订单部分的费用
        $res = [
            'order_ids'    =>  $listorderids,
            'order_amount' => array_sum(array_column($listorder,'order_payment_amount')),
            'shipping_amount' => array_sum(array_column($listorder,'order_shipping_fee')),
            'commission_amount' => array_sum(array_column($listorder,'order_commission_fee')),
            'redpacket_amount' => array_sum(array_column($listorder,'order_redpacket_price')),
            'subsite_commission_amount' => array_sum(array_column($listorder,'subsite_order_commission_fee')),
            'return_amount' => array_sum(array_column($listorder,'return_amount')),
            'return_commision_amount' => array_sum(array_column($listorder,'return_commision_amount')),
            'return_redpacket_amount' => array_sum(array_column($listorder,'return_redpacket_amount')),
            'return_subsite_commision_amount' => array_sum(array_column($listorder,'return_subsite_commision_amount')),
            'return_ids' => $return_ids,
        ];
        return $res;

    }

    /**
     * @return array
     * 卖家订单状态
     */
    public static  function getStoreOrderStatusList(){
        $res = [];
        $res["2010"] = "待付款";
        $res["2011"] = "待订单审核";
        $res["2013"] = "待财务审核";
        $res["2020"] = "待配货/待出库审核";
        $res["2030"] = "待发货";
        $res["2040"] = "已发货/待收货确认";
        $res["2060"] = "已完成";
        $res["2070"] = "已取消/已作废";
        return $res;
    }



}

