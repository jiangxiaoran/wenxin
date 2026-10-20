<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 收藏模型
 *
 * @category   Framework
 * @package    Model
 * @author     Luo
 * @copyright  Copyright (c) 2019-09, Luo
 * @version    1.0
 * @todo
 */
class Moments_CollectionModel extends Zero_Model
{
    public $_cacheName       = 'moments';
    public $_tableName       = 'moments_collection';
    public $_tablePrimaryKey = 'collection_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'moments_collection_cond'=>array(
            'user_id' => null,
            'moments_id' => null
        )
    );

    public $_validateRules = array('integer'=>array('collection_id', 'moments_id', 'user_id', 'collection_time'));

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

    /**
     * 是否点赞
     *
     * @access public
     */
    public function isCollect($moments_id,$user_id){
        $res = $this->findOne(array('moments_id'=>$moments_id,'user_id'=>$user_id));

        return $res ? $res['collection_id'] : 0;
    }
}

