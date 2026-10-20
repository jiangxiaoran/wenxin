<?php

if (!defined('ROOT_PATH')) {
    if (is_file('../../../shop/configs/config.ini.php')) {
        require_once '../../../shop/configs/config.ini.php';
    } else {
        die('请先运行index.php,生成应用程序框架结构！');
    }

    //不会重复包含, 否则会死循环: web调用不到此处, 通过crontab调用
    $baseCrontabModel = new Base_CrontabModel();
    $rows = $baseCrontabModel->checkTask(); //并非指执行自己, 将所有需要执行的都执行掉, 如果自己达到执行条件,也不执行.

    //终止执行下面内容, 否则会执行两次
    //return ;
}


Zero_Log::log(__FILE__, 'crontab');

$file_name_row = pathinfo(__FILE__);
$crontab_file = $file_name_row['basename'];

fb($crontab_file);
//执行任务

//计划任务处理售后服务单

testmessage();

function testmessage()
{
    $Jingdong_ConfigModel = Jingdong_ConfigModel::getInstance();
    $header = JD::$REQUEST_HEADER;
    $token = $Jingdong_ConfigModel->getAccessToken();
    $returnUrl = JD::AfterSaleUrl('/getServiceListPage');//售后URL
    $orderReturnModel = Order_ReturnModel::getInstance();
    $return_row = $orderReturnModel->find(array('return_state_id:!' => 3125, 'return_item_isjd' => 1)); //找到所有未处理完成的京东售后单
    foreach ($return_row as $k => $v) {
        $order_row = Order_BaseModel::getInstance()->getOne($v['order_id']);
        $params = array();
        $responseData = Product_JingDongModel::getInstance()->getOrderInfo($order_row['third_order_id']);

        if ($responseData['success']) {
            $result = $responseData['result'];
            if (!empty($result['cOrder'])) { //京东拆单
                foreach ($result['cOrder'] as $k1 => $v1) {
                    $q = [
                        'jdOrderId' => $v1['jdOrderId'],
                        'pageIndex' => 1,
                        'pageSize' => 20,
                    ];
                    $params['param'] = json_encode($q, JSON_UNESCAPED_UNICODE);
                    $params['token'] = $token;
                    $detailText = JD::curlMethodResponse($returnUrl, $params, $header, true); //京东拆单了，需要用子订单请求查询京东状态
                    $detailData = json_decode($detailText, true);
                    if ($v['return_state_id'] !== 3125 && $detailData['result']) {
                        foreach ($detailData['result']['serviceInfoList'] as $key => $value) {
                            switch ($value['afsServiceStep']) {// 京东服务单状态 ：申请阶段(10),审核不通过(20),客服审核(21),商家审核(22),京东收货(31),商家收货(32), 京东处理(33),商家处理(34), 用户确认(40),完成
                                case 10;
                                    $orderReturnModel->edit($k, array('return_state_id' => 3100));
                                    break;
                                case 20;
                                    $orderReturnModel->edit($k, array('return_state_id' => 3130));
                                    break;
                                case 21;
                                case 22;
                                    $orderReturnModel->edit($k, array('return_state_id' => 3105));
                                    break;
                                case 31;
                                case 32;
                                case 33;
                                case 34;
                                    $orderReturnModel->edit($k, array('return_state_id' => 3110));
                                    break;
                                case 40; //退款已到账
                                    $return_result =$orderReturnModel->getOne($k);
                                    if($return_result['return_state_id']!==3125){  //防止多次退款，代码缺陷。。，这样就ok了
                                        $orderReturnModel->sql->startTransactionDb();
                                        $flag[] = $orderReturnModel->edit($v, array('return_state_id' => 3115));
                                        $data_user = array( //用户
                                            'order_id' => $k,
                                            'user_id' => $v['buyer_user_id'],
                                            'record_money' => $v['return_refund_amount'],
                                            'record_date' => date('Y-m-d', time()),
                                            'record_year' => date('Y', time()),
                                            'record_month' => date('n', time()),
                                            'record_day' => date('j', time()),   //
                                            'record_title' => '退款单:' . $k,
                                            'trade_type_id' => 1208,
                                        );
                                        $flag[] = Consume_RecordModel::getInstance()->add($data_user); //增加流水记录，商户暂时不加，因为有vop余额记录
                                        $flag[] = User_ResourceModel::getInstance()->edit($v['buyer_user_id'], array('user_money' => $v['return_refund_amount']), true); //退款操作
                                        /**  $flag[] = Distribution_UserCommissionModel::getInstance()->edit($v['buyer_user_id'], array('commission_amount' => -$order_row['commission_amount']), true); //元宝扣除待处理！！！！！！！！  **/
                                        $flag[] = $orderReturnModel->edit($k, array('return_state_id' => 3125, 'return_is_paid' => 1)); //退货单状态修改
                                        if ($flag && $orderReturnModel->sql->commitDb()) {
                                            //确认服务单
                                            $confirmUrl = JD::AfterSaleUrl('/confirmAfsOrder');//确认售后URL
                                            $confirm_params = [
                                                'token' => $Jingdong_ConfigModel->getAccessToken(),
                                                'customerName' => '金凤莱vop',
                                                'username' => "金凤莱vop",
                                                'afsServiceId' => $value['afsServiceId']
                                            ];
                                            JD::curlMethodResponse($confirmUrl, $confirm_params, $header, true); //确认服务单
                                        } else {
                                            $orderReturnModel->sql->rollBackDb();
                                            echo 'failure';
                                        }
                                    }
                                    break;
                                case 50;//服务单已完成
                                    break;
                            }
                        }
                    }
                }
            } else { //未拆弹
                $q = [
                    'jdOrderId' => $order_row['third_order_id'],
                    'pageIndex' => 1,
                    'pageSize' => 20,
                ];
                $params['param'] = json_encode($q, JSON_UNESCAPED_UNICODE);
                $params['token'] = $token;
                $detailText = JD::curlMethodResponse($returnUrl, $params, $header, true); //查询京东状态
                $detailData = json_decode($detailText, true);

                switch ($detailData['result']['serviceInfoList'][0]['afsServiceStep']) {// 京东服务单状态 ：申请阶段(10),审核不通过(20),客服审核(21),商家审核(22),京东收货(31),商家收货(32), 京东处理(33),商家处理(34), 用户确认(40),完成
                    case 10;
                        $orderReturnModel->edit($k, array('return_state_id' => 3100));
                        break;
                    case 20;
                        $orderReturnModel->edit($k, array('return_state_id' => 3130));
                        break;
                    case 21;
                    case 22;
                        $orderReturnModel->edit($k, array('return_state_id' => 3105));
                        break;
                    case 31;
                    case 32;
                    case 33;
                    case 34;
                        $orderReturnModel->edit($k, array('return_state_id' => 3110));
                        break;
                    case 40;
                        $orderReturnModel->sql->startTransactionDb();
                        $flag[] = $orderReturnModel->edit($v, array('return_state_id' => 3115));
                        $data_user = array( //用户
                            'order_id' => $k,
                            'user_id' => $v['buyer_user_id'],
                            'record_money' => $v['return_refund_amount'],
                            'record_date' => date('Y-m-d', time()),
                            'record_year' => date('Y', time()),
                            'record_month' => date('n', time()),
                            'record_day' => date('j', time()),   //
                            'record_title' => '退款单:' . $k,
                            'trade_type_id' => 1208,
                        );
                        $flag[] = Consume_RecordModel::getInstance()->add($data_user); //增加流水记录，商户暂时不加，因为有vop余额记录
                        $flag[] = User_ResourceModel::getInstance()->edit($v['buyer_user_id'], array('user_money' => $v['return_refund_amount']), true); //退款操作
                        /**  $flag[] = Distribution_UserCommissionModel::getInstance()->edit($v['buyer_user_id'], array('commission_amount' => -$order_row['commission_amount']), true); //元宝扣除待处理！！！！！！！！  **/
                        $flag[] = $orderReturnModel->edit($k, array('return_state_id' => 3125, 'return_is_paid' => 1)); //退货单状态修改
                        if ($flag && $orderReturnModel->sql->commitDb()) {
                            $confirmUrl = JD::AfterSaleUrl('/confirmAfsOrder');//确认售后URL
                            $confirm_params = [
                                'token' => $Jingdong_ConfigModel->getAccessToken(),
                                'customerName' => '金凤莱vop',
                                'username' => "金凤莱vop",
                                'afsServiceId' => $detailData['result']['serviceInfoList'][0]['afsServiceId']
                            ];
                            JD::curlMethodResponse($confirmUrl, $confirm_params, $header, true); //确认服务单
                        } else {
                            $orderReturnModel->sql->rollBackDb();
                            echo 'failure';
                        }
                        break;
                    case 50;//服务单已完成
                        break;

                }
            }

        }


    }


}


