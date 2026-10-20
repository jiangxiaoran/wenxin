<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 页面导航模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-07-04, Javi
 * @version    1.0
 * @todo
 */
class Base_SiteNavModel extends Zero_Model
{
    public $_cacheName       = 'base';
    public $_tableName       = 'base_site_nav';
    public $_tablePrimaryKey = 'nav_id';
    public $_useCache        = false;

    public $fieldType = array('nav_title'=>'HTML', 'nav_url'=>'HTML', 'nav_dropdown_menu'=>'SOURCE');

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'base_site_nav_cond'=>array(
            'nav_enable'=>null,
            'nav_for'=>null,
            'nav_position' => null
        )
    );

    public $_validateRules = array('integer'=>array('nav_id', 'nav_type', 'nav_item_id', 'nav_position', 'nav_target_blank', 'nav_order', 'nav_enable', 'nav_buildin'));

    public $_validateLabels= array();


    /**
     * @param string $user  User Object
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id='shop_data', &$user=null)
    {
        $this->_useCache  = true;
        $this->_useListCache  = true;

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

