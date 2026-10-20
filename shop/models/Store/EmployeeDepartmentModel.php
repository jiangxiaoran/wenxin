<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 部门模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-11-23, Javi
 * @version    1.0
 * @todo
 */
class Store_EmployeeDepartmentModel extends Zero_Model
{
    public $_cacheName       = 'store';
    public $_tableName       = 'store_employee_department';
    public $_tablePrimaryKey = 'department_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'store_employee_department_cond'=>array(
            'store_id' => null,
            'department_parent_id' => null,
        )
    );

    public $_validateRules = array('integer'=>array('department_id', 'department_parent_id', 'store_id', 'department_enable', 'department_buildin'), 'date'=>array('department_add_time'));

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
     * 根据父类读取数据. 需要cache
     *
     * @param  int $parent_id 父主键值
     * @param  bools $recursive 是否需要递归,地区太多,不允许如此使用!
     * @param  int $level 层级深度
     * @return array $rows 返回的查询内容
     * @access public
     */
    public function getDepartmentByParentId($store_id, $parent_id=0, $recursive=1, $level=0)
    {
        //
        $level++;

        //先禁止如此使用
        /*
        if (is_array($parent_id))
        {
            $cond_row = array('parent_id:in'=>$parent_id);
            $cache_key = 'parent_id|' . implode(':', sort($parent_id));
        }
        else
        {
            $cond_row = array('parent_id'=>$parent_id);
            $cache_key = 'parent_id|' . $parent_id;
        }
        */

        $cond_row = array('store_id'=>$store_id, 'department_parent_id'=>$parent_id);
        $cache_key = sprintf('%s|parent_id|%d|recursive|%d', $store_id, $parent_id, $recursive);

        //设置cache
        if ($department_rows = $this->getCache($cache_key, $this->_multiCondKey))
        {
        }
        else
        {
            $department_rows = array();

            $department_tmp_rows = $this->find($cond_row);

            //类似数据可以放到前端整理
            foreach ($department_tmp_rows as $key => $department_row)
            {
                $department_row['parent_id']   = $department_row['department_parent_id'];
                $department_row['name']        = $department_row['department_name'];

                //for treegrid
                $department_row['store_deparement_cat_level']   = $level;
                $department_row['department_icon']   = 'ui-icon-star';

                $department_row['department_expanded']     = true;
                $department_row['department_loaded']       = true;

                if ($recursive)
                {
                    $rs = $this->getDepartmentByParentId($store_id, $department_row['department_id'], $recursive, $level);

                    if ($rs)
                    {
                        $department_row['store_department_cat_is_leaf']       = false;
                    }
                    else
                    {
                        $department_row['store_department_cat_is_leaf']       = true;
                    }

                    $department_rows[] = $department_row;
                    $department_rows = array_merge($department_rows, $rs);
                }
                else
                {
                    //判断是否有子节点
                    $rs = $this->getDepartmentByParentId($store_id, $department_row['store_product_cat_id'], false);

                    if ($rs)
                    {
                        $department_row['store_product_cat_is_leaf']       = false;
                    }
                    else
                    {
                        $department_row['store_product_cat_is_leaf']       = true;
                    }

                    $department_rows[] = $department_row;
                }
            }

            $this->setCache($department_rows, $cache_key, $this->_multiCondKey);
        }


        return $department_rows;
    }
}

