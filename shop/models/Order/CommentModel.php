<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 订单店铺评价模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-09-16, Javi
 * @version    1.0
 * @todo
 */
class Order_CommentModel extends Zero_Model
{
    public $_cacheName       = 'order';
    public $_tableName       = 'order_comment';
    public $_tablePrimaryKey = 'order_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array('comment_image' => "DOT");

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'order_comment_cond'=>array(
            'store_id' => null,
            'order_id' => null,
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

    public function getStoreAnalytics($store_id){
        $data = array();
        $comment_rows = $this->find(array('store_id' => $store_id));

        $data['store_evaluation_num'] = count($comment_rows);
        $data['store_desccredit'] = array_sum(array_column($comment_rows, 'comment_store_desc_credit')) / $data['store_evaluation_num'];
        $data['store_servicecredit'] = array_sum(array_column($comment_rows, 'comment_store_service_credit')) / $data['store_evaluation_num'];
        $data['store_deliverycredit'] = array_sum(array_column($comment_rows, 'comment_store_delivery_credit')) / $data['store_evaluation_num'];

        return $data;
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

