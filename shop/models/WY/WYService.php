<?php if (!defined('ROOT_PATH')){exit('No Permission');}
/**
 * @author
 */
class WY_WYService extends WY_WY
{

	/**
	 * Constructor
	 * @access public
	 */
	public function __construct( )
	{

	}


    /************************************售后服务请求************************************/
	/**
     * 1.渠道发起售后服务请求(yanxuan.order.refund.apply)
     * 功能描述
     * 渠道发起售后服务请求，现只支持退货申请
     * 买家发起退货申请后调用
	 */
	public function applyRefund($order_return_id)
    {
        $orderReturnModel = new Order_ReturnModel();
        $condition_return = array();
        $condition_return['order_return_id'] = $order_return_id;
        $condition_return['return_state']    = 1; //买家发起退货申请
        $return_row = $orderReturnModel->getOneByWhere($condition_return);

        if(empty($return_row))
        {
            return false;
        }
        else
        {
            $orderGoodsModel = new Order_GoodsModel();

            /*获取退货商品所在的订单信息*/
            $orderBaseModel = new Order_BaseModel();
            $condition_order = array();
            $condition_order['order_id'] = $return_row['order_number'];
            $order_base     = $orderBaseModel->getOneByWhere($condition_order);

            //退款，直接取消订单，该笔订单中的所有商品都不需要发货
            if($return_row['return_type'] == 1)     //退款
            {
                $cond_row = array();
                $cond_row['order_id']            = $order_base['order_id'];
                $cond_row['wy_order_is_deliver'] = 1;
                $deliver_order_goods = $orderGoodsModel->getByWhere($cond_row);
                if($deliver_order_goods)
                {
                    //订单中存在已发货商品，取消订单失败
                    $rs_flag = false;
                    $msg_tip = __('订单中存在已发货商品，暂时不支持退款，若有疑问，请联系平台客服！');
                }
                else
                {
                    $WY_WYOrder = new WY_WYOrder();
                    $flag = $WY_WYOrder->cancelOrder($order_base['order_id']);
                }
            }
            elseif($return_row['return_type'] == 2) //退货
            {
                /*获取退货商品订单商品表记录*/
                $condition_order_goods = array();
                $condition_order_goods['order_goods_id'] = $return_row['order_goods_id'];
                $order_goods_row = $orderGoodsModel->getOneByWhere($condition_order_goods);

                /*系统参数*/
                $post_param	= parent::createPubParameter('yanxuan.order.refund.apply');

                //业务参数
                $applyInfo = array();
                $applyInfo['requestId']                                 = (string)$order_return_id;                 //售后申请Id
                $applyInfo['orderId']                                   = $return_row['order_number'];              //订单号
                $applyInfo['applyUser']['name']                         = $order_base['order_receiver_name'];       //退货联系人，用系统中订单收货人姓名
                $applyInfo['applyUser']['mobile']                       = $order_base['order_receiver_contact'];    //退货联系人电话
                $applyInfo['applySku']['packageId']                     = $order_goods_row['packageId'];            //sku发货时得到的包裹号
                $applyInfo['applySku']['skuId']                         = $order_goods_row['third_sku_id'];         //申请售后的skuId
                $applyInfo['applySku']['count']                         = intval($return_row['order_goods_num']);   //申请售后的sku数量
                $applyInfo['applySku']['applySkuReason']['reason']      = $return_row['return_reason']?$return_row['return_reason']:'不想要了';   //退换货原因
                $applyInfo['applySku']['applySkuReason']['reasonDesc']  = $return_row['return_message']?$return_row['return_message']:'不想要了'; //退换货详细原因
                $applyInfo['applySku']['originalPrice']                 = $order_goods_row['goods_price'];                                       //sku单价
                $applyInfo['applySku']['subtotalPrice']                 = $order_goods_row['goods_price']*$order_goods_row['order_goods_num'];   //实付金额小计

                $post_param['applyInfo']    = json_encode($applyInfo);
                $post_param['sign']         = parent::getSign($post_param);

                $init_rs                    = get_url(parent::$router_url,$post_param);

                //print_r($init_rs);die;

                if($init_rs['code'] == 200)
                {
                    $result = $init_rs['result'];

                    $applyId = $result['applyId'];
                    $field_row = array();
                    $field_row['applyId'] = $applyId;
                    $orderReturnModel->editReturn($order_return_id,$field_row);
                }
                else
                {
                    //记录接口返回的失败信息
                    $msg = $init_rs['msg'];
                }
            }


        }
    }


    /**
    * 2.渠道取消售后服务请求(yanxuan.order.refund.cancel)
    * 功能描述
    * 取消售后服务请求
     * applyId int 售后申请id
     **/
    public function cancelRefund($applyId)
    {
        /*系统参数*/
        $post_param		    = parent::createPubParameter('yanxuan.order.refund.cancel');

        $post_param['applyId']    = (string)$applyId;
        $post_param['sign']       = parent::getSign($post_param);
        $init_rs                  = get_url(parent::$router_url,$post_param);
        //print_r(json_encode($post_param));die;
        //print_r($init_rs);die;

        if($init_rs['code'] == 200)
        {
            $result = $init_rs['result'];

            if($result == 'true')
            {
                //商城业务处理,修改退货申请记录状态
                $orderReturnModel = new Order_ReturnModel();
                $field_row = array();
            }
        }
        else
        {
            //记录接口返回的失败信息
            $msg = $init_rs['msg'];
        }
    }

    /**
     * 3.渠道绑定售后寄回物流单号(yanxuan.order.refund.offer.express)
     * 功能描述
     * 可覆盖旧的物流单号
     **/
    public function refundOfferExpress($applyId,$trackingCompany,$trackingNum)
    {
        $expressInfo = array();
        $expressInfo[0]['trackingCompany'] = $trackingCompany;   //物流公司
        $expressInfo[0]['trackingNum']     = (string)$trackingNum;       //物流单号

        /*系统参数*/
        $post_param		    = parent::createPubParameter('yanxuan.order.refund.offer.express');

        /*业务参数*/
        $post_param['applyId']      = (string)$applyId;
        $post_param['expressInfo']  = json_encode($expressInfo);
        $post_param['sign']         = parent::getSign($post_param);

        //print_r(json_encode($post_param));die;

        $init_rs                    = get_url(parent::$router_url,$post_param);

        if($init_rs['code'] == 200)
        {
            $result = $init_rs['result'];

            if($result == 'true')  //渠道方绑定的物流信息已经成功推送到严选
            {
                //商城业务处理
                $orderReturnModel = new Order_ReturnModel();
                $field_row = array();
            }
        }
        else
        {
            //记录接口返回的失败信息
            $msg = $init_rs['msg'];
        }

    }


    /**
     * 4.渠道查询售后申请详情(yanxuan.order.refund.detail.get)
     * 功能描述
     * 查询售后申请详情
     **/
    public function GetRefundDetail($applyId)
    {
        /*系统参数*/
        $post_param		        = parent::createPubParameter('yanxuan.order.refund.detail.get');

        /*业务参数*/
        $post_param['applyId']  = $applyId;
        $post_param['sign']     = parent::getSign($post_param);
        $init_rs                = get_url(parent::$router_url,$post_param);


        if($init_rs['code'] == 200)
        {
            $result = $init_rs['result'];

            if($result)
            {
                //商城业务处理

                $applyId         = $result['applyId'];           //申请单Id
                $orderId         = $result['orderId'];           //订单号
                $returnType      = $result['returnType'];        //退货类型            可选，不一定有该项
                $status          = $result['status'];            //申请单状态          可选，不一定有该项
                $denyReason      = $result['denyReason'];        //客服审核不通过原因   可选，不一定有该项
                $createTime      = $result['createTime'];        //创建时间           单位毫秒，可选，不一定有该项
                $updateTime      = $result['updateTime'];        //更新时间           单位毫秒，可选，不一定有该项

                $applySkuList    = $result['applySkuList'];      //申请售后的sku信息  rows
                $expressInfoList = $result['expressInfoList'];   //expressInfoList rows

                $orderReturnModel = new Order_ReturnModel();

                $field_row = array();
            }
        }
        else
        {
            //记录接口返回的失败信息
            $msg = $init_rs['msg'];
        }
    }

}