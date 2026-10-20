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
class Consume_PayMoneyRecordModel extends Zero_Model
{
    public $_cacheName       = 'paymoney_record';
    public $_tableName       = 'paymoney_record';
    public $_tablePrimaryKey = 'id';
    public $_useCache        = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'paymoney_record_cond'=>array(
            'id'=>null,
            'create_time' => null,
        )
    );
  
    public $_validateRules = array('integer'=>array('user_id'), 'numeric'=>array('record_money'), 'date'=>array('create_time',"finished_time"));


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
     * 添加记录信息
     * @param array $fieldRow [description]
     */
  
    public function addBase($fieldRow=array()){

        $flag =  $this ->add($fieldRow,true);
        return $flag ;

    }
 

}

