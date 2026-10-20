<?php
if (!defined('ROOT_PATH')) exit('No Permission');


/**
 * Class Baitiao_RepayrecordModel
 * 白条还款记录
 */

class Baitiao_RepayrecordModel extends Zero_Model
{

    public $_cacheName       = 'baitiao_repayrecord';
    public $_tableName       = 'baitiao_repayrecord';
    public $_tablePrimaryKey = 'id';
    public $_useCache        = false;
    public $_useListCache    = false;
    public $fieldType = array();
    public $_multiCond = array(
        'baitiao_repayrecord_cond' => array(
            'id'=>null,
            'order_id'=>null,
            'username' =>null,
            'status' =>null,
            'user_id' =>null,
            'retype' =>null,
            'verifystatus' =>null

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

    // 状态列表
    public static function getStatusList(){
        $list = [] ;
        $list[1] = "待付款";
        $list[2] = "已付款";
        return $list ;
    }
    public  static function statusLabel($code=0){
        $name = "";
        $list = self::getStatusList();
        if(isset($list[$code])){
            $name = $list[$code] ;
        }
        return $name  ;
    }

    // 类型列表
    public static function getRetypeList(){
        $list = [] ;
        $list[1] = "在线支付";
        $list[2] = "线下支付";
        return $list ;
    }
    public  static function retyprLabel($code=0){
        $name = "";
        $list = self::getRetypeList();
        if(isset($list[$code])){
            $name = $list[$code] ;
        }
        return $name  ;
    }

    // 审核状态
    public static function getVrifyList(){
        $list = [] ;
        $list[0] = "";
        $list[1] = "待审核";
        $list[2] = "审核通过";
        $list[3] = "审核不通过";
        return $list ;
    }
    public  static function  verifyLabel($code=0){
        $name = "";
        $list = self::getVrifyList();
        if(isset($list[$code])){
            $name = $list[$code] ;
        }
        return $name  ;
    }


    public function getLists($column_row=array(), $sort=array(), $page=1, $rows=500)
    {
        $data = $this->lists($column_row, $sort, $page, $rows);

        foreach ($data["items"] as $k=>$v){
            $data["items"][$k]["statuslabel"] = self::statusLabel($v["status"]);
            $data["items"][$k]["retypelabel"] = self::retyprLabel($v["retype"]);
            $data["items"][$k]["verifystatuslabel"] = self::verifyLabel($v["verifystatus"]);
            if($v["retype"] ==2){
                $data["items"][$k]["statuslabel"] .="【".$data["items"][$k]["verifystatuslabel"]."】";
            }


        }


        return $data;
    }


    public function addBase($tip_data)
    {
        $data = $this->add($tip_data, true);
        return $data;
    }
    /**
     * 编辑信息信息
     *
     * @param  array $column_row where查询条件
     * @param  array $sort  排序条件order by
     * @param  int $page 当前页码
     * @param  int $rows 每页显示记录数
     * @return array $data 返回的查询内容
     * @access public
     */
    public function editBase($editid,$column_row=array())
    {
        //修改值 $column_row
        $data = $this->edit($editid,$column_row);
        return $data;
    }

}
