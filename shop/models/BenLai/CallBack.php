<?php if (!defined('ROOT_PATH')){exit('No Permission');}
/**
 * @author
 */
class BenLai_CallBack extends Zero_Model
{
    public $_cacheName       = 'benlai';
    public $_tableName       = 'bl_callback';
    public $_tablePrimaryKey = 'id';
    public $_useCache        = false;


    public $fieldType = array('dataJson' => 'JSON');
    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'bl_callback_cond' => array(
            'method' => null,
            'status' => null,
        )
    );

    public $_validateRules = array();

    public $_validateLabels = array();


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

    /**
     * 读取分页列表
     *
     * @param  array $column_row where查询条件
     * @param  array $sort 排序条件order by
     * @param  int $page 当前页码
     * @param  int $rows 每页显示记录数
     * @return array $data 返回的查询内容
     * @access public
     */
    public function getLists($column_row = array(), $sort = array(), $page = 1, $rows = 500)
    {
        //修改值 $column_row
        $data = $this->lists($column_row, $sort, $page, $rows);

        //print_r($data);die;
        return $data;
    }





}