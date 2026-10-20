<?php
if (!defined('ROOT_PATH')) exit('No Permission');



class Tip_CateModel extends Zero_Model
{

    public $_cacheName       = 'product';
    public $_tableName       = 'tip_cate';
    public $_tablePrimaryKey = 'cate_id';
    public $_useCache        = false;
    public $_useListCache    = false;
    public $fieldType = array();
    public $_multiCond = array(
        'tip_cate_cond' => array(
            'cate_id' => null,
            'cate_parent_id' => null,
            'cate_name' => null,
            'cate_state' => null,
            'cate_time'=>null
        )
    );

   public $_validateRules = array('integer'=>array('cate_id'));

   public $_validateLabels= array();


    public function __construct(&$db_id='shop_data', &$user=null)
    {
        $this->_useCache  = CHE;

        $this->_tabelPrefix  = TABLE_SHOP_DATA_PREFIX;
        parent::__construct($db_id, $user);
    }

    public function getLists($column_row=array(), $sort=array(), $page=1, $rows=500)
    {
        $data = $this->lists($column_row, $sort, $page, $rows);
        return $data;
    }


}
