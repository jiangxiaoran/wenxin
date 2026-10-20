<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 品牌 - 540控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-09-26, Javi
 * @request int $brand_id 品牌编号
 * @request string $brand_name 品牌名称
 * @request string $brand_name_pinyin 品牌拼音
 * @request string $brand_initial 首字母
 * @request string $brand_desc 品牌描述
 * @request int $category_id 所属分类:一级分类即可
 * @request int $brand_show_type 展示方式(ENUM):1-图片; 2-文字  | 在“全部品牌”页面的展示方式，如果设置为“图片”则显示该品牌的“品牌图片标识”，如果设置为“文字”则显示该品牌的“品牌名”
 * @request string $brand_image 品牌LOGO
 * @request int $brand_recommend 是否推荐(ENUM):1-是; 0-否
 * @request int $brand_enable 是否启用(ENUM):1-启用; 0-禁用
 * @request int $store_id 店铺id
 * @request int $brand_apply 品牌申请(ENUM):0-申请中; 1-通过 | 申请功能是会员使用，系统后台默认为1
 */
class Api_Base_ProductBrandCtl extends Api_Controller
{
    /* @var $baseProductBrandModel Base_ProductBrandModel */
    public $baseProductBrandModel = null;
    public $allowEnableField = array("brand_enable");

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

        //$this->baseProductBrandModel = new Base_ProductBrandModel();
        $this->baseProductBrandModel = Base_ProductBrandModel::getInstance();
        
        $this->model = $this->baseProductBrandModel;
    }


    /**
     * 品牌 - 540列表数据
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

        if($brand_name = s('brand_name')){
            $column_row['brand_name:LIKE'] = "%".$brand_name."%";
        }

        $data = $this->baseProductBrandModel->getLists($column_row, $sort, $page, $rows);

        $data['items'] = Product_BaseModel::getInstance()->fixProductCategoryData($data['items']);
        $data['items'] = Store_BaseModel::getInstance()->fixStoreData($data['items']);

        $this->render('default', $data);
    }
    
    /**
     * 列表数据
     *
     * @access public
     */
    public function category()
    {
        $data = $this->baseProductBrandModel->find(array(), array(), 1, 50000);
        
        $category_id_row = array_column($data, 'category_id');
        
        $category_rows = array();
        
        if ($category_id_row)
        {
            $Base_ProductCategoryModel = new Base_ProductCategoryModel();
            $category_rows             = $Base_ProductCategoryModel->get($category_id_row);
        }
        
        /*
        $type_id = i('type_id');

        $Base_ProductTypeSpecRelModel = new Base_ProductTypeSpecRelModel();
        $type_spec_rows = $Base_ProductTypeSpecRelModel->find(array('type_id'=>$type_id));
        */
        
        $this->render('default', array(
            'brand_rows' => $data,
            'category_rows' => $category_rows
        ));
    }
    
    
    /**
     * 读取品牌 - 540
     * 
     * @access public
     */
    public function get()
    {
        $brand_id_row = id('brand_id'); //品牌编号

        $rows = $this->baseProductBrandModel->get($brand_id_row);

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();
    
            if (!Zero_Perm::checkDataRights($store_id, $rows, 'store_id'))
            {
                $rows = array();
            }
        }
        

        $this->render('default', $rows);
    }

    /**
     * 添加品牌 - 540
     *
     * @access public
     */
    public function add()
    {
        $data['brand_id']               = i('brand_id')                   ; // 品牌编号        
        $data['brand_name']             = s('brand_name')                 ; // 品牌名称
        //
        $data['brand_name_pinyin']      = Text_Pinyin::pinyin($data['brand_name'])          ; // 品牌拼音
        $data['brand_initial']          = $data['brand_name_pinyin'][0]              ; // 首字母
        //
        $data['brand_desc']             = s('brand_desc')                 ; // 品牌描述        
        $data['category_id']            = i('category_id')                ; // 所属分类:一级分类即可
        $data['brand_show_type']        = i('brand_show_type')            ; // 展示方式(ENUM):1-图片; 2-文字  | 在“全部品牌”页面的展示方式，如果设置为“图片”则显示该品牌的“品牌图片标识”，如果设置为“文字”则显示该品牌的“品牌名”
        $data['brand_image']            = s('brand_image')                ; // 品牌LOGO        
        $data['brand_recommend']        = i('brand_recommend')            ; // 是否推荐(ENUM):1-是; 0-否
        $data['brand_enable']           = i('brand_enable')               ; // 是否启用(ENUM):1-启用; 0-禁用
        
        $data['brand_apply']            = i('brand_apply')               ; // 品牌申请(ENUM):0-申请中; 1-通过 | 申请功能是会员使用，系统后台默认为1
        if (!Zero_Api_Controller::getPlantformRole()){
            $data['brand_apply'] = 0;
        }
        unset($data['brand_id']);

        //权限判断
        if (Zero_Api_Controller::getPlantformRole()){
            $data['store_id'] = i('store_id');
        } else {
            $store_id = Zero_Perm::getStoreId();
            if ($store_id) {
                $data['store_id'] = $store_id;
            }
        }


        $brand_id = $this->baseProductBrandModel->add($data, true);



        // 添加分类名称
        // 
        $category_ids = $data['category_id'] ;
        if($category_ids){
           $category_rows = Base_ProductCategoryModel::getInstance()->getOne($category_ids);
           $data['category_name'] = $category_rows["category_name"] ? $category_rows["category_name"] :  __('（无）');
        }

        


        if ($brand_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['brand_id'] = $brand_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除品牌 - 540
     *
     * @access public
     */
    public function remove()
    {
        $brand_id_row = id('brand_id'); //品牌编号

        //权限判断
        $store_id = Zero_Perm::getStoreId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->baseProductBrandModel->get($brand_id_row), 'store_id'))
        {
            $flag = $this->baseProductBrandModel->remove($brand_id_row);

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

        $data['brand_id'] = $brand_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改品牌 - 540
     *
     * @access public
     */
    public function edit()
    {
        $data['brand_id']               = i('brand_id')                   ; // 品牌编号        
        $data['brand_name']             = s('brand_name')                 ; // 品牌名称        
    
        $data['brand_name_pinyin']      = Text_Pinyin::pinyin($data['brand_name'])          ; // 品牌拼音
        $data['brand_initial']          = $data['brand_name_pinyin'][0]              ; // 首字母
        
        $data['brand_desc']             = s('brand_desc')                 ; // 品牌描述        
        $data['category_id']            = i('category_id')                ; // 所属分类:一级分类即可
        $data['brand_show_type']        = i('brand_show_type')            ; // 展示方式(ENUM):1-图片; 2-文字  | 在“全部品牌”页面的展示方式，如果设置为“图片”则显示该品牌的“品牌图片标识”，如果设置为“文字”则显示该品牌的“品牌名”
        $data['brand_image']            = s('brand_image')                ; // 品牌LOGO        
        $data['brand_recommend']        = i('brand_recommend')            ; // 是否推荐(ENUM):1-是; 0-否
        $data['brand_enable']           = i('brand_enable')               ; // 是否启用(ENUM):1-启用; 0-禁用
        
        $data['brand_apply']            = i('brand_apply')                ; // 品牌申请(ENUM):0-申请中; 1-通过 | 申请功能是会员使用，系统后台默认为1


        $brand_id = $data['brand_id'];
        $data_rs = $data;
        unset($data['brand_id']);

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->baseProductBrandModel->get($brand_id), 'store_id'))
        {
            $flag = $this->baseProductBrandModel->edit($brand_id, $data);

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



        // 添加分类名称
        // 
        $category_ids = $data['category_id']  ;
        if($category_ids){
           $category_rows = Base_ProductCategoryModel::getInstance()->getOne($category_ids);
           $data_rs['category_name'] = $category_rows["category_name"] ? $category_rows["category_name"] :  __('（无）');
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
    
        
        $this->model = $this->baseProductBrandModel;
        $brand_id = s('brand_id');
        
        //权限判断
        $store_id = Zero_Perm::getStoreId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->baseProductBrandModel->get($brand_id), 'store_id'))
        {
            parent::enable(true);
        }
    }
}
