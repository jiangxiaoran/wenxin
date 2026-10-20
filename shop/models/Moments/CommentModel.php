<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 评论模型
 *
 * @category   Framework
 * @package    Model
 * @author     Luo
 * @copyright  Copyright (c) 2019-09, Luo
 * @version    1.0
 * @todo
 */
class Moments_CommentModel extends Zero_Model
{
    public $_cacheName       = 'moments';
    public $_tableName       = 'moments_comment';
    public $_tablePrimaryKey = 'comment_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'moments_comment_cond'=>array(
            'comment_id' => null,
            'user_id' => null,
            'moments_id' => null,
            'comment_is_reply' => null,
            'comment_parent_id' => null,
            'comment_top_id' => null
        )
    );

    public $_validateRules = array('integer'=>array('comment_id', 'user_id', 'moments_id', 'comment_state', 'to_user_id', 'comment_like_count'), 'date'=>array('comment_time'));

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

    public function getCountByWhere($where){
        $sql = "SELECT COUNT(*) AS count FROM " . $this->_tableName . "  ";
        foreach ($where as $k=>$v)
        {
            if (isset($v))
            {
                $k_row = explode(':', $k);

                if (count($k_row) > 1)
                {
                    $k = $k_row[0];
                }

                if (isset($this->_multiCond[$this->_multiCondKey][$k]) && 'string'==$this->_multiCond[$this->_multiCondKey][$k])
                {
                    $auto_untrim_flag = false;
                }
                else
                {
                    $auto_untrim_flag = true;
                }

                if (count($k_row) > 1)
                {
                    $this->sql->setWhere($k_row[0], $v, $k_row[1], 'AND', $auto_untrim_flag);
                }
                else
                {
                    if (is_array($v))
                    {
                        $this->sql->setWhere($k, $v, 'IN', 'AND', $auto_untrim_flag);

                    }
                    else
                    {
                        $this->sql->setWhere($k, $v, '=', 'AND', $auto_untrim_flag);
                    }
                }
            }
        }

        $sql = $sql . $this->sql->getWhere();
        $row = $this->sql->getRow($sql);
        $count = $row ? $row['count'] : 0;
        return $count;
    }
}

