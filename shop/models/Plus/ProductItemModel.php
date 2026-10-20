<?php
if (!defined('ROOT_PATH')) exit('No Permission');



class Plus_ProductItemModel extends Zero_Model
{

    public $_cacheName       = 'plus_product_item';
    public $_tableName       = 'plus_product_item';
    public $_tablePrimaryKey = 'id';
    public $_useCache        = false;
    public $_useListCache    = false;
    public $_multiCond = array(
        'plus_product_item_cond' => array(
            'id' => null,
            'item_id'=>null,
            'store_id'=>null,
            'plusy_product_state'=>null,
            'product_id'=>null,
            'plus_item_price'=>null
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
  public function getuserzan($user_id)
  {
    $data=$this->find(array('user_id'=>$user_id));
    foreach ($data as $k => $v)
    {
      $tip_id[]=$v['tip_id'];
    }
    return $tip_id;
  }


}
