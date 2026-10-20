<?php
if (!defined('ROOT_PATH')) exit('No Permission');


/**
 * Class Baitiao_RecordModel
 * 白条账户记录
 */

class Baitiao_RecordModel extends Zero_Model
{

    public $_cacheName       = 'baitiao_record';
    public $_tableName       = 'baitiao_record';
    public $_tablePrimaryKey = 'id';
    public $_useCache        = false;
    public $_useListCache    = false;
    public $fieldType = array();
    public $_multiCond = array(
        'baitiao_record_cond' => array(
           'user_id' =>null
        )
    );

    public $_validateRules = array();

    public $_validateLabels= array();


    /**
     * @param string $user  User Object
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id='pay', &$user=null)
    {
        $this->_useCache  = false;

        $this->_tabelPrefix  = TABLE_PAY_PREFIX;
        parent::__construct($db_id, $user);
    }

    public function getLists($column_row=array(), $sort=array(), $page=1, $rows=500)
    {
        $data = $this->lists($column_row, $sort, $page, $rows);
        return $data;
    }


    public function addBase($tip_data)
    {
        $data = $this->add($tip_data, true);
        return $data;
    }

}
