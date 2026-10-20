<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class RunnerCtl extends PlatformController
{
    /**
     * Constructor
     *
     * @global string $themes 视图风格
     * @param  string $ctl 控制器目录
     * @param  string $met 控制器方法
     * @param  string $typ 返回数据类型
     * @access public
     */
    public function __construct(&$ctl, $met, $typ)
    {

        parent::__construct($ctl, $met, $typ);

    }

    public function index()
    {
        $this->render('blank');
    }


    public function lists(){
        $data = array();
        $data['items'] = array();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();

        $rs = array('member_info'=>array());
        $user_id = Zero_Perm::getUserId();

        if($user_id){
            $rs['base'] = Zero_Perm::getUserRow();


            $User_InfoModel = User_InfoModel::getInstance();
            $rs['member_info'] = $User_InfoModel->getOne($rs['base']['user_id']);

            //查询出所有订单
            $Order_BaseModel = Order_BaseModel::getInstance();
            $Order_InfoModel = Order_InfoModel::getInstance();
            $Store_BaseModel = Store_BaseModel::getInstance();
            $Order_DeliveryAddressModel = Order_DeliveryAddressModel::getInstance();            //获取收货地址

            //查询条件
            $info_row = array();
            //$info_row['runner_state_id']    = StateCode::RUNNER_ORDER_STATE_OFF;   //已接单
            $info_row['runner_id']          = $user_id;                            //骑手user_id

            $search_info = s('search_info');
            if($search_info){
                //判断是订单搜索还是商家搜索
                $order_start = substr($search_info, 0, 2);

                if($order_start === 'DD'){
                    $info_row['order_id']          = $search_info;
                }else{
                    $store_row = array();
                    $store_row['store_name:LIKE'] = '%'. $search_info .'%';
                    $store_base_search = $Store_BaseModel->find($store_row);

                    $store_id_list = array_column($store_base_search, 'store_id');
                    $info_row['store_id:IN'] = $store_id_list;

                }
            }


            $data = $Order_InfoModel->getLists($info_row, $sort, $page, $rows);

            foreach ($data['items'] as $key=>$val){

                //收货地址
                $delivery_address = $Order_DeliveryAddressModel->getOne($val['order_id']);
                $data['items'][$key]['delivery_address'] = $delivery_address;
                $data['items'][$key]['buy_user_address'] = $delivery_address['da_province'].$delivery_address['da_city'].$delivery_address['da_county'].$delivery_address['da_address'];



                $store_base = $Store_BaseModel->getOne($val['store_id']);
                $data['items'][$key]['store_base'] = $store_base;

                if($val['runner_state_id'] == StateCode::RUNNER_ORDER_STATE_OFF){
                    $data['items'][$key]['runner_state_name'] = '已接单/待取货';
                }
                if($val['runner_state_id'] == StateCode::RUNNER_ORDER_STATE_RECEIVE){
                    $data['items'][$key]['runner_state_name'] = '已接单/已取货';
                }
                if($val['runner_state_id'] == StateCode::RUNNER_ORDER_STATE_SER){
                    $data['items'][$key]['runner_state_name'] = '已作废/已取消';
                }
                if($val['runner_state_id'] == StateCode::RUNNER_ORDER_STATE_OK){
                    $data['items'][$key]['runner_state_name'] = '已接单/已完成';
                }
            }


            //查询出 已完成 待取件 派送中的订单数量

            //待取件
            $runner_order_off = $Order_InfoModel->find(array('runner_id'=>$user_id, 'runner_state_id'=>StateCode::RUNNER_ORDER_STATE_OFF));
            //已完成
            $runner_order_ok = $Order_InfoModel->find(array('runner_id'=>$user_id, 'runner_state_id'=>StateCode::RUNNER_ORDER_STATE_OK));
            //配送中
            $runner_order_receive = $Order_InfoModel->find(array('runner_id'=>$user_id, 'runner_state_id'=>StateCode::RUNNER_ORDER_STATE_RECEIVE));

            $data['runner_order_off'] = count($runner_order_off);
            $data['runner_order_ok'] = count($runner_order_ok);
            $data['runner_order_receive'] = count($runner_order_receive);
            //排序
//            $runner_rob_time = array_column($data['items'], 'runner_rob_time');
//            array_multisort($runner_rob_time, SORT_DESC, $data['items']);
//            array_values($data['items']);

        }
//
        $data['base'] = $rs;


        $this->render('default', $data);
    }

    //接单系统列表
    public function listsRob(){
        $data = array();
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();
        $sort['order_time'] = 'DESC';
        $state_type = s('state_type');

        $rs = array('member_info'=>array());
        $user_id = Zero_Perm::getUserId();
        $data['items'] = array();
        $rs['base'] = Zero_Perm::getUserRow();
        if($user_id && $rs['base']['runner_state'] == StateCode::RUNNER_STATE_PASS && $rs['base']['user_runner'] == StateCode::RUNNER_TYPE_NORMAL){

            $User_InfoModel = User_InfoModel::getInstance();
            $rs['member_info'] = $User_InfoModel->getOne($rs['base']['user_id']);

            //查询出所有订单
            $Order_BaseModel = Order_BaseModel::getInstance();
            $Order_InfoModel = Order_InfoModel::getInstance();
            $Order_DeliveryAddressModel = Order_DeliveryAddressModel::getInstance();            //获取收货地址
            $Store_BaseModel = Store_BaseModel::getInstance();
            $Store_InfoModel = Store_InfoModel::getInstance();
            $User_BaseModel = User_BaseModel::getInstance();
            //查询条件
            $info_row = array();
            $time = time();
            //卖家待发货/待骑手接单订单
            $info_row['order_state_id'] = StateCode::ORDER_STATE_WAIT_SHIPPING;

            //查询商家备货时间处理 当前时间大于备货时间才可以进行数据处理操作 stock_up_time
            $info_row['stock_up_time:<='] = $time;
            //
            $info_row['runner_state_id'] = StateCode::RUNNER_ORDER_STATE_NO;   //待抢单

            if($state_type){
                if($state_type == 1){
                    $info_row['runner_state_id'] = StateCode::RUNNER_ORDER_STATE_NO;   //待抢单
                }
                if($state_type == 2){
                    $info_row['runner_state_id'] = StateCode::RUNNER_ORDER_STATE_OFF;   //已接单/待取货
                    $info_row['runner_id'] = $user_id;
                }
                if($state_type == 3){
                    $info_row['runner_state_id'] = StateCode::RUNNER_ORDER_STATE_RECEIVE;   //已取货/待送达
                    $info_row['runner_id'] = $user_id;
                }
            }

            $data = $Order_InfoModel->getLists($info_row, $sort, $page, $rows);

//            $data['ip'] = $this->get_client_ip();
//            if($this->get_client_ip()){
//                $ip =  $this->get_client_ip();
//            }else{
//                $ip = $this->getIp();
//            }
//
//            $data['ips'] = file_get_contents('https://apis.map.qq.com/ws/location/v1/ip?ip='.$ip.'&key=D7ABZ-QT6C6-N3OSG-MDWPA-PHHIT-6LBZB');
//            $data['ip'] = $ip;
            file_put_contents('77.txt', json_encode($data));

            if($data['items']){

                foreach ($data['items'] as $info_key=>$info_val){

                    $base = $Order_BaseModel->getOne($info_val['order_id']);
                    $data['items'][$info_key]['order_base'] = $base;           //order_base
                    //收货地址
                    $delivery_address = $Order_DeliveryAddressModel->getOne($info_val['order_id']);
                    $data['items'][$info_key]['delivery_address'] = $delivery_address;
                    $data['items'][$info_key]['buy_user_address'] = $delivery_address['da_province'].$delivery_address['da_city'].$delivery_address['da_county'].$delivery_address['da_address'];

                    //店铺信息
                    $store_base = $Store_BaseModel->getOne($info_val['store_id']);
                    $data['items'][$info_key]['store_base'] = $store_base;
                    $data['items'][$info_key]['store_address'] = $store_base['store_area'].$store_base['store_address'];
                    $data['items'][$info_key]['store_info'] = $Store_InfoModel->getOne($store_base['store_id']);
                    $data['items'][$info_key]['store_user_base'] = $User_BaseModel->getOne($store_base['user_id']);


                    //获取卖家与买家距离

                    $city=$delivery_address['da_province'].$delivery_address['da_city'].$delivery_address['da_county'];
//              $city=$data['delivery']["da_city"];
                    //地址
                    $address=$delivery_address['da_address'];
                    if(strpos($address,"省") !== false){
                        $address = substr($address,strripos($address,"省"));
                    }
                    if(strpos($address,"市") !== false){
                        $address = substr($address,strripos($address,"市"));
                    }
                    if(strpos($address,"区") !== false){
                        $address = substr($address,strripos($address,"区"));
                    }

                    $address2=$data['items'][$info_key]['store_address'];
                    $shen = "";
                    $shi = "";
                    if(strpos($address2,"省") !== false){
                        $shen =  substr($address2,0,strpos($address2,"省"))."省";
                        $address2 = substr($address2,strripos($address2,"省"));
                        $address2 = str_replace("省","",$address2);

                    }
                    if(strpos($address2,"市") !== false){
                        $shi =  substr($address2,0,strpos($address2,"市"))."市";
                        $address2 = substr($address2,strripos($address2,"市"));
                        $address2 = str_replace("市","",$address2);
                    }
                    if(strpos($address2,"区") !== false){
                        $address2 = substr($address2,strripos($address2,"区"));
                        $address2 = str_replace("区","",$address2);
                    }

                    //var_dump($address);exit;
                    $address3 = $address;
                    $address=$this->splitUtf8($address);
                    $address2=$this->splitUtf8($address2);
                    //用户经纬度
                    $data_O=$this->getLatLng($address,$delivery_address['da_province']);
                    $data['delivery']['da_lat']=isset($data_O['lat']) ? $data_O['lat'] :  $store_base['store_latitude'];
                    $data['delivery']['da_lng']=isset($data_O['lng']) ? $data_O['lng'] : $store_base['store_longitude'];
                    sleep(range(0,3));
                    $data_1=$this->getLatLng($address2,$shen != "" ? $shen : $shi);
                    $data1['delivery']['da_lat']=isset($data_1['lat']) ? $data_1['lat'] :  $store_base['store_latitude'];
                    $data1['delivery']['da_lng']=isset($data_1['lng']) ? $data_1['lng'] : $store_base['store_longitude'];
                    sleep(range(0,3));
                    //$buy_distance = $this->getDistance($data['delivery']['da_lat'], $data['delivery']['da_lng'], $store_base['store_latitude'], $store_base['store_longitude']);
                    //$buy_distance = $this->getDistance($data['delivery']['da_lat'], $data['delivery']['da_lng'], $data1['delivery']['da_lat'], $data1['delivery']['da_lng']);
                    $address = $this->txMap_to_bdMap($delivery_address['da_lat'], $delivery_address['da_lng']);
                    $buy_distance = $this->getDistance_three($address['lat'], $address['lng'], $store_base['store_latitude'], $store_base['store_longitude']);
                    $data['items'][$info_key]['buy_distance2'] = $shen.$shi;

                    ;
                    $data['items'][$info_key]['buy_distance'] = $buy_distance;




                    //获取当前位置与店铺距离
                    $store_distance = $this->getDistance($store_base['store_latitude'], $store_base['store_longitude']);
                    $data['items'][$info_key]['store_distance'] = $store_distance;

                    $data['items'][$info_key]['runner_user_id'] = $user_id;


                }
            }


            //排序 卖家到卖家距离大小
            $distance = array_column($data['items'], 'buy_distance');
            array_multisort($distance, SORT_ASC, $data['items']);
            array_values($data['items']);

        }
        $data['base'] = $rs;


        $this->render('default', $data);
    }

    function getLatLng($address='',$city='')
    {
        header('content-type: text/html; charset=utf-8');
        $result = array();
        $url ="http://apis.map.qq.com/ws/place/v1/suggestion/?region=$city&keyword=$address&key=D7ABZ-QT6C6-N3OSG-MDWPA-PHHIT-6LBZB&region_fix=1";
        $data = file_get_contents($url);
        $data = json_decode($data,true);
        $result['url'] = $url;
        if (!empty($data) && $data['status'] == 0) {
            $result['lat'] = $data['data'][0]['location']['lat'];
            $result['lng'] = $data['data'][0]['location']['lng'];
            $data2 = $this->txMap_to_bdMap($data['data'][0]['location']['lat'],$data['data'][0]['location']['lng']);
            $result['lat'] = $data2['lat'];
            $result['lng'] = $data2['lng'];
            $result['result'] = $data;
            return $result;//返回经纬度结果
        }else{
            $result['lat'] = 0;
            $result['lng'] = 0;
            return $result;//返回经纬度结果
        }

    }

    function txMap_to_bdMap($lat,$lng){
        $x_pi = 3.14159265358979324 * 3000.0 / 180.0;
        $x = $lng;
        $y = $lat;
        $z =sqrt($x * $x + $y * $y) + 0.00002 * sin($y * $x_pi);
        $theta = atan2($y, $x) + 0.000003 * cos($x * $x_pi);
        $lng = $z * cos($theta) + 0.0065;
        $lat = $z * sin($theta) + 0.006;
        return array('lng'=>$lng,'lat'=>$lat);
    }


    public function getDistance_three($lat1=0,$lng1=0,$lat2=0,$lng2=0)
    {
        $result = array();
        $result['distance'] = 0.00;//距离 公里
        $result['duration'] = 0.00;//时间 分钟
        $ak = 'ZU1ldcY0cvDp4CpZVIHHu4j6hfHDFxUT';
        $url = 'http://api.map.baidu.com/routematrix/v2/riding?output=json&origins='.$lat1.','.$lng1.'&destinations='.$lat2.','.$lng2.'&ak='.$ak.'&tactics=11';
        $data = file_get_contents($url);
        $data = json_decode($data,true);
        if (!empty($data) && $data['status'] == 0) {
            $result['distance'] = $data['result'][0]['distance']['text'];
            $result['duration'] = $data['result'][0]['duration']['text'];
        }
        $result['distance'] = str_replace("公里","",$result['distance']);
        $result['distance'] = str_replace("米","",$result['distance']);
        return $result['distance'];
        return $result;
    }


    function getLatLng2($address='',$city='')
    {
        header('content-type: text/html; charset=utf-8');
        $result = array();
        //$url ="http://api.map.baidu.com/reverse_geocoding/v3/?address=".$address."&city=".$city."&ak="."qTx4y93e0GhF7xN3f8IifaMyCnFlHdgb";
        $url ="http://api.map.baidu.com/geocoder/v2/?callback=renderOption&output=json&address=".$address."&city=".$city."&ak="."Yi9XWlwa7sUGSuKGDiPBrS261bMeu6YF&callback=initialize";
        $data = file_get_contents($url);
        $data = str_replace('initialize&&initialize(', '', $data);
        //var_dump($data);exit;
        $data = str_replace(')', '', $data);
        $data = json_decode($data,true);
        if (!empty($data) && $data['status'] == 0) {
            $result['lat'] = $data['result']['location']['lat'];
            $result['lng'] = $data['result']['location']['lng'];
            return $result;//返回经纬度结果
        }else{
            return null;
        }

    }

    function splitUtf8($string, $len = 1) {
        return $string;
        $start  = 0;
        $strlen = mb_strlen($string);
        while ($strlen) {
            $array[] = mb_substr($string, $start, $len,"utf8");
            $string  = mb_substr($string, $len, $strlen,"utf8");
            $strlen  = mb_strlen($string);
        }

        $in_str = ['栋',
            '单元',
            '楼号',
            '号',
            '楼',
            '室','0','1','2','3','4','5','6','7','8','9','10',
            '一','二', '三', '四', '五', '六', '七', '八', '九', '十'
        ];


        foreach ($array as $key=>$val){
            if(in_array($val ,$in_str)){
                unset($array[$key]);
            }
        }

        $imStr = implode(',', $array);
        return  str_replace(",","",$imStr);
    }


    /**
     * 抢单
     */
    public function robberyOrder(){
        $data = array();
        $rs_row = array();
        $order_id = s('order_id');

        $user_id = Zero_Perm::getUserId();
        //判断是否是骑手并且审核通过

        if($user_id && $order_id && $this->isRunnerState($user_id)) {

            $Order_InfoModel = Order_InfoModel::getInstance();
            $order_info = $Order_InfoModel->getOne($order_id);

            //订单尚未被抢
            if($order_info['runner_state_id'] == StateCode::RUNNER_ORDER_STATE_NO) {
                //可以用redis 队列 此处暂时不用
                $Order_BaseModel = Order_BaseModel::getInstance();

                //当前时间
                $time = time();
                $datetime = date('Y-m-d H:i:s', $time);

                $info_edit_row = array();
                $info_edit_row['runner_rob_time'] = $datetime;
                $info_edit_row['runner_id'] = $user_id;
                $info_edit_row['runner_state_id'] = StateCode::RUNNER_ORDER_STATE_OFF;    //已抢单/待取货


                $Order_InfoModel->sql->startTransactionDb();

                //修改info表
                $flag = $Order_InfoModel->edit($order_id, $info_edit_row);

                if (false === check_rs($flag, $rs_row)) {
                    throw new Zero_Exception_Db(__('抢单失败!'));
                }

                //修改base表
                $base_edit_row = array();
                $base_edit_row['runner_id'] = $user_id;
                $flag = $Order_InfoModel->edit($order_id, $base_edit_row);

                if (false === check_rs($flag, $rs_row)) {
                    throw new Zero_Exception_Db(__('抢单失败!'));
                }

                //提交
                if(is_ok($rs_row) && $Order_InfoModel->sql->commitDb()){
                    $msg = '抢单成功！';
                    $status = 200;

                    $data['order_id'] = $order_id;
                }else{
                    $Order_InfoModel->sql->rollBackDb();
                    $msg = '抢单失败！';
                    $status = 250;
                }

            }else{
                $msg = '哎呀！手慢了！';
                $status = 260;
            }
        }else{
            $msg = '抢单失败！！！';
            $status = 250;
        }



        $this->render('default', $data, $msg ,$status);
    }

    /**
     * 判断是否是骑手并且审核通过
     * 是否有未到店取货订单 如果有 禁止抢单  (待议)
     * @param $user_id
     */
    public function isRunnerState($user_id, $orderId = null){

        $flag = false;

        $User_BaseModel = User_BaseModel::getInstance();
        $user_base = $User_BaseModel->getOne($user_id);

        //是骑手 且 审核通过
        if($user_base['runner_state'] == StateCode::RUNNER_STATE_PASS && $user_base['user_runner'] == StateCode::RUNNER_TYPE_NORMAL){

            $flag = true;

        }

        //是否有未到店取货订单 如果有 禁止抢单  (待议)
        if($flag){

        }


        return $flag;
    }



    /**
     * 抢单之前查询订单状态
     * @param $orderId
     */
    public function searchOrderState($orderId = null){

        $data = array();

        if(s('order_id')){
            $order_id = s('order_id');
        }else{
            $order_id = $orderId;
        }

        $user_id = Zero_Perm::getUserId();

        if($user_id && $order_id){
            $Order_InfoModel = Order_InfoModel::getInstance();
            $order_info = $Order_InfoModel->getOne($order_id);


            if($order_info['runner_state_id'] == StateCode::RUNNER_ORDER_STATE_NO){
                $msg = '订单未接单!可以抢单';
                $status = 200;
            }else{
                $msg = '订单已被抢';
                $status = 255;
            }



        }else{
            $msg = '操作失败';
            $status = 250;
        }

        $this->render('default', $data, $msg ,$status);
    }



    /*
     * 商家确认骑手到店取货
     */
    public function storeRunnerOk(){
        $data = array();

        $order_id = s('order_id');

        //权限判断
        $user_id = Zero_Perm::getUserId();

        $Order_BaseModel = Order_BaseModel::getInstance();
        $row = $Order_BaseModel->getOne($order_id);

        $Order_InfoModel = Order_InfoModel::getInstance();

        //商家访问
        $store_id = Zero_Perm::getStoreId();
        if ($store_id && $store_id == $row['store_id']) {


            $flag = $Order_InfoModel->edit($order_id, array("runner_state_id"=>StateCode::RUNNER_ORDER_STATE_RECEIVE,'runner_receive_time'=>date('Y-m-d H:i:s', time())));

            if($flag){
                $msg = '操作成功';
                $status = 200;
            }else{
                $msg = '操作失败';
                $status = 250;
            }

        }else{
            $msg = '操作失败';
            $status = 250;
        }


        $this->render('default', $data, $msg ,$status);
    }



    //根据经纬度获取两地距离
    public function getDistance($lat_two, $lng_two, $lat_one = 31.13076, $lng_one = 121.39556){
        $radLat1 = deg2rad($lat_one);  //当前地址 纬度
        $radLat2 = deg2rad($lat_two);  //目标地址 纬度
        $radLng1 = deg2rad($lng_one);  //当前地址 经度
        $radLng2 = deg2rad($lng_two);  //目标地址 经度
        $a = $radLat1 - $radLat2;//两纬度之差,纬度<90
        $b = $radLng1 - $radLng2;//两经度之差纬度<180
        $s_distance = 2*asin(sqrt(pow(sin($a/2),2) + cos($radLat1)*cos($radLat2)*pow(sin($b/2),2)))*6378.137;
        return round($s_distance,2);  //单位km
    }



    //NGINX
    function get_client_ip()
    {
        $ip = null;
        if (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
            $ip = trim(current($ip));
        }
        return $ip;
    }

    //ALL
    function getIp()
    {
        if ($_SERVER["HTTP_CLIENT_IP"] && strcasecmp($_SERVER["HTTP_CLIENT_IP"], "unknown")) {
            $ip = $_SERVER["HTTP_CLIENT_IP"];
        } else {
            if ($_SERVER["HTTP_X_FORWARDED_FOR"] && strcasecmp($_SERVER["HTTP_X_FORWARDED_FOR"], "unknown")) {
                $ip = $_SERVER["HTTP_X_FORWARDED_FOR"];
            } else {
                if ($_SERVER["REMOTE_ADDR"] && strcasecmp($_SERVER["REMOTE_ADDR"], "unknown")) {
                    $ip = $_SERVER["REMOTE_ADDR"];
                } else {
                    if (isset ($_SERVER['REMOTE_ADDR']) && $_SERVER['REMOTE_ADDR'] && strcasecmp($_SERVER['REMOTE_ADDR'],
                            "unknown")
                    ) {
                        $ip = $_SERVER['REMOTE_ADDR'];
                    } else {
                        $ip = "unknown";
                    }
                }
            }
        }
        return ($ip);
    }







    //骑手钱包
    public function amount(){
        $data = array();

        $data = array();

        $rs = array('member_info'=>array());
        $user_id = Zero_Perm::getUserId();

        if($user_id){
            $rs['base'] = Zero_Perm::getUserRow();

            $User_InfoModel = User_InfoModel::getInstance();
            $rs['member_info'] = $User_InfoModel->getOne($rs['base']['user_id']);





        }





        $data['items'] = array();
        $data['base'] = $rs;


        $this->render('default', $data);
    }

}
?>