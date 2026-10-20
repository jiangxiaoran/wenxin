<?php
if (!defined('ROOT_PATH')) exit('No Permission');

/**
 * Class Baitiao_ConsumerecordModel
 * 白条消费记录
 */


class Baitiao_ConsumerecordModel extends Zero_Model
{

    public $_cacheName       = 'baitiao_consumerecord';
    public $_tableName       = 'baitiao_consumerecord';
    public $_tablePrimaryKey = 'id';
    public $_useCache        = false;
    public $_useListCache    = false;
    public $fieldType = array();
    public $_multiCond = array(
        'baitiao_consumerecord_cond' => array(
            'id'=>null,
            'order_id'=>null,
            'username' =>null,
            'status' =>null,
            'user_id' =>null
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

    // 账单类型列表信息
    public static function getTypeList(){
        $list = [] ;
        $list[0] = "其他";
        $list[1201] = "购物";
        return $list ;
    }
    //获取账单类型
    public  static function  typeLabel($code=0){
        $name = "";
        $list = self::getTypeList();
        if(isset($list[$code])){
            $name = $list[$code] ;
        }
        return $name  ;
    }

    public function getLists($column_row=array(), $sort=array(), $page=1, $rows=500)
    {
        $sort["id"] = "DESC" ;
        $data = $this->lists($column_row, $sort, $page, $rows);
        foreach ($data["items"] as $k=>$v){
            $data["items"][$k]["statuslabel"] = self::statusLabel($v["status"]);
            $data["items"][$k]["typelabel"] = self::typeLabel($v["type_id"]);

            $repaystatuslabel = "";
            if($v["repaycash"] *1 ==0){
                $repaystatuslabel = "待还款";
            }elseif($v["repaycash"] >=$v["record_total"]){
                $repaystatuslabel = "已结清";
            }elseif($v["repaycash"] >0 && $v["repaycash"] < $v["record_total"]){
                $repaystatuslabel = "还款中";
            }
            $data["items"][$k]["repaystatuslabel"] = $repaystatuslabel ; // 还款状态

            $paytime = strtotime($v["paytime"]);
            $periods = 1 ;// 天，默认一天
            if($v["periods"] >0){
                $periods = $v["periods"] ;
            }
            $payendtime = $paytime + $periods*24*60*60 ;
            $data["items"][$k]["paydatetime"] = date("Y-m-d",$payendtime); // 还款日期



        }
        return $data;
    }

    // 获取账单详情

    public function getBillDetails($where=[]){

        // 会员的利息问题
        $Baitiao_UserresourceModel = new Baitiao_UserresourceModel();
        $Baitiao_ConsumerecordModel = new Baitiao_ConsumerecordModel();
        $info =  $Baitiao_ConsumerecordModel ->findOne($where);
        if($info ){

            $where = [];
            $where["user_id"] = $info["user_id"];
            // $baitiaoinfo = $Baitiao_UserresourceModel ->findOne($where);


            $info["statuslabel"] = self::statusLabel($info["status"]);
            $info["typelabel"] = self::typeLabel($info["type_id"]);
            $repaystatuslabel = "";
            if($info["repaybashcash"] *1 ==0){
                $repaystatuslabel = "待还款";
            }elseif($info["repaybashcash"] >=$info["record_total"]){
                $repaystatuslabel = "已结清";
            }elseif($info["repaybashcash"] >0 && $info["repaybashcash"] < $info["record_total"]){
                $repaystatuslabel = "还款中";
            }
            $info["repaystatuslabel"] = $repaystatuslabel ; // 还款状态

            $paytime = strtotime($info["paytime"]);
            $periods = 1 ;// 天，默认一天
            if($info["periods"] >0){
                $periods = $info["periods"] ;
            }
            $payendtime = $paytime + $periods*24*60*60 ;
            $info["paydatetime"] = date("Y-m-d",$payendtime); // 还款日期

            // 是否显示还款按钮，默认显示
            // 本金都还完了就不用还了
            $huancan = 1 ;
            if($info["repaybashcash"] >= $info["record_total"]){
                $huancan = 2 ;
            }
            $info["huancan"] = $huancan ;

            // 应该还金额 = 本金 + 利息

            // 应还的本金
            $cancash = $info["record_total"] - $info["repaybashcash"] ;
            // 利率
            $rates = 0;
            if($info["rates"]){
                $rates = $info["rates"]/100;
            }
            // 付款时间就是签约时间
            $paytime = strtotime($info["paytime"]) ;
            if($info["returnpaytime"]){
                $paytime = strtotime($info["returnpaytime"]) ;
            }
            $spancetime = (time()  - $paytime) / 86400 ;
            $spancetime = round($spancetime); // 实际使用天数
            $userrecash = $cancash  + $cancash * $rates * $spancetime ;
            $userrecash = sprintf("%.2f",  $userrecash);
            // 应还金额
            $info["userrecash"] = $userrecash ;

            $info["cancash"] = $cancash ;  // 本金
            $info["userates"] = $rates ; // 利率
            $info["useday"] = $spancetime ; // 已经使用天数


        }
        return  $info ;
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
