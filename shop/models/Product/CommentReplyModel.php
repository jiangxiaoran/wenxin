<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 商品评价回复模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-08-18, Javi
 * @version    1.0
 * @todo
 */
class Product_CommentReplyModel extends Zero_Model
{
    public $_cacheName       = 'product';
    public $_tableName       = 'product_comment_reply';
    public $_tablePrimaryKey = 'comment_reply_id';
    public $_useCache        = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'product_comment_reply_cond'=>array(
            'comment_id' => null,
            'comment_reply_enable' => null,
            'comment_reply_isadmin' => null,

            //用于后台评论管理模糊搜索
            'user_name_to' => null,
            'user_name' => null,
            'comment_reply_content' => null,
        )
    );

    public $_validateRules = array('integer'=>array('user_id', 'user_id_to', 'comment_reply_enable', 'comment_reply_isadmin'), 'date'=>array('comment_reply_time'));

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

    public function addCommentReply($comment_id, $comment_reply_content, $is_admin = false){
        $Product_CommentModel = Product_CommentModel::getInstance();
        $comment_row = $Product_CommentModel->getOne($comment_id);
        $user_row = User_BaseModel::getInstance()->getOne(Zero_Perm::getUserId());

//        $data['comment_reply_id']       = s('comment_reply_id')           ; // 评论回复id
//        $data['comment_id']             = s('comment_id')                 ; // 评论id
//        $data['user_id']                = i('user_id')                    ; // 评论id
//        $data['user_name']              = s('user_name')                  ; // 买家评论者姓名
//        $data['user_id_to']             = i('user_id_to')                 ; // 回复用户
//        $data['user_name_to']           = s('user_name_to')               ; // 回复用户名称
//        $data['comment_reply_content']  = s('comment_reply_content')      ; // 评论回复内容
//        $data['comment_reply_enable']   = i('comment_reply_enable')       ; // 允许显示
//        $data['comment_reply_isadmin']  = i('comment_reply_isadmin')      ; // 管理员评价

        if ($user_row){
            $data = array();

//        $data['comment_reply_id']       = s('comment_reply_id')           ; // 评论回复id
            $data['comment_id']             = $comment_id                 ; // 评论id
            $data['user_id']                = $user_row['user_id']                    ; // 评论id
            $data['user_name']              = $user_row['user_nickname']                  ; // 买家评论者姓名
            $data['user_id_to']             = $comment_row['user_id']                ; // 回复用户
            $data['user_name_to']           = $comment_row['user_name']           ; // 回复用户名称
            $data['comment_reply_content']  = $comment_reply_content      ; // 评论回复内容
//        $data['comment_reply_time']     = s('comment_reply_time')         ; // 评论回复时间
            $data['comment_reply_enable']   = 0       ; // 允许显示
            if ($is_admin){
                $data['comment_reply_enable']   = 1       ; // 允许显示
                $data['comment_reply_isadmin']  = 1      ; // 管理员评价
            }
            unset($data['comment_reply_id']);
            return $this->add($data);
        } else {
            return false;
        }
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