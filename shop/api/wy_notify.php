<?php
/* 
 *网易严选接收推送
 */
require_once '../configs/config.ini.php';

//$RequestData = urldecode($_REQUEST['RequestData']);
$RequestData = $_REQUEST;
$RequestData = array_diff_key($RequestData, array_flip(['ctl', 'met', 'typ']));

// error_log(var_export($_REQUEST,true),3,__FILE__.'.log');

//验证签名
$method     = $RequestData['method'];
$sign       = $RequestData['sign'];
$appKey     = $RequestData['appKey'];
$timestamp  = $RequestData['timestamp'];

// 库存校准回调体量大、频次高：不落 shop_wy_callback、不写整包 REQUEST 日志；业务 freshSkuStock 仍走下方 switch
$wySkipCallbackPersistMethods = array(
    'yicai.sku.inventory.count.check.callback',
);
$wySkipCallbackPersist = in_array($method, $wySkipCallbackPersistMethods, true);

if (!$wySkipCallbackPersist) {
    Zero_Log::log(var_export($_REQUEST, true), 'wy_notify' . $method, 'INFO');
}

WY_WY::checkSign($RequestData,$sign);

//print_r($RequestData);die;

$paramJson = $RequestData['paramJson'];
$paramList = json_decode($paramJson,true);

if (!$wySkipCallbackPersist) {
    $field = array();
    $field['method']      = $method;
    $field['status']      = 1;
    $field['timestamp']   = $timestamp;
    $field['paramJson']   = $paramList;
    $field['create_time'] = get_datetime();
    $field['update_time'] = get_datetime();
    WY_WYCallBack::getInstance()->save($field);
}


switch($method)
{
    //===========================平台商品变更结果通知 START=======================

    //平台商品变更结果通知（yicai.platform.sku.result.notify）
    /*
     *  功能描述
        功能描述：用于在易采系统展示平台商品的导入、审核、上下架状态、以及失败信息 比如：渠道类目映射关系未找到，可以传入导入失败，
        原因：渠道类目映射关系未找到，失败原因运营可以在易采系统的前台界面看到。 使用场景：通知给易采侧渠道铺货的相关结果
        接入原则：如果平台上架，就通知易采平台商品上架；如果平台下架，就通知易采平台商品下架；如果平台导入成功、失败，就通知易采导入成功、失败；如果平台商品进入审核，
        就通知易采商品审核中；如果平台商品审核完成，就通知易采商品审核结果
    */
    case "yicai.platform.sku.result.notify":
    {
        //$notifyResult = $RequestData['notifyResult'];
        $notifyResult = $paramList['notifyResult'];

        foreach($notifyResult as $k=>$v){
            $skuId      = $v['skuId'];
            //String 变更类型。 onShelf ：上架结果, offShelf：下架结果，importGood：导入商品结果，deleteGood：删除商品结果，
            //audit：商品审核结果，waitingAudit：平台商品待审核（审核中），skuAttrUpdate ：商品属性变更结果回调
            $resultType   = $v['resultType'];
            $success      = $v['success'];

            //更改商品状态
        }

        break;
    }

    //销售商品信息变更回调（yicai.item.change.callback）
    /*
     *  功能描述：销售SKU或者SPU相关信息发生变更时，触发变更通知回调，渠道接收变更信息后，更新渠道侧的商品信息
    */
    case "yicai.item.change.callback":
    {
        //$changeDetailList = $RequestData['changeDetailList'];
        $changeDetailList = $paramList['changeDetailList'];

        foreach($changeDetailList as $k=>$v){
            $type      = $v['type'];//变更类型 1：item变更，2：sku变更
            //changeDetail
            $changeDetail = $v['changeDetail'];

            //商品销售信息变更，是否需要重新去拉商品信息

        }

        break;
    }

    //tob结算价变更通知回调（yicai.sku.discount.callback）
    /*
     *  功能描述
        功能描述：用于在易采系统展示平台商品的导入、审核、上下架状态、以及失败信息 比如：渠道类目映射关系未找到，可以传入导入失败，
        原因：渠道类目映射关系未找到，失败原因运营可以在易采系统的前台界面看到。 使用场景：通知给易采侧渠道铺货的相关结果
        接入原则：如果平台上架，就通知易采平台商品上架；如果平台下架，就通知易采平台商品下架；如果平台导入成功、失败，就通知易采导入成功、失败；如果平台商品进入审核，
        就通知易采商品审核中；如果平台商品审核完成，就通知易采商品审核结果
    */
    case "yicai.sku.discount.callback":
    {
        //$tobSkuDiscountChangeNotifyList = $RequestData['tobSkuDiscountChangeNotifyList'];

        $tobSkuDiscountChangeNotifyList = $paramList['tobSkuDiscountChangeNotifyList'];
        foreach($tobSkuDiscountChangeNotifyList as $k=>$v){
            $skuId              = $v['skuId'];
            $tobSettlementPrice = $v['tobSettlementPrice'];//结算价
            $time               = $v['time'];              //变更时间

            //结算价变更之后，之前上架的商品价格改如何变更？？
            $flag = WY_WYSkuModel::getInstance()->edit($skuId,array('tobSettlementPrice'=>$tobSettlementPrice,'update_time'=>get_datetime()));

            //已经商家的商品该如何变更价格信息

        }

        break;
    }

    //库存校准回调（yicai.sku.inventory.count.check.callback）
    /*
     *  功能描述
     *  功能描述：易采将最新库存值告诉渠道，渠道应修改回调中的库存。每隔一段时间，触发一次渠道库存校准回调 使用场景：渠道库存校准
    * yes
    */
    case "yicai.sku.inventory.count.check.callback":
    {
        $skuInventoryList = $paramList['skuInventoryList'];

        //更新库存 平台商品库库存  + 上架的商品的库存
        if($skuInventoryList){
            WY_WYSkuModel::getInstance()->freshSkuStock($skuInventoryList);
        }

        break;
    }



    //===========================订单信息回调 START=======================

    //订单状态变更通知（yicai.notification.order.express.notify.callback）  针对的是物流状态的变更
    /*
     *  功能描述
        功能描述：渠道侧可选实现，物流状态发生变更时，易采通过该回调通知渠道。
    */
    case "yicai.notification.order.express.notify.callback":
    {
        $orderId                            = $paramList['orderId'];
        $channelOrderExpressNotifyInfoDTO   = $paramList['channelOrderExpressNotifyInfoDTO'];
        $trackNum                           = $channelOrderExpressNotifyInfoDTO['trackNum'];//物流单号
        $expressCode                        = $channelOrderExpressNotifyInfoDTO['expressCode'];//物流公司编码
        $trySendTime                        = $channelOrderExpressNotifyInfoDTO['trySendTime'];//变更时间

        $desc = $paramList['desc'];//	状态描述 yx10=揽收；yx30=配送中；yx40=已妥投；yx50=包裹拒收；yx60=尝试投递；yx70=异常；yx80=破损；yx90=丢失；yx110=退回
        $code = $paramList['code'];//	状态编码，yx10；yx30；

        //更新订单的状态

        break;
    }


    //订单发货回调（yicai.notification.order.deliver.callback）
    /*
     *  功能描述
        功能描述：订单发货成功，易采通过该回调通知渠道 使用场景：订单发货后，易采通过调用渠道提供的回调接口告知订单的发货物流信息（如物流公司、物流单号等），一个订单可能会发货多次，一次回调为可能为部分物流绑单信息，根据发货时间来判断发货顺序。
    */
    case "yicai.notification.order.deliver.callback":
    {
        $orderId                = $paramList['orderId'];
        $expressDetailInfosList = $paramList['expressDetailInfos']; //发货物流信息
        foreach($expressDetailInfosList as $key=>$value){
            $expressCompany     = $value['expressCompany']; //物流公司
            $expressCode        = $value['expressCode'];    //物流公司编码
            $expressNo          = $value['expressNo'];      //物流单号

            $skus          = $value['skus'];//物流单对应sku信息
            foreach($skus as $k=>$v){
                $skuId = $v['skuId'];  //销售skuId
                $count = $v['count'];  //数量
            }

        }
        //更新订单的发货状态
        WY_WYOrderModel::getInstance()->doShipping($orderId,$expressDetailInfosList);

        break;
    }


    //订单物流信息变更回调（yicai.notification.order.deliver.change.callback）
    /*
     *  功能描述
        功能描述：订单物流信息变更，易采通过该回调通知渠道该订单下所有的物流信息。
        使用场景：订单物流信息变更后（如订单发货、订单物流更新），易采通过调用渠道提供的回调接口告知订单的物流信息（如物流公司、物流单号等），一次回调该订单下所有的全量物流单信息。
    */
    case "yicai.notification.order.deliver.change.callback":
    {
        $orderId            = $paramList['orderId'];
        $expressDetailInfos = $paramList['expressDetailInfos']; //订单下SKU所有的物流信息

        foreach($expressDetailInfos as $key=>$value){
            $expressCompany     = $value['expressCompany'];//物流公司
            $expressCode        = $value['expressCode'];//物流公司编码
            $expressNo          = $value['expressNo'];//物流单号

            //true: 补充发货
            $additionalDelivery   = $value['additionalDelivery'];//当sku发货数量大于订单下sku的购买数量时，易采可能会使用补充物流进行额外的发货，此时发货数量可能会大于sku购买数量。渠道可以根据该字段来识别此类物流信息。
            $expressDeliveryTime  = $value['expressDeliveryTime'];//发货时间戳，时区：东八区。

            $skus          = $value['skus'];//物流单对应sku信息
            foreach($skus as $k=>$v){
                $skuId = $v['skuId'];  //销售skuId
                $count = $v['count'];  //数量
            }

        }
        //更新订单的发货状态?


        break;
    }


    //订单发货失败回调（yicai.notification.order.deliver.fail.callback）
    /*
     *  功能描述
        功能描述：订单发货失败，易采通过该回调通知渠道，该sku已经取消，需要退款给用户
        使用场景：订单存在发货失败后，易采通过调用渠道提供的回调接口告知订单的发货失败信息（如物流公司、物流单号等）。
    */
    case "yicai.notification.order.deliver.fail.callback":
    {
        $orderId            = $paramList['orderId'];
        $deliverFailInfos   = $paramList['deliverFailInfos']; //订单下SKU所有的物流信息

        $skuId      = $deliverFailInfos['skuId'];//
        $count      = $deliverFailInfos['count'];//	发货失败的销售sku数量
        $failReason = $deliverFailInfos['failReason'];//	发货失败原因

        //更新订单的发货状态?


        break;
    }

    //订单异常回调（yicai.notification.order.exceptional.callback）
    /*
     *  功能描述
        功能描述：需渠道侧实现，订单未发货前，可能会因为sku的库存信息或其他因素，导致订单会被易采主动取消。
        易采会把这个主动取消操作推送给渠道。渠道应取消订单。 使用场景：易采很少会主动取消，可能的情况为：发货地址受限、渠道或用户告知客服取消
    */
    case "yicai.notification.order.exceptional.callback":
    {
        $orderId = $paramList['orderId'];
        $reason  = $paramList['reason']; //异常原因	   例如"库存不足"


        break;
    }


    //订单妥投回调（yicai.notification.order.receipt.callback）
    /*
     *  功能描述
        功能描述：渠道侧可选实现，物流状态变更为妥投时，易采通过该回调通知渠道。
    */
    case "yicai.notification.order.receipt.callback":
    {
        $orderId            = $paramList['orderId'];
        $orderReceiptInfo   = $paramList['orderReceiptInfo']; //妥投信息

        $trackNum       = $orderReceiptInfo['trackingNum']; //物流单号
        $expressCode    = $orderReceiptInfo['expressCode']; //物流公司编码
        $receiptTime    = $orderReceiptInfo['receiptTime']; //妥投时间

        break;
    }


    //订单拒收回调（yicai.notification.order.reject.callback）
    /*
     *  功能描述
        功能描述：渠道侧可选实现，物流状态变更为拒收时，易采通过该回调通知渠道。
    */
    case "yicai.notification.order.reject.callback":
    {
        $orderId            = $paramList['orderId'];
        $orderRejectInfo    = $paramList['orderRejectInfo']; //妥投信息

        $trackNum       = $orderRejectInfo['trackNum']; //物流单号
        $expressCode    = $orderRejectInfo['expressCode']; //物流公司编码
        $rejectTime     = $orderRejectInfo['rejectTime']; //拒收时间

        break;
    }


    //订单整单取消审核结果回调（yicai.order.cancel.callback）
    /*
     *  功能描述
        功能描述：渠道侧发起整单取消后，易采所有sku审核完成后发起回调，通知渠道取消结果
        使用场景：渠道通过调用易采订单取消接口，将订单的取消申请告知易采。
        易采接收到取消请求后，会根据订单中的商品进行取消判断，有的商品可以直接返回取消结果，有的商品需要等待人工审核。对于人工审核的订单取消申请，易采商户的工作人员审核完成后，通过调用渠道方提供的回调接口告知取消结果
    */
    case "yicai.order.cancel.callback":
    {
        $orderId       = $paramList['orderId'];
        $cancelStatus  = $paramList['cancelStatus']; //取消状态 0 - 取消失败，1 - 取消成功，2 - 取消待确认
        $rejectReason  = $paramList['rejectReason']; //取消失败原因

        //处理商城的状态，不用处理，本身就是没有付款的,按照目前的场景，似乎用不到
        
        break;
    }

    //订单部分取消审核结果回调（yicai.order.partcancel.callback）
    /*
     *  功能描述
        功能描述：渠道侧发起部分取消后，易采对该sku审核完成后发起回调，通知渠道部分取消结果
        使用场景：易采接收到订单中单个sku取消请求后，会根据申请的商品进行取消判断，有的商品可以直接返回取消结果，有的商品需要等待人工审核。
        对于人工审核的订单取消申请，易采商户的工作人员审核完成后，通过调用渠道方提供的回调接口告知取消结果。
        如果对接了4.2.8订单部分取消接口（yicai.channel.order.partcancel），本接口必接
    */
    case "yicai.order.partcancel.callback":
    {
        $channelOrderId     = $paramList['channelOrderId']; //渠道订单号
        $skuId              = $paramList['skuId'];          //申请部分取消的销售skuId
        $cancelStatus       = $paramList['cancelStatus'];   //取消状态 0 - 取消失败，1 - 取消成功
        $rejectReason       = $paramList['rejectReason'];   //取消失败原因

        //处理商城的状态，提醒上架，该退款不可以进一步处理

        $flag = Order_ReturnModel::getInstance()->doOrderCancel($channelOrderId, $skuId,$cancelStatus,$rejectReason);

        break;
    }



    //===========================退货回调 START=======================

    //1.退货地址回调(yicai.return.address.callback)
    //功能描述：易采通过该接口将售后单的退货地址同步给渠道，渠道将相关信息提供给用户供寄回退货商品
    // 使用场景：用于监听售后单退货地址，渠道侧需要将退货地址提供给用户供其寄回退货商品
    case "yicai.return.address.callback":
    {
        $asApplyId         = $paramList['asApplyId'];        //易采售后申请单ID
        $provinceName      = $paramList['provinceName'];     //省份名称
        $cityName          = $paramList['cityName'];         //城市名称
        $districtName      = $paramList['districtName'];     //区域名称
        $townName          = $paramList['townName'];         //街道/乡镇名称	否
        $address           = $paramList['address'];     //详细地址
        $fullAddress       = $paramList['fullAddress'];     //完整地址 省市区街道详细地址拼接
        $zipCode           = $paramList['zipCode'];     //邮政编码
        $receiverName      = $paramList['receiverName'];        //收件人信息
        $receiverMobile    = $paramList['receiverMobile'];     //收件人手机号


        $wy_order_return = WY_ReturnModel::getInstance()->findOne(['asApplyId'=>$asApplyId]);
        if($wy_order_return)
        {
            $field_row['return_addr_contacter'] = $receiverName;//收件联系人
            $field_row['return_tel']            = $receiverMobile;//收件人手机号
            $field_row['return_post_code']      = $zipCode;//邮编
            $field_row['return_addr']           = $fullAddress;//收货地址详情
            $field_row['outer_state_id']        = 2;//审核通过，待退回

            //更新退货的物流地址
            $flag = Order_ReturnModel::getInstance()->edit($wy_order_return['outApplyId'],$field_row);
        }

        break;
    }
    //2.易采拒绝售后申请回调（yicai.aftersale.refund.reject.callback）
    //渠道方发起申请后，经严选审核(审核时间一般为24小时内)通过后，严选拒绝退货。
    //建议渠道关注此回调，并把相关信息提示给用户。
    //默认不通知渠道，需注册
    case "yicai.aftersale.refund.reject.callback":
    {
        $asApplyId    = $paramList['asApplyId'];
        $rejectReason = $paramList['rejectReason'];

        $wy_return_row = WY_ReturnModel::getInstance()->findOne(array('asApplyId'=>$asApplyId));
        if($wy_return_row){
            //更新退款审核状态

            //1、网易的退款记录表,取消原因，未收到买家退的货物
            // status 售后单状态：1待一审 2待退回 3收货待审核 4已完成 5已关闭
            // `is_refuse` tinyint(1) NOT NULL DEFAULT '0' COMMENT '是否拒绝：0未拒绝 1拒绝',
            // `is_cancel` tinyint(1) NOT NULL DEFAULT '0' COMMENT '是否取消：0未取消 1取消',
            $field_row = array();
            $field_row['is_refuse']        = 1;
            $field_row['rejectReason']     = $rejectReason;
            $field_row['update_time']      = get_datetime();
            $up_flag  = WY_ReturnModel::getInstance()->editCond(['asApplyId'=>$asApplyId],$field_row);

            //2、平台内部的退款退货表,要不要重新更新状态，改成审核失败？
            $up_flag2 = Order_ReturnModel::getInstance()->edit($wy_return_row['outApplyId'],array('outer_state_id'=>6));
        }


        break;
    }
    //3.售后寄回物流更新回调（yicai.return.express.channel.callback）
    //  功能描述：易采通过该接口将售后单最新的全量逆向物流同步给渠道 使用场景：用于监听售后寄回物流的更新，渠道侧按需更新数据，主要用于易采客服更新寄回物流信息场景
    //默认不通知渠道，需注册
    case "yicai.return.express.channel.callback":
    {
        $asApplyId           = $paramList['asApplyId'];
        $expressInfoList     = $paramList['expressInfoList'];

        $sendBackWay         = $expressInfoList['sendBackWay'];          //退货物流寄回方式，1.自行寄回、2.上门取件
        $expressCode         = $expressInfoList['expressCode'];          //物流公司编码
        $expressCompany      = $expressInfoList['expressCompany'];       //物流公司名称
        $trackNum            = $expressInfoList['trackNum'];             //物流单号

        break;
    }
    //4.易采系统取消售后申请回调（yicai.aftersale.system.cancel.channel.callback）
    //功能描述：易采一审后未收到物流信息超时取消回调 使用场景：易采向渠道侧发起系统取消，渠道侧返回是否取消成功
    //默认不通知渠道，需注册
    case "yicai.aftersale.system.cancel.channel.callback":
    {
        $asApplyId    = $paramList['asApplyId'];
        $cancelReason = $paramList['cancelReason'];

        $wy_return_row = WY_ReturnModel::getInstance()->findOne(array('asApplyId'=>$asApplyId));
        //更新退款审核状态

        //1、网易的退款记录表,取消原因，未收到买家退的货物
        // status 售后单状态：1待一审 2待退回 3收货待审核 4已完成 5已关闭
        // `is_refuse` tinyint(1) NOT NULL DEFAULT '0' COMMENT '是否拒绝：0未拒绝 1拒绝',
        // `is_cancel` tinyint(1) NOT NULL DEFAULT '0' COMMENT '是否取消：0未取消 1取消',
        if($wy_return_row){
            $field_row = array();
            $field_row['is_cancel']        = 1;
            $field_row['cancelReason']     = $cancelReason;
            $field_row['update_time']      = get_datetime();
            $up_flag = WY_ReturnModel::getInstance()->editCond(['asApplyId'=>$asApplyId],$field_row);

            //2、状态为取消
            $up_flag2 = Order_ReturnModel::getInstance()->edit($wy_return_row['outApplyId'],array('outer_state_id'=>7));
        }


        break;
    }
    //5.退款结果回调（yicai.aftersale.refund.callback）
    //功能描述：易采通过该接口通知渠道给用户退款 使用场景：用于监听售后申请可退款，渠道侧按需完成后续处理
    //严选会将最终的可退款结果通知渠道，会出现部分sku退款或者同一sku多个数量但只退其中一部分的情况。
    //建议渠道关注此回调，并同步给用户。
    //默认不通知渠道，需注册
    case "yicai.aftersale.refund.callback":
    {
        $asApplyId     = $paramList['asApplyId'];
        $wy_return_row = WY_ReturnModel::getInstance()->findOne(array('asApplyId'=>$asApplyId));

        //1、网易的退款记录表,取消原因，未收到买家退的货物
        // status 售后单状态：1待一审 2待退回 3收货待审核 4已完成 5已关闭
        if($wy_return_row){
            $flag = Order_ReturnModel::getInstance()->doRefundFinish($asApplyId);
        }
        
        break;
    }

    //===========================退货回调 END=======================

}

$return = array();
$code = 200;
$msg         = "";
$return['code'] = $code;   //200-成功；非200，需返回错误原因，方便检查接口调用失败原因。
$return['result']  = true;


echo json_encode($return);
die;

