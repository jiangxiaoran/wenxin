<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 店铺统计模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-20, Javi
 * @version    1.0
 * @todo
 */
class Store_AnalyticsModel extends Zero_Model
{
    public $_cacheName       = 'store';
    public $_tableName       = 'store_analytics';
    public $_tablePrimaryKey = 'store_id';
    public $_useCache        = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'store_analytics_cond'=>array(
            'store_id' =>null
        )
    );

    public $_validateRules = array('integer'=>array('store_id', 'store_favorite_num', 'store_sales_num', 'store_evaluation_num'), 'numeric'=>array('store_evaluation_rate', 'store_desccredit', 'store_servicecredit', 'store_deliverycredit'));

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
     * @param  int   $store_id  主键值
     * @return array $rows 返回的查询内容
     * @access public
     */
    public function getAnalytics($store_id=null, $key_row=null, $sort_row=array())
    {
        $store_rows = $this->get($store_id, $key_row, $sort_row);
        
        foreach ($store_rows as $id=>$store_row)
        {
            //计算好评率
            //$store_rows[$id]['store_evaluation_rate'] = $store_row['store_servicecredit'] / $store_row['store_evaluation_num'] / 5 * 100;
            
            if ($store_row['store_evaluation_num'])
            {
                $desccredit = sprintf("%.1f", $store_row['store_desccredit'] / $store_row['store_evaluation_num']);
                $servicecredit = sprintf("%.1f", $store_row['store_servicecredit'] / $store_row['store_evaluation_num']);
                $deliverycredit = sprintf("%.1f", $store_row['store_deliverycredit'] / $store_row['store_evaluation_num']);
                //$evaluation_percent = sprintf("%.2f", ($store_row['store_deliverycredit'] + $store_row['store_servicecredit'] + $store_row['store_desccredit'])  / $store_row['store_evaluation_num'] * 100);
            }
            else
            {
                $desccredit = '5.0';
                $servicecredit = '5.0';
                $deliverycredit = '5.0';
                //$evaluation_percent = '100.00';
            }
            
            $store_rows[$id]['store_credit'] = array(
                //'evaluation_percent'=> $evaluation_percent,//店铺评价百分比，留给前端计算
                'store_desccredit'=>array('credit'=>$desccredit, 'percent'=>'__', 'percent_class'=>__('equal'), 'percent_text'=>__(''), 'text'=>__('描述相符')),
                'store_servicecredit'=>array('credit'=>$servicecredit, 'percent'=>'__', 'percent_class'=>__('equal'), 'percent_text'=>__(''), 'text'=>__('服务态度')),
                'store_deliverycredit'=>array('credit'=>$deliverycredit, 'percent'=>'__', 'percent_class'=>__('equal'), 'percent_text'=>__(''), 'text'=>__('发货速度'))
            );

            

            // 修改分数问平均分
               // pc上使用
            if($store_row['store_evaluation_num'] >0){
                   $store_rows[$id]['store_desccredit'] = sprintf("%.1f", $store_row['store_desccredit'] / $store_row['store_evaluation_num']);
                   $store_rows[$id]['store_servicecredit'] = sprintf("%.1f", $store_row['store_servicecredit'] / $store_row['store_evaluation_num']);
                   $store_rows[$id]['store_deliverycredit'] = sprintf("%.1f", $store_row['store_deliverycredit'] / $store_row['store_evaluation_num']);
            }




        }
    
        //临时处理, 格式化数据， 可以去除，修正调用的警告
        if (is_array($store_id))
        {
            foreach ($store_id as $id)
            {
                if (!isset($store_rows[$id]))
                {
                    $store_rows[$id] = array();
                }
            }
        }
        else
        {
            if (!$store_rows)
            {
                $store_rows = array($store_id => array());
            }
    
        }
        
        return $store_rows;
    }

     public function fixAnalyticsData( $data ){
        $store_id = array_column($data['items'], 'store_id');
        $store_rows = Store_BaseModel::getInstance()->get($store_id);
        foreach ($data['items'] as $key => $item) {
            $data['items'][$key] = array_merge($item,$store_rows[$item['store_id']]);
        }

        return $data;
    }

    
}

