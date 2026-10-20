<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 商品评价有用投票模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-08-18, Javi
 * @version    1.0
 * @todo
 */
class Product_CommentHelpfulModel extends Zero_Model
{
    public $_cacheName       = 'product';
    public $_tableName       = 'product_comment_helpful';
    public $_tablePrimaryKey = 'comment_id';
    public $_useCache        = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'product_comment_helpful_cond'=>array(
            'comment_id' => null,
            'user_id' => null,
        )
    );

    public $_validateRules = array('integer'=>array('user_id'), 'date'=>array('comment_helpful_time'));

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
     * @param int $comment_id 评论ID
     * @param  int $user_id 用户ID
     * @return bool 取消成功与否
     * 取消赞
     */
    public function removeCommentHelpful($comment_id, $user_id){

        $column_row = array();
        $column_row['comment_id'] = $comment_id;
        $column_row['user_id'] = $user_id;


        $rs_row = array();

        $flag = $this->remove($column_row);
        check_rs($flag, $rs_row);
        //是否删除成功
        if ($flag){
            $Product_CommentModel = Product_CommentModel::getInstance();
            $Product_CommentModel->edit($comment_id, array('comment_helpful' => -1), true);
            check_rs($flag, $rs_row);
        }

        return is_ok($rs_row);
    }



    /**
     * @param int $comment_id 评论ID
     * @param  int $user_id 用户ID
     * @return bool 添加成功与否
     * 添加赞
     */
    public function addCommentHelpful($comment_id, $user_id){

        $column_row = array();
        $column_row['comment_id'] = $comment_id;
        $column_row['user_id'] = $user_id;

        $rs_row = array();

        $flag = $this->add($column_row);
        check_rs($flag, $rs_row);
        //是否添加成功
        if ($flag){
            $Product_CommentModel = Product_CommentModel::getInstance();
            $Product_CommentModel->edit($comment_id, array('comment_helpful' => +1), true);
            check_rs($flag, $rs_row);
        }

        return is_ok($rs_row);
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

