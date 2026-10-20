<?php if (!defined('ROOT_PATH')) exit('No Permission');

class User_LevelOrderModel extends Zero_Model
{
    public $_cacheName       = 'level';
    public $_tableName       = 'user_vip_order';
    public $_tablePrimaryKey = 'order_id';
    public $_useCache        = false;
    public $_useListCache    = false;
    public $fieldType = array();
    public $_multiCond = array(
        'user_vip_order_cond' => array(
            'order_id' => null,
            'user_level_id' => null,
            'user_id' => null,
            'user_nickname' => null,
            'user_mobile'=>null,
            'pay_time'=>null,
            'status'=>null
        )
    );

   public $_validateRules = array('integer'=>array('user_id'));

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
