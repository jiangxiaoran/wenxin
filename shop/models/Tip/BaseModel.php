<?php
if (!defined('ROOT_PATH')) exit('No Permission');



class Tip_BaseModel extends Zero_Model
{

    public $_cacheName       = 'product';
    public $_tableName       = 'tip_base';
    public $_tablePrimaryKey = 'tip_id';
    public $_useCache        = false;
    public $_useListCache    = false;
    public $fieldType = array('tip_content'=>'HTML','tip_cate_id'=>'DOT','tip_image_arr'=>'DOT','tip_tag'=>'DOT');
    public $_multiCond = array(
        'tip_base_cond' => array(
            'tip_id' => null,
            'tip_cate_id' => null,
            'tip_title' => null,
            'tip_image' => null,
            'tip_content' => null,
            'tip_thumbs' => null,
            'tip_browse'=>null,
            'tip_state' => null,
            'tip_comment' => null,
            'tip_examine' => null,
            'tip_examine_text' => null,
            'tip_datetime'=>null,
            'user_id' => null,
            'product_id'=>null,
            'tip_area_id'=>null,
            'tip_video'=>null,
            'tip_image_arr'=>null,
            'tip_tag'=>null,
        )
    );

   public $_validateRules = array('integer'=>array('tip_id'));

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


  public function addTip($tip_data)
  {
    $data = $this->add($tip_data, true);
    return $data;
  }


}
