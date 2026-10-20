<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 快递模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-09-11, Javi
 * @version    1.0
 * @todo
 */
class Base_ExpressModel extends Zero_Model
{
    public $_cacheName       = 'base';
    public $_tableName       = 'base_express';
    public $_tablePrimaryKey = 'express_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'base_express_cond'=>array(
            'express_enable'=>null,
            'express_code'=>null,
            'express_name' => null,
            'express_id'=>null
        )
    );

    public $_validateRules = array('integer'=>array('express_id', 'express_is_fav', 'express_order', 'express_enable'));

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

    public function fixExpress($rows)
    {
        if (!$rows) {
            return $rows;
        }
        $express_ids = array_column_unique($rows, 'express_id');
        $express_rows = $this->get($express_ids);
        foreach ($rows as $key=>$row) {
            $rows[$key]['express_name']   = $express_rows[$row['express_id']]['express_name'];
            $rows[$key]['express_pinyin'] = $express_rows[$row['express_id']]['express_pinyin'];
        }

        return $rows;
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

