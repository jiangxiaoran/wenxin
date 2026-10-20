<?php
if (!defined('ROOT_PATH')) exit('No Permission');



class Tip_FollowModel extends Zero_Model
{

    public $_cacheName       = 'product';
    public $_tableName       = 'tip_follow';
    public $_tablePrimaryKey = 'follow_id';
    public $_useCache        = false;
    public $_useListCache    = false;
    public $_multiCond = array(
        'tip_follow_cond' => array(
            'follow_id' => null,
            'user_id' => null,
            'ahuser_id' => null
        )
    );

   public $_validateRules = array('integer'=>array('follow_id'));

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
