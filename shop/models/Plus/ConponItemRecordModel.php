<?php
if (!defined('ROOT_PATH')) exit('No Permission');



class Plus_ConponItemRecordModel extends Zero_Model
{

    public $_cacheName       = 'plus_conpon_item_record';
    public $_tableName       = 'plus_conpon_item_record';
    public $_tablePrimaryKey = 'id';
    public $_useCache        = false;
    public $_useListCache    = false;
    public $_multiCond = array(
        'plus_conpon_item_record_cond' => array(
            'id' => null,
            'conpon_item_id' => null,
            'store_id' => null,
            'user_id' => null
        )
    );

   public $_validateRules = array();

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

  public function getuserfollow($user_id)
  {
    $data=$this->find(array('user_id'=>$user_id));
    foreach ($data as $k => $v)
    {
      $ahuser_id[]=$v['ahuser_id'];
    }
    return $ahuser_id;
  }
}
