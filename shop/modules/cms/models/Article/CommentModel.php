<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 文章评论模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-11-27, Javi
 * @version    1.0
 * @todo
 */
class Article_CommentModel extends Zero_Model
{
    public $_cacheName       = 'base';
    public $_tableName       = 'article_comment';
    public $_tablePrimaryKey = 'comment_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'article_comment_cond'=>array(
            'article_id' => null
        )
    );

    public $_validateRules = array('integer'=>array('comment_karma', 'user_id'));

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
     * 添加文章评论
     */
    public function addArticleComment($row)
    {
        $Article_AnalyticsModel = Article_AnalyticsModel::getInstance();
        $article_id = $row['article_id'];

        $article_row = Article_BaseModel::getInstance()->getOne($article_id);

        if ($article_row['article_reply_flag']) {
            $rs_row = array();

            check_rs($article_id, $rs_row);
            if (!$article_id) {
                throw new Zero_Exception_Db(__('评论失败!'));
            }


            $comment_id = $this->add($row, true);
            check_rs($comment_id, $rs_row);
            if (!$comment_id) {
                throw new Zero_Exception_Db(__('评论失败!'));
            }

            $article_analytics_row = $Article_AnalyticsModel->getOne($row['article_id']);
            if (!$article_analytics_row) {
                $flag = $Article_AnalyticsModel->add(array('article_id' => $article_id, 'article_comment_count' => 1));
            } else {
                $flag = $Article_AnalyticsModel->edit($article_id, array('article_comment_count' => 1), true);
            }
            check_rs($flag, $rs_row);

            if (!$flag) {
                throw new Zero_Exception_Db(__('评论分析数据失败!'));
            }
        } else {
            throw new Zero_Exception_Db(__('该文章不可进行回复!'));
        }

        return is_ok($rs_row) ? $comment_id : false;
    }




    /**
     * 获取最近有评论的文章
     *
     */
    public function getRecentCommentArticle()
    {

        //comment_counts
        return array();
    }


    /**
     * 获取文章评论
     * @param int $article_id
     * @return array
     *
     */
    public function getComment($article_id, $sort, $page, $rows)
    {
        $content_comment = array();
        $temp_rows = Article_CommentModel::getInstance()->lists(array('article_id' => $article_id), $sort, $page, $rows);

        $comment_row = $temp_rows['items'];
        $comment_row = User_InfoModel::fixUserAvatar($comment_row);

        foreach($comment_row as $k=>$val)
        {
            if($val['comment_parent_id'] == 0)
            {
                $content_comment[$val['comment_id']] = $val;
            }

        }

        $comment_reply_row = Article_CommentReplyModel::getInstance()->find(array('article_id' => $article_id));

        $comment_reply_row = User_InfoModel::fixUserAvatar($comment_reply_row);

        //改为reply
        foreach($comment_reply_row as $key => $reply_comment)
        {
            foreach($content_comment as $rkey => $rval)
            {
                if($reply_comment['comment_id'] == $rval['comment_id'])
                {
                    $content_comment[$rval['comment_id']]['son'][] = $reply_comment;
                }
            }
        }
        $temp_rows['items'] = $content_comment;

        return $temp_rows;
    }



}

