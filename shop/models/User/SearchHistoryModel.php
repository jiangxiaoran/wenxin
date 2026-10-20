<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 用户搜索历史记录模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-05-26, Javi
 * @version    1.0
 * @todo
 */
class User_SearchHistoryModel extends Zero_Model
{
    public $_cacheName       = 'user';
    public $_tableName       = 'user_search_history';
    public $_tablePrimaryKey = 'search_id';
    public $_useCache        = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'user_search_history_cond'=>array(
            'user_id'=>null
        )
    );

    public $_validateRules = array('integer'=>array('search_nums', 'user_id'));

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
     * 搜索
     *
     * @param  string $search_keyword  关键词
     * @param  int $user_id user_id
     * @return bool $flag
     * @access public
     */
    public function addSearchKeyword($search_keyword, $user_id=null)
    {
        $flag = false;
        
        if (null === $user_id)
        {
            $user_id = Zero_Perm::getUserId();
        }
        
        if ($user_id && $search_keyword)
        {
            $field_row = array();
    
            $field_row['search_id']              = md5(sprintf('%s-%s', $user_id, $search_keyword)) ;
            
            if ($this->get($field_row['search_id']))
            {
                $field_row['search_nums']            = 1                ;
            }
            else
            {
                $field_row['search_keyword']         = $search_keyword            ; // 搜索关键词
                $field_row['search_char_index']      = Text_Pinyin::pinyin($search_keyword)          ; // 拼音索引
                $field_row['search_nums']            = 1                ;
                $field_row['user_id']                = $user_id                    ; // 搜索用户
            }
            
            $flag = parent::save($field_row, true, true);
    
        }
        
        return $flag;
    }
}

