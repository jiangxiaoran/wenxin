<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 动态信息模型
 *
 * @category   Framework
 * @package    Model
 * @author     Luo
 * @copyright  Copyright (c) 2019-09, Luo
 * @version    1.0
 * @todo
 */
class Moments_BaseModel extends Zero_Model
{
    public $_cacheName       = 'moments';
    public $_tableName       = 'moments_base';
    public $_tablePrimaryKey = 'moments_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array('moments_content'=>'HTML','moments_preview'=>'JSON', 'moments_image'=>'DOT','moments_product_id'=>'DOT','moments_tag_id'=>'DOT');

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'moments_base_cond'=>array(
            'user_id' => null,
            'moments_title' => null,
            'moments_time' => null,
            'moments_type' => null,
            'moments_area_id' => null,
            'moments_tag_id'=>null,
            'moments_id' => null,
            'tag_id' => null,
            'moments_status' => null,
            'moments_draft' => null,
            'moments_preview' => null
        )
    );

    public $_validateRules = array('integer'=>array('moments_id', 'user_id', 'moments_type', 'moments_time', 'moments_status', 'moments_enable', 'moments_privacy', 'moments_comment_count', 'moments_forward_count', 'moments_like_count', 'moments_collection_count', 'moments_forward'), 'array'=>array('moments_image'));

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

