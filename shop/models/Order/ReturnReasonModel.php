<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 退货原因模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-09-19, Javi
 * @version    1.0
 * @todo
 */
class Order_ReturnReasonModel extends Zero_Model
{
    public $_cacheName       = 'order';
    public $_tableName       = 'order_return_reason';
    public $_tablePrimaryKey = 'return_reason_id';
    public $_useCache        = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'order_return_reason_cond'=>array(
        )
    );

    public $_validateRules = array('integer'=>array('return_reason_id', 'return_reason_sort'));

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
    
    
    
    public static function fixData(&$rows)
    {
        if (Zero_Utils_Array::isMultiple($rows))
        {
            $ids = array_column_unique($rows, 'return_reason_id');
    
            if ($ids)
            {
                $reason_rows = self::getInstance()->get($ids);
        
                foreach ($rows as $id=>$row)
                {
                    if (isset($row['return_reason_id']))
                    {
                        $rows[$id]['return_reason_name'] = $reason_rows[$row['return_reason_id']]['return_reason_name'];
                    }
                }
            }
        }
        else
        {
            $ids = $rows['return_reason_id'];
            
            if ($ids)
            {
                $reason_rows = self::getInstance()->get($ids);
    
                if (isset($rows['return_reason_id']))
                {
                    $rows['return_reason_name'] = $reason_rows[$rows['return_reason_id']]['return_reason_name'];
                }
            }
        }
        
        return $rows;
    }
}
