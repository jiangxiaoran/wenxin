<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Order_BaseCtl extends AdminController
{
    /**
     * 首页
     * 
     * @access public
     */
    public $orderBaseModel = null;

    /**
     * Constructor
     *
     * @param  string $ctl 控制器目录
     * @param  string $met 控制器方法
     * @param  string $typ 返回数据类型
     * @access public
     */
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);

        //$this->orderBaseModel = new Order_BaseModel();
        $this->orderBaseModel = Order_BaseModel::getInstance();

        $this->model = $this->orderBaseModel;
    }
    public function index()
    {
		$this->render('default');
    }

    /**
     * 修改订单金额
     * @throws Zero_Exception_Db
     */
    public function changePirce()
    {
        $store_id = Zero_Perm::getStoreId();
        $id = s("id");
        $price= f("price");
        if($price < 0){
            throw new Exception("订单金额有误");
        }
        $order = $this->orderBaseModel->getOne($id);
        if(!$order){
            throw new Exception("订单不存在");
        }
        if($order['order_is_paid'] == StateCode::ORDER_PAID_STATE_YES){
            throw new Exception("订单已付款");
        }
        if($order['store_id'] != $store_id){
            throw new Exception("误操作权限");
        }
        $rsRow = [];
        $this->orderBaseModel->sql->startTransactionDb();
        //重新计算订单金额
        $orderPaymentAmount = $order['order_payment_amount'];
        $flag = $this->orderBaseModel->edit($id,['order_payment_amount' => $price]);
        if( false === check_rs($flag,$rsRow)){
            throw new Exception("修改订单金额失败");
        }
        $rate = $price / $orderPaymentAmount;
        $odata = Order_DataModel::getInstance()->getOne($id);
        $orderData['order_item_amount'] = round($rate * $odata['order_item_amount'] ,2);
        $orderData['order_discount_amount'] = round($rate * $odata['order_discount_amount'] ,2);
        $orderData['order_shipping_fee_amount'] = round($rate * $odata['order_shipping_fee_amount'] ,2); // 运费价格/运费金额
        $orderData['order_shipping_fee'] = round($rate * $odata['order_shipping_fee'] ,2); // 实际运费金额-卖家可修改
        $orderData['order_commission_fee'] = round($rate * $odata['order_commission_fee'] ,2); //佣金
        $orderData['subsite_order_commission_fee'] = round($rate * $odata['subsite_order_commission_fee'] ,2); //佣金
        $flag = Order_DataModel::getInstance()->edit($id,$orderData);
        if( false === check_rs($flag,$rsRow)){
            throw new Exception("修改订单金额失败");
        }
        //修改订单商品金额
        $items = Order_ItemModel::getInstance()->find(['order_id' => $id]);
        foreach ($items as $item){
            $item_row = [];
            $item_row['order_item_discount_amount'] = round($rate * $item['order_item_discount_amount'] ,2); // 优惠金额  负数
            $item_row['order_item_unit_price'] = round($rate * $item['order_item_unit_price'] ,2);
            $item_row['order_item_payment_amount'] = round($rate * $item['order_item_payment_amount'] ,2);;
            $item_row['order_item_amount'] = round($rate * $item['order_item_amount'] ,2);;
            $item_row['item_voucher_price']    = round($rate * $item['item_voucher_price'] ,2);;
            $item_row['item_redenvelopes_price']    = round($rate * $item['item_redenvelopes_price'] ,2);;
            $item_row['order_item_commission_fee']  = round($rate * $item['order_item_commission_fee'] ,2);; // 分佣金
            $flag = Order_ItemModel::getInstance()->edit($item['order_item_id'],$item_row);
            check_rs($flag,$rsRow);
        }
        if( false === check_rs($flag,$rsRow)){
            throw new Exception("修改订单金额失败");
        }

        $flag = Consume_TradeModel::getInstance()->editCond(array('order_id'=>$id,'store_id'=>$store_id),array("trade_payment_amount"=>$price));
        if( false === check_rs($flag,$rsRow)){
            throw new Exception("修改订单金额失败");
        }
        if (is_ok($rs_row) && $this->orderBaseModel->sql->commitDb()) {
            $msg    = __('操作成功');
            $status = 200;
        } else {
            $this->orderBaseModel->sql->rollBackDb();
            $msg    = __('操作失败');
            $status = 250;
        }
        $this->render('default', $order, $msg, $status);
    }


    /**
     * 首页
     * 
     * @access public
     */
    public function virtual()
    {
		$this->render('default');
    }

    /**
     * 获取发货信息
     *
     * @access public
     */
    public function getOrder()
    {
        $order_id = r('order_id'); //订单ID
        //todo 权限判断
        $Order_BaseModel = Order_BaseModel::getInstance();
        $Order_DeliveryAddressModel=Order_DeliveryAddressModel::getInstance();
        $data = $Order_BaseModel->lists(['order_id'=>$order_id]);
        //修正数据
        foreach ($data['items'] as $key=>$val )
        {
            //添加地址信息
            $dress=$Order_DeliveryAddressModel->getOne($val['order_id']);
            if($dress)
            {
                $data['items'][$key]['da_name']=$dress['da_name'];
                $data['items'][$key]['da_mobile']=$dress['da_mobile'];
                $data['items'][$key]['da_dress']=$dress['da_province'].$dress['da_city'].$dress['da_county'].$dress['da_address'];
                $data['items'][$key]['da_postalcode']=$dress['da_postalcode'];
            }
            //获取快递信息
            $store_id = Zero_Perm::getStoreId();
            $express['express_row'] = Store_ExpressLogisticsModel::getInstance()->find(['store_id'=>$store_id,'logistics_is_enable'=>1]);
            $express_id = array_column($data['express_row'],'express_id');
            $express_data = Base_ExpressModel::getInstance()->get($express_id);
            foreach ($express['express_row'] as $k => $value) {
                $express['express_row'][$k]['express_pinyin'] = $express_data[$value['express_id']]['express_pinyin'];
            }
            $data['items'][$key]['express_rows']= $express['express_row'];
        }

        foreach ($data['items'] as $key=>$val ) {
            //不是发货状态，删除
            if ($val['order_state_id'] != 2030) {
                unset($data['items'][$key]);
            }
        }
        //调整数据
        foreach ($data['items'] as $key=>$val ) {
          $data['items'][$key]['express_row']=array_values( $data['items'][$key]['express_rows']);
          unset($data['items'][$key]['express_rows']);
        }

        $data['items']=  array_values($data['items']);



        $this->render('default',$data);
    }

    /**
     * 管理界面
     * 
     * @access public
     */
	public function manage()
	{
		$this->render('manage');
	}

	/**
	 * 管理界面
	 *
	 * @access public
	 */
	public function closeManage()
	{
		$this->render('manage');
	}

    public function fahuo()
    {
        $this->render('default');
    }
	/**
	 * 管理界面
	 *
	 * @access public
	 */
	public function verifyManage()
	{
		$this->render('manage');
	}
	public function detail()
	{
		$this->render('default');
	}

    public function commission()
    {
        $this->render('default');
    }

    /**
     * 订单Excel导出/打印页面
     */
    public function push(){

        $data = $this->getUrl('Order_Base', 'lists');
        //file_put_contents("9999.txt",json_encode($data));
        if (i('export',0) === 1){
            $filename = "订单导出";
            header("Content-type: application/vnd.ms-excel; charset=utf-8");
            header("Content-Disposition: attachment; filename=$filename.xls");
        }

        $this->render('default', $data['data'], $data['msg'], $data['status']);
    }

    public function pushlist()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        if ($order_state_id = i('order_state_id'))
        {
            $column_row['order_state_id'] = $order_state_id;
        }

        if ($order_title = s('order_title'))
        {
            $column_row['order_title: LIKE'] =  '%' . $order_title . '%';
        }

        if ($order_id = s('order_id'))
        {
            $column_row['order_id: LIKE'] = '%'. $order_id.'%';
        }


      if( $buyer_user_name = s('buyer_user_name') )
        {
            $user_ids = User_BaseModel::getUserIdsByAccount($buyer_user_name);
            $column_row['buyer_user_id:IN'] = $user_ids;
        }


         //店铺名称
        if( $store_name = trim(s('store_name')))
        {
            $store_ids = Store_BaseModel::getStoreIdsByAccount($store_name);
            $column_row['store_id:IN'] = $store_ids;
        }



        if($start_datetime = s('start_datetime')){
            $column_row['order_time:>='] =$start_datetime;
        }

        if($end_datetime = s('end_datetime')){
            $column_row['order_time:<='] = $end_datetime;
        }


        if ( Zero_Perm::getStoreId()) {
            $store_id = Zero_Perm::getStoreId();
            $column_row['store_id'] = $store_id;
        } elseif( Zero_Perm::getSubsiteId() ){
            $store_id = Zero_Perm::getSubsiteStore();
            $column_row['store_id'] = $store_id;
        } else {

        }
        $data=Order_BaseModel::getInstance()->getAll($column_row);
        $con                      = $data;
        $arr= [];
        $order_item_model = Order_ItemModel::getInstance();
        $order_base_model = Order_BaseModel::getInstance();
        $order_info_model = Order_InfoModel::getInstance();
        $order_address_model = Order_DeliveryAddressModel::getInstance();

        if( $con ){

            foreach ($con as $key=> $val )
            {
                $order_return=  Order_ReturnModel::getInstance()->findOne(['order_id'=>$val['order_id']]);
                if($order_return && $order_return['return_state_id']==3125  )
                {
                    $con[$key]['order_state_id']=2080;
                }
            }

            foreach ( $con as $key => $val ) {
                if( $val['order_state_id']==2011)
                {
                    $val['order_state_name']   ="待订单审核";
                }else if($val['order_state_id']==2013)
                {
                    $val['order_state_name']   ="待财务审核";
                }elseif ($val['order_state_id']==2020) {
                    $val['order_state_name']   = "待配货/待出库审核";
                }elseif ($val['order_state_id']==2030) {
                    $val['order_state_name']   = "待发货";
                }elseif ($val['order_state_id']==2040) {
                    $val['order_state_name']   = "已发货/待收货确认";
                }elseif ($val['order_state_id']==2060) {
                    $val['order_state_name']   ="已完成/已签收";
                }elseif ($val['order_state_id']==2080) {
                    $val['order_state_name']   ="退款已完成";
                }else{
                    $val['order_state_name']   = "已取消/已作废";
                }

                $order_item_data = $order_item_model->find(['order_id'=>$val['order_id']]);
                $order_base_data = $order_base_model->getOne($val['order_id']);
                $order_address_data = $order_address_model->getOne($val['order_id']);
                $order_info_data = $order_info_model->getOne($val['order_id']);
                foreach($order_item_data as $k=>$v)
                {
                    $v['order_time'] = $order_base_data['order_time'];
                    $v['item_id'] = $v['item_id'];
                    $v['order_item_note'] = $val['order_item_note'];
                    $v['user_name'] = $val['buyer_user_name'];
                    $v['order_state_name'] = $val['order_state_name'];
                    $v['payment_time'] = $val['payment_time'];
                    $v['da_name'] =$order_address_data['da_name'];
                    $v['da_address'] =$order_address_data['da_province'].$order_address_data['da_city'].$order_address_data['da_county'].$order_address_data['da_address'];
                    $v['da_mobile'] =$order_address_data['da_mobile'];
                    $v['piao'] = $val['piao']==1 ?'不开发票' :'需要开发票';
//                    $v['payment_type'] =;
                    array_push($arr,$v);
                }
            }
        }
        foreach ($arr as $key=>$val )
        {
            $order_return=  Order_ReturnModel::getInstance()->findOne(['order_id'=>$val['order_id']]);
            if($order_return && $order_return['return_state_id']!=3135  )
            {
                $arr[$key]['return_name']="是";
            }else{
                $arr[$key]['return_name']="否";
            }
        }
        if (true){

            $doc[] = ['商品item_id','规格','是否申请退款', '订单号', '购买人','订单金额(￥)','商品名称','商品价格','商品数量','订单状态','下单时间','收货人姓名','电话','地址','订单备注','发票'];
            foreach ($arr as $one) {
                $doc[] = [
                    $one['item_id'],
                    $one['spec_info'],
                    $one['return_name'],
                    $one['order_id'],
                    $one['user_name'],
                    $one['order_item_payment_amount'],
                    $one['item_name'],
                    $one['item_unit_price'],
                    $one['order_item_quantity'],
                    $one['order_state_name'],
                    $one['order_time'],
                    $one['da_name'],
                    $one['da_mobile'],
                    $one['da_address'],
                    $one['order_item_note'],
                    $one['piao']
                ];
            }
            Tool_Excel::header_file($doc, '订单信息.xls', '订单信息');
            exit();
        }
        $this->render('default', $arr);
    }



    //导出
    public function getOrderLists()
    {
        $column_row = array();
        if ($order_state_id = i('order_state_id')) {
            $column_row['order_state_id'] = $order_state_id;
        }

        if ($order_title = s('order_title')) {
            $column_row['order_title:LIKE'] =  '%' . $order_title . '%';
        }

        if ($order_id = s('order_id')) {
            $column_row['order_id'] = $order_id;
        }

        if( $buyer_user_name = s('buyer_user_name') ){
            $user_ids = array(-1);
            $user = User_BaseModel::getInstance()->find(['user_account:LIKE'=>'%' . $buyer_user_name . '%']);
            if(!empty($user)){
                $user_ids = array_column($user,'user_id');
            }
            $column_row['buyer_user_id:IN'] = $user_ids;
        }

        if( $store_name = s('store_name') ){
            $store_ids = array(-1);
            $store = Store_BaseModel::getInstance()->find(['store_name:LIKE'=>'%' . $store_name . '%']);
            if(!empty($store)){
                $store_ids = array_column($store,'store_id');
            }
            $column_row['store_id:IN'] = $store_ids;
        }

        if ($order_date = s('order_date'))
        {
            $order_time = strtotime($order_date);
            $column_row['order_year']  = date('Y', $order_time); // 订单年份-索引查询;
            $column_row['order_month'] = date('n', $order_time); // 订单月份-索引查询
            $column_row['order_day']   = date('j', $order_time); // 订单日-索引查询
        }

        //是否线下订单
        if (isset($_REQUEST['order_is_offline']))
        {
            $column_row['order_is_offline'] = i('order_is_offline');
        }

        //是否线下订单
        if ($kind_id = i('kind_id'))
        {
            $column_row['kind_id'] = $kind_id;
        }

        if($start_datetime = s('start_datetime')){
            $column_row['order_time:>='] = strtotime($start_datetime);
        }

        if($end_datetime = s('end_datetime')){
            $column_row['order_time:<='] = strtotime($end_datetime);
        }

        $data = array();
        if ( Zero_Perm::getStoreId()) {
            $store_id = Zero_Perm::getStoreId();
            $column_row['store_id'] = $store_id;
        } elseif( Zero_Perm::getSubsiteId() ){
            $store_id = Zero_Perm::getSubsiteStore();
            $column_row['store_id'] = $store_id;
        } else {

        }

        $title = '订单导出';
        $now_user_id    = Zero_Perm::getUserId();
        $now_user_info = User_BaseModel::getInstance()->getOne($now_user_id);
        
      
        if ($now_user_info['user_is_admin'] == 1 || $now_user_info['rights_group_id'][0] == 1) {
            $data = Order_InfoModel::getInstance()->getOrderLists($column_row);


            $order_rows['items'] = $data;

            $order_id_row = array_column($order_rows['items'], 'order_id');
            if ($order_id_row)
            {
                $order_base_rows = Order_BaseModel::getInstance()->get($order_id_row); //OrderBase
                


                //获取店铺信息
                $store_id_row = array_column_unique($order_rows['items'], 'store_id');
                $StoreBaseModel = Store_BaseModel::getInstance();
                $store_rows     = $StoreBaseModel->get($store_id_row);

                $OrderItemModel  = Order_ItemModel::getInstance();
                // $order_item_rows = $OrderItemModel->find(array('order_id' => $order_id_row));
                $order_item_rows = $OrderItemModel->getItemOrderListsBySql(array('order_id' => $order_id_row));
                
        

                /* 邮费 */
                $Order_DataModel  = Order_DataModel::getInstance();
                $order_data_rows = $Order_DataModel->get($order_id_row);
                 
              
                //订单活动类型
                $activity_type_ids      = array_column_unique($order_item_rows, 'activity_type_id');
                $Base_ActivityTypeModel = Base_ActivityTypeModel::getInstance();
                $activity_rows          = $Base_ActivityTypeModel->get($activity_type_ids);

                //收货地址信息
                $order_address_rows = Order_DeliveryAddressModel::getInstance()->find(array('order_id' => $order_id_row));

                //订单商品
                $order_item_temp_rows = array();
                foreach ($order_item_rows as $order_item_id => $order_item_row)
                {
                    if ($order_item_row['activity_type_id'])
                    {
                        $order_item_rows[$order_item_id]['activity_type_name'] = @$activity_rows[$order_item_row['activity_type_id']]['activity_type_name'];
                    }

                    $order_item_temp_rows[$order_item_row['order_id']][] = $order_item_row;
                }

                foreach ($order_rows['items'] as $key => $order_info_row)
                {
                    $order_id = $order_info_row['order_id'];

                    //订单商品
                    $order_rows['items'][$key]['item'] = (array)@$order_item_temp_rows[$order_id];
                    $order_rows['items'][$key]['order_state_name'] = StateCode::getText($order_info_row['order_state_id']);
                    $order_rows['items'][$key]['order_shipping_fee'] = intval(@$order_data_rows[$order_info_row['order_id']]['order_shipping_fee']);
                    $order_rows['items'][$key]['order_payment_name'] = StateCode::getText($order_info_row['payment_type_id']);

                    //收货信息
                    $order_rows['items'][$key]['order_receiver_name'] = $order_address_rows[$order_id]['da_name'];
                    $order_rows['items'][$key]['da_mobile'] = $order_address_rows[$order_id]['da_mobile'];
                    $order_rows['items'][$key]['address'] = $order_address_rows[$order_id]['da_province'].' '.$order_address_rows[$order_id]['da_city'].' '.$order_address_rows[$order_id]['da_county'];
                    $order_rows['items'][$key]['address'].= ''.$order_address_rows[$order_id]['da_address'];

                    $order_rows['items'][$key]['store_name'] = $store_rows[$order_info_row['store_id']]['store_name'];
                    $order_rows['items'][$key]['buyer_user_name'] = $order_base_rows[$order_id]['buyer_user_name'];
                    $order_rows['items'][$key]['order_payment_amount'] = $order_base_rows[$order_id]['order_payment_amount'];

                    $ship = Order_LogisticsModel::getInstance()->findOne(array('order_id'=>$order_id));
                    $order_rows['items'][$key]['logistics_time'] = @$ship['logistics_time'];
                    $order_rows['items'][$key]['logistics_name'] = @$ship['logistics_name'];
                    $order_rows['items'][$key]['order_tracking_number'] = @$ship['order_tracking_number'];

                    if($order_info_row['order_settlement_time'] == '0000-00-00 00:00:00'){
                        $order_rows['items'][$key]['order_settlement_time'] = '';
                    }

                    if($order_info_row['payment_time'] == '0000-00-00 00:00:00'){
                        $order_rows['items'][$key]['payment_time'] = '';
                    }
                }
            }
            $data = $order_rows;
        }else{
            $data = array();
        }


        $con                      = array();
        $con = $data['items'];
        $this->excelOrder($title,$con);
    }

    public function export(){
        $data = $this->getUrl('Order_Base', 'lists');
        $letters = ['A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P'];

        $title = ['订单ID', '订单标题','用户名称','店铺名称','订单金额','订单状态','下单时间','付款时间','支付渠道'];
        $content = [];
        $status = [
            '2010'=>'待付款',
            '2011'=>'待订单审核',
            '2013'=>'待财务审核',
            '2020'=>'待配货/待出库审核',
            '2030'=>'待发货',
            '2040'=>'已发货/待收货确认',
            '2060'=>'已完成/已签收',
            '2070'=>'已取消/已作废',
            '2080'=>'退款已完成',
        ];
        foreach ($data['data']['items'] as $key => $item){
            $content[$key]['order_id'] = $item['order_id'];
            $content[$key]['order_title'] = $item['order_title'];
            $content[$key]['buyer_user_name'] = $item['buyer_user_name'];
            $content[$key]['store_name'] = $item['store_name'];
            $content[$key]['order_item_amount'] = $item['order_item_amount'];
            $content[$key]['order_state'] = $status[$item['order_state_id']];
            $content[$key]['order_time'] = $item['order_time'];
            $content[$key]['payment_time'] = $item['payment_time'];
            $content[$key]['payment_channel_name'] = $item['payment_channel_name'];
        }
        $PHPExcel = new PHPExcel();
        //订单信息表
        $PHPExcel->setActiveSheetIndex(0);
        $cols = 9;
        $orderSheet = $PHPExcel->getActiveSheet();
        $orderSheet->setTitle('订单');
        for ($i = 0; $i < $cols; $i++){
            if($i >= $cols){
                break;
            }
            $orderSheet->getColumnDimension($letters[$i])->setWidth(20);  //序号
            $orderSheet->setCellValue($letters[$i] . '1', $title[$i]);
        }

        $index = 2;
        foreach ($content as $item){
            $key = 0;
            foreach ($item as $value){
                $orderSheet->setCellValue($letters[$key] . $index, $value);
                $key++;
            }
            $index++;
        }

        //商品信息
        $productSheet = $PHPExcel->createSheet();
        $productSheet->setTitle('商品');
        $title = ['订单号','商品ID',"商品名称","商品单价","商品数量","商品总价","商品折扣","所属店铺","买家名称"];
        $cols = 9;
        for ($i = 0; $i < $cols; $i++){
            if($i >= $cols){
                break;
            }
            $productSheet->getColumnDimension($letters[$i])->setWidth(20);  //序号
            $productSheet->setCellValue($letters[$i] . '1', $title[$i]);
        }
        $index = 2;
        foreach ($content as $item){
            $orderId = $item['order_id'];
            $orderItems = Order_ItemModel::getInstance()->find(['order_id' => $orderId]);
            foreach ($orderItems as $orderItem){
                $rows = [
                    'order_id' => $item['order_id'],
                    'item_id' => $orderItem['item_id'],
                    'item_name' => $orderItem['item_name'],
                    'item_unit_price' => $orderItem['item_unit_price'],
                    'order_item_quantity' => $orderItem['order_item_quantity'],
                    'order_item_amount' => $orderItem['order_item_amount'],
                    'order_item_discount_amount' => $orderItem['order_item_discount_amount'] ? $orderItem['order_item_discount_amount'] : 0,
                    'store_name' => $item['store_name'],
                    'buyer_user_name' => $item['buyer_user_name']
                ];
                $key = 0;
                foreach ($rows as $value){
                    $productSheet->setCellValue($letters[$key] . $index, $value);
                    $key++;
                }
                $index++;
            }
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $fileName = "order_" . date('YmdHis') . '.xls';
        header("Content-Disposition: attachment; filename={$fileName}");
        header('Cache-Control: max-age=0');


        $objWriter = PHPExcel_IOFactory::createWriter($PHPExcel, 'Excel5');
        $objWriter->save('php://output');
        return;
    }


    public function excelOrder($title,$data)
    {
        ob_end_clean();   //***这里再加一个
        $PHPExcel = new PHPExcel();

        ini_set("memory_limit", "5120M"); // 设置php可使用内存
        set_time_limit(0);  # 设置执行时间最大值
        $cacheMethod = PHPExcel_CachedObjectStorageFactory::cache_in_memory_gzip;
        if (!PHPExcel_Settings::setCacheStorageMethod($cacheMethod)) {
            die($cacheMethod . " 缓存方法不可用" . EOL);
        }

        $PHPExcel->setActiveSheetIndex(0);
        $PHPExcel->getActiveSheet()->setTitle("$title");

        //填入表头主标题
        $PHPExcel->getActiveSheet()->setCellValue('A1', "$title");

        //填入表头副标题
        $PHPExcel->getActiveSheet()->setCellValue('A2',' 导出时间：'.date('Y-m-d H:i:s',time()));

        //合并表头单元格
        $PHPExcel->getActiveSheet()->mergeCells('A1:X1');
        $PHPExcel->getActiveSheet()->mergeCells('A2:X2');

        //设置表头行高
        $PHPExcel->getActiveSheet()->getRowDimension(1)->setRowHeight(40);
        $PHPExcel->getActiveSheet()->getRowDimension(2)->setRowHeight(20);
        $PHPExcel->getActiveSheet()->getRowDimension(3)->setRowHeight(30);

        //设置表头字体
        $PHPExcel->getActiveSheet()->getStyle('A1')->getFont()->setName('黑体');
        $PHPExcel->getActiveSheet()->getStyle('A1')->getFont()->setSize(20);
        $PHPExcel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);
        $PHPExcel->getActiveSheet()->getStyle('A2')->getFont()->setName('宋体');
        $PHPExcel->getActiveSheet()->getStyle('A2')->getFont()->setSize(14);
        $PHPExcel->getActiveSheet()->getStyle('A3:X3')->getFont()->setBold(true);

        //设置单元格边框
        $styleArray = array(
            'borders' => array(
                'allborders' => array(
                    //'style' => PHPExcel_Style_Border::BORDER_THICK,//边框是粗的
                    'style' => PHPExcel_Style_Border::BORDER_THIN,//细边框
                    //'color' => array('argb' => 'FFFF0000'),
                ),
            ),
        );

        //表格宽度
        $PHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);  //序号
        $PHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);  //订单编号
        $PHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(20);  //订单状态
        $PHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20);  //下单时间
        $PHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20);  //付款时间
        $PHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(20);  //交易流水号
        $PHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);  //买家昵称
        $PHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);  //收货人姓名
        $PHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15);  //联系方式
        $PHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(20);  //收货地址
        $PHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(20);  //发货时间
        $PHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(15);  //物流公司
        $PHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(15);  //物流单号

        $PHPExcel->getActiveSheet()->getColumnDimension('N')->setWidth(25);  //商品单价
        $PHPExcel->getActiveSheet()->getColumnDimension('O')->setWidth(15);  //购买数量
        $PHPExcel->getActiveSheet()->getColumnDimension('P')->setWidth(15);  //小计
        $PHPExcel->getActiveSheet()->getColumnDimension('Q')->setWidth(15);  //商品总金额
        $PHPExcel->getActiveSheet()->getColumnDimension('R')->setWidth(15);   //付款金额
        $PHPExcel->getActiveSheet()->getColumnDimension('S')->setWidth(15);  //代金券金额
        $PHPExcel->getActiveSheet()->getColumnDimension('T')->setWidth(15);  //红包金额
        $PHPExcel->getActiveSheet()->getColumnDimension('U')->setWidth(15);  //新人随机立减金额
        $PHPExcel->getActiveSheet()->getColumnDimension('V')->setWidth(15);  //佣金金额
        $PHPExcel->getActiveSheet()->getColumnDimension('W')->setWidth(15);  //退款佣金金额
        $PHPExcel->getActiveSheet()->getColumnDimension('X')->setWidth(15);  //退款金额

        //表格标题
        $PHPExcel->getActiveSheet()->setCellValue('A3', '序号');
        $PHPExcel->getActiveSheet()->setCellValue('B3', '订单编号');
        $PHPExcel->getActiveSheet()->setCellValue('C3', '订单状态');
        $PHPExcel->getActiveSheet()->setCellValue('D3', '创建时间');
        $PHPExcel->getActiveSheet()->setCellValue('E3', '付款时间');
        $PHPExcel->getActiveSheet()->setCellValue('F3', '交易流水号');
        $PHPExcel->getActiveSheet()->setCellValue('G3', '买家昵称');
        $PHPExcel->getActiveSheet()->setCellValue('H3', '收货人姓名');
        $PHPExcel->getActiveSheet()->setCellValue('I3', '联系方式');
        $PHPExcel->getActiveSheet()->setCellValue('J3', '收货地址');
        $PHPExcel->getActiveSheet()->setCellValue('K3', '发货时间');
        $PHPExcel->getActiveSheet()->setCellValue('L3', '物流公司');
        $PHPExcel->getActiveSheet()->setCellValue('M3', '物流单号');


        $PHPExcel->getActiveSheet()->setCellValue('N3', '商品名称');
        $PHPExcel->getActiveSheet()->setCellValue('O3', '单价');
        $PHPExcel->getActiveSheet()->setCellValue('P3', '数量');
        $PHPExcel->getActiveSheet()->setCellValue('Q3', '优惠');
        $PHPExcel->getActiveSheet()->setCellValue('R3', '总价');

        $PHPExcel->getActiveSheet()->setCellValue('S3', '实收款');
        $PHPExcel->getActiveSheet()->setCellValue('T3', '订单备注');
        $PHPExcel->getActiveSheet()->setCellValue('U3', '');
        $PHPExcel->getActiveSheet()->setCellValue('V3', '');
        $PHPExcel->getActiveSheet()->setCellValue('W3', '');
        $PHPExcel->getActiveSheet()->setCellValue('X3', '');

        $hang = 4;

        foreach ($data as $num=>$order)
        {
            $res = $order['item'];
            $shuliang   = 0;
            $chanpin    = $hang;
            foreach($res as $row)
            {
                $shuliang = $shuliang + 1;

                //输出订单的商品，由于可能一个人购买多个商品，所以在这先输出了
                $PHPExcel->getActiveSheet()->setCellValue('N' . $chanpin, $row['item_name']);     //商品名称
                $PHPExcel->getActiveSheet()->setCellValue('O' . $chanpin, $row['order_item_unit_price']);    //商品单价
                $PHPExcel->getActiveSheet()->setCellValue('P' . $chanpin, $row['order_item_quantity']);//购买数量
                $PHPExcel->getActiveSheet()->setCellValue('Q' . $chanpin, $row['order_item_discount_amount']); //小计
                $PHPExcel->getActiveSheet()->setCellValue('R' . $chanpin, $row['order_item_amount']); //小计

                $chanpin      = $chanpin + 1;
            }

            for ($kk = $hang; $kk < ($hang + $shuliang); $kk++) {
                //合并单元格
                $PHPExcel->getActiveSheet()->mergeCells('A' . $hang . ':A' . $kk);
                $PHPExcel->getActiveSheet()->mergeCells('B' . $hang . ':B' . $kk);
                $PHPExcel->getActiveSheet()->mergeCells('C' . $hang . ':C' . $kk);
                $PHPExcel->getActiveSheet()->mergeCells('D' . $hang . ':D' . $kk);
                $PHPExcel->getActiveSheet()->mergeCells('E' . $hang . ':E' . $kk);
                $PHPExcel->getActiveSheet()->mergeCells('F' . $hang . ':F' . $kk);
                $PHPExcel->getActiveSheet()->mergeCells('G' . $hang . ':G' . $kk);
                $PHPExcel->getActiveSheet()->mergeCells('H' . $hang . ':H' . $kk);
                $PHPExcel->getActiveSheet()->mergeCells('I' . $hang . ':I' . $kk);
                $PHPExcel->getActiveSheet()->mergeCells('J' . $hang . ':J' . $kk);
                $PHPExcel->getActiveSheet()->mergeCells('K' . $hang . ':K' . $kk);
                /*$PHPExcel->getActiveSheet()->mergeCells('Q' . $hang . ':Q' . $kk);
                $PHPExcel->getActiveSheet()->mergeCells('R' . $hang . ':R' . $kk);*/
                $PHPExcel->getActiveSheet()->mergeCells('S' . $hang . ':S' . $kk);
                $PHPExcel->getActiveSheet()->mergeCells('T' . $hang . ':T' . $kk);
                $PHPExcel->getActiveSheet()->mergeCells('U' . $hang . ':U' . $kk);
                $PHPExcel->getActiveSheet()->mergeCells('V' . $hang . ':V' . $kk);
                $PHPExcel->getActiveSheet()->mergeCells('W' . $hang . ':W' . $kk);
                $PHPExcel->getActiveSheet()->mergeCells('X' . $hang . ':X' . $kk);
            }
            $PHPExcel->getActiveSheet()->setCellValue('A' . ($hang), $num+1);
            $PHPExcel->getActiveSheet()->setCellValue('B' . ($hang), $order['order_id']);
            $PHPExcel->getActiveSheet()->setCellValue('C' . ($hang), $order['order_state_name']);
            $PHPExcel->getActiveSheet()->setCellValue('D' . ($hang), date('Y-m-d H:i:s',$order['order_time']));
            $PHPExcel->getActiveSheet()->setCellValue('E' . ($hang), $order['payment_time']);
            $PHPExcel->getActiveSheet()->setCellValue('F' . ($hang), $order['deposit_trade_no']);
            $PHPExcel->getActiveSheet()->setCellValue('G' . ($hang), $order['buyer_user_name']);
            $PHPExcel->getActiveSheet()->setCellValue('H' . ($hang), $order['order_receiver_name']);
            $PHPExcel->getActiveSheet()->setCellValue('I' . ($hang), $order['da_mobile']." ");
            $PHPExcel->getActiveSheet()->setCellValue('J' . ($hang), $order['address']);
            $PHPExcel->getActiveSheet()->setCellValue('K' . ($hang), $order['logistics_time']);//
            $PHPExcel->getActiveSheet()->setCellValue('L' . ($hang), $order['logistics_name']);//
            $PHPExcel->getActiveSheet()->setCellValue('M' . ($hang), $order['order_tracking_number']);//

            /*$PHPExcel->getActiveSheet()->setCellValue('Q' . ($hang), $order['order_goods_amount']);
            $PHPExcel->getActiveSheet()->setCellValue('R' . ($hang), $order['order_payment_amount']);*/
            $PHPExcel->getActiveSheet()->setCellValue('S' . ($hang), $order['order_payment_amount']);
            $PHPExcel->getActiveSheet()->setCellValue('T' . ($hang), $order['order_message']);
            $PHPExcel->getActiveSheet()->setCellValue('U' . ($hang), '');
            $PHPExcel->getActiveSheet()->setCellValue('V' . ($hang), '');
            $PHPExcel->getActiveSheet()->setCellValue('W' . ($hang), '');
            $PHPExcel->getActiveSheet()->setCellValue('X' . ($hang), '');

            $hang = $hang + $shuliang;
        }

        //设置单元格边框
        $PHPExcel->getActiveSheet()->getStyle('A1:X'.$hang)->applyFromArray($styleArray);
        //设置自动换行
        $PHPExcel->getActiveSheet()->getStyle('A4:X'.$hang)->getAlignment()->setWrapText(true);
        //设置字体大小
        $PHPExcel->getActiveSheet()->getStyle('A4:X'.$hang)->getFont()->setSize(12);
        //垂直居中
        $PHPExcel->getActiveSheet()->getStyle('A1:X'.$hang)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        //水平居中
        $PHPExcel->getActiveSheet()->getStyle('A1:X'.$hang)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

        ob_end_clean();   //***这里再加一个
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$title.xls\"");
        header('Cache-Control: max-age=0');
        $objWriter = PHPExcel_IOFactory::createWriter($PHPExcel, 'Excel5');
        $objWriter->save('php://output');
        exit;
        die();
    }

    //导入订单数据发货
    public function importOrder()
    {
        if (@is_uploaded_file($_FILES['filedata']['tmp_name'])) {
            $upfile = $_FILES["filedata"];
            $file_types = explode(".", $upfile['name']);
            $file_type = $file_types [count($file_types) - 1];

            //判别是不是.xls文件，判别是不是excel文件
            if (strtolower($file_type) != "xls" && strtolower($file_type) != 'xlsx') {
                $msg = '不是Excel文件，重新上传';
                $status = 250;
            } else {
                //获取数组里面的值
                $name = $upfile["name"];//上传文件的文件名
                $type = $upfile["type"];//上传文件的类型
                $size = $upfile["size"];//上传文件的大小
                $tmp_name = $upfile["tmp_name"];//上传文件的临时存放路径

                $savePath = ROOT_PATH;
                $str = date('Ymdhis');
                $file_name = $str . "." . $file_type;

                //是否上传成功
                if (!copy($tmp_name, $savePath . $file_name)) {
                    $msg = '文件上传失败00！';
                    $status = 250;

                } else {
                    ob_end_clean();   //这里再加一个
                    $PHPExcel = new PHPExcel();
                    $filename = $savePath . $file_name;          //导入的Excel
                    $PHPReader = new PHPExcel_Reader_Excel5();
                    $PHPExcel = $PHPReader->load($filename);
                    $currentSheet = $PHPExcel->getSheet(0);
                    $allColumn = $currentSheet->getHighestColumn();
                    $allRow = $currentSheet->getHighestRow();

                    for ($currentRow = 4; $currentRow <= $allRow; $currentRow++) {
                        for ($currentColumn = 'A'; $currentColumn <= $allColumn; $currentColumn++) {
                            $address = $currentColumn . $currentRow;
                            $data[$currentRow][] = $currentSheet->getCell($address)->getValue();
                        }
                    }
                    //throw new Exception(json_encode($data));
                    if (!empty($data)) {
                        foreach ($data as $k => $v) {
                            // 0订单编号 1物流编号 2物流公司id 3发货地址id 4物流备注
                            $column_row = array();
                            $order_id = $v[0]; // 订单编号
                            $order_tracking_number = $v[1]; // 物流单号
                            $logistics_id = $v[2]; //  物流公司id
                            $shipping_id = $v[3]; // 发货地址id
                            $logistics_explain = $v[4]; //物流备注id
                            if (is_null($logistics_id)||is_null($shipping_id)) {

                                $store_id = Zero_Perm::getStoreId();
                                $ss_row = Store_ShippingAddressModel::getInstance()->findOne(array('store_id' => $store_id, 'ss_is_default' => 1));
                                $ss_row = Store_ShippingAddressModel::getInstance()->findOne(array('store_id' => $store_id, 'ss_is_default' => 1));
//                                $ex_row = Store_ExpressLogisticsModel::getInstance()->getOne(array('store_id' => $store_id, 'logistics_is_default' => 1));
                                $ex_row = Store_ExpressLogisticsModel::getInstance()->findOne(array('store_id' => $store_id, 'logistics_name' => $logistics_id));
                                $shipping = $ss_row['ss_id']; //默认发货地址
                                $logistics = $ex_row['logistics_id']; //默认物流公司
                                $column_row['logistics_id'] =$logistics;
                                $shipping_id =  $shipping;
                                //throw new Exception(json_encode( $column_row['logistics_id']));
                            }



                            $column_row['order_id'] = $order_id;
                            $column_row['logistics_time'] = date("Y-m-d", time());;


                            $express_row = Store_ExpressLogisticsModel::getInstance()->getOne($column_row['logistics_id']);
                            $column_row['logistics_name'] = $express_row['logistics_name'];


                            $column_row['order_tracking_number'] = $order_tracking_number;
                            $column_row['logistics_number'] = $express_row['express_pinyin'];;

                            $column_row['logistics_explain'] = $logistics_explain;
                            $column_row['order_logistics_id'] = 0;

                            /* @var $Stock_BillModel Stock_BillModel */
                            $Stock_BillModel = Stock_BillModel::getInstance();

                            /* @var $Order_LogisticsModel Order_LogisticsModel */
                            $Order_LogisticsModel = Order_LogisticsModel::getInstance();


                            $order_base_row = Order_BaseModel::getInstance()->getOne($order_id);


                            //权限判断
                            $user_id = Zero_Perm::getUserId();
                            $store_id = Zero_Perm::getStoreId();
                            $chain_id = Zero_Perm::getChainId();
                            $Order_InfoModel = Order_InfoModel::getInstance();
                            $rows = $Order_InfoModel->get($order_id);


                            $rs_row = array();
                            //查询订单状态 是否是超时取消订单
                            if ($order_base_row['order_state_id'] == StateCode::ORDER_STATE_CANCEL && $rows['order_state_id'] == StateCode::ORDER_STATE_CANCEL) {
                                $flag = false;
                                if (false === check_rs($flag, $rs_row)) {
                                    throw new Zero_Exception_Db(__($v[0].'订单因超时已取消!'));
                                }
                            }

                            // 验证是否是待发货的状态，是 防止重复发货

                            $can_shiping_state = array();
                            $can_shiping_state[] = StateCode::ORDER_STATE_WAIT_PAID; // 已经付款
                            $can_shiping_state[] = StateCode::ORDER_STATE_PICKING; // 待配货
                            $can_shiping_state[] = StateCode::ORDER_STATE_WAIT_SHIPPING; // 待发货

                            if (in_array($order_base_row['order_state_id'], $can_shiping_state)) {

                            } else {
                                $flag = false;
                                if (false === check_rs($flag, $rs_row)) {
                                    throw new Zero_Exception_Db(__($v[0].'发货失败,非待发货状态'));
                                }
                                return false;
                            }

                            if ( Zero_Perm::checkDataRights($store_id, $rows, 'store_id') || Zero_Perm::checkDataRights($chain_id, $rows, 'chain_id')) {
                                if (!$store_id) {
                                    $chain_id = Zero_Perm::getChainId();
                                    $chain_row = Chain_BaseModel::getInstance()->getOne($chain_id);
                                    $store_id = $chain_row['store_id'];
                                }

                                $this->orderBaseModel->sql->startTransactionDb();


                                $flag = $Order_LogisticsModel->saveOrderLogistics($column_row, $store_id, $order_base_row);
                                if (false === check_rs($flag, $rs_row)) {
                                    throw new Zero_Exception_Db(__($v[0].'订单发货失败!'));
                                }

                                $Store_ShippingAddressModel = Store_ShippingAddressModel::getInstance();
                                $shipping_row = $Store_ShippingAddressModel->getOne($shipping_id);

                                if ($shipping_row) {
                                    $order_shipping_row['order_id'] = $order_id;
                                    $order_shipping_row['sa_name'] = $shipping_row['ss_name'];
                                    $order_shipping_row['sa_mobile'] = $shipping_row['ss_mobile'];
                                    $order_shipping_row['sa_telephone'] = $shipping_row['ss_telephone'];
                                    $order_shipping_row['sa_contacter'] = $shipping_row['ss_contacter'];
                                    $order_shipping_row['sa_province_id'] = $shipping_row['ss_province_id'];
                                    $order_shipping_row['sa_province'] = $shipping_row['ss_province'];
                                    $order_shipping_row['sa_city_id'] = $shipping_row['ss_city_id'];
                                    $order_shipping_row['sa_city'] = $shipping_row['ss_city'];
                                    $order_shipping_row['sa_county_id'] = $shipping_row['ss_county_id'];
                                    $order_shipping_row['sa_county'] = $shipping_row['ss_county'];
                                    $order_shipping_row['sa_address'] = $shipping_row['ss_address'];
                                    $order_shipping_row['sa_postalcode'] = $shipping_row['ss_contacter'];
                                    $order_shipping_row['sa_time'] = get_datetime();

                                    $flag = Order_ShippingAddressModel::getInstance()->add($order_shipping_row);

                                    if (false === check_rs($flag, $rs_row)) {
                                        $flag = Order_ShippingAddressModel::getInstance()->save($order_shipping_row);
                                        if (false === check_rs($flag, $rs_row)) {
                                            throw new Zero_Exception_Db(__($v[0].'订单发货失败!'));
                                        }
                                    }
                                }

                                $flag = Order_BaseModel::getInstance()->synDistributorOrder($order_id, StateCode::ORDER_STATE_WAIT_SHIPPING);

                                if (false === check_rs($flag, $rs_row)) {
                                    throw new Zero_Exception_Db(__($v[0].'发货单同步失败!'));
                                }


                                if ($flag && $this->orderBaseModel->sql->commitDb()) {

                                    // 添加发货通知
                                    $message_id = 'order_complete_shipping';
                                    $args = array(
                                        'order_id' => $order_id,
                                    );
                                    Message_TemplateModel::getInstance()->sendNoticeMsg($order_base_row['buyer_user_id'], 0, $message_id, $args);
                                    $data = array('stock_bill_id' => '', 'order_id' => $order_id);
                                    $msg = __('操作成功');
                                    $status = 200;
                                } else {
                                    $this->orderBaseModel->sql->rollBackDb();

                                    $msg = __('操作失败');
                                    $status = 250;
                                }

                            } else {
                                $msg = __('操作失败');
                                $status = 250;
                            }
                        }
                    } else {
                        $msg = '数据为空!';
                        $status = 250;
                    }
                }

            }
        } else {
            $data['1'] = 2;
            $msg = 'failure';
            $status = 250;
        }
        $data = array();
        $this->render('default', $data, $msg, $status);
    }


    /**
     *
     * 更新订单的状态
     */
    public function checkpayorders()
    {

        $order_id = s("order_id");
        $url = "http://101.206.108.14/shop/api/paycheckorder.php";
        $param = [] ;
        $param["order_id"] = $order_id ;
        $result = $this ->curlMethodResponse($url,$param);
        $result = json_decode($result,true);

        $data = array();
        $msg = '';
        $status = 250;
        if($result["status"] == 200){
            $message = $result["message"];
            $msg ="成功". $message ;
            $status = 200;
        }else{
            $status = 250;
            $msg = "失败".$result["message"];
        }

        $this->render('default', $data, $msg, $status);

    }
    /**
     * CURL POST 请求
     * @param $url
     * @param $param
     * @return bool|string
     */
    public static function curlMethodResponse($url, $param = null, $header = array(), $is_post = true) {
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_TIMEOUT, 10);                   //
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);             // 返回数据不直接输出
        //头部
        if($header){
            curl_setopt($curl, CURLOPT_HTTPHEADER, $header);
            curl_setopt($curl, CURLOPT_HEADER, 0);                 //返回response头部信息
        }

        //https
        if(substr($url, 0, 5) == 'https') {
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);     //SSL         报错时使用
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);     //SSL证书认证   报错时使用
        }

        if($is_post){
            curl_setopt($curl, CURLOPT_POST, true);                //post传输数据
            curl_setopt($curl, CURLOPT_POSTFIELDS, $param);              //post传输数据
        }else{
            curl_setopt($curl, CURLOPT_HTTPGET, 1);
        }

        $responseText  = curl_exec($curl);
        curl_close($curl);
        return $responseText;
    }


    /**
     * 获取开票列表,店铺开给平台的
     */
    public function getOrderInvoicetListStore()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 12); //每页记录条数

        $sort = grid_sort();

        $column = array();
        $column['invoice_from'] = 2;


        if($order_id = s('order_id')) {
            $column['order_id:LIKE'] = "%" . $order_id . "%";
        }

        if($invoice_state_id = i('invoice_state_id'))
        {
            if($invoice_state_id > -1){
                $column['invoice_state_id'] = $invoice_state_id;
            }
        }

        if($invoice_is_cancel = i('invoice_is_cancel'))
        {
            if($invoice_is_cancel > -1){
                $column['invoice_is_cancel'] = $invoice_is_cancel;
            }
        }

        if($store_name = s('store_name'))
        {
            $store_ids = Store_BaseModel::getInstance()->findKey(array('store_name:LIKE'=>"%".$store_name."%"));
            if($store_ids){
                $column['store_id'] = $store_ids;
            }else{
                $column['store_id'] = array(-1);
            }
        }


        $data = Order_InvoiceModel::getInstance()->getLists($column, $sort, $page, $rows);

        if($data['items'])
        {
            $store_ids = array_column($data['items'], 'store_id');
            $store_base_rows = Store_BaseModel::getInstance()->get($store_ids);

            if($store_base_rows)
            {
                foreach ($data['items'] as $key => $value){
                    $data['items'][$key]['store_name'] = $store_base_rows[$value['store_id']]['store_name'];
                }
            }

        }

        $data['cond'] = $column;

        $this->render('default', $data);
    }


    /**
     * 获取开票列表,平台开给用户的
     */
    public function getOrderInvoicetList()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 12); //每页记录条数

        $sort = grid_sort();

        $column = array();
        $column['invoice_from'] = 1;


        if($order_id = s('order_id')) {
            $column['order_id:LIKE'] = "%" . $order_id . "%";
        }

        if($invoice_state_id = i('invoice_state_id'))
        {
            if($invoice_state_id > -1){
                $column['invoice_state_id'] = $invoice_state_id;
            }
        }

        if($invoice_is_cancel = i('invoice_is_cancel'))
        {
            if($invoice_is_cancel > -1){
                $column['invoice_is_cancel'] = $invoice_is_cancel;
            }
        }

        if($store_name = s('store_name'))
        {
            $store_ids = Store_BaseModel::getInstance()->findKey(array('store_name:LIKE'=>"%".$store_name."%"));
            if($store_ids){
                $column['store_id'] = $store_ids;
            }else{
                $column['store_id'] = array(-1);
            }
        }


        $data = Order_InvoiceModel::getInstance()->getLists($column, $sort, $page, $rows);

        if($data['items'])
        {
            $store_ids = array_column($data['items'], 'store_id');
            $store_base_rows = Store_BaseModel::getInstance()->get($store_ids);

            if($store_base_rows)
            {
                foreach ($data['items'] as $key => $value){
                    $data['items'][$key]['store_name'] = $store_base_rows[$value['store_id']]['store_name'];
                }
            }

        }

        $data['cond'] = $column;

        $this->render('default', $data);
    }



    /**
     * 开票详情页
     */
    public function invoiceManage()
    {
        $sort = grid_sort();

        $column = array();

        $ids = s('id');
        $order_invoice_id = explode(',',$ids);

        $column['order_invoice_id'] = $order_invoice_id;
        //$column['invoice_state_id']   = 1;

        $invoice_list = Order_InvoiceModel::getInstance()->find($column, $sort);

        $invoice_list = array_values($invoice_list);

        if($invoice_list)
        {
            $store_ids = array_column($invoice_list, 'store_id');
            $store_base_rows = Store_BaseModel::getInstance()->get($store_ids);

            $order_ids = array_column($invoice_list, 'order_id');
            $order_base_rows = Order_BaseModel::getInstance()->get($order_ids);

            if($store_base_rows)
            {
                foreach ($invoice_list as $key => $value){
                    $order_item_rows = Order_ItemModel::getInstance()->find(array('order_id'=>$value['order_id']));
                    $invoice_list[$key]['store_name'] = $store_base_rows[$value['store_id']]['store_name'];
                    $invoice_list[$key]['order_base'] = $order_base_rows[$value['order_id']];

                    $invoice_list[$key]['goods_list'] = array_values($order_item_rows);
                }
            }

        }

        $data['invoice_list'] = $invoice_list;
        $data['cond'] = $column;

        $data['ids'] = $ids;

        $this->render('default', $data);
    }


    /**
     * 开票详情页
     */
    public function uploadInvoice()
    {
        $ids      = s('order_invoice_ids');
        $invoice_url = s('invoice_url');
        $order_invoice_id = explode(',',$ids);

        $column['order_invoice_id']   = $order_invoice_id;
        $column['invoice_state_id']   = 1;

        $field_row = array();
        $field_row['invoice_url']  = $invoice_url;
        $field_row['invoice_time'] = get_datetime();
        $field_row['invoice_state_id'] = 2;
        $flag = Order_InvoiceModel::getInstance()->editCond($column, $field_row);

        if($flag){
            $status = 200;
            $msg = "";
        }else{
            $status = 250;
            $msg = "操作失败";
        }

        $data = array();

        $this->render('default', $data,$msg, $status);
    }

    /**
     * 开票详情页
     */
    public function invoiceDetail()
    {
        $sort = grid_sort();

        $column = array();

        $ids = s('id');
        $order_invoice_id = explode(',',$ids);

        $column['order_invoice_id'] = $order_invoice_id;
        //$column['invoice_state_id']   = 1;

        $invoice_list = Order_InvoiceModel::getInstance()->find($column, $sort);

        $invoice_list = array_values($invoice_list);

        if($invoice_list)
        {
            $store_ids = array_column($invoice_list, 'store_id');
            $store_base_rows = Store_BaseModel::getInstance()->get($store_ids);

            $order_ids = array_column($invoice_list, 'order_id');
            $order_base_rows = Order_BaseModel::getInstance()->get($order_ids);

            if($store_base_rows)
            {
                foreach ($invoice_list as $key => $value){
                    $order_item_rows = Order_ItemModel::getInstance()->find(array('order_id'=>$value['order_id']));
                    $invoice_list[$key]['store_name'] = $store_base_rows[$value['store_id']]['store_name'];
                    $invoice_list[$key]['order_base'] = $order_base_rows[$value['order_id']];

                    $invoice_list[$key]['goods_list'] = array_values($order_item_rows);
                }
            }

        }

        $data['invoice_list'] = $invoice_list;
        $data['cond'] = $column;

        $data['ids'] = $ids;

        $this->render('default', $data);
    }


    /**
     * 开票详情页
     */
    public function invoiceDetailStore()
    {
        $sort = grid_sort();

        $column = array();

        $ids = s('id');
        $order_invoice_id = explode(',',$ids);

        $column['order_invoice_id'] = $order_invoice_id;
        //$column['invoice_state_id']   = 1;

        $invoice_list = Order_InvoiceModel::getInstance()->find($column, $sort);

        $invoice_list = array_values($invoice_list);

        if($invoice_list)
        {
            $store_ids = array_column($invoice_list, 'store_id');
            $store_base_rows = Store_BaseModel::getInstance()->get($store_ids);

            $order_ids = array_column($invoice_list, 'order_id');
            $order_base_rows = Order_BaseModel::getInstance()->get($order_ids);

            if($store_base_rows)
            {
                foreach ($invoice_list as $key => $value){
                    $order_item_rows = Order_ItemModel::getInstance()->find(array('order_id'=>$value['order_id']));
                    $invoice_list[$key]['store_name'] = $store_base_rows[$value['store_id']]['store_name'];
                    $invoice_list[$key]['order_base'] = $order_base_rows[$value['order_id']];

                    $invoice_list[$key]['goods_list'] = array_values($order_item_rows);
                }
            }

        }

        $data['invoice_list'] = $invoice_list;
        $data['cond'] = $column;

        $data['ids'] = $ids;

        $this->render('default', $data);
    }

    
     public function changeShopNotes(){
        
    
        $store_id   = Zero_Perm::getStoreId();
        $order_id   = s('id');
        $shop_notes = s('shop_notes');
        
        $flag =  Order_BaseModel::getInstance()->editCond(array('order_id'=>$order_id,'store_id'=>$store_id),array('shop_notes'=>$shop_notes));
        
        if($flag){
            $status = 200;
            $msg = "";
        }
        else{
             $status = 250;
            $msg = "";
        }
        
         $this->render('default', array(),$msg,$status);
    }


}
?>