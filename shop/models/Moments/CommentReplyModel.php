<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 评价回复模型
 *
 * @category   Framework
 * @package    Model
 * @author     Luo
 * @copyright  Copyright (c) 2019-09, Luo
 * @version    1.0
 * @todo
 */
class Moments_CommentReplyModel extends Zero_Model
{
    public $_cacheName       = 'moments';
    public $_tableName       = 'moments_comment_reply';
    public $_tablePrimaryKey = 'comment_reply_id';
    public $_useCache        = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'moments_comment_reply_cond'=>array(
            'comment_reply_id' => null,
            'comment_reply_parent_id' => null,
            'comment_id' => null,
            'comment_reply_enable' => null,
            //用于后台评论管理模糊搜索
            'user_name_to' => null,
            'user_name' => null,
            'comment_reply_content' => null,
        )
    );

    public $_validateRules = array('integer'=>array('user_id', 'user_id_to', 'comment_reply_enable'), 'date'=>array('comment_reply_time'));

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