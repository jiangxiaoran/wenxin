<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 商品分类-分类强调区别, 类型强调共性模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2016-12-31, Javi
 * @version    1.0
 * @todo
 */
class BenLai_ProductCategoryModel extends Zero_Model
{
    public $_cacheName       = 'base';
    public $_tableName       = 'benlai_product_category';
    public $_tablePrimaryKey = 'category_id';
    public $_useCache        = false;

    public $fieldType = array();

    public $_multiCond = array(
        'benlai_product_category_cond' => array(
            'parent_id'     => null,
            'category_name' => null,
            'category_id'   => null,
            'level'         => null,
        )
    );

    public $_validateRules = array(
        'integer' => array('category_id', 'parent_id', 'level')
    );

    public $_validateLabels= array();

    public function __construct(&$db_id='shop_data', &$user=null)
    {
        $this->_useCache  = true;
        $this->_tabelPrefix  = TABLE_SHOP_DATA_PREFIX;
        parent::__construct($db_id, $user);
    }

    public function getLists($column_row=array(), $sort=array(), $page=1, $rows=500)
    {
        $data = $this->lists($column_row, $sort, $page, $rows);
        return $data;
    }

    /**
     * 同步一、二、三级商品分类
     */
    public function syncCategory()
    {
        $api = new BenLai_Api();
        // 获取一级分类
        $level1Res = $api->request('/api/v2/category/categoryone', [], 'GET');
        if (!$level1Res || $level1Res['code'] !== 0 || empty($level1Res['value']['category_list'])) {
            return false;
        }

        foreach ($level1Res['value']['category_list'] as $cat1) {
            $this->saveCategory($cat1['category_id'], $cat1['category_name'], $cat1['parent_id'], $cat1['level']);

            // 获取二级分类
            $level2Res = $api->request('/api/v2/category/categorytwo', ['category_id' => $cat1['category_id']], 'GET');
            if (!$level2Res || $level2Res['code'] !== 0 || empty($level2Res['value']['category_list'])) {
                continue;
            }

            foreach ($level2Res['value']['category_list'] as $cat2) {
                $this->saveCategory($cat2['category_id'], $cat2['category_name'], $cat2['parent_id'], $cat2['level']);

                // 获取三级分类
                $level3Res = $api->request('/api/v2/category/categorythree', ['category_id' => $cat2['category_id']], 'GET');
                if (!$level3Res || $level3Res['code'] !== 0 || empty($level3Res['value']['category_list'])) {
                    continue;
                }

                foreach ($level3Res['value']['category_list'] as $cat3) {
                    $this->saveCategory($cat3['category_id'], $cat3['category_name'], $cat3['parent_id'], $cat3['level']);
                }
            }
        }
        return true;
    }

    /**
     * 分类数据保存，存在更新，不存在新增
     */
    private function saveCategory($category_id, $category_name, $parent_id, $level)
    {
        $data = compact('category_id','category_name','parent_id','level');
        $this->save($data);
    }

}