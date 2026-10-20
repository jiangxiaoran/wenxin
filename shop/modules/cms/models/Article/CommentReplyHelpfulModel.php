<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 商品评价有用投票模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-12-01, Javi
 * @version    1.0
 * @todo
 */
class Article_CommentReplyHelpfulModel extends Zero_Model
{
    public $_cacheName       = 'base';
    public $_tableName       = 'article_comment_reply_helpful';
    public $_tablePrimaryKey = 'comment_reply_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'article_comment_reply_helpful_cond'=>array(
            'article_id' => null,
            'user_id' => null,
            'comment_reply_id' => null,
        )
    );

    public $_validateRules = array('integer'=>array('user_id'), 'date'=>array('comment_helpful_time'));

    public $_validateLabels= array();


    /**
     * @param string $user  User Object
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id='cms', &$user=null)
    {
        $this->_useCache  = CHE;

        $this->_tabelPrefix  = TABLE_CMS_PREFIX;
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
     * @param array $data 用户ID
     * @return bool 取消成功与否
     * 取消赞
     */
    public function removeCommentReplyHelpful($data =array())
    {
        $comment_reply_id = $data['comment_reply_id'];
        $rs_row = array();

        $flag = $this->remove($data);
        check_rs($flag, $rs_row);
        //是否删除成功
        if ($flag){
            $Article_CommentReplyModel = Article_CommentReplyModel::getInstance();
            $Article_CommentReplyModel->edit($comment_reply_id, array('comment_reply_helpful_num' => -1), true);
            check_rs($flag, $rs_row);
        }

        return is_ok($rs_row);
    }



    /**
     * @param array $data 用户ID
     * @return bool 添加成功与否
     * 添加赞
     */
    public function commentReplyHelpful($data =array())
    {

        $comment_reply_id = $data['comment_reply_id'];

        $rs_row = array();

        $flag = $this->add($data);
        check_rs($flag, $rs_row);
        //是否添加成功
        if ($flag){
            $Article_CommentReplyModel = Article_CommentReplyModel::getInstance();
            $Article_CommentReplyModel->edit($comment_reply_id, array('comment_reply_helpful_num' => +1), true);
            check_rs($flag, $rs_row);
        }

        return is_ok($rs_row);
    }
}