<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 交易明细-账户收支明细-资金流水-账户金额变化流水模型
 *
 * @category   Framework
 * @package    Model
 * @author     Xinze <i@xinze.me>
 * @copyright  Copyright (c) 2017-06-23, Xinze
 * @version    1.0
 * @todo
 */
class Consume_RechargeCardRecordModel extends Zero_Model
{
    public $_cacheName       = 'recharge_card_record';
    public $_tableName       = 'recharge_card_record';
    public $_tablePrimaryKey = 'id';
    public $_useCache        = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'recharge_card_record_cond'=>array(
            'user_id'=>null,
            'record_money' => null,
            'id'=>null,
            'create_time'=>null,
            'record_status'=>null,
            'type'=>null,
        )
    );

    public $_validateRules = array();

    public $_validateLabels= array();




    /**
     * @param string $user  User Object
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id='pay', &$user=null)
    {
        $this->_useCache  = false;

        $this->_tabelPrefix  = TABLE_PAY_PREFIX;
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



        foreach ($data['items'] as $k=>$item)
        {

        }
        return $data;
    }

    /**
     * @param array $param
     * @return bool
     * 添加记录信息
     */
    public function addRecordFlow($param=[]){
        $fieldrow = [] ;
        $fieldrow["user_id"] = $param["user_id"] ;
        $fieldrow["record_money"] = $param["record_money"] ;
        $fieldrow["create_time"] = date("Y-m-d H:i:s") ;
        $fieldrow["record_status"] = 2 ;
        $fieldrow["type"] = 1 ;
        $result = $this->add($fieldrow);
        return $result;
    }

    /**
     * @param array $list
     * 批量添加流水记录信息
     */
    public function  addBatchRecords($list=[]){
        $flag = true ;
        foreach($list as $k=>$v){
          $this ->addRecordFlow($v);
        }
        return $flag;
    }


}

