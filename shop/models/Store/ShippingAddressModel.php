<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 发货地址模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-03-08, Javi
 * @version    1.0
 * @todo
 */
class Store_ShippingAddressModel extends Zero_Model
{
    public $_cacheName       = 'store';
    public $_tableName       = 'store_shipping_address';
    public $_tablePrimaryKey = 'ss_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'store_shipping_address_cond'=>array(
            'store_id'=>null,
            'ss_is_default'=>null,
            'chain_id' => null,
        )
    );

    public $_validateRules = array('integer'=>array('ss_id', 'ss_province_id', 'ss_city_id', 'ss_county_id', 'ss_is_default'), 'date'=>array('ss_time'));

    public $_validateLabels= array();


    /**
     * @param string $user  User Object
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id='shop_data', &$user=null)
    {
        //$this->_useCache  = CHE;

        $this->_tabelPrefix  = TABLE_SHOP_DATA_PREFIX;
        parent::__construct($db_id, $user);
    }

    public function setDefaultAddress($ss_id, $store_id) {
        $rs_row = array();
        $flag = false;

        //$store_id
        $column_row = array('store_id' => $store_id, 'ss_is_default' => 1);
        $user_default_delivery_ids = $this->findKey($column_row, array());


        if ($user_default_delivery_ids) {
            $data = array('ss_is_default' => 0);
            $flag = $this->edit($user_default_delivery_ids, $data);
        } else {
            $flag = true;
        }

        if (false !== check_rs($flag, $rs_row)) {
            $data = array('ss_is_default' => 1);
            $flag = $this->edit($ss_id, $data);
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

