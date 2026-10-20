<?php if (!defined('ROOT_PATH')){exit('No Permission');}
/**
 * @author
 */
class BenLai_ReturnModel extends Zero_Model
{
    public $_cacheName       = 'benlai';
    public $_tableName       = 'benlai_return';
    public $_tablePrimaryKey = 'id';
    public $_useCache        = false;


    public $fieldType = array();
    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'benlai_return_cond' => array(
            'out_rma_id'    => null,  // 外部售后单号(商城return_id)
            'rma_id'        => null,  // 平台返回售后单号
            'do_id'         => null,  // 出库单号
            'out_trade_no'  => null,  // 商户订单号(商城内部order_id)
            'order_id'      => null,  // 本来生活正式订单号
            'type'          => null,  // 服务类型 EXCHANGE:换货 REFUND:退货
            'status'        => null,  // 扩展状态字段（通用）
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

    /**
     * 分页列表
     */
    public function getLists($column_row = array(), $sort = array(), $page = 1, $rows = 500)
    {
        $data = $this->lists($column_row, $sort, $page, $rows);
        return $data;
    }

    public function addRefund($return_row){
        $data  = array();
        $do_id = "";//本网出库单号

        $bl_order_base     = BenLai_OrderModel::getInstance()->findOne(['out_trade_no' => $return_row['order_id']]);

        $return_item       = Order_ReturnItemModel::getInstance()->findOne(['return_id'=>$return_row['return_id']]);

        $bl_order_product  = BenLai_OrderSkuModel::getInstance()->findOne(['out_trade_no' => $return_row['order_id'],'product_id'=>$return_item['external_sku_id']]);

        //每个商品的包裹都不一样，所以得从商品里面找
       // $bl_order_box    = BenLai_OrderBoxModel::getInstance()->findOne(['out_trade_no' => $return_row['order_id']]);

        //未发货,走取消订单
        if(true && false){
            $res          = BenLai_OrderModel::getInstance()->cancelOrder($return_row['order_id']);
            $data['code'] = $res['code'];
            $data['type'] = 1;
        }else{

            $param = array();

            $return_sku_list = array();
            $return_sku_list['product_id']    = $bl_order_product['product_id'];
            $return_sku_list['product_name']  = $bl_order_product['product_name'];
            $return_sku_list['quantity']      = $return_item['return_item_num'];

            $param['out_trade_no']      = $return_row['order_id'];//商城订单号
            $param['order_id']          = $bl_order_base['order_id'];//本来生活订单号

            $param['out_rma_id']        = $return_row['return_id'];
            $param['type']              = 'REFUND';
            $param['do_id']             = $bl_order_product['do_id'];
            $param['contact']           = $bl_order_base['receive_contact'];
            $param['phone']             = $bl_order_base['receive_phone'];
            $param['province']          = $bl_order_base['province'];
            $param['city']              = $bl_order_base['city'];
            $param['county']            = $bl_order_base['county'];
            $param['receive_address']   = $bl_order_base['receive_address'];

            $product_list[0]['product_id'] = $return_item['external_sku_id'];
            $product_list[0]['quantity']   = $return_item['return_item_num'];

            $param['product_list'] = $product_list;

            $res = $this->createAfterSale($param,$return_sku_list);

            $data['code'] = $res['code'];
            $data['type'] = 2;
        }

        return $data;
    }


    // ==========================
    // 创建售后申请单
    // ==========================
    public function createAfterSale($params,$return_sku_list)
    {
        $api = new BenLai_Api();

        // 1. 必传参数
        $out_rma_id      = $params['out_rma_id'];
        $do_id           = $params['do_id'];
        $type            = $params['type'];
        $contact         = $params['contact'];
        $phone           = $params['phone'];
        $telephone       = isset($params['telephone']) ? $params['telephone'] : '';
        $province        = $params['province'];
        $city            = $params['city'];
        $county          = $params['county'];
        $receive_address = $params['receive_address'];
        $product_list    = $params['product_list'];

        // 2. 非必传
        $description     = isset($params['description']) ? $params['description'] : '';
        $description_img = isset($params['description_img']) ? $params['description_img'] : [];

        // 3. 组装接口参数
        $requestData = [
            "out_rma_id"       => $out_rma_id,
            "do_id"            => $do_id,
            "type"             => $type,
            "description"      => $description,
            "description_img"  => $description_img,
            "contact"          => $contact,
            "phone"            => $phone,
            "telephone"        => $telephone,
            "province"         => $province,
            "city"             => $city,
            "county"           => $county,
            "receive_address"  => $receive_address,
            "product_list"     => $product_list
        ];

        // 4. 请求本来售后接口
        $res = $api->request('/api/v2/aftersale/create', $requestData, 'POST', 'application/json');

        Zero_Log::log(var_export($res,true), "BLReturn".date('Ymd'), 'INFO');

        // 5. 解析返回
        $code    = isset($res['code']) ? $res['code'] : '-1';
        $subCode = isset($res['value']['sub_code']) ? $res['value']['sub_code'] : '';
        $subMsg  = isset($res['value']['sub_msg']) ? $res['value']['sub_msg'] : '';
        $rma_id  = '';

        if ($res && $res['code'] == 0) {
            $rma_id = isset($res['value']['rma_id']) ? $res['value']['rma_id'] : '';
        }

        // 6. 写入本地数据库
        $insertData = [
            'out_rma_id'            => $out_rma_id,
            'rma_id'                => $rma_id,
            'do_id'                 => $do_id,
            'out_trade_no'          => $params['out_trade_no'],
            'order_id'              => $params['order_id'],
            'product_id'            => $return_sku_list['product_id'],
            'product_name'          => $return_sku_list['product_name'],
            'quantity'              => $return_sku_list['quantity'],
            'type'                  => $type,
            'rma_status'            => 'RMA_STATUS_INITIAL',
            'rma_status_remark'     => '待审核',
            'description'     => $description,
            'description_img' => is_array($description_img) ? implode(',', $description_img) : $description_img,
            'contact'         => $contact,
            'phone'           => $phone,
            'telephone'       => $telephone,
            'province'        => $province,
            'city'            => $city,
            'county'          => $county,
            'receive_address' => $receive_address,
            'sub_code'        => $subCode,
            'sub_msg'         => $subMsg,
            'create_time'     => get_datetime(),
            'update_time'     => get_datetime(),
        ];

        $this->add($insertData);

        return $res;
    }



    //本来生活完成售后回调
    public function doRefundFinish($rma_id,$rma_status){

        $bl_return_row = $this->findOne(['rma_id'=>$rma_id]);

        $Order_ReturnModel = Order_ReturnModel::getInstance();

        $return_row = $Order_ReturnModel->getOne($bl_return_row['out_rma_id']);

        $Order_ReturnModel->sql->startTransactionDb();

        $rs_row = array();
        $field_row = array();
        $field_row['rma_status']        = $rma_status;
        $field_row['update_time']       = get_datetime();
        $up_flag1 = $this->editCond(['rma_id'=>$rma_id],$field_row);
        check_rs($up_flag1,$rs_row);



        //已审核
        if($rma_status == "RMA_STATUS_CONFIRM")
        {
            $field_return = array();
            $field_return['outer_state_id']            = 2;//审核通过，待退回
            //$field_row['return_logistics_status']   = 2;//已上传物流退货收货信息

            //更新退货的物流地址
            $flag3 = $Order_ReturnModel->edit($bl_return_row['out_rma_id'],$field_return);
            check_rs($flag3,$rs_row);
        }
        elseif($rma_status == "RMA_STATUS_COMPLETE") //处理完成
        {
            //状态为完成
            $flag2 = $Order_ReturnModel->edit($bl_return_row['out_rma_id'],array('outer_state_id'=>4));
            check_rs($flag2,$rs_row);

            $flag3 = $Order_ReturnModel->review($bl_return_row['out_rma_id'], $return_row, StateCode::RETURN_PROCESS_RECEIVED);
            check_rs($flag3,$rs_row);
        }
        elseif($rma_status == "RMA_STATUS_ABOLISH") //关闭
        {
            $flag3 = $Order_ReturnModel->edit($bl_return_row['out_rma_id'],array('outer_state_id'=>7));
            check_rs($flag3,$rs_row);
        }

        if (is_ok( $rs_row ) && $Order_ReturnModel->sql->commitDb())
        {
            return true;
        }
        else
        {
            $Order_ReturnModel->sql->rollBackDb();
            return false;
        }


    }









}