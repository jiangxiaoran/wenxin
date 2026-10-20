<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 砸金蛋大转盘抽奖记录模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-01-09, Javi
 * @version    1.0
 * @todo
 */
class Activity_LotteryHistoryModel extends Zero_Model
{
    public $_cacheName       = 'user';
    public $_tableName       = 'activity_lottery_history';
    public $_tablePrimaryKey = 'alh_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'activity_lottery_history_cond' => array(
            'activity_id' => NULL,
            'user_id'     => NULL,
            'alh_date'    => NULL,
            'alh_award_flag'    => NULL
        )
    );

    public $_validateRules = array('integer'=>array('alh_id', 'user_id', 'activity_id', 'alh_item_id'));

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
     * @param array $data
     * @param       $prize_rows
     * @return array
     */
    public static function fixActivityAwards($data = array(), $prize_rows = array())
    {
        if ($data) {
            if (Zero_Utils_Array::isMultiple($data)) {
                foreach ($data as $k => $v) {
                    $data[$k]['awards_name']  = isset($prize_rows[$v['alh_item_id']]['awards_name']) ? $prize_rows[$v['alh_item_id']]['awards_name'] : "";
                    $data[$k]['awards_title'] = isset($prize_rows[$v['alh_item_id']]['awards_title']) ? $prize_rows[$v['alh_item_id']]['awards_title'] : "";
                    $data[$k]['awards_image'] = isset($prize_rows[$v['alh_item_id']]['awards_image']) ? $prize_rows[$v['alh_item_id']]['awards_image'] : "";
                }
            } else {
                $data['awards_name']  = $prize_rows[$data['alh_item_id']]['awards_name'];
                $data['awards_title'] = $prize_rows[$data['alh_item_id']]['awards_title'];
                $data['awards_image'] = $prize_rows[$data['alh_item_id']]['awards_image'];
            }
        }

        return $data;
    }
}

