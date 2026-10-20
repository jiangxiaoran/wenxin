<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Base_ProductTypeCtl extends AdminController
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
        $data = $this->getUrl('Base_ProductType', 'get');

        $this->baseProductCategoryModel = new Base_ProductCategoryModel();
        $Product_BaseModel = Product_BaseModel::getInstance();

        $category_rows           = $this->baseProductCategoryModel->getCategoryByParentId();
        $rows          = $category_rows;

        $rows = $Product_BaseModel->fixProductTypeDate($rows);

        if ($rows) {
            $type_ids = array_column_unique($rows, 'type_id');

            $product_type_rows = Base_ProductTypeModel::getInstance()->get($type_ids);

            foreach ($rows as $key=>$row) {
                $rows[$key]['type_name'] = $product_type_rows[$row['type_id']] ? $product_type_rows[$row['type_id']]['type_name'] : __('(无)');
            }

        }
        $data['data']['row']=$rows;

        $this->render('manage', $data['data'], $data['msg'], $data['status']);
    }


    /**
     *
     */
    public function getTypeBrandList()
    {
        $store_id = Zero_Perm::getStoreId();

        $type_id    = i('type_id');

        $page = i('page', 1);
        $rows = i('rows', 500);
        $sort = grid_sort();

        $column_row = array();

        $type_row = Base_ProductTypeModel::getInstance()->getOne($type_id);

        $brand_id_row = $type_row['type_brand_ids'];

        $column_row['brand_id'] = $brand_id_row;

        if($brand_name = s('brand_name')){
            $brand_ids = Base_ProductBrandModel::getInstance()->findKey(array('brand_name:LIKE'=>"%".$brand_name."%"));
            if($brand_ids){
                $column_row['brand_id'] = array_intersect($brand_ids, $brand_id_row);
            }
        }

        $data = Base_ProductBrandModel::getInstance()->getLists($column_row, array('brand_id'=>"ASC"), $page, $rows);

        if ($data['items'])
        {
            $category_ids = array_column($data['items'], 'category_id');
            if($category_ids){
                $Base_ProductCategoryModel = new Base_ProductCategoryModel();
                $category_rows             = $Base_ProductCategoryModel->get($category_ids);
                $category_names = array_column($category_rows, 'category_name','category_id');

                foreach ($data['items'] as $key=>$row) {
                    $data['items'][$key]['category_name'] = isset($category_names[$row['category_id']])?$category_names[$row['category_id']]:"未分类";
                }
            }

        }


        $this->render('default', $data);

    }


    /**
     *
     */
    public function getBrandList()
    {
        $store_id = Zero_Perm::getStoreId();

        $type_id    = i('type_id');

        $page = i('page', 1);
        $rows = i('rows', 500);
        $sort = grid_sort();

        $column_row = array();

        $type_row = Base_ProductTypeModel::getInstance()->getOne($type_id);

        $brand_id_row = $type_row['type_brand_ids'];

        $column_row['brand_id:NOT IN'] = $brand_id_row;

        if($brand_name = s('name')){
            $brand_ids = Base_ProductBrandModel::getInstance()->findKey(array('brand_name:LIKE'=>"%".$brand_name."%"));
            if($brand_ids){
                $column_row['brand_id'] = $brand_ids;
            }
        }

        $data = Base_ProductBrandModel::getInstance()->getLists($column_row, array('brand_id'=>"ASC"), $page, $rows);

        if ($data['items'])
        {
            $category_ids = array_column($data['items'], 'category_id');
            if($category_ids){
                $Base_ProductCategoryModel = new Base_ProductCategoryModel();
                $category_rows             = $Base_ProductCategoryModel->get($category_ids);
                $category_names = array_column($category_rows, 'category_name','category_id');

                foreach ($data['items'] as $key=>$row) {
                    $data['items'][$key]['category_name'] = isset($category_names[$row['category_id']])?$category_names[$row['category_id']]:"未分类";
                }
            }

        }


        $this->render('default', $data);

    }


    public function saveTypeBindBrand(){
        $type_id        = i('type_id')                    ; //类型ID
        $add_brand_ids  = r('brand_id')                   ; //本次要绑定的品牌

        if(!$type_id){
            throw new Exception('参数有误');
        }

        if(empty($add_brand_ids)){
            throw new Exception('请选择绑定的品牌');
        }

        $type_row = Base_ProductTypeModel::getInstance()->getOne($type_id);

        //已经绑定的品牌
        $type_brand_ids = $type_row['type_brand_ids'];


        // 合并
        $brand_ids = array_merge($type_brand_ids, $add_brand_ids);
        // 去重
        $brand_ids = array_unique($brand_ids);
        // 重置数组下标（可选，避免索引不连续）
        $brand_ids = array_values($brand_ids);

        $flag = Base_ProductTypeModel::getInstance()->edit($type_id, array('type_brand_ids'=>$brand_ids));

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
        $data_rs = Base_ProductTypeModel::getInstance()->getOne($type_id);
        $this->render('default', $data_rs, $msg, $status);
    }



    public function delTypeBindBrand(){
        $type_id        = i('type_id');
        $del_brand_ids  = r('brand_id'); // 本次要删除的品牌id

        if(!$type_id){
            throw new Exception('参数有误');
        }

        if(empty($del_brand_ids)){
            throw new Exception('请选择绑定的品牌');
        }

        $type_row = Base_ProductTypeModel::getInstance()->getOne($type_id);
        //已经绑定的品牌（数据库取出，数组）
        $type_brand_ids = $type_row['type_brand_ids'];
        // 兼容前端传入：逗号字符串 / 数组
        if (!is_array($del_brand_ids)) {
            $del_brand_ids = array_filter(explode(',', $del_brand_ids), 'strlen');
        }
        // 转为统一类型，防止数字字符串和数字匹配失效
        $type_brand_ids = array_map('strval', $type_brand_ids);
        $del_brand_ids  = array_map('strval', $del_brand_ids);

        // 核心：取差集 = 原有数组 - 需要删除的id
        $brand_ids = array_diff($type_brand_ids, $del_brand_ids);
        // 重置索引，避免json变成对象
        $brand_ids = array_values($brand_ids);
        // 如果数据库要求int类型，取消下面注释转整型
        // $brand_ids = array_map('intval', $brand_ids);

        $flag = Base_ProductTypeModel::getInstance()->edit($type_id, array('type_brand_ids'=>$brand_ids));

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
        $data_rs = Base_ProductTypeModel::getInstance()->getOne($type_id);
        $this->render('default', $data_rs, $msg, $status);
    }



}
?>