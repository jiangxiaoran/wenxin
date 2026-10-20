<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Api_Store_BusinessCategoryCtl extends Api_Controller
{
    public $storeBusinessCategoryModel = null;
    public $allowEnableField = array("store_business_category_enable");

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

        $this->storeBusinessCategoryModel = new Store_BusinessCategoryModel();
    }
    
    /**
     * 列表数据
     * 
     * @access public
     */
    public function lists()
    {
		$page = i('page', 1);
		$rows = i('rows', 500);
		$sort = grid_sort();

        $column_row = array();

        if (-1 != request_int('store_business_category_state_id', -1))
        {
            $column_row['store_business_category_state_id'] = request_int('store_business_category_state_id');
        }


        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();
    
            $column_row['store_id'] = $store_id;
        }
        else
        {
            if($store_id = i('store_id'))
            {
                $column_row['store_id'] = $store_id;
            } 
        }
        


        if($store_name = s('store_name'))
        {   
            $store_rows = Store_BaseModel::getInstance()->find(['store_name:LIKE'=>'%'.$store_name.'%']);
            $column_row['store_id'] = array_column($store_rows, 'store_id');
        }

        if($user_account = s('user_account'))
        {   
            $user_rows = User_BaseModel::getInstance()->find(['user_account:LIKE'=>'%'.$user_account.'%']);
            $user_ids = array_column($user_rows,'user_id');
            $store_rows = Store_BaseModel::getInstance()->find(['user_id'=>$user_ids]);
            $column_row['store_id'] = array_column($store_rows, 'store_id');
        }

		$data = $this->storeBusinessCategoryModel->getLists($column_row, $sort, $page, $rows);


        $data = $this->storeBusinessCategoryModel->fixBusinessCategoryData( $data );
		$this->render('default', $data);
    }
    
    /**
     * 添加
     *
     * @access public
     */
    public function add()
    {
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();
            $data['store_id'] = $store_id;
            $data['store_business_category_state_id'] = 1010;
        }
        else
        {
            $data['store_id']               = i('store_id')                   ; // 店铺id
            $data['store_business_category_commission_rate'] = f('store_business_category_commission_rate'); // 佣金比率   
            $data['store_business_category_state_id'] = 1020;
        }
        
        $data['category_id']            = i('category_id')                ; // 经营类目id      
             
        $data['store_business_category_enable'] = i('store_business_category_enable'); // 是否启用 


        // 查询一下店铺分类是否存在
       
        $where = array();
        $where["category_id"] =  $data['category_id'];
        $where["store_id"] =  $data['store_id']  ;
        $cateInfo = $this->storeBusinessCategoryModel -> find($where);
        if($cateInfo){
               $msg = __('已经添加，不能重复添加');
               $status = 250;
               $data = array();
               $this->render('default', $data, $msg, $status);
               return true ;
        }       


        $store_business_category_id = $this->storeBusinessCategoryModel->add($data, true);

      
        if ($store_business_category_id)
        {
			$msg = __('操作成功');
            $status = 200;
        }
        else
        {
			$msg = __('操作失败');
            $status = 250;
        }

        $data['store_business_category_id'] = $store_business_category_id;
        $data = Product_BaseModel::getInstance()->fixProductCategoryData($data, false);

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除操作
     *
     * @access public
     */
    public function remove()
    {
        $store_business_category_id = i('store_business_category_id');

        //权限判断
        $store_id = Zero_Perm::getStoreId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->storeBusinessCategoryModel->get($store_business_category_id), 'store_id'))
        {
            $flag = $this->storeBusinessCategoryModel->remove($store_business_category_id);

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

        $data['store_business_category_id'][] = $store_business_category_id;

        $this->render('default', $data, $msg, $status);

    }

    /**
     * 修改
     *
     * @access public
     */
    public function edit()
    {
        $data['store_business_category_id'] = i('store_business_category_id') ; // 店铺经营分类id  
    
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();
            $data['store_id'] = $store_id;
        }
        else
        {
            $data['store_id']               = i('store_id')                   ; // 店铺id
        }
        
        $data['category_id']            = i('category_id')                ; // 经营类目id      
        $data['store_business_category_commission_rate'] = f('store_business_category_commission_rate'); // 佣金比率        
        $data['store_business_category_enable'] = i('store_business_category_enable'); // 是否启用        


		$store_business_category_id = $data['store_business_category_id'];
		$data_rs = $data;
        unset($data['store_business_category_id']);

		//权限判断

        //权限判断
        $store_id = Zero_Perm::getStoreId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->storeBusinessCategoryModel->get($store_business_category_id), 'store_id'))
        {
            $flag = $this->storeBusinessCategoryModel->edit($store_business_category_id, $data);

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
        $data_rs['category_name'] = s('text_category_id');
        $this->render('default', $data_rs, $msg, $status);
    }

    public function verify(){
        $data['store_business_category_id'] = i('store_business_category_id') ; // 店铺经营分类id  
        
        $data['store_business_category_state_id'] = i('store_business_category_state_id'); // 是否启用        

        $store_business_category_id = $data['store_business_category_id'];
        $data_rs = $data;
        unset($data['store_business_category_id']);

        //权限判断
        if (Zero_Api_Controller::getPlantformRole())
        {
            $flag = $this->storeBusinessCategoryModel->edit($store_business_category_id, $data);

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

        $this->render('default', $data_rs, $msg, $status); 
    }
           public function verifys(){
      $category_items= $this->storeBusinessCategoryModel->getLists(array('store_business_category_enable'=>1,'store_business_category_state_id'=>"1010"));
     //print_r($category_items);die;
      $data['store_business_category_state_id'] = 1020; // 是否启用   
        //权限判断
      $data_rs = $data;
        if ($category_items['items'])
        {
            foreach ($category_items['items'] as $key => $value) {
                $flag = $this->storeBusinessCategoryModel->edit($value['store_business_category_id'], $data);
            }

                $msg = __('操作成功');
                $status = 200;
       
        }
        else
        {
             $msg = __('操作成功');
                $status = 200;
        }

        $this->render('default', $data_rs, $msg, $status); 
    }

     /**
     * 修改，单一字段。
     *
     * @access public
     */
    public function enable($render = false)
    {
        $enable_name = s('enable_name');
        if (!in_array($enable_name, $this->allowEnableField)) {
            $this->render('default', array(), __("该字段不可使用enable方法修改"), 250);
        }
    
        $this->model = $this->storeBusinessCategoryModel;
        $store_business_category_id = s('store_business_category_id');
        
        //权限判断
        $store_id = Zero_Perm::getStoreId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->storeBusinessCategoryModel->get($store_business_category_id), 'store_id'))
        {
            parent::enable(true);
        }

        
    }





}
?>