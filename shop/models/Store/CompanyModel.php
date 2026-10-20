<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 店铺公司信息模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-04, Javi
 * @version    1.0
 * @todo
 */
class Store_CompanyModel extends Zero_Model
{
    public $_cacheName       = 'store';
    public $_tableName       = 'store_company';
    public $_tablePrimaryKey = 'company_id';
    public $_useCache        = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'store_company_cond'=>array(
            'user_id'  => null,
            'store_id' => null
        )
    );

    // public $_validateRules = array('integer'=>array('store_id', 'company_registered_capital', 'company_employee_count'), 'required'=>array('company_name'), 'max:88'=>array('company_area'), 'date'=>array('establish_date', 'business_licence_start', 'business_licence_end', 'organization_code_start', 'organization_code_end'), 'numeric'=>array('contacts_fee', 'contacts_deposit'));
    public $_validateRules = array('integer'=>array('company_id', 'user_id', 'store_id', 'company_registered_capital', 'company_employee_count'), 'length'=>array(array('company_name', 2, 50)), 'required'=>array('company_registered_capital'), 'date'=>array('establish_date', 'business_licence_start', 'business_licence_end', 'organization_code_start', 'organization_code_end'), 'numeric'=>array('contacts_fee', 'contacts_deposit'));


    public $_validateLabels= array();


    /**
     * @param string $user  User Object
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id='shop_data', &$user=null)
    {
        $this->_useCache  = CHE;

        $this->_tabelPrefix  = TABLE_SHOP_DATA_PREFIX;
        parent::__construct($db_id, $user);
    }

    /**
     * 读取分页列表
     *
     * @param  array $column_row where查询条件
     * @param  array $sort  排序条件order by
     * @param  int $page 当前页码
     * @param  int $rows 每页显示记录数
     * @return array $data 返回的查询内容
     * @access public
     */
    public function getLists($column_row=array(), $sort=array(), $page=1, $rows=500)
    {
        //修改值 $column_row
        $data = $this->lists($column_row, $sort, $page, $rows);

        return $data;
    }
}

