<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 物流 = shop_store_express模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-03-08, Javi
 * @version    1.0
 * @todo
 */
class Store_ExpressLogisticsModel extends Zero_Model
{
    public $_cacheName       = 'store';
    public $_tableName       = 'store_express_logistics';
    public $_tablePrimaryKey = 'logistics_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'store_express_logistics_cond'=>array(
            'store_id'             => null,
            'chain_id'             => null,
            'logistics_is_enable'  => null,
            'logistics_is_default' => null,
            'logistics_id'=>null
        )
    );

    public $_validateRules = array('integer'=>array('logistics_id', 'store_id', 'logistics_number', 'logistics_state', 'express_id', 'waybill_tpl_id', 'logistics_is_default', 'fee_type', 'logistics_is_enable'));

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

    public function setEnabledExpress($logistics_id_row, $store_id)
    {
        $rs_row = array();
        $flag = false;

        //$store_id
        $column_row = array('store_id' => $store_id, 'logistics_is_enable' => 1);
        $user_default_delivery_ids = $this->findKey($column_row, array());


        if ($user_default_delivery_ids) {
            $data = array('logistics_is_enable' => 0);
            $flag = $this->edit($user_default_delivery_ids, $data);
        } else {
            $flag = true;
        }

        if (false !== check_rs($flag, $rs_row)) {
            $data = array('logistics_is_enable' => 1);
            $flag = $this->edit($logistics_id_row, $data);
            check_rs($flag, $rs_row);
        }

        return is_ok($rs_row);
    }

    public function setDefaultExpress($logistics_id_row, $store_id)
    {
        $rs_row = array();
        $flag = false;

        //$store_id
        $column_row = array('store_id' => $store_id, 'logistics_is_default' => 1);
        $user_default_delivery_ids = $this->findKey($column_row, array());


        if ($user_default_delivery_ids) {
            $data = array('logistics_is_default' => 0);
            $flag = $this->edit($user_default_delivery_ids, $data);
        } else {
            $flag = true;
        }

        if (false !== check_rs($flag, $rs_row)) {
            $data = array('logistics_is_default' => 1);
            $flag = $this->edit($logistics_id_row, $data);
            check_rs($flag, $rs_row);
        }

        return is_ok($rs_row);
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

