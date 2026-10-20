<?php
if (!defined('ROOT_PATH')) exit('No Permission');



class Plus_UserCardRecordModel extends Zero_Model
{

    public $_cacheName       = 'plus';
    public $_tableName       = 'plus_user_card_record';
    public $_tablePrimaryKey = 'id';
    public $_useCache        = false;
    public $_useListCache    = false;
    public $fieldType = array();
    public $_multiCond = array(
        'plus_user_card_record_cond' => array(
            'user_id' => null,
            'user_card_id'=>null,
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
