<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 问答回复模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-11-27, Javi
 * @version    1.0
 * @todo
 */
class Article_CommentReplyModel extends Zero_Model
{
    public $_cacheName       = 'base';
    public $_tableName       = 'article_comment_reply';
    public $_tablePrimaryKey = 'comment_reply_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'article_comment_reply_cond'=>array(
            'article_id' => null,
        )
    );

    public $_validateRules = array('integer'=>array('comment_reply_id', 'comment_id', 'comment_reply_parent_id', 'article_id', 'user_id', 'user_id_to', 'comment_reply_show_flag', 'comment_reply_islook'), 'date'=>array('comment_reply_time'));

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
     * 添加文章评论回复
     * @param  array $row  排序条件order by
     * @return boolean|int
     */
    public function addArticleCommentReply($row =array())
    {
        //$Article_AnalyticsModel = Article_AnalyticsModel::getInstance();
        $article_id = $row['article_id'];


        $rs_row = array();

        check_rs($article_id, $rs_row);
        if (!$article_id) {
            throw new Zero_Exception_Db(__('回复评论失败!'));
        }


        $comment_reply_id = $this->add($row, true);
        check_rs($comment_reply_id, $rs_row);

        if (!$comment_reply_id) {
            throw new Zero_Exception_Db(__('回复评论失败!'));
        }

       /* $article_analytics_row = $Article_AnalyticsModel->getOne($row['article_id']);
        if (!$article_analytics_row) {
            $flag = $Article_AnalyticsModel->add(array('article_id' => $article_id, 'article_comment_count' => 1));
        } else {
            $flag = $Article_AnalyticsModel->edit($article_id, array('article_comment_count' => 1), true);
        }
        check_rs($flag, $rs_row);

        if (!$flag) {
            throw new Zero_Exception_Db(__('评论分析数据失败!'));
        }*/


        return is_ok($rs_row) ? $comment_reply_id : false;
    }
}

