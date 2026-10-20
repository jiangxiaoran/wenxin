<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 用户基本信息模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2016-10-14, Javi
 * @version    1.0
 * @todo
 */
class User_DeclareModel extends Zero_Model
{
    public $_cacheName       = 'declare';
    public $_tableName       = 'declare';
    public $_tablePrimaryKey = 'id';
    public $_useCache        = false;


    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'user_base_cond'=>array(
            'user_id'=>null,
            'product_id '=>null,
            'status'=>null,
            'add_time'=>null,
            'update_time'=>null,
            'project_name'=>null,
            'platform_name'=>null,
        )
    );

//    public $_validateRules = array('integer'=>array('user_id', 'user_state'));

    public $_validateLabels= array();




    /**
     * @param string $user  User Object
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id='account', &$user=null)
    {
        $this->_useCache  = CHE;

        $this->_tabelPrefix  = TABLE_ACCOUNT_PREFIX;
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


    public function clean()
    {
        $data = array();

        foreach ($this->_multiCond as $group=>$cond)
        {
            //通过组删除操作, 数据量如果大, 则可以通过异步方式删除
            $flag = $this->cleanGroup($group);
            $data[] = $flag;
        }
        return $data;
    }

    public function addDeclare(){

    }


}
?>
