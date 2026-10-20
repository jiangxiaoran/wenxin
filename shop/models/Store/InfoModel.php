<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 店铺-用户可以多店铺-需要分模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-08, Javi
 * @version    1.0
 * @todo
 */
class Store_InfoModel extends Zero_Model
{
    public $_cacheName       = 'store';
    public $_tableName       = 'store_info';
    public $_tablePrimaryKey = 'store_id';
    public $_useCache        = false;

    public $fieldType = array('store_deliver_region'=>'DOT', 'store_slide'=>'JSON','wap_store_slide'=>'JSON');

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'store_info_cond'=>array(
            'store_id' => null
        )
    );

    public $_validateRules = array('integer'=>array('store_id', 'store_settlement_cycle', 'store_is_renovation', 'store_free_shipping', 'store_info_state', 'store_payment_state', 'store_points', 'store_favorite_num', 'store_sales_num', 'store_comment_num'), 'array'=>array('store_deliver_region'), 'date'=>array('store_start_time', 'store_end_time'), 'numeric'=>array('store_praise_rate', 'store_desccredit', 'store_servicecredit', 'store_deliverycredit'));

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

    
    public function getOne($table_primary_key_value=null, $key_row=null, $sort_row=array())
    {
        $row = parent::getOne($table_primary_key_value, $key_row, $sort_row);
    
        $row['store_workingtime'] = $row['store_opening_hours'] . ' ~ ' . $row['store_close_hours'];
        
        return $row;
    }

}

