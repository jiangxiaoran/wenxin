F<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Api_Product_BaseCtl extends Api_Controller
{
    public $productBaseModel = null;
    public $productIndexModel = null;
    public $activity_type_list = array();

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

        $this->productBaseModel = new Product_BaseModel();
        $this->productIndexModel = new Product_IndexModel();


        // 活动类型名称
        $activity_type_list = array();
        $activity_type_list[StateCode::ACTIVITY_TYPE_BARGAIN] = "加价购";
        $activity_type_list[StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT] = "限时折扣";
        $activity_type_list[StateCode::ACTIVITY_TYPE_REDUCTION] = "满减";
        $activity_type_list[StateCode::ACTIVITY_TYPE_POINT_SHOPPING] = "积分换购";
        $activity_type_list[StateCode::ACTIVITY_TYPE_MARKETING] = "市场活动";
        $activity_type_list[StateCode::ACTIVITY_TYPE_FLASHSALE] = "秒杀";
        $activity_type_list[StateCode::ACTIVITY_TYPE_GROUPBOOKING] = "拼团";
        $activity_type_list[StateCode::ACTIVITY_TYPE_CUTPRICE] = "砍价";
        $activity_type_list[StateCode::ACTIVITY_TYPE_DISCOUNT_PACKAGE] = "优惠套装";
        $activity_type_list[StateCode::ACTIVITY_TYPE_VOUCHER] = "店铺优惠券";
        $activity_type_list[StateCode::ACTIVITY_TYPE_GIFT] = "满赠";
        $this ->activity_type_list = $activity_type_list ;




    }

    /**
     * 列表数据
     *
     * @access public
     */
    public function store()
    {
          $store_id = Zero_Perm::getStoreId();
    $res=Store_BaseModel::getInstance()->getOne($store_id);
  
    

        $this->render('default', $res);

    }
    public function lists()
    {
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

        if( $store_name = trim(request_string('store_name')) ){
            if($_REQUEST['product_state_id'] == -1){
                $where = ['store_name:LIKE'=>'%' . $store_name . '%'];
            }else{
                $where = ['store_name:LIKE'=>'%' . $store_name . '%','store_type'=>1001];
            }

        }else{
            if($_REQUEST['product_state_id'] == -1){
                $where = [];
            }else{
                $where = ['store_type'=>1001];
            }
        }

        $store = Store_BaseModel::getInstance()->find($where);
        $cond_row['store_id'] = array_column($store,'store_id');


        if( Zero_Perm::getStoreId() ){
            $store_id = Zero_Perm::getStoreId();
            $cond_row['store_id'] = $store_id;
        } else if( Zero_Perm::getSubsiteId()){
            $store_id = Zero_Perm::getSubsiteStore();
            $cond_row['store_id'] = $store_id;
        }

        if(Zero_Api_Controller::getPlantformRole()){
            if (request_string('store_id'))
            {
                $cond_row['store_id'] =  request_int('store_id');
            }
        }

        $actls = request_string('actls');
        if($actls == 1){
            // 手机端装修搜索商品
            $cond_row['product_state_id'] = "1001";
        }


        $brand_id = request_int('brand_id', -1) ;
        if ($brand_id >0 )
        {
            $cond_row['brand_id'] = request_int('brand_id');
        }

         if( $product_type = i('product_type') ){
            unset( $cond_row['store_id'] );
            $cond_row['product_type'] = $product_type;
        }

        if(i('tabid')){
            $tabid = i('tabid');
            if($tabid==1){
                //分销商品
                $product_base_row = $this->productBaseModel->find(array('product_is_distribution'=>1));
                $cond_row['product_id'] = array_column($product_base_row, 'product_id');
            }
            if($tabid==2){
                //京东商品
                $product_base_row = $this->productBaseModel->find(array('is_jd'=>2));
                $cond_row['product_id'] = array_column($product_base_row, 'product_id');
            }
            if($tabid==3){
                //平台商品
                $product_base_row = $this->productBaseModel->find(array('product_admin_id:>'=>0));
                $cond_row['product_id'] = array_column($product_base_row, 'product_id');
            }
        }

        if($normal = i('normal')){
            $cond_row['product_state_id'] = StateCode::PRODUCT_STATE_NORMAL;
            $cond_row['product_verify_id'] = StateCode::PRODUCT_VERIFY_PASSED;
            //有效店铺
            $cond_row['store_is_open'] = 1;
        }

        $data = $this->productIndexModel->getLists($cond_row, $sort, $page, $rows);

        //$data = $this->productIndexModel->listKey($cond_row, $sort, $page, $rows);

        $j85lg = Store_EmployeeModel::getInstance();
        $rs = $j85lg->find(array('user_id' => Zero_Perm::getUserId()));


        if ($data['items'])
        {
            $data['items'] = array_values($this->productBaseModel->getProductInfo(array_column_unique($data['items'], 'product_id')));
            //$data['items'] = array_values($this->productBaseModel->getProduct($data['items']));
        }
    $res= Product_DetailModel::getInstance()->getLists();
    foreach ($res['items'] as $key=>$val)
    {
        $res1[]=$val['product_id'];
    }
    $res['items'] = array_combine($res1,$res['items']);

    foreach ($data['items'] as $key=>$val)
    {
        /* for($i=0;$i<count($val['product_tags']);$i++)
        {
            if($val['product_tags'][$i]=='1401')
            {
                $data['items'][$key]['product_tags'][$i]="新品上架";
            }elseif ($val['product_tags'][$i]=='1402')
            {
                $data['items'][$key]['product_tags'][$i]="热卖推荐";
            }elseif ($val['product_tags'][$i]=='1403')
            {
                $data['items'][$key]['product_tags'][$i]="清仓优惠";
            }
        }
        $data['items'][$key]['product_tags']=$res['items'][$val['product_id']]['product_tags']; */
        $data['items'][$key]['product_tags']=implode(',', $data['items'][$key]['product_tags']);

        //商品是否可以上架
        $canOnShelf = $this->productBaseModel->canOnShelf($data['items'][$key]);
        $data['items'][$key]['canOnShelf'] = $canOnShelf;

        $min_product_market_price = min(array_column($val['items'],'item_market_price'));
        $min_product_unit_price   = min(array_column($val['items'],'item_unit_price'));
        $data['items'][$key]['product_market_price'] = $min_product_market_price;
        $data['items'][$key]['product_unit_price']   = $min_product_unit_price;
    }

    if( @$product_type == StateCode::PRODUCT_TYPE_SUPPLIER ){
        $product_distribution_rows = $this->productBaseModel->find(array('product_is_distribution' => 1,'product_parent_id:>' => 0,'store_id'=>$store_id));
        $product_distribution_parent_ids  = array_column($product_distribution_rows, 'product_parent_id');
        foreach ($data['items'] as $key => $val ) {
            if( in_array($val['product_id'],$product_distribution_parent_ids) ){
                $data['items'][$key]['product_is_distributed'] = 1;
            } else {
                
                $data['items'][$key]['product_is_distributed'] = 0;
            }
        }

    }
    $res=Store_BaseModel::getInstance()->get($store_id);
    $data['store']=$res;
    

        $this->render('default', $data);
    }

    /**
     * 读取商品基础-SPU
     *
     * @access public
     */
    public function get()
    {
        $store_id = Zero_Perm::getStoreId();

        $product_id_str = s('product_id'); //产品id ","分割
        $product_id_row = explode(',', $product_id_str);

        $rows = $this->productBaseModel->getProductOne($product_id_row);

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();
            if (!Zero_Perm::checkDataRights($store_id, $rows, 'store_id'))
            {
                $row = array();
            }
        }


        $this->render('default', $rows);
    }

    /**
     * 读取商品基础-SPU
     *
     * @access public
     */
    public function info()
    {
        $data = array();
        $store_id = Zero_Perm::getStoreId();

        //所属分类
        $category_id             = i('category_id', 0)                 ; // 产品分类
        $product_id             = i('product_id')                 ; // 产品id

        //是否编辑
        if ($product_id)
        {
            //权限判断
            $store_id = Zero_Perm::getStoreId();

            if (Zero_Api_Controller::getPlantformRole() ||  Zero_Perm::checkDataRights($store_id, $this->productBaseModel->get($product_id), 'store_id'))
            {

                $rows = $this->productBaseModel->getProductInfo($product_id);
               
             

                if ($rows)
                {
                    $data['product_id'] = $product_id;
                    $data['product'] = $rows;

                    $category_id = $rows[$product_id]['category_id'];
                }
            }

            $store_id = $rows[$product_id]['store_id'];
            $brand_id = $rows[$product_id]['brand_id'];

            $data['step_salepricelist'] = $rows[$product_id]['step_salepricelist'];
        }
        else
        {
            // 阶梯价格默认的
            $step_salepricelist[] = ['mininums'=>"","product_sales_price"=>""] ;
            $data['step_salepricelist'] = $step_salepricelist ;
        }



        if ($category_id)
        {
            //根据分类获得商品规格及值
            $Base_ProductCategoryModel = Base_ProductCategoryModel::getInstance();
            $data['spec' ]= array_values($Base_ProductCategoryModel->getSepcByCategoryId($category_id, $store_id,$product_id));


            // 产品的规格图片
            // 每个产品对应的规格图片不一样
            if(isset($data['product'][$product_id]) && $data['product'][$product_id]['colorimg']){
             
             $colorimg = $data['product'][$product_id]['colorimg'] ;
             foreach($data['spec'] as $k=>$v){
                $spec_id = $v["spec_id"] ;
                foreach($v["item"] as $key=>$val){
                    $spec_item_id = $val["spec_item_id"] ;
                    $colorimgItem = isset($colorimg[$spec_id][$spec_item_id]) ? $colorimg[$spec_id][$spec_item_id] : "" ;
                    $data['spec'][$k]["item"][$key]["specimg"] = $colorimgItem  ; // 规格图片链接地址
                }
             }

            }


            //选中的规格规格及规格值
            $spec_row_checked = array();
            $spec_item_row_checked = array();

            //
            //构造item-spec-item-uniqid
            $spec_item_uniqid_row = array();


            //辅助属性

            //$data['assist'] = array_values($Base_ProductCategoryModel->getAssistByCategoryId($category_id, $store_id));
            $data['assist'] = $Base_ProductCategoryModel->getAssistByCategoryId($category_id, $store_id);


           //  return  $this->render('default', $data);


            if (isset($data['assist']))
            {
                foreach ($data['assist'] as $assist_id_tmp=>$assist_tmp)
                {
                    foreach ($data['assist'][$assist_id_tmp]['item'] as $assist_item_id=>$datum)
                    {
                        if (!in_array($data['assist'][$assist_id_tmp]['assist_format'], array('select','checkbox','radio')))
                        {
                        }

                        $data['assist'][$assist_id_tmp]['item'][$assist_item_id]['selected'] = false;
                        $data['assist'][$assist_id_tmp]['item'][$assist_item_id]['option_value'] = "";

                        
                    }
                }
            }

            /* @var $Product_AssistIndexModel Product_AssistIndexModel*/
            $Product_AssistIndexModel = Product_AssistIndexModel::getInstance();
            $product_assist_index_rows = $Product_AssistIndexModel->find(array('product_id'=>$product_id));


            foreach ($product_assist_index_rows as $product_assist_index_row)
            {
                $assist_id = $product_assist_index_row['assist_id'];


                if (isset($data['assist'][$assist_id]['item']))
                {   
                    
                    $index_k = 0 ; // 数字索引
                    foreach ($data['assist'][$assist_id]['item'] as $assist_item_id=>$datum)
                    {
                        
                        if( !is_array( $product_assist_index_row['assist_item_id'] )){
                            $product_assist_index_row['assist_item_id'] = array($product_assist_index_row['assist_item_id']);
                        }


                        if (!in_array($product_assist_index_row['assist_format'], array('select','checkbox','radio')))
                        {
                            $data['assist'][$assist_id]['item'][$assist_item_id]['option_value'] = $product_assist_index_row['assist_item_id'][$index_k];

                            $index_k += 1 ;
                        }

                       
                        if (in_array($assist_item_id, $product_assist_index_row['assist_item_id']))
                        {
                            $data['assist'][$assist_id]['item'][$assist_item_id]['selected'] = true;
                        }

                        else
                        {
                            $data['assist'][$assist_id]['item'][$assist_item_id]['selected'] = false;
                        }

                        

                    }
                }
            }


            $data['assist'] = array_values($data['assist']);
        }

        if ($category_id)
        {
            $data['brand'] = array();

            //读取品牌 brand_id
            $category_row = $Base_ProductCategoryModel->getOne($category_id);

            if ($category_row)
            {
                $type_id = $category_row['type_id'];

                $base_product_type_row = Base_ProductTypeModel::getInstance()->getOne($type_id);

                if ($type_brand_ids = $base_product_type_row['type_brand_ids'])
                {
                    $data['brand'] = Base_ProductBrandModel::getInstance()->get($type_brand_ids);

                    foreach ($data['brand'] as $bid=>$brand)
                    {
                        if ($bid == $brand_id)
                        {
                            $data['brand'][$bid]['selected'] = 1;
                        }
                    }

                }
            }
        }

        /*
        if (isset($data['product_id']) && isset($data['product'][$data['product_id']]))
        {
            $product = $data['product'][$data['product_id']];

            $item_spec_rows = array_column_unique($product['items'], 'item_spec');
            foreach ($item_spec_rows as $item_spec_row)
            {
                $spec_row_checked = array_merge($spec_row_checked, array_column_unique($item_spec_row, 'id'));

                foreach ($item_spec_row as $item)
                {
                    $spec_item_row_checked = array_merge($spec_item_row_checked, array_column_unique($item, 'id'));
                }
            }
        }

        //选中的规格
        $spec_row_checked = array_unique($spec_row_checked);

        //选中的规格值
        $spec_item_row_checked = array_unique($spec_item_row_checked);
        */

        if (isset($data['product_id']) && isset($data['product'][$data['product_id']]))
        {
            $product_sepc = $data['product'][$product_id]['product_spec'];

            $spec_row_checked = array_column($product_sepc, 'id');

            $item_spec_rows = array_column($product_sepc, 'item');

            foreach ($item_spec_rows as $item_spec_row)
            {
                $spec_item_row_checked = array_merge($spec_item_row_checked, array_column($item_spec_row, 'id'));
            }

            foreach (@$data['product'][$product_id]['items'] as $item_row)
            {
                
                // $item_spec = json_decode($item_row['item_spec'],true) ;
                $item_spec_id_row = array_column(array_column($item_row['item_spec'], 'item'), 'id');
            
                if( $item_spec_id_row ){
                    sort($item_spec_id_row);

                    $spec_item_uniqid = implode('-', $item_spec_id_row);
                } else {
                    $spec_item_uniqid = 0;
                }


                $spec_item_uniqid_row[$spec_item_uniqid] = $item_row;
            }
        }

        $data['category_id'] = $category_id;
        $data['spec_row_checked'] = $spec_row_checked;
        $data['spec_item_row_checked'] = $spec_item_row_checked;



        $data['spec_item_uniqid_row'] = $spec_item_uniqid_row;


        /* @var $Store_TransportTypeModel Store_TransportTypeModel */
        $Store_TransportTypeModel = Store_TransportTypeModel::getInstance();
        $column_row = array();

        $column_row['store_id'] = $store_id;

        $data['transport_type'] = $Store_TransportTypeModel->find($column_row);


        //是否开启进销存管理库存
        $data['sc_is_enabled_invoicing'] = Store_ConfigModel::ifEnabledInvoicing($store_id);
        $data['store_id'] = $store_id;

        // 是否开启虚拟销量
        $storeinfo = new Store_InfoModel();
        $baseinfo = $storeinfo ->findOne(['store_id'=>$store_id]) ;
        $virsaloepn = 0 ;
        if($baseinfo["virsaloepn"]){
            $virsaloepn = $baseinfo["virsaloepn"] ;
        }
        $data['virsaloepn'] = $virsaloepn;


        $this->render('default', $data);
    }

    /**
     * 添加商品基础-SPU
     *
     * @access public
     */
    public function add()
    {
        $this->save();
    }

    /**
     * 删除商品基础-SPU
     *
     * @access public
     */
    public function remove()
    {
        $product_id_str = s('product_id'); //产品id ","分割
        $product_id_row = explode(',', $product_id_str);


        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $row = $this->productBaseModel->get($product_id_row);

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $row, 'store_id')) {
            //权限判断
            $this->productBaseModel->sql->startTransactionDb();

            $flag = $this->productBaseModel->removeProduct($product_id_row);

            if ($flag && $this->productBaseModel->sql->commitDb())
            {
                foreach ($product_id_row as $product_id) {
                    $message_id = 'notice-of-deleting-goods';
                    $args = array(
                        'product_id' => $product_id,
                        'des' => ''
                    );
                    Message_TemplateModel::getInstance()->sendNoticeMsg(0, current($row)['store_id'], $message_id, $args);
                }
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $this->productBaseModel->sql->rollBackDb();

                $msg = __('操作失败');
                $status = 250;
            }

        } else {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['product_id'] = $product_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改
     *
     * @access public
     */
    public function editState()
    {
        
        
       $product_ids = s('product_id')  ; // 产品的id
       $product_state_id = i('product_state_id')    ; // 更新的状态信息
         
       if($product_ids){
    

       }else{
        
        $data = array();
        $msg = __('操作失败');
        $status = 250;
        return  $this->render('default', $data, $msg, $status);
       }

       if(!is_array($product_ids)){
           $product_ids = explode(",",$product_ids);
       }       
       $rs_row         = array();


       $this->productBaseModel->sql->startTransactionDb();
       foreach ($product_ids as $key => $value) {
            $product_id = $value ;

            $fieldrow = array();
            $fieldrow['product_id']             = $product_id                 ; // 产品id
            $fieldrow['product_state_id']       = $product_state_id           ;
              //权限判断
            $product_base_row = $this->productBaseModel->getOne($product_id);
            $store_id =$product_base_row['store_id'];

            $store_row = Store_BaseModel::getInstance()->getOne($store_id);
            $store_is_open = $store_row['store_is_open'];
            
            if( $product_state_id == StateCode::PRODUCT_STATE_NORMAL ){
                $canOnShelf = $this->productBaseModel->canOnShelf($product_base_row);
                if( !$canOnShelf ){
                    throw new Exception(__('该商品不能上架'));
                }
            }
            
            
            // 判断一下操作权限
           

            if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $product_base_row, 'store_id'))
            {
                 $flag = $this->productBaseModel->editState($product_id, $store_is_open,  $product_state_id);
                 $product_ids = [$product_id] ;
                 if($flag)
                 {
                    $product_ones=$this->productBaseModel->getOne($product_id);
                    $column_rows['product_parent_id']=$product_ones['product_id'];
                    $column_rows['product_is_distribution']=1;
                    $product_items=$this->productBaseModel->find($column_rows);
                    $ids=array_column($product_items, 'product_id');
                    $this->productBaseModel->editState($ids, $store_is_open,  $product_state_id);
                     // 产品SKU也要编辑一下
                     $product_ids = $product_ids + $ids ;
                 }
                 check_rs($flag, $rs_row);

                // 产品SKU也要编辑一下
                // 保持数据同步，不能删除
                $Product_ItemModel = new Product_ItemModel();
                $where = [] ;
                $where["product_id"] = $product_ids ;
                $itemList =  $Product_ItemModel  -> find($where);
                foreach($itemList as $k=>$v){
                    $fidrow = [];
                    $fidrow["item_enable"] = $product_state_id ;
                    $Product_ItemModel ->edit($v["item_id"], $fidrow);
                }



            }
            else
            {
                check_rs(false, $rs_row);
            }
          

       }




        if(is_ok($rs_row) && $this->productBaseModel->sql->commitDb())
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $this->productBaseModel->sql->rollBackDb();

            $msg = __('操作失败');
            $status = 250;
        }

        $data = array();
        //$data = $product_ids ;
        $this->render('default', $data, $msg, $status);

    }

    /**
     * 修改
     *
     * @access public
     */
    public function verify()
    {
        $data['product_id']             =  i('product_id')                 ; // 产品id
        $data['product_verify_id']       = i('product_verify_id')           ;
        $data['product_verify_remark']       = s('product_verify_remark')           ;

        $data_rs = $data;
        $product_id = $data['product_id'];
        unset($data['product_id']);

        //权限判断
        $product_base_row = $this->productBaseModel->getOne($product_id);
        $store_id = $product_base_row['store_id'];
        $store_row = Store_BaseModel::getInstance()->getOne($store_id);
        $store_is_open = $store_row['store_is_open'];

        if (Zero_Api_Controller::getPlantformRole())
        {
            $this->productBaseModel->sql->startTransactionDb();

            $flag = $this->productBaseModel->editVerify($product_id, $store_is_open, $data['product_verify_id'], $data['product_verify_remark']);


            if ($flag && $this->productBaseModel->sql->commitDb())
            {
                $data_rs = $this->productBaseModel->getOne($product_id);
                // 审核通知
                if ($data['product_verify_id'] == StateCode::PRODUCT_VERIFY_REFUSED || $data['product_verify_id'] == StateCode::PRODUCT_VERIFY_PASSED){
                    $message_id = 'commodity-audit-failed-to-remind';
                    $args = array(
                        'des' => $data['product_verify_remark'],
                        'product_id' => $product_id,
                        'passed' => $data['product_verify_id'] == StateCode::PRODUCT_VERIFY_REFUSED ? "没有" : '',
                    );

                    //平台权限
                    Message_TemplateModel::getInstance()->sendNoticeMsg(0, $store_id, $message_id, $args);
                }

                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $this->productBaseModel->sql->rollBackDb();

                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data_rs, $msg, $status);
    }


    /**
     * 修改
     *
     * @access public
     */
    public function close()
    {
        $data['product_id']             =  i('product_id')                 ; // 产品id
        $data['product_state_remark']       = i('product_state_remark')           ;
        //$data['product_verify_remark']       = StateCode::PRODUCT_VERIFY_REFUSED           ;
        $data['product_state_id']       = StateCode::PRODUCT_STATE_ILLEGAL           ;
        $data_rs = $data;

        $product_id = $data['product_id'];

        unset($data['product_id']);


        //权限判断
        $product_base_row = $this->productBaseModel->getOne($product_id);
        $store_id =$product_base_row['store_id'];

        $store_row = Store_BaseModel::getInstance()->getOne($store_id);
        $store_is_open = $store_row['store_is_open'];
        
        if (Zero_Api_Controller::getPlantformRole())
        {
            $this->productBaseModel->sql->startTransactionDb();

            $flag = $this->productBaseModel->editState($product_id, $store_is_open, $data['product_state_id'], $data['product_state_remark']);

            if ($flag && $this->productBaseModel->sql->commitDb())
            {
                $data_rs = $this->productBaseModel->getOne($product_id);


                if ($data['product_state_id'] == StateCode::PRODUCT_STATE_ILLEGAL){
                    // 违规下架
                    $message_id = 'illegal-commodity-shelves';
                    $args = array(
                        'des' => $data['product_verify_remark'],
                        'product_id' => $product_id,
                    );
                    //laoma
                    Message_TemplateModel::getInstance()->sendNoticeMsg(0, $store_id, $message_id, $args);
                }

                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $this->productBaseModel->sql->rollBackDb();

                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data_rs, $msg, $status);
    }

    /**
     * 修改商品基础-SPU
     *
     * @access public
     */
    public function save()
    {
        $store_id = Zero_Perm::getStoreId();
        if (!$store_id)
        {
            throw new Exception(__('错误的店铺ID'));
        }

        //根据等级获取商品发布数量限制
        $Store_BaseModel = new Store_BaseModel();
        $store_base = $Store_BaseModel->getOne($store_id);

        if($store_base['goods_source_id'] != 0){
            if(s('product_id') == '' || s('product_id') == 0){
                throw new Exception(__('您无权发布商品'));
            }
        }

        $Base_StoreGradeModel = new Base_StoreGradeModel();
        $store_grade = $Base_StoreGradeModel->getOne($store_base['store_grade_id']);
        $grade_product_limit = $store_grade['store_grade_product_limit'];
        //查询店铺商品数量
        $Product_BaseModel = new Product_BaseModel();
        $product_num = $Product_BaseModel->getNum(array('store_id'=>$store_id));
        if($product_num>=$grade_product_limit){
            // throw new Exception(__('已达到当前等级发布产品数量限制,限制数量：'.$grade_product_limit));
        }
        
        $product_image = "" ;
        $product_image_other = "" ; //商品主图信息
        if(r("pro_imageList")){
            $product_image_other = r("pro_imageList") ;
            $product_image = $product_image_other[0] ;
        }

        $product_video = "" ;
        $product_video_cover = "";
        if(r("product_video")){
            $product_video = implode("",r("product_video")) ; // 视频地址，暂时定义为数据，防止上传多个视频 . 目前是一个视频
            $product_video_cover = implode("",r("product_video_cover")) ;
        }

        // 验证一下数据信息
        
        if(s('store_product_cat_id')){

        }else{
            
            $data = array();
            $msg = "请选择店铺分类" ;
            $status = 250 ;
            return $this->render('default', $data, $msg, $status);

        }



        if(s('product_name')){

        }else{
            
            $data = array();
            $msg = "产品名称不能为空" ;
            $status = 250 ;
            return $this->render('default', $data, $msg, $status);

        }

        if(s('kind_id')){

        }else{
            
            $data = array();
            $msg = "请选择商品类型" ;
            $status = 250 ;
            return $this->render('default', $data, $msg, $status);

        }


        if($product_image){

        }else{
         
            $data = array();
            $msg = "请上传商品主图" ;
            $status = 250 ;
            return $this->render('default', $data, $msg, $status);
          

        }

        $fixfreightfee = s('fixfreightfee');
        if($fixfreightfee >=0){

        }else{
          
          $data = array();
          $msg = "固定运费信息错误" ;
          $status = 250 ;
          return $this->render('default', $data, $msg, $status);
        }


        $is_step_saleprice = s("is_step_saleprice") ;
        if($is_step_saleprice){
        }else{
            $is_step_saleprice  = 0 ;
        }
        $setminnums = r("setminnums") ;
        $setprice = r("setprice") ;
        if($setminnums && is_array($setminnums)){
        }else{
            $setminnums = [] ;
        }
        if($setprice && is_array($setprice)){
        }else{
            $setprice = [] ;
        }
        if($is_step_saleprice == 1){

        }else{
            $setminnums = [] ;
            $setprice = [] ;
        }

        // 是否开启虚拟销量
        $virsaloepn = i('virsaloepn');
        if($virsaloepn >0){
            $virsaloepn = 1 ;
        }else{
            $virsaloepn = 0 ;
        }








        $store_row = Store_BaseModel::getInstance()->getOne($store_id);
        $store_type = $store_row["store_type"] ; // 店铺类型

        $base['product_id'] = s('product_id'); // 产品id

        // 这个时间不用。是有savePoduct里面的时间戳
        // $base['product_id'] || $base['product_add_time'] = time(); // 产品添加时间

        $base['product_name']         = s('product_name'); // 产品名称(in=>2,100)
        $base['product_tips']         = s('product_tips'); // 商品卖点:商品广告词
        $base['store_id']             = $store_id; // 店铺id
        $base['store_name']           = $store_row['store_name']; // 店铺名称
        $base['product_market_price'] = f('product_market_price'); // 市场价
        $base['product_unit_price']   = f('product_unit_price'); // 商品单价
        $base['product_cost_price']   = f('product_cost_price'); // 成本价
        $base['product_image']        = $product_image; // 商品主图
        $base['product_image_other']  = $product_image_other; // 商品主图
        
       
        $base['transport_type']    = i('transport_type');  // 运费方式 1 固定运费 2 运费模板
        if($base['transport_type']  == 1){
           $base['fixfreightfee']    = $fixfreightfee ; // 固定运费的费用信息
           $base['transport_type_id']    = 0 ; // 选择售卖区域:完成售卖区域及运费设置
        }else{
           $base['fixfreightfee']    = 0; // 固定运费的费用信息
           $base['transport_type_id']    = i('transport_type_id'); // 选择售卖区域:完成售卖区域及运费设置
        }



        $base['product_seo_url']      = s('product_seo_url'); // 如果启用跳转页面
        $base['layout_route_id']      = i('layout_route_id'); // 专题布局Id
        $base['unit_id']              = i('unit_id'); // 单位id
        //$base['product_verify_id']      = i('product_verify_id')          ; // 商品审核(LIST):3001-审核通过;3002-审核中;3000-审核未通过
        $base['product_state_id']  = i('product_state_id', StateCode::PRODUCT_STATE_NORMAL); // 商品状态(LIST):1001-正常;1002-下架仓库中;1003-待审核; 1000-违规禁售
       if($base['product_state_id'] == StateCode::PRODUCT_STATE_OFF_THE_SHELF)
       {
          $base['product_sale_time']= s('product_sale_time', date("Y-m-d H:i:s"));


       }else{
          $base['product_sale_time']=date("Y-m-d H:i:s");
       }
      $base['product_type'] = $store_row['store_type'] ? $store_row['store_type']:1001;


        $colorimg = r("colorimg") ;  // 规格图片信息 编辑商品使用
        if($colorimg){
           $base['colorimg'] = r("colorimg") ;
        }else{
           $base['colorimg'] = array() ;
        }
        
        
        // 规格值
        $specitem = array();
        $specitemtxt = r("specitemtxt") ;
        if($specitemtxt){
           $specitem["specitemtxt"] = $specitemtxt ;
        }
        if($colorimg){
          $specitem["colorimg"] = $colorimg ;
        }
        $product_row['specitem'] = $specitem;



        
        $base['buynow']         = s('buynow'); // 立即购买按钮 1001   1002
        if($base['buynow'] == "1001"){
            $base['buynowname']         = "" ; // 自定义立即购买文字
        }else{
          $base['buynowname']         = s('buynowname'); // 自定义立即购买文字
        }
        
        
        $base['province']         = s('province'); // 发货地址的省
        $base['city']         = s('city'); // 发货地址的市
        $base['area']         = s('area'); // 发货地址的区域
        $base['provinceId']         = s('provinceId');
        $base['cityId']         = s('cityId');
        $base['areaId']         = s('areaId');
        $base['proportion_id'] = i('proportion_id');


     



        $base['product_video'] = $product_video;  //商品视频
        $base['product_video_cover'] = $product_video_cover;  //商品视频

        $product_row['product_id'] = $base['product_id'];
        $product_row['base'] = $base;

        $product_id  = $base['product_id'];
        $category_id = i('category_id');

        unset($base['product_id']);

        $product_assist_data = array();

        //product_assist
        if ($assist_option = r('assist_option'))
        {

            $product_row['product_assist'] = array();
            foreach ($assist_option as $assist_id=>$assist_item_id)
            {
                $product_assist_index = array();
                $product_assist_index['product_assist_index_id'] = sprintf('%d-%d', $product_row['product_id'], $assist_id);
                $product_assist_index['product_id'] = $product_row['product_id'];
                $product_assist_index['assist_id'] = $assist_id;
                $product_assist_index['assist_item_id'] = $assist_item_id;

                $product_row['product_assist'][] = $product_assist_index;

                $product_assist_data[] = is_array($assist_item_id) ? implode(',', $assist_item_id) : $assist_item_id;
            }
        }

        
        
        // 产品标签
        // 自定义产品标签
        $product_tags = array();
        $protag = r('pro_tag')  ;
        if($protag){
            // 去掉空格的问题
           $protag = array_filter($protag) ;
           $product_tags = array_values($protag);
        }

        if ($product_id)
        {
            //编辑
            $index['product_name']            = s('product_name')                   ; // 品牌id
            $index['store_category_ids']      = r('store_category_ids')          ; // 店铺分类id(DOT)
            $index['product_tags']           = $product_tags               ; // 商品标签(DOT)
            $index['brand_id']               = i('brand_id')                   ; // 品牌id

            $index['store_category_ids']      = s('store_category_ids')          ; // 店铺分类id(DOT)
            $index['store_product_cat_id']      = i('store_product_cat_id')  ;  // 店铺分类
            $index['kind_id']                = i('kind_id')                    ; // 商品种类:1201-实物;1202-虚拟


            //产品名称:店铺平台先在对用表中检索后通过id检索,检索使用
            $product_name_index = s('product_name');
            if(s('product_tips')){
                $product_name_index  .= s('product_tips') ;
            }
            $words = Zero_Utils_WordSegmentation::segmentWord($product_name_index);
            if(is_array($words))
            {
             $product_name_index = implode(',', array_column($words,"word"));
            }
            $index['product_name_index']     = $product_name_index       ; // 名称索引关键字(DOT)


            $index['store_latitude']     = $store_base['store_latitude']       ;
            $index['store_longitude']     = $store_base['store_longitude']      ;
            $index['store_addressdetails']     = $store_base['store_address']      ;

            $index['is_step_saleprice']     = $is_step_saleprice     ;
			$index['access_user_level_id']           = r('user_level_ids')               ; // 商品分类Id(DOT)




            $product_row['index'] = $index;
        }
        else
        {
            //新增
            $index['product_id']             = s('product_id')                 ; // 产品id:定为SPU编号
            $index['product_name']           = s('product_name')               ; // 产品名称:店铺平台先在对用表中检索后通过id检索,检索使用
            $product_name_index = s('product_name');
            if(s('product_tips')){
                $product_name_index  .= s('product_tips') ;
            }
            $words = Zero_Utils_WordSegmentation::segmentWord($product_name_index);
            if(is_array($words))
            {
             $product_name_index = implode(',', array_column($words,"word"));
            }
            $index['product_name_index']     = $product_name_index         ; // 名称索引关键字(DOT)
            $index['store_id']               = $store_id                   ; // 店铺id
            $index['store_is_open']          = i('store_is_open')              ; // 店铺状态:0-关闭;  1-运营中商品是否可用，需要判断该商品店铺状态 冗余列表检索使用
            $index['store_category_ids']      = s('store_category_ids')             ; // 店铺分类id(DOT)
            $index['store_product_cat_id']      = i('store_product_cat_id')  ;  // 店铺分类
            $index['category_id']            = i('category_id')                ; // 商品分类
            $index['category_ids']           = r('category_ids')               ; // 商品分类Id(DOT)
			$index['access_user_level_id']           = r('user_level_ids')               ; // 商品分类Id(DOT)

            

            $Base_ProductCategoryModel = Base_ProductCategoryModel::getInstance();
            $category_row = $Base_ProductCategoryModel->getOne($category_id);
            $type_id = $category_row['type_id'];

            $index['type_id']                = $type_id                             ; // 类型id:冗余检索
            $index['product_quantity']       = i('product_quantity')           ; // 商品库存:冗余计算
            $index['product_warn_quantity']  = i('product_warn_quantity')      ; // 预警数量
            $index['brand_id']               = i('brand_id')                   ; // 品牌id
            $index['product_service_type_ids'] = s('product_service_type_ids')   ; // 售后服务(DOT)

            //$index['product_state_id']       = i('product_state_id')           ; // 商品状态:1001-正常;1002-下架仓库中;1003-待审核; 1000-违规禁售
            //$index['product_verify_id']      = i('product_verify_id')          ; // 商品审核:3001-审核通过;3002-审核中;3000-审核未通过

            $index['product_is_invoices']    = i('product_is_invoices')        ; // 是否开具增值税发票: 1-是; 0-否
            $index['product_is_return']      = i('product_is_return')          ; // 是否允许退换货: 1-是; 0-否
            $index['product_is_recommend']   = i('product_is_recommend')       ; // 商品推荐:1-是; 0-否
            $index['product_stock_status']   = i('product_stock_status')       ; // 缺货状态:0-有现货;1-预售商品;2-缺货;3-2至3天
            $index['kind_id']                = i('kind_id')                    ; // 商品种类:1201-实物;1202-虚拟
            $index['activity_type_ids']      = s('activity_type_ids')          ; // 参与活动(DOT)
            $index['contract_type_ids']      = s('contract_type_ids')              ; // 消费者保障(DOT):由店铺映射到商品
            $index['product_assist_data']    = $product_assist_data        ; // 辅助属性值列(DOT):assist_item_id每个都不用 , setFilter(tagid, array(2,3,4));是表示含有标签值2,3,4中的任意一个即符合筛选，这里是or关系。 setFilter(‘tagid’, array(2)); setFilter(‘tagid’, array(3)); 形成and关系| msyql where FIND_IN_SET('1', product_assist_data)

            $index['product_unit_price']     = f('product_unit_price')         ; // 商品单价
            $index['product_sale_num']       = i('product_sale_num')           ; // 销售量
            $index['product_favorite_num']   = i('product_favorite_num')       ; // 收藏数量人气
            $index['product_sale_district_ids'] = s('product_sale_district_ids')  ; // 销售区域(DOT): district_id0为不限制查询带入条件
            $index['product_region_district_ids'] = s('product_region_district_ids'); // 所属区域(DOT): 商品所属分站根据省市区街道分割
            $index['product_freight']        = f('product_freight')            ; // 运费:包邮为0，检索使用
            $index['product_evaluation_num']    = i('product_evaluation_num')        ; // 评价次数
            $index['product_tags']           = $product_tags               ; // 商品标签(DOT)
            $index['product_type']           = $base['product_type']           ; // 商品类型
            $index['product_is_behalf_delivery'] = i('product_is_behalf_delivery',0);//支持代发货


            $index['store_latitude']     = $store_base['store_latitude']       ;
            $index['store_longitude']     = $store_base['store_longitude']      ;
            $index['store_addressdetails']     = $store_base['store_address']      ;

            $index['is_step_saleprice']     = $is_step_saleprice     ;


            $product_row['index'] = $index;

        }

        $product_row['index']['product_assist_data']           = $product_assist_data               ;

        /*
        $data['product_id']             = s('product_id')                 ; // 产品id
        $data['product_region_district_ids'] = s('product_region_district_ids'); // 商品所在地(DOT): 商品所属分站根据省市区街道分割
        $data['product_region']         = s('product_region')             ; // 商品所在地-区域-省 市 区
        $data['product_is_lock']        = i('product_is_lock')            ; // 是否锁定(ENUM):0-未锁定; 1-锁定,参加团购的商品不予许修改
        $data['product_verify_remark']  = s('product_verify_remark')      ; // 审核原因
        $data['product_state_remark']   = s('product_state_remark')       ; // 违规原因
        $data['product_edit_time']      = s('product_edit_time')          ; // 编辑时间
        */

        $data['product_id']             = s('product_id')                 ; // 产品id
        $data['product_edit_time']      = get_datetime()          ; // 编辑时间
        $product_row['data'] = $data;

        $detail['product_id']             = s('product_id')                 ; // 产品id-定为SPU编号
        $product_detail = s('product_detail')  ;
        if($product_detail){
            $product_detail = htmlspecialchars_decode($product_detail);
        }
        $detail['product_detail']         =  $product_detail             ; // 商品描述
        $detail['product_param']         = s('product_param')               ; // 规格参数
        $detail['product_service']         = s('product_service')               ; // 售后服务
        $detail['product_meta_title']     = s('product_meta_title')         ; // Meta Tag 标题
        $detail['product_meta_description'] = s('product_meta_description')   ; // Meta Tag 描述
        $detail['product_meta_keyword']   = s('product_meta_keyword')       ; // Meta Tag 关键字
        $detail['product_tags']           = $product_tags                 ; // 商品标签(DOT)

        $product_row['detail'] = $detail;


        $info['product_id']             = s('product_id')                 ; // 产品id
        $info['product_number']         = s('product_number')             ; // SPU商家编码:货号
        $info['product_barcode']        = s('product_barcode')            ; // 商品条形码
        $info['product_model']          = s('product_model')              ; // 商品型号
        $info['product_assist']         = s('product_assist')             ; // 属性(JSON) - 辅助属性及VAL
        $info['product_spec']           = s('product_spec')               ; // 规格(JSON)-规格、规格值、goods_id  规格不需要全选就可以添加对应数据
        $info['unit_length_id']         = i('unit_length_id')             ; // 长度单位
        $info['unit_weight_id']         = i('unit_weight_id')             ; // 重量单位
        $info['product_weight']         = f('product_weight')             ; // 商品重量
        $info['product_cubage']         = s('product_cubage')             ; // 尺寸长 x 宽 x 高(DOT):商品体积
        // $info['product_length']         = i('product_length')             ; //长度
        // $info['product_width']          = i('product_width')              ; //宽度
        // $info['product_height']         = i('product_height')             ; //高度
        $info['product_subtract']       = i('product_subtract')           ; // 扣减库存
        $info['unit_type_id']           = i('unit_type_id')               ; // 计量单位
        $info['tax_class_id']           = i('tax_class_id')               ; // 商品税别:商品税率可以按照商品分类来设置
        $info['product_buy_limit']      = i('product_buy_limit')          ; // 每人限购
        $info['product_user_level_discount'] = i('product_user_level_discount'); // 参加会员等级折扣
        $info['product_shop_card_discount']  = i('product_shop_card_discount') ; // 参加店铺发放的会员卡折扣

        $info['unit_name']             = s('unit_name')                 ; // 计量单位


        $product_row['info'] = $info;



        /*
        $items['item_id']                = s('item_id')                    ; // 商品id-SKU编号
        $items['item_name']              = s('item_name')                  ; // 副标题(DOT):SKU名称
        $items['product_id']             = s('product_id')                 ; // 产品id
        $items['color_id']               = i('color_id')                   ; // 颜色SKU，规格值
        $items['item_is_default']        = i('item_is_default')            ; // 是否为默认展示的商品-列表页展示，必须为item_enable
        $items['item_number']            = s('item_number')                ; // SKU商家编码:SKU商家编码为非必填项，若不填写，系统会自动生成一个SKU商家编码。
        $items['item_barcode']           = s('item_barcode')               ; // 条形码
        $items['item_cost_price']        = f('item_cost_price')            ; // 成本价
        $items['item_unit_price']        = f('item_unit_price')            ; // 商品价格
        $items['item_market_price']      = f('item_market_price')          ; // 市场价
        $items['item_quantity']          = i('item_quantity')              ; // 商品库存
        $items['item_warn_quantity']     = i('item_warn_quantity')         ; // 库存预警值
        $items['item_spec']              = s('item_spec')                  ; // 商品规格序列化 {spec_id:spec_item_id, spec_id:spec_item_id, spec_id:spec_item_id}
        $items['item_enable']            = i('item_enable')                ; // 是否启用:0-下架;1-下架
        $items['item_is_change']         = i('item_is_change')             ; // 被改动(BOOL):0-未改动;1-已改动分销使用
        */


        $items = s('items', '{}') ;
        if($items){
            $items = htmlspecialchars_decode($items);
        }
        $product_row['items'] = decode_json($items);

        $imagelist = s('image', '{}');
        if($imagelist){
            $imagelist = htmlspecialchars_decode($imagelist);
        }
        $product_row['image'] = decode_json( $imagelist);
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

        $sales_virtual_nums_all = 0 ;
        foreach ($product_row['items'] as $id=>$item)
        {
            
            // 验证一下价格信息
            if($item["item_unit_price"] >=0){

            }else{
              throw new Exception(__('请设置价格'));
              return false ;

            }
            if($item["item_market_price"] >=0){


            }else{
              throw new Exception(__('请设置价格'));
              return false ;
            }


            // 校验一下数据信息
            if($store_type == StateCode::PRODUCT_TYPE_SUPPLIER){
                
                if($item["item_min_retail_price"] >0){
                    
                }else{
                    throw new Exception(__('请设置最低零售价'));
                    return false ;
                }
                if($item["item_max_retail_price"] >0){

                }else{
                    throw new Exception(__('请设置最高零售价'));
                    return false ;
                }
                if($item["item_min_retail_price"]<=$item["item_max_retail_price"]){

                }else{
                    throw new Exception(__('请设置最高零售价 大于等于 最低零售价'));
                    return false ;
                }
            }

            if($virsaloepn == 1){
                // 虚拟销量
                if($item["sales_virtual_nums"] >=0){
                }else{
                    $item["sales_virtual_nums"] = 0;
                }
                $product_row['items'][$id]["sales_virtual_nums"] =  $item["sales_virtual_nums"] ;
                $sales_virtual_nums_all += $item["sales_virtual_nums"] ;
            }else{
                unset($product_row['items'][$id]["sales_virtual_nums"]) ;
            }
            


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

        if($virsaloepn == 1){
            // 虚拟商品销量
            $product_row['info']["sales_virtual_nums"] =  $sales_virtual_nums_all ;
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
        
        /*
        $product_row['base'] = $base;
        $product_row['data'] = $data;
        $product_row['info'] = $info;
        $product_row['index'] = $index;
        $product_row['detail'] = $detail;
        $product_row['items'] = $items;
        $product_row['image'] = $image;
        */

        $kind_id = i('kind_id');

        //修改， 根据商品获取
        if (!$kind_id)
        {
            $product_index_row = Product_IndexModel::getInstance()->getOne($product_id);
            $kind_id = $product_index_row['kind_id'];
        }

        //服务类商品判断
        $virtual = array();
        $product_row['virtual'] = array();

        if ($kind_id == StateCode::PRODUCT_KIND_FUWU)
        {
            $virtual['product_valid_period']     = i('product_valid_period', 1001)          ; //
            $virtual['product_validity_end']     = s('product_validity_end')               ; //
            $virtual['product_service_date_flag']       = i('product_service_date_flag')               ; //
            $virtual['product_service_contactor_flag']       = i('product_service_contactor_flag')               ; //

            if ($product_id)
            {
            }
            else
            {
                $virtual['product_valid_type']       = i('product_valid_type')               ; //
                $virtual['product_valid_refund_flag']       = i('product_valid_refund_flag')               ; //
            }

            $product_row['virtual'] = $virtual;
        }

        // 阶梯价格数据信息
        $product_row['setminnums'] = $setminnums ;
        $product_row['setprice'] = $setprice ;



        //权限判断
        $flag = false;

        if ($store_id)
        {

            $temp_row = $this->productBaseModel->getOne($product_id);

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
            $this->productBaseModel->sql->startTransactionDb();
            $flag = $this->productBaseModel->saveProduct($product_row);


            if ($flag && $this->productBaseModel->sql->commitDb())
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $this->productBaseModel->sql->rollBackDb();

                $msg = __('操作失败');
                $status = 250;
            }

        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data_rs = $product_row['base'];
        $data_rs['product_id'] = $flag;
        $this->render('default', $data_rs, $msg, $status);
    }

    /* 废弃， 不使用。*/
    public function enable($render = false)
    {
        $this->model = $this->productBaseModel;
        $product_id = s('product_id');

        //权限判断
        $store_id = Zero_Perm::getStoreId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $this->model->get($product_id), 'store_id'))
        {
            //权限判断
            $this->model->sql->startTransactionDb();

            $flag = parent::enable(true);

            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('数据失败!'));
            }

            $data[s('enable_name')]        = s(s('enable_name'));

            $product_id = i($this->model->_tablePrimaryKey);

            $flag = $this->productIndexModel->edit($product_id, $data);

            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('数据失败!'));
            }

            //
            if ($flag && $this->model->sql->commitDb())
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $this->model->sql->rollBackDb();

                $msg = __('操作失败');
                $status = 250;
            }
        }

        $this->render('default', array(), $msg, $status);
    }

    public function warehouse(){
        $store_id = Zero_Perm::getStoreId();
        $column_row = array();
        $column_row['store_id']         = $store_id;
        $column_row['warehouse_enable'] = 1;
        $data = Store_WarehouseModel::getInstance()->find($column_row);
        $this->render('default', $data);
    }

    public function import(){

        $store_id = Zero_Perm::getStoreId();

        $page = i('page', 1);
        $rows = i('rows', 500);
        $sort = grid_sort();


        $cond_row = array();

        if (-1 != request_int('product_state_id', -1))
        {
            $cond_row['product_state_id'] = request_int('product_state_id');
        }

        if (-1 != request_int('product_verify_id', -1))
        {
            $cond_row['product_verify_id'] = request_int('product_verify_id');
        }

        if ($product_name = trim(request_string('product_name', s('search_key'))))
        {
            $cond_row['product_name:LIKE'] =  '%' . $product_name . '%';
        }

        if( $store_name = trim(request_string('product_name')) ){
            $store = Store_BaseModel::getInstance()->find(['store_name:LIKE'=>'%' . $store_name . '%']);
            $cond_row['store_id'] = array_column($store,'store_id');
        }


        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();
            $cond_row['store_id'] = $store_id;
        }
        else
        {
            if (request_string('store_id'))
            {
                $cond_row['store_id'] =  request_int('store_id');
            }
        }


        $data = $this->productIndexModel->listKey($cond_row, $sort, $page, $rows);

        if ($data['items'])
        {
            //$data['items'] = array_values($this->productBaseModel->getProduct(array_column_unique($data['items'], 'product_id')));
            $data['items'] = array_values($this->productBaseModel->getProduct($data['items']));
        }

        $con                      = $data['items'];
        if( $con ){
            foreach ( $con as $key => $val ) {
                $con[$key]['product_state_id']  = StateCode::getText( $val['product_state_id'] );
                $con[$key]['product_verify_id'] = StateCode::getText( $val['product_verify_id'] );

            }
        }

        $tit                      = array(
            "序号",
            "商品SPU",
            "商品名称",
            "店铺名称",
            "商品单价",
            "商品主图",
            "商品审核",
            "商品状态",
            "上架时间"
        );
        $key                      = array(
            "product_id",
            "product_name",
            "store_name",
            "product_unit_price",
            "product_image",
            "product_verify_id",
            "product_state_id",
            "product_sale_time",
        );

        $this->excel("商品导出", $tit, $con, $key);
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

    // 设置产品的一些信息
    
    /**
     * 修改
     *
     * @access public
     */
    public function set()
    {
        $product_id             =  i('product_id')     ; // 产品id
        $product_sort       = i('product_sort')   ;

        if($product_id){
        }else{

          $data = array();
          $msg = "产品的ID不能为空";
          $status = 250;

          return $this->render('default', $data, $msg, $status);
        }

        if($product_sort >=0 && $product_sort <=20){
        }else{

          $data = array();
          $msg = "排序范围0-20之间";
          $status = 250;

          return $this->render('default', $data, $msg, $status);
        }
        
        $data = array();
        $data["product_id"] = $product_id ;
        

        //权限判断
        $product_base_row = $this->productBaseModel->getOne($product_id);
       
        if(Zero_Api_Controller::getPlantformRole())
        {   

            $flag = true ;
            $this->productBaseModel->sql->startTransactionDb();
            

            $fieldRow = array();
            $fieldRow["product_sort"] = $product_sort ;
            
            
            $w = array();
            $w["product_sort"] = $product_sort ; 
            $list = $this->productBaseModel -> find($w);
            if($list){
                $product_ids = array_column($list,"product_id") ;
                $field = array();
                $field["product_sort"] = 0 ; // 初始化
                $flag1 = $this->productBaseModel ->edit($product_ids, $field);
                // $flag = $flag && $flag1 ;
                $flag5 = $this->productIndexModel->edit($product_ids, $field);
            }

            // sort  按照时间 倒序
            //  当前的元素的这个值是当前的时间戳 time()
            //  他前面的元素的时间都要重新编辑比它的时间大
            // 查询前几位产品
        
            $sortTime = time();
            $num = $product_sort - 1 ; // 1减去1
            if($num > 0){
                    $column_row = array();
                    $column_row["product_id:!="] = $product_id ; // 排除在更新的记录信息
                    $sort = array();
                    $sort["sort"] = "DESC" ;
                    $page = 1 ;
                    $rows = $num ;
                    $listProductInfo = $this->productBaseModel->lists($column_row, $sort, $page, $rows);
                    $listProduct = $listProductInfo["items"] ;
                    // 倒序
                    krsort($listProduct);
                   
                    /******
                   $data = array();
                   $data["listProduct"] =  $listProduct ;
                   $msg = json_encode($data,true);
                   $status = 250 ;
                   return  $this->render('default', $data, $msg, $status);
                   ******/

                    $sort = $sortTime  ;
                    $lastNum = $product_sort ; // 2
                    foreach($listProduct as $k=>$v){
                        $filed = array();
                        $filed["sort"] = $sort + 1 ;
                        $filed["product_sort"] =  $lastNum  - 1 ;
                        $flag2 = $this->productBaseModel ->edit($v["product_id"], $filed);
                        $flag = $flag && $flag2 ;
                        $flag5 = $this->productIndexModel->edit($v["product_id"], $filed);

                        $flag = $flag && $flag5 ;

                        $sort = $filed["sort"]  ;
                        $lastNum = $filed["product_sort"] ;
                    }


                   
            }
                   
                   /******

                   $data = array();
                   $data["listProduct"] = $flag  ;
                   $msg = "失败aaa:".$flag;
                   $status = 250 ;
                   return  $this->render('default', $data, $msg, $status);
                   *****/
            
            if($product_sort >0){
                // 如果大于0 才进行排序
                $fieldRow["product_sort"] = $product_sort ;
                $fieldRow["sort"] =  $sortTime ;
            }else{
                
                // 如果设置小于定于 0 说明就不参与排序，则初始化成 0 
                $fieldRow["sort"] =  0 ;
                $fieldRow["product_sort"] = 0 ;
            }
           

            $flag3 = $this->productBaseModel ->edit($product_id, $fieldRow);
            $flag = $flag && $flag3 ;

            $flag5 = $this->productIndexModel->edit($product_id, $fieldRow);
            $flag = $flag && $flag5 ;

            
            // 重新排序一线数据信息
            

             // 先把有这个编号的设置的清零
         




            if($product_sort == 0){
               $flag = true ;  // 底层有有bug 默认修改成 0
            }

            if ($flag && $this->productBaseModel->sql->commitDb())
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $this->productBaseModel->sql->rollBackDb();

                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data, $msg, $status);
    }



    /**
     * 搜索商品 SPU
     * 添加活动商品，使用的方法
     * @return [type] [description]
     */
    public function listsSpu()
    {
        $store_id = Zero_Perm::getStoreId();

        $page = i('page', 1);
        $rows = i('rows', 8);
        $sort = ["product_id"=>"DESC"];

    
        $cond_row = array();
        if (request_int('product_id'))
        {
            $cond_row['product_id'] = request_int(' product_id');
        }
        if ($product_name = trim(request_string('product_name', s('search_key'))))
        {
            $cond_row['product_name:LIKE'] =  '%' . $product_name . '%';
        }

        if(request_int('category_id')){
            $cond_row['category_id'] = request_int('category_id');
        }
        

        //权限判断
        if( Zero_Api_Controller::getPlantformRole() ){
            if (request_string('store_id'))
            {
                $cond_row['store_id'] =  request_int('store_id');
            }
        } else if( Zero_Perm::getStoreId() ){
            $store_id = Zero_Perm::getStoreId();
            $cond_row['store_id'] = $store_id;

        } else if( Zero_Perm::getSubsiteId()){

            $store_id = Zero_Perm::getSubsiteStore();
            $cond_row['store_id'] = $store_id;
        }
        
        $cond_row['kind_id'] = StateCode::PRODUCT_KIND_ENTITY ;
        $cond_row['product_state_id'] = StateCode::PRODUCT_STATE_NORMAL ;

        // $cond_row['product_quantity:>'] = 0 ; // 库存
        

        $data = $this->productIndexModel->getLists($cond_row, $sort, $page, $rows);
        if ($data['items'])
        {
            $data['items'] = array_values($this->productBaseModel->getProductInfo(array_column_unique($data['items'], 'product_id')));
            //$data['items'] = array_values($this->productBaseModel->getProduct($data['items']));
        }
        
        // 加查一下数据信息
        // 查询出活动商品表的数据信息
        
        $activity_type_list = $this ->activity_type_list ;
        
 
        
        $Store_ActivityBaseModel = new Store_ActivityBaseModel();
        $Store_ActivityProductModel = new Store_ActivityProductModel();
        $Store_ActivityItemModel = new Store_ActivityItemModel();

        // 根据时间，结束时间就结束了，其他的商品也可以参与其中
        $curtime = date("Y-m-d H:i:s");
        $where = array();
        $where["store_id"] = $store_id;
        $where["activity_endtime:>="] = $curtime;
        $activityBase = $Store_ActivityBaseModel  -> find($where);
        $activityBase_ids = array_column($activityBase,"activity_id") ;

        $where = array();
        $where["activity_id:IN"] =  $activityBase_ids ;
        $where["activity_product_verify:NOT IN"] =  array(2);
        $activityprolist = $Store_ActivityProductModel  -> find($where);
        $product_id_ids = array_column($activityprolist,"product_id") ;

        $where = array();
        $where["store_id"] = $store_id;
        $where["activity_id:IN"] = $activityBase_ids;
        $where["activity_item_verify:NOT IN"] = array(2);
      
        $activityProItem = $Store_ActivityItemModel  -> find($where);

        foreach($activityProItem as $k=>$v){
            $product_id = $v["product_id"];
            if($v["activity_type_id"] == StateCode::ACTIVITY_TYPE_CUTPRICE ||  $v["activity_type_id"] == StateCode::ACTIVITY_TYPE_BARGAIN ||  $v["activity_type_id"] == StateCode::ACTIVITY_TYPE_POINT_SHOPPING ||  $v["activity_type_id"] == StateCode::ACTIVITY_TYPE_REDUCTION ||  $v["activity_type_id"] == StateCode::ACTIVITY_TYPE_GIFT ){
               // 如果是砍价类型的 ,不用审核通过
               continue;
            }elseif(in_array($product_id,$product_id_ids)){
                continue;
            }else{
                unset($activityProItem[$k]);
            }
        }


        // 参加活动的产品id
        $product_ids = array_column($activityProItem,"product_id") ;
        $activity_item_ids = array_column($activityProItem,"activity_item_id") ;
        
        // 商品的活动的那个信息
        $activityPro = array();
        foreach($activityProItem as $k=>$v){
            $product_id = $v["product_id"] ;
            if(isset($activityPro[$product_id])){
                  continue ;
            }
            $activityPro[$product_id] = $v ;
        }
        foreach ($data['items'] as $key => $value) {
            $product_id = $value["product_id"] ;
            $data['items'][$key]["activity_type_title"] = "" ; // 活动类型名称
            $data['items'][$key]["activity_has"] = "1" ; // 1-没有  2-参与了活动 
            $data['items'][$key]["activity_type_id"] = 0 ;
            $data['items'][$key]["activity_id"] = 0 ;

            if(!in_array($product_id, $product_ids)){
                // 更新一下数据信息
                // 不在有效活动的商品都跟新一下商品的活动信息
                $column_row = array();
                $column_row["activity_type_id"] = 0 ;
                $column_row["activity_type_ids"] = "" ;
                $this->productIndexModel -> edit($product_id,$column_row)  ;
                $data['items'][$key]["activity_type_id"] = 0 ;
                $data['items'][$key]["activity_type_ids"] = "" ;
            }
            
            // 如果这个商品在参与活动则
            // 获取参与的活动信息
            if(isset($activityPro[$product_id])){
                $activity_id = $activityPro[$product_id]["activity_id"] ;
                $activity_type_id = $activityPro[$product_id]["activity_type_id"] ;
                if(isset($activity_type_list[$activity_type_id])){
                   $data['items'][$key]["activity_type_title"] = $activity_type_list[$activity_type_id] ;
                }
                $data['items'][$key]["activity_has"] = "2" ;
                $data['items'][$key]["activity_type_id"] = $activity_type_id ;
                $data['items'][$key]["activity_id"] = $activity_id ;
            }
        }
        foreach ($data['items'] as $key=>$val )
        {
            foreach ($val['items'] as $k=>$v )
            {
                $data['items'][$key]['items'][$k]['product_name']=$val['product_name'];
            }
        }
        $this->render('default', $data);
    }

    /*
     * 产品Sku启用 禁用
     */
    public function editItemEnable(){

        $item_id = s("item_id");
        $is_enable = s("is_enable");
        $store_id = Zero_Perm::getStoreId();
        if($item_id >0){

        }else{
            $data = [] ;
            $msg = "skuid有误";
            $status = 250 ;
            $this->render('default', $data, $msg ,$status);
            return false ;
        }
        $enable = [1001,1002];
        if(in_array($is_enable,$enable)){

        }else{
            $data = [] ;
            $msg = "状态有误";
            $status = 250 ;
            $this->render('default', $data, $msg ,$status);
            return false ;
        }

        $Product_ItemModel = new Product_ItemModel();
        $productBaseModel = new Product_BaseModel();

        $where = [];
        $where["item_id"] = $item_id ;
        $itemInfo = $Product_ItemModel ->findOne($where);
        if($itemInfo){

        }else{
            $data = [] ;
            $msg = "商品不存在";
            $status = 250 ;
            $this->render('default', $data, $msg ,$status);
            return false ;
        }

        $item_enable_old = $itemInfo["item_enable"];
        if($item_enable_old == 1000){
            $data = [] ;
            $msg = "违规仅售，不可编辑";
            $status = 250 ;
            $this->render('default', $data, $msg ,$status);
            return false ;
        }

        $fieldrow = [];
        $fieldrow["item_enable"] = $is_enable ;
        $Product_ItemModel ->edit($item_id, $fieldrow);

        $data = [] ;
        $msg = "更新成功";
        $status = 200 ;
        $this->render('default', $data, $msg ,$status);
        return true ;

    }

    public function getProductRank(){
        $date = s('date');
        if($date=='today'){
            $time = get_date();
        }

        if($date=='week'){
            $time = get_date(strtotime('-1 week'));
        }

        if($date=='month'){
            $time = date('Y-m-01 H:i:s');
        }
        //商品排名
        $Order_ItemModel = new Order_ItemModel();
        $sql = 'SELECT *,SUM(order_item_quantity) as order_item_nums from shop_order_item WHERE order_item_time >= "'.$time.' AND order_item_time < '.get_date(strtotime('+1 days')).' AND store_id = ('. $store_id .')" ORDER BY order_item_nums DESC LIMIT 0 ,5';
        $rows = $Order_ItemModel->sql->getAll($sql);

        $Base_ProductCategoryModel = new Base_ProductCategoryModel();
        foreach ($rows as $key => $value) {
            $category = $Base_ProductCategoryModel->getOne($value['category_id']);
            $rows[$key]['category_name'] = $category['category_name'];
        }
        $data = $rows;

        $this->render('default', $data);
    }


    public function admin_lists()
    {
        $page = i('page', 1);
        $rows = i('rows', 50);
        $sort = ["product_admin_id"=>"DESC"];


        $cond_row = array();

        if (request_int('category_id'))
        {
            $category_id_row = Base_ProductCategoryModel::getInstance()->getCategoryIdByParentId(request_int('category_id'));
            array_push($category_id_row,request_int('category_id'));

            $cond_row['category_id'] = $category_id_row;
        }
        if ($product_name = s('product_name'))
        {
            $cond_row['product_name:LIKE'] = '%'.$product_name.'%';
        }
        if ($product_admin_id = i('product_admin_id'))
        {
            $cond_row['product_admin_id'] = $product_admin_id;
        }
         //筛选经营类目
        if($store_id = Zero_Perm::getStoreId()){
            $store = Store_BaseModel::getInstance()->getOne(Zero_Perm::getStoreId());
            if (!$store['store_is_selfsupport']) {
                $where_row = array();
                $Store_BusinessCategoryModel = new Store_BusinessCategoryModel();
                $where_row['store_id'] = $store_id;
                $where_row['store_business_category_state_id'] = 1020;
                $category_row = $Store_BusinessCategoryModel->find($where_row);
                $category_ids = array_column($category_row,'category_id');
                $cond_row['category_id'] = $category_ids;
            }
        }

        $data = Product_AdminBaseModel::getInstance()->getLists($cond_row, $sort, $page, $rows);
        //判断店铺是否已申请售卖
       
        $store_id = Zero_Perm::getStoreId();
           if($data['items']){
            foreach ($data['items'] as $key => $value) {

                $category_row = Base_ProductCategoryModel::getInstance()->getOne($value['category_id']);
                $category_name = $category_row['category_name'];
                if($category_row['category_parent_id']){
                    $category_row_parent = Base_ProductCategoryModel::getInstance()->getOne($category_row['category_parent_id']);
                    $category_name .= '>'.$category_row_parent['category_name'];
                }
                if($category_row_parent['category_parent_id']){
                    $category_row_parent_parent = Base_ProductCategoryModel::getInstance()->getOne($category_row_parent['category_parent_id']);
                    $category_name .= '>'.$category_row_parent_parent['category_name'];
                }
                
                $data['items'][$key]['category_name'] = $category_name;
                if (!Zero_Api_Controller::getPlantformRole())
                {
                    $is_apply = Product_BaseModel::getInstance()->findOne(array('product_admin_id'=>$value['product_admin_id'],'store_id'=>$store_id));
                   
                    $data['items'][$key]['have_apply'] = $is_apply? 1:0;

                    if($is_apply){
                        if($is_apply['product_update_time']<$value['product_update_time']){
                            $data['items'][$key]['is_update'] = 1;
                        }else{
                            $data['items'][$key]['is_update'] = 0;
                        }
                    }
                }
            }
           }
        
        
        $this->render('default',$data);
    }

    public function removeAdminProduct(){
        $id = i('id');
        $flag = Product_AdminBaseModel::getInstance()->remove($id);
        $item_row = Product_AdminItemModel::getInstance()->find(array('product_admin_id'=>$id));
        $item_ids = array_column($item_row, 'item_admin_id');
        $flag = Product_AdminItemModel::getInstance()->remove($item_ids);
        if($flag){
            $status = 200;
            $msg = '删除成功';
        }else{
            $status = 250;
            $msg = '删除失败';
        }
        $this->render('default',array(),$msg,$status);
    }

    /**
     * 申请售卖列表
     */
    public function admin_applyLists()
    {
        $page = i('page', 1);
        $rows = i('rows', 50);
        $sort = ["apply_id"=>"DESC"];


        $cond_row = array();

        if ($store_name = s('store_name'))
        {
            $cond_row['store_name'] = $store_name;
        }

        if ($product_name = s('product_name'))
        {
            $cond_row['product_name'] = $product_name;
        }
        if ($product_admin_id = i('product_admin_id'))
        {
            $cond_row['product_admin_id'] = $product_admin_id;
        }
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $column_row['user_id'] =   Zero_Perm::getUserId();
        }
        $data = Product_AdminApplyModel::getInstance()->getLists($cond_row, $sort, $page, $rows);
        if($data['items']){
            foreach ($data['items'] as $key => $value) {
                $product_admin = Product_AdminBaseModel::getInstance()->getOne($value['product_admin_id']);
                $data['items'][$key]['product_image'] = $product_admin['product_image'];
                $data['items'][$key]['product_market_price'] = $product_admin['product_market_price'];
            }
        }    
        $this->render('default',$data);
    }

    /**
     * 商品库--加入店铺
     */
    public function addApplyProduct()
    {
        $store_id =   Zero_Perm::getStoreId();
        $product_admin_id = i('product_admin_id');
        //根据等级获取商品发布数量限制
        $Store_BaseModel = new Store_BaseModel();
        $store_base = $Store_BaseModel->getOne($store_id);
        $Base_StoreGradeModel = new Base_StoreGradeModel();
        $store_grade = $Base_StoreGradeModel->getOne($store_base['store_grade_id']);
        $grade_product_limit = $store_grade['store_grade_product_limit'];
        //查询店铺商品数量
        $Product_BaseModel = new Product_BaseModel();
        $product_num = $Product_BaseModel->getNum(array('store_id'=>$store_id));
        if($product_num>=$grade_product_limit){
             //throw new Exception(__('已达到当前等级发布产品数量限制'));
        }
        
        $this->productBaseModel->sql->startTransactionDb(); 
        $flag = Product_AdminBaseModel::getInstance()->synAdminProduct($product_admin_id,$store_id);

        if ($flag && $this->productBaseModel->sql->commitDb()){
            $msg = __('加入成功');
            $status = 200;
        }else{
            $this->productBaseModel->sql->rollBackDb();
            $msg = __('加入失败');
            $status = 250;
        }
        $this->render('default',array(),$msg,$status);
    }

     /**
     * 商品库--更新到店铺
     */
    public function addEditProduct()
    {
        $store_id =   Zero_Perm::getStoreId();
        $product_admin_id = i('product_admin_id');
        $this->productBaseModel->sql->startTransactionDb(); 
        $flag = Product_AdminBaseModel::getInstance()->synAdminProductEdit($product_admin_id,$store_id);
    
        if ($flag && $this->productBaseModel->sql->commitDb()){
            $msg = __('更新成功');
            $status = 200;
        }else{
            $this->productBaseModel->sql->rollBackDb();
            $msg = __('更新失败');
            $status = 250;
        }
        $this->render('default',array(),$msg,$status);
    }

    public function admin_info()
    {
        $data = array();
        $store_id = Zero_Perm::getStoreId();

        //所属分类
        $category_id             = i('category_id', 0)                 ; // 产品分类
        $product_admin_id             = i('product_admin_id')                 ; // 产品id

        //是否编辑
        if ($product_admin_id)
        {
            //权限判断
            

            $rows = Product_AdminBaseModel::getInstance()->getProductInfo($product_admin_id);
           
            if ($rows)
            {
                $data['product_admin_id'] = $product_admin_id;
                $data['product'] = $rows;

                $category_id = $rows[$product_admin_id]['category_id'];
            }
            

            $store_id = 0;
            $brand_id = $rows[$product_admin_id]['brand_id'];
        }
        else
        {
        }



        if ($category_id)
        {
            //根据分类获得商品规格及值
            $Base_ProductCategoryModel = Base_ProductCategoryModel::getInstance();
            $data['spec' ]= array_values($Base_ProductCategoryModel->getSepcByCategoryIdAdmin($category_id, $store_id));


            // 产品的规格图片
            // 每个产品对应的规格图片不一样
            if(isset($data['product'][$product_admin_id]) && isset($data['product'][$product_admin_id]['colorimg'])){
             
             $colorimg = $data['product'][$product_admin_id]['colorimg'] ;
             foreach($data['spec'] as $k=>$v){
                $spec_id = $v["spec_id"] ;
                foreach($v["item"] as $key=>$val){
                    $spec_item_id = $val["spec_item_id"] ;
                    $colorimgItem = isset($colorimg[$spec_id][$spec_item_id]) ? $colorimg[$spec_id][$spec_item_id] : "" ;
                    $data["spec"][$k]["item"][$key]["specimg"] = $colorimgItem  ; // 规格图片链接地址
                }
             }

            }




            //选中的规格规格及规格值
            $spec_row_checked = array();
            $spec_item_row_checked = array();

            //
            //构造item-spec-item-uniqid
            $spec_item_uniqid_row = array();


            //辅助属性
            $data['assist'] = $Base_ProductCategoryModel->getAssistByCategoryId($category_id, $store_id);


           //  return  $this->render('default', $data);


            if (isset($data['assist']))
            {
                foreach ($data['assist'] as $assist_id_tmp=>$assist_tmp)
                {
                    foreach ($data['assist'][$assist_id_tmp]['item'] as $assist_item_id=>$datum)
                    {
                        if (!in_array($data['assist'][$assist_id_tmp]['assist_format'], array('select','checkbox','radio')))
                        {
                        }

                        $data['assist'][$assist_id_tmp]['item'][$assist_item_id]['selected'] = false;
                        $data['assist'][$assist_id_tmp]['item'][$assist_item_id]['option_value'] = "";

                        
                    }
                }
            }

            $data['assist'] = array_values($data['assist']);
        }

        if ($category_id)
        {
            $data['brand'] = array();

            //读取品牌 brand_id
            $category_row = $Base_ProductCategoryModel->getOne($category_id);

            if ($category_row)
            {
                $type_id = $category_row['type_id'];

                $base_product_type_row = Base_ProductTypeModel::getInstance()->getOne($type_id);

                if ($type_brand_ids = $base_product_type_row['type_brand_ids'])
                {
                    $data['brand'] = Base_ProductBrandModel::getInstance()->get($type_brand_ids);

                    foreach ($data['brand'] as $bid=>$brand)
                    {
                        if ($bid == $brand_id)
                        {
                            $data['brand'][$bid]['selected'] = 1;
                        }
                    }

                }
            }
        }

        //选中的规格
        $spec_row_checked = array_unique($spec_row_checked);

        //选中的规格值
        $spec_item_row_checked = array_unique($spec_item_row_checked);

        if (isset($data['product_admin_id']) && isset($data['product'][$data['product_admin_id']]))
        {
            $product_sepc = $data['product'][$product_admin_id]['product_spec'];

            $spec_row_checked = array_column($product_sepc, 'id');

            $item_spec_rows = array_column($product_sepc, 'item');

            foreach ($item_spec_rows as $item_spec_row)
            {
                $spec_item_row_checked = array_merge($spec_item_row_checked, array_column($item_spec_row, 'id'));
            }

            foreach (@$data['product'][$product_admin_id]['items'] as $item_row)
            {
                
                // $item_spec = json_decode($item_row['item_spec'],true) ;
                $item_spec_id_row = array_column(array_column($item_row['item_spec'], 'item'), 'id');
            
                if( $item_spec_id_row ){
                    sort($item_spec_id_row);

                    $spec_item_uniqid = implode('-', $item_spec_id_row);
                } else {
                    $spec_item_uniqid = 0;
                }


                $spec_item_uniqid_row[$spec_item_uniqid] = $item_row;
            }
        }

        $data['category_id'] = $category_id;
        $data['spec_row_checked'] = $spec_row_checked;
        $data['spec_item_row_checked'] = $spec_item_row_checked;



        $data['spec_item_uniqid_row'] = $spec_item_uniqid_row;
        $this->render('default', $data);
    } 

    public function editPrice(){
        $item_id_row = r('item_id');
        $item_market_price_row = r('item_market_price');
        $item_unit_price_row = r('item_unit_price');
        // $item_min_retail_price_row = r('item_min_retail_price');
        // $item_max_retail_price_row = r('item_max_retail_price');
        $item_quantity_row = r('item_quantity');
        $item_warn_quantity_row = r('item_warn_quantity');
        $product_id_row = r('product_id');
        $Product_ItemModel = new Product_ItemModel();
        $Product_IndexModel = new Product_IndexModel();
        $Product_BaseModel = new Product_BaseModel();
        
        foreach ($item_id_row as $key => $value) {
            $edit_row = array();
            $edit_row['item_market_price'] = $item_market_price_row[$value];
            $edit_row['item_unit_price'] = $item_unit_price_row[$value];
            // $edit_row['item_min_retail_price'] = $item_min_retail_price_row[$value];
            // $edit_row['item_max_retail_price'] = $item_max_retail_price_row[$value];
            $edit_row['item_quantity'] = $item_quantity_row[$value];
            $edit_row['item_warn_quantity'] = $item_warn_quantity_row[$value];
            if($edit_row['item_unit_price']>$edit_row['item_market_price']){
                throw new Exception(__('零售价不能大于市场价'));
                break;
            }
            if($edit_row['item_warn_quantity']>$edit_row['item_quantity']){
                throw new Exception(__('库存预警值不能大于库存'));
                break;
            }
            $flag = $Product_ItemModel->edit($value,$edit_row);
        }

        foreach ($product_id_row as $key => $value) {
            $edit_row = array();
            $product_item = $Product_ItemModel->find(array('product_id'=>$value));
            $edit_row['product_unit_price'] = min(array_column($product_item, 'item_unit_price'));
            $edit_row['product_market_price'] = max(max(array_column($product_item, 'item_market_price')), max(array_column($product_item, 'item_unit_price')));
            $Product_BaseModel->edit($value,$edit_row);

            $index_row = array();
            $index_row['product_unit_price'] = $edit_row['product_unit_price'];
            $Product_IndexModel->edit($value,$index_row);

        }
        $this->render('default', array());
    }

    /**
     * 图片导入
     */

    public function saveImgProduct()
    {
        $pro_imageList = r('pro_imageList');
        $pro_imageName = r('pro_imageName');
        $pro_price = r('pro_price');
        $pro_quantity = r('pro_quantity');
        $category_id = i('category_id');
        $category_ids = Base_ProductCategoryModel::getInstance()->getRelativeCategory($category_id);

        $store_id = Zero_Perm::getStoreId();
        if($store_id >0){

        }else{
            $status = 250;
            $msg = '店铺ID不存在';
            $data = [] ;
            return $this->render('default',$data,$msg,$status);
        }
        if($category_ids){

        }else{
            $status = 250;
            $msg = '请选选择商品分类';
            $data = [] ;
            return $this->render('default',$data,$msg,$status);
        }
        $product_list = array();

        foreach ($pro_imageList as $key => $value) {
            $product_list[$key]['product_image'] =$value;
            $product_list[$key]['product_name'] = $pro_imageName[$key];
            $product_list[$key]['product_unit_price'] = $pro_price[$key];
            $product_list[$key]['product_quantity'] = $pro_quantity[$key];
            $product_list[$key]['store_id'] = $store_id;
            $product_list[$key]['category_id'] = $category_id;
            $product_list[$key]['category_ids'] = implode(',',$category_ids);

        }

        if($product_list){

        }else{
            $status = 250;
            $msg = '请上资料';
            $data = [] ;
            return $this->render('default',$data,$msg,$status);
        }

        $arr = array();
        $new_arr = array_chunk($product_list,5);
        foreach ($new_arr as $key => $value) {
            $arr[$key]['items'] = $value;
        }

        foreach ($arr as $key => $value) {
            $flag[] = Product_BaseModel::getInstance()->saveImgProduct($value);
        }



        if(is_ok($flag)){
            $status = 200;
            $msg = '导入成功';
        }else{
            $status = 250;
            $msg = '导入失败';
        }
        $this->render('default',$arr,$msg,$status);
    }


}
