<?php
if (!defined('ROOT_PATH')){exit('No Permission');}
/**
 * @author
 */
class BenLai_OrderModel extends Zero_Model
{
    public $_cacheName       = 'benlai';
    public $_tableName       = 'benlai_order_base';
    public $_tablePrimaryKey = 'id';
    public $_useCache        = false;


    public $fieldType = array();
    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'benlai_order_base_cond' => array(
            'id'            => null,
            'out_trade_no'  => null,
            'trade_no'      => null,
            'order_id'      => null,
            'order_status'  => null,
            'receive_phone' => null,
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

    /*
    订单部分发货
    $out_trade_no   内部订单号
    $order_id   本来订单号
    */
    public function orderPartSend($out_trade_no,$order_id,$order_status,$order_status_remark){
        $rs_row = array();

        if($out_trade_no && $order_id  && $order_status == 'ORDER_STATUS_EXPRESS_PART'){

            $Order_InfoModel = Order_InfoModel::getInstance();
            $Order_InfoModel->sql->startTransactionDb();

            $field = array();
            $field['order_status']        = $order_status;
            $field['order_status_remark'] = $order_status_remark;
            $field['update_time']         = get_datetime();
            $save_flag = $this->editCond(array('order_id'=>$order_id),$field,false);
            check_rs($save_flag,$rs_row);


            //部分出库，部分发货
            $flag = $Order_InfoModel->edit($out_trade_no, array('order_is_out'=>3021,'order_is_shipped'=>3032),false);
            check_rs($flag,$rs_row);


            if (is_ok($rs_row) && $Order_InfoModel->sql->commitDb()){
                check_rs(true,$rs_row);
            }else{
                $Order_InfoModel->sql->rollBackDb();
                check_rs(false,$rs_row);
            }

        }

        return is_ok($rs_row);
    }


    /*
    * 订单全部发货
    * $out_trade_no  内部订单号
    * $order_id      本来订单号
    */
    public function orderDelivery($out_trade_no,$order_id,$order_status,$order_status_remark){
        $rs_row = array();

        if($out_trade_no && $order_id  && $order_status == 'ORDER_STATUS_EXPRESS_FULL'){

            $Order_BaseModel = Order_BaseModel::getInstance();
            $Order_BaseModel->sql->startTransactionDb();

            $field = array();
            $field['order_status']        = $order_status;
            $field['order_status_remark'] = $order_status_remark;
            $field['update_time']         = get_datetime();
            $save_flag = $this->editCond(array('order_id'=>$order_id),$field,false);
            check_rs($save_flag,$rs_row);


            //全部发货
            $flag = $Order_BaseModel->editNextState($out_trade_no,StateCode::ORDER_STATE_WAIT_SHIPPING);
            check_rs($flag,$rs_row);


            if (is_ok($rs_row) && $Order_BaseModel->sql->commitDb()){
                check_rs(true,$rs_row);
            }else{
                $Order_BaseModel->sql->rollBackDb();
                check_rs(false,$rs_row);
            }

        }

        return is_ok($rs_row);
    }


    /*
    * 订单妥投完成
    * $out_trade_no  内部订单号
    * $order_id      本来订单号
    */
    public function orderFinish($out_trade_no,$order_id,$order_status,$order_status_remark){
        $rs_row = array();

        if($out_trade_no && $order_id && $order_status == 'ORDER_STATUS_EXPRESS_COMPLETE'){

            $Order_BaseModel = Order_BaseModel::getInstance();
            $rows = $Order_BaseModel->get($order_id);

            $Order_BaseModel->sql->startTransactionDb();

            $field = array();
            $field['order_status']        = $order_status;
            $field['order_status_remark'] = $order_status_remark;
            $field['update_time']         = get_datetime();
            $save_flag = $this->editCond(array('order_id'=>$order_id),$field,false);
            check_rs($save_flag,$rs_row);


            //全部发货
            $flag = $Order_BaseModel->receive($out_trade_no, $rows);
            check_rs($flag,$rs_row);


            if (is_ok($rs_row) && $Order_BaseModel->sql->commitDb()){
                check_rs(true,$rs_row);
            }else{
                $Order_BaseModel->sql->rollBackDb();
                check_rs(false,$rs_row);
            }

        }

        return is_ok($rs_row);
    }




    //===================================商品交易 START ==============================================
    // ==========================
    // 1. 创建意向订单
    // ==========================
    public function createOrder($orderParams, $skuList)
    {
        $api = new BenLai_Api();

        $delivery_date = isset($orderParams['delivery_date']) ? $orderParams['delivery_date'] : 'EveryDay';


        $transport_fee = $this->getLogisticsFreight($orderParams['province'],$orderParams['city'],$orderParams['county']);
        $freight     = 0;
        $free_amount = 0;
        if($transport_fee['code'] == 0){
            $freight     = $transport_fee['freight'];
            $free_amount = $transport_fee['free_amount'];
        }
        if($orderParams['order_price'] >= $free_amount)
        {
            $freight = 0;
        }


        $params = array(
            'out_trade_no'    => $orderParams['out_trade_no'],
            'receive_contact' => $orderParams['receive_contact'],
            'receive_phone'   => $orderParams['receive_phone'],
            'province'        => $orderParams['province'],
            'city'            => $orderParams['city'],
            'county'          => $orderParams['county'],
            'receive_address' => $orderParams['receive_address'],
            'order_price'     => $orderParams['order_price'],
            'ship_price'      => $freight,
            'delivery_date'   => $delivery_date,
            'order_detail'    => $skuList
        );

        // 请求创建接口
        $res = $api->request('/api/v2/order/create', $params, 'POST','application/json');


        // 解析返回状态
        $code    = isset($res['code']) ? $res['code'] : '';
        $subCode = isset($res['value']['sub_code']) ? $res['value']['sub_code'] : '';
        $msg     = isset($res['value']['sub_msg']) ? $res['value']['sub_msg'] : '';

        // 组装本地订单数据
        $insertData = array(
            'out_trade_no'     => $orderParams['out_trade_no'],
            'receive_contact'  => $orderParams['receive_contact'],
            'receive_phone'    => $orderParams['receive_phone'],
            'province'         => $orderParams['province'],
            'city'             => $orderParams['city'],
            'county'           => $orderParams['county'],
            'receive_address'  => $orderParams['receive_address'],
            'order_price'      => $orderParams['order_price'],
            'ship_price'       => $freight,
            'delivery_date'    => $params['delivery_date'],
            'order_status'     => 'ORDER_STATUS_INITIAL',
            'order_status_remark' => '订单初始',
            'create_code'      => $code,
            'create_sub_code'  => $subCode,
            'create_msg'       => $msg,
            'create_time'      => get_datetime(),
        );

        // 接口成功 → 补充预订单号、过期时间
        if ($res && $res['code'] == 0) {
            $value      = $res['value'];
            $createDate = isset($value['create_date']) ? $value['create_date'] : '';
            $expireSec  = isset($value['expire']) ? $value['expire'] : 0;

            $insertData['trade_no']    = isset($value['trade_no']) ? $value['trade_no'] : '';
            $insertData['create_date'] = $createDate;

            // 计算过期时间
            if ($createDate && $expireSec) {
                $insertData['expire_time'] = date('Y-m-d H:i:s', strtotime($createDate) + $expireSec);
            }
        }

        // 写入订单主表
        $this->add($insertData);

        // 写入订单商品表
        if (!empty($skuList)) {
            $skuModel = BenLai_OrderSkuModel::getInstance();
            $batchData = [];
            $outTradeNo = $orderParams['out_trade_no'];
            $tradeNo = !empty($insertData['trade_no']) ? $insertData['trade_no'] : '';
            $createTime = date('Y-m-d H:i:s');

            foreach ($skuList as $sku) {
                $batchData[] = [
                    'out_trade_no'   => $outTradeNo,
                    'trade_no'       => $tradeNo,
                    'product_id'     => $sku['product_id'],
                    'product_name'   => $sku['product_name'],
                    'quantity'       => $sku['quantity'],
                    'price'          => $sku['price'],
                    'subtotal_price' => sprintf('%.2f', $sku['quantity'] * $sku['price']),
                    'create_time'    => $createTime,
                ];
            }
            $skuModel->add($batchData);
        }

        return $res;
    }

    // ==========================
    // 2. 确认订单
    // ==========================
    public function confirmOrder($trade_no)
    {
        $api = new BenLai_Api();
        $res = $api->request('/api/v2/order/confirm', array('trade_no' => $trade_no), 'POST','application/json');

        //print_r($res);die;
        $code    = isset($res['code']) ? $res['code'] : '';
        $subCode = isset($res['value']['sub_code']) ? $res['value']['sub_code'] : '';
        $msg     = isset($res['msg']) ? $res['msg'] : '';

        $update = array(
            'confirm_code'     => $code,
            'confirm_sub_code' => $subCode,
            'confirm_msg'      => $msg,
            'update_time'      => date('Y-m-d H:i:s'),
        );

        // 成功 → 更新正式订单号 + 状态
        if ($res && $res['code'] == 0) {
            $val = $res['value'];
            $update['order_id']            = isset($val['order_id']) ? $val['order_id'] : '';
            $update['order_status']        = 'ORDER_STATUS_CONFIRM';
            $update['order_status_remark'] = '订单确认';

            BenLai_OrderSkuModel::getInstance()->editCond(array('trade_no' => $trade_no), array('order_id'=>$val['order_id']),false);
        }

        $this->editCond(array('trade_no' => $trade_no), $update);


        return $res;
    }

    // ==========================
    // 3. 取消订单
    // ==========================
    public function cancelOrder($out_trade_no)
    {
        $api = new BenLai_Api();
        $res = $api->request('/api/v2/order/cancel', array('out_trade_no' => $out_trade_no), 'POST','application/json');

        // 成功 → 更新取消状态
        if ($res && $res['code'] == 0 && !empty($res['value']['isClose'])) {
            $this->editCond(
                array('out_trade_no' => $out_trade_no),
                array(
                    'order_status'        => 'ORDER_STATUS_CANCEL',
                    'order_status_remark' => '订单取消',
                    'update_time'         => date('Y-m-d H:i:s')
                )
            );
        }

        return $res;
    }

    // ==========================
    // 4. 查询订单（同步状态）
    // ==========================
    public function queryOrder($out_trade_no = '', $order_id = '')
    {
        $api = new BenLai_Api();
        $params = array();
        if ($out_trade_no) $params['out_trade_no'] = $out_trade_no;
        if ($order_id)     $params['order_id']     = $order_id;

        $res = $api->request('/api/v2/order/query', $params, 'GET');

        // 同步远端订单状态到本地
        if ($res && $res['code'] == 0) {
            $val = $res['value'];
            $this->editCond(
                array('out_trade_no' => $val['out_trade_no']),
                array(
                    'order_status'        => isset($val['order_status']) ? $val['order_status'] : '',
                    'order_status_remark' => isset($val['order_status_remark']) ? $val['order_status_remark'] : '',
                    'update_time'         => date('Y-m-d H:i:s')
                )
            );
        }

        return $res;
    }


    // ==========================
    // 5. 包裹单查询（支持多包裹）
    // ==========================
    public function queryBox($boxId)
    {
        $api = new BenLai_Api();

        $params = array(
            'boxId' => $boxId
        );

        $res = $api->request('/api/v2/order/querybox', $params, 'GET');

        if ($res && $res['code'] == 0) {
            $val = $res['value'];

            $boxData = array(
                'out_trade_no'          => isset($val['out_trade_no']) ? $val['out_trade_no'] : '',
                'order_id'              => isset($val['order_id']) ? $val['order_id'] : '',
                'do_id'                 => isset($val['do_id']) ? $val['do_id'] : '',
                'box_id'                => $boxId,
                'waybill_no'            => isset($val['waybill_no']) ? $val['waybill_no'] : '',
                'express_company'      => isset($val['express_company']) ? $val['express_company'] : '',
                'waybill_status'       => isset($val['waybill_status']) ? $val['waybill_status'] : '',
                'waybill_status_remark'=> isset($val['waybill_status_remark']) ? $val['waybill_status_remark'] : '',
                'detail_json'          => $val['detail'],
                'carrier_code'            => isset($val['carrier']['carrier_code']) ? $val['carrier']['carrier_code'] : '',
                'carrier_name'            => isset($val['carrier']['carrier_name']) ? $val['carrier']['carrier_name'] : '',
                'sign_time'            => isset($val['sign_time']) ? $val['sign_time'] : '',
                'update_time'          => date('Y-m-d H:i:s'),
            );

            // 使用你指定的类名
            $boxModel = BenLai_OrderBoxModel::getInstance();

            $exists = $boxModel->findOne(array('box_id' => $boxId));
            if ($exists) {
                $boxModel->editCond(array('box_id' => $boxId), $boxData,false);
            } else {
                $boxData['create_time'] = date('Y-m-d H:i:s');
                $boxModel->add($boxData);
            }

            if(!empty($val['detail'])){
                foreach ($val['detail'] as $k=>$v){
                    BenLai_OrderSkuModel::getInstance()->editCond(array('out_trade_no'=>$val['out_trade_no'],'product_id'=>$v['product_id']),array('do_id'=>$val['do_id'],'box_id'=>$boxId),false);
                }
            }

        }

        return $res;
    }

    // ==========================
    // 获取订单所有物流日志
    // 接口地址：/api/v2/logistics/get
    // 请求方式：GET
    // 功能说明：根据商户订单号查询全量物流轨迹，支持多包裹、多物流明细
    // 不写入数据库，仅透传接口返回数据
    // ==========================
    /**
     * 获取订单物流日志
     * @param string $out_trade_no 商户订单号 必填
     * @return array 接口原始返回数据
     */
    public function getOrderLogistics($out_trade_no)
    {

        $api = new BenLai_Api();
        $params = array(
            'out_trade_no' => $out_trade_no  // 商户订单号 必填
        );

        $result = $api->request('/api/v2/logistics/get', $params, 'GET');

        return $result;
    }


    // ==========================
    // 获取物流公司信息
    // 生成纯 PHP 数组文件：INI_PATH/LogisticsCompany.php
    // 格式：$LogisticsCompanyList = array(...);
    // ==========================
    public function getLogisticsCompanyList()
    {
        $api = new BenLai_Api();

        // 1. 请求接口
        $result = $api->request('/api/v2/logistics/getLogisticsCompanyList', array(), 'GET');

        // 2. 成功
        if ($result && isset($result['code']) && $result['code'] == 0) {
            $carrier_list = isset($result['value']['carrier_list']) ? $result['value']['carrier_list'] : array();

            // 3. 生成 PHP 内容（只保留你要的最简单结构）
            $content  = "<?php\n";
            $content .= "\$LogisticsCompanyList = " . var_export($carrier_list, true) . ";\n";

            // 4. 写入文件
            $filePath = INI_PATH . 'LogisticsCompany.php';
            file_put_contents($filePath, $content);

            return $carrier_list;
        }

        return false;
    }


    /**
     * 读取本地物流公司数组
     * @return array
     */
    public function getLocalLogisticsCompany()
    {
        $filePath = INI_PATH . 'LogisticsCompany.php';

        // 判断文件是否存在
        if (!is_file($filePath)) {
            return array();
        }
        // 引入文件
        include $filePath;
        // 变量不存在返回空数组
        if (!isset($LogisticsCompanyList) || !is_array($LogisticsCompanyList)) {
            return array();
        }
        return $LogisticsCompanyList;
    }


    /**
     * 获取运费与免邮标准
     * @param string $province 省份
     * @param string $city     城市
     * @param string $county   区县
     * @return array 成功：code=0,freight,free_amount 失败：code=-1,msg
     */
    public function getLogisticsFreight($province, $city, $county)
    {
        // 参数校验
        if (empty($province) || empty($city) || empty($county)) {
            return array('code' => -1, 'msg' => '省市区不能为空');
        }

        // 请求接口
        $api = new BenLai_Api();
        $params = compact('province', 'city', 'county');
        $res = $api->request('/api/v2/logistics/getfreight', $params, 'GET');

        // 接口返回异常
        if (!isset($res['code']) || $res['code'] !== 0 || empty($res['value'])) {
            $msg = isset($res['value']['sub_msg']) ? $res['value']['sub_msg'] : '获取运费失败';
            return array('code' => -1, 'msg' => $msg);
        }

        return array(
            'code' => 0,
            'freight' => (float) (isset($res['value']['freight']) ? $res['value']['freight'] : 0),
            'free_amount' => (float) (isset($res['value']['free_amount']) ? $res['value']['free_amount'] : 0),
        );
    }





}