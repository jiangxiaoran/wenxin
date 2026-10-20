<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 题库 - 选项表
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-12-18, Javi
 * @version    1.0
 * @todo
 */
class Exam_UserModel extends Zero_Model
{
    public $_cacheName       = 'exam_user';
    public $_tableName       = 'exam_user';
    public $_tablePrimaryKey = 'record_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();
	
	
    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'exam_user_cond'=>array(
            'record_id'=>null,
            'user_account'=>null,
            'user_score'=>null,
            'user_answer_num'=>null,
            'pass_or_not'=>null,
            'answer_add_time'=>null,
            'user_id' => null
        )
    );

    public $_validateRules = array();

    public $_validateLabels= array();


    //是否及格
    const EXAM_PASS = 1;  //及格
    const EXAM_NOT  = 2;  //不及格


    /**
     * @param string $user  User Object
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id='shop_data', &$user=null)
    {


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


    /*
     * 保存/验证管家的答题记录
     * @param $user_id
     * @param $param
     * @return array
     */
    public function addHistory($user_id=0, $param = array()){
        $data   = array();
        $rs_row = array();
        $Exam_AnswerModel = Exam_AnswerModel::getInstance();
        $Exam_ItemModel   = Exam_ItemModel::getInstance();
        $exammodel = new Exam_BaseModel();
        $time     = time();
        $dateTime = date('Y-m-d H:i:s', $time);
        $question       = $param['question'];          //返回的题目列表-》题目总数量
        $question_items = $param['question_item'];    //单题分数
        if($user_id>0){
        }else{
            return  false ;
        }

        //用户答题的总数量
        $exam_num = count($question);
        if($exam_num>0){
        }else{
            return  false ;
        }

        $list = [] ;
        $userExamOptList = [] ; // 用户参与答题的
            // 验证数据有效性
            foreach ($question as $k=>$v){
                $exam_id = $v ;
                $where = [] ;
                $where["exam_id"] =  $exam_id ;
                $exambase =  $exammodel->findOne($where);
                if($exambase){

                }else{
                    throw  new Exception("题目id错误");
                    return  false;
                }
                $exam_type = $exambase["exam_type"];


                $question_item = $question_items[$exam_id];
                $usercheclkids= ""; // 用户选择的的项

                if($exam_type == 3 && $question_item){
                    $usercheclkids =   $question_item ;
                }else{
                    if($question_item && is_array( $question_item)){
                        $usercheclkids = implode(",",$question_item);
                    }else{
                        $usercheclkids = "";
                    }
                }

                if($usercheclkids != ""){
                    $userExamOptList[] = $exam_id ;
                }else{
                    continue ;
                }


                $item = [] ;
                $item["exam_id"] =  $exam_id ;
                $item["usercheclkids"] =  $usercheclkids ;
                $item["exam_type"] =  $exam_type ; // 类型
                $list[] =  $item ;
            }
            $userExamOptNum = count($userExamOptList);
            if($exam_num  <=  $userExamOptNum){

            }else{
                throw  new Exception("所有题目必须选择完");
                return  false;
            }

            $examIds = [] ;
            foreach ( $list as $k=>$v){
                $item = [] ;
                $item["exam_id"] = $v["exam_id"] ;
                $item["item_id"] = $v["usercheclkids"] ;
                $examIds[] =  $item ;
            }

        // 组装成content的数据信息
        $content = [] ;
        foreach($list as $k=>$v){
            $exam_id =  $v["exam_id"] ;
            $usercheclkids =  $v["usercheclkids"] ;
            $exam_type =  $v["exam_type"] ;

            $where = [] ;
            $where["exam_id"] =  $exam_id ;
            $exambase =  $exammodel->findOne($where);


            $item = [] ;
            $item["id"] =  $exam_id ;
            $item["title"] =  $exambase["exam_title"] ;
            $item["exam_type"] =  $exambase["exam_type"] ;
            if($item["exam_type"] == 3){
                // 赋值输入的内容
                if($usercheclkids && is_array($usercheclkids)){
                    $usercheclkids = array_values($usercheclkids) ;
                    $item["item_option"] =   $usercheclkids[0] ;
                }elseif($usercheclkids && is_string($usercheclkids)){
                    $item["item_option"] =   $usercheclkids[0] ;
                }else{
                    $item["item_option"] =   "" ;
                }

            }else{

                //选择题目
                $itemData                = $Exam_ItemModel->findOne(array('exam_id'=> $exam_id));
                $item_option = array_values(json_decode($itemData['item_option'], true));
                $usercheclkids = explode(",",$usercheclkids);
                foreach ($item_option as $ok=>$ov){
                    if(in_array($ok,$usercheclkids)){
                        $item_option[$ok]["item_check"] = 1;
                    }else{
                        $item_option[$ok]["item_check"] = 0;
                    }
                }
                $item["item_option"] =   $item_option;
            }
            $content[] =  $item ;
        }



        $coupon_type = Exam_RuleModel::getInstance()->getRuleValue('coupon_type');
        $couponplat_id = Exam_RuleModel::getInstance()->getRuleValue('couponplat_id');
        $couponsign_id = Exam_RuleModel::getInstance()->getRuleValue('couponsign_id');
        $coupon_id = 0 ;
        if($coupon_type == 1){
            $coupon_id =   $couponplat_id ;
        }
        if($coupon_type == 2){
            $coupon_id =   $couponsign_id ;
        }






        $flag = true ;
        $this->sql->startTransactionDb();


        //获取及格分数线
        $fractionScore        = Exam_RuleModel::getInstance()->getRuleValue('exam_fraction_score');      //单题分数
        $fractionalLine       = Exam_RuleModel::getInstance()->getRuleValue('exam_fractional_line');     //及格分数线

        $where = [] ;
        $where["user_id"] = $user_id;
        $info = $this ->findOne($where);

        //基础信息
        $data   = array();
        $data['exam_num']             = $exam_num;                   //题目总数量
        $data['exam_line']            = $fractionalLine;                       //及格分数线
        $data['total_score']          = $fractionScore * $exam_num; //题目总分
        $data['user_answer_num']      = $userExamOptNum;             //用户 - 已答题数量
        $data['user_answer_pass_num'] = $userExamOptNum;                   //用户 - 已答题数量
        $data['user_score']           = $fractionScore * $userExamOptNum;       //用户 - 答题得分
        $data['user_id']              = $user_id;                    //用户 - 用户ID
        $data['user_account']         = User_BaseModel::getInstance()->getOne($user_id)['user_account'];      //用户 - 用户账户
        $data['pass_or_not']          = self::EXAM_PASS ;    //用户 - 是否及格
        $data['answer_add_time']      = $dateTime;                   //用户 - 提交时间
        $data['exam_ids']             = json_encode($examIds);       //用户 - 所答题ID
        $data['contents']             = json_encode($content);

        //添加道答题的基础信息表
        if($info){
            $flag = $this->edit( $info["record_id"],$data,true);
        }else{
            $flag = $this->add($data);
        }
        check_rs($flag, $rs_row);

        // 方法优惠券给用户
        $User_VoucherModel = new User_VoucherModel();
        if($coupon_id >0 && $user_id>0){
            $activity_id = $coupon_id ;
            $activity_row = Store_ActivityBaseModel::getInstance()->get($activity_id);
            if($activity_row){
            }else{
                $flag = $flag && false ;
            }

            $voucher_subtotal = $activity_row[$activity_id]['activity_rule']['requirement']['buy']['subtotal'];
            $voucher_price = $activity_row[$activity_id]['activity_rule']['voucher_price'];
            $voucher_end_date = $activity_row[$activity_id]['activity_rule']['voucher_end_date'];
            $store_id = $activity_row[$activity_id]['store_id'];

            if($store_id){
                $type = 1 ;
            }else{
                $type = 2 ;
            }

            $uservouchrow = [] ;
            $uservouchrow["activity_id"] = $activity_id ;
            $uservouchrow["voucher_state_id"] = 1501 ;
            $uservouchrow["user_voucher_time"] = date("Y-m-d H:i:s") ;
            $uservouchrow["user_id"] = $user_id ;
            $uservouchrow["voucher_price"] =  $voucher_price ;
            $uservouchrow["voucher_subtotal"] =  $voucher_subtotal ;
            $uservouchrow["voucher_end_date"] = $voucher_end_date ;
            $uservouchrow["store_id"] = $store_id ;
            $uservouchrow["type"] = $type ;  // '类型 1 店铺普通优惠券  2平台优惠券 3 平台满减券

            $user_voucher_id = $User_VoucherModel->add($uservouchrow, true);
            if ($user_voucher_id) {

            }else{
                $flag = $flag && false ;
            }
            $activity_row['activity_rule'] = $activity_row[$activity_id]['activity_rule'];
            $activity_row['activity_rule']['voucher_quantity_use'] = $activity_row[$activity_id]['activity_rule']['voucher_quantity_use'] + 1;
            $activity_row['activity_rule']['voucher_quantity_free'] = $activity_row[$activity_id]['activity_rule']['voucher_quantity_free'] - 1;
            $flag1 = Store_ActivityBaseModel::getInstance()->edit($activity_id, $activity_row);
            $flag = $flag && $flag1 ;
        }
        check_rs($flag, $rs_row);
        //todo 记录错题暂时不开发
        //提交
        if (is_ok($rs_row) && $this->sql->commitDb())
        {
            $flag = true ;
        }
        else
        {
            $this->sql->rollBackDb();
           $flag = false ;
        }

        return $flag;
    }


    /**
     * 管家 - 判断管家是否允许考试
     * @param null $user_id
     * @return array
     */
    public function isAllowExam($user_id = null){

        $data = array('flag'=>true);
        return $data;
    }


    /**
     * 获取平台设置的考试不通过间隔时间
     * 返回时间戳
     * @return int
     */
    public function getPlantSpaceUnix(){

        $exam_space_time = Exam_RuleModel::getInstance()->getRuleValue('exam_space_time');

        $spaceTime       = $exam_space_time * 60;

        return $spaceTime;
    }

}

