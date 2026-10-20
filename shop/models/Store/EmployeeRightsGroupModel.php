<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 权限组模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-10-30, Javi
 * @version    1.0
 * @todo
 */
class Store_EmployeeRightsGroupModel extends Zero_Model
{
    public $_cacheName       = 'store';
    public $_tableName       = 'store_employee_rights_group';
    public $_tablePrimaryKey = 'rights_group_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array('rights_group_rights_ids'=>'DOT', 'rights_group_rights_data'=>'DOT');

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'store_employee_rights_group_cond'=>array(
            'store_id' => null,
        )
    );

    public $_validateRules = array('integer'=>array('rights_group_id'), 'array'=>array('rights_group_rights_ids', 'rights_group_rights_data'), 'date'=>array('rights_group_add_time'));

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

    /**
     * 读取父分类信息
     *
     * @param  int $rights_parent_id 父主键值
     * @return array $rows 返回的查询内容
     * @access public
     */
    public function getParentRights($rights_ids = null )
    {
        $i = 5;
        $rights_id_rows = array();

        if( is_array($rights_ids)  ){

            while( $rights_ids && $i ){
                $rights_rows = Store_EmployeeRightsBaseModel::getInstance()->get( $rights_ids );
                $rights_parent_ids = array_unique(array_filter(array_column($rights_rows,'rights_parent_id')));

                $rights_ids = $rights_parent_ids;
                $rights_id_rows = array_merge($rights_id_rows,$rights_ids);
                $i--;
            }

        } else {
            $rights_id = $rights_ids;

            while ($rights_id && $i)
            {
                $rights_row = Store_EmployeeRightsBaseModel::getInstance()->getOne($rights_id);

                array_unshift($rights_id_rows, $rights_row['rights_parent_id']);

                $rights_id = $rights_row['rights_parent_id'];
                $i--;
            }
        }
        return $rights_id_rows;
    }
}