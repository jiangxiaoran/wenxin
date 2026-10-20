<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 店铺基础信息模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-05-12, Javi
 * @version    1.0
 * @todo
 */
class Store_BaseModel extends Zero_Model
{
	public $_cacheName       = 'store';
	public $_tableName       = 'store_base';
	public $_tablePrimaryKey = 'store_id';
	public $_useCache        = false;

	public $fieldType = array('product_category_ids' => 'DOT', 'store_o2o_tags' => 'DOT','store_description' => '');

	/**
	 *  默认key = $this->_tableName . '_cond'
	 * @access public
	 */
	public $_multiCond = array(
		'store_base_cond'=>array(
			'store_id' => null,
            'user_id'  => null,
            'store_name' => null,
            'store_grade_id' => null,
            'store_state_id' => null,
            'store_is_open' => null,
            'store_category_id' => null,
            'store_o2o_flag' => null,
            'store_type' => null,
            'store_is_selfsupportv' => null,
            'store_is_selfsupport' => null,
            'district_id' => null,
            'store_time'=>null,
            'goods_source_id'=>null,
            'store_video'=>null,
		)
	);

	public $_validateRules = array('integer'=>array('store_id', 'user_id', 'store_grade_id', 'store_is_selfsupport', 'store_type', 'store_is_open', 'shop_parent_id', 'store_category_id'), 'date'=>array('store_time'));

	public $_validateLabels= array();


	/**
	 * @param string $user  User Object
	 * @var   string $db_id 指定需要连接的数据库Id
	 * @return void
	 */
	public function __construct(&$db_id='shop_data', &$user=null)
	{
		$this->_useCache  = CHE;

		$this->_tabelPrefix  = TABLE_SHOP_DATA_PREFIX;

		parent::__construct($db_id, $user);
	}

	/**
	 * 读取分页列表
	 *
	 * @param  array $column_row where查询条件
	 * @param  array $sort  排序条件order by
	 * @param  int $page 当前页码
	 * @param  int $rows 每页显示记录数
	 * @return array $data 返回的查询内容
	 * @access public
	 */
	public function getLists($column_row=array(), $sort=array(), $page=1, $rows=500)
	{
		//修改值 $column_row
		$data = $this->lists($column_row, $sort, $page, $rows);
        //var_dump($data);die("DS");

        //$user_rows = User_BaseModel::getInstance()->get(array_column_unique($data['items'],'user_id'));

        //$parent_rows = $this->get(array_column_unique($data['items'],'shop_parent_id'));

            //是否启用多店铺
        $multishop_enable = Base_ConfigModel::getConfig('multishop_enable', false);
        if($multishop_enable)
        {
        }
        
        $store_info_rows = Store_InfoModel::getInstance()->get(array_column_unique($data['items'],'store_id'));
        $base_store_cats_rows = Base_StoreCategoryModel::getInstance()->get(array_column_unique($data['items'],'store_category_id'));
        
        $store_grade_id = array_column($data['items'],'store_grade_id');
        $store_grade = Base_StoreGradeModel::getInstance()->get($store_grade_id);

        $analytics_rows = Store_AnalyticsModel::getInstance()->get(array_column_unique($data['items'], 'store_id'));

        foreach ($data['items'] as $k=>$item)
        {

            if(isset($analytics_rows[$item['store_id']])){
                $staticinfo = $analytics_rows[$item['store_id']] ;
                $item['store_sales_num'] =$staticinfo['store_sales_num'];
                $item['store_product_num'] = $staticinfo['store_product_num'];
                $item['store_favorite_num'] = $staticinfo['store_favorite_num'];
                $item['store_sales_virtual_num'] = $staticinfo['store_sales_virtual_num'];

                $item['store_desccredit'] = $staticinfo['store_desccredit'];
                $item['store_servicecredit'] = $staticinfo['store_servicecredit'];
                $item['store_deliverycredit'] = $staticinfo['store_deliverycredit'];


                if($staticinfo['store_evaluation_num'] >0){
                    $item['store_evaluation_rate'] = $staticinfo['store_servicecredit'] / $staticinfo['store_evaluation_num'];
                    $item['scores_arr'] = range(1, $data['items'][$k]['store_evaluation_rate']);

                    $store_desccredit = $staticinfo['store_desccredit']/$staticinfo['store_evaluation_num'] ;
                    $store_desccredit = sprintf('%.2f', $store_desccredit);
                    $item['store_desccredit'] = $store_desccredit ;

                    $store_servicecredit = $staticinfo['store_servicecredit']/$staticinfo['store_evaluation_num'] ;
                    $store_servicecredit = sprintf('%.2f', $store_servicecredit);
                    $item['store_servicecredit'] = $store_servicecredit ;

                    $store_deliverycredit = $staticinfo['store_deliverycredit']/$staticinfo['store_evaluation_num'] ;
                    $store_deliverycredit = sprintf('%.2f', $store_deliverycredit);
                    $item['store_deliverycredit'] = $store_deliverycredit ;


                }else{
                    $item['store_evaluation_rate'] = '5.0';
                    $item['scores_arr'] = array(1,1,1,1,1);
                }
                $item['store_evaluation_rate'] = sprintf('%.2f', $data['items'][$k]['store_evaluation_rate']);
                $item['store_evaluation_rate'] = $data['items'][$k]['store_evaluation_rate']*100 ."%" ;
            }else{
                $item['store_sales_num'] = 0 ;
                $item['store_product_num'] = 0 ;
                $item['store_favorite_num'] = 0 ;

                $item['store_desccredit'] = 0 ;
                $item['store_servicecredit'] = 0 ;
                $item['store_deliverycredit'] = 0 ;

                $item['store_evaluation_rate'] = '5.0';
                $item['scores_arr'] = array(1,1,1,1,1);
                $item['store_evaluation_rate'] = sprintf('%.2f', $data['items'][$k]['store_evaluation_rate']);
                $item['store_evaluation_rate'] = $data['items'][$k]['store_evaluation_rate']*100 ."%" ;
            }


            $data['items'][$k] = array_merge($item + (array)@$store_info_rows[@$item['store_id']]);
            $data['items'][$k]['store_category_name'] = @$base_store_cats_rows[@$item['store_category_id']]['store_category_name'];
            $data['items'][$k]['store_grade'] =  $store_grade[$item['store_grade_id']]['store_grade_name'];

            $virsaloepn = $data['items'][$k]["virsaloepn"];
            if($virsaloepn == 1){
                $data['items'][$k]['store_sales_num'] =  $item['store_sales_num'] +  $item['store_sales_virtual_num'] ;
            }

        }


        
        //店铺地址，读取实体店铺，否则无意义。 附近的店铺
        
		return $data;
	}
    // 店铺名称筛选
    public static function getStoreIdsByAccount($account = '')
    {
        $store_base_rows = Store_BaseModel::getInstance()->find(array('store_name:LIKE'=>'%'.$account.'%'));
        if(empty($store_base_rows) || !$account){
            $data = array(-1);
        }else{
            $data = array_unique(array_column($store_base_rows,'store_id'));
        }

        return $data;
    }

    public function saveInfo($store_id, $data)
    {
        $rs_row = array();
        
        if (isset($data['user_info']['store_admin_id']))
        {
            $store_admin_id = $data['user_info']['store_admin_id'];
    
            $User_BaseModel = User_BaseModel::getInstance();
    
            // 读取要设置的门店管理员信息
            $user_base_row = $User_BaseModel->getOne($store_admin_id);
            if (!$store_admin_id || !$user_base_row) {
                throw new Exception(__('店铺管理员ID错误'));
            }
    
            //修改过管理员密码
            if ($data['user_info']['store_admin_id'] && trim($data['user_info']['store_admin_password']))
            {
                //
                $flag = User_InfoModel::getInstance()->editPasswrod($data['user_info']['store_admin_id'], trim($data['user_info']['store_admin_password']));
        
                if (false === check_rs($flag, $rs_row)) {
                    throw new Exception(__('编辑店铺数据失败'));
                }
            }
        }

        if (isset($data['base']) && $data['base'])
        {
            $flag = $this->edit($store_id, $data['base']);
            check_rs($flag, $rs_row);
        }



        if(isset($data['info']) && $data['info'])
        {
            $Store_InfoModel = Store_InfoModel::getInstance();
            
    
            /*
            if ($Store_InfoModel->getOne($store_id))
            {
                $flag = $Store_InfoModel->edit($store_id, $data['info']);
            }
            else
            {
                $data['info']['store_id'] = $store_id;
                
                $flag = $Store_InfoModel->save($data['info']);
            }
            */
            if (!$data['info']['store_slide']){
                $info_row = $Store_InfoModel->getOne($store_id);
                $data['info']['store_slide'] = $info_row['store_slide'];
            }else {
                $product_ids = array_filter(array_column_unique($data['info']['store_slide'], 'item'));
                if ($product_ids) {
                    $product_rows = Product_BaseModel::getInstance()->get($product_ids);
                    foreach ($data['info']['store_slide'] as $key=>$value) {
                        if ($value['item']) {
                            $data['info']['store_slide'][$key]['img'] = $product_rows[$value['item']]['product_image'];
                            $data['info']['store_slide'][$key]['url'] = urlh('index.php','Product', 'detail', '' , '', array('product_id' => $value['item']));
                        }
                    }
                }
            }

          if (!$data['info']['wap_store_slide']){
                $info_row = $Store_InfoModel->getOne($store_id);
                $data['info']['wap_store_slide'] = $info_row['wap_store_slide'];
            }else {
                $product_ids = array_filter(array_column_unique($data['info']['wap_store_slide'], 'item'));
                if ($product_ids) {
                    $product_rows = Product_BaseModel::getInstance()->get($product_ids);
                    foreach ($data['info']['wap_store_slide'] as $key=>$value) {
                        if ($value['item']) {
                            $data['info']['wap_store_slide'][$key]['img'] = $product_rows[$value['item']]['product_image'];
                            $data['info']['wap_store_slide'][$key]['url'] = urlh('index.php','Product', 'detail', '' , '', array('product_id' => $value['item']));
                        }
                    }
                }
            }
            $data['info']['store_id'] = $store_id;
            file_put_contents('77.txt', json_encode($data['info']));
            $flag = $Store_InfoModel->save($data['info']);
            check_rs($flag, $rs_row);

        }
        /*
                if($data['company'])
                {
                    $company_id = $data['company']['company_id'];
        
                    unset($data['company']['company_id']);
        
                    $flag = Store_CompanyModel::getInstance()->edit($company_id, $data['company']);
        
                    check_rs($flag, $rs_row);
        
                }*/
        
        if(isset($data['config']) && $data['config']){
            $data['config']['store_id'] = $store_id;
            $flag = Store_ConfigModel::getInstance()->save($data['config']);
            check_rs($flag, $rs_row);
        }

        fb($rs_row);

        return is_ok($rs_row);
    }
    
    /**
     * 根据主键值，从数据库读取数据, 必须获取主键后再读取数据
     *
     * @param  int   $store_id  主键值
     * @return array $rows 返回的查询内容
     * @access public
     */
    public function getStore($store_id=null, $key_row=null, $sort_row=array())
    {
        $store_rows = $this->get($store_id, $key_row, $sort_row);
        if (!$store_rows)
        {
            throw new Exception(__('店铺不存在!'));
        }

        $store_info_rows = Store_InfoModel::getInstance()->get($store_id);

        foreach ($store_rows as $store_id=>$store_row){
            $store_rows[$store_id] = array_merge($store_rows[$store_id],$store_info_rows[$store_id]);
        }
        

        $store_analytics_rows = Store_AnalyticsModel::getInstance()->getAnalytics($store_id, $key_row, $sort_row);
    
        $store_rows = Zero_Utils_Array::leftjoin($store_rows, $store_analytics_rows);
        /*
        foreach ($store_rows as $id=>$store_row)
        {
            //计算好评率
            $all = max(($store_row['product_evaluation_level_0'] + $store_row['product_evaluation_level_1'] + $store_row['product_evaluation_level_2'] + $store_row['product_evaluation_level_3'] + $store_row['product_evaluation_level_4'] + $store_row['product_evaluation_level_5']), 0);
        
            if (!$all)
            {
                $store_rows[$id]['evaluation_percent'] = 100;
            }
            else
            {
                $store_rows[$id]['evaluation_percent'] =  max($store_row['product_evaluation_level_4'] + $store_row['product_evaluation_level_5']), 0) / $all * 100;
            }
        }
        */
//        $store_rows = $store_rows['']

        return $store_rows;
    }
    
    public function removeStore($store_id)
    {
        return false;
        
        //需要封装
        $flag = $this->remove($store_id);
        
        if ($flag)
        {
            $flag = Store_TransportTypeModel::getInstance()->removeCond(array('store_id'=>$store_id));
        }
        
        return $flag;
    }
    
    public function addStore($store_row, $company_data = array() )
    {
        $flag = false;
        $Store_CompanyModel = Store_CompanyModel::getInstance();
        $Store_BusinessCategoryModel = Store_BusinessCategoryModel::getInstance();
        if($store_row['user_id']=="10001"){
             throw new Exception("平台管理账号不能申请开店");
         }


        if ($store_row['user_id'])
        {
            $user_base_row = User_BaseModel::getInstance()->getOne($store_row['user_id']);
            
            //判断店铺是否存在。
            $epl_row = Store_EmployeeModel::getInstance()->findOne(array('user_id'=>$store_row['user_id'], 'employee_is_admin'=>1));

            if (!$epl_row)
            {
                $store_id = $this->add($store_row, true);

                // 初始化默认公司信息，避免商家编辑不了
                $company_column = array(
                    'user_id' => $store_row['user_id'],
                    'store_id' => $store_id,
                    'company_area' => '',
                    'company_registered_capital' => 0,
                    'company_name' => '公司名称'
                );
    
                $flag = $company_id = $Store_CompanyModel->add($company_column, true);


                if ($flag) {
                    // 初始化时添加一条店铺分析信息
                    $store_analytics_column = array(
                        'store_id' => $store_id
                    );
                    $flag = Store_AnalyticsModel::getInstance()->add($store_analytics_column, true);
                }
    

                if ($flag)
                {
                    $store_info_row = array(
                        'store_id' => $store_id,
                        'store_start_time' => get_datetime(),
                        'store_end_time' =>  get_datetime($store_row['store_end_time'])
                    );
    
                    $flag = Store_InfoModel::getInstance()->add($store_info_row, true);
                }

                //添加经营类目
                if( $store_row['product_category_ids'] ){
                    $business_data                  = explode(",",$store_row['product_category_ids']);
                    if($business_data){
                        foreach ($business_data as $key => $val) {
                            $business_row                           = array();
                            $business_row['store_id']               = $store_id; // 经营类目id 
                            $business_row['category_id']            = $val; // 经营类目id      
                            $business_row['store_business_category_commission_rate'] = 0; //金比率        
                            $business_row['store_business_category_enable'] = 0; // 是否启用        
                            $flag = $Store_BusinessCategoryModel->add($business_row, true);
                        } 
                    }
                }

                if ($flag) {
        
                    //初始化默认店铺仓库
                    $warehouse_column = array(
                        "warehouse_name" => "默认仓库",
                        "warehouse_name"=>"默认",
                        "store_id" => $store_id
                    );
        
                    $flag = Warehouse_BaseModel::getInstance()->add($warehouse_column);

                    if ($flag && $user_base_row) {
            
                        //初始化雇员信息
                        $Store_EmployeeModel = Store_EmployeeModel::getInstance();
            
                        $epl_row = array();
                        $epl_row['user_id'] = $store_row['user_id'];
                        $epl_row['store_id'] = $store_id;
                        $epl_row['employee_is_admin'] = 1;
                        $flag = $Store_EmployeeModel->add($epl_row);

                        if ($flag)
                        {
                            //添加店铺到用户
                            $user_base_row['store_ids'][] = $store_id;
                            $user_base_row['store_ids'] = array_unique($user_base_row['store_ids']);
                            $flag = User_BaseModel::getInstance()->edit($store_row['user_id'], array('store_ids'=>$user_base_row['store_ids'], 'rights_group_id'=>1));

                            if ($flag)
                            {
                                //添加默认运输模板
                                $data = array(
                                    'transport_type_name'           => __('通用全免'), // 模板名称
                                    'store_id'                      => $store_id,          // 所属店铺
                                    'transport_type_pricing_method' => 1,                  // 计费规则(ENUM):1-按件数;2-按重量;3-按体积
                                    'transport_type_time'           => get_datetime(),     // 最后编辑时间
                                    'transport_type_freight_free'   => 0,                  //免运费额度
                                    'transport_type_free'           => 1,                  //免运费额度
                                );
                    
                    
                                $flag = Store_TransportTypeModel::getInstance()->add($data);

                                if ($flag)
                                {
                                    $data = array();
                                    $data['store_id']               = $store_id                   ; // 店铺ID
                                    $sc_order_process = array(
                                        StateCode::ORDER_PROCESS_PAY,             //支付
                                        //                                StateCode::ORDER_PROCESS_CHECK,           //订单审核
                                        //                                StateCode::ORDER_PROCESS_FINANCE_REVIEW,  //财务审核
                                        //                                StateCode::ORDER_PROCESS_OUT,             //出库审核
                                        StateCode::ORDER_PROCESS_SHIPPED,         //发货确认
                                        StateCode::ORDER_PROCESS_RECEIVED,        //确认收货
                                    );
                                    $data['sc_order_process']          = implode(',', $sc_order_process)              ; // 订货流程设置(DOT)
                        
                        
                                    $sc_order_return_process = array(
                                        StateCode::RETURN_PROCESS_SUBMIT,              //【客户】提交退单1ReturnReturn
                                        StateCode::RETURN_PROCESS_CHECK,               //退单审核1ReturnReturn
                                        //                                StateCode::RETURN_PROCESS_RECEIVED,            //收货确认0ReturnReturn
                                        //                                StateCode::RETURN_PROCESS_REFUND,              //退款确认0ReturnReturn
                                        StateCode::RETURN_PROCESS_RECEIPT_CONFIRMATION,//客户】收款确认0ReturnReturn
                                        StateCode::RETURN_PROCESS_FINISH,              //完成1ReturnReturn3130-商家拒绝退货
                                    );
                        
                                    $data['sc_order_return_process']   = implode(',', $sc_order_return_process)          ; // 退货流程设置(DOT)
                        
                                    $data['sc_settle_circle']   = 30;
                                    $data['sc_settle_last_time']   = time();
                                    $data['sc_settle_next_time']   = strtotime("+1 month", $data['sc_settle_last_time']);
                        
                                    $flag = Store_ConfigModel::getInstance()->save($data);

                                    if ($flag)
                                    {
                            
                                        $data = array();
                                        $data['customer_level_name']    = '普通（系统默认，不可删除）';
                                        $data['customer_level_discountrate'] = 1; // 折扣
                                        $data['customer_level_is_buildin'] = 1; //
                            
                                        $flag = Customer_LevelModel::getInstance()->add($data, true);

                                    }
                                }
                            }
                        }
                    }
                }
            }
            else
            {
                $store_id = $epl_row['store_id'];
                $flag = $this->edit($store_id,$store_row);
            }

            if ($store_id) {
                if ($company_data) {
                    $company_row = $Store_CompanyModel->findOne(array('store_id'=>$store_id));
                    $flag = $Store_CompanyModel->edit($company_row['company_id'], $company_data);
                    //修改店铺信息
                    $store_data_row = array();
                    $store_data_row['store_o2o_flag']         = $store_row['store_o2o_flag'];    ; // 店铺分类id
                    $store_data_row['store_name']             = $store_row['store_name'];                ; // 店铺名称
                    $store_data_row['store_category_id']      = $store_row['store_category_id'];     ; // 店铺分类id
                    $store_data_row['store_logo']             = $store_row['store_logo'];                ; // 店铺logo
    
                    $flag = $this->editStore($store_id, $store_data_row);
                }

            }
        }
        return $flag !== false ? $store_id : $flag;
    }
    
    
    public function editStore($store_id, $store_row)
    {
        $flag = $this->edit($store_id, $store_row);
        
        if (isset($store_row['store_is_open']))
        {
            $flag = Product_BaseModel::getInstance()->editStoreState($store_id, $store_row['store_is_open']);
        }
        
        return $flag ? $store_id : $flag;
    }

    public function getStoreInfo($store_id)
    {
        $rows =array();

        if ($store_id) {
            $rows = $this->getOne($store_id);

            $rows['info'] = Store_InfoModel::getInstance()->getOne($store_id);

            //店铺管理员和公司建立关系。
            $rows['company'] = Store_CompanyModel::getInstance()->findOne(array('user_id' => $rows['user_id']));

            $store_grade_row = Base_StoreGradeModel::getInstance()->getOne($rows['store_grade_id']);
            $rows['store_grade_name'] = $store_grade_row['store_grade_name'];


            $store_category_row = Base_StoreCategoryModel::getInstance()->getOne($rows['store_category_id']);
            $rows['store_category_name'] = $store_category_row['store_category_name'];

            $product_category_rows = Base_ProductCategoryModel::getInstance()->getCategoryTree( $rows['product_category_ids'] );
            $rows['product_category_rows'] = $product_category_rows;

           
        }


        return $rows;
    }
    
    /**
     * 取的附近的店铺  单位米
     *
     * @param  float $lat
     * @param  float $lng
     * @param  int $distance 小于范围
     * @return array $rows 返回的查询内容
     * @access public
     */
    public function getNearShop($lat, $lng, $where=array(), $distance=20000000, $page = 1, $rows=10)
    {
        $offset = max(0, $rows * ($page-1));

        $sql = "
SELECT * FROM
	(SELECT *, (round(6378.138*2*asin(sqrt(pow(sin( (store_latitude*pi()/180-$lat*pi()/180)/2),2)+cos(store_latitude*pi()/180)*cos($lat*pi()/180)* pow(sin( (store_longitude*pi()/180-$lng*pi()/180)/2),2)))*1000)) as distance FROM " . $this->_tableName . "  ";

        //todo 在model里面封装 getSql
        // $this->setSql($where);
        foreach ($where as $k=>$v)
        {
            if (isset($v))
            {
                $k_row = explode(':', $k);

                if (count($k_row) > 1)
                {
                    $k = $k_row[0];
                }

                if (isset($this->_multiCond[$this->_multiCondKey][$k]) && 'string'==$this->_multiCond[$this->_multiCondKey][$k])
                {
                    $auto_untrim_flag = false;
                }
                else
                {
                    $auto_untrim_flag = true;
                }

                if (count($k_row) > 1)
                {
                    $this->sql->setWhere($k_row[0], $v, $k_row[1], 'AND', $auto_untrim_flag);
                }
                else
                {
                    if (is_array($v))
                    {
                        $this->sql->setWhere($k, $v, 'IN', 'AND', $auto_untrim_flag);

                    }
                    else
                    {
                        $this->sql->setWhere($k, $v, '=', 'AND', $auto_untrim_flag);
                    }
                }
            }
        }

        $sql = $sql . $this->sql->getWhere();

        $sql = $sql . " ORDER BY  store_id  ASC , distance ASC ) as temp
WHERE
	distance < $distance
limit $offset, $rows
";
      
        $shop_rows = $this->sql->getAll($sql);
    
        $query = 'SELECT FOUND_ROWS() total';
        $row = $this->sql->getRow($query);
        $total = $row['total'];
    
        $data = array();
        $data['page'] = $page;
        $data['total'] = ceil_r($total / $rows);
        $data['records'] = $total;
        $data['items'] = array_values($shop_rows);
        
        return $data;
    }
    
    
    /**
     * 取的附近的店铺  单位米
     *
     * @param  float $lat
     * @param  float $lng
     * @param  int $distance 小于范围
     * @return array $rows 返回的查询内容
     * @access public
     */
    public function getNearShopVoucher($lat, $lng, $distance=20000, $limit=10)
    {
        $voucher_temp = TABLE_PREFIX . 'voucher_temp';
        
        $sql = "
			SELECT * FROM
				(SELECT  s.userid, s.lng, s.lat,  (round(6378.138*2*asin(sqrt(pow(sin( (s.lat*pi()/180-$lat*pi()/180)/2),2)+cos(s.lat*pi()/180)*cos($lat*pi()/180)* pow(sin( (s.lng*pi()/180-$lng*pi()/180)/2),2)))*1000)) as distance, vt.id as temp_id, vt.shop_id  FROM " . $this->_tableName . " s LEFT JOIN $voucher_temp vt ON s.userid=vt.shop_id   WHERE 1 and s.shop_statu=1 and vt.status=1 and vt.points=0 and (vt.total-vt.giveout)>0 ORDER BY distance ASC limit 100) as temp
			WHERE
				distance < $distance
			ORDER BY rand() limit $limit
			";
        $shop_rows = $this->sql->getAll($sql);
        return $shop_rows;
    }

    //计算后cache
    
    /**
     * 店铺数量
     *
     * @access public
     * @return int
     */
    public function getStoreNum($store_state_id = null)
    {
        $where = array();
        if (null !== $store_state_id)
        {
            $where = array('store_state_id' => $store_state_id);
        }
        
        return $this->getNum($where);
    }

    /**
     * 店铺数量
     *
     * @access public
     * @return int
     */
    public function getStoreNumByWhere( $where )
    {
        
        return $this->getNum($where);
    }

    /**
     * 嵌入店铺信息
     */
    public function fixStoreData($rows = array())
    {
        if ($rows) {
            $store_ids = array_column_unique($rows, 'store_id');
            $store_rows = $this->get($store_ids);

            foreach ($rows as $key=>$row) {
                $rows[$key]['store_name'] = $store_rows[$row['store_id']] ? $store_rows[$row['store_id']]['store_name'] : __('');
            }

        }
        return $rows;
    }
    
    /**
     * 判断用户是否开店,获取店铺Id
     */
    public static function getStoreId($user_id)
    {
        /* @var $Store_EmployeeModel Store_EmployeeModel*/
        $Store_EmployeeModel = Store_EmployeeModel::getInstance();
        $epl_row = $Store_EmployeeModel->findOne(array('user_id'=>$user_id, 'employee_is_admin'=>1));
    
        if ($epl_row)
        {
            $store_id = $epl_row['store_id'];
        }
        else
        {
            $store_id = 0;
        }
        
        return $store_id;
    }

    /**
     * 店铺获取管理员Id
     */
    public static function getUserId($store_id)
    {
        $Store_EmployeeModel = Store_EmployeeModel::getInstance();
        $epl_row = $Store_EmployeeModel->findOne(array('store_id'=>$store_id, 'employee_is_admin'=>1));

        if ($epl_row)
        {
            $user_id = $epl_row['user_id'];
        }
        else
        {
            $user_id = 0;
        }

        return $user_id;
    }

     /**
     * 获取店铺类型
     */
    public static function getStoreType($store_id)
    {   
        $data = current(Store_BaseModel::getInstance()->get($store_id));
        return $data['store_type'] == StateCode::STORE_TYPE_SUPPLIER ? StateCode::STORE_TYPE_SUPPLIER : StateCode::STORE_TYPE_GENERAL;
    }

     /**
     * 检查店铺状态
     */
    public static function checkStatus( $store_id ){
        $row = Store_BaseModel::getInstance()->getOne( $store_id );

       
        return $row['store_is_open'] ? true :  false;
    }

    /**
     * @param int $store_id
     * 店铺收藏数量
     */
    public  function  collectNums($store_id=0){
        $query = "SELECT count(*) total from shop_user_favorites_store where store_id={$store_id}";
        $row = $this->sql->getRow($query);
        if($row){
            $total = $row['total'];
        }else{
            $total =  0 ;
        }
        return  $total ;
    }

    /**
     * @param int $store_id
     * @return int
     * 店铺商品数量
     */
    public  function  storegoodsNums($store_id=0){
        $query = "SELECT count(*) total from shop_product_base where store_id={$store_id}";
        $row = $this->sql->getRow($query);
        if($row){
            $total = $row['total'];
        }else{
            $total =  0 ;
        }
        return  $total ;
    }
    /**
     * @param int $store_id
     * @return int
     * 店铺商品销量
     */
    public  function  storeGoodsSaleNums($store_id=0){
        $query = "SELECT sum(product_sale_num) total from shop_product_index where store_id={$store_id}";
        $row = $this->sql->getRow($query);
        if($row){
            $total = $row['total'];
        }else{
            $total =  0 ;
        }
        return  $total ;
    }


    /**
     * @param int $store_id
     * @return int
     * 虚拟商品商品销量
     */
    public  function  storeGoodsSaleVirtualNums($store_id=0){
        $query = "SELECT sum(sales_virtual_nums) total from `shop_product_info`  where store_id={$store_id}";
        $row = $this->sql->getRow($query);
        if($row){
            $total = $row['total'];
        }else{
            $total =  0 ;
        }
        return  $total ;
    }



    /**
     * @param int $store_id
     * @return int
     * 评价次数
     */
    public  function  storeEvesNums($store_id=0){
        $query = "SELECT count(*) total from shop_order_comment where  store_id={$store_id}";
        $row = $this->sql->getRow($query);
        if($row){
            $total = $row['total'];
        }else{
            $total =  0 ;
        }
        return  $total ;
    }

    /**
     * @param int $store_id
     * @return int
     *  评价
     */
    public  function  storeOrderComment($store_id=0){
        $query = "SELECT sum(comment_store_desc_credit) descredit , sum(comment_store_service_credit) servicecredit , sum(comment_store_delivery_credit) deliverycredit  from shop_order_comment where  store_id={$store_id}";
        $row = $this->sql->getRow($query);
        if($row){
            return $row;
        }else{
            $row["descredit"] = "0.00" ;
            $row["servicecredit"] = "0.00" ;
            $row["deliverycredit"] = "0.00" ;
        }
        return  $row ;
    }




    /**
     * 店铺统计管理
     */
    public function storeStatics(){

        $model = new Store_BaseModel();
        $where = [] ;
        $where["store_is_open"] = 1 ;
        $order = [] ;
        $order["static_time"] = "ASC" ;
        $lists =  $model ->find($where, $order);
        $Store_AnalyticsModel = new Store_AnalyticsModel();
        foreach ($lists as $k=>$v){
            $store_id = $v["store_id"] ;
            $where = [] ;
            $where["store_id"] = $v["store_id"] ;
            $info = $Store_AnalyticsModel ->findOne($where);
            if(!$info){
                $rows = [] ;
                $rows["store_id"]= $v["store_id"] ;
                $Store_AnalyticsModel ->add($rows);
            }
            $store_favorite_num = $this ->collectNums( $store_id);
            $store_product_num =  $this ->storegoodsNums( $store_id);
            $store_sales_num =  $this ->storeGoodsSaleNums( $store_id);
            $store_evaluation_num =  $this ->storeEvesNums( $store_id);

            $store_sales_virtual_num =  $this ->storeGoodsSaleVirtualNums( $store_id);

            $comments =  $this ->storeOrderComment($store_id);
            $store_desccredit = $comments["descredit"] ;
            $store_servicecredit = $comments["servicecredit"] ;
            $store_deliverycredit = $comments["deliverycredit"] ;

            $rows = [] ;
            $rows["store_favorite_num"] = $store_favorite_num ;
            $rows["store_product_num"] = $store_product_num ;
            $rows["store_sales_num"] = $store_sales_num ;
            $rows["store_evaluation_num"] = $store_evaluation_num ;
            $rows["store_desccredit"] = $store_desccredit ;
            $rows["store_servicecredit"] = $store_servicecredit ;
            $rows["store_deliverycredit"] = $store_deliverycredit ;
            $rows["store_sales_virtual_num"] = $store_sales_virtual_num ;
            $store_evaluation_rate = 0 ;
            if($store_evaluation_num  >0){
                $store_evaluation_rate = $store_servicecredit / $store_evaluation_num / 5;
                $store_evaluation_rate = sprintf(".2f",$store_evaluation_rate);
            }
            $rows["store_evaluation_rate"] = $store_evaluation_rate ;

            Store_AnalyticsModel::getInstance()->edit($store_id,$rows) ;
            $rows = [] ;
            $rows["collect_store_nums"] =  $store_favorite_num ;
            $rows["goods_nums"] =  $store_product_num ;
            $rows["goorates"] =  $store_evaluation_rate ;
            Store_BaseModel::getInstance()->edit($store_id,$rows) ;
        }



    }
}