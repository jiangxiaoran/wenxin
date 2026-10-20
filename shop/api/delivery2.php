<?php
require_once '../configs/config.ini.php';

$Zero_Data = new Zero_Data();



$channel = Base_ConfigModel::getConfig('logistics_channel', 'kuaidi100');


$tel   = request_string('tel');  //订单编号
$express_id = request_string('express_id'); //物流公司编码
$order_tracking_number = request_string('order_tracking_number'); //物流单号



            $nu = $order_tracking_number;

            $Base_ExpressModel = new Base_ExpressModel();

            $express_row = $Base_ExpressModel->getOne($express_id);

            if ('kuaidi100' == $channel)
            {

                $api_id = Base_ConfigModel::getConfig('kuaidi100_app_id');
                $api_sceret = Base_ConfigModel::getConfig('kuaidi100_app_key');


                if($express_id && $nu)
                {
                    $express_row = $Base_ExpressModel->getOne($express_id);

                    if ($express_row)
                    {
                        $express_pinyin = $express_row['express_pinyin'];

                        $str = lookorder($express_pinyin, $nu, $api_id, $api_sceret);

                        if(isset($str['status']) && $str['status'] == 200)
                        {
                            $Zero_Data->addBody(100, $str['data']);
                        }
                        elseif(isset($str['returnCode']) && $str['returnCode'] == 500)
                        {
                            $Zero_Data->setError($str['message']);
                        }
                        else
                        {
                            $Zero_Data->setError(__('物流单暂无结果'));
                        }

                        fb($str);
                    }
                    else
                    {
                        $Zero_Data->setError(__('暂时没有物流信息!'));
                    }
                }
                else
                {
                    $Zero_Data->setError(__('物流信息有误'));
                }
            }
            elseif ('kuaidiniao' == $channel)
            {

                Base_ConfigModel::getConfig('kuaidiniao_status');

                $e_business_id = Base_ConfigModel::getConfig('kuaidiniao_e_business_id');
                $app_key = Base_ConfigModel::getConfig('kuaidiniao_app_key');

                $express_code = $express_row['express_pinyin'];


                $api = new Api_KdNiao($e_business_id, $app_key);

                $request_rows =
                    array (
                        'OrderCode' =>   $order_id,  //订单编号
                        'ShipperCode' => $express_code, //物流公司编码
                        'LogisticCode' => $nu            //物流单号
                    );

                $request_rows_2 =
                    array (
                        'OrderCode' =>   $order_id,  //订单编号
                        'ShipperCode' => $express_code, //物流公司编码
                        'LogisticCode' => $nu,            //物流单号
                        "CustomerName" => $express_code == "SF" ? $tel : ''
                    );

                $rs_str =  $api->getOrderTracesByJson($request_rows);

                if($rs_str && isset($rs_str['Success']) && $rs_str['Success'])
                {
                    $content_div = '';
                    $content_div = sprintf('<div class="pc"><div class="p-tit">运单号：%s (%s)</div><div class="logistics-cont"><ul>',$nu,$express_row['express_name'] );
                    foreach ($rs_str['Traces'] as $key => $val)
                    {

                        $time    = $val['AcceptTime'];
                        $context = $val['AcceptStation'];
                        $type = "已发货";
                        if(strpos($context,"揽")!== false || strpos($context,"已收件")!== false)
                        {
                            $type = "已揽件";
                        }
                        if(strpos($context,"发往")!== false)
                        {
                            $type = "运输中";
                        }
                        if(strpos($context,"到")!== false || strpos($context,"已收入")!== false  || strpos($context,"已打包")!== false  || strpos($context,"已发出")!== false)
                        {
                            $type = "运输中";
                        }

                        if(strpos($context,"送达")!== false)
                        {
                            $type = "已送达";
                        }

                        if(strpos($context,"派")!== false)
                        {
                            $type = "派送中";
                        }

                        if(strpos($context,"派")!== false)
                        {
                            $type = "派送中";
                        }

                        if(strpos($context,"签收")!== false  || strpos($context,"已取件")!== false)
                        {
                            $type = "已签收";
                        }
                        $deliver_info[] = [
                            'time'=>$time,
                            'context'=>$context,
                            'type'=>$type,
                        ];

                        $class_name = '';

                        if ($key == 0)
                        {
                            $class_name = 'first';

                            $content_div = sprintf('%s<li class=%s><i class="node-icon bbc_bg"></i><a> %s </a><div class="ftx-13"> %s </div></li>',$content_div, $class_name,$context,$time);
                        }
                        else
                        {
                            $content_div = sprintf('%s<li class=%s><i class="node-icon bbc_bg"></i><a> %s </a><div class="ftx-13"> %s </div></li>',$content_div, $class_name,$context,$time);
                        }
                    }

                    $content_div = sprintf('%s</ul></div></div><div class="p-arrow p-arrow-left" style="top: 242px;"></div>',$content_div);
                }
                else
                {
                    if($rs_str['Reason'])
                    {
                        $content_div = $rs_str['Reason'];
                    }
                    else
                    {
                        $content_div = '<div class="error_msg">物流单暂无结果</div>';
                    }
                }

                if($_GET['typ'] == 'json'){
                    exit(json_encode([
                        'status'=>200,
                        'data'=>[
                            'deliver_info'=>$deliver_info,
                            'express_name' => $express_row['express_name'],
                            'shipping_code' => $nu,
                            'logo' => $express_row['logo'] ? $express_row['logo'] : "https://shop.xunyoutest.com/wap/images/mcc_03.png",
                            'tel' => $express_row['tel'] ? $express_row['tel'] : "118114"
                        ]
                    ]));
                }else{
                    echo $content_div;
                }

            }



$d = $Zero_Data->getDataRows();

$protocol_data = Zero_Data::encodeProtocolData($d);

if ($jsonp_callback = s('jsonp_callback'))
{
    exit($jsonp_callback . '(' . $protocol_data . ')');
}
else
{
    echo $protocol_data;
}