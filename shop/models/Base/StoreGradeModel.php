<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 店铺等级模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-22, Javi
 * @version    1.0
 * @todo
 */
class Base_StoreGradeModel extends Zero_Model
{
    public $_cacheName       = 'base';
    public $_tableName       = 'base_store_grade';
    public $_tablePrimaryKey = 'store_grade_id';
    public $_useCache        = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'base_store_grade_cond'=>array(
          'store_grade_name'=>null,
          'store_grade_fee'=>null,
          'store_grade_desc'=>null,
          'store_grade_product_limit'=>null,
          'store_grade_album_limit'=>null,
          'store_grade_template'=>null,
          'store_grade_function_id'=>null,
          'store_grade_sort'=>null,
          'store_grade_image'=>null,
        )
    );

    public $_validateRules = array('integer'=>array('store_grade_id', 'store_grade_product_limit', 'store_grade_album_limit', 'store_grade_sort'), 'numeric'=>array('store_grade_fee'));

    public $_validateLabels= array();


    /**
     * @param string $user  User Object
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id='shop_data', &$user=null)
    {
        $this->_useCache  = true;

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

    public function fixStoreGrade($rows)
    {
        if ($rows) {
            $store_grade_ids = array_column_unique($rows, 'store_grade_id');
            $grade_rows = $this->get($store_grade_ids);
            foreach ($rows as $key=>$row) {
                $rows[$key] = array_merge($row ,$grade_rows[$row['store_grade_id']]);
            }
        }

        return $rows;
    }
}
