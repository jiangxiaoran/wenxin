<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 题库 - 答案表
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-12-18, Javi
 * @version    1.0
 * @todo
 */
class Exam_AnswerModel extends Zero_Model
{
    public $_cacheName       = 'exam_answer';
    public $_tableName       = 'exam_answer';
    public $_tablePrimaryKey = 'answer_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();
	
	
    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'exam_answer_cond'=>array(
            'exam_id'=>null,
            'item_id'=>null,
            'answer_id'=>null,
            'answer_content'=>null,
        )
    );

    public $_validateRules = array();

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
     * 用户 - 判断选项是否正确 并 返回正确答案
     * @param $exam_id
     * @param $option
     * @return array
     */
    public function optionIsCorrect($exam_id, $option){
        $data        = array();
        $correctFlag = false;    //返回答案验证结果

        if($exam_id && $option){

            $answerData = $this->findOne(array('exam_id'=>$exam_id));

            //判断是英文还是数字
            if(preg_match("/^\d*$/",$option)){

                $correctFlag = $answerData['answer_number'] == $option ? true : false;  //判断答案是否正确

            }else if (preg_match("/^[A-Za-z]+$/",$option)){

                $correctFlag = strtoupper($answerData['answer_letter']) ==  strtoupper($option) ? true : false;  //判断答案是否正确

            }

            //返回详情
            $data['row']   = Exam_BaseModel::getInstance()->getExamDetail($exam_id);
        }


        if($correctFlag){
            $data['flag']  = true;
        }else{
            $data['flag']  = false;
        }

        return $data;
    }

}

