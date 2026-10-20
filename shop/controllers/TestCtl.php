<?php
include_once LIB_PATH . "/Print/Model/XyPrint.php";
include_once LIB_PATH . "/HttpUtil/Request.php";
include_once LIB_PATH . "/Api/icbc/IcbcService.php";
include_once LIB_PATH .'/Sign.php';
set_time_limit(300); // 设置超时时间为 30 秒

class TestCtl extends PlatformController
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


    public function ss(){

        $baseUrl = "https://webapi.qa.partcommunity.com/cgi-bin/cgi2pview.exe";
        $request_url = 'https://webapi.qa.partcommunity.com/cgi-bin/cgi2pview.exe?cgiaction=download&downloadflags=zip&format=AUTOCADELECTRICALMDBFILE&part={punch_plastic/straight_ejector_pins/extra_straight_ejector_pins_l_dimension_type/ephvl.prj},{MATERIAL=SKH51 59-61HRC},{CODE=EPHVL},{P=0.4},{L=33.00},{T=4}&firm=punch&apikey=0d156aff20a845c2a7de55b76a596e8a';

        //解析 URL 为各个部分
        $parsedUrl = parse_url($request_url);

        //提取查询字符串部分并解析为参数数组
        parse_str($parsedUrl['query'], $params);

        $queryParamString = '';
        foreach ($params as $key => $value) {
            $queryParamString .= "&{$key}={$value}";
        }

        print_r($params);die;
        // 移除第一个 '&' 字符（如果存在）
        $queryParamString = trim($queryParamString, '&');
        $fullUrl = "{$baseUrl}?{$queryParamString}";

        $part = urlencode('{punch_plastic/straight_ejector_pins/extra_straight_ejector_pins_l_dimension_type/ephvl.prj}'); // 但在这个例子中，服务器可能不需要对这部分进行 URL 编码
        $material = urlencode('SKH51 59-61HRC'); // 同理，这里也可能不需要编码，取决于服务器
        $fullUrl = "https://webapi.qa.partcommunity.com/cgi-bin/cgi2pview.exe?cgiaction=download&downloadflags=zip&format=AUTOCADELECTRICALMDBFILE&part={$part},{MATERIAL={$material}},{CODE=EPHVL},{P=0.2},{L=34.00},{T=4}&firm=punch&apikey=0d156aff20a845c2a7de55b76a596e8a";
        // 注意：上面的 URL 仍然不是完全正确的，因为参数格式中的花括号和逗号分隔不是标准的查询字符串格式。
        // 正确的 URL 应该完全按照服务器期望的格式来构建。
        // 在这个例子中，由于我们没有服务器的确切文档，我们只能猜测格式。
        // 最安全的方法是直接复制和粘贴服务器提供的 URL 示例，并用 PHP 变量替换其中的动态部分。

        // 由于参数格式的非标准性，上面的尝试可能都不正确。正确的做法可能是这样的：
        // echo $fullUrl;


        // 注意：上面的代码仍然是一个猜测，因为参数格式的非标准性使得我们很难准确地构建 URL。
        // 最安全的方法是直接复制服务器提供的 URL 示例，并根据需要替换其中的动态部分。
        // 在这个特定的例子中，由于我们没有服务器的确切文档，因此无法提供一个 100% 正确的解决方案。

        // 使用 cURL 发起请求
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $fullUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

        $response = curl_exec($ch);
        if (curl_errno($ch)) {
            echo 'cURL Error: ' . curl_error($ch);
        } else {
            // 处理响应数据
            //echo $response;
        }

        print_r($response);die;

        curl_close($ch);

    }

    public function a(){
        $clientId = "4004627624";
        $clientSecret = "904627556582";
        $printer = new XyPrint($clientId,$clientSecret);

        $order_id = "CA-20211116-0003";
        $orderBaseModel = new Catering_Order_BaseModel();
        $order_data = $orderBaseModel->getOne( $order_id );

        $orderItemModel = new Catering_Order_ItemModel();
        $item_data  = $orderItemModel->find(array('order_id' => $order_id ));

        $store_id = $order_data['store_id'];
        $storeBaseModel = new Catering_Store_BaseModel();
        $store_data = $storeBaseModel->getOne( $store_id );

        $content = array();
        $content['type'] = 'MALL';
        $content['name'] = $store_data['store_name'];
        $content['order_id'] = $order_id;//32

        $body = array();

        foreach ($item_data as $key => $item ) {
            $body[] = array($item['item_name'],$item['order_item_quantity'],$item['order_item_price']);
        }

        $content['body'] = $body;
        $content['total_money'] = $order_data['order_amount'];
        $content['discount_money'] = $order_data['order_discount_amount'];
        $content['pay_money'] = $order_data['order_payment_amount'];
        $content['order_remark'] = $order_data['order_remark'] ? $order_data['order_remark'] : '';

        $delivery = Catering_Order_DeliveryModel::getInstance()->getOne($order_id);
        $content['da_name'] = $delivery['da_name'];
        $content['da_mobile'] = $delivery['da_mobile'];
        $printer->to_print($content);

        die();
    }

    public function b(){

        $order_id = "DD-20210105-0001";
        $balance = GeneralFactory::create('Balance');
        $flag = $balance->agentPay($order_id);

        var_dump($flag);die();
    }

    public function c(){
        $userBalance = User_BalanceModel::getInstance();
        var_dump($userBalance);die();
    }


    public function d(){
        $return_id = 'TH-20210106-0001';
        $return_rows = Order_ReturnModel::getInstance()->get($return_id);

        Order_ReturnModel::getInstance()->doRefund($return_rows);
    }

    public function e(){
        $WebPush = new WebPush();
        $data = [
            'method' => 'orderDispatch',
            'uid' => 10001,
            'data' => [
                'order_id' => "DD-123456"
            ]
        ];
        $res = $WebPush->push($data);
        var_dump($res);
        die();
    }

    public function f(){
        $data = [
            'user_id' => 10001,
            'user_account' => 'admin',
            'add_time' => get_datetime()
        ];
        $flag = Base_CustomServiceModel::getInstance()->add($data);
        var_dump($flag);
        die();
    }

    public function g(){
        $url                = Zero_Registry::get('base_url').'/offline.php';
        $Base_AppModel = new Base_AppModel();
        $app_row  = $Base_AppModel->getOne(104);
        $app_id = $app_row['app_id'];
        $app_key = $app_row['app_key'];
        $formvars           = array();
        $formvars['app_id_from'] = $app_id;
        $url     = sprintf('%s?ctl=%s&met=%s&typ=%s', $url, 'Api_Order_List', 'lists', 'json');
        $init_rs = get_url_with_encrypt($app_key, $url, $formvars);


    }

    public function h(){
        $item_id = 222;
        $productItemModel = Product_ItemModel::getInstance();
        $res = $productItemModel->updateStock($item_id);
        var_dump($res);
        die();
    }

    public function i(){
        $data = Base_MenuModel::getInstance()->find(['menu_role' => 2,'menu_parent_id' => 20]);
        $data = Base_MenuModel::getInstance()->find(['menu_parent_id' => array_column_unique($data,'menu_id')]);
        $data = Base_MenuModel::getInstance()->find(['menu_parent_id' => array_column_unique($data,'menu_id')]);

        foreach ($data as $item){
            $row = [
                'rights_id' => $item['rights_id'],
                'rights_name' => $item['menu_name'],
                'rights_parent_id' => substr($item['menu_parent_id'],0,4),
                'rights_remark' => $item['menu_name']
            ];

           
            if($item['menu_enable']){
                $flag = Store_EmployeeRightsBaseModel::getInstance()->add($row);
            }
            var_dump($flag);
        }
    }

    public function aaa(){
        $fp = fopen(ROOT_PATH.'/66.txt', "w+");
        
        if(flock($fp, LOCK_EX | LOCK_NB)) { //进行排他型锁定
            
            fwrite($fp, "lock success\n");
            fflush($fp); //flush output before releasing the lock
            //flock($fp, LOCK_UN); //释放锁定
            for ($i=0; $i <10000000 ; $i++) { 
                echo 1;
            }
            
        } else {
            echo "文件正在被其他进程占用";
        }

        fclose($fp);
    }

    public function number(){
       $Payment_ChannelModel = new Payment_ChannelModel();
       $column_row = array();
       $column_row['payment_channel_code'] ='alipay';
       $payment_row = $Payment_ChannelModel->findOne($column_row);
       $user_parent_id = User_BaseModel::getSourceUserId();
       var_dump($user_parent_id);die;

    }
    public function j(){
        $url = "https://www.kaishenglan.com/shop/api/user_passport.php";
        $data = [
            'loginName'=>'17638305380',
            'type'=>1
        ];
        $signC = new Sign();
        $sign = $signC->sign_build($data);

       $data['sign'] = $sign;
       //Zero_Log::log($data, 'GovApiRequest', Zero_Log::INFO);
       $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_POST, 1);
        curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($curl, CURLOPT_HEADER, 0);
        curl_setopt($curl, CURLOPT_HTTPHEADER,array(
            'Content-Type: application/x-www-form-urlencoded'
        ));

        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        $res = curl_exec($curl);
       
       // Zero_Log::log($res, 'GovApiRes', Zero_Log::INFO);
        var_dump(json_decode($res, true));die;
    }

    public function aa(){
        $rs = rand(1000, 9999);
        $cache = Zero_Cache::create('verify_code');

        $cache->save($rs,$cache_key);
    }

    public function bb(){
        $returnId = "TH-20220120-0002";
        $returnId = s('return_id');
        if($returnId){
            $return_rows = Order_ReturnModel::getInstance()->get([$returnId]);
            $flag = Consume_TradeModel::getInstance()->doRefund($return_rows);
            var_dump($flag);die();
        }

        if(Zero_Perm::getUserId() == "10001"){
            var_dump();
        }

    }

    public function cc(){
        $res = IcbcService::h5payv3();
    }
    public  function  test(){
        $column_row = [] ;
        $data = Exam_UserModel::getInstance()->getLists($column_row, [], 1, 100);

        print_r( $data);
        die ;
    }

    public function YYT()
    {
        Product_YiYaTongSpuModel::getInstance()->getSpuBySpuIDs();
        //Base_YYTProductBrandModel::getInstance()->getBrand();
        //Product_YiYaTongSpuModel::getInstance()->getSkuData('1478925483308531713');
        //YiYaTong::getRegionByCodeOpen();
    }

    public function syncImage()
    {
        $product_detail_rows = Product_DetailModel::getInstance()->find(['product_id:>' => 767]);
        if($product_detail_rows){
            foreach ($product_detail_rows as $product_detail_row){
                $product_id = $product_detail_row['product_id'];
                $product_base = Product_BaseModel::getInstance()->getOne($product_id);

                if($product_base['sku_ids']){
                    $plantform_product_sku_row = Product_YiYaTongSkuModel::getInstance()->getOne($product_base['sku_ids']);

                    $plantform_product_spu_row = Product_YiYaTongSpuModel::getInstance()->getOne($plantform_product_sku_row['spuId']);

                    $product_image_str  = $plantform_product_spu_row['detailImgList'];
                    $product_image_rows = explode(",", $product_image_str);


                    $html = '';
                    foreach ($product_image_rows as $url) {
                        $html .= sprintf('<img src="%s" alt="Image">',htmlspecialchars($url));
                    }

                    //print_r($html);die;

                    $flag = Product_DetailModel::getInstance()->edit($product_detail_row['product_id'], array('product_detail' => $html));
                }



            }
        }

    }


    public function imageHtml()
    {
        $product_detail_rows = Product_DetailModel::getInstance()->find(['product_id:>' => 767]);
        if($product_detail_rows){
            foreach ($product_detail_rows as $product_detail_row){
                $product_image_str  = $product_detail_row['product_detail'];
                $product_image_rows = explode(",", $product_image_str);
                $html = '';
                foreach ($product_image_rows as $url) {
                    $html .= sprintf('<img src="%s" alt="Image" style="width:100%;">', htmlspecialchars($url));
                }

                $flag = Product_DetailModel::getInstance()->edit($product_detail_row['product_id'], array('product_detail' => $html));
            }
        }

    }

    public function district()
    {
        Base_DistrictModel::getInstance()->getYYTDistrict();
        //YiYaTong::getRegionByCodeOpen("310000");
    }


    public function districtJson()
    {

        $Base_DistrictModel = Base_DistrictModel::getInstance();

        $district_row = array();

        $province_rows = $Base_DistrictModel->find(array('district_level'=>1));

        $province_key = 0;
        foreach($province_rows as $key=>$value)
        {
            $district_row[$province_key]['name'] = $value['district_name'];
            $district_row[$province_key]['code'] = $value['district_id'];

            $city_rows = $Base_DistrictModel->find(array('district_level'=>2,'district_parent_id'=>$value['district_id']));
            if($city_rows)
            {
                $city_key = 0;
                foreach($city_rows as $kk=>$vv)
                {
                    $district_row[$province_key]['city'][$city_key]['name'] = $vv['district_name'];
                    $district_row[$province_key]['city'][$city_key]['code'] = $vv['district_id'];

                    $area_rows = $Base_DistrictModel->find(array('district_level'=>3,'district_parent_id'=>$vv['district_id']));
                    if($area_rows)
                    {
                        $area_key = 0;
                        foreach($area_rows as $k=>$v)
                        {
                            $district_row[$province_key]['city'][$city_key]['area'][$area_key]['name'] = $v['district_name'];
                            $district_row[$province_key]['city'][$city_key]['area'][$area_key]['code'] = $v['district_id'];


                            $street_rows = $Base_DistrictModel->find(array('district_level'=>4,'district_parent_id'=>$v['district_id']));
                            if($street_rows)
                            {
                                $street_key = 0;
                                foreach($street_rows as $kkk=>$vvv)
                                {
                                    $district_row[$province_key]['city'][$city_key]['area'][$area_key]['street'][$street_key]['name'] = $vvv['district_name'];
                                    $district_row[$province_key]['city'][$city_key]['area'][$area_key]['street'][$street_key]['code'] = $vvv['district_id'];
                                    $street_key++;
                                }
                            }
                            else
                            {
                                $district_row[$province_key]['city'][$city_key]['area'][$area_key]['street'] = array();
                            }

                            $area_key++;
                        }
                    }
                    else
                    {
                        $district_row[$province_key]['city'][$city_key]['area'] = array();
                    }

                    $city_key++;
                }
            }
            else
            {
                $district_row[$province_key]['city'] = array();
            }


            $province_key++;

        }

        $str =  json_encode($district_row,JSON_UNESCAPED_UNICODE);
        try{
            $flag = file_put_contents('area.js',$str);
            echo $str;die;
        }
        catch (Exception $exception)
        {
            print_r($exception);die;
        }


    }




    public function wy(){
        WY_WYSkuModel::getInstance()->getGoodsSkuID();
    }


    public function order(){
        $order_id = 'DD-20260524-0006';

        //LogicFactory::createOrder($order_id);
        //LogicFactory::confirmOrder($order_id,4);


        BenLai_OrderModel::getInstance()->getLogisticsCompanyList();
    }

    public function wyInitial(){

        //WY_WY::initial();

        WY_WYCallBack::getInstance()->getLists();

    }


    public function blInitial(){

        //http://139.196.205.72/wenxin_uat/index.php?ctl=Test&met=blInitial

        //BenLai_ProductCategoryModel::getInstance()->syncCategory();
        //BenLai_ProductIdModel::getInstance()->syncProductIds();
        BenLai_ProductModel::getInstance()->syncAllProduct();


        echo "success";die;

    }


    public function cancelOrder(){

        //http://139.196.205.72/wenxin_uat/index.php?ctl=Test&met=blInitial

        //BenLai_ProductCategoryModel::getInstance()->syncCategory();
        //BenLai_ProductIdModel::getInstance()->syncProductIds();
        //BenLai_ProductModel::getInstance()->syncAllProduct();

        //$res = BenLai_OrderModel::getInstance()->cancelOrder('DD-20260528-0005');

        print_r($res);die;
        echo "success";die;

    }

    public function wuliu(){

        BenLai_OrderModel::getInstance()->queryBox('W00000178589213-1');

        echo "success";die;

    }


}
