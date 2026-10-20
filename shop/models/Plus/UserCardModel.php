<?php
if (!defined('ROOT_PATH')) exit('No Permission');



class Plus_UserCardModel extends Zero_Model
{
    public $_cacheName       = 'plus';
    public $_tableName       = 'plus_user_card';
    public $_tablePrimaryKey = 'id';
    public $_useCache        = false;
    public $_useListCache    = false;
    public $fieldType = array();
    public $_multiCond = array(
        'plus_user_card_cond' => array(
            'id' => null,
            'card_name' => null,
            'user_account' => null,
            'user_id' => null,
            'pay_time'=>null,
            'user_name'=>null,
            'user_nickname'=>null,
            'pay_time'=>null,
            'status'=>null
        )
    );

   public $_validateRules = array('integer'=>array('id'));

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
