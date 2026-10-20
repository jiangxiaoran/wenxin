<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 题库模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-12-18, Javi
 * @version    1.0
 * @todo
 */
class Exam_BaseModel extends Zero_Model
{
    public $_cacheName       = 'exam_base';
    public $_tableName       = 'exam_base';
    public $_tablePrimaryKey = 'exam_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();
	
	
    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'exam_base_cond'=>array(
            'exam_id'=>null,
            'exam_title'=>null,
            'oper_user_id'=>null,
            'exam_save_time'=>null,
            'exam_type'=>null,
            'exam_state'=>null,
        )
    );

    public $_validateRules = array();

    public $_validateLabels= array();


    //问题类型 1-单选 2-多选 3-问答
    const EXAM_TYPE_ONE  = 1;
    const EXAM_TYPE_MUCH = 2;
    const EXAM_TYPE_QA   = 3;

    //状态
    const EXAM_STATE_PASS   = 1;  //启用
    const EXAM_STATE_NORMAL = 2;  //禁用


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


    /*
     * 保存选项内容
     * @param $exam_id
     * @param $param
     * @return bool
     */
    public function saveExam($exam_id, $param){
        $flag = false;

        $time     = time();
        $dateTime = date('Y-m-d H:i:s', $time);
        $user_id  = Zero_Perm::getUserId();

        if($param['item_option']){

            $rs_row = array();
            $Exam_AnswerModel = Exam_AnswerModel::getInstance();
            $Exam_ItemModel   = Exam_ItemModel::getInstance();


            //exam_base
            $examBase = array();
            $examBase['exam_title']     = $param['exam_title'];     //题目
            $examBase['exam_type']      = $param['exam_type'];      //类型
            $examBase['exam_state']     = $param['exam_state'];     //状态
            $examBase['exam_analysis']  = $param['exam_analysis'];  //解析
            $examBase['exam_save_time'] = $dateTime;
            $examBase['oper_user_id']   = $user_id;


            //exam_item 数据处理
            $examItem     = $param['item_option'];
            $checkId      = $param['checkId'];     //选项内容的答案

            $itemOption   = array();
            $index        = 1;
            $answerLetter = '';     //答案英文
            $answerNumber = '';     //答案数字

            foreach ($examItem as $key=>$value){

                $itemOption[$index]['item_name']  = $value;

                //判断哪个是正确答案
                $letter    = $this->getEnglishLetter($index);
                $itemOption[$index]['item_check']      = false;
                $checkFlag = false;
                if($checkId == $key){   //因为是单选题型 所以在此处做chek判断，防止覆盖
                    $checkFlag    = true;
                    $answerLetter = $letter;  //英文字母答案
                    $answerNumber = $index;   //数字答案
                }

                $itemOption[$index]['item_check']  = $checkFlag;

                $itemOption[$index]['letter_sort'] = $letter;     //英文排序
                $itemOption[$index]['number_sort'] = $index;      //数字排序

                $index++;
            }

            //exam_item 选项表
            $item_row = array();
            $item_row['item_option'] = json_encode($itemOption);

            //exam_answer 答案表
            $examAnswer = array();

            $examAnswer['answer_letter'] = $answerLetter;  //英文字母答案
            $examAnswer['answer_number'] = $answerNumber;  //数字答案

            //开启事务
            $this->sql->startTransactionDb();

            //判断是新增还是修改
            if($exam_id){

                //exam_base 题目表
                $flag = $this->edit($exam_id, $examBase);
                check_rs($flag, $rs_row);

                //exam_item 选项表
                $itemData = $Exam_ItemModel->findOne(array('exam_id'=>$exam_id));
                $item_id  = $itemData['item_id'];

                $flag = $Exam_ItemModel->edit($item_id, $item_row);
                check_rs($flag, $rs_row);

                //exam_answer 答案表
                $answerData = $Exam_AnswerModel->findOne(array('exam_id'=>$exam_id, 'item_id'=>$item_id));
                $answer_id  = $answerData['answer_id'];

                $flag = $Exam_AnswerModel->edit($answer_id, $examAnswer);
                check_rs($flag, $rs_row);


            }else{

                //exam_base 题目表
                $exam_id = $this->add($examBase, true);
                check_rs($exam_id, $rs_row);

                //exam_item 选项表
                $item_row['exam_id']   = $exam_id;
                $item_id = $Exam_ItemModel->add($item_row, true);
                check_rs($item_id, $rs_row);

                //exam_answer 答案表
                $examAnswer['exam_id']       = $exam_id;       //题目表ID
                $examAnswer['item_id']       = $item_id;       //题目表ID
                $flag = $Exam_AnswerModel->add($examAnswer);
                check_rs($flag, $rs_row);

            }

            //提交
            if(is_ok($rs_row) && $this->sql->commitDb()){
                 $flag = true;
            }else{
                $this->sql->rollBackDb();
                $flag  = false;
            }
        }

        return $flag;
    }


    /**
     * 根据数字返回英文字母
     * @param $index 26(max)
     * @return string
     */
    public function getEnglishLetter($index){
        $letter = '';

        if($index <= 26){

            $index  = $index - 1; //因为初始index的默认值为1，所以在此处减一

            $eng    = array("A","B","C","D","E","F","G","H","I","J","K","L","M","N","O","P","Q","R","S","T","U","V","W","X","Y","Z");
            $letter = $eng[$index];

        }

        return $letter;
    }


    /*
     * 获取题目的详情
     * @param $exam_id
     * @return array
     */
    public function getExamDetail($exam_id){

        $data = array();
        if($exam_id){
            $Exam_AnswerModel = Exam_AnswerModel::getInstance();
            $Exam_ItemModel   = Exam_ItemModel::getInstance();


            //base
            $data['base']   = $this->getOne($exam_id);

            //item
            $data['item']   = $Exam_ItemModel->findOne(array('exam_id'=>$exam_id));
            $item_id        = $data['item']['item_id'];
            $data['item']['item_option'] = array_values(json_decode($data['item']['item_option'], true));

            //answer
            $data['answer'] = $Exam_AnswerModel->findOne(array('exam_id'=>$exam_id, 'item_id'=>$item_id));
        }


        return $data;
    }


    /*
     * 平台 - 删除题目
     * @param $exam_id
     * @return bool
     */
    public function removeExam($exam_id){
        $flag = false;

        if($exam_id){
            $rs_row = array();


            $Exam_AnswerModel = Exam_AnswerModel::getInstance();
            $Exam_ItemModel   = Exam_ItemModel::getInstance();

            $this->sql->startTransactionDb();

            $flag = $this->remove($exam_id);
            check_rs($flag, $rs_row);

            //exam_item 选项表
            $itemData = $Exam_ItemModel->findOne(array('exam_id'=>$exam_id));
            $item_id  = $itemData['item_id'];
            $flag = $Exam_ItemModel->remove($item_id);
            check_rs($flag, $rs_row);

            //exam_answer 答案表
            $answerData = $Exam_AnswerModel->findOne(array('exam_id'=>$exam_id, 'item_id'=>$item_id));
            $answer_id  = $answerData['answer_id'];
            $flag = $Exam_AnswerModel->remove($answer_id);
            check_rs($flag, $rs_row);

            //提交
            if(is_ok($rs_row) && $this->sql->commitDb()){
                $flag = true;
            }else{
                $this->sql->rollBackDb();
                $flag  = false;
            }
        }

        return $flag;
    }


    /*
     * 管家 - 获取答题题目
     * @param $user_id
     * @return array
     * $randNum 抽取的数量
     */
    public function randomLists($user_id)
    {
        $data = array();

            $Exam_AnswerModel = Exam_AnswerModel::getInstance();
            $Exam_ItemModel   = Exam_ItemModel::getInstance();

            //获取所有启用的题目
            $exam_base_row = $this->find(array('exam_state'=>self::EXAM_STATE_PASS));
            $passExamNum   = count($exam_base_row);  //已启用的题目数量

            //获取设置的随机抽取考题数量
            $questionsNum  = Exam_RuleModel::getInstance()->getRuleValue('exam_number_of_questions');

            //比较 获取实际抽取数量
            $randNum = $passExamNum;

            $items = array();
            $indexArr = array_rand($exam_base_row, $randNum);  //随机抽取
            foreach ($indexArr as $key=>$val)
            {

                $row     = $exam_base_row[$val];

                $index = $key + 1 ;
                $row["index"] = $index ;

                //查询题目中的选项 及 答案表
                $itemData                = $Exam_ItemModel->findOne(array('exam_id'=>$row['exam_id']));
                $itemData['item_option'] = array_values(json_decode($itemData['item_option'], true));
                foreach ($itemData['item_option'] as $kk=>$vv){
                    $itemData['item_option'][$kk]["item_id"] = $kk;
                }
                $answerData              = $Exam_AnswerModel->findOne(array('exam_id'=>$row['exam_id'], 'item_id'=>$itemData['item_id']));

                //赋值
                $row['options']   = $itemData['item_option']; //fnn修改
                $row['answer'] = $answerData;
                $items[] = $row;
            }

            $data['items'] = $items;

            //获取及格分数线
            $fractionScore        = Exam_RuleModel::getInstance()->getRuleValue('exam_fraction_score');      //单题分数
            $fractionalLine       = Exam_RuleModel::getInstance()->getRuleValue('exam_fractional_line');     //分数线百分比
        $exam_title = Exam_RuleModel::getInstance()->getRuleValue('exam_title');
        $bannerimage = Exam_RuleModel::getInstance()->getRuleValue('bannerimage');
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

        //总分数
            $totalScore = $fractionScore * $randNum;
            //分数线
            $line       = ($totalScore * $fractionalLine) / 100;

            //赋值
            $data['line']              = $line;          //分数线
            $data['total_score']       = $totalScore;    //总分
            $data['exam_num']          = $randNum;       //题目数量
            $data['fraction_score']    = $fractionScore; //单题分数
        $data['exam_title']              = $exam_title;
        $data['coupon_type']              = $coupon_type;
        $data['bannerimage']              = $bannerimage;
        $data['coupon_id']              = $coupon_id;
            $data['time'] = Exam_RuleModel::getInstance()->getRuleValue('exam_space_time');


        return $data;
    }



}

