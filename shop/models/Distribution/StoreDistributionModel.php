<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 平台推广员模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-03-05, Javi
 * @version    1.0
 * @todo
 */
class Distribution_StoreDistributorModel extends Zero_Model
{
    public $_cacheName       = 'user';
    public $_tableName       = 'distribution_store_distributor';
    public $_tablePrimaryKey = 'store_distributor_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'distribution_store_distributor_cond'=>array(
            'store_id' => null,
            'distributor_id'=>null, 
            'distributor_parent_id'=>null, 
            'distributor_enable'=>null
        )
    );

    public $_validateRules = array('integer'=>array('store_distributor_id', 'store_id', 'distributor_id', 'distributor_level_id','distributor_parent_id','distributor_enable'),'date'=>array('store_distributor_time'));

    public $_validateLabels= array();


    /**
     * @param string $db_id
     * @param string $user User Object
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

    


}

