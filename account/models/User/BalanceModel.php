<?php if (!defined('ROOT_PATH')) exit('No Permission');

class User_BalanceModel extends Zero_Model
{
    public $_cacheName       = 'account';
    public $_tableName       = 'user_balance';
    public $_tablePrimaryKey = 'id';
    public $_useCache        = false;

    public $fieldType = array();


    public $_multiCond = array(
        'user_balance_cond'=>array(
            'user_id' => null,
            'freezen_time' => null,
            'freezen_state' => null,
            'freezen_no' => null,
            'order_no' => null,
            'freezen_amount' => null
        )
    );


    /**
     * @param string $user  User Object
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id='account', &$user=null)
    {
        $this->_useCache  = true;

        $this->_tabelPrefix  = TABLE_ACCOUNT_PREFIX;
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
     * 添加冻结记录
     * @param  int $user_id 用户ID
     * @param  int $freezen_amount  冻结金额
     * @return bool $flag
     * @access public
     */
    public function freeze($user_id,$freezen_amount,$freezen_no,$order_no){
        return $this->add([
            'user_id' => $user_id,
            'freezen_amount' => $freezen_amount,
            'freezen_time' => get_datetime(),
            'freezen_state' => 1,
            'freezen_no' => $freezen_no,
            'order_no' => $order_no
        ]);

    }


    /**
     * 解冻
     * @param  array $res
     * @return bool $flag
     * @access public
     */
    public function unfreeze($id,$unfreezen_amount){
        $banlance = $this->getOne($id);
        $banlanceRow = [
            'freezen_amount' => $banlance['freezen_amount'] - $unfreezen_amount,
            'unfreezen_time' => get_datetime()
        ];
        if($banlanceRow['freezen_amount'] <= 0){
            $banlanceRow['freezen_state'] = 2;
        }
        return $this->edit($id,$banlanceRow);
    }
}

