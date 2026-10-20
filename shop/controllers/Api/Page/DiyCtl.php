<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 页面控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-05-23, Javi
 * @request int $id
 * @request string $name 模块名称
 * @request int $store_id 所属店铺
 * @request int $store_id 所属用户
 * @request int $subsite_id 所属分站Id:0-总站
 */
class Api_Page_DiyCtl extends Api_Controller
{
    /* @var $pageDiyModel Page_DiyModel */
    public $pageDiyModel = null;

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
        $this->pageDiyModel = Page_DiyModel::getInstance();
        $this->model = $this->pageDiyModel;
    }

    /**
     * 页面首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 页面管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 页面列表数据
     *
     * @access public
     */
    public function lists()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();
        $column_row = array();
        $column_row['type'] = i('type', 1);

        if( Zero_Perm::getSubsiteId() ){
            $column_row['subsite_id'] = Zero_Perm::getSubsiteId();
        }

        $data = $this->pageDiyModel->getLists($column_row, $sort, $page, $rows);
        $this->render('default', $data);
    }

    /**
     * 读取页面
     *
     * @access public
     */
    public function get()
    {
        $id = i('id');
        $row = $this->pageDiyModel->getOne($id);
        $this->render('default', $row);
    }

    /**
     * 添加页面
     *
     * @access public
     */
    public function add()
    {
        $data['name']              = s('name')                  ; // 模块名称
        $data['type']              = i('type',1)             ; // 所属分站Id:0-总站
        if( Zero_Perm::getSubsiteId() ){
            $data['subsite_id'] = Zero_Perm::getSubsiteId();
        }
        if(!$data['type']){
            $data['type'] = 1;
        }
        unset($data['id']);
        $id = $this->pageDiyModel->add($data, true);
        if ($id)
        {
            $data = $this->pageDiyModel->getOne($id);
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }
        $data['id'] = $id;
        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除页面
     *
     * @access public
     */
    public function remove()
    {
        $id = s('id');
        $row = $this->pageDiyModel->getOne($id);

        if ($row['buildin'])
        {
            $msg = __('系统内置数据，不可以删除！');
            $status = 250;
        }
        else
        {
            $flag = $this->pageDiyModel->remove($id);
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
        }
        $data['id'][] = $id;
        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改页面
     *
     * @access public
     */
    public function edit()
    {
        $data['id']                = s('id')                    ; //
        $data['name']              = s('name')                  ; // 模块名称
        $id = $data['id'];
        $data_rs = $data;
        unset($data['id']);
        $flag = $this->pageDiyModel->edit($id, $data);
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

        $this->render('default', $data_rs, $msg, $status);
    }
    
     /**
     * 修改，单一字段。
     *
     * @access public
     */
    public function editEnable()
    {
        $data['id'] = s('id');
        $data['enabled'] = i('enabled');
        $data_rs = $data;
        $id = $data['id'];
        unset( $data['id'] );
        $flag = $this->pageDiyModel->edit($id,$data);
        if ($flag !== false) {
            $msg    = __('操作成功');
            $status = 200;
        } else {
            $msg    = __('操作失败');
            $status = 250;
        }
        $this->render('default', $data_rs, $msg, $status);
    }

    public function editData(){
        $id = i('id');
        $data['data'] = r('data');
        $data['banner'] = r('banner');
        $flag = $this->pageDiyModel->edit($id,$data);
        if ($flag !== false) {
            $msg    = __('操作成功');
            $status = 200;
        } else {
            $msg    = __('操作失败');
            $status = 250;
        }
        $this->render('default', $data, $msg, $status);
    }

    /**
     * 获取商品数据
     */
    public function getProduct(){
        $page = i('page', 1);
        $rows = i('rows', 500);
        $cond_row = [];
        $sort  = ['product_id' => 'desc'];
        if ($product_name = s('product_name')) {
            $cond_row['product_name:LIKE'] =  '%' . $product_name . '%';
        }
        if ( $brand_id = i('brand_id')) {
            $cond_row['brand_id'] = request_int('brand_id');
        }
        if( $store_id = i('store_id') ){
            $cond_row['store_id'] = $store_id;
        }
        if( $category_id = i('category_id') ){
            $cond_row['category_ids:FIND_IN_SET'] = $category_id;
        }
        if( $activity_type_id = i('activity_type_id') ){
            $column_row['activity_type_id'] = $activity_type_id;
            $column_row['activity_state'] = 1;
            $column_row['activity_starttime:<='] = get_datetime();
            $column_row['activity_endtime:>='] = get_datetime();
            if($activity_remark = s('activity_remark')){
                $column_row['activity_remark'] = $activity_remark;
            }
            $store_activity_rows = Store_ActivityBaseModel::getInstance()->find($column_row);
            $store_activity_id_rows = array_column_unique($store_activity_rows,'activity_id');
            $store_activity_item_rows = Store_ActivityItemModel::getInstance()->find(['activity_id' =>$store_activity_id_rows]);
            $product_id_row = array_column($store_activity_item_rows,'product_id');
            $cond_row['product_id:IN'] = $product_id_row;
            $store_activity_item_data = [];
            foreach ($store_activity_item_rows as $key => $store_activity_item_row){
                $store_activity_item_data[$store_activity_item_row['product_id']] = $store_activity_item_row + (array)$store_activity_rows[$store_activity_item_row['activity_id']];
            }
            if($activity_type_id == StateCode::ACTIVITY_TYPE_GROUPBOOKING){
                $group_rule_rows = Activity_GroupbookingRuleModel::getInstance()->find(['activity_id' => $store_activity_id_rows]);
                $group_rule_data = [];
                foreach ($group_rule_rows as $key => $group_rule_row){
                    $group_rule_data[$group_rule_row['activity_id']] = $group_rule_row;
                }
                foreach ($store_activity_item_data as $key => $store_activity_item_val){
                    $store_activity_item_data[$key] = $store_activity_item_val + (array)$group_rule_data[$store_activity_item_val['activity_id']];
                }
            }
        }
        $cond_row['product_verify_id'] = StateCode::PRODUCT_VERIFY_PASSED; //前台展示的商品必须是审核通过的
        $cond_row['store_is_open'] = 1;            //有效店铺

        if($product_type = i('product_type')){
            $cond_row['product_type'] = $product_type;
        }

        if (Zero_Perm::getStoreId()) {
            $store_id = Zero_Perm::getStoreId();
            $column_row['store_id'] = $store_id;
        }

        if($product_is_popular = i('product_is_popular')){
            $sort = ['product_sale_num' => 'DESC'];
        }
        if($product_is_new = i('product_is_new')){
            $sort = ['product_add_time' => 'DESC'];
        }
        $data = Product_IndexModel::getInstance()->getLists($cond_row, $sort, $page, $rows);
        if($data['items']) {
            $ids = array_column_unique($data['items'], 'product_id');
            $product_info_rows = Product_InfoModel::getInstance()->get($ids);
            $product_base_rows = Product_BaseModel::getInstance()->get($ids);
            foreach ($data['items'] as $id=>$product_row) {
                $data['items'][$id] = $product_row + (array)$product_info_rows[$product_row['product_id']]+(array)$product_base_rows[$product_row['product_id']];
            }
        }
        $this->render('default', $data);
    }
  
}
