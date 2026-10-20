<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 统计模型
 *
 * @category   Framework
 * @package    Model
 * @author     Luo
 * @copyright  Copyright (c) 2019-09, Luo
 * @version    1.0
 * @todo
 */
class Moments_AnalyticsModel extends Zero_Model
{
    public $_cacheName       = 'moments';
    public $_tableName       = 'moments_analytics';
    public $_tablePrimaryKey = 'user_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'moments_analytics_cond'=>array(
            'user_id' => null,
            'moments_count' => null,
            'moments_like_count' => null,
            'moments_collection_count' => null,
            'follow_count' => null,
            'fans_count' => null
        )
    );

    public $_validateRules = array('integer'=>array('user_id', 'moments_count', 'moments_like_count', 'moments_collection_count','follow_count','fans_count'));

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

