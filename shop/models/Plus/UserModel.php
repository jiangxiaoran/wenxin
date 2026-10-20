<?php
if (!defined('ROOT_PATH')) exit('No Permission');



class Plus_UserModel extends Zero_Model
{

    public $_cacheName       = 'plus_user';
    public $_tableName       = 'plus_user';
    public $_tablePrimaryKey = 'id';
    public $_useCache        = false;
    public $_useListCache    = false;
    public $_multiCond = array(
        'plus_user_cond' => array(
            'id' => null,
            'user_id' => null,
            'card_ids' => null,
            'status' => null,
            'create_time' => null
        )
    );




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
