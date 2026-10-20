<?php if (!defined('ROOT_PATH')) exit('No Permission');
/*
 * @author     Javi <javi@xunyou021.com>
 */
class Exam_BaseCtl extends UserCenterController
{

    
    /*
     * Constructor
     *
     * @param  string $ctl 控制器目录
     * @param  string $met 控制器方法
     * @param  string $typ 返回数据类型
     * @access public
     */
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);

    }


    /*
     * 获取考题
     */
    public function lists()
    {
        $data = array();
        $user_id  = Zero_Perm::getUserId();
        $msg = '';
        $status = 200;

        $data = Exam_BaseModel::getInstance()->randomLists($user_id);

        $this->render('default', $data,$msg,$status);
    }


    /*
     * 题目详情
     */
    public function getDetail()
    {
        $data     = array();
        $user_id  = Zero_Perm::getUserId();

        $exam_id  = s('exam_id');
        if($exam_id && $user_id)
        {
            $data = Exam_BaseModel::getInstance()->getExamDetail($exam_id);
        }

        $this->render('default', $data);
    }


    /*
     * 判断选项是否正确
     */
    public function isCorrect()
    {
        $data = array();
        $flag = false;
        $msg  = __('');

        $user_id  = Zero_Perm::getUserId();
        if($user_id){

            $exam_id  = s('exam_id'); //题目ID
            $option   = s('option');  //选项

            if(!$exam_id){
                return  $this->render('default', $data, __('缺少题目ID！'), 250);
            }
            if(!$option){
                return  $this->render('default', $data, __('缺少选项！'), 250);
            }

           $data = Exam_AnswerModel::getInstance()->optionIsCorrect($exam_id, $option);

           if($data['flag']){
               $flag = true;
           }

        }else{
            $msg = __('请先登录！');
        }

        if($flag){

            $msg    = __('选择正确！');
            $status = 200;

        }else{

            $msg    = $msg ? $msg : __('选择错误！');
            $status = 250;

        }

        $this->render('default', $data, $msg, $status);
    }


    /*
     * 提交 - 保存答题记录
     * exam_options  [{'exam_id':1,'option':A},{'exam_id':2,'option':B}]
     */
    public function addAnswer()
    {

        $data     = array();
        $flag     = false;
        $msg      = "";
        $user_id  = Zero_Perm::getUserId();
        if($user_id >0){

        }else{
            $msg    = __('请先登录');
            $status = 250;
            $data = [] ;
            return $this->render('default', $data, $msg, $status);
        }

        $Exam_UserModel = Exam_UserModel::getInstance();
           // 验证一下这个人是否已经提交过了。
        $where = [] ;
        $where["user_id"] = $user_id;
        $info = $Exam_UserModel ->findOne($where);
        if($info){
           // $msg    = __('已经提交');
           // $status = 250;
            //$data = [] ;
            //return $this->render('default', $data, $msg, $status);
        }else{

        }


        $param        = array();
        $param['question']   = r('question'); //fnn修改
        $param['question_item']   = r('question_item'); //fnn修改

        $flag = $Exam_UserModel->addHistory($user_id, $param);

        if($flag)
        {
            $msg    = __('提交成功');
            $status = 200;
            $data['row'] = $flag;
        }else{

            $msg    = $msg ? $msg : __('提交失败');
            $status = 250;
        }

        $this->render('default', $data, $msg, $status);
    }


    /*
     * 设置信息
     * exam_options
     */
    public function rule()
    {

        $model = new Exam_RuleModel();
        $where = [] ;
        $where["rule_enable"] = 1 ;
        $list = $model ->find($where);
        $config = [] ;
        foreach ($list as $k=>$v){
            $config[$v["rule_key"]] = $v["rule_value"] ;
        }
        $msg    = __('提交成功');
        $status = 200;
        $data['config'] = $config;
        $data['notes'] = "字段说明：exam_status=1 开启 exam_status=其他关闭 ";
        $this->render('default', $data, $msg, $status);
    }




}
?>