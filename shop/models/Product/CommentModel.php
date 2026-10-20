<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 商品评价模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-07-11, Javi
 * @version    1.0
 * @todo
 */
class Product_CommentModel extends Zero_Model
{
    public $_cacheName       = 'product';
    public $_tableName       = 'product_comment';
    public $_tablePrimaryKey = 'comment_id';
    public $_useCache        = false;

    public $fieldType = array('comment_image'=>'DOT');

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'product_comment_cond'=>array(
            'order_id' => null,
            'product_id' => null,
            'product_name'=>null,
            'item_id' => null,
            'comment_image' => null,
            'user_id' => null,
            'store_id' => null,
            'item_name' => null,
            'comment_scores' => null,
            'comment_time' => null,
            'user_name' => null,
            'store_name' => null,
            'comment_enable'=>null,
        )
    );

    public $_validateRules = array('integer'=>array('store_id', 'user_id', 'comment_scores', 'comment_helpful', 'comment_nohelpful', 'comment_is_anonymous', 'comment_enable', 'comment_store_desc_credit', 'comment_store_service_credit', 'comment_store_delivery_credit'), 'numeric'=>array('comment_points'), 'date'=>array('comment_time'));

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
        file_put_contents('66.txt', json_encode($data));
        $data['items'] = $this->formatCartRows($data['items']);
        file_put_contents('66.txt', json_encode($data['items']));
        return $data;
    }


    /**
     * 对评论表里面的数据进行初始化处理
     * 1.加入评论是否已经进行管理员回复
     * 2.加入评论被回复的总数
     *
     * @param  array $comment_rows 评论数据
     * @return array $comment_rows 格式化后的数据
     * @access public
     */
    public function formatCartRows($comment_rows = array())
    {

        $Product_CommentReplyModel = Product_CommentReplyModel::getInstance();
        $where = array();
        $where["comment_id:in"] = array_column_unique($comment_rows, 'comment_id') ;
        // 展示可可以评论的
        $where["comment_reply_enable"] = 1 ;
        $reply_rows = $Product_CommentReplyModel->find($where);
        $comment_info = array();
        foreach ($reply_rows as $key=>$reply_row){
            if (isset($comment_info[$reply_row['comment_id']]['comment_reply_num'])){
                $comment_info[$reply_row['comment_id']]['comment_reply_num'] += 1;
            } else{
                $comment_info[$reply_row['comment_id']]['comment_reply_num'] = 1;
            }
            if (!isset($comment_info[$reply_row['comment_id']]['admin_is_reply']) && @$comment_info[$reply_row['comment_id']]['admin_is_reply'] != 1){
                if ($reply_row['comment_reply_isadmin']){
                    $comment_info[$reply_row['comment_id']]['admin_is_reply'] = 1;
                } else {
                    $comment_info[$reply_row['comment_id']]['admin_is_reply'] = 0;
                }
            }
        }
        foreach ($comment_rows as $id=>$comment_row){
            @$comment_rows[$id]['comment_reply_num'] = intval($comment_info[$comment_row['comment_id']]['comment_reply_num']);
            @$comment_rows[$id]['admin_is_reply'] = intval($comment_info[$comment_row['comment_id']]['admin_is_reply']);
        }
        return $comment_rows;
    }
    

    /**
     * 添加评论
     * @param array $field_row 信息
     * @param bool $return_insert_id 自增主键
     * @param bool $replace 是否数据覆盖
     * @return bool  是否成功  -1时表示已经进行评价
     * @access public
     */
    public function addComment($field_row, $return_insert_id=false, $replace=false)
    {
        //判断是否已经评论过
        $rs_row = array();
        $column_row = array();

        $column_row['order_id'] = $field_row['order_id'];

        $Order_ItemModel = Order_ItemModel::getInstance();
        
        //todo 一般不这样处理这样让程序不宜读，可放到控制器中或者通过参数传入
        //判断传入的是order_item_id还是item_id
        if (isset($field_row['order_item_id']) && $field_row['order_item_id']) {
            $order_item_row = array_values($Order_ItemModel->get($field_row['order_item_id']));
            $column_row['item_id'] = $order_item_row[0]['item_id'];
            unset($field_row['order_item_id']);
        } else {
            $column_row['item_id'] = $field_row['item_id'];
            $order_item_row = array_values($Order_ItemModel->find($column_row));
        }

        $field_row['item_name'] = $order_item_row[0]['item_name'];
        $field_row['product_id'] = $order_item_row[0]['product_id'];
        $field_row['item_id'] = $order_item_row[0]['item_id'];
        

        if ($order_item_row[0]['order_item_evaluation_status'] == StateCode::ORDER_ITEM_EVALUATION_NO)
        {
            //添加
            $flag = $this->add($field_row, $return_insert_id);
            check_rs($flag, $rs_row);

            //order_item_evaluation_status
            $flag = $Order_ItemModel->edit(array_column($order_item_row, 'order_item_id'), array('order_item_evaluation_status' => StateCode::ORDER_ITEM_EVALUATION_YES));
            check_rs($flag, $rs_row);
            if (!$flag) {
                throw new Zero_Exception_Db(__('修改评论状态!'));
            }

            $Product_AnalyticsModel = Product_AnalyticsModel::getInstance();

            $analytics_field_row = array('product_evaluation_num' => 1, 'product_evaluation_level_' . intval($field_row['comment_scores']) => 1);

            if ($Product_AnalyticsModel->getOne($field_row['product_id'])){
                $flag = $Product_AnalyticsModel->edit($field_row['product_id'], $analytics_field_row, true);
                check_rs($flag, $rs_row);
            } else {
                $analytics_field_row['product_id'] = $field_row['product_id'];
                $flag = $Product_AnalyticsModel->add($analytics_field_row);
                check_rs($flag, $rs_row);
            }


            if (!$flag) {
                throw new Zero_Exception_Db(__('评论数据分析更新失败!'));
            }

            $flag = Product_IndexModel::getInstance()->edit($field_row['product_id'], array('product_evaluation_num' => 1), true);
            check_rs($flag, $rs_row);
            if (!$flag) {
                throw new Zero_Exception_Db(__('产品评论更新失败!'));
            }
    
            //触发评论完成事件
            if (is_ok($rs_row))
            {
                $PluginManager = Zero_Plugin_Manager::getInstance();
                $PluginManager->trigger('product_evaluate_done', $field_row);
    
    
                $store_id = $order_item_row[0]['store_id'];
                
                $points_evaluate_good = Base_ConfigModel::getConfig('points_evaluate_good');
                User_ResourceModel::points($field_row['user_id'], $points_evaluate_good, PointsTypeModel::POINTS_TYPE_EVALUATE_PRODUCT, sprintf(__('评论获取积分 %s'), $points_evaluate_good), $store_id);
                User_InfoModel::experience($field_row['user_id'], Base_ConfigModel::getConfig('exp_evaluate_good'), Base_UserLevelModel::EXP_TYPE_EVALUATE_PRODUCT);
            }
        }
        else
        {

            throw new Zero_Exception_Db(__('该订单商品已进行评价!'));
        }

        return is_ok($rs_row);
    }
}

