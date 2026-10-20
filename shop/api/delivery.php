<?php
require_once '../configs/config.ini.php';

$Zero_Data = new Zero_Data();



$channel = Base_ConfigModel::getConfig('logistics_channel', 'kuaidi100');


$order_id               = request_string('order_id');  //订单编号
$express_id             = request_string('express_id'); //物流公司编码
$order_tracking_number  = request_string('order_tracking_number'); //物流单号

$order_base = Order_BaseModel::getInstance()->getOne($order_id);

if($order_tracking_number){
    $order_logistics_rows = Order_LogisticsModel::getInstance()->find(array('order_id'=>$order_id,'order_tracking_number'=>$order_tracking_number));
} else {
    $order_logistics_rows = Order_LogisticsModel::getInstance()->find(array('order_id'=>$order_id));
}


if ($order_logistics_rows)
{
	$Order_DeliveryAddressModel = Order_DeliveryAddressModel::getInstance();            //获取收货地址
	$order_delivery_address     = $Order_DeliveryAddressModel->getOne($order_id);
	$phone                      = $order_delivery_address['da_mobile'];
	
    foreach ($order_logistics_rows as $order_logistics_row)
    {
        $nu                     = $order_logistics_row['order_tracking_number'];
        $express_id             = $order_logistics_row['express_id'];
        $logistics_id           = $order_logistics_row['logistics_id'];

        if($express_id == 0){
            $store_logistics_row    = Store_ExpressLogisticsModel::getInstance()->getOne($logistics_id);
            $express_id             = $store_logistics_row['express_id'];
        }

        $Base_ExpressModel = new Base_ExpressModel();
        $express_row       = $Base_ExpressModel->getOne($express_id);
        $express_pinyin    = $express_row['express_pinyin'];

        if ('kuaidi100' == $channel)
        {
            $api_id     = Base_ConfigModel::getConfig('kuaidi100_app_id');
            $api_secret = Base_ConfigModel::getConfig('kuaidi100_app_key');

            if($express_pinyin && $nu)
            {
                $str = lookorder($express_pinyin, $nu,$phone,'F9423CA860FC8D5A60E14BAAFC71BC19','MrIfzcKE8070');

                if(isset($str['status']) && $str['status'] == 200)
                {
                    $response_data['deliver_info']  = $str['data'];
                    $response_data['express_name']  = $express_row['express_name'];
                    $response_data['shipping_code'] = $nu;

                    $Zero_Data->addBody(100, $response_data);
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

            $store_id = $order_base["store_id"] ;
            $request_rows["CustomerName"] = $store_id  ;
            if($store_logistics_row["logistics_phone"]){
                $request_rows["CustomerName"] = $express_code == "SF" ? substr($store_logistics_row["logistics_phone"],-4) : $store_logistics_row["logistics_mobile"]  ;
            }

            $rs_str =  $api->getOrderTracesByJson($request_rows);

            $message = "";
            $status = 200 ;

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
                    $message = $rs_str['Reason'];
                }
                else
                {
                    $content_div = '<div class="error_msg">物流单暂无结果</div>';
                    $message = "物流单暂无结果";
                }
            }

            if($_GET['typ'] == 'json'){
                exit(json_encode([
                            'status'=>$status,
                            'data'=>[
                                'deliver_info' => $deliver_info,
                                'express_name' => $express_row['express_name'],
                                'shipping_code' => $nu,
                                'logo' => $express_row['logo'] ? $express_row['logo'] : "https://shop.xunyoutest.com/wap/images/mcc_03.png",
                                 'tel' => $express_row['tel'] ? $express_row['tel'] : "118114"
                            ],
                            'message' =>$message
                ]));
            }else{
                 echo $content_div;
            }

        }
    }
}
else
{
    $Zero_Data->setError(__('暂时没有物流信息!'));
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

exit();
//http://api.ickd.cn/?id=[]&secret=[]&com=[]&nu=[]&type=[]&encode=[]&ord=[]&lang=[]
/*com   必须  快递公司代码（英文），所支持快递公司见如下列表
nu  必须  快递单号，长度必须大于5位
id  必须  授权KEY，申请请点击快递查询API申请方式
在新版中ID为一个纯数字型，此时必须添加参数secret（secret为一个小写的字符串）
secret  必选(新增)  该参数为新增加，老用户可以使用申请时填写的邮箱和接收到的KEY值登录http://api.ickd.cn/users/查看对应secret值
type    可选  返回结果类型，值分别为 html | json（默认） | text | xml
encode  可选  gbk（默认）| utf8
ord 可选  asc（默认）|desc，返回结果排序
lang    可选  en返回英文结果，目前仅支持部分快递（EMS、顺丰、DHL）*/
function lookorder($com, $nu, $phone, $api_id, $api_sceret)
{
    //爱查快递
    //$url2="http://api.ickd.cn/?com=".$com."&nu=".$nu."&id=".$api_id."&secret=".$api_sceret."&type=html&encode=utf8";
    $com = strtolower($com);
    $nu = trim($nu);
    

 //参数设置
    $key = $api_sceret;                        //客户授权key
    $customer = $api_id;                   //查询公司编号
    $param = array (
        'com' => $com,          //快递公司编码
        'num' => $nu,   //快递单号
        'phone' => $phone,                //手机号
        'from' => '',                 //出发地城市
        'to' => '',                   //目的地城市
        'resultv2' => '1'             //开启行政区域解析
    );

    //请求参数
    $post_data = array();
    $post_data["customer"] = $customer;
    $post_data["param"] = json_encode($param);
    $sign = md5($post_data["param"].$key.$post_data["customer"]);
    $post_data["sign"] = strtoupper($sign);

    $url = 'http://poll.kuaidi100.com/poll/query.do';    //实时查询请求地址

    $params = "";
    foreach ($post_data as $k=>$v) {
        $params .= "$k=".urlencode($v)."&";              //默认UTF-8编码格式
    }
    $post_data = substr($params, 0, -1);

	//print_r($post_data);die;
    //发送post请求
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_HEADER, 0);
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $result = curl_exec($ch);
    $data = json_decode($result,true);

    return $data;
    
}

 /*
     * 获取签名字符串
     * */
     function getSignContent($params)
    {
        ksort($params);
        $stringToBeSigned = "";
        $i = 0;
        foreach ($params as $k => $v) {
      
            
                if(is_array($v)){
                    $v = json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                }
                $v =str_replace($v,'/&/g', '&#38;');
                if ($i == 0) {
                    $stringToBeSigned .= "$k" . "=" . "$v";
                } else {
                    $stringToBeSigned .= "&" . "$k" . "=" . "$v";
                }
                $i++;
            
        }
        unset ($k, $v);
        return $stringToBeSigned;
    }

