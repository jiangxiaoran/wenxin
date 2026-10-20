<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 店铺商品分类控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-28, Javi
 * @request int $store_product_cat_id 
 * @request string $store_product_cat_name 
 * @request int $store_id 
 * @request int $parent_id 
 * @request int $store_product_cat_order
 * @request int $store_product_cat_enable
 */
class Api_Store_ProductCategoryCtl extends Api_Controller
{
    /* @var $storeProductCategoryModel Store_ProductCategoryModel */
    public $storeProductCategoryModel = null;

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

        //$this->storeProductCategoryModel = new Store_ProductCategoryModel();
        $this->storeProductCategoryModel = Store_ProductCategoryModel::getInstance();
        
        $this->model = $this->storeProductCategoryModel;
    }

    /**
     * 店铺商品分类首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 店铺商品分类管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }
    
    public function tree()
    {
    
        $store_id = Zero_Perm::getStoreId();
    
        $page = i('page', 1);
        $rows = i('rows', 500);
        $sort = grid_sort();
    
        $parent_id = i('nodeid', 0);
        $store_product_cat_level = i('n_level', 0);
    
        $data['items']           = $this->storeProductCategoryModel->getCategoryByParentId($store_id, $parent_id, true, $store_product_cat_level);
    
        //$data = $this->baseDistrictModel->getLists(array(), $sort, $page, $rows);
    
        $this->render('default', $data);
    }
    
    public function treeview()
    {
        $column_row = array();
    
        //权限判断
        if (Zero_Api_Controller::getPlantformRole())
        {
            $store_id = i('store_id');
        }
        else
        {
            $store_id = Zero_Perm::getStoreId();
        }
    
        $sort = array('store_product_cat_order'=>'ASC');
    
        $column_row['store_id'] = $store_id;
    
        $rows = $this->storeProductCategoryModel->find($column_row, $sort);
    
    
        $store_category_ids = r('store_category_ids');
        foreach ($rows as $k=>$row)
        {
            if (in_array($row['store_product_cat_id'], $store_category_ids))
            {
                $rows[$k]['state']['checked'] = true;
                $rows[$k]['state']['selected'] = true;
            }
            
            $rows[$k]['name'] = $row['store_product_cat_name'];
        }
    
        $data['items']           = Zero_Utils_Array::arr2tree(array_values($rows), 0, 'nodes');
    
        $this->render('default', $data);
    }
    /**
     * 店铺商品分类列表数据
     * 
     * @access public
     */
    public function lists()
    {
        $store_id = Zero_Perm::getStoreId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();
            $column_row['store_id'] = $store_id;

        }
        $data = $this->storeProductCategoryModel->getLists($column_row, $sort, $page, $rows);
        $this->render('default', $data);
    }
    
    /**
     * 店铺的产品分类信息
     * 
    **/
    public function  listTrees(){
          
        $store_id = Zero_Perm::getStoreId();

        $page = i('page', 1);
        $rows = i('rows', 500);
        $sort = grid_sort();

        $parent_id = i('nodeid', 0);
        $store_product_cat_level = i('n_level', 0);

        $data['items'] = $this->storeProductCategoryModel->getCategoryByParentId($store_id, $parent_id, false, $store_product_cat_level);

        $total = count($data['items']);
        $data['total'] = ceil_r($total / $rows);
        $data['page']  = $page;
        $data['records'] = $total;
        $this->render('default', $data);


    }

    public function lists_new()
    {

        $store_id = Zero_Perm::getStoreId();

        $page = i('page', 1);
        $rows = i('rows', 500);
        $sort = grid_sort();

        $parent_id = i('nodeid', 0);
        $store_product_cat_level = i('n_level', 0);

        $data['items']           = $this->storeProductCategoryModel->getCategoryByParentId($store_id, $parent_id, false, $store_product_cat_level);

        $total = count($data['items']);
        $data['total'] = ceil_r($total / $rows);
        $data['page']  = $page;
        $data['records'] = $total;
        $this->render('default', $data);
    }

    /**
     * 添加店铺商品分类
     *
     * @access public
     */
    public function add()
    {
        $data['store_product_cat_name'] = s('store_product_cat_name')     ; //                 
        $data['store_id']               = i('store_id')                   ; //                 
        $data['parent_id']              = i('parent_id')                  ; //                 
        $data['store_product_cat_order'] = i('store_product_cat_order'); //
        $data['store_product_cat_enable'] = i('store_product_cat_enable')   ; //
        $data['store_product_cat_image'] = s('store_product_cat_image')   ; //

        unset($data['store_product_cat_id']);

     
        if($data['parent_id'] == 0){
             $data['store_product_cat_level'] = 1 ; // 第一等级  
        }
        
        // 查询父类的的判断等级信息
        
        if($data['parent_id'] > 0){
          
          $where = array();
          $where["store_product_cat_id"] =  $data['parent_id']  ;
          $parentCat = $this->storeProductCategoryModel->findOne($where);
          $data['store_product_cat_level'] = $parentCat["store_product_cat_level"] + 1 ;
        }
        

        if($data['store_product_cat_level'] <=3){

        }else{

            $data = array();
            $msg = "不能超过三级分类";
            $status = 250 ;
            return $this->render('default', $data, $msg, $status);
        }
        
        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $data['store_id'] = $store_id;



        if($data['store_product_cat_name']){
            $data['store_product_cat_name'] = trim($data['store_product_cat_name']) ; 
        }else{
            $data = array();
            $msg = "分类名称不能空";
            $status = 250 ;
            return $this->render('default', $data, $msg, $status);
        }
        
        // 查询分类名称是不是存在，
        // 存在就提示重复
        /*$where = array();
        $where["store_product_cat_name"] = $data['store_product_cat_name'] ;
        $where["store_id"] = $data['store_id'] ;
        $procatCat = $this->storeProductCategoryModel->findOne($where);
        if($procatCat){
            $data = array();
            $msg = "分类名称已经存在";
            $status = 250 ;
            return $this->render('default', $data, $msg, $status);
        }*/


        $store_product_cat_id = $this->storeProductCategoryModel->add($data, true);

        if ($store_product_cat_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['store_product_cat_id'] = $store_product_cat_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除店铺商品分类
     *
     * @access public
     */
    public function remove()
    {
        $store_product_cat_id_str = s('store_product_cat_id'); // ","分割
        $store_product_cat_id_row = explode(',', $store_product_cat_id_str);

        //权限判断
        $store_id = Zero_Perm::getStoreId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->storeProductCategoryModel->get($store_product_cat_id_row), 'store_id'))
        {
            $flag = $this->storeProductCategoryModel->remove($store_product_cat_id_row);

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

        $data['store_product_cat_id'] = $store_product_cat_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改店铺商品分类
     *
     * @access public
     */
    public function edit()
    {
        $store_id = Zero_Perm::getStoreId();
        $data['store_product_cat_id']   = i('store_product_cat_id')       ; //                 
        $data['store_product_cat_name'] = s('store_product_cat_name')     ; //                 
        $data['store_id']               = $store_id                   ; //
        $data['parent_id']              = i('parent_id')                  ; //                 
        $data['store_product_cat_order'] = i('store_product_cat_order'); //
        $data['store_product_cat_enable'] = i('store_product_cat_enable')   ; //
        $data['store_product_cat_image'] = s('store_product_cat_image')   ; //


        $store_product_cat_id = $data['store_product_cat_id'];
        $data_rs = $data;
        unset($data['store_product_cat_id']);

        //权限判断
        if (Zero_Perm::checkDataRights($store_id, $rows=$this->storeProductCategoryModel->get($store_product_cat_id), 'store_id'))
        {
            $flag = $this->storeProductCategoryModel->edit($store_product_cat_id, $data);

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
    
}
