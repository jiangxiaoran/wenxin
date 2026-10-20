<?php if (!defined('ROOT_PATH')){exit('No Permission');}
/**
 * @author
 */
class WY_WYOrderModel extends Zero_Model
{
    public $_cacheName       = 'wy';
    public $_tableName       = 'wy_order_base';
    public $_tablePrimaryKey = 'wy_order_id';
    public $_useCache        = false;


    public $fieldType = array();
    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'wy_order_base_cond' => array(
            'wy_order_id' => null,
            'order_id' => null,
            'wy_order_state_id' => null,
            'order_is_shipped' => null,
            'order_is_received' => null,
            'order_return_state_id' => null,
            'status' => null,
            'is_pre' => null,
        )
    );

    public $_validateRules = array();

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

    /**
     * 读取分页列表
     *
     * @param  array $column_row where查询条件
     * @param  array $sort 排序条件order by
     * @param  int $page 当前页码
     * @param  int $rows 每页显示记录数
     * @return array $data 返回的查询内容
     * @access public
     */
    public function getLists($column_row = array(), $sort = array(), $page = 1, $rows = 500)
    {
        //修改值 $column_row
        $data = $this->lists($column_row, $sort, $page, $rows);

        return $data;
    }

    //===================================商品交易 START ==============================================
	//为了减少与商城系统的耦合，所有订单信息通过商城订单号获取


	/**
     * 订单预占接口（yicai.channel.order.pre.create）
     * 功能描述：支持预占模式的渠道，发起订单预占（只预占库存，但易采不执行实际发货），
     * 下单金额只支持小数点后两位，与订单直接下单接口必选其一 使用场景：预占模式，用户预占下单
	 */
	public function orderPreCreate($order_id,$submit_state = 0)
	{
		$orderBaseModel  =  Order_BaseModel::getInstance();
		$orderItemModel  =  Order_ItemModel::getInstance();
		$orderDeliverAddressModel  =  Order_DeliveryAddressModel::getInstance();

		//获取订单信息
		$order_base      = $orderBaseModel->getOne($order_id);

		//获取订单中的商品goods_id
		$cond_row 				        = array();
		$cond_row['order_id'] 	        = $order_id;
		$cond_row['goods_source_id'] 	= 1;
		$wy_order_item_rows 		    = $orderItemModel->find($cond_row);

        //不存在网易的订单
        if(empty($wy_order_item_rows)){
            return true;
        }

        $wy_order_item_reflect          = array();

		//构造网易商品数量参数
		$sku = array();
		$k   = 0;
		foreach($wy_order_item_rows as $key=>$val)
		{
            $sku[$k]['skuId']               = $val['external_sku_id'];              //SKU ID
            $sku[$k]['name']                = $val['item_name'];                    //商品名称
            $sku[$k]['count']               = $val['order_item_quantity'];          //商品数量
            $sku[$k]['originPrice']         = $val['item_unit_price'];              //商品单价
            $sku[$k]['subtotalPrice']       = $val['order_item_amount'];            //金额小计  单价*数量-两个优惠等于小计

            $wy_order_item_reflect[$k] = $sku[$k];
            $wy_order_item_reflect[$k]['order_item_id'] = $val['order_item_id'];
            $wy_order_item_reflect[$k]['item_id']       = $val['item_id'];
            $wy_order_item_reflect[$k]['product_id']    = $val['product_id'];

            $k++;
		}

        $order_payment_amount = array_sum(array_column($sku, 'subtotalPrice'));

        $order_deliver_address_row = $orderDeliverAddressModel->getOne($order_id);

        $wy_order_id = $order_id.'-1';

        $wy_order                           = array();
        $wy_order['orderId']                = $wy_order_id;                                   //订单号
        $wy_order['submitTime']             = date('Y-m-d H:i:s',time());          //用户下单时间
        $wy_order['payTime']                = $submit_state == 0?'':date('Y-m-d H:i:s',time());          //用户支付时间
        $wy_order['realPrice']              = $order_payment_amount;        //订单实付金额 包含邮费，减去邮费需要大于0
        $wy_order['expFee']                 = '0';                                      //邮费
        $wy_order['expFeeCompanyPay']       = '0';                                      //邮费企业支付部分
        $wy_order['expFeeThirdPay']         = '0';                                      //邮费个人支付部分
        $wy_order['receiverName']           = $order_deliver_address_row['da_name'];     //收件人姓名
        $wy_order['receiverMobile']         = $order_deliver_address_row['da_mobile'];   //收件人手机
        $wy_order['receiverProvinceName']   = $order_deliver_address_row['da_province'];    //收件人省名称
        $wy_order['receiverCityName']       = $order_deliver_address_row['da_city'];        //收件人市名称
        $wy_order['receiverDistrictName']   = $order_deliver_address_row['da_county'];      //收件人区名称
        $wy_order['receiverAddressDetail']  = $order_deliver_address_row['da_address'];     //收件人详细地址
        $wy_order['orderItems']              = array_values($sku);                          //订单SKU

        /*系统参数*/
        if($submit_state == 0)
        {
            //预占下单
            $method = 'yicai.channel.order.pre.create';
        }
        else{
            //直接下单
            $method = 'yicai.channel.order.direct.create';
        }

        $post_param		                        = WY_WY::createPubParameter($method);
        /*业务参数*/
        $post_param['orderInfo']                = json_encode($wy_order);
        $post_param['sign']                     = WY_WY::getSign($post_param);
        $init_rs_order                          = get_url(WY_WY::$router_url.$method,$post_param);

        Zero_Log::log(var_export($init_rs_order,true), "orderPreCreate".date('Ymd'), 'INFO');

        if($init_rs_order['code'] == 200)
		{
			$result = $init_rs_order['result'];

            /*
             * {
                "code": 200,
                "result": {
                    "promiseSuccess": true,
                    "failHandleStrategy": null,
                    "orderId": "1726294503492",
                    "orderException": null,
                    "failInfo": null,
                    "checkSuccess": true,
                    "subFailInfos": null,
                    "channelId": 6911412
                }
            }
             *
             *
             */

			$wy_order_status = 1;

		}
		else
		{
			/*=============下单失败，记录接口返回的失败原因==============*/
            $wy_order_status = 0;
		}

        $flag = $this->addOrder($order_id,$wy_order,$wy_order_item_reflect,$init_rs_order);

		return $wy_order_status;
	}


    public function confirmWyOrder($order_id){
        $wy_order_base = $this->findOne(['order_id' => $order_id]);

        $flag = true;

        if($wy_order_base){
            $flag = $this->orderPreConfirm($wy_order_base['wy_order_id']);
        }

        return $flag;
    }

    /*
     * 订单预占确认接口（yicai.channel.order.pre.confirm）
     * 功能描述：渠道确认订单预占有效，易采可以进行发货，与订单直接下单接口必选其一 使用场景：渠道确认订单预占有效后，通知易采可以进行发货
    */
	public function orderPreConfirm($wy_order_id)
	{
        /*系统参数*/
        $post_param		            = WY_WY::createPubParameter('yicai.channel.order.pre.confirm');

        /*业务参数*/
        $orderConfirmInfo = array();
        $orderConfirmInfo['orderId']     = $wy_order_id;
        $post_param['orderConfirmInfo']  = json_encode($orderConfirmInfo);  //订单号

        $post_param['sign']         = WY_WY::getSign($post_param);
        $init_rs_order_receive      = get_url(WY_WY::$router_url."yicai.channel.order.pre.confirm",$post_param);

        Zero_Log::log(var_export($init_rs_order_receive,true), "orderPreConfirm".date('Ymd'), 'INFO');

        if($init_rs_order_receive['code'] == 200)
        {
            $result             = $init_rs_order_receive['result'];
            $channelId          = $result['channelId'];//渠道ID
            $orderId            = $result['orderId'];//订单orderID
            $confirmSuccess     = $result['confirmSuccess']?1:0;//预占确认结果 Boolean
            $failInfo           = $result['failInfo'];//失败原因  库存不在

            $this->edit($orderId,['confirmSuccess'=>$confirmSuccess,'confirm_failInfo'=>$failInfo,'confirm_time'=>get_datetime()]);

            $flag = true;
        }
        else
        {
            $flag = false;
        }

        return $flag;
	}

    public function cancelWyOrder($orderId){
        $wy_order_base = $this->findOne(['order_id' => $orderId]);

        if($wy_order_base){
            $this->orderCancel($wy_order_base['wy_order_id']);
        }
    }

	/**
     * 订单整单取消接口（yicai.channel.order.cancel）
     * 功能描述：订单发货前，用户申请取消订单时，渠道把取消操作推给易采。 注意：接入订单取消接口的渠道，
     * 都需要接入订单取消结果回调（yicai.order.cancel.callback）。
     * 使用场景：订单发货前，用户申请整单取消订单时，渠道把取消操作推给易采。
	 */
	public function orderCancel($orderId)
	{
	    $data = array();
        /*系统参数*/
        $post_param		            = WY_WY::createPubParameter('yicai.channel.order.cancel');

        /*业务参数*/
        $orderCancelParam = array();
        $orderCancelParam['orderId']        = $orderId;
        $post_param['orderCancelParam']     = json_encode($orderCancelParam);
        $post_param['sign']                 = WY_WY::getSign($post_param);
        $init_rs_order_cancel               = get_url(WY_WY::$router_url.'yicai.channel.order.cancel',$post_param);

        Zero_Log::log(var_export($init_rs_order_cancel,true), "orderCancel".date('Ymd'), 'INFO');


        if($init_rs_order_cancel['code'] == 200)
		{
			$result         = $init_rs_order_cancel['result'];
			$orderId        = $result['orderId'];
			$channelId      = $result['channelId'];
			$cancelStatus   = $result['cancelStatus'];//取消状态 0-取消失败,1-取消成功, 2-取消待确认
			$rejectReason   = $result['rejectReason'];//取消失败原因

            if($cancelStatus == 1){
                $data['flag'] = true;
                $data['msg'] = '';
            }else{
                $data['flag'] = false;
                $data['msg'] = $rejectReason;
            }
        }else{
            $data['flag'] = false;
            $data['msg'] = $init_rs_order_cancel['msg'];
        }

        return $data;
	}

    /**
     * 订单部分取消接口（yicai.channel.order.partcancel）
     * 功能描述：订单发货前，用户申请订单的单个sku取消，渠道把取消订单单个sku的操作推给易采。
     * 注意：接入订单部分取消接口的渠道，都需要接入订单部分取消审核结果回调（yicai.order.partcancel.callback）
     * 使用场景：订单发货前，用户申请取消订单中单个sku时，渠道把部分取消操作推给易采
 */
    public function partcancel($orderId,$skuId)
    {
        $data = array();
        /*系统参数*/
        $post_param		            = WY_WY::createPubParameter('yicai.channel.order.partcancel');

        /*业务参数*/
        $orderPartCancelParam = array();
        $orderPartCancelParam['channelOrderId']    = $orderId;
        $orderPartCancelParam['skuId']             = $skuId;

        $post_param['orderPartCancelParam']         = json_encode($orderPartCancelParam);
        $post_param['sign']                         = WY_WY::getSign($post_param);
        $init_rs_order_cancel                       = get_url(WY_WY::$router_url.'yicai.channel.order.partcancel',$post_param);

        Zero_Log::log(var_export($init_rs_order_cancel,true), "partcancel".date('Ymd'), 'INFO');


        if($init_rs_order_cancel['code'] == 200)
        {
            $result = $init_rs_order_cancel['result'];
            $channelOrderId = $result['channelOrderId'];//渠道订单号
            $skuId          = $result['skuId'];//渠道订单号
            $cancelStatus   = $result['cancelStatus'];//取消状态 0-取消失败,1-取消成功, 2-取消待确认
            $rejectReason   = $result['rejectReason'];//取消失败原因


            $data['data']['channelOrderId'] = $channelOrderId;
            $data['data']['skuId']          = $skuId;
            $data['data']['cancelStatus']   = $cancelStatus;
            $data['data']['rejectReason']   = $rejectReason;

            $data['flag'] = 1;
            $data['msg']  = $rejectReason;

        }else{
            $data['data'] = array();
            $data['flag'] = 0;
            $data['msg']  = $init_rs_order_cancel['msg'];
        }

        $data['type'] = 1;
        return $data;
    }

    /**
     * 3.订单确认收货接口（yicai.channel.order.delivery.confirm）
     * 用户确认收货后，渠道把确认收货信息推给严选
     * $orderId 订单号
     * $packageId 包裹号
     */
    public function orderDeliveryConfirm($orderId,$trackNum)
    {
        /*系统参数*/
        $post_param		            = WY_WY::createPubParameter('yicai.channel.order.delivery.confirm');

        /*业务参数*/
        $deliveryConfirmInfo['orderId']         = $orderId; //订单号
        $deliveryConfirmInfo['trackNum']        = $trackNum; //物流单号
        $deliveryConfirmInfo['confirmTime']     = get_datetime(); //签收时间
        $post_param['deliveryConfirmInfo']      = json_encode($deliveryConfirmInfo);

        $post_param['sign']         = WY_WY::getSign($post_param);
        $init_rs_order_receive      = get_url(WY_WY::$router_url."yicai.channel.order.delivery.confirm",$post_param);

        if($init_rs_order_receive['code'] == 200)
        {
            $flag = true;
        }
        else
        {
            $flag = false;
        }

        return $flag;
    }

    //===================================商品交易 END ==============================================


    //===================================订单信息查询 START =========================================
	/**
	 * 查询订单详情接口（yicai.channel.order.get）
     * 功能描述：易采订单生成后，可通过该接口获取订单的详细信息 使用场景：当渠道侧需要查询订单详细信息时进行调用
	 */
	public function getOrderInfo($orderId)
	{
        /*系统参数*/
        $post_param		            = WY_WY::createPubParameter('yicai.channel.order.get');

        /*业务参数*/
        $post_param['orderId']      = $orderId;                             //订单号

        $post_param['sign']         = WY_WY::getSign($post_param);
        $init_rs_order_info         = get_url(WY_WY::$router_url.'yicai.channel.order.get',$post_param);


        if($init_rs_order_info['code'] == 200)
        {
            $result = $init_rs_order_info['result'];
        }
        else
        {
            $result = array();
        }

        return $result;
	}



	 /**
	  * 2.查询订单物流轨迹接口（yicai.order.express.query）
	  */
	public function getOrderTrack($orderId,$trackNum,$expressCode)
	{
        /*系统参数*/
        $post_param = WY_WY::createPubParameter('yicai.order.express.query');

        /*业务参数*/
        $post_param['channelOrderId']   = $orderId;         //渠道订单号
        $post_param['trackNum']         = $trackNum;        //物流单号
        $post_param['expressCode']      = $expressCode;     //物流公司编码


        $post_param['sign']         = WY_WY::getSign($post_param);
        $init_rs_order_express      = get_url(WY_WY::$router_url.'yicai.order.express.query',$post_param);

        Zero_Log::log(var_export($init_rs_order_express,true), "getOrderTrack".date('Ymd'), 'INFO');

        if($init_rs_order_express['code'] == 200)
        {
            $result = $init_rs_order_express['result'];

            $expressCompany = $result['expressCompany'];//物流公司
            $deliveryType   = $result['deliveryType'];//物流类型 物流类型，快递: express，约车物流: logistic
            $number         = $result['number'];//快递运单号
            $trackNodeList  = $result['trackNodeList'];//物流节点列表

        }
        else
        {
            $result = array();
        }

        return $result;

	}




	/************************同步网易订单、商品信息到平台**************************/
    /*
     * $order_id 平台主订单号
     * $wy_order_id 网易子订单号，针对拆单的情况
     *
     */
	private function addOrder($order_id,$wy_order,$wy_order_item,$result)
	{
		$rs_row = array();

		$WYOrderSkuModel   = WY_WYOrderSkuModel::getInstance();

		$field_row_wy_order_base = array();
		$field_row_wy_order_base['wy_order_id']     = $wy_order['orderId'];//网易订单号
		$field_row_wy_order_base['order_id'] 		= $order_id;
		$field_row_wy_order_base['orderPrice'] 		= $wy_order['realPrice'];
		$field_row_wy_order_base['wy_order_state_id'] = 10;
		$field_row_wy_order_base['api_result'] 		= $result;
		$field_row_wy_order_base['checkSuccess']    = $result['checkSuccess'];
        $field_row_wy_order_base['status']          = ($result['code'] == 200)?1:0;
		$field_row_wy_order_base['create_time'] 	= get_datetime();
		$field_row_wy_order_base['update_time'] 	= get_datetime();
		$flag = $this->add($field_row_wy_order_base,true);
		check_rs($flag,$rs_row);

		foreach($wy_order_item as $k=>$v)
		{
			$field_row_wy_order_goods = array();
			$field_row_wy_order_goods['order_id'] 		= $order_id;
			$field_row_wy_order_goods['wy_order_id']    = $wy_order['orderId'];
			$field_row_wy_order_goods['skuId'] 			= $v['skuId'];
			$field_row_wy_order_goods['name'] 			= $v['name'];
			$field_row_wy_order_goods['count'] 			= $v['count'];
			$field_row_wy_order_goods['originPrice'] 	= $v['originPrice'];
			$field_row_wy_order_goods['subtotalPrice'] 	= $v['subtotalPrice'];
			$field_row_wy_order_goods['order_item_id'] 	= $v['order_item_id'];
			$field_row_wy_order_goods['item_id'] 	    = $v['item_id'];
			$field_row_wy_order_goods['product_id'] 	= $v['product_id'];
			$field_row_wy_order_goods['create_time'] 	= get_datetime();
			$field_row_wy_order_goods['update_time'] 	= get_datetime();
			$flag = $WYOrderSkuModel->add($field_row_wy_order_goods,true);
			check_rs($flag,$rs_row);
		}

		return is_ok($rs_row);
	}


    /*
     *
     * 易采物流公司查询接口（yicai.channel.express.code）
     * 功能描述：渠道查询易采标准物流公司编码、名称查询， 使用场景：用于展示物流单号、获取物流轨迹时映射
    */
    public function express(){
        /*系统参数*/
        $post_param = WY_WY::createPubParameter('yicai.channel.express.code');

        /*业务参数*/

        $post_param['sign']         = WY_WY::getSign($post_param);
        $init_rs_order_express      = get_url(WY_WY::$router_url.'yicai.channel.express.code',$post_param);

        Zero_Log::log(var_export($init_rs_order_express,true), "express".date('Ymd'), 'INFO');

        $data = array();
        if($init_rs_order_express['code'] == 200)
        {
            $result = $init_rs_order_express['result'];

            if(!empty($result)){
                $i = 0;
                foreach($result as $k=>$v){
                    $code   = $v['code'];//承运商编码
                    $name   = $v['name'];//承运商名称

                    $data[$i]['code'] = $code;
                    $data[$i]['name'] = $name;

                    $i++;
                }

                if($data){
                    $data = array_values($data);

                    WY_ExpressModel::getInstance()->save($data);
                }
            }

            $flag = true;

        }
        else
        {
            $result = array();
        }

        return true;
    }


    /*
     * 网易发货信息统一处理
     * */
    public function doShipping($orderId,$expressDetailInfosList){
        $wy_order = $this->getOne($orderId);
        if(empty($wy_order)){
            return true;
        }

        $shop_order_id = $wy_order['order_id'];

        // ======================
        // 1. 读取订单SKU
        // ======================
        $wy_order_sku_rows = WY_WYOrderSkuModel::getInstance()->find(['wy_order_id' => $orderId]);
        $sku_map = array_column($wy_order_sku_rows, null, 'skuId');

        // ======================
        // 2. 执行所有SKU发货（核心：动态判断单个SKU是否发满）
        // ======================
        foreach($expressDetailInfosList as $key => $value){
            $expressCompany     = isset($value['expressCompany']) ? $value['expressCompany'] : '';
            $expressCode        = isset($value['expressCode']) ? $value['expressCode'] : '';
            $expressNo          = isset($value['expressNo']) ? $value['expressNo'] : '';
            $skus               = isset($value['skus']) ? $value['skus'] : array();


            $express_row = Base_ExpressModel::getInstance()->findOne(array('express_code'=>$expressCode));
            $express_id = $express_row['express_id'];

            //写入发货记录
            $order_logistics_field = array();
            $order_logistics_field['order_id']              = $shop_order_id;
            $order_logistics_field['order_tracking_number'] = $expressNo;
            $order_logistics_field['logistics_name']        = $expressCompany;
            $order_logistics_field['express_id']            = $express_id;
            $order_logistics_field['logistics_time']        = get_datetime();
            $order_logistics_field['logistics_enable']      = 1;
            $add_flag = Order_LogisticsModel::getInstance()->add($order_logistics_field);


            foreach($skus as $k => $v){
                $skuId  = isset($v['skuId']) ? trim($v['skuId']) : '';
                $count  = isset($v['count']) ? intval($v['count']) : 0;

                if($skuId === '' || $count <= 0 || !isset($sku_map[$skuId])){
                    continue;
                }

                // 当前SKU信息
                $sku                = $sku_map[$skuId];
                $buy_num            = intval($sku['count']);            // 购买总数
                $already_shipped    = intval($sku['sku_delivery_num']); // 已发货数量
                $new_shipping_num   = $already_shipped + $count;       // 新的发货数量

                // ======================
                // 【关键】动态判断 SKU 发货状态（不是写死！）
                // ======================
                if($new_shipping_num >= $buy_num){
                    $sku_is_shipped = 3031; // 发满 → 已发货
                }else{
                    $sku_is_shipped = 3032; // 没发满 → 部分发货
                }

                // 同步内存（用于后面判断订单是否全部发货）
                $sku_map[$skuId]['sku_delivery_num'] = $new_shipping_num;
                $sku_map[$skuId]['sku_is_shipped']   = $sku_is_shipped;

                // ======================
                // 更新SKU数据表（完全匹配你的字段）
                // ======================
                $sku_update = [
                    'expressCompany'    => $expressCompany,
                    'expressCode'       => $expressCode,
                    'expressNo'         => $expressNo,
                    'sku_delivery_num'  => $new_shipping_num,
                    'sku_is_shipped'    => $sku_is_shipped, // 这里是动态值！
                    'update_time'       => get_datetime()
                ];

                WY_WYOrderSkuModel::getInstance()->editCond(
                    ['wy_order_id' => $orderId, 'skuId' => $skuId],
                    $sku_update
                );
            }
        }

        // ======================
        // 3. 判断整个订单是否【全部发货完成】
        // ======================
        $is_all_shipped = true;
        foreach ($sku_map as $sku) {
            $buy_num  = intval($sku['count']);
            $send_num = intval($sku['sku_delivery_num']);

            if ($send_num < $buy_num) {
                $is_all_shipped = false;
                break;
            }
        }

        // ======================
        // 4. 最后一步：更新订单主表（最正确位置）
        // ======================
        $field_row = [
            'update_time' => get_datetime()
        ];

        $order_base_field = array();
        if($is_all_shipped){
            $field_row['wy_order_state_id'] = 40;     // 全部发货
            $field_row['order_is_shipped']  = 3031;   // 已发货
        }else{
            $field_row['wy_order_state_id'] = 30;     // 部分发货
            $field_row['order_is_shipped']  = 3032;   // 部分发货
        }

        $this->edit($orderId, $field_row);

        //更新order_base表的发货状态，如何处理？
        if($is_all_shipped){
            $flag = Order_BaseModel::getInstance()->editNextState($shop_order_id,StateCode::ORDER_STATE_WAIT_SHIPPING);
        }

        return true;
    }






}