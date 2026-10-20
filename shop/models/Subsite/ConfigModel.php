<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 店铺参数设置模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-07-24, Javi
 * @version    1.0
 * @todo
 */
class Subsite_ConfigModel extends Zero_Model
{
    public $_cacheName       = 'subsite';
    public $_tableName       = 'subsite_config';
    public $_tablePrimaryKey = 'subsite_id';
    public $_useCache        = false;
    
    public $fieldType = array();
    
    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'subsite_config_cond'=>array(
            'subsite_settle_next_time'=>null,
            'subsite_id' =>null,
        )
    );
    
   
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


    public static function val($subsite_id, $key=null)
    {
        if ($row = self::registry($subsite_id, array()))
        {
        
        }
        else
        {
            $row                      = self::getInstance()->getOne($subsite_id);
            self::$registry[$subsite_id] = $row;
        }
    
        if ($key)
        {
            return $row[$key];
        }
        else
        {
            return $row;
        }
    }


    /**
     * 结算周期 - sc_inventory_agent_show_type 0
     *
     * @param  int $subsite_id 店铺Id
     * @access public
     */
    public static function getSettleCircle($subsite_id)
    {
        $subsite_settle_circle = self::val($subsite_id, 'subsite_settle_circle');
        
        if (!$subsite_settle_circle)
        {
            $subsite_settle_circle = 30;
        }
        
        return $subsite_settle_circle;
    }
    
    public static function getSettleTime($subsite_id)
    {
        $sc_settle_time = self::val($subsite_id, 'subsite_settle_last_time');
        
        if (!$sc_settle_time)
        {
            $sc_settle_time = strtotime(' -1 month ');
        }
        
        return $sc_settle_time;
    }
    
    
    public static function getNextSettleTime($subsite_id)
    {
        $sc_settle_time = self::val($subsite_id, 'subsite_settle_next_time');
        
        if (!$sc_settle_time)
        {
            $sc_settle_time = time();
        }
        
        return $sc_settle_time;
    }

}