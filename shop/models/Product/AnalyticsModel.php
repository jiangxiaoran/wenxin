<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 产品统计信息模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-20, Javi
 * @version    1.0
 * @todo
 */
class Product_AnalyticsModel extends Zero_Model
{
    public $_cacheName       = 'product';
    public $_tableName       = 'product_analytics';
    public $_tablePrimaryKey = 'product_id';
    public $_useCache        = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'product_analytics_cond'=>array(
        )
    );

    public $_validateRules = array('integer'=>array('product_click', 'product_sale_num', 'product_favorite_num', 'product_evaluation_star', 'product_evaluation_num', 'product_evaluation_level_0', 'product_evaluation_level_1', 'product_evaluation_level_2', 'product_evaluation_level_3', 'product_evaluation_level_4', 'product_evaluation_level_5'));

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

        $data = $this->fixAnalyticsData( $data );
        return $data;
    }
    
    /**
     * 根据主键值，从数据库读取数据, 必须获取主键后再读取数据
     *
     * @param  int   $table_primary_key_value  主键值
     * @return array $rows 返回的查询内容
     * @access public
     */
    public function getAnalytics($table_primary_key_value=null, $key_row=null, $sort_row=array())
    {
        $analytics_rows = $this->get($table_primary_key_value, $key_row, $sort_row);
    
        foreach ($analytics_rows as $id=>$analytics_row)
        {
            //计算好评率
            $all = max(($analytics_row['product_evaluation_level_0'] + $analytics_row['product_evaluation_level_1'] + $analytics_row['product_evaluation_level_2'] + $analytics_row['product_evaluation_level_3'] + $analytics_row['product_evaluation_level_4'] + $analytics_row['product_evaluation_level_5']), 0);
            
            if (!$all)
            {
                $analytics_rows[$id]['evaluation_percent'] = 100;
            }
            else
            {
                // $analytics_rows[$id]['evaluation_percent'] =  sprintf('%.2f', max(($analytics_row['product_evaluation_level_4'] + $analytics_row['product_evaluation_level_5']), 0) / $all * 100);
                   $Product_CommentModel = Product_CommentModel::getInstance();
                $column_row = array();
                $column_row['product_id'] = $table_primary_key_value;

                // 根据打分情况获取评论总数
                $column_row['comment_scores:>'] = 3;
                $comment_num['good'] = $Product_CommentModel->getNum($column_row);
                unset($column_row['comment_scores:>']);

                $column_row['comment_scores'] = 3;
                $comment_num['satisfied'] = $Product_CommentModel->getNum($column_row);
                unset($column_row['comment_scores']);
                $column_row['comment_scores:<'] = 3;
                $comment_num['bad'] = $Product_CommentModel->getNum($column_row);
                unset($column_row['comment_scores:<']);
                $alls=$comment_num['bad']+ $comment_num['satisfied'] + $comment_num['good'];
                $analytics_rows[$id]['evaluation_percent'] =  sprintf('%.2f', max($comment_num['good'], 0) / $alls * 100);
            }
        }
    
        return $analytics_rows;
    }

    /**
     * 根据主键值，从数据库读取数据, 必须获取主键后再读取数据
     *
     * @param  int   $item_id  主键值
     * @return array $rows 返回的查询内容
     * @access public
     */
    public function getAnalyticsByItemId($item_id=null, $key_row=null, $sort_row=array())
    {
        $item_row = Product_ItemModel::getInstance()->getOne($item_id);
        $product_id = $item_row['product_id'];
    
        $rows = $this->getAnalytics($product_id, $key_row, $sort_row);
        return (array)@$rows[$product_id];
    }

   public function fixAnalyticsData( $data ){
        $product_id = array_column($data['items'], 'product_id');
        $product_rows = Product_BaseModel::getInstance()->get( $product_id );
        foreach ($data['items'] as $key => $item) {
            $data['items'][$key] = array_merge($row,$product_rows[$row['product_id']]);
        }

        return $data;
    }
}

