<?php
if (!defined('ROOT_PATH')) exit('No Permission');
class Tip_CommonModel extends Zero_Model
{

    public $_cacheName       = 'product';
    public $_tableName       = 'tip_common';
    public $_tablePrimaryKey = 'common_id';
    public $_useCache        = false;
    public $_useListCache    = false;
    public $_multiCond = array(
        'tip_common_cond' => array(
            'common_id' => null,
            'common_parent_id'=>null,
            'tip_id'=>null,
            'user_id' => null,
            'user_name'=>null,
            'rep_user_id'=>null,
            'rep_user_name'=>null,
            'content'=>null,
            'common_time' => null,
            'common_state' => null
        )
    );

   public $_validateRules = array('integer'=>array('common_id'));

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
