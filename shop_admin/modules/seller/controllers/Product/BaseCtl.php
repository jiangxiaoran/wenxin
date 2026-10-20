<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Product_BaseCtl extends SellerAdminController
{
    /**
     * 首页
     * 
     * @access public
     */
    public function index()
    {
        setcookie('product_id_row','');
		$this->render('default');
    }

    /**
     * 首页
     *
     * @access public
     */
    public function selectCategory()
    {

        // 是否需要缴费 1 需要 
        $storefee = Base_ConfigModel::getConfig("storefee");
        //查询店铺是否缴费，未交费直接跳转到缴费页面
        $store_id = Zero_Perm::getStoreId();
        $Store_BaseModel = new Store_BaseModel();
        $store_row = $Store_BaseModel->findOne(array('store_id'=>$store_id,'store_time:>'=>'2021-09-03 00:00:00'));

        if($storefee == 1){

            if($store_row['store_is_selfsupport']==1){
              // 自营店铺
            }elseif($store_row&&$store_row['store_is_pay']==0){
                //未支付
                $data = $this->getUrl('Store_Base', 'pay', '');
                if($data['data']['pay_sn']){
                    if($data['data']['price'] <= 0){
                      // 不需要缴费
                    }else{
                        location_to( Zero_Registry::get('base_url').'/index.php?ctl=User_Order&met=confirmPayStore&typ=e&order_id='.$data['data']['pay_sn']);
                    }
                }
            }

        }

        $this->render('manage');
    }
    
    /**
     * 管理界面
     * 
     * @access public
     */
	public function manage()
	{
	    
	    $product_id = null;
        $category_id = null;
      
	    if ($product_id = i('product_id'))
        {
            $_POST['product_id'] = $product_id;
        }
        else
        {
        }
       
        if ($category_id = i('category_id'))
        {
            $_POST['category_id'] = $category_id;
        }
        
       
        $data = $this->getUrl('Product_Base', 'info', '');
   
         foreach ($data['data']['product'][$product_id] as $key=>$val )
         {
             if($data['data']['product'][$product_id]['is_jd']==2)
             {
                 if(!$val['product_image_other'])
                 {

                     $data['data']['product'][$product_id]['product_image_other'][0]= $data['data']['product'][$product_id]['product_image'];
                 }
             }

         }
        foreach($data['data']['spec'] as $k=>$v){
            foreach($v["item"] as $key=>$val){
                foreach ($data['data']['product'][$data['data']['product_id']]['product_spec'] as $ke=>$va )
                {
                    foreach ($va['item'] as $ks=>$vs )
                    {
                        if($vs['id']==$val['spec_item_id'])
                        {
                            $data['data']['spec'][$k]["item"][$key]["spec_item_name"] =$vs['name'];
                        }
                    }
                }
            }
        }

        $speclist = [] ;
        foreach ($data['data']['spec'] as $key=>$val )
        {
            $speclist[$val['spec_id']] = $data['data']['spec'][$key];
            //$data['data']['spec'][$val['spec_id']]=$data['data']['spec'][$key];
            unset( $data['data']['spec'][$key]);
        }
        $data['data']['spec'] = $speclist ;

        foreach ($data['data']['spec'] as $key=>$val )
        {

            foreach ($data['data']['product'][$data['data']['product_id']]['product_spec'] as $k=>$v)
            {
                foreach ($v['item'] as $ks=>$vs )
                {
                    $data['data']['spec'][$v['id']]['item'][$vs['id']]['spec_item_id']=$vs['id'];
                    $data['data']['spec'][$v['id']]['item'][$vs['id']]['spec_item_name']=$vs['name'];
                    $data['data']['spec'][$v['id']]['item'][$vs['id']]['category_id']=0;
                    $data['data']['spec'][$v['id']]['item'][$vs['id']]['spec_id']=$v['id'];
                    $data['data']['spec'][$v['id']]['item'][$vs['id']]['spec_item_order']=1;
                    $data['data']['spec'][$v['id']]['item'][$vs['id']]['specimg']="";
                    $data['data']['spec'][$v['id']]['item'][$vs['id']]['id']=$vs['id'];
//                    $data['data']['spec'][$v['id']]['item1'][$vs['id']]['spec_item_id']=$vs['id'];
                }
            }
        }
        $data['data']['spec']= array_values($data['data']['spec']);
        //只展示已经添加规格，删除为添加商品的规格
//        foreach ($data['data']['spec'] as $key=>$val )
//        {
//
//            $data['data']['spec'][$key]['item']=[];
//
//        }
//        foreach ($data['data']['spec'] as $key=>$val )
//        {
//            if(  $data['data']['spec'][$key]['item1'])
//            {
//                $data['data']['spec'][$key]['item']=$data['data']['spec'][$key]['item1'];
//                unset( $data['data']['spec'][$key]['item1']);
//            }
//
//        }

////
//  echo "<pre>";print_r($data['data']['spec']);
//        echo "<pre>";print_r($data['data']['product'][$data['data']['product_id']]['product_spec']);die;
//
//      //  print_r($data["data"]["assist"]);
//   /  die ;
//
      
        if (!$category_id && $product_id)
        {
            $_POST['category_id'] = $data['data']['product'][$product_id]['category_id'];
            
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

        // 商品标签
        if(isset($data['data']["product_id"]) && $data['data']["product_id"] >0){
            $productbase = $data['data']["product"][$data['data']["product_id"]];
            if( $productbase["product_tags"] && is_array( $productbase["product_tags"])){
                $data['data']["product_tags"] =  $productbase["product_tags"]   ;
            }else{
                $data['data']["product_tags"] = []   ;
            }
           // 编辑商品
        }else{
            $data['data']["product_tags"] = $category_name  ;
        }


        $Distribution_ProportionModel = new Distribution_ProportionModel();
        $data['data']['proportion'] = $Distribution_ProportionModel->find();
        // foreach ($data['data']['product'][$product_id]['items'] as $key => $value) {
        //     $data['data']['product'][$product_id]['items'][$key]['distribution_one']=$value['distribution_one_primary'];
        //     $data['data']['product'][$product_id]['items'][$key]['distribution_one'].=','.$value['distribution_one_intermediate'];
        //     $data['data']['product'][$product_id]['items'][$key]['distribution_one'].=','.$value['distribution_one_senior'];
        //     $data['data']['product'][$product_id]['items'][$key]['distribution_two']=$value['distribution_two_primary'];
        //     $data['data']['product'][$product_id]['items'][$key]['distribution_two'].=','.$value['distribution_two_intermediate'];
        //     $data['data']['product'][$product_id]['items'][$key]['distribution_two'].=','.$value['distribution_two_senior'];
        //     $data['data']['product'][$product_id]['items'][$key]['distribution_three']=$value['distribution_three_primary'];
        //     $data['data']['product'][$product_id]['items'][$key]['distribution_three'].=','.$value['distribution_three_intermediate'];
        //     $data['data']['product'][$product_id]['items'][$key]['distribution_three'].=','.$value['distribution_three_senior'];
        // }
       
		$this->render('default', $data['data'], $data['msg'], $data['status']);
	}




    /**
     * 发布成功的管理界面
     * 
     * @access public
     */
    public function publicSuccess()
    {
        
        
        $product_id = i('product_id') ;
        $act = s("act") ;
     
        $data = array();
        $data["product_id"] =  $product_id ;
        $data["act"] =  $act ;

        $store_id = Zero_Perm::getStoreId();
        $data['store_base'] = Store_BaseModel::getInstance()->getOne($store_id);

        $this->render('default', $data);
    }




    /**
     * 管理界面
     * 
     * @access public
     */
    public function video()
    {
        $data = array();

      
        $this->render('default', $data);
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
    
    
    public function specItemManage()
    {
        $this->render('manage');
    }
    
	public function details()
	{
		$this->render('manage');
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

    public function admin_save(){
        $product_image = "" ;
        $product_image_other = "" ; //商品主图信息
        if(r("pro_imageList")){
            $product_image_other = r("pro_imageList") ;
            $product_image = $product_image_other[0] ;
        }
        //$product_row['items'] = decode_json(s('items', '{}'));
        //$product_row['image'] = decode_json(s('image', '{}'));

        $product_row['items'] = r('items');
        $product_row['image'] = r('image');


        $product_video = "" ;
        $product_video_cover = "";
        if(r("product_video")){
            $product_video = implode("",r("product_video")) ; // 视频地址，暂时定义为数据，防止上传多个视频 . 目前是一个视频
            $product_video_cover = implode("",r("product_video_cover")) ;
        }
        $base['product_admin_id'] = s('product_admin_id'); // 产品id
        //$base['product_id'] || $base['product_add_time'] = time(); // 产品添加时间
        $base['product_tips']         = s('product_tips'); // 商品卖点:商品广告词

        $base['product_image']        = $product_image; // 商品主图
        $base['product_image_other']  = $product_image_other; // 商品主图
        $base['kind_id']              = i('kind_id',1201);        // 商品种类:1201-实物;1202-虚拟
        $base['transport_type_id']    = 1; // 选择售卖区域:完成售卖区域及运费设置
        //$base['product_seo_url']      = s('product_seo_url'); // 如果启用跳转页面
        $base['unit_id']              = s('unit_id'); // 单位id
        $base['product_detail']         = s('product_detail')             ; // 商品简介
    
        $base['product_tags']           = implode(',',s('product_tags'));// 商品标签(DOT)
        $base['product_number']         = s('product_number')             ; // SPU商家编码:货号
        $base['product_barcode']        = s('product_barcode')            ; // 商品条形码
        $base['product_model']          = s('product_model')              ; // 商品型号
        $base['product_assist']         = s('product_assist')             ; // 属性(JSON) - 辅助属性及VAL
        $base['product_spec']           = s('product_spec')               ; // 规格(JSON)-规格、规格值、goods_id  规格不需要全选就可以添加对应数据
        $base['unit_length_id']         = i('unit_length_id')             ; // 长度单位
        $base['unit_weight_id']         = i('unit_weight_id')             ; // 重量单位
        $base['product_weight']         = f('product_weight')             ; // 商品重量
        $base['product_cubage']         = s('product_cubage')             ; // 尺寸长 x 宽 x 高(DOT):商品体积
        $base['unit_type_id']           = i('unit_type_id')               ; // 计量单位
        $base['product_buy_limit']      = i('product_buy_limit')          ; // 每人限购
        $base['category_id'] = i('category_id');
        $base['brand_id'] = i('brand_id');
        $base['product_market_price'] = min(array_column($product_row['items'],'item_market_price'));

        if( i('product_is_behalf_delivery') ){
            $base['product_is_behalf_delivery'] = i('product_is_behalf_delivery'); //支持代发货
        }
        
        $base['product_video'] = $product_video;  //商品视频
        $base['product_video_cover'] = $product_video_cover;  //商品视频
        
        $product_row['product_admin_id'] = $base['product_admin_id'];
        
        $base['product_name']         = s('product_name'); 
        
        $product_row['base'] = $base;
        
        $product_admin_id  = $base['product_admin_id'];

        unset($base['product_admin_id']);
        
        
        //$product_row['image'] = array();

        $buildin_spec_id = 0;

       
        //预先获取所有sku的规格。
        $spec_img_flag = false;

         //根据第一个数据，获取规格信息
         if ($product_row['items'][0]['item_spec'])
         {
             $spec_ids = array_keys($product_row['items'][0]['item_spec']);
 
             //判断是否有图片规格
             $spec_rows = Base_ProductSpecModel::getInstance()->get($spec_ids);
             foreach ($spec_rows as $spec_row)
             {
                 if ('image' == $spec_row['spec_format'])
                 {
                     //存在图片规格
                     $spec_img_flag = true;
                     $buildin_spec_id = $spec_row['spec_id'];
                 }
             }
         }
         
 
 
        
         // 产品图片，第一个版本一个，以后再扩展
         $proimgList = r("proimg") ;
 
     
         foreach ($product_row['items'] as $id=>$item)
         {
             
             // 产品的图片 item
             $product_row['items'][$id]["proimg"] = "" ;  
             $proimg = isset($proimgList[$id + 1]) ? $proimgList[$id + 1] : array() ;
             if($proimg){
                 $product_row['items'][$id]["proimg"]  = implode(",",$proimg);
             }
 
             //存在图片规格
             if ($spec_img_flag)
             {
                 $color_id = $item['item_spec'][$buildin_spec_id]['item']['id'];
 
                 
                 // 获取规格图片值
                 
                 $product_row['image'][$color_id]['product_id']             = $product_id                     ; // 产品di
                 $product_row['image'][$color_id]['store_id']               = $store_id              ; // 店铺id
                 $product_row['image'][$color_id]['color_id']               = $color_id                ; // 系统默认颜色规格Id/spec_item_id, 如果没有则一条记录为0
                 $product_row['image'][$color_id]['color_name']             = $item['item_spec'][$buildin_spec_id]['item']['name']              ; // 规格值
 
                 //修改color_id - 前端传入， 临时修正。
                 $product_row['items'][$id]['color_id'] = $color_id;
                 //$product_row['items'][$id]['item_enable'] = 1;
 
 
                 //item_is_default 不准确
                 if (!isset($product_row['image'][$color_id]['item_default_id']))
                 {
                     $product_row['items'][$id]['item_is_default'] = 1;
                     $product_row['image'][$color_id]['item_default_id'] = 1;
                 }
                 else
                 {
                     $product_row['items'][$id]['item_is_default'] = 0;
                 }
 
                 //如果为设置图片，使用主图设置默认一个
                 //
                 if (!isset($product_row['image'][$color_id]['item_image_other']))
                 {
                     $product_row['image'][$color_id]['item_image_other'][]     = $product_image        ; // 商品主图
                 }
 
                 if($product_row['items'][$id]["proimg"]){
                    $product_row['image'][$color_id]['item_image_other'][] = $proimg[0] ; // 商品主图
                 }
 
 
                 if (isset( $base['colorimg'][$buildin_spec_id][$color_id] ))
                 {
                    $product_row['image'][$color_id]['item_image_default']     = @$base['colorimg'][$buildin_spec_id][$color_id]; 
                 }
 
                
             }
             else
             {
                 //修改color_id - 前端传入， 临时修正。
             
                 $color_id = 0;
                 $product_row['items'][$id]['color_id'] = $color_id;
                 //$product_row['items'][$id]['item_enable'] = 1;
 
 
                 //item_is_default 不准确
                 if (!isset($product_row['image'][$color_id]['item_default_id']))
                 {
                     $product_row['items'][$id]['item_is_default'] = 1;
                     $product_row['image'][$color_id]['item_default_id'] = 1;
                 }
                 else
                 {
                     $product_row['items'][$id]['item_is_default'] = 0;
                 }
 
                 //如果为设置图片，使用主图设置默认一个
                 if (!isset($product_row['image'][$color_id]['item_image_other']))
                 {
                     $product_row['image'][$color_id]['item_image_other'][]     = $product_image         ; // 商品主图
                 }
 
 
                 if (true)
                 {
                     $product_row['image'][$color_id]['item_image_default']     = $product_row['image'][$color_id]['item_image_other'][0]         ; // 商品主图
                 }
             }
 
            
         }


        //不存在内置图片规格
        if ($spec_img_flag)
        {
            //
            unset($product_row['image'][0]);
        }
        else
        {
            //删除错误临时数据
            foreach ($product_row['image'] as $spec_item_id=>$spec_image_row)
            {
                if ($spec_item_id)
                {
                    unset($product_row['image'][$spec_item_id]);
                }
            }
        }

        $product_row['image'] = array_values($product_row['image']);

        if (true)
        {

            //权限判断
            $this->productadminBaseModel=new Product_AdminBaseModel();

            $this->productadminBaseModel->sql->startTransactionDb();

            $flag = $this->productadminBaseModel->adminsaveProduct($product_row);

            if ($flag && $this->productadminBaseModel->sql->commitDb())
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $this->productadminBaseModel->sql->rollBackDb();

                $msg = __('添加失败');
                $status = 250;
            }

        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data_rs = $product_row['base'];
        $data_rs['product_admin_id'] = $flag;
        $this->render('default', $data_rs   , $msg, $status);
    }
    
    public function priceManage(){
        $product_id_row = explode(',', $_COOKIE['product_id_row']);
        $Product_BaseModel = new Product_BaseModel();
        $data = $Product_BaseModel->get($product_id_row);
        $Product_ItemModel = new Product_ItemModel();
        foreach ($data as $key => $value) {
            $data[$key]['items'] = $Product_ItemModel->find(array('product_id'=>$value['product_id']));
        }

        foreach ($data as $key => $value) {
            foreach ($data[$key]['items'] as $k => $v) {
                $data[$key]['items'][$k]['item_name'] = implode(',', $v['item_name']);
                if($data[$key]['items'][$k]['item_name']=='null'){
                    $data[$key]['items'][$k]['item_name'] = '';
                }
            }
        }
        
        $this->render('priceManage', $data);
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

      
        $this->render('adminManage', $data['data'], $data['msg'], $data['status']);
    }


    public function push()
    {

        header("Content-type: text/html; charset=utf-8");
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();
        $cond_row = array();
        $store_id = Zero_Perm::getStoreId();
        $page = i('page', 1);
        $rows = i('rows', 500);
        $sort = ["product_id"=>"DESC"];
        $cond_row = array();
        if (request_int('category_id'))
        {
            $category_id_row = Base_ProductCategoryModel::getInstance()->getCategoryIdByParentId(request_int('category_id'));
            array_push($category_id_row,request_int('category_id'));

            $cond_row['category_id'] = $category_id_row;
        }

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
        
        $productBaseModel = Product_BaseModel::getInstance();
        if(i('tabid')){
            $tabid = i('tabid');
            if($tabid==1){
                //分销商品
                $product_base_row = $productBaseModel->find(array('product_is_distribution'=>1));
                $cond_row['product_id'] = array_column($product_base_row, 'product_id');
            }
            if($tabid==2){
                //京东商品
                $product_base_row = $productBaseModel->find(array('is_jd'=>2));
                $cond_row['product_id'] = array_column($product_base_row, 'product_id');
            }
            if($tabid==3){
                //平台商品
                $product_base_row = $productBaseModel->find(array('product_admin_id:>'=>0));
                $cond_row['product_id'] = array_column($product_base_row, 'product_id');
            }
        }
        $store_id = Zero_Perm::getStoreId();
        $cond_row['store_id'] = $store_id;

        $data = Product_IndexModel::getInstance()->getLists($cond_row, $sort, $page, $rows);
        if ($data['items'])
        {
            $data['items'] = array_values($productBaseModel->getProductInfo(array_column_unique($data['items'], 'product_id')));
        }
        $data = $data['items'];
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
            "产品编号",
            "商品名称",
            "店铺名称",
            "市场价",
            "商品单价",
            "商品库存",
            "商品审核",
            "商品状态",
            "上架时间"
        );
        $key = array(
            "product_id",
            "product_name",
            "store_name",
            "product_market_price",
            "product_unit_price",
            "product_quantity",
            "product_verify_id_txt",
            "product_state_id_txt",
            "product_sale_time"
        );
        $this->excel("Commodity export", $tit, $data, $key);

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


    public function downloadExcel()
    {
        $download_path = ROOT_PATH.'/list.xlsx';

        $file =fopen($download_path,'r');

        header('Content-type:application/force-download');
        header('Accept-Ranges:bytes');
        header('Content-Type: application/msexcel');
        header('Accept-Length:'.filesize($download_path));
        header('Content-Disposition:attachment;filename='.$download_path);
        echo fread($file,filesize($download_path));
        fclose($file);

        exit;
        die();
    }
    public function zipProduct()
    {
        $upfile = $_FILES["filedata"];
        $file_types = explode(".", $upfile['name']);
        $file_type = $file_types[count($file_types) - 1];

        $store_id = Zero_Perm::getStoreId();

        //判别是不是.xls文件，判别是不是excel文件
        if (strtolower($file_type) != "zip") {
            $msg = '不是zip包，重新上传';
            $status = 250;
        } else {
            //获取数组里面的值
            $name = $upfile["name"];//上传文件的文件名
            $type = $upfile["type"];//上传文件的类型
            $size = $upfile["size"];//上传文件的大小
            $tmp_name = $upfile["tmp_name"];//上传文件的临时存放路径

            $savePath = ROOT_PATH.'/shop/data/upload/media/plantform/file/'.$store_id."/";
            if(!file_exists($savePath)){
               mkdir($savePath,0777,true);
            }
            $str = date('Ymdhis');
            $file_name = $str . "." . $file_type;
            $filename =  $savePath . $file_name;
            if (!move_uploaded_file($tmp_name,$filename)) {
                $msg = '文件上传失败00！';
                $status = 250;

            } else {
                //实例化ZipArchive类
                $zip = new ZipArchive();

                //打开压缩文件，打开成功时返回true
                if ($zip->open($filename) === true) {
                    //解压文件到获得的路径a文件夹下
                    $zip->extractTo($savePath.$str);
                    $zip->close();

                    $excelname = $savePath . $str.'/list.xlsx';          //导入的Excel
                    $pics_file = $savePath . $str.'/pics';
                    $details_file = $savePath . $str.'/details';

                    $objReader = new PHPExcel_Reader_Excel2007();
                    $PHPExcel = $objReader ->load($excelname);


                    $objWorksheet = $PHPExcel->getSheet(0);
                    $sheetname=$objWorksheet->getTitle();
                    $allRow = $objWorksheet->getHighestRow();//how many rows
                    $highestColumn = $objWorksheet->getHighestColumn();//how many columns
                    $allColumn = PHPExcel_Cell::columnIndexFromString($highestColumn);
                    $data = array();

                    for($currentRow = 3 ;$currentRow<=$allRow;$currentRow++){
                        $row = array();
                        for($currentColumn=0;$currentColumn<$allColumn;$currentColumn++){
                            $cell =$objWorksheet->getCellByColumnAndRow($currentColumn, $currentRow);

                            $col = PHPExcel_Cell::stringFromColumnIndex($currentColumn);
                            $address = $col.$currentRow;
                            $value = $objWorksheet->getCell($address)->getValue();

                            $row[$currentColumn] = $value;
                        }
                        $data[$currentRow] = $row;
                    }

                    $list = [] ;
                    foreach ($data as $key => $value) {

                        $item = [] ;
                        $item["product_name"] = $value[0] ;
                        $item["product_image_other"] = $value[1] ;
                        $item["product_unit_price"] = $value[2] ;
                        $item["product_quantity"] = $value[3] ;
                        $item["product_sales_num"] = $value[4] ;
                        $item["product_market_price"] = $value[5] ;
                        $item["store_id"] = $store_id ;
                        $item["product_detail"] =$value[6] ;
                        $item["category_names"] =$value[7] ;
                        $item["product_tags"] =$value[8] ;
                        if($item["product_name"] &&$item["store_id"]  &&$item["category_names"] ){
                            $list[]=  $item ;
                        }

                    }


                    $rs= Product_BaseModel::getInstance()->loadZipProduct($list,$pics_file,$details_file,$str);

                } else {
                    $data = [] ;
                    $status = 250;
                    $msg = "解压失败";
                    $this->render('default', $data,$msg,$status);
                }
            }

        }

        $this->render('default',$data);


    }

    public function importProduct()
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

                $savePath = ROOT_PATH.'/shop/data/upload/media/plantform/excel/';
                $str = date('Ymdhis');
                $file_name = $str . "." . $file_type;

                //是否上传成功
                if (!copy($tmp_name, $savePath . $file_name)) {
                    $msg = '文件上传失败00！';
                    $status = 250;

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
                            // if($cell->getDataType()==PHPExcel_Cell_DataType::TYPE_NUMERIC){
                            //     $cellstyleformat=$cell->getParent()->getStyle( $cell->getCoordinate() )->getNumberFormat();
                            //     $formatcode=$cellstyleformat->getFormatCode();
                            //     if (preg_match('/^([$[A-Z]*-[0-9A-F]*])*[hmsdy]/i', $formatcode)) {
                            //         $value=gmdate("Y-m-d", PHPExcel_Shared_Date::ExcelToPHP($value));
                            //     }else{
                            //         $value=PHPExcel_Style_NumberFormat::toFormattedString($value,$formatcode);
                            //     }
                            // }

                            $row[$currentColumn] = $value;
                        }
                        $arr[$currentRow] = $row;
                    }
                    $array=[];
                    foreach ($arr as $key => $value) {
                        $array[$value[0]][] = $value;
                    }
                    $array = array_values($array);
                    // Product_BaseModel::getInstance()->sql->startTransactionDb();
                    $flag = Product_BaseModel::getInstance()->importExcelProducts($array);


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

            $msg = 'failure';
            $status = 250;
        }
        $data =[];
        $this->render('default', $flag, $msg, $status);
    }



    /**
     * fenlei商品下架页面
     */
    public function categoryUnshelf()
    {
        $store_id = Zero_Perm::getStoreId();

        $this->render('default', array());
    }

    /**
     * 品牌商品下架页面
     */
    public function brandUnshelf()
    {
        $store_id = Zero_Perm::getStoreId();

        $this->render('default', array());
    }


    public function doCategoryUnshelf()
    {
        $store_id = Zero_Perm::getStoreId();

        $category_id             = i('category_id');
        if(!$category_id)
        {
            throw new Exception("请选择商品分类");
        }

        $cond = array();
        $cond['store_id']           = $store_id;
        $cond['category_id']        = $category_id;
        $cond['product_state_id']   = 1001;
        $product_id_row = Product_IndexModel::getInstance()->findKey($cond);

        if($product_id_row)
        {
            $data = array('product_state_id'=>1002);
            $flag1 = Product_IndexModel::getInstance()->edit($product_id_row,$data);
            $flag2 = Product_BaseModel::getInstance()->edit($product_id_row,$data);

            if ($flag1 === false || $flag2 === false)
            {
                $msg = __('操作失败');
                $status = 250;
            }
            else
            {
                $msg = __('操作成功');
                $status = 200;
            }
        }
        else
        {
            $msg = __('操作成功');
            $status = 200;
        }


        $data = array();
        $this->render('default', $data,$msg,$status);
    }

    public function doBrandUnshelf()
    {
        $store_id = Zero_Perm::getStoreId();

        $brand_id             = i('brand_id');
        if(!$brand_id)
        {
            throw new Exception("请选择商品品牌");
        }

        $cond = array();
        $cond['store_id']           = $store_id;
        $cond['brand_id']           = $brand_id;
        $cond['product_state_id']   = 1001;
        $product_id_row = Product_IndexModel::getInstance()->findKey($cond);

        if($product_id_row)
        {
            $data = array('product_state_id'=>1002);
            $flag1 = Product_IndexModel::getInstance()->edit($product_id_row,$data);
            $flag2 = Product_BaseModel::getInstance()->edit($product_id_row,$data);

            if ($flag1 === false || $flag2 === false)
            {
                $msg = __('操作失败');
                $status = 250;
            }
            else
            {
                $msg = __('操作成功');
                $status = 200;
            }
        }
        else
        {
            $msg = __('操作成功');
            $status = 200;
        }

        $data = array();
        $this->render('default', $data,$msg,$status);
    }



    //===============复制商品====================

    /**
     * 拷贝商品
     */
    public function copyProduct()
    {
        $product_id = i('product_id');
        $store_id           = Zero_Perm::getStoreId();
        $product_row        = Product_IndexModel::getInstance()->getOne($product_id);
        $data['product']    = $product_row;
        $data['proportion'] = Distribution_ProportionModel::getInstance()->find();


        //判断商品来源

        if($product_row['goods_source_id'] != 0){
            //网易的商品
            if($product_row['goods_source_id'] == 1){
                $external_sku_id = $product_row['external_sku_id'];
                $sku   = WY_WYSkuModel::getInstance()->getOne($external_sku_id);

                $cost_price   = (float)$sku['tobSettlementPrice']; // 成本价
            }else if($product_row['goods_source_id'] == 2){
                //本来的商品
                $external_sku_id = $product_row['external_sku_id'];
                $sku   = BenLai_ProductModel::getInstance()->getOne($external_sku_id);

                $cost_price   = (float)$sku['price']; // 成本价
            }

            $data['product']['cost_price'] = $cost_price;

            $user_level_rows = Base_UserLevelModel::getInstance()->find(array());
            $user_level_rows = array_values($user_level_rows);

            $level_price_list = [];
            foreach ($user_level_rows as $lv) {
                $rate        = (float)$lv['price_increase_rate'];
                $sell_price  = $cost_price * (1 + $rate / 100);
                $level_price_list[$lv['user_level_id']] = number_format($sell_price, 2, '.', '');
            }

            $data['level_price'] = $level_price_list;
        }
        else{
            $data['level_price'] = array();
            $data['product']['cost_price'] = 0;
        }


        $this->render('default', $data);
    }

    /**
     * 拷贝商品，按照分类批量拷贝
     */
    public function copyProductByCat()
    {
        $store_id    = Zero_Perm::getStoreId();
        $data['proportion'] = Distribution_ProportionModel::getInstance()->find();

        $this->render('default', $data);
    }

    /**
     * 拷贝商品，按照品牌批量拷贝
     */
    public function copyProductByBrand()
    {
        $store_id    = Zero_Perm::getStoreId();
        $data['proportion'] = Distribution_ProportionModel::getInstance()->find();

        $this->render('default', $data);
    }



    public function copyProductOne()
    {
        //商品ID
        $product_id   = i('product_id');
        //商品名称
        $product_name = s('product_name');
        //价格上浮比例
        $price_increase_ratio = f('price_increase_ratio');
        //分销比例模板
        $proportion_id = i('proportion_id');
        //会员等级
        $access_user_level_id = i('user_level_ids');
        //销售价格
        $price = f('price');

        $store_id   = Zero_Perm::getStoreId();

        if($product_id == 0)
        {
            throw new Exception('请选择商品');
        }

        if(empty($product_name))
        {
            throw new Exception('请填写商品名称');
        }

       /* if(empty($price_increase_ratio) || $price_increase_ratio < 0)
        {
            throw new Exception('请填写价格上浮比例');
        }*/

        if(empty($proportion_id) || $proportion_id < 0)
        {
            // throw new Exception('请选择分表比例模板');
        }

        if(empty($access_user_level_id)){
            throw new Exception('请选择会员等级');
        }


        $flag = Product_BaseModel::getInstance()->copyProduct($store_id,$product_id,$product_name,$proportion_id,$access_user_level_id,$price_increase_ratio,$price);

        if ($flag)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data_rs = array();

        $this->render('default', $data_rs, $msg, $status);
    }


    public function copyProductCatBatch()
    {
        //价格上浮比例
        $price_increase_ratio = f('price_increase_ratio');
        //分销比例模板
        $proportion_id = i('proportion_id');
        //会员等级
        $access_user_level_id = i('user_level_ids');

        //原会员等级
        $old_user_level_id = i('old_user_level_id');

        $category_id             = i('category_id');
        if(!$category_id)
        {
            throw new Exception("请选择商品分类");
        }

        if(!$old_user_level_id)
        {
            throw new Exception("请选择原会员等级");
        }

        if(empty($price_increase_ratio) || $price_increase_ratio < 0)
        {
            throw new Exception('请填写价格上浮比例');
        }

        if(empty($proportion_id) || $proportion_id < 0)
        {
            throw new Exception('请选择分表比例模板');
        }

        if(empty($access_user_level_id)){
            throw new Exception('请选择会员等级');
        }


        $store_id = Zero_Perm::getStoreId();

        $cond = array();
        $cond['store_id']             = $store_id;
        $cond['category_id']          = $category_id;
        $cond['access_user_level_id'] = $old_user_level_id;
        $product_id_row = Product_IndexModel::getInstance()->find($cond);

        if($product_id_row)
        {
            foreach($product_id_row as $key=>$product_row){
                $flag = Product_BaseModel::getInstance()->copyProduct($store_id,$product_row['product_id'],$product_row['product_name'],$proportion_id,$access_user_level_id,$price_increase_ratio);
            }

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
        }
        else
        {
            $msg = __('操作失败，商品不存在');
            $status = 200;
        }


        $data = array();
        $this->render('default', $data,$msg,$status);
    }


    public function copyProductBrandBatch()
    {
        //价格上浮比例
        $price_increase_ratio = f('price_increase_ratio');
        //分销比例模板
        $proportion_id = i('proportion_id');
        //会员等级
        $access_user_level_id = i('user_level_ids');

        //原会员等级
        $old_user_level_id = i('old_user_level_id');

        $brand_id             = i('brand_id');
        if(!$brand_id)
        {
            throw new Exception("请选择商品品牌");
        }

        if(!$old_user_level_id)
        {
            throw new Exception("请选择原会员等级");
        }

        if(empty($price_increase_ratio) || $price_increase_ratio < 0)
        {
            throw new Exception('请填写价格上浮比例');
        }

        if(empty($proportion_id) || $proportion_id < 0)
        {
            throw new Exception('请选择分表比例模板');
        }

        if(empty($access_user_level_id)){
            throw new Exception('请选择会员等级');
        }


        $store_id = Zero_Perm::getStoreId();

        $cond = array();
        $cond['store_id']          = $store_id;
        $cond['brand_id']          = $brand_id;
        $cond['access_user_level_id'] = $old_user_level_id;
        $product_id_row = Product_IndexModel::getInstance()->find($cond);

        if($product_id_row)
        {
            foreach($product_id_row as $key=>$product_row){
                $flag = Product_BaseModel::getInstance()->copyProduct($store_id,$product_row['product_id'],$product_row['product_name'],$proportion_id,$access_user_level_id,$price_increase_ratio);
            }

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
        }
        else
        {
            $msg = __('操作失败，商品不存在');
            $status = 200;
        }


        $data = array();
        $this->render('default', $data,$msg,$status);
    }





    /**
     * 同步网易商品到店铺弹窗页面
     */
    public function sWYSkuEdit()
    {
        $id = i('id');

        $sku   = WY_WYSkuModel::getInstance()->getOne($id);

        $store_id = Zero_Perm::getStoreId();
        $store_product_category_rows = Store_ProductCategoryModel::getInstance()->find(array('store_id'=>$store_id));
        $data['store_product_category_rows'] = array_values($store_product_category_rows);

        $data['proportion'] = Distribution_ProportionModel::getInstance()->find();

        $data['sku'] = $sku;

        $user_level_rows = Base_UserLevelModel::getInstance()->find(array());
        $user_level_rows = array_values($user_level_rows);

        $cost_price   = (float)$data['sku']['tobSettlementPrice']; // 成本价
        $level_price_list = [];
        foreach ($user_level_rows as $lv) {
            $rate = (float)$lv['price_increase_rate'];
            $sell_price = $cost_price * (1 + $rate / 100);
            $level_price_list[$lv['user_level_id']] = number_format($sell_price, 2, '.', '');
        }


        $data['sku']['level_price'] = $level_price_list;


        $column_row = array();
        $column_row['store_id'] = $store_id;
        $data['transport_type'] = Store_TransportTypeModel::getInstance()->find($column_row);

        $this->render('default', $data);
    }

    //同步网易的商品到店铺
    public function importSkuToStore()
    {
        $skuId              = s('skuId');
        $store_category_ids = i('store_category_ids');//店铺商品分类
        $market_price              = f('market_price');
        $price              = f('price');
        $category_id        = i('category_id');
        $proportion_id      = i('proportion_id');
        $user_level_ids     = i('user_level_ids');
        $brand_id           = i('brand_id');
        $transport_type_id  = i('transport_type_id');

        if($proportion_id<=0){
            throw new Exception('请选择分销比例模板');
        }

        if($user_level_ids<=0){
            throw new Exception('请选择会员等级');
        }

        if(empty($market_price))
        {
            throw new Exception('请填写市场价格');
        }

        if(empty($price))
        {
            throw new Exception('请填写销售价格');
        }

        if(empty($category_id))
        {
            throw new Exception('请选择商品分类');
        }

        if($transport_type_id<=0){
            throw new Exception('请选择运费模板');
        }

        $wy_sku = WY_WYSkuModel::getInstance()->getOne($skuId);

        $tobSettlementPrice = $wy_sku['tobSettlementPrice'];

        if($price < $tobSettlementPrice)
        {
            throw new Exception('销售价格不能低于成本价');
        }


        $base_row     = array();
        //base
        $base_row['base']['product_name']           = $wy_sku['itemName'];       //商品名称
        $base_row['base']['specName']               = $wy_sku['specName'];       //商品名称
        $base_row['base']['product_unit_price']     = $price;                    //商品价格
        $base_row['base']['product_market_price']   = $market_price;      //用基准价做市场价
        $base_row['base']['product_cost_price']     = $wy_sku['tobSettlementPrice']; //结算价做成本价
        $base_row['base']['product_image']          = $wy_sku['listPicUrl'];  //
        $base_row['base']['product_image_other']    = $wy_sku['primaryPicUrl'];  //
        $base_row['base']['product_detail']         = $wy_sku['detailHtml'];  //
        $base_row['base']['external_sku_id']        = $skuId;
        $base_row['base']['basePrice']              = $wy_sku['basePrice'];//分销价
        $base_row['base']['stock']                  = $wy_sku['stock'];//库存
        $base_row['base']['weight']                  = $wy_sku['weight'];//重量
        $base_row['base']['policyName']             = $wy_sku['policyName'];//售后政策
        $base_row['base']['transport_type_id']      = $transport_type_id;//运费模板
        //$base_row['base']['is_yyt']               = 1;

        //index
        $base_row['index']['category_id']               = $category_id;
        $base_row['index']['store_category_ids']        = $store_category_ids;
        $base_row['index']['category_ids']              = $category_id;
        $base_row['index']['kind_id']                   = 1201; // 商品种类:1201-实物;1202-虚拟
        $base_row['index']['brand_id']                  = $brand_id;

        //print_r($base_row);die;

        $flag = $this->saveProduct($base_row,1,$proportion_id,$user_level_ids);


        $data_rs = $wy_sku;

        if ($flag)
        {
            $msg = __('操作成功');
            $status = 200;
            $data_rs['is_shelf'] = 1;//已上架
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;

            $data_rs['is_shelf'] = 0;//未上架
        }



        $this->render('default', $data_rs, $msg, $status);
    }

    /**
     * 修改商品基础-SPU
     *
     * @access public
     */
    private function saveProduct($base_row = array(),$goods_source_id,$proportion_id,$user_level_ids)
    {
        $store_id = Zero_Perm::getStoreId();
        if (!$store_id)
        {
            throw new Exception(__('错误的店铺ID'));
        }

        $product_image        = $base_row['base']['product_image'];

        $fixfreightfee = 0;
        if($fixfreightfee >=0){
        }
        else
        {
            $data = array();
            $msg = "固定运费信息错误" ;
            $status = 250 ;
            return $this->render('default', $data, $msg, $status);
        }

        $store_row = Store_BaseModel::getInstance()->getOne($store_id);
        if($store_row['goods_source_id'] != $goods_source_id){
            throw new Exception(__('您无权限上架商品到店铺'));
        }

        //todo Base
        $base['external_sku_id']            = $base_row['base']['external_sku_id'];  //
        $base['product_image']              = $base_row['base']['product_image'] ;  //
        $base['product_image_other']        = $base_row['base']['product_image_other'] ;  //
        $base['product_name']               = $base_row['base']['product_name'] ;  //
        $base['product_unit_price']         = $base_row['base']['product_unit_price'] ;  //
        $base['product_cost_price']         = $base_row['base']['product_cost_price'] ;  //
        $base['product_market_price']       = $base_row['base']['product_market_price'] ;  //
        $base['transport_type_id']          = $base_row['base']['transport_type_id'] ;  //
        $base['product_verify_id']          = 3001;/*网易商品不审核*/
        $base['store_id']                   = $store_id; // 店铺id
        $base['store_name']                 = $store_row['store_name']; // 店铺名称
        $base['transport_type']             = ($base['transport_type_id']==0)?1:2;  // 运费方式 1 固定运费 2 运费模板
        $base['fixfreightfee']              = 0 ; // 固定运费的费用信息
        $base['unit_id']                    = i('unit_id'); // 单位id
        $base['product_state_id']           = StateCode::PRODUCT_STATE_NORMAL; // 商品状态(LIST):1001-正常;
        $base['product_sale_time']          = get_datetime(); // 上架时间
        $base['product_type']               = 1001;
        $base['colorimg']                   = array() ;
        $base['buynowname']                 = "" ; // 自定义立即购买文字
        $base['goods_source_id']            = $goods_source_id ; // 商品来源，网易-1，本来-2
        $base['proportion_id']              = $proportion_id;

        $product_row['base'] = $base;
        //todo base END

        $product_id  = $base['product_id'];
        $category_id = i('category_id');

        unset($base['product_id']);
        $product_assist_data = array();


        //新增
        $index['product_name']           = $base_row['base']['product_name']               ; // 产品名称:店铺平台先在对用表中检索后通过id检索,检索使用
        $index['product_name_index']     = $base_row['base']['product_name']         ; // 名称索引关键字(DOT)
        $index['store_id']               = $store_id                   ; // 店铺id
        $index['store_is_open']          = 1              ; // 店铺状态:0-关闭;  1-运营中商品是否可用，需要判断该商品店铺状态 冗余列表检索使用
        $index['store_category_ids']     = $base_row['index']['store_category_ids']             ; // 店铺分类id(DOT)
        $index['store_product_cat_id']   = $base_row['index']['store_category_ids']  ;  // 店铺分类
        $index['category_id']            = $base_row['index']['category_id']                ; // 商品分类
        $index['category_ids']           = $base_row['index']['category_ids']               ; // 商品分类Id(DOT)
        $index['external_sku_id']        = $base_row['base']['external_sku_id'];                    //第三方商品ID
        $index['goods_source_id']        = $goods_source_id ; // 商品来源，网易 本来
        $index['brand_id']               = $base_row['index']['brand_id'];                    //第三方商品ID


        $Base_ProductCategoryModel = Base_ProductCategoryModel::getInstance();
        $category_row = $Base_ProductCategoryModel->getOne($category_id);
        $type_id = $category_row['type_id'];

        $index['type_id']                     = $type_id                             ;           // 类型id:冗余检索
        $index['product_quantity']            = $base_row['base']['stock']           ; // 商品库存:冗余计算
        $index['brand_id']                    = $base_row['index']['brand_id']; // 品牌id
        $index['product_service_type_ids']    = $base_row['base']['policyName']   ; // 售后服务(DOT)
        $index['kind_id']                     = $base_row['index']['kind_id']                    ; // 商品种类:1201-实物;1202-虚拟
        $index['product_assist_data']         = $product_assist_data        ; // 辅助属性值列(DOT):assist_item_id每个都不用 , setFilter(tagid, array(2,3,4));是表示含有标签值2,3,4中的任意一个即符合筛选，这里是or关系。 setFilter(‘tagid’, array(2)); setFilter(‘tagid’, array(3)); 形成and关系| msyql where FIND_IN_SET('1', product_assist_data)
        $index['product_unit_price']          = $base_row['base']['product_unit_price']         ; // 商品单价
        $index['product_tags']                = ""               ; // 商品标签(DOT)
        $index['product_type']                = $base['product_type']           ; // 商品类型
        $index['access_user_level_id']        = $user_level_ids;

        $product_row['index'] = $index;

        $data['product_edit_time']      = get_datetime()          ; // 编辑时间
        $product_row['data'] = $data;

        $detail['product_detail']           = $base_row['base']['product_detail']    ; // 商品描述
        $detail['product_param']            = ''     ; // 规格参数
        $detail['product_service']          = ''        ; // 售后服务
        $detail['product_meta_title']       = ''         ; // Meta Tag 标题
        $detail['product_meta_description'] = ''    ; // Meta Tag 描述
        $detail['product_meta_keyword']     = ''        ; // Meta Tag 关键字
        $detail['product_tags']             = ''                 ; // 商品标签(DOT)

        $product_row['detail'] = $detail;


        $info['product_number']         = ''            ; // SPU商家编码:货号
        $info['product_barcode']        = ''            ; // 商品条形码
        $info['product_weight']         = $base_row['base']['weight']             ; // 商品重量
        $product_row['info'] = $info;



        $items['item_name']              = $base_row['base']['specName']; // 副标题(DOT):SKU名称
        $items['color_id']               = 0                   ; // 颜色SKU，规格值
        $items['item_is_default']        = 0            ; // 是否为默认展示的商品-列表页展示，必须为item_enable
        $items['item_number']            = ''                ; // SKU商家编码:SKU商家编码为非必填项，若不填写，系统会自动生成一个SKU商家编码。
        $items['item_barcode']           = ''               ; // 条形码
        $items['item_cost_price']        = $base_row['base']['product_cost_price']            ; // 成本价
        $items['item_unit_price']        = $base_row['base']['product_unit_price']            ; // 商品价格
        $items['item_market_price']      = $base_row['base']['product_market_price']          ; // 市场价22
        $items['item_quantity']          = $base_row['base']['stock']              ; // 商品库存
        $items['item_weight']            = $base_row['base']['weight']              ; // 商品重量
        //$items['item_spec']              = '{}'                 ; // 商品规格序列化 {spec_id:spec_item_id, spec_id:spec_item_id, spec_id:spec_item_id}
        $items['item_spec']              = ''                 ; // 商品规格序列化 {spec_id:spec_item_id, spec_id:spec_item_id, spec_id:spec_item_id}
        $items['item_enable']            = 1001               ; // 是否启用:0-下架;1-下架
        $items['external_sku_id']        = $base_row['base']['external_sku_id'];  //
        $items['goods_source_id']        = $goods_source_id;  //
        $items['item_original_cost_price']  = $base_row['base']['product_cost_price'];  //分销价


        $proportion = Distribution_ProportionModel::getInstance()->getOne($proportion_id);
        if($proportion){
            $item_unit_price = $items['item_unit_price'];
            $items['item_unit_price']                   = round($item_unit_price, 2);
            $items['distribution_one_primary']          = round(($proportion['one_primary']*$item_unit_price/100),2);
            $items['distribution_one_intermediate']     = round(($proportion['one_intermediate']*$item_unit_price/100),2);
            $items['distribution_one_senior']           = round(($proportion['one_senior']*$item_unit_price/100),2);
            $items['distribution_two_primary']          = round(($proportion['two_primary']*$item_unit_price/100),2);
            $items['distribution_two_intermediate']     = round(($proportion['two_intermediate']*$item_unit_price/100),2);
            $items['distribution_two_senior']           = round(($proportion['two_senior']*$item_unit_price/100),2);
            $items['distribution_three_primary']        = round(($proportion['three_primary']*$item_unit_price/100),2);
            $items['distribution_three_intermediate']   = round(($proportion['three_intermediate']*$item_unit_price/100),2);
            $items['distribution_three_senior']         = round(($proportion['three_senior']*$item_unit_price/100),2);
        }

        $product_row['items'][] = $items;


        $product_row['image'] = decode_json(s('image', '{}'));
        //$product_row['image'] = array();

        $buildin_spec_id = 0;

        //预先获取所有sku的规格。
        $spec_img_flag = false;

        //根据第一个数据，获取规格信息
        if ($product_row['items'][0]['item_spec'])
        {
            $spec_ids = array_keys($product_row['items'][0]['item_spec']);

            //判断是否有图片规格
            $spec_rows = Base_ProductSpecModel::getInstance()->get($spec_ids);
            foreach ($spec_rows as $spec_row)
            {
                if ('image' == $spec_row['spec_format'])
                {
                    //存在图片规格
                    $spec_img_flag = true;
                    $buildin_spec_id = $spec_row['spec_id'];
                }
            }
        }


        // 产品图片，第一个版本一个，以后再扩展
        $proimgList = r("proimg") ;

        foreach ($product_row['items'] as $id=>$item)
        {
            // 产品的图片 item
            $product_row['items'][$id]["proimg"] = "" ;
            $proimg = isset($proimgList[$id + 1]) ? $proimgList[$id + 1] : array() ;
            if($proimg){
                $product_row['items'][$id]["proimg"]  = implode(",",$proimg);
            }

            //存在图片规格
            if ($spec_img_flag)
            {
                $color_id = $item['item_spec'][$buildin_spec_id]['item']['id'];
                // 获取规格图片值
                $product_row['image'][$color_id]['product_id']             = $product_id                     ; // 产品di
                $product_row['image'][$color_id]['store_id']               = $store_id              ; // 店铺id
                $product_row['image'][$color_id]['color_id']               = $color_id                ; // 系统默认颜色规格Id/spec_item_id, 如果没有则一条记录为0
                $product_row['image'][$color_id]['color_name']             = $item['item_spec'][$buildin_spec_id]['item']['name']              ; // 规格值

                //修改color_id - 前端传入， 临时修正。
                $product_row['items'][$id]['color_id'] = $color_id;

                //item_is_default 不准确
                if (!isset($product_row['image'][$color_id]['item_default_id']))
                {
                    $product_row['items'][$id]['item_is_default'] = 1;
                    $product_row['image'][$color_id]['item_default_id'] = 1;
                }
                else
                {
                    $product_row['items'][$id]['item_is_default'] = 0;
                }

                //如果为设置图片，使用主图设置默认一个
                //
                if (!isset($product_row['image'][$color_id]['item_image_other']))
                {
                    $product_row['image'][$color_id]['item_image_other'][]     = $product_image        ; // 商品主图
                }

                if($product_row['items'][$id]["proimg"]){
                    $product_row['image'][$color_id]['item_image_other'][] = $proimg[0] ; // 商品主图
                }

                if (isset( $base['colorimg'][$buildin_spec_id][$color_id] ))
                {
                    $product_row['image'][$color_id]['item_image_default']     = @$base['colorimg'][$buildin_spec_id][$color_id];
                }
            }
            else
            {
                //修改color_id - 前端传入， 临时修正。

                $color_id = 0;
                $product_row['items'][$id]['color_id'] = $color_id;
                if (!isset($product_row['image'][$color_id]['item_default_id']))
                {
                    $product_row['items'][$id]['item_is_default'] = 1;
                    $product_row['image'][$color_id]['item_default_id'] = 1;
                }
                else
                {
                    $product_row['items'][$id]['item_is_default'] = 0;
                }

                //如果为设置图片，使用主图设置默认一个
                if (!isset($product_row['image'][$color_id]['item_image_other']))
                {
                    $product_row['image'][$color_id]['item_image_other'][]     = $product_image         ; // 商品主图
                }


                if (true)
                {
                    $product_row['image'][$color_id]['item_image_default']     = $product_row['image'][$color_id]['item_image_other'][0]         ; // 商品主图
                }
            }
        }


        //不存在内置图片规格
        if ($spec_img_flag)
        {
            //
            unset($product_row['image'][0]);
        }
        else
        {
            //删除错误临时数据
            foreach ($product_row['image'] as $spec_item_id=>$spec_image_row)
            {
                if ($spec_item_id)
                {
                    unset($product_row['image'][$spec_item_id]);
                }
            }
        }

        $product_row['image'] = array_values($product_row['image']);

        $product_row['virtual'] = array();


        //权限判断
        $flag     = false;
        $ret_flag = false;

        if ($store_id)
        {
            $productBaseModel = Product_BaseModel::getInstance();
            $temp_row = $productBaseModel->getOne($product_id);

            if ($temp_row)
            {
                if (Zero_Perm::checkDataRights($store_id, $temp_row, 'store_id'))
                {

                }
                else
                {
                    throw new Exception(__('无操作权限！'));
                }
            }

            //权限判断
            $productBaseModel->sql->startTransactionDb();
            $flag = $productBaseModel->saveWYProduct($product_row);


            if ($flag && $productBaseModel->sql->commitDb())
            {
                $ret_flag = true;
            }
            else
            {
                $productBaseModel->sql->rollBackDb();

                $ret_flag = false;
            }

        }
        else
        {
            $ret_flag = false;
        }

        return $ret_flag;

    }



    /**
     * 同步本来生活商品到店铺弹窗页面
     */
    public function sBLSkuEdit()
    {
        $id    = s('id');

        $sku   = BenLai_ProductModel::getInstance()->getOne($id);

        $store_id = Zero_Perm::getStoreId();
        $store_product_category_rows = Store_ProductCategoryModel::getInstance()->find(array('store_id'=>$store_id));
        $data['store_product_category_rows'] = array_values($store_product_category_rows);

        $data['proportion'] = Distribution_ProportionModel::getInstance()->find();

        $data['sku'] = $sku;

        $user_level_rows = Base_UserLevelModel::getInstance()->find(array());
        $user_level_rows = array_values($user_level_rows);

        $cost_price   = (float)$data['sku']['price']; // 成本价
        $level_price_list = [];
        foreach ($user_level_rows as $lv) {
            $rate = (float)$lv['price_increase_rate'];
            $sell_price = $cost_price * (1 + $rate / 100);
            $level_price_list[$lv['user_level_id']] = number_format($sell_price, 2, '.', '');
        }


        $data['sku']['level_price'] = $level_price_list;

        $column_row = array();
        $column_row['store_id'] = $store_id;
        $data['transport_type'] = Store_TransportTypeModel::getInstance()->find($column_row);

        $this->render('default', $data);
    }


    //同步本来生活的商品到店铺
    public function importBLSkuToStore()
    {
        $product_id                 = s('product_id');
        $store_category_ids         = i('store_category_ids');//店铺商品分类
        $market_price               = f('market_price');
        $price                      = f('price');
        $category_id                = i('category_id');
        $proportion_id              = i('proportion_id');
        $user_level_ids             = i('user_level_ids');
        $brand_id                   = i('brand_id');
        $transport_type_id          = i('transport_type_id');

        if($proportion_id<=0){
            throw new Exception('请选择分销比例模板');
        }

        if($user_level_ids<=0){
            throw new Exception('请选择会员等级');
        }

        if(empty($market_price))
        {
            throw new Exception('请填写市场价格');
        }

        if(empty($price))
        {
            throw new Exception('请填写销售价格');
        }

        if(empty($category_id))
        {
            throw new Exception('请选择商品分类');
        }

        if($transport_type_id<=0){
            throw new Exception('请选择运费模板');
        }

        $bl_sku = BenLai_ProductModel::getInstance()->getOne($product_id);

        $tobSettlementPrice = $bl_sku['price'];

        if($price < $tobSettlementPrice)
        {
            throw new Exception('销售价格不能低于成本价');
        }

        $imageResult = BenLai_ProductModel::splitPrimaryAndOther($bl_sku['images']);
        $productHtml = BenLai_ProductModel::getDetailImagesHtml($bl_sku['features']);

        $main_image   = $imageResult['primary']; // 主图
        $other_images = $imageResult['other']; // 其他图片数组


        $base_row     = array();
        //base
        $base_row['base']['product_name']           = $bl_sku['product_name'];       //商品名称
        $base_row['base']['specName']               = $bl_sku['product_mode'];       //商品名称
        $base_row['base']['product_unit_price']     = $price;                    //商品价格
        $base_row['base']['product_market_price']   = $market_price;
        $base_row['base']['product_cost_price']     = $bl_sku['price']; //结算价做成本价
        $base_row['base']['product_image']          = $main_image;  //
        $base_row['base']['product_image_other']    = $other_images;  //
        $base_row['base']['product_detail']         = $productHtml;  //
        $base_row['base']['external_sku_id']        = $product_id;
        $base_row['base']['basePrice']              = $bl_sku['basic_price'];//建议零售价
        $base_row['base']['stock']                  = $bl_sku['stock_qty'];//库存
        $base_row['base']['weight']                 = $bl_sku['weight'];//重量
        $base_row['base']['policyName']             = $bl_sku['return_policy_remark'];//售后政策
        $base_row['base']['transport_type_id']      = $transport_type_id;//运费模板
        //$base_row['base']['is_yyt']               = 1;

        //index
        $base_row['index']['category_id']               = $category_id;
        $base_row['index']['store_category_ids']        = $store_category_ids;
        $base_row['index']['category_ids']              = $category_id;
        $base_row['index']['kind_id']                   = 1201; // 商品种类:1201-实物;1202-虚拟
        $base_row['index']['brand_id']                  = $brand_id;

        //print_r($base_row);die;

        $flag = $this->saveProduct($base_row,2,$proportion_id,$user_level_ids);


        $data_rs = $bl_sku;

        if ($flag)
        {
            $msg = __('操作成功');
            $status = 200;
            $data_rs['is_join'] = 1;//已上架
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;

            $data_rs['is_join'] = 0;//未上架
        }



        $this->render('default', $data_rs, $msg, $status);
    }



}
?>