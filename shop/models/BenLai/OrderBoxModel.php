<?php
if (!defined('ROOT_PATH')) exit('No Permission');

class BenLai_OrderBoxModel extends Zero_Model
{
    public $_cacheName       = 'benlai';
    public $_tableName       = 'benlai_order_box';
    public $_tablePrimaryKey = 'id';
    public $_useCache        = false;

    public $fieldType = array('detail_json'=>'JSON');

    public $_multiCond = array(
        'benlai_order_box_cond' => array(
            'id'               => null,
            'out_trade_no'     => null,
            'order_id'         => null,
            'box_id'           => null,
            'waybill_no'       => null,
            'waybill_status'   => null,
            'do_id'   => null,
        )
    );

    public function __construct(&$db_id = 'shop_data', &$user = null)
    {
        $this->_tabelPrefix = TABLE_SHOP_DATA_PREFIX;
        parent::__construct($db_id, $user);
    }

    /**
     * 读取分页列表
     *
     * @param  array $column_row where查询条件
     * @param  array $sort 排序条件order by
     * @param  int $page 当前页码
     * @param  int $rows 每页显示记录数
     * @return array $data 返回的查询内容
     * @access public
     */
    public function getLists($column_row = array(), $sort = array(), $page = 1, $rows = 500)
    {
        //修改值 $column_row
        $data = $this->lists($column_row, $sort, $page, $rows);

        return $data;
    }


}