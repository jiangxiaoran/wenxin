<?php if (!defined('ROOT_PATH')){exit('No Permission');}
/**
 * @author
 */
class WY_ReturnModel extends Zero_Model
{
    public $_cacheName       = 'wy';
    public $_tableName       = 'wy_return';
    public $_tablePrimaryKey = 'id';
    public $_useCache        = false;


    public $fieldType = array();
    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'wy_return_cond' => array(
            'requestId' => null,
            'asApplyId' => null,
            'outApplyId' => null,
            'outOrderId' => null,
            'order_id' => null,
            'ycSkuId' => null,
            'status' => null,
            'is_refuse' => null,
            'is_cancel' => null,
        )
    );

    public $_validateRules = array();

    public $_validateLabels = array();



    /**
	 * Constructor
	 * @access public
	 */
    public function __construct(&$db_id = 'shop_data', &$user = null)
    {
        $this->_useCache = false;
        $this->_tabelPrefix = TABLE_SHOP_DATA_PREFIX;
        parent::__construct($db_id, $user);
    }


    public function addRefund($return_row){
        $data = array();

        $wy_order_base             = WY_WYOrderModel::getInstance()->findOne(['order_id' => $return_row['order_id']]);
        $return_row['wy_order_id'] = $wy_order_base['wy_order_id'];

        $return_item                = Order_ReturnItemModel::getInstance()->findOne(['return_id'=>$return_row['return_id']]);
        $wy_order_sku               = WY_WYOrderSkuModel::getInstance()->findOne(['wy_order_id' => $wy_order_base['wy_order_id'],'skuId'=>$return_item['external_sku_id']]);

        //未发货,走取消订单
        if($wy_order_sku['sku_is_shipped'] == 3030){
            $data = WY_WYOrderModel::getInstance()->partcancel($return_row['wy_order_id'],$return_item['external_sku_id']);
        }else{
            $return_item['skuName']     = $wy_order_sku['name'];
            $return_item['buyCount']    = $wy_order_sku['count'];

            $order_deliver_address  = Order_DeliveryAddressModel::getInstance()->getOne($return_row['order_id']);
            $name   = $order_deliver_address['da_name'];
            $mobile = $order_deliver_address['da_mobile'];
            $return_row['name']   = $name;
            $return_row['mobile'] = $mobile;

            Zero_Log::log(var_export($wy_order_base,true), "wy_order", 'INFO');

            $return_item['skuId']    = $return_item['external_sku_id'];

            $data = $this->applyRefund($return_row,$return_item);
        }

        return $data;
    }

    /************************************售后服务请求************************************/
	/**
     * 1.渠道发起售后服务请求(yicai.channel.aftersale.applyCreate)
     * 功能描述
     * 功能描述：渠道通过该接口创建易采售后单 使用场景：渠道侧创建易采售后单时调用
	 */
	public function applyRefund($return,$return_item)
    {
        $return_data = array();
        /*系统参数*/
        $post_param	= WY_WY::createPubParameter('yicai.channel.aftersale.applyCreate');

        //业务参数
        $applyInfo = array();
        $applyInfo['requestId']                                 = (string)$return['return_id'];               //幂等Id,不能为空
        $applyInfo['outOrderId']                                = $return['wy_order_id'];              //订单号
        $applyInfo['outApplyId']                                = (string)$return['return_id'];;              //外部售后单号
        $applyInfo['applyType']                                 = $return['return_type']==1?'REFUND':'REFUND_AND_RETURN';   //售后类型，REFUND_AND_RETURN（退货退款）、REFUND（仅退款）
        $applyInfo['applyTime']                                 = get_datetime();   //售后申请时间
        $applyInfo['asApplyUserInfo']['name']                   = $return['name'];       //退货人姓名
        $applyInfo['asApplyUserInfo']['phone']                  = $return['mobile'];    //退货人电话

        $applyInfo['skuInfo']['ycSkuId']                        = $return_item['external_sku_id'];     //申请售后的skuId
        $applyInfo['skuInfo']['count']                          = intval($return_item['return_item_num']);   //申请售后的sku数量

        $applyInfo['skuInfo']['applyReason']                    = $return['return_reason']?$return['return_reason']:'不想要了';   //退换货原因
        $applyInfo['skuInfo']['applyReasonDesc']                = $return['return_buyer_message']?$return['return_buyer_message']:'不想要了'; //退换货详细原因
        $applyInfo['skuInfo']['additionFileInfo']['fileUrl']     = '';//附件cdn地址
        $applyInfo['skuInfo']['additionFileInfo']['fileName']     = '';//附件名称


        $applyInfo['skuInfo']['subTotalRefund']                  = $return_item['return_item_subtotal']; //此商品退款小计金额
        $applyInfo['skuInfo']['userRefundAmount']                = $return_item['return_item_subtotal']; //本次售后-此SKU项-应退个人支付金额小计
        $applyInfo['skuInfo']['buRefundAmount']                  = $return_item['return_item_subtotal']; //本次售后-此SKU项-应退企业支付金额小计

        $applyInfo['pickupTag']                                 = 0;   //售后单退货物流寄回方式（0：自行寄回，1：上门取件） 默认只支持自行寄回，若渠道需要支持上门取件请提前与业务协商沟通

        $post_param['asApplyCreateParamsInfo']                  = json_encode($applyInfo);
        $post_param['sign']                                     = WY_WY::getSign($post_param);

        $init_rs                    = get_url(WY_WY::$router_url.'yicai.channel.aftersale.applyCreate',$post_param);

        Zero_Log::log(var_export($init_rs,true), "wy_return_apply", 'INFO');

        //print_r($init_rs);die;

        $field_row = array();
        $field_row['requestId']          = $return['return_id'];
        $field_row['outApplyId']         = $return['return_id'];
        $field_row['outOrderId']         = $return['wy_order_id'];
        $field_row['order_id']           = $return['order_id'];
        $field_row['saleSkuName']        = $return_item['skuName'];
        $field_row['applyType']          = $applyInfo['applyType'];
        $field_row['ycSkuId']            = $return_item['skuId'];
        $field_row['return_count']       = $return_item['return_item_num'];
        $field_row['applyReason']        = $return['return_reason'];
        $field_row['applyReasonDesc']    = $return['return_buyer_message'];
        $field_row['name']               = $return['name'];
        $field_row['phone']              = $return['mobile'];
        $field_row['subTotalRefund']     = $return['return_item_subtotal'];
        $field_row['userRefundAmount']   = $return['return_item_subtotal'];
        $field_row['buRefundAmount']     = $return['buRefundAmount'];
        $field_row['pickupTag']          = 0;

        if($init_rs['code'] == 200)
        {
            $result = $init_rs['result'];

            $asApplyId = $result['asApplyId'];
            $success   = $result['success'];
            if($success){
                $return_data['flag'] = 1;
                $return_data['msg']  = '';

                $field_row['status']         = 1;
                $field_row['api_status']     = 1;
            }else{
                $return_data['flag'] = 0;
                $return_data['msg']  = '渠道发起售后服务请求';

                $field_row['status']         = 0;
                $field_row['api_status']     = 0;
            }

            $field_row['asApplyId']      = $asApplyId;
        }
        else
        {
            //记录接口返回的失败信息
            $msg = $init_rs['msg'];

            $field_row['api_status']     = 0;
            $field_row['err_msg']       = $msg;

            $return_data['flag'] = 0;
            $return_data['msg']  = $msg;
        }

        $field_row['applyTime']   = get_datetime();
        $field_row['create_time'] = get_datetime();
        $field_row['update_time'] = get_datetime();
        $flag = $this->add($field_row);

        $return_data['type'] = 2;

        return $return_data;
    }


    /**
    * 2.渠道取消售后服务请求(yicai.aftersale.cancel.offer)
    * 功能描述
    * 取消售后服务请求
     * applyId int 售后申请id
     **/
    public function cancelRefund($asApplyId,$cancelReason)
    {
        /*系统参数*/
        $post_param		    = WY_WY::createPubParameter('yicai.aftersale.cancel.offer');

        $post_param['asApplyId']        = (string)$asApplyId;//易采售后申请单Id
        $post_param['cancelReason']     = $cancelReason;//	取消原因
        $post_param['sign']             = WY_WY::getSign($post_param);
        $init_rs                        = get_url(WY_WY::$router_url.'yicai.aftersale.cancel.offer',$post_param);


        if($init_rs['code'] == 200)
        {
            $result = $init_rs['result'];

            if($result == true)
            {
                //商城业务处理,修改退货申请记录状态
                $this->editCond(['asApplyId'=>$asApplyId],['return_state_id'=>4]);
            }
        }
        else
        {
            //记录接口返回的失败信息
            $msg = $init_rs['msg'];
        }
    }

    public function expressOffer($return_id, $expressCode,$trackNum){
        $return = $this->findOne(array('outApplyId'=>$return_id));

        $this->returnExpressOffer($return['asApplyId'],$expressCode,$trackNum);
    }

    /**
     * 3.渠道绑定售后寄回物流单号接口（yicai.channel.return.express.offer）
     *
     * 功能描述：渠道通过该接口绑定用户寄回对应的物流信息 使用场景：渠道侧第一次绑定售后寄回物流单号时调用
     **/
    public function returnExpressOffer($asApplyId, $expressCode,$trackNum)
    {
        $returnExpressInfo              = array();
        $returnExpressInfo['asApplyId'] = $asApplyId;

        $expressInfoList = array();             //逆向物流信息
        $expressInfoList[0]['sendBackWay']      = 1;   //退货物流寄回方式，1.自行寄回、2.上门取件
        $expressInfoList[0]['expressCode']      = $expressCode;   //物流公司编码
        $expressInfoList[0]['trackingNum']      = (string)$trackNum;       //物流单号
        $returnExpressInfo['expressInfoList']   = $expressInfoList;


        /*系统参数*/
        $post_param     = WY_WY::createPubParameter('yicai.channel.return.express.offer');

        /*业务参数*/
        $post_param['returnExpressInfo']  = json_encode($returnExpressInfo);
        $post_param['sign']               = WY_WY::getSign($post_param);


        $init_rs  = get_url(WY_WY::$router_url.'yicai.channel.return.express.offer',$post_param);

        if($init_rs['code'] == 200)
        {
            $result = $init_rs['result'];

            //渠道方绑定的物流信息已经成功推送到严选
            if($result == true)
            {
                //商城业务处理
                //物流信息已推送，发货
                $this->editCond(['asApplyId'=>$asApplyId],['is_shipped'=>1]);
            }
        }
        else
        {
            //记录接口返回的失败信息
            $msg = $init_rs['msg'];
        }

        return true;

    }



    /**
     * 4.渠道售后单列表查询接口（yicai.aftersale.page.list）
     * 功能描述
     * 功能描述：查询易采中渠道售后单列表 使用场景：渠道需要校准与易采售后单是否保持同步或售后直接在易采侧创建，渠道侧需要进行拉取
     * 公共请求参数
     * "result": [
     * {
     * "asApplyId": 129448,      易采内部售后订单ID
     * "channelOrderId": "S250622520660-1",  渠道订单ID
     * "channelAsApplyId": "1750903644037904577",  渠道售后单ID
     * "applyType": 1, 售后单类型，1-退货退款；2-仅退款
     * "saleSkuId": "6000024092", 发起售后的易采销售skuId
     * "saleSkuName": "农夫山泉-长白雪1*24*535mL【规格:535mL*24】",   发起售后的易采销售sku名称
     * "count": 1,   申请售后的sku数量
     * "status": 1,   售后单状态
     * "applyTime": 1750903644000,  售后申请时间，毫秒时间戳
     * "updateTime": 1750903644414 售后单状态更新时间，毫秒时间戳
     * }]
     **/
    public function returnList($column_row)
    {
        /*系统参数*/
        $post_param		        = WY_WY::createPubParameter('yicai.aftersale.page.list');

        /*业务参数*/
        $listQueryParam = array();
        //渠道订单id
        if($column_row['channelOrderId']){
            $listQueryParam['channelOrderId'] = $column_row['channelOrderId'];
        }
        //渠道售后单id
        if($column_row['channelAsApplyId']){
            $listQueryParam['channelAsApplyId'] = $column_row['channelAsApplyId'];
        }
        //	售后单涉及的易采销售skuId
        if($column_row['saleSkuId']){
            $listQueryParam['saleSkuId'] = $column_row['saleSkuId'];
        }
        //售后单状态  1-待易采客服审核；2-待退回；3-收货待审核；4-已完成；5-已关闭
        if($column_row['status']){
            $listQueryParam['status'] = $column_row['status'];
        }
        //售后申请时间范围开始，毫秒时间戳 1704038400000
        if($column_row['applyTimeStart']){
            $listQueryParam['applyTimeStart'] = $column_row['applyTimeStart'];
        }
        //售后申请时间范围结束，毫秒时间戳 1735574400000
        if($column_row['applyTimeEnd']){
            $listQueryParam['applyTimeEnd'] = $column_row['applyTimeEnd'];
        }
        //售后单类型   1-退货退款；2-仅退款
        if($column_row['applyType']){
            $listQueryParam['applyType'] = $column_row['applyType'];
        }
        //页码 从1开始
        if($column_row['page']){
            $listQueryParam['page'] = $column_row['page'];
        }
        //分页大小
        if($column_row['pageSize']){
            $listQueryParam['pageSize'] = $column_row['pageSize'];
        }
        //售后单更新时间范围开始，毫秒时间戳
        if($column_row['updateTimeStart']){
            $listQueryParam['updateTimeStart'] = $column_row['updateTimeStart'];
        }
        //售后单更新时间范围结束，毫秒时间戳
        if($column_row['updateTimeEnd']){
            $listQueryParam['updateTimeEnd'] = $column_row['updateTimeEnd'];
        }


        $post_param['listQueryParam']  = json_encode($listQueryParam);
        $post_param['sign']     = WY_WY::getSign($post_param);
        $init_rs                = get_url(WY_WY::$router_url.'yicai.aftersale.page.list',$post_param);

        $data = array();
        $data['items'] = array();
        $data['page'] = $listQueryParam['page'];
        $data['rows'] = $listQueryParam['pageSize'];

        if($init_rs['code'] == 200)
        {
            $result = $init_rs['result'];

            if($result)
            {
                $pagination = $result['pagination'];//分页信息
                $page      = $pagination['page'];//当前页
                $pageSize  = $pagination['pageSize'];
                $total     = $pagination['total'];
                $totalPage = $pagination['totalPage'];
                $items     = $result['result'];

                $data['items'] = $result;
            }
        }
        else
        {
            //记录接口返回的失败信息
            $msg = $init_rs['msg'];
        }

        return $data;
    }


    /**
     * 4.渠道查询售后申请详情接口（yicai.aftersale.detail）
     * 功能描述
     * 查询售后申请详情
     **/
    public function returnDetail($asApplyId)
    {
        /*系统参数*/
        $post_param		        = WY_WY::createPubParameter('yicai.aftersale.detail');

        /*业务参数*/
        $post_param['asApplyId']  = $asApplyId;
        $post_param['sign']     = WY_WY::getSign($post_param);
        $init_rs                = get_url(WY_WY::$router_url.'yicai.aftersale.detail',$post_param);


        if($init_rs['code'] == 200)
        {
            $result = $init_rs['result'];

            if($result)
            {
                //商城业务处理

                $applyType	     = $result['applyType'];         //售后单类型 1.退货退款、2. 仅退款
                $status	         = $result['status'];            //售后单状态 1-待一审(待易采客服审核) 2-待退回 3-收货待审核 4-已完成 5-已关闭
                $applyId         = $result['applyId'];           //渠道售后单ID
                $orderId         = $result['orderId'];           //订单号
                $saleSkuId       = $result['saleSkuId'];         //销售skuId
                $saleSkuName       = $result['saleSkuName'];     //销售名称
                $boughtCount       = $result['boughtCount'];     //购买数量
                $applyCount       = $result['applyCount'];     //申请数量
                $applyPrice       = $result['applyPrice'];     //申请金额
                $settleRefundPrice       = $result['settleRefundPrice'];     //结算退款金额
                $fastRefundStatus       = $result['fastRefundStatus'];     //极速退款状态 -1-非极速退款 0-极速退款未退款 1-极速退款已退款
                $applyReason        = $result['applyReason'];        //申请原因
                $applyDescription   = $result['applyDescription'];        //申请说明
                $tagList            = $result['tagList'];        //标签列表，字符串数组
                $applyFileList            = $result['applyFileList'];       //申请附件列表 array   fileName  fileUrl

                $firstAuditInfoDTO    = $result['firstAuditInfoDTO'];      //一审信息 array
                $secondAuditInfoDTO    = $result['secondAuditInfoDTO'];      //二审信息 obj
                $returnAddressDTO    = $result['returnAddressDTO'];      //退货地址信息 obj
                $reverseLogisticsList    = $result['reverseLogisticsList'];      //逆向物流信息 list

                $data['flag'] = true;
                $data['data'] = $result;
                $data['msg'] = '';
            }
            else
            {
                $data['flag'] = true;
                $data['data'] = [];
                $data['msg'] = $init_rs['msg'];
            }
        }
        else
        {
            $msg = $init_rs['msg'];
            $data['flag'] = true;
            $data['data'] = [];
            $data['msg'] = $msg;
        }

        return $data;
    }



    /**
     * 查询可发起售后的商品列表（yicai.aftersale.canApply.query）
     * 功能描述
     * 查询售后申请详情
     * {
          "code": 200,
          "result": {
                "canApplySkuInfoList": [
                    {
                        "skuId": "1000018", 销售skuId
                        "buyCount": 2,  订单下单数目
                        "canApplyCount": 1,  //可申请售后数目
                        "canNotApplySkuInfoList": [
                            {
                                "skuId": "1000018",
                                "count": 1,
                                "canNotApplyReason": {
                                    "code": 2,
                                    "desc": "未发货"
                                }
                            }
                        ]
                    },
                    {
                        "skuId": "1000037",
                        "buyCount": 1,
                        "canApplyCount": 0,
                        "canNotApplySkuInfoList": [
                            {
                                "skuId": "1000037",
                                "count": 1,
                                "canNotApplyReason": {
                                    "code": 3,
                                    "desc": "已售后"
                                }
                            }
                        ]
                    }
                ],
               "orderStatusCantNotApply": false
         * }
     * }
     **/
    public function canReturnSkuQuery($ycOrderId)
    {
        /*系统参数*/
        $post_param		        = WY_WY::createPubParameter('yicai.aftersale.canApply.query');

        /*业务参数*/
        $post_param['ycOrderId']  = $ycOrderId; //易采订单Id，订单详情查询接口对应的yicaiOmsId字段
        $post_param['sign']     = WY_WY::getSign($post_param);
        $init_rs                = get_url(WY_WY::$router_url.'yicai.aftersale.canApply.query',$post_param);


        if($init_rs['code'] == 200)
        {
            $result = $init_rs['result'];

            if($result)
            {
                $data['flag'] = true;
                $data['data'] = $result;
                $data['msg'] = '';
            }
            else
            {
                $data['flag'] = true;
                $data['data'] = [];
                $data['msg'] = $init_rs['msg'];
            }
        }
        else
        {
            $msg = $init_rs['msg'];
            $data['flag'] = true;
            $data['data']  = [];
            $data['msg']   = $msg;
        }

        return $data;

    }




}