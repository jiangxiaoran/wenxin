<?php
if (!defined('ROOT_PATH')) exit('No Permission');
class Plus_ConponItemModel extends Zero_Model
{
    public $_cacheName       = 'plus_conpon_item';
    public $_tableName       = 'plus_conpon_item';
    public $_tablePrimaryKey = 'id';
    public $_useCache        = false;
    public $_useListCache    = false;
    public $fieldType = array();
    public $_multiCond = array(
        'plus_conpon_item_cond' => array(
            'id'=> null,
            'type'=>null,
            'store_id'=>null,
            'create_time'=>null,

        )
    );
   public $_validateRules = array();
   public $_validateLabels= array();
   public $type = [1=>"平台无门槛优惠券",2=>"平台满减券",3=>"商家券"] ;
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
