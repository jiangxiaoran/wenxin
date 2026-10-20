<?php if (!defined('ROOT_PATH')) exit('No Permission');


class Order_BaseCtl extends SellerAdminController
{   

    /**
     * 订单详细信息-检索不分也行，cache首页
     * 
     * @access public
     */
    public function index()
    {
        $data = $this->getUrl('Store_Config', 'get', null);

        $this->render('default', $data['data'], $data['msg'], $data['status']);
    }
    
    /**
     * 订单详细信息-检索不分也行，cache管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('default');
    }
    
    public function logisticsManage()
    {
        $data = $this->getUrl('Order_Base', 'logisticsRows', 'seller');
       
        $this->render('manage',$data);
    }

    // 修改物流信息
    public function editLogistics()
    {
        $data = $this->getUrl('Order_Base', 'logisticsRowsInfo', 'seller');

        $this->render('manage',$data);
    }


    /**
     * 订单核销---通过提货核销
     */
    public function checkPickUpCode()
    {
        $this->render('default');
    }


    /**
     * 订单审核详细信息
     *
     * @access public
     */
    public function detail()
    {

        // $data = $this->getUrl('Store_Config', 'get', null);

        // $this->render('default', $data['data'], $data['msg'], $data['status']);
       
        $this->render('default');
    }

    /**
     * 订单Excel导出/打印页面
     */
    public function push(){

        $this -> pushPhpExcel();
        return true ;
        $data = $this->getUrl('Order_Base', 'getOrderDetail', 'seller');
        if (i('export',0) === 1){
            $filename = "订单-" . $data['data']['order_id'];
            $filename = str_replace('+', '%20', urlencode($filename)); //使用urlencode对文件名进行重新编码
            ob_end_clean();
            ob_start();
            header("Content-type: application/vnd.ms-excel; charset=utf-8");
            header("Content-Disposition: attachment;filename={$filename}.xlsx");
        }
        if( $data['data']["order_invoice_title"] == "积分换购"){
            $data['data']["order_message"] = "积分换购";
        }

        // 整理一下数据信息
        $acptice = 0 ;
        $order_points_fee = 0 ;
        foreach($data['data']["items"]  as $k=>$v){

            $data['data']["items"][$k]["item_unit_saleprice"] = $v["order_item_amount"] / $v["order_item_quantity"];
            $v["order_item_amount"] = $data['data']["items"][$k]["order_item_amount"] = $v["order_item_amount"] / $v["order_item_quantity"];
            $acptice += ($v["item_unit_price"] - $v["order_item_amount"]) *   $v["order_item_quantity"];
            $order_item_points_fee = $v["order_item_points_fee"];
            $order_points_fee  +=  $order_item_points_fee  ;
        }

        if($data['data']["order_payment_amount"] >0){

        }else{
            $data['data']["order_discount_amount"] = 0 ;
        }
        if( $data['data']["is_jd_order"]!=2)
        {
            $data['data']["acptice"] =  $acptice  -  $data['data']["order_discount_amount"]  ;
        }else{
            $data['data']["acptice"] = 0 ;
        }
        $data['data']["order_points_fee"] =$order_points_fee;
        $this->render('default', $data['data'], $data['msg'], $data['status']);
    }
    /**
     * 出库单Excel导出/打印页面
     */
    public function outStock(){

        $data = $this->getUrl('Stock_Bill', 'get', 'invoicing');

        if (i('export',0) === 1){
            $filename = "出库单-" . $data['data']['stock_bill_id'];
            header("Content-type: application/vnd.ms-excel; charset=utf-8");
            header("Content-Disposition: attachment; filename=$filename.xls");
        }

        $this->render('default', $data['data'], $data['msg'], $data['status']);
    }
    /**
     * 送货单Excel导出/打印页面
     */
    public function outLogistics(){

        $data = $this->getUrl('Stock_Bill', 'get', 'invoicing');
        if (i('export',0) === 1){
            $filename = "送货单-" . $data['data']['order_id'];
            header("Content-type: application/vnd.ms-excel; charset=utf-8");
            header("Content-Disposition: attachment; filename=$filename.xls");
        }

        $this->render('default', $data['data'], $data['msg'], $data['status']);
    }
    
    /**
     * 送货单Excel导出/打印页面
     */
    public function payVerify(){

        $order_id = s('order_id');
        $data = Order_InfoModel::getInstance()->getOne($order_id);
        
        $this->render('default', $data);
    }
    
    
     /**
     * 送货单Excel导出/打印页面
     */
    public function doVerifyPay(){

        $order_id = s('order_id');
        $pay_verify_status = i('pay_verify_status');
        
        if(!in_array($pay_verify_status,array(0,1)))
        {
            throw new Exception('参数有误');
        }
        
        $store_id = Zero_Perm::getStoreId();
        
        $data = Order_InfoModel::getInstance()->findOne(array('order_id'=>$order_id,'store_id'=>$store_id));
        
        if(empty($data))
        { 
            throw new Exception('参数有误');
        }
        
        if($pay_verify_status == 1)
        {
            $field_row = array();
            $field_row['order_state_id']  = 2020;
            $field_row['order_is_paid']   = 3013;
            $field_row['payment_time']    = get_datetime();
            $field_row['order_finance_review'] = 1;
        }
        else
        {
             $field_row['order_finance_review'] = 2;
        }
       
        $flag  = Order_InfoModel::getInstance()->edit($order_id,$field_row,false);
        $flag2 = Order_BaseModel::getInstance()->edit($order_id,array('order_state_id'=>2020),false);
        
        if($flag){
            $status = 200;
            $msg = '操作成功';
        }else{
            $status = 250;
            $msg = '操作失败';
        }
        
        
        // $data['order_state_id']  = 2020;
        // $data['order_is_paid']   = 3013;
        // $data['payment_time']    = get_datetime();
        // $data['order_finance_review'] = 1;
        
        $this->render('default',$data,$msg, $status);
    }

    /**
     * 电子面单打印页面
     */
    public function eorderPrint(){
        $order_id = s('order_id');
        $logistics_code = s('logistics_code');
        $kdo = new Api_KdNiao();
        $kdo->buildForm( $order_id,$logistics_code );
        die();
    }

    
    /**
     * 订单审核的
     * @return [type] [description]
     */
    public function verifyOrderManage()
    {
        $data = $this->getUrl('Order_Base', 'verifyOrderBaseInfo', 'seller');
        $this->render('manage',$data);
    }


    public function pushPhpExcel(){




        $data = $this->getUrl('Order_Base', 'getOrderDetail', 'seller');
        if($data['data']["order_invoice_title"] == "积分换购"){
            $data['data']["order_message"] = "积分换购";
        }
        // 整理一下数据信息
        $acptice = 0 ;
        $order_points_fee = 0 ;
        foreach($data['data']["items"]  as $k=>$v){
            $data['data']["items"][$k]["item_unit_saleprice"] = $v["order_item_amount"] / $v["order_item_quantity"];
            $v["order_item_amount"] = $data['data']["items"][$k]["order_item_amount"] = $v["order_item_amount"] / $v["order_item_quantity"];
            $acptice += ($v["item_unit_price"] - $v["order_item_amount"]) *   $v["order_item_quantity"];
            $order_item_points_fee = $v["order_item_points_fee"];
            $order_points_fee  +=  $order_item_points_fee  ;
        }
        if($data['data']["order_payment_amount"] >0){
        }else{
            $data['data']["order_discount_amount"] = 0 ;
        }
        if( $data['data']["is_jd_order"]!=2)
        {
            $data['data']["acptice"] =  $acptice  -  $data['data']["order_discount_amount"]  ;
        }else{
            $data['data']["acptice"] = 0 ;
        }
        $data['data']["order_points_fee"] =$order_points_fee;





        $orderDetail = $data['data'] ;

        $filename = "订单-" . $orderDetail['order_id'];
        $filename = str_replace('+', '%20', urlencode($filename)); //使用urlencode对文件名进行重新编码

        $title = "订单详情";
        $file = $filename.'.xls';
        $type = 'Excel5';


        $countData = 11 ;



        $objPHPExcel = new \PHPExcel();


        $a1value =  $data['store_name'] . "订货单";

        $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'A1', $a1value )     ;
        $objPHPExcel->getActiveSheet()->mergeCells('A1:J1');      //合并
        $objPHPExcel->getActiveSheet()->getStyle('A1:J1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_JUSTIFY);//水平方向上两端对齐
        $style = array( 'alignment' => array( 'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER ) );
        $objPHPExcel->getActiveSheet()->getStyle("A1:J1")->applyFromArray($style);
        $objPHPExcel->getActiveSheet()->getStyle('A1')->getFont()->setSize(20);
        $objPHPExcel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle( 'A1:J1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        $objPHPExcel->getActiveSheet()->getStyle('A1:J1')->getFill()->getStartColor()->setARGB('FFC0C0C0');





        $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'A2', '订单编号' )     ;
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'B2',  $orderDetail['order_id'] )  ;
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'C2', '下单日期' )     ;
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'D2', $orderDetail['order_time'] )     ;
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'E2', '预交货日期' )     ;
        $objPHPExcel->getActiveSheet()->mergeCells('E2:F2');      //合并

        $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'G2', $orderDetail['order_time'] )     ;
        $objPHPExcel->getActiveSheet()->mergeCells('G2:J2');      //合并


        $style = array( 'alignment' => array( 'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER ) );
        $objPHPExcel->getActiveSheet()->getStyle("E2:F2")->applyFromArray($style);


        $style = array( 'alignment' => array( 'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER ) );
        $objPHPExcel->getActiveSheet()->getStyle("G2:J2")->applyFromArray($style);




        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(25);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(25);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(25);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(25);
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(25);
        $objPHPExcel->getActiveSheet()->getDefaultRowDimension()->setRowHeight(20);#设置单元格行高




        $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'A3', '公司名称' )     ;
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'B3', $orderDetail['delivery']['da_name'] )     ;
        $objPHPExcel->getActiveSheet()->mergeCells('B3:D3');      //合并

        $style = array( 'alignment' => array( 'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER ) );
        $objPHPExcel->getActiveSheet()->getStyle("B3:D3")->applyFromArray($style);


        $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'E3', '联系人' )     ;
        $objPHPExcel->getActiveSheet()->mergeCells('E3:F3');      //合并
        $style = array( 'alignment' => array( 'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER ) );
        $objPHPExcel->getActiveSheet()->getStyle("E3:F3")->applyFromArray($style);


        $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'G3', $orderDetail['delivery']['da_name'] )     ;
        $objPHPExcel->getActiveSheet()->mergeCells('G3:J3');      //合并
        $style = array( 'alignment' => array( 'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER ) );
        $objPHPExcel->getActiveSheet()->getStyle("G3:J3")->applyFromArray($style);




        $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'A4', '收货地址' )     ;
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'B4', $orderDetail['delivery']['da_province'] . '/' . $orderDetail['delivery']['da_city'] . '/' . $orderDetail['delivery']['da_county'] . ',' . $orderDetail['delivery']['da_address'] )     ;

        $objPHPExcel->getActiveSheet()->mergeCells('B4:D4');      //合并

        $style = array( 'alignment' => array( 'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER ) );
        $objPHPExcel->getActiveSheet()->getStyle("B4:D4")->applyFromArray($style);


        $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'E4', '联系电话' )     ;
        $objPHPExcel->getActiveSheet()->mergeCells('E4:F4');      //合并
        $style = array( 'alignment' => array( 'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER ) );
        $objPHPExcel->getActiveSheet()->getStyle("E4:F4")->applyFromArray($style);



        $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'G4', $orderDetail['delivery']['da_mobile'] )     ;

        $objPHPExcel->getActiveSheet()->mergeCells('G4:J4');      //合并
        $style = array( 'alignment' => array( 'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER ) );
        $objPHPExcel->getActiveSheet()->getStyle("G4:J4")->applyFromArray($style);




        $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'A5', '商品明细' )     ;
        $objPHPExcel->getActiveSheet()->mergeCells('A5:J5');      //合并
        $objPHPExcel->getActiveSheet()->getStyle('A5:J5')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_JUSTIFY);//水平方向上两端对齐
        $style = array( 'alignment' => array( 'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER ) );
        $objPHPExcel->getActiveSheet()->getStyle("A5:J5")->applyFromArray($style);
        $objPHPExcel->getActiveSheet()->getStyle('A5')->getFont()->setSize(20);
        $objPHPExcel->getActiveSheet()->getStyle('A5')->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle( 'A5:J5')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        $objPHPExcel->getActiveSheet()->getStyle('A5:J5')->getFill()->getStartColor()->setARGB('FFC0C0C0');



        $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'A6', '序号' )     ;
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'B6', '商品名称' )     ;


        $objPHPExcel->getActiveSheet()->mergeCells('B6:E6');      //合并
        $style = array( 'alignment' => array( 'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER ) );
        $objPHPExcel->getActiveSheet()->getStyle("B6:E6")->applyFromArray($style);


        $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'F6', '单价(元)' )     ;
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'G6', '数量' )     ;
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'H6', '计量单位' )     ;
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'I6', '金额小计(元)' )     ;
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'J6', '备注' )     ;


        $index = 7;

        foreach ($orderDetail['items'] as $key=>$item){

            $item_unit_price = sprintf("%.2f",$item['item_unit_price']) ;
            $order_item_quantity = $item['order_item_quantity'] ;
            $unit_name = $item['unit_name'] ;
            $order_item_quantityii = sprintf("%.2f", $item['order_item_quantity'] * $item['item_unit_price']) ;
            $order_item_note =  $item['order_item_note'] ;
            $aket = $key+1 ;


            $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'A'.$index,  $aket )     ;
            $style = array( 'alignment' => array( 'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER ) );
            $objPHPExcel->getActiveSheet()->getStyle('A'.$index)->applyFromArray($style);

            $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'B'.$index, $item['item_name'] )     ;
            $objPHPExcel->getActiveSheet()->mergeCells('B'. $index.':E'.$index);      //合并
            $style = array( 'alignment' => array( 'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER ) );
            $objPHPExcel->getActiveSheet()->getStyle('B'. $index.':E'.$index)->applyFromArray($style);


            $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'F'.$index, $item_unit_price )     ;
            $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'G'.$index, $order_item_quantity  )     ;
            $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'H'.$index, $unit_name )     ;
            $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'I'.$index,  $order_item_quantityii )     ;
            $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'J'.$index, $order_item_note  )     ;

            $index =  $index + 1 ;
            $countData += 1 ;
        }





        $endindex = $index  ;

        $order_shipping_fee = sprintf("%.2f", $orderDetail['order_shipping_fee']) ;
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'A'. $endindex, '订单运费（元）：' )     ;
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$endindex.':E'.$endindex);      //合并
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'I'.$endindex, $order_shipping_fee  )     ;


        $endindex = 1 +  $endindex  ;

        $redpacket_price = "-".sprintf("%.2f", $orderDetail['redpacket_price']) ;
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'A'. $endindex, '优惠券抵扣（元）：' )     ;
        $objPHPExcel->getActiveSheet()->mergeCells('A'. $endindex.':E'.$endindex);      //合并
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'I'.$endindex, $redpacket_price )     ;



        $endindex = 1 +  $endindex  ;

        $acptice = "-".sprintf("%.2f", $orderDetail['acptice']) ;
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'A'. $endindex, '活动价格抵扣（元）：' )     ;
        $objPHPExcel->getActiveSheet()->mergeCells('A'. $endindex.':E'.$endindex);      //合并
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'I'.$endindex, $acptice )     ;


        $endindex = 1 +  $endindex  ;

        $order_discount_amount = "-".sprintf("%.2f", $orderDetail['order_discount_amount']) ;
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'A'. $endindex, '会员折扣：' )     ;
        $objPHPExcel->getActiveSheet()->mergeCells('A'. $endindex.':E'.$endindex);      //合并
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'I'.$endindex, $order_discount_amount )     ;



        $endindex = 1 +  $endindex  ;


        $countmsg = "合计";
        if($orderDetail['order_message']=="积分换购"){
            $countmsg .="【积分订单】";
        }else{
            $countmsg .="【购买订单】";
        }
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'A'. $endindex, $countmsg.":" )     ;
        $objPHPExcel->getActiveSheet()->mergeCells('A'. $endindex.':E'.$endindex);      //合并

        $order_item_quantity = array_sum(array_column($orderDetail['items'], 'order_item_quantity')) ;
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'G'.$endindex, $order_item_quantity )     ;

        $order_message_txt = "";
        if($orderDetail['order_message']=="积分换购"){
            $order_message_txt .="积分:".$orderDetail['order_points_fee'];
        }else{
            $order_message_txt .="价格:".sprintf("%.2f", $orderDetail['order_payment_amount']) ;
        }

        $objPHPExcel->setActiveSheetIndex(0)->setCellValue( 'I'.$endindex, $order_message_txt  )     ;


        $style_array = array(
            'borders' => array(
                'allborders' => array(
                    'style' => \PHPExcel_Style_Border::BORDER_THIN
                )
            )
        );


        $objPHPExcel->getActiveSheet()->getStyle('A1:J'.$countData)->applyFromArray($style_array);




        $objPHPExcel->createSheet();
        $objPHPExcel->getActiveSheet()->setTitle($title);
        $objPHPExcel->setActiveSheetIndex(0);

        ob_end_clean();//清除缓冲区,避免乱码


        if (i('export',0) === 1){
            $objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, $type);

            header("Content-Type: application/force-download");
            header("Content-Type: application/octet-stream");
            header("Content-Type: application/download");
            $ua = $_SERVER["HTTP_USER_AGENT"];

            if (preg_match("/MSIE/", $ua)) {
                header('Content-Disposition: attachment; filename="' . $file . '"');
            } else if (preg_match("/Firefox/", $ua)) {
                header('Content-Disposition: attachment; filename*="utf8\'\'' . $file . '"');
            } else {
                header('Content-Disposition: attachment; filename="' . $file . '"');
            }

            header("Content-Transfer-Encoding: binary");
            header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
            header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
            header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
            header("Pragma: no-cache");
            $objWriter->save('php://output');

        }

        $objWriteHTML = new PHPExcel_Writer_HTML($objPHPExcel); //输出网页格式的对象
        $objWriteHTML->save("php://output");

        die();
        $this->render('default', $data['data'], $data['msg'], $data['status']);



    }

    public function pushs(){
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 9999); //每页记录条数
        $sort = grid_sort();

        $column_row = array();
        if ($order_state_id = i('order_state_id'))
        {
           if($order_state_id == 2030){
                 // 待发货的的东西
                $can_shiping_state = array();
                $can_shiping_state[] = StateCode::ORDER_STATE_WAIT_PAID; // 已经付款
                $can_shiping_state[] = StateCode::ORDER_STATE_PICKING; // 待配货
                $can_shiping_state[] = StateCode::ORDER_STATE_WAIT_SHIPPING; // 待发货
                $column_row['order_state_id:IN'] = $can_shiping_state;
           }else{
                $column_row['order_state_id'] = $order_state_id;
           }
        }

        if ($order_title = s('order_title'))
        {
            $column_row['order_title:LIKE'] =  '%' . $order_title . '%';
        }

        if ($order_id = s('order_id'))
        {
            $column_row['order_id:LIKE'] = '%'. $order_id.'%';
        }


        if( $buyer_user_name = s('buyer_user_name') ){
            $user = User_BaseModel::getInstance()->find(['user_account:LIKE'=>'%' . $buyer_user_name . '%']);
            $column_row['buyer_user_id'] = array_column($user,'user_id');
        }

        if( $store_name = s('store_name') ){
            $store = Store_BaseModel::getInstance()->find(['store_name:LIKE'=>'%' . $store_name . '%']);
            $column_row['store_id'] = array_column($store,'store_id');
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

        //权限判断

        $data = array();

        if ( Zero_Perm::getStoreId()) {
            $store_id = Zero_Perm::getStoreId();
            $column_row['store_id'] = $store_id;
        } elseif( Zero_Perm::getSubsiteId() ){
            $store_id = Zero_Perm::getSubsiteStore();
            $column_row['store_id'] = $store_id;
        } else {

        }
        
        if($act_order_state_id = s('act_order_state_id') ){
           // 待发货的订单列表信息
            if($act_order_state_id  == "waitshiping"){
               $column_row["order_state_id:IN"] = array(StateCode::ORDER_STATE_WAIT_SHIPPING) ;
            } 
        }

        $static_act =  s('static_act') ;
        if($static_act == "1"){
           $column_row['order_year']   = date('Y'); // 订单日-索引查询
           $column_row['order_month']   = date('m'); // 订单日-索引查询
           $column_row['order_day']   = date('d'); // 订单日-索引查询
        }
        if($static_act == "2"){
            $column_row['order_year']   = date('Y'); // 订单日-索引查询
           $column_row['order_month']   = date('m'); // 订单日-索引查询
           $column_row['order_day']   = date('d'); // 订单日-索引查询
           $column_row['order_is_paid']   = StateCode::ORDER_PAID_STATE_YES;
        }
        if($static_act == "3"){
           $column_row['order_year']   = date('Y'); // 订单日-索引查询
           $column_row['order_month']   = date('m'); // 订单日-索引查询
           $column_row['order_day']   = date('d'); // 订单日-索引查询
           $column_row['order_is_paid']   = StateCode::ORDER_PAID_STATE_NO;
        }

        if($static_act == "4"){
           // 全部的订单
        }

        if($static_act == "5"){
           // 已经完成的
            $column_row['order_state_id']   = StateCode::ORDER_STATE_FINISH;
        }
        if($static_act == "6"){
           // 已经发货的订单数据
            $column_row['order_is_shipped:IN'] = array(StateCode::ORDER_SHIPPED_STATE_PART,StateCode::ORDER_SHIPPED_STATE_YES);
        }
        if($static_act == "7"){
           // 待付款
            $column_row['order_state_id']   = StateCode::ORDER_STATE_WAIT_PAY;
        }
        if($static_act == "8"){
           // 待评价的
            $column_row['order_buyer_evaluation_status']   = StateCode::ORDER_ITEM_EVALUATION_NO;
            $column_row['order_state_id']   = StateCode::ORDER_STATE_FINISH;
        }

        $Order_BaseModel = new Order_BaseModel();
        $data = $Order_BaseModel->getLists($column_row, ['order_time'=>'desc'], $page, $rows);

        $buyeruserid = array_column($data['items'],"buyer_user_id") ;
        $uwhere = [] ;
        $uwhere["user_id"] = $buyeruserid ;
        $userLists = User_BaseModel::getInstance()->find($uwhere);

        // 查询发货地址信息
        $orderidlist = array_column($data['items'],"order_id") ;
        $uwhere = [] ;
        $uwhere["order_id"] = $orderidlist ;
        if($orderidlist){
            Order_DeliveryAddressModel::getInstance()->sql->setLimit($rows);
            $deliveryrow= Order_DeliveryAddressModel::getInstance()->get($orderidlist);
        }


        // user_nickname
        foreach($data['items'] as$key =>$val )
        {
            $nickname = "";
            if(isset($userLists[$val['buyer_user_id']])){
                $nickname = $userLists[$val['buyer_user_id']]["user_nickname"] ;
            }
            $data['items'][$key]['nickname'] = $nickname;

            $daaddress = "";
			$da_mobile = "";
			$da_name ="";
            if(isset($deliveryrow[$val['order_id']])){
                $deliveryrowinfo = $deliveryrow[$val['order_id']] ;
                $daaddress = $deliveryrowinfo["da_province"]." ".$deliveryrowinfo["da_city"]." ".$deliveryrowinfo["da_county"]." ".$deliveryrowinfo["da_address"];
				$da_name = $deliveryrowinfo['da_name'];
				$da_mobile = $deliveryrowinfo['da_mobile'];
			}
            $data['items'][$key]['daaddress'] = $daaddress;
			$data['items'][$key]['da_name']   = $da_name;
			$data['items'][$key]['da_mobile'] = $da_mobile;


            $Activity_GroupbookingHistoryModel = Activity_GroupbookingHistoryModel::getInstance();
            $gph_row = $Activity_GroupbookingHistoryModel->findOne( array('order_id'=> $val['order_id']) );
            $data['items'][$key]['gph']=$gph_row;
            if($gph_row)
            {
                $acvitifyinfo  =Store_ActivityBaseModel::getInstance()->findOne(array("activity_id"=>$gph_row['activity_id']));
                $data['items'][$key]['activity']=$acvitifyinfo ;
            }
            
            // 拼团状态
            $gphstatus = "普通订单";
            if($gph_row){
                 $gphstatus = "";
                
                if($gph_row["gb_enable"] == "2"){
                     $gphstatus = "拼团进行中";
                 }

                if($gph_row["gb_enable"] == "2" && $acvitifyinfo["activity_state"] == "1"){
                    $gphstatus = "拼团进行中";
                }
                if($gph_row["gb_enable"] == "2" && $acvitifyinfo["activity_state"] == "2"){
                    $gphstatus = "拼团失败";
                }
                if($gph_row["gb_enable"] == "2" && $acvitifyinfo["activity_state"] == "3"){
                    $gphstatus = "拼团失败";
                }
                if($gph_row["gb_enable"] == "2" && !$acvitifyinfo){
                    $gphstatus = "拼团失败";
                }
                if($gph_row["gb_enable"] == "0"){
                    $gphstatus = "拼团失败";
                }

                if($gph_row["gb_enable"] == "1"){
                    $gphstatus = "拼团成功";
                }
            }
            
            $data['items'][$key]['gphstatus']=$gphstatus ;

            //判断改订单是否可以发货(通过退货数量比对，这里不合理)
            $gift_and_bargain_rows = array();
            $if_action = false;
            $order_item = Order_ItemModel::getInstance()->find(array('order_id' => $val['order_id']));

            foreach ($order_item as $v)
            {
                if( $v['activity_id'] ){
                    $activity_rule = json_decode( $v['activity_rule'],true );
                    $rule = $activity_rule['rule'];
                    if( $v['activity_type_id'] == StateCode::ACTIVITY_TYPE_GIFT ){
                        foreach ($rule as $key1 => $val1 ) {
                            if( in_array($v['item_id'],$val1['item']) ){
                                $gift_and_bargain_rows[] = $v['order_item_id'];
                            }
                        }
                    }
                }

                if( $v['order_item_quantity'] > $v['order_item_return_num'] && !in_array($v['order_item_id'],$gift_and_bargain_rows)){
                    $if_action = true;
                    break;
                }
            }



            $goodsTextArr = [];
            foreach ($order_item as $v)
            {
                $goodsTextArr[] = $v['item_name'] . ' X ' . $v['order_item_quantity'];
            }
            $data['items'][$key]['order_goods_list'] = implode(', ', $goodsTextArr);

            //撤销退款，可以发货
           $order_return= Order_ReturnModel::getInstance()->findOne(array('order_id' => $val['order_id']));
           if( $order_return)
           {
            if( $order_return['return_state_id']==StateCode::RETURN_PROCESS_CANCEL || $order_return['return_state_id']==StateCode::RETURN_PROCESS_REFUSED )
            {
                $if_action = true;
            }
           }
            $data['items'][$key]['if_action'] = $if_action;
            //是否可以发货
            $canShipping = $Order_BaseModel->canShipping($val['order_id'],$val['order_state_id']);
            if( $canShipping ){
                //如果都退货了也不能发货了
                $where = [
                    'order_id' => $val['order_id'],
                    'return_state_id' => [3100,3105,3110,3115,3120,3125]
                ];
                $returnIds = Order_ReturnModel::getInstance()->findKey($where);
                if($returnIds){
                    $returnItemLists = Order_ReturnItemModel::getInstance()->find(['return_id' => $returnIds]);
                    $orderItemQuantitys = array_sum(array_column($order_item,'order_item_quantity'));
                    $returnItemQuantitys = array_sum(array_column($returnItemLists,'return_item_num'));
                    if( $returnItemQuantitys >= $orderItemQuantitys ){
                        $canShipping = false;
                    }
                }
            }
            $data['items'][$key]['canShipping']=$canShipping;
        }
 
        $data["column_row"] = $column_row ;
        foreach ($data['items'] as $key => $value) {
             if($value['order_is_shipped']==3030){
                 $data['items'][$key]['order_is_shipped'] = '未发货';
             }
             if($value['order_is_shipped']==3031){
                 $data['items'][$key]['order_is_shipped'] = '部分发货';
             }
             if($value['order_is_shipped']==3032){
                 $data['items'][$key]['order_is_shipped'] = '已发货';
             }

              //撤销退款，可以发货
           $order_return= Order_ReturnModel::getInstance()->findOne(array('order_id' => $value['order_id']));
           $order_return_state_id = 0 ;
           if( $order_return)
           {
            if( $order_return['return_state_id']==StateCode::RETURN_PROCESS_CANCEL || $order_return['return_state_id']==StateCode::RETURN_PROCESS_REFUSED )
            {
                $if_action = true;
            }else{
                $order_return_state_id = 1 ;
            }
           }

            if($value['payment_type_id']==1032){
                $data['items'][$key]['payment_type_name'] = '在线支付';
            }
            if($value['payment_type_id']==1035){
                $data['items'][$key]['payment_type_name'] = '线下支付';
            }
            if($value['payment_voucher_is_upload']==0){
                $data['items'][$key]['payment_voucher_is_upload'] = '未上传';
            }
            if($value['payment_voucher_is_upload']==1){
                $data['items'][$key]['payment_voucher_is_upload'] = '已上传';
            }

            // 付款状态
            $order_is_paidlabel="";
            $order_is_paid =  $value['order_is_paid'];
            if($order_is_paid == "3010"){
                $order_is_paidlabel="未付款";
            }elseif($order_is_paid == "3011"){
                $order_is_paidlabel="付款待审核";
            }elseif($order_is_paid == "3012"){
                $order_is_paidlabel="部分付款";
            }elseif($order_is_paid == "3013"){
                $order_is_paidlabel="已付款";
            }
            
            //货到付款
            if($value['payment_type_id'] == "1301"){
                $order_is_paidlabel .="【货到付款】";
            }
            $data['items'][$key]['order_is_paidlabel'] = $order_is_paidlabel ;

            // 订单的状态信息
            $order_state_id =  $value['order_state_id'];
            $liststatus = Order_BaseModel::getStoreOrderStatusList();
            $statuslabel = "";
            if(isset($liststatus[$order_state_id])){
                $statuslabel = $liststatus[$order_state_id] ;
            }
            if($value['order_return_state_id'] == "2"){
                $statuslabel .="【退货退款】";
			}elseif( $order_return_state_id == 1 ){
                $statuslabel .="【退货退款】";
            }
            $data['items'][$key]['statuslabel'] = $statuslabel ;

        }
        if (i('export',0) === 1){
            /*$filename = "Order export";
            header("Content-type: application/vnd.ms-excel; charset=utf-8");
            header("Content-Disposition: attachment; filename=$filename.xls");*/

            $doc[] = ['订单ID', '订单标题','商品明细','订单类型','拼团状态','下单时间','用户名称','应付金额','备注','发货状态','支付方式','收货人姓名','收货人电话','收货地址','订单状态','付款状态','收货状态'];
            foreach ($data['items'] as $one) {
                $doc[] = [
                    $one['order_id'],
                    $one['order_title'],
                    $one['order_goods_list'],
                    $one['order_message'],
                    $one['gphstatus'],
                    $one['order_time'],
                    $one['buyer_user_name'],
                    $one['order_payment_amount'],
                    $one['shop_notes'],
                    $one['order_is_shipped'],
                    $one['payment_type_name'],
					$one['da_name'],
					$one['da_mobile'],
                    $one['daaddress'],
                    $one['statuslabel'],
                    $one['order_is_paidlabel'],
                    $one['order_is_received']==0?"未收货":"已收货"
                    
                ];
            }

            Tool_Excel::header_file($doc, '商家订单信息.xls', '商家订单信息');
            exit();
        }    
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
