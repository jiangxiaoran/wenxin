<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 店铺基础信息控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-05-12, Javi
 * @request int $store_id 店铺id
 * @request int $user_id 用户id
 * @request string $store_name 店铺名称
 * @request int $store_grade_id 店铺等级
 * @request string $store_logo 店铺logoedit
 * @request string $store_domain 二级域名
 * @request string $store_latitude 纬度
 * @request string $store_longitude 经度
 * @request int $store_is_selfsupport 是否自营(BOOL):1-自营;0-非自营
 * @request int $store_type 店铺类型: 1-卖家店铺; 2-供应商店铺
 * @request int $store_is_open 店铺状态:0-关闭;  1-运营中, 商品是否可用，需要判断该商品店铺状态
 * @request int $store_parent_id 上级店铺id:创建店铺决定，所属分销商-不可更改！ 佣金公平性考虑
 * @request int $store_category_id 店铺分类id
 * @request string $store_time 加入时间
 */
class Api_Store_BaseCtl extends Api_Controller
{
    /* @var $storeBaseModel Store_BaseModel */
    public $storeBaseModel = null;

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

        //$this->storeBaseModel = new Store_BaseModel();
        $this->storeBaseModel = Store_BaseModel::getInstance();

        $this->model = $this->storeBaseModel;
    }

    /**
     * 店铺基础信息首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 店铺基础信息管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 店铺基础信息列表数据
     *
     * @access public
     */
    public function lists()
    {
        $user_id = Zero_Perm::getUserId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();
        if( Zero_Perm::getStoreId() ){
            $store_id = Zero_Perm::getStoreId();
            $cond_row['store_id'] = $store_id;

        } else if( Zero_Perm::getSubsiteId()){

            $store_id = Zero_Perm::getSubsiteStore();
            $cond_row['store_id'] = $store_id;
        }


        if( Zero_Api_Controller::getPlantformRole() ){
            if (request_string('store_id'))
            {
                $cond_row['store_id'] =  request_int('store_id');
            }
        }





        //权限判断
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::getSubsiteId() )
        {
            if( Zero_Perm::getSubsiteId() ){
                $store_id = Zero_Perm::getSubsiteStore();
                $column_row['store_id'] = $store_id;
            }

            if($store_name = s('store_name'))
            {
                $column_row['store_name:LIKE'] = '%'.$store_name.'%';
            }

            if($user_id = i('user_id'))
            {
                $column_row['user_id'] = $user_id;
            }

            if($store_grade_id = i('store_grade_id'))
            {
                if($store_grade_id != -1)
                {
                    $column_row['store_grade_id'] = $store_grade_id;
                }

            }

            if($store_state_id = i('store_state_id'))
            {
                if($store_state_id != -1)
                {
                    $column_row['store_state_id'] = $store_state_id;
                }

            }

            if( $store_is_selfsupport = i('store_is_selfsupport') ){
                if($store_is_selfsupport != -1)
                {
                    $column_row['store_is_selfsupport'] = $store_is_selfsupport;
                }
                if($store_is_selfsupport==2)
                {
                    $column_row['store_is_selfsupport'] = 0;
                }

            }



            if( $user_account = s('user_account') ){
                $user = User_BaseModel::getInstance()->find(['user_account:LIKE'=>'%' . $user_account . '%']);
                $column_row['user_id'] = array_column($user,'user_id');
            }

            if($store_type = i('store_type'))
            {
                if($store_type != -1)
                {
                    $column_row['store_type'] = $store_type;
                }

            }



            if($store_state = s('store_state'))
            {
               
                if($store_state == "wait"){
                    // 待审核的店铺信息
                   $column_row['store_state_id'] = [StateCode::STORE_STATE_WAIT_VERIFY,StateCode::STORE_STATE_NO] ;
                }
            }

           



            $data = $this->storeBaseModel->getLists($column_row, $sort, $page, $rows);

            //经营期限
            $store_ids = array_column($data['items'], 'store_id');
            $store_info_rows = Store_InfoModel::getInstance()->get($store_ids);
            $store_config_rows = Store_ConfigModel::getInstance()->get($store_ids);

            foreach ($data['items'] as $key=>$item)
            {

                $data['items'][$key]['store_start_time'] = @$store_info_rows[$item['store_id']]['store_start_time'];

                $data['items'][$key]['sc_settle_circle'] = @$store_config_rows[$item['store_id']]['sc_settle_circle'];
            }
            $data['items'] = User_InfoModel::fixUserAvatar($data['items'], 2, true);

//          //给店铺添加上公司信息
//            foreach ($data['items'] as $key=>$val)
//            {
//                $store_compay=Store_CompanyModel::getInstance()->findOne(['store_id'=>$val['store_id']]);
//                if($store_compay)
//                {
//                    $data['items'][$key]['store_compay']=$store_compay;
//                }
//            }



            $data["column_row"] = $column_row ;
            $this->render('default', $data);

        }

    }


    /**
     * 店铺审核
     */
    public function storeVerify()
    {
        $store_id       = i('store_id');
        $store_state_id = i('store_state_id');
        $store_check_results = s('store_check_results');

        if (Zero_Api_Controller::getPlantformRole())
        {
            $store_state_id_arr = array(
                StateCode::STORE_STATE_WAIT_PROFILE,
                StateCode::STORE_STATE_WAIT_VERIFY,
                StateCode::STORE_STATE_NO,
                StateCode::STORE_STATE_YES,

            );
            if (in_array($store_state_id, $store_state_id_arr))
            {

                $flag = $this->storeBaseModel->edit($store_id, array('store_state_id' => $store_state_id,'store_check_results'=>$store_check_results));

                if ($flag)
                {
                    $msg    = __('修改店铺状态成功！');
                    $status = 200;

                    $condition_row = array();
                    $condition_row['store_id'] = $store_id;

                    //修改店铺经营类目状态
                    $storeBusinessCategoryModel   = new Store_BusinessCategoryModel();
                    $store_business_category_rows = $storeBusinessCategoryModel->find($condition_row);
                    if($store_business_category_rows)
                    {
                        $store_business_category_id_row = array_column($store_business_category_rows,'store_business_category_id');
                        $edit_flag = $storeBusinessCategoryModel->edit($store_business_category_id_row,array('store_business_category_enable'=>1));
                        if($edit_flag)
                        {
                            $store_base=Store_BaseModel::getInstance()->getOne($store_id);
                            $message_id = 'store-change-reminder';
                            if($store_state_id== StateCode::STORE_STATE_WAIT_PROFILE)
                            {
                                $store_content="待完善资料";
                            }else if($store_state_id== StateCode::STORE_STATE_WAIT_VERIFY)
                            {
                                 $store_content="等待审核";
                             }else if($store_state_id== StateCode::STORE_STATE_NO){
                                $store_content="审核资料没有通过";
                            }else{
                                  $store_content="审核资料通过";
                            }
                            $args = array(
                                 'store_state' => $store_content,
                            );
                            Message_TemplateModel::getInstance()->sendNoticeMsg($store_base['user_id'], 0, $message_id, $args);

                        }
                    }
                }
                else
                {
                    $msg    = __('修改店铺状态失败！');
                    $status = 250;
                }
            }
            else
            {
                $msg    = __('状态码错误！');
                $status = 250;
            }
        }
        else
        {
            $msg    = __('账号无操作权限');
            $status = 250;
        }


        $data['store_id'] = $store_id;
        $data['store_state_id'] = $store_state_id;
        $this->render('default', $data, $msg, $status);
    }



    /**
     * 读取店铺基础信息
     *
     * @access public
     */
    public function get()
    {
        $store_id = Zero_Perm::getStoreId();

        if(i('store_id'))
        {
            $store_id = i('store_id');
        }

        $rows = $this->storeBaseModel->getStoreInfo($store_id);
        $rows = User_InfoModel::fixUserAvatar($rows, 1, true);

        if (!Zero_Api_Controller::getPlantformRole())
        {
            if (!Zero_Perm::checkDataRights($store_id, $rows, 'store_id'))
            {
                $rows = array();
            }
        }
        $store_row = Store_BaseModel::getInstance()->getOne($store_id);
        $base_category_rows = Base_ProductCategoryModel::getInstance()->get($store_row['product_category_ids']);
        $res = array();
        foreach ($base_category_rows as $key=>$val)
        {
            $res[] =$val['category_name'];
        }
        $rows['store']['category_rows']['base_product_category_name'] =implode($res,",");


        if($rows["company"]["business_license_electronic"]){
            $business_license_electronic_arr = json_decode($rows["company"]["business_license_electronic"]);

            if($business_license_electronic_arr && is_array($business_license_electronic_arr)){
                $rows["company"]["business_license_electronic"]=[];
                foreach($business_license_electronic_arr as $kk=>$vv){
                     array_push( $rows["company"]["business_license_electronic"],$vv);
                 }
            }else{
                $rows["company"]["business_license_electronic"] =  $rows["company"]["business_license_electronic"] ;
            }
        }





        $this->render('default', $rows);
    }

    /**git push -u origin main
     * 添加店铺基础信息
     *
     * @access public
     */
    public function add()
    {
        $Base_ConfigModel = new Base_ConfigModel();
        $data['store_id']               = i('store_id')                   ; // 店铺id
        $data['user_id']                = i('user_id')                    ; // 用户id
        $data['store_name']             = s('store_name')                 ; // 店铺名称
        $data['store_grade_id']         = i('store_grade_id')             ; // 店铺等级
        $data['store_logo']             = s('store_logo',$Base_ConfigModel->getConfigValue('default_store_logo')) ; // 店铺logo
        $data['store_domain']           = s('store_domain')               ; // 二级域名
        $data['store_latitude']         = s('store_latitude')             ; // 纬度
        $data['store_longitude']        = s('store_longitude')            ; // 经度
        $data['store_is_selfsupport']   = i('store_is_selfsupport')       ; // 是否自营(BOOL):1-自营;0-非自营
        $data['store_type']             = i('store_type',1001)                  ; // 店铺类型: 1-卖家店铺; 2-供应商店铺
        $data['store_is_open']          = i('store_is_open')              ; // 店铺状态:0-关闭;  1-运营中, 商品是否可用，需要判断该商品店铺状态
        $data['store_parent_id']        = i('store_parent_id')             ; // 上级店铺id:创建店铺决定，所属分销商-不可更改！ 佣金公平性考虑
        $data['store_category_id']      = i('store_category_id')          ; // 店铺分类id
        $data['goods_source_id']        = i('goods_source_id')          ; // 店铺商品来源

        //
        $data['store_end_time'] = strtotime("+1 year");

        $user_account               = s('user_account')                   ; // 门店Id
        $user_nickname               = $user_account                   ; // 门店Id
        $user_password               = s('user_password')                   ; // 门店Id

        if( $data['store_is_selfsupport'] == 1 ){
            $data['store_is_open'] = 1;
            $data['store_state_id'] = 3240;

            if(!in_array($data['goods_source_id'],array(0,1,2))){

                throw new Exception('请选择店铺商品来源');
            }
        }

        unset($data['store_id']);
        

        if($user_account && $user_password ){
            
            $user_account = trim($user_account) ;
            $user_password = trim($user_password) ;

        }else{
            
            $data = array();
            $msg = __('登陆账号或密码不能为空');
            $status = 250;
            return $this->render('default', $data, $msg, $status);
        }

        if($data['store_name']){


        }else{
            
            $data = array();
            $msg = __('店铺名称不能为空');
            $status = 250;
            return $this->render('default', $data, $msg, $status);
        }
        $user_base=User_BaseModel::getInstance()->getOne($data['user_id']);
        if($user_base)
        {
            if($user_base['user_account']=="admin")
            {
                $data = array();
                $msg = __('admin账号不可以注册店铺');
                $status = 250;
                return $this->render('default', $data, $msg, $status);
            }
        }



        // 验证一下店铺账号，如果已经有账号，则提示不能添加
        $user_row = User_BaseModel::getInstance()->findOne(array('user_account'=>$user_account));
        
        $flag = true ;
        $msg = "" ;
        //权限判断
        if (Zero_Api_Controller::getPlantformRole() || true)
        {

            $this->storeBaseModel->sql->startTransactionDb();
            if ($user_row)
            {
                 $flag = true ;
            }else if($user_account && $user_password){
                 $user_row = User_InfoModel::getInstance()->register($user_account, $user_password);
                 if($user_row){
                     $flag = true ;
                 }else{
                     $msg = "店铺账号初始化失败";
                     $flag = false ;
                 }
            }
            else
            {
              $flag = false ;
            }

            // 先查询店铺知否已经存在
            
            $where = array();
            $where["user_id"] =   $user_row['user_id']  ;
            $store = $this->storeBaseModel->findOne($where);
            
            if($store){
                $flag = false ;
                $msg = "店铺已经存在";
            }


            $data['user_id']    = $user_row['user_id']                   ; // 用户id

            $store_id = $this->storeBaseModel->addStore($data);

            if ($store_id && $this->storeBaseModel->sql->commitDb() &&  $flag )
            {
                $msg = $msg ?  $msg :  __('操作成功');
                $status = 200;
            }
            else
            {
                $this->storeBaseModel->sql->rollBackDb();

                $msg =   $msg ?  $msg : __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('账号无操作权限');
            $status = 250;
        }



        $data['store_id'] = $store_id;
        $data['user_account'] = $user_account ;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除店铺基础信息
     *
     * @access public
     */
    public function remove()
    {
        return false;

        $store_id_str = s('store_id'); //店铺id ","分割
        $store_id_row = explode(',', $store_id_str);

        //权限判断
        $store_id = Zero_Perm::getStoreId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $this->storeBaseModel->get($store_id_row)))
        {
            $flag = $this->storeBaseModel->removeStore($store_id_row);

            if ($flag !== false)
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['store_id'] = $store_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改店铺基础信息
     *
     * @access public
     */
    public function edit()
    {

        $store_id = i('store_id');

        $data_rs = array();
        $data['store_id']                       = $store_id                   ; // 店铺id

        $broadcast['store_id']=$store_id;
        $broadcast['user_name']=s("user_name");
        $broadcast['user_pwd']=s("user_pwd");
        $broadcast['broadcast_key']=s("broadcast_key");
        $broadcast['broadcast_secret']=s("broadcast_secret");
        $broadcast['broadcast_push_url']=s("broadcast_push_url");
        $broadcast['broadcast_play_url']=s("broadcast_play_url");
        $broadcast['secretId']=s("secretId");
        $broadcast['secretKey']=s("secretKey");
          $res=Store_BroadcastSetupModel::getInstance()->getOne($broadcast['store_id']);
         if(empty($res))
         {
            Store_BroadcastSetupModel::getInstance()->add($broadcast);
         }else
         {
            $broadcasts['user_name']=s("user_name");
            $broadcasts['user_pwd']=s("user_pwd");
            $broadcasts['broadcast_key']=s("broadcast_key");
            $broadcasts['broadcast_secret']=s("broadcast_secret");
            $broadcasts['broadcast_push_url']=s("broadcast_push_url");
            $broadcasts['broadcast_play_url']=s("broadcast_play_url");
            $broadcasts['secretId']=s("secretId");
            $broadcasts['secretKey']=s("secretKey");
            Store_BroadcastSetupModel::getInstance()->edit($store_id,$broadcasts);
    }
        if (Zero_Api_Controller::getPlantformRole())
        {
            $data['base']['store_name']             = s('store_name')                 ; // 店铺名称
            $data['base']['store_grade_id']         = i('store_grade_id')             ; // 店铺等级//
            $data['base']['store_category_id']      = i('store_category_id')          ; // 店铺等级
            $data['base']['store_is_selfsupport']      = i('store_is_selfsupport')          ; // 店铺等级

            $data['user_info']['store_admin_id']              = i('user_id')                  ;
            $data['user_info']['store_admin_password']               = s('user_password')                  ;


            unset($data['store_id']);

            $flag = $this->storeBaseModel->saveInfo($store_id, $data);

            $data_rs = $this->storeBaseModel->getOne($store_id);
            $category = Base_StoreCategoryModel::getInstance()->getOne($data_rs['store_category_id']);
            $data_rs['store_category_name'] = $category['store_category_name'];
        }
        else if ($store_id = Zero_Perm::getStoreId())
        {

            $data['store_id']                       = $store_id   ;
            $data['base']['store_logo']             = s('store_logo')                 ; // 店铺logo
            $data['base']['store_video']             = s('store_video')                 ; // 店铺logo
            $data['base']['store_video_cover']       = s('store_video_cover')                 ; // 店铺logo
            $data['base']['store_area']            = s('store_area')                ;
            $data['base']['district_ids']            = s('district_ids')                ;
            $data['base']['district_id']            = end(explode("/",s('district_ids')))                ;

            $data['base']['store_address']         = s('store_address')                ;
            $data['base']['store_latitude']         = s('store_latitude')                ;
            $data['base']['store_longitude']         = s('store_longitude')                ;

            //$data['base']['store_o2o_flag']         = i('store_o2o_flag')                ;
            $data['base']['store_o2o_tags']         = r('store_o2o_tags')                ;
            $data['base']['store_description']         = s('store_description')              ;

            $data['info']['store_banner']           = s('store_banner')               ;
            $data['info']['mobile_store_banner']           = s('mobile_store_banner')               ;
            $data['info']['store_slide']            = r('store_slide')                ;
            $data['info']['store_tel']            = s('store_tel')                ;
            $data['info']['store_qq']            = s('store_qq')                ;
            $data['info']['store_ww']            = s('store_ww')                ;
            $data['info']['store_notice']          = s('store_notice')                ;
            $data['info']['store_opening_hours']          = s('store_opening_hours')                ;
            $data['info']['store_close_hours']          = s('store_close_hours')                ;
            $data['info']['store_circle']          = s('store_circle')                ;
            $data['info']['wap_store_slide']            = r('wap_store_slide')                ;
            $data['info']['virsaloepn']            = i('virsaloepn')                ;
            if ($business_license_electronic = s('business_license_electronic'))
            {

                $model = Store_CompanyModel::getInstance()->findOne(['store_id' => $store_id]);
                $flag = Store_CompanyModel::getInstance()->edit($model['company_id'], ['business_license_electronic' => $business_license_electronic]);
                check_rs($flag, $rs_row);
            };
            $data_rs = $data;
            unset($data['store_id']);

            $flag = $this->storeBaseModel->saveInfo($store_id, $data);


            // 编辑一下产品信息
            /*****
            $where = [] ;
            $where["store_id"] = $store_id;
            $list = Product_IndexModel::getInstance()->getUseBySql( $where);
            foreach ($list as $k=>$v){
                $fidlerow=[] ;
                $fidlerow["store_longitude"] = s('store_longitude')  ;
                $fidlerow["store_latitude"] = s('store_latitude')  ;
                $fidlerow["store_address"] = s('store_address')  ;
                Product_IndexModel::getInstance() ->edit($v["product_id"], $fidlerow);
            }
            lists * *****/



        }
        else
        {
            $flag = false;
        }

        if ($flag != false)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data_rs, $msg, $status);
    }


     /**
     * 修改店铺信息
     *
     * @access public
     */
    public function setting()
    {

        $store_id = i('store_id');

        $data_rs = array();
        $data['store_id']                       = $store_id                   ; // 店铺id

        if (Zero_Api_Controller::getPlantformRole() || true)
        {
            $data['base']['store_end_time']             = strtotime(s('store_end_time'))                 ; // 有效期
            $data['base']['store_domain']         = s('store_domain')             ; // 店铺等级//
            $data['base']['store_category_id']      = i('store_category_id')          ; // 二级域名

            $data['base']['store_order']      = i('sc_store_order')          ; // 店铺排序

            $condition_row = array();
            $condition_row['store_id'] = $store_id;
            $Product_IndexModel   = new Product_IndexModel();
            $store_rows = $Product_IndexModel->find($condition_row);
            if($store_rows)
            {
                $product_id_row = array_column($store_rows,'product_id');
                $Product_IndexModel->edit($product_id_row,array('store_order'=>i('sc_store_order')));
            }

            $data['info']['store_end_time'] = s('store_end_time');

            $data['config']['sc_settle_circle'] = i('sc_settle_circle');

            unset($data['store_id']);

            $flag = $this->storeBaseModel->saveInfo($store_id, $data);

            $data_rs = $this->storeBaseModel->getOne($store_id);
        }
        else
        {
            $flag = false;
        }

        if ($flag != false)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data_rs, $msg, $status);
    }


    /**
     * 修改店铺基础信息
     *
     * @access public
     */
    public function setTemplate()
    {
        $store_id = Zero_Perm::getStoreId();

        $data['store_id']                       = $store_id                   ; // 店铺id

        $data['info']['store_template']            = s('store_template')                ;

        $flag = $this->storeBaseModel->saveInfo($store_id, $data);

        if ($flag !== false)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改，单一字段。
     *
     * @access public
     * @param bool $render
     */
    public function enable($render = false)
    {
        $this->model = $this->storeBaseModel;

        if (Zero_Api_Controller::getPlantformRole())
        {

            $data[s('enable_name')]        = s(s('enable_name'));

            $store_id = i('store_id');

            $flag = $this->storeBaseModel->editStore($store_id, $data);

            if ($flag !== false )
            {

                $msg = __('操作成功');
                $status = 200;
                if($data['store_is_open']==0){
                    $msg = '禁用成功';
                }
                if($data['store_is_open']==1){
                    $msg = '启用成功';
                }
            }
            else
            {

                $msg = __('操作失败');
                $status = 250;
            }


        }
        else
        {

            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', array(), $msg, $status);
    }

    public function storeCateGory(){
        $Store_CategoryConfigModel = new Store_CategoryConfigModel();
        $id = i('id');
        if($id){
            $data = $Store_CategoryConfigModel->getOne($id);    
        }else{
            $data = $Store_CategoryConfigModel->getOne(1);    
        }
        if($data['store_category']){
            $data['store_category'] = explode(',', $data['store_category']);
        }else{
            $data['store_category'] = array();
        }
        if($data['business_category']){
            $data['business_category'] = explode(',', $data['business_category']);
        }else{
            $data['business_category'] = array();
        }
       
       
        $this->render('default', $data);
    }

    public function addStoreCategory(){
        $id = i('id');
        $store_category = s('store_category');
        $Store_CategoryConfigModel = new Store_CategoryConfigModel();
        $row = $Store_CategoryConfigModel->getOne($id);
        if($row['store_category']){
            $store_category = $row['store_category'].','.$store_category;
        }else{
            $store_category = $store_category;
        }
        
        $edit_row['store_category'] = $store_category;
        $flag = $Store_CategoryConfigModel->edit($id,$edit_row);
        if ($flag !== false )
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {

            $msg = __('操作失败');
            $status = 250;
        }
        $this->render('default', array(), $msg, $status);
    }

    public function removeStoreCategory(){
        $id = i('id');
        $store_category = s('store_category');
        $Store_CategoryConfigModel = new Store_CategoryConfigModel();
        $row = $Store_CategoryConfigModel->getOne($id);
        $store_category_row = explode(',',$row['store_category']);
        foreach ($store_category_row as $key => $value) {
            if($value==$store_category){
                unset($store_category_row[$key]);
            }
        }
        $edit_row['store_category'] = implode(',',$store_category_row);
        $flag = $Store_CategoryConfigModel->edit($id,$edit_row);
        if ($flag !== false )
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {

            $msg = __('操作失败');
            $status = 250;
        }
        $this->render('default', array(), $msg, $status);
    }


    public function businessCategory(){
        $Store_CategoryConfigModel = new Store_CategoryConfigModel();
        $id = i('id');
        if($id){
            $data = $Store_CategoryConfigModel->getOne($id);    
        }else{
            $data = $Store_CategoryConfigModel->getOne(1);    
        }
        if($data['store_category']){
            $data['store_category'] = explode(',', $data['store_category']);
        }else{
            $data['store_category'] = array();
        }
        if($data['business_category']){
            $data['business_category'] = explode(',', $data['business_category']);
        }else{
            $data['business_category'] = array();
        }
        $this->render('default', $data);
    }


     public function addBusinessCategory(){
        $id = i('id');
        $business_category = s('business_category');
        $Store_CategoryConfigModel = new Store_CategoryConfigModel();
        $row = $Store_CategoryConfigModel->getOne($id);
        if($row['business_category'])
        {
            $business_category = $row['business_category'].','.$business_category;
        }else{
            $business_category = $business_category;
        }
        
        $edit_row['business_category'] = $business_category;
        $flag = $Store_CategoryConfigModel->edit($id,$edit_row);
        if ($flag !== false )
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {

            $msg = __('操作失败');
            $status = 250;
        }
        $this->render('default', array(), $msg, $status);
    }

    public function removeBusinessCategory(){
        $id = i('id');
        $business_category = s('business_category');
        $Store_CategoryConfigModel = new Store_CategoryConfigModel();
        $row = $Store_CategoryConfigModel->getOne($id);
        $business_category_row = explode(',',$row['business_category']);
        foreach ($business_category_row as $key => $value) {
            if($value==$business_category){
                unset($business_category_row[$key]);
            }
        }
        $edit_row['business_category'] = implode(',',$business_category_row);
        $flag = $Store_CategoryConfigModel->edit($id,$edit_row);
        if ($flag !== false )
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {

            $msg = __('操作失败');
            $status = 250;
        }
        $this->render('default', array(), $msg, $status);
    }

    public function template(){
        $id = i('id');
        $data = array();
        //查询所有店铺类别和经营类别
        $Store_CategoryConfigModel = new Store_CategoryConfigModel();
        $config = $Store_CategoryConfigModel->getOne($id);
        //店铺类别
        $store_category_row = explode(',', $config['store_category']);
        //经营类别
        $business_category_row = explode(',', $config['business_category']);
        //经营类别作为表格头
        $data['lab'] = array();
        $data['lab1'] = array();
        $data['lab2'] = array();

        //服务费
        $data['lab'][0] = array(
            'field'=> "store_category",
            'title'=> '',
            'classes'=> "",
            'align'=> "center",
            'width'=> 200,
            'visible'=> true
        );
        //保证金
        $data['lab1'][0] = array(
             'field'=> "store_category",
            'title'=> '',
            'classes'=> "",
            'align'=> "center",
            'width'=> 200,
            'visible'=> true
        );
        //提点
        $data['lab2'][0] = array(
            'field'=> "store_category",
            'title'=> '',
            'classes'=> "",
            'align'=> "center",
            'width'=> 200,
            'visible'=> true
        );

        
        foreach ($business_category_row as $key => $value) {
            //服务费
            $data['lab'][] = array(
                'field'=> "business_category_fw".$key,
                'title'=> $value.'(元)',
                'classes'=> "",
                'align'=> "center",
                'visible'=> true
            );
            //保证金
            $data['lab1'][] = array(
                'field'=> "business_category_bz".$key,
                'title'=> $value.'(元)',
                'classes'=> "",
                'align'=> "center",
                'visible'=> true
            );
            //提点
            $data['lab2'][] = array(
                'field'=> "business_category_td".$key,
                'title'=> $value.'(%)',
                'classes'=> "",
                'align'=> "center",
                'visible'=> true
            );
        }
        
        $Store_SettleTemplateModel = new Store_SettleTemplateModel();
        //组装需要的数据
        foreach($store_category_row as $key=>$value){
            $data['items'][$key]['store_category'] = $value;
            
            foreach ($business_category_row as $k => $v) {
                //服务费
                $row = $Store_SettleTemplateModel->findOne(array('store_category'=>$value,'business_category'=>$v,'shop_type'=>$id,'price_type'=>1));    
                $data['items'][$key]['business_category_fw'.$k] = $row['price']?$row['price']:0;

                //保证金
                $row = $Store_SettleTemplateModel->findOne(array('store_category'=>$value,'business_category'=>$v,'shop_type'=>$id,'price_type'=>2));   
                $data['items'][$key]['business_category_bz'.$k] = $row['price']?$row['price']:0;

                //提点
                $row = $Store_SettleTemplateModel->findOne(array('store_category'=>$value,'business_category'=>$v,'shop_type'=>$id,'price_type'=>3));    
                $data['items'][$key]['business_category_td'.$k] = $row['price']?$row['price']:0;
            }
            
        }
       
        $data['business_category_row'] = $business_category_row;
        $data['id'] = $id;
        $this->render('default', $data);
    }

    public function editTemplate(){
        $shop_type = i('shop_type');
        $price_type = i('price_type'); 
      
        $rows = r('rows');
        $Store_SettleTemplateModel = new Store_SettleTemplateModel();
        foreach ($rows as $key => $value) {
            foreach ($value as $k => $v) {
                $store_category = $value['store_category'];
                $template_row = $Store_SettleTemplateModel->findOne(array('store_category'=>$store_category,'shop_type'=>$shop_type,'price_type'=>$price_type,'business_category'=>$k));
                if($template_row){
                    //存在，修改
                    
                    if($price_type==3){
                        $edit_row['remind'] = $v;
                    }else{
                        $edit_row['price'] = $v;
                    }
                    $Store_SettleTemplateModel->edit($template_row['id'],$edit_row);
                }else{
                    //添加
                    if($price_type==3){
                        $add_row['remind'] = $v;
                    }else{
                        $add_row['price'] = $v;
                    }
                    
                    $add_row['store_category'] = $store_category;
                    $add_row['business_category'] = $k;
                    $add_row['shop_type'] = $shop_type;
                    $add_row['price_type'] = $price_type;
                    $Store_SettleTemplateModel->add($add_row);
                }
            }
           
        }
        $this->render('default',array());
    }

    public function pay()
    {
        $user_id = Zero_Perm::getUserId();
        $store_row  = Store_BaseModel::getInstance()->findOne(array('user_id'=>$user_id));
        $store_grade_id = $store_row['store_grade_id'];
        $grade_row = Base_StoreGradeModel::getInstance()->getOne($store_grade_id);
        $price = $grade_row['store_grade_fee'];
        
        $user_id = Zero_Perm::getUserId();
        $user_base_row = User_BaseModel::getInstance()->getOne($user_id);
       

        $type_code = StateCode::getCode(StateCode::TRADE_TYPE_STORE);
        if($type_code){
        }else{
            $type_code = "BZ";
        }
        $order_id  = Number_SeqModel::getInstance()->createNextSeq(sprintf('%s-%s-', $type_code, date('Ymd')));

        //或者通过API
        $consume_trade_row['order_id']                    = $order_id; // 商户订单id
        $consume_trade_row['buyer_id']                    = Zero_Perm::getUserId(); // 买家id
        $consume_trade_row['seller_id']                   = '10001'; // 卖家id
        $consume_trade_row['store_id']                    = 0; // 卖家id
        $consume_trade_row['order_state_id']              = StateCode::ORDER_STATE_WAIT_PAY; // 订单状态
        $consume_trade_row['trade_is_paid']               = StateCode::ORDER_PAID_STATE_NO; // 未支付
        $consume_trade_row['trade_type_id']               = StateCode::TRADE_TYPE_STORE; // 交易类型
        $consume_trade_row['payment_channel_id']          = 0; // 支付渠道
        $consume_trade_row['app_id']                      = 0; // app_id
        $consume_trade_row['server_id']                   = 0; // 服务器id
        $consume_trade_row['trade_mode_id']               = 1; // 交易类型:1-担保交易;  2-直接交易
        $consume_trade_row['order_payment_amount']        = $price; // 总付款额度: trade_payment_amount + trade_payment_money + trade_payment_recharge_card + trade_payment_points
        $consume_trade_row['trade_payment_amount']        = $price; // 实付金额:在线支付金额
        $consume_trade_row['trade_payment_money']         = 0; // 余额支付
        $consume_trade_row['trade_payment_recharge_card'] = 0; // 充值卡余额支付
        $consume_trade_row['trade_payment_points']        = 0; // 积分支付
        $consume_trade_row['trade_payment_credit']        = 0; // 信用支付
        $consume_trade_row['trade_payment_redpack']       = 0; // 红包支付
        $consume_trade_row['trade_discount']              = 0; // 折扣优惠
        $consume_trade_row['trade_amount']                = $price; // 总额虚拟:trade_order_amount + trade_discount
        $consume_trade_row['trade_date']                  = date('Y-m-d'); // 年-月-日
        $consume_trade_row['trade_year']                  = date('Y'); // 年
        $consume_trade_row['trade_month']                 = date('n'); // 月
        $consume_trade_row['trade_day']                   = date('j'); // 日
        $consume_trade_row['trade_title']                 = '店铺保证金缴纳'; // 标题

        $Consume_TradeModel = Consume_TradeModel::getInstance();
        $flag               = $Consume_TradeModel->add($consume_trade_row);


        if($price <=0){
            // 如果小于0 说明已经缴费了 ，直接变成已付款
            $Consume_TradeModel = new Consume_TradeModel();
            $trade = $Consume_TradeModel->findOne(array('order_id'=>$order_id));
            $user_id = $trade['buyer_id'];
            $Store_BaseModel = new Store_BaseModel();
            $store_row = $Store_BaseModel->findOne(array('user_id'=>$user_id));
            $edit_row['store_is_pay'] = 1;
            $flag = $Store_BaseModel->edit($store_row['store_id'],$edit_row);
            //商家交钱 添加流水
            $store_bond_record['order_id'] = $order_id;
            $store_bond_record['user_id'] = $user_id;
            $store_bond_record['store_id'] = $store_row['store_id'];
            $store_bond_record['price'] = -1*$trade['order_payment_amount'];
            $store_bond_record['pay_time'] = date('Y-m-d H:i:s');
            $store_bond_record['record_title'] = '店铺缴纳保证金';
            $Store_BondModel = new Store_BondModel();
            $flag = $Store_BondModel->add($store_bond_record);
            //商家交钱 添加流水
            $store_bond_record['order_id'] = $order_id;
            $store_bond_record['user_id'] = '10001';
            $store_bond_record['store_id'] = 0;
            $store_bond_record['price'] = $trade['order_payment_amount'];
            $store_bond_record['pay_time'] = date('Y-m-d H:i:s');
            $store_bond_record['record_title'] = '平台收取店铺保证金';
            $flag = $Store_BondModel->add($store_bond_record);

        }

        if ($flag)
        {
            $msg    = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg    = __('操作失败');
            $status = 250;
        }


        $data['pay_sn'] = $order_id;
        $data['price'] = $price; // 支付费用
       
        $this->render('pay', $data, $msg, $status);
    }

    
    public function payLists(){
        $page = i('page', 1);
        $rows = i('rows', 500);
        $sort = grid_sort();
        $store_name = s('store_name');
        $user_account = s('user_account');
        $column_row = array();
        $Store_BondModel = new Store_BondModel();
        $Store_BaseModel = new Store_BaseModel();
        $User_BaseModel = new User_BaseModel();
        if($store_name){
            $store_row = $Store_BaseModel->find(array('store_name:LIKE'=>'%'.$store_name.'%'));
            $store_ids = array_column($store_row,'store_id');
            $column_row['store_id'] = $store_ids;
        }
        if($user_account){
            $user_row = $User_BaseModel->find(array('user_account:LIKE'=>'%'.$user_account.'%'));
            $user_ids = array_column($user_row,'user_id');
            $column_row['user_id'] = $user_ids;
        }
        $column_row['user_id:!='] = '10001';
        $data = $Store_BondModel->getLists($column_row, $sort, $page, $rows);
        foreach ($data['items'] as $key => $value) {
            $user_base = $User_BaseModel->getOne($value['user_id']);
            $data['items'][$key]['user_account'] = $user_base['user_account'];
            $store_base = $Store_BaseModel ->getOne($value['store_id']);
            $data['items'][$key]['store_name'] = $store_base['store_name'];
        }
        $this->render('default', $data);
    }

    /**
    // 编辑审核
     *
     * @access public
     */
    public function microVerify()
    {
        $store_state_id = s("store_state_id");
        $store_id = s("store_id");
        //微店铺
        $model = Store_MicroBaseModel::getInstance();
        $fieldrow = [] ;
        $fieldrow["store_state_id"] = $store_state_id;
        $model ->edit($store_id,$fieldrow);


        $data=[] ;
        $data["store_id"] = $store_id ;
        $data["store_state_id"] = $store_state_id ;
        $msg = "完成";
        $status = 200 ;
        $this->render('default', $data, $msg, $status);

    }

    public function microOpen() {
        $store_is_open = i("store_is_open");
        $store_id = s("store_id");
        //微店铺
        $model = Store_MicroBaseModel::getInstance();
        $fieldrow = [] ;
        $fieldrow["store_is_open"] = $store_is_open;
        $model ->edit($store_id,$fieldrow);


        $data=[] ;
        $data["store_id"] = $store_id ;
        $data["store_is_open"] = $store_is_open ;
        $msg = "完成";
        $status = 200 ;
        $this->render('default', $data, $msg, $status);
    }

    /**
    //微店铺
     *
     * @access public
     */
    public function microlists()
    {


        $page = i('page', 1);  //当前页码getLists
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();
        if($store_name = s('store_name'))
        {
            $column_row['store_name:LIKE'] = '%'.$store_name.'%';
        }
        if($user_account = s('user_account'))
        {
            $where = [];
            $where['user_account:LIKE'] = '%'.$user_account.'%';
            $user = User_BaseModel::getInstance()->find($where);
            if($user){
                $column_row['user_id:IN'] = array_column($user,"user_id");
            }else{
                $column_row['user_id:IN'] =[1];
            }
        }
        if($store_state_id = s('store_state_id'))
        {
            $column_row['store_state_id'] = $store_state_id ;
        }


        //微店铺
        $model = Store_MicroBaseModel::getInstance();
        $data = $model->getLists($column_row, $sort, $page, $rows);

        $userList = array_column($data["items"],"user_id");
        $userinfo = User_BaseModel::getInstance()->get($userList);

        foreach ($data['items'] as $key=>$item)
        {
           $user = ['user_account'=>''];
           if(isset($userinfo[$item["user_id"]])){
               $user = $userinfo[$item["user_id"]] ;
           }
           $data['items'][$key]['user_account'] = $user["user_account"] ;

        }
        $this->render('default', $data);

    }
    /**
    //微店铺
     *
     * @access public
     */
    public function microProductlists()
    {

        $page = i('page', 1);  //当前页码getLists
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();
        $column_row = array();
        if($micro_store_name = s('micro_store_name'))
        {
            $where = [];
            $where['store_name:LIKE'] = '%'.$micro_store_name.'%';
            $store = Store_MicroBaseModel::getInstance()->find($where);
            if($store){
                $column_row['store_id:IN'] = array_column($store,"store_id");
            }else{
                $column_row['store_id:IN'] =[0];
            }
        }
        if($product_name = s('product_name'))
        {
            $where = [];
            $where['product_name:LIKE'] = '%'.$product_name.'%';
            $product = Product_BaseModel::getInstance()->find($where);
            if($product){
                $column_row['product_id:IN'] = array_column($product,"product_id");
            }else{
                $column_row['product_id:IN'] =[0];
            }
        }
        //微店铺商品
        $model = Store_MicroProductModel::getInstance();
        $data = $model->getLists($column_row, $sort, $page, $rows);

        $store_ids = array_column($data["items"],"store_id");
        $storeList = Store_MicroBaseModel::getInstance()->get($store_ids);

        $product_ids = array_column($data["items"],"product_id");
        $productList = Product_BaseModel::getInstance()->get($product_ids);


        foreach ($data['items'] as $key=>$item)
        {
            $store = ['store_name'=>''];
            if(isset($storeList[$item["store_id"]])){
                $store = $storeList[$item["store_id"]] ;
            }
            $data['items'][$key]['store_name'] = $store["store_name"] ;
            $product = ['product_name'=>''] ;
            if(isset($productList[$item["product_id"]])){
                $product = $productList[$item["product_id"]] ;
            }
            $data['items'][$key]['product_name'] = $product["product_name"] ;
            $data['items'][$key]['micro_min_vip_price'] = $item["micro_product_vip_price"] ;
            $data['items'][$key]['micro_min_item_price'] = $item["micro_product_unit_price"] ;
            $data['items'][$key]['micro_min_profit'] = $item["add_price"] ;


        }
        $this->render('default', $data);
    }

    /**
     * 编辑商品信息
     * @access public
     */
    public function editMicroItem()
    {
        $mp_id = s("mp_id");
        $micro_product_vip_price = s("micro_product_vip_price");
        //微店商品
        $model = Store_MicroProductModel::getInstance();
        $fieldrow = [] ;
        $fieldrow["micro_product_vip_price"] = $micro_product_vip_price;
        $model ->edit($mp_id,$fieldrow);

        $data=[] ;
        $data["id"] = $mp_id ;
        $data["mp_id"] = $mp_id ;
        $data["micro_product_vip_price"] = $micro_product_vip_price ;
        $msg = "完成";
        $status = 200 ;
        $this->render('default', $data, $msg, $status);

    }

    /**
     * @throws Exception
     * 审核微商品
     */
    public function verifyMicroItem()
    {
        $mp_id = s("mp_id");
        $micro_product_veify = s("micro_product_veify");
        //微店商品
        $model = Store_MicroProductModel::getInstance();
        $fieldrow = [] ;
        $fieldrow["micro_product_veify"] = $micro_product_veify;
        $model ->edit($mp_id,$fieldrow);

        $data=[] ;
        $data["id"] = $mp_id ;
        $data["mp_id"] = $mp_id ;
        $data["micro_product_veify"] = $micro_product_veify ;
        $msg = "完成";
        $status = 200 ;
        $this->render('default', $data, $msg, $status);

    }
    /**
     * @throws Exception
     *  上下架
     */
    public function setMicroProductState()
    {
        $mp_id = s("mp_id");
        $micro_product_state = s("micro_product_state");
        //微店商品
        $model = Store_MicroProductModel::getInstance();
        $fieldrow = [] ;
        $fieldrow["micro_product_state"] = $micro_product_state;
        $model ->edit($mp_id,$fieldrow);

        $data=[] ;
        $data["id"] = $mp_id ;
        $data["mp_id"] = $mp_id ;
        $data["micro_product_state"] = $micro_product_state ;
        $msg = "完成";
        $status = 200 ;
        $this->render('default', $data, $msg, $status);

    }



}
