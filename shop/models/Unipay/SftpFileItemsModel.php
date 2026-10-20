<?php if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}


class Unipay_SftpFileItemsModel extends Zero_Model
{
    public $_cacheName       = 'sftpfileitem_record';
    public $_tableName       = 'sftpfileitem_record';
    public $_tablePrimaryKey = 'id';
    public $_useCache        = false;
    
    public $fieldType = array();
    
    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'sftpfileitem_record_cond' => array(
            'ip' => null,
            'sfiletype' =>null ,
            'fileid' =>null,
        )
    );
    
     
    /**
     * @param string $user User Object
     *
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
   

    public function __construct(&$db_id = 'shop_data', &$user = null)
    {
        $this->_useCache = false;
        $this->_tabelPrefix = TABLE_SHOP_DATA_PREFIX;
        parent::__construct($db_id, $user);
    }

    public function getLists($column_row=array(), $sort=array(), $page=1, $rows=500,$group = NULL)
    {
        //修改值 $column_row
        $data = $this->lists($column_row, $sort, $page, $rows,$group);

        return $data;
    }
    
   

    public function  addBase($filerow , $flag=true){
        $id = $this ->add($filerow,$flag);
        return $id ;

    }
    
    



}

