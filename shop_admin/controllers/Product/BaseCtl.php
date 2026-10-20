<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Product_BaseCtl extends AdminController
{
    /**
     * 首页
     *
     * @access public
     */
    public function index()
    {
		$this->render('default');
    }

    /**
     * 管理界面
     *
     * @access public
     */
	public function manage()
    {

        $product_admin_id = null;
        $category_id = null;

        if ($product_admin_id = i('product_admin_id'))
        {
            $_POST['product_admin_id'] = $product_admin_id;
        }
        else
        {
        }

        if ($category_id = i('category_id'))
        {
            $_POST['category_id'] = $category_id;
        }


        $data = $this->getUrl('Product_Base', 'admin_info', '');

      //  print_r($data["data"]["assist"]);
       // die ;


        if (!$category_id && $product_admin_id)
        {
            $_POST['category_id'] = $data['data']['product'][$product_admin_id]['category_id'];

        }

        $category_data = $this->getUrl('Base_ProductCategory', 'get', '');

        $data['data']['category_row'] = $category_data['data'];

        // 商品的分类列表信息
        $data['data']['category_name_str'] = "" ;
        $catList = $category_data['data']["catList"] ;
        if($catList){
            $category_name = array_column($catList,"category_name");
            $data['data']['category_name_str']  = implode(" > ",$category_name) ;
        }

        //var_dump($data['data']);


        $this->render('default', $data['data'], $data['msg'], $data['status']);
    }

    /**
     * 首页
     *
     * @access public
     */
    public function filter()
    {
        $this->render('default');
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

	/**
	 * 管理界面
	 *
	 * @access public
	 */
	public function verifyManage()
	{
		$this->render('manage');
	}
	public function details()
	{
		$this->render('manage');
	}


	public function push()
    {

        header("Content-type: text/html; charset=utf-8");
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

          $cond_row = array();

        if (request_int('activity_id'))
        {
            $activity_id   = request_int('activity_id');
            $condition_row = array();
            switch($activity_id)
            {
                case 1: //拼团
                {
                    $condition_row['activity_type_id'] = 1123;
                    break;
                }
                case 2: //砍价
                {
                    $condition_row['activity_type_id'] = 1124;
                    break;
                }
                case 3: //限时折扣
                {
                    $condition_row['activity_type_id'] = 1103;
                    break;
                }
                case 4: //满减
                {
                    $condition_row['activity_type_id'] = 1107;
                    break;
                }
                case 5: //满赠
                {
                    $condition_row['activity_type_id'] = 1102;
                    break;
                }
                case 6: //加价购
                {
                    $condition_row['activity_type_id'] = 1101;
                    break;
                }
            }

            if($condition_row)
            {
                $Store_Activity_Item =  Store_ActivityItemModel::getInstance();
                $condition_row['activity_item_starttime:<=']    = date("Y-m-d 00:00:00",time());//get_datetime();
                $condition_row['activity_item_endtime:>=']      = date("Y-m-d 23:59:59",time());//get_datetime();
                $condition_row['activity_item_state']           = 1;

                $store_activity_item_rows = $Store_Activity_Item->find($condition_row);
                //file_put_contents("1478.txt",json_encode($condition_row));
                $product_id_row = array_column($store_activity_item_rows,'product_id');
                if($product_id_row)
                {
                    $cond_row['product_id:IN'] = $product_id_row;
                }
                else
                {
                    $cond_row['product_id:IN'] = [];
                }
            }
        }

        if(request_int('state_id')){
            $cond_row['product_state_id'] = request_int('state_id');
        }else{
            if($_REQUEST['product_state_id']){
                        if(is_array($_REQUEST['product_state_id'])){

                        }else{
                    if (-1 != request_int('product_state_id', -1))
                    {
                        $cond_row['product_state_id'] = request_int('product_state_id');
                    }
                }
            }
        }

        if (-1 != request_int('product_verify_id', -1))
        {
            $cond_row['product_verify_id'] = request_int('product_verify_id');
        }
        if (request_int('product_id'))
        {
            $cond_row['product_id'] = request_int('product_id');
        }

        if ($product_name = trim(request_string('product_name', s('search_key'))))
        {
            $cond_row['product_name:LIKE'] =  '%' . $product_name . '%';
        }

        if (-1 != request_int('brand_id', -1))
        {
            $cond_row['brand_id'] = request_int('brand_id');
        }

         if( $product_type = i('product_type') ){
            unset( $cond_row['store_id'] );
            $cond_row['product_type'] = $product_type;
        }

        //wanbang 新增
        if($product_common_name = s('product_common_name',0)){
            $cond_row['product_common_name:LIKE'] = '%'.$product_common_name.'%';
        }

        //批准文号
        if($product_approval_no = s('product_approval_no',0)){
            $cond_row['product_approval_no:LIKE'] = '%'.$product_approval_no.'%';
        }

        //生产厂家
        if($product_manufacturer = s('product_manufacturer',0)){
            $cond_row['product_manufacturer:LIKE'] = '%'.$product_manufacturer.'%';
        }

        //商品编码
        if($product_code = s('product_code',0)){
            $cond_row['product_code:LIKE'] = '%'.$product_code.'%';
        }

        //拼音首字母
        if($product_name_pinyin = s('product_name_pinyin',0)){
            $product_name_pinyin = strtoupper($product_name_pinyin);
            $cond_row['product_name_pinyin:LIKE'] = '%'.$product_name_pinyin.'%';
        }
        //店铺名称
         if( s('store_name')!="undefined"){
			  $store_name = s('store_name');
            $store = Store_BaseModel::getInstance()->find(['store_name:LIKE'=>'%' . $store_name . '%']);

            $cond_row['store_id'] = array_column($store,'store_id');

        }



         $data = Product_IndexModel::getInstance()->getUseBySql($cond_row);


         foreach ($data as $key => $value) {
         	$stores=Store_BaseModel::getInstance()->getOne($value['store_id']);
         	$data[$key]['store_name']=$stores['store_name'];

            $product_verify_id_txt = "审核未通过";
            if($value['product_verify_id'] == 3001){
            	 $product_verify_id_txt = "审核通过";
            }elseif($value['product_verify_id'] == 3002){
            	 $product_verify_id_txt = "审核中";
            }
            $data[$key]['product_verify_id_txt'] =$product_verify_id_txt ;

            $product_state_id_txt = "违规禁售";

             if($value['product_state_id'] == 1001){
                 $product_state_id_txt = "销售中";
            }elseif($value['product_state_id'] == 1002){
                 $product_state_id_txt = "仓库中";
            }
             $data[$key]['product_state_id_txt'] =$product_state_id_txt ;



         }




           $tit= array(
		        "序号",
	            "产品SPU",
	            "商品名称",
	            "店铺名称",
	            "商品单价",
	            "商品审核",
	            "商品状态"
	        );
	        $key = array(
	            "product_id",
	            "product_name",
	            "store_name",
                "product_unit_price",
	            "product_verify_id_txt",
	            "product_state_id_txt"
	        );


          $this->excel("商品导出", $tit, $data, $key);

    }

     public function admin_push()
    {

        header("Content-type: text/html; charset=utf-8");
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

          $cond_row = array();


        if (i('product_admin_id'))
        {
            $cond_row['product_admin_id'] = i('product_admin_id');
        }

        if ($product_name = s('product_name'))
        {
            $cond_row['product_name:LIKE'] =  '%' . $product_name . '%';
        }

        $data = Product_AdminBaseModel::getInstance()->getLists($cond_row,array('product_admin_id'=>'desc'),$page,$rows);
           $tit= array(
                "序号",
                "产品SPU",
                "商品名称",
                "指导价"
            );
            $key = array(
                "product_admin_id",
                "product_name",
                "product_market_price",
            );


          $this->excel("平台商品库导出", $tit, $data['items'], $key);

    }
    public function excel($title, $tit, $con, $key)
	    {
	        ob_end_clean();   //***这里再加一个
	        $objPHPExcel = new PHPExcel();
	        $objPHPExcel->getProperties()->setCreator("mall_new");
	        $objPHPExcel->getProperties()->setLastModifiedBy("mall_new");
	        $objPHPExcel->getProperties()->setTitle($title);
	        $objPHPExcel->getProperties()->setSubject($title);
	        $objPHPExcel->getProperties()->setDescription($title);
	        $objPHPExcel->setActiveSheetIndex(0);
	        $objPHPExcel->getActiveSheet()->setTitle($title);
	        $objPHPExcel->getDefaultStyle()->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
	        $objPHPExcel->getDefaultStyle()->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	        //$objPHPExcel->getActiveSheet()->getDefaultRowDimension()->setRowHeight(30);

	        $letter = array(
	            'A',
	            'B',
	            'C',
	            'D',
	            'E',
	            'F',
	            'G',
	            'H',
	            'I',
	            'J',
	            'K',
	            'L',
	            'M',
	            'N',
	            'O',
	            'P',
	            'Q',
	            'R',
	            'S',
	            'T'
	        );

	        foreach ($letter as $k => $v ) {
	            $objPHPExcel->getActiveSheet()->getColumnDimension($v)->setWidth(30);
	            //$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
	        }

	        foreach ($tit as $k1 => $v1)
	        {
	            $objPHPExcel->getActiveSheet()->setCellValue($letter[$k1] . "1", $v1);
	        }
	        // foreach ($con as $k => $v)
	        // {
	        //     foreach ($key as $k2 => $v2)
	        //     {
	        //         $objPHPExcel->getActiveSheet()->setCellValue($letter[$k2] . ($k + 2), $v[$v2]);
	        //     }
	        // }


	        foreach ($con as $k => $v)
	        {
	            $objPHPExcel->getActiveSheet()->setCellValue($letter[0] . ($k + 2), $k + 1);
	            foreach ($key as $k2 => $v2)
	            {

	                $objPHPExcel->getActiveSheet()->setCellValue($letter[$k2 + 1] . ($k + 2), $v[$v2]);
	            }
	        }

	        ob_end_clean();   //***这里再加一个
	        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
	        header("Content-Disposition: attachment; filename=\"$title.xls\"");
	        header('Cache-Control: max-age=0');
	        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
	        $objWriter->save('php://output');
	        exit;
	        die();
	    }

         /**
     * 管理界面
     *
     * @access public
     */
    public function adminManage()
    {

        $product_admin_id = null;
        $category_id = null;

        if ($product_admin_id = i('product_admin_id'))
        {
            $_POST['product_admin_id'] = $product_admin_id;
        }
        else
        {
        }

        if ($category_id = i('category_id'))
        {
            $_POST['category_id'] = $category_id;
        }


        $data = $this->getUrl('Product_Base', 'admin_info', '');

      //  print_r($data["data"]["assist"]);
       // die ;


        if (!$category_id && $product_admin_id)
        {
            $_POST['category_id'] = $data['data']['product'][$product_admin_id]['category_id'];

        }

        $category_data = $this->getUrl('Base_ProductCategory', 'get', '');

        $data['data']['category_row'] = $category_data['data'];

        // 商品的分类列表信息
        $data['data']['category_name_str'] = "" ;
        $catList = $category_data['data']["catList"] ;
        if($catList){
            $category_name = array_column($catList,"category_name");
            $data['data']['category_name_str']  = implode(" > ",$category_name) ;
        }

        //var_dump($data['data']);


        $this->render('adminManage', $data['data']);
    }

    /**
     * @throws PHPExcel_Exception
     * @throws PHPExcel_Reader_Exception
     * 导入商品excel
     */
    public function importProduct()
    {
        $store_id = Zero_Perm::getStoreId();
        if($store_id >0){

        }else{
            $status = 250;
            $msg = '店铺ID不存在';
            $data = [] ;
            return $this->render('default',$data,$msg,$status);
        }



        if (@is_uploaded_file($_FILES['filedata']['tmp_name'])) {
            $upfile = $_FILES["filedata"];
            $file_types = explode(".", $upfile['name']);
            $file_type = $file_types[count($file_types) - 1];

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

                $savePath = ROOT_PATH.'/shop/data/upload/media/plantform/excel/';
                if(!file_exists($savePath)){
                   mkdir($savePath,0777,true);
                }
                $str = date('Ymdhis').$store_id;
                $file_name = $str . "." . $file_type;

                //是否上传成功
                if (!copy($tmp_name, $savePath . $file_name)) {
                    $msg = '文件上传失败00！';
                    $status = 250;
                    $data = [] ;

                } else {
                    ob_end_clean();   //这里再加一个

                    $filename = $savePath . $file_name;          //导入的Excel
                    // $PHPReader = new PHPExcel_Reader_Excel5();
                    // $PHPExcel = $PHPReader->load($filename);
                    $extension = strtolower( pathinfo($filename, PATHINFO_EXTENSION) );

                    if ($extension =='xlsx') {
                        $objReader = new PHPExcel_Reader_Excel2007();
                        $PHPExcel = $objReader ->load($filename);
                    } else if ($extension =='xls') {
                        $objReader = new PHPExcel_Reader_Excel5();
                        $PHPExcel = $objReader ->load($filename);
                    } else if ($extension=='csv') {
                        $PHPReader = new PHPExcel_Reader_CSV();

                        //默认输入字符集
                        $PHPReader->setInputEncoding('GBK');

                        //默认的分隔符
                        $PHPReader->setDelimiter(',');

                        //载入文件
                        $PHPExcel = $PHPReader->load($filename);
                    }

                    $objWorksheet = $PHPExcel->getSheet(0);
                    $sheetname=$objWorksheet->getTitle();
                    $allRow = $objWorksheet->getHighestRow();//how many rows
                    $highestColumn = $objWorksheet->getHighestColumn();//how many columns
                    $allColumn = PHPExcel_Cell::columnIndexFromString($highestColumn);
                    $arr = array();

                    for($currentRow = 3 ;$currentRow<=$allRow;$currentRow++){
                        $row = array();
                        for($currentColumn=0;$currentColumn<$allColumn;$currentColumn++){
                            $cell =$objWorksheet->getCellByColumnAndRow($currentColumn, $currentRow);

                            $col = PHPExcel_Cell::stringFromColumnIndex($currentColumn);
                            $address = $col.$currentRow;
                            $value = $objWorksheet->getCell($address)->getValue();
                            $row[$currentColumn] = $value;
                        }
                        $arr[$currentRow] = $row;
                    }


                    $array=[];
                    foreach ($arr as $key => $value) {

                        $item = [] ;
                        $item["product_name"] = $value[0] ;
                        $item["store_id"] = $store_id ;
                        $item["product_number"] =  $value[1] ;
                        $item["product_tips"] =  $value[2] ;
                        $item["category_id"] =  $value[28] ;
                        $item["product_add_time"] =  $value[29] ;
                        $item["product_tags"] =  $value[30] ;

                        // 23
                        $item["specname1"] =  $value[3] ;
                        $item["specval1"] =  $value[4] ;

                        $item["specname2"] =  $value[5] ;
                        $item["specval2"] =  $value[6] ;

                        $item["specname3"] =  $value[7] ;
                        $item["specval3"] =  $value[8] ;


                        $item["specname4"] =  $value[9] ;
                        $item["specval4"] =  $value[10] ;


                        $item["specname5"] =  $value[11] ;
                        $item["specval5"] =  $value[12] ;

                        $item["specname6"] =  $value[13] ;
                        $item["specval6"] =  $value[14] ;

                        $item["specname7"] =  $value[15] ;
                        $item["specval7"] =  $value[16] ;

                        $item["specname8"] =  $value[17] ;
                        $item["specval8"] =  $value[18] ;


                        $item["specname9"] =  $value[19] ;
                        $item["specval9"] =  $value[20] ;

                        $item["specname10"] =  $value[21] ;
                        $item["specval10"] =  $value[22] ;

                        $item["item_market_price"] =  $value[23] ;
                        $item["item_unit_price"] =  $value[24] ;
                        $item["item_min_buy"] =  $value[25] ;
                        $item["item_buy_limit"] =  $value[26] ;
                        $item["item_quantity"] =  $value[27] ;


                        $array[$item["product_name"]][] = $item;
                        //$array[$value[0]][] = $value;
                    }



                    $array = array_values($array);
                    // Product_BaseModel::getInstance()->sql->startTransactionDb();
                    $flag = Product_BaseModel::getInstance()->importExcelProducts($array);


                    $data =[];
                    $msg = __('操作成功');
                    $status = 200;

                    // if ($flag && Product_BaseModel::getInstance()->sql->commitDb())
                    // {
                    //     $msg = __('操作成功');
                    //     $status = 200;
                    // }
                    // else
                    // {
                    //     Product_BaseModel::getInstance()->sql->rollBackDb();

                    //     $msg = __('操作失败');
                    //     $status = 250;
                    // }



                }

            }
        } else {
            $data =[];
            $msg = 'failure';
            $status = 250;
        }
        $data =[];
        $this->render('default', $data, $msg, $status);
    }












    /**
     * 获取网易商品列表
     */
    public function getWYSkuList()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 12); //每页记录条数
        $spuId = s('spuId');
        $status = i('status');
        $sort = grid_sort();

        $column = array();

        if($spuId)
        {
            $column['spuId'] = $spuId;
        }
        if($status > -1)
        {
            $column['status'] = $status;
        }
        if($brandId = s('brand_id'))
        {
            $column['brand_id'] = $brandId;
        }
        if($name = s('name'))
        {
            $column['itemName:LIKE'] = "%".$name."%";
        }
        if($category_id = s('categoryId'))
        {
            $column['categoryId'] = $category_id;
        }


        $data = WY_WYSkuModel::getInstance()->getLists($column, $sort, $page, $rows);

        $store_id = Zero_Perm::getStoreId();
        if($store_id)
        {
            if($data['items'])
            {
                foreach ($data['items'] as $k => $v){
                    $data['items'][$k]['is_join'] = 0;
                }

                $sku_ids = array_column($data['items'], 'skuId');
                $store_product_base_rows = Product_BaseModel::getInstance()->find(array('external_sku_id' => $sku_ids,'store_id'=>$store_id));


                if($store_product_base_rows)
                {
                    $sku_ids_row = array_column_unique($store_product_base_rows,'external_sku_id');
                    foreach ($data['items'] as $key => $value){
                        if(in_array($value['skuId'], $sku_ids_row)){
                            $data['items'][$key]['is_join'] = 1;
                        }else{
                            $data['items'][$key]['is_join'] = 0;
                        }
                    }

                }

            }
        }


        $data['cond'] = $column;

        $this->render('default', $data);
    }



    /**
     * 获取网易商品列表
     */
    public function WYSkuEdit()
    {
        $id = i('id');
        $data['sku']  = WY_WYSkuModel::getInstance()->getOne($id);

        $this->render('default', $data);
    }

    /**
     * 获取网易商品列表
     */
    public function saveWYSkuPrice()
    {
        $skuId = s('skuId');
        $plantformPrice = f('plantformPrice');

        $sku = WY_WYSkuModel::getInstance()->getOne($skuId);
        if($plantformPrice < $sku['basePrice'])
        {
            throw new Exception("价格不得低于分销价");
        }

        $priceIncreaseRatio = ($plantformPrice - $sku['basePrice'])/$sku['basePrice'];

         $flag = WY_WYSkuModel::getInstance()->edit($skuId,array('plantformPrice'=>$plantformPrice,'priceIncreaseRatio'=>$priceIncreaseRatio),false);

         if ($flag === false)
         {
             $msg = __('操作失败');
             $status = 250;
         }
         else
         {
             $msg = __('操作成功');
             $status = 200;
         }

         $data = WY_WYSkuModel::getInstance()->getOne($skuId);

         $this->render('default', $data,$msg,$status);
    }


    public function storeProductCateTree()
    {
        $Product_BaseModel = Product_BaseModel::getInstance();
        $category_rows     = Base_ProductCategoryModel::getInstance()->find(array());
        foreach ($category_rows as $key=>$row)
        {
            $category_rows[$key]['name'] = $row['category_name'];

            $category_rows[$key]['parent_id']   = $row['category_parent_id'];
            $category_rows[$key]['name']        = $row['category_name'];

            //for treegrid
            $category_rows[$key]['category_level']   = $row['category_level'];
            $category_rows[$key]['category_icon']   = 'ui-icon-star';

            $category_rows[$key]['category_expanded']     = true;
            $category_rows[$key]['category_loaded']       = true;

            if ($row['category_is_leaf'])
            {
                $category_rows[$key]['category_is_leaf']       = false;
            }
            else
            {
                $category_rows[$key]['category_is_leaf']       = true;
            }
        }

        $data['items']     = array_values($category_rows);

        $store_id = Zero_Perm::getStoreId();
        $store_base = Store_BaseModel::getInstance()->getOne($store_id);
        $store_is_selfsupport = $store_base['store_is_selfsupport'];


        $store_business_category_rows = Store_BusinessCategoryModel::getInstance()->find(array('store_id'=>$store_id));
        $store_business_category_ids  = array_column($store_business_category_rows, 'category_id');

        $data['items'] = $Product_BaseModel->fixProductTypeDate($data['items']);
        foreach ($data['items'] as $key => $value) {
            $data['items'][$key]['category_expanded'] = 'false';

            if(!$store_is_selfsupport){
                /* if(!in_array($value['category_id'],$store_business_category_ids)){
                     unset($data['items'][$key]);
                 }*/
            }

        }


        $this->render('default', $data);
    }


    /**
     * 获取本来商品列表
     */
    public function getBLSkuList()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 12); //每页记录条数
        $product_id = s('product_id');
        $status     = s('status');
        $sort       = grid_sort();

        $column = array();

        if($status)
        {
            $column['updownstatus'] = $status;
        }

        if($product_id)
        {
            $column['product_id'] = $product_id;
        }

        if($brand = s('brand'))
        {
            $column['brand'] = $brand;
        }
        if($name = s('name'))
        {
            $column['product_name:LIKE'] = "%".$name."%";
        }
        if($c1_id = s('c1_id'))
        {
            $column['c1_id'] = $c1_id;
        }
        if($c2_id = s('c2_id'))
        {
            $column['c2_id'] = $c2_id;
        }
        if($c3_id = s('c3_id'))
        {
            $column['c3_id'] = $c3_id;
        }


        $data = BenLai_ProductModel::getInstance()->getLists($column, $sort, $page, $rows);

        $store_id = Zero_Perm::getStoreId();
        if($store_id)
        {
            if($data['items'])
            {
                foreach ($data['items'] as $k => $v){
                    $data['items'][$k]['is_join'] = 0;
                }

                $sku_ids = array_column($data['items'], 'product_id');
                $store_product_base_rows = Product_BaseModel::getInstance()->find(array('external_sku_id' => $sku_ids,'store_id'=>$store_id));


                if($store_product_base_rows)
                {
                    $sku_ids_row = array_column_unique($store_product_base_rows,'external_sku_id');
                    foreach ($data['items'] as $key => $value){
                        if(in_array($value['product_id'], $sku_ids_row)){
                            $data['items'][$key]['is_join'] = 1;
                        }else{
                            $data['items'][$key]['is_join'] = 0;
                        }
                    }

                }

            }
        }


        $data['cond'] = $column;

        $this->render('default', $data);
    }




}
?>