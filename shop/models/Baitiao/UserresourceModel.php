<?php
if (!defined('ROOT_PATH')) exit('No Permission');


/**
 * Class Baitiao_UserresourceModel
 * 白条账户表
 */

class Baitiao_UserresourceModel extends Zero_Model
{

    public $_cacheName       = 'baitiao_userresource';
    public $_tableName       = 'baitiao_userresource';
    public $_tablePrimaryKey = 'id';
    public $_useCache        = false;
    public $_useListCache    = false;
    public $fieldType = array();
    public $_multiCond = array(
        'baitiao_userresource_cond' => array(
            'id' =>null ,
            'user_account' =>null,
            'status' =>null,
            'user_id' =>null
        )
    );

    public $_validateRules = array();

    public $_validateLabels= array();


    public function __construct(&$db_id='shop_data', &$user=null)
    {
        $this->_useCache  = CHE;

        $this->_tabelPrefix  = TABLE_SHOP_DATA_PREFIX;
        parent::__construct($db_id, $user);
    }

    // 状态列表
    public static function getStatusList(){
        $list = [] ;
        $list[0] = "关闭";
        $list[1] = "待审核";
        $list[2] = "审核通过";
        $list[3] = "审核不通过";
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


    public function getLists($column_row=array(), $sort=array(), $page=1, $rows=500)
    {
        $data = $this->lists($column_row, $sort, $page, $rows);
        foreach ($data["items"] as $k=>$v){
            $data["items"][$k]["statuslabel"] = self::statusLabel($v["status"]);
            $data["items"][$k]["avaiablelimit"] = $v["cashlimit"] -  $v["usedlimit"] ;
           //  $data["items"][$k]["usedlimit"] = $v["cashlimit"] -  $v["avaiablelimit"] ;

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


    // 还款处理成功

    // 处理白条还款功能 , 还款成功，更新白条的一下信息
    public  static function  baitiaoHandler($tradrows=[]){
        $falg = true ;

        $billrecordid = $tradrows["billrecordid"] ;
        $billnoid = $tradrows["billnoid"] ;
        $baitiaoaccountid = $tradrows["baitiaoaccountid"] ;
        $trade_amount = $tradrows["trade_amount"] ;

        $Baitiao_RepayrecordModel = new Baitiao_RepayrecordModel();
        $Baitiao_ConsumerecordModel = new Baitiao_ConsumerecordModel();

        // 更新还款流水 ，更新状态
        $recorddata = array();
        $recorddata['status'] = 2     ; //
        $recorddata['paytime'] = date("Y-m-d H:i:s")    ; // 账号类型
        $flag1 =  $Baitiao_RepayrecordModel->editBase($billrecordid, $recorddata);



        $falg =  $falg && $flag1 ;

        // 查询一下还款的本金
        $where = [] ;
        $where["id"] = $billrecordid;
        $billrecordinfo = $Baitiao_RepayrecordModel ->findOne($where);
        $bashcash = $billrecordinfo["bashcash"] ;
        $user_id = $billrecordinfo["user_id"] ;


        // 账单更新已经还款的金额
        $consumedata = [] ;
        $consumedata['repaycash'] = $trade_amount ;  // 实际还款总额 本金 + 利息
        $consumedata['repaybashcash'] = $bashcash ; // 还款本金

        $flag1  = Baitiao_ConsumerecordModel::getInstance()->edit($billnoid, $consumedata, true);
        $falg =  $falg && $flag1 ;


        $consumedata = [] ;
        $consumedata['returnpaytime'] =  date("Y-m-d H:i:s")    ; // 这个账单的还款时间
        $flag1  = Baitiao_ConsumerecordModel::getInstance()->edit($billnoid, $consumedata);
        $falg =  $falg && $flag1 ;


        // 如果本金 已经还完 则结束

        $where = [] ;
        $where["id"] = $billnoid;
        $billrecordinfo = $Baitiao_ConsumerecordModel ->findOne($where);
        $repaybashcash = $billrecordinfo["repaybashcash"] ;
        $record_total = $billrecordinfo["record_total"] ;
        if($repaybashcash >= $record_total){
            $consumedata = [] ;
            $consumedata['repaystatus'] = 2 ;  //2 结清
            $flag1  = Baitiao_ConsumerecordModel::getInstance()->edit($billnoid, $consumedata);
            $falg =  $falg && $flag1 ;
        }

        // 白条账户变化
        // 更新使用的额度，减少
        $baitiaoresourcedata = [] ;
        $baitiaoresourcedata['usedlimit'] = "-".$bashcash ;
        $baitiaoresourcedata['uptimes'] = date("Y-m-d H:i:s") ;
        $flag1 = Baitiao_UserresourceModel::getInstance()->edit($baitiaoaccountid, $baitiaoresourcedata, true);
        $falg =  $falg && $flag1 ;


        // 增加流水记录
        $where = [] ;
        $where["user_id"] = $user_id ;
        $baitiaoinfos =  Baitiao_UserresourceModel::getInstance()->findOne($where);
        $Baitiao_RecordModel = new Baitiao_RecordModel();
        $fieldrow = [] ;
        $fieldrow["user_id"] = $user_id  ;
        $fieldrow["record_total"] = $bashcash  ;
        $fieldrow["current_total"] =  $baitiaoinfos["cashlimit"] -  $baitiaoinfos["usedlimit"] ;
        $fieldrow["record_title"] = "还款"  ;
        $fieldrow["record_desc"] = "还款"  ;
        $fieldrow["record_time"] =date("Y-m-d H:i:s")  ;
        $fieldrow["type_id"] = "1202" ;
        $flag1 = $Baitiao_RecordModel ->addBase($fieldrow);

        return $falg ;
    }




}
