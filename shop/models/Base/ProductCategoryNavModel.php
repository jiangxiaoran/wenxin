<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 商品类别导航-首页分类使用模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-07-18, Javi
 * @version    1.0
 * @todo
 */
class Base_ProductCategoryNavModel extends Zero_Model
{
    public $_cacheName       = 'base';
    public $_tableName       = 'base_product_category_nav';
    public $_tablePrimaryKey = 'category_id';
    public $_useCache        = false;

    public $fieldType = array('category_ids_recommend'=>'JSON', 'brand_ids_recommend'=>'JSON', 'category_nav_adv'=>'JSON', 'item_ids_recommend'=>'JSON');

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'base_product_category_nav_cond'=>array(
            'category_type' => null
        )
    );

    public $_validateRules = array('integer'=>array('category_id'), 'array'=>array('category_ids_recommend', 'brand_ids_recommend', 'category_nav_adv'));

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

        return $data;
    }

    public function editCat($category_id, $data)
    {

        $rs_row = array();

        if(isset($data['category_ids']))
        {
            $data['category_ids_recommend'] = Base_ProductCategoryModel::getInstance()->getCategoryTree($category_id);

            foreach($data['category_ids_recommend'] as $k => $cat)
            {

                if(!in_array($cat['category_id'], $data['category_ids']))
                {
                    unset($data['category_ids_recommend'][$k]);
                }
                else
                {
                    unset($data['category_ids_recommend'][$k]['category_parent_id']);
                    unset($data['category_ids_recommend'][$k]['type_id']);
                    unset($data['category_ids_recommend'][$k]['category_virtual_enable']);
                    unset($data['category_ids_recommend'][$k]['category_show_type']);
                    unset($data['category_ids_recommend'][$k]['category_commission_rate']);
                    unset($data['category_ids_recommend'][$k]['category_order']);
                    unset($data['category_ids_recommend'][$k]['category_level']);
                    unset($data['category_ids_recommend'][$k]['category_is_leaf']);
                }

                foreach($cat['sub'] as $key => $sub)
                {
                    if(!in_array($sub['category_id'], $data['category_ids']))
                    {

                        unset($data['category_ids_recommend'][$k]['sub'][$key]);
                    }
                    else
                    {
                        unset($data['category_ids_recommend'][$k]['sub'][$key]['category_parent_id']);
                        unset($data['category_ids_recommend'][$k]['sub'][$key]['type_id']);
                        unset($data['category_ids_recommend'][$k]['sub'][$key]['category_virtual_enable']);
                        unset($data['category_ids_recommend'][$k]['sub'][$key]['category_show_type']);
                        unset($data['category_ids_recommend'][$k]['sub'][$key]['category_commission_rate']);
                        unset($data['category_ids_recommend'][$k]['sub'][$key]['category_order']);
                        unset($data['category_ids_recommend'][$k]['sub'][$key]['category_level']);
                        unset($data['category_ids_recommend'][$k]['sub'][$key]['category_is_leaf']);
                    }

                }

            }

            foreach($data['category_ids_recommend'] as $key => $v)
            {
                if(empty($v['sub']))
                {
                    unset($data['category_ids_recommend'][$key]);
                }

            }

            unset($data['category_ids']);


        }
        file_put_contents("88.txt",$category_id);
        $flag = $this->edit($category_id, $data);

        if (false === check_rs($flag, $rs_row))
        {
            throw new Zero_Exception_Db(__('修改失败!'));
        }

        return $data;

    }

}