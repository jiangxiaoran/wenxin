<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 管家题库控制器
 *
 * @package    Controller
 * @author     Sxl <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-26, Javi

 */
class Api_Exam_BaseCtl extends Api_Controller
{
  

    /**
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

    /**
     * 管家题库列表
     * 
     * @access public
     */
    public function lists()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();
        $data = array();

        $column_row = array();

        //权限判断
        if (Zero_Api_Controller::getPlantformRole())
        {

            $Exam_BaseModel = Exam_BaseModel::getInstance();


            if($exam_state = s('exam_state')){
                $column_row['exam_state'] = $exam_state;
            }

            if($exam_title = s('exam_title')){
                $column_row['exam_title:LIKE'] = '%' . $exam_title . '%';
            }

            $data = $Exam_BaseModel->getLists($column_row, $sort, $page, $rows);


            if($data['items']){
                foreach ($data['items'] as $key=>$val){
                    $detail = $Exam_BaseModel->getExamDetail($val['exam_id']);

                    $data['items'][$key]['item']   = $detail['item'];
                    $data['items'][$key]['answer'] = $detail['answer'];

                }
            }

        }

        $this->render('default', $data);
    }


    /**
     * 保存题目
     */
    public function save(){
        $data = array();
        $flag = false;
        $msg  = __('');


        //权限判断
        if (Zero_Api_Controller::getPlantformRole())
        {


             $item_option   = s('item_option');  //选项内容
             $checkId       = s('checkId');      //选中的答案
             $exam_title    = s('exam_title');   //题目
             $exam_type     = s('exam_type');    //类型
             $exam_state    = s('exam_state');   //状态
             $exam_analysis = s('exam_analysis');   //解析
             $exam_id       = s('exam_id');      //题目ID  用来判断是更改还是新增


            $data['item_option']   = $item_option;
            $data['checkId']       = $checkId;
            $data['exam_title']    = $exam_title;
            $data['exam_type']     = $exam_type;
            $data['exam_state']    = $exam_state;
            $data['exam_analysis'] = $exam_analysis;


            $flag = Exam_BaseModel::getInstance()->saveExam($exam_id, $data);  //保存选项

        }

        if($flag){

            $msg    = __('操作成功');
            $status = 200;

        }else{

            $msg    = $msg ? $msg : __('操作失败');
            $status = 250;

        }

        $this->render('default', $data);
    }


    /**
     * 删除题目
     */
    public function remove(){

        $data = array();
        $flag = false;
        $msg  = __('');


        //权限判断
        if (Zero_Api_Controller::getPlantformRole())
        {

            $exam_id       = s('exam_id');      //题目ID

            if($exam_id){

                $flag = Exam_BaseModel::getInstance()->removeExam($exam_id);

            }

        }

        if($flag){

            $msg    = __('操作成功');
            $status = 200;

        }else{

            $msg    = $msg ? $msg : __('操作失败');
            $status = 250;

        }

        $this->render('default', $data, $msg, $status);
    }


    /**
     * 设置规则
     */
    public function setRule(){
        $data = array();
        $flag = false;
        $msg  = __('');

        //权限判断
        if (Zero_Api_Controller::getPlantformRole())
        {

             $exam_title = s('exam_title');
             $bannerimage      = s('bannerimage');
             $coupon_type     = s('coupon_type');
             $couponplat_id          = s('couponplat_id');
             $couponsign_id          = s('couponsign_id');
            $exam_status         = s('exam_status');
            if($exam_title) {

            }else{
                    $msg    = __('标题不能为空');
                    $status = 250;
                    $data = [] ;
                    return $this->render('default', $data, $msg, $status);
            }
            if($coupon_type == 1){
                    $couponsign_id = 0 ;
            }
            if($coupon_type == 2){
                $couponplat_id = 0 ;
            }

            $model =Exam_RuleModel::getInstance() ->get("exam_title");
            if($model){
                Exam_RuleModel::getInstance()->edit('exam_title', array('rule_value'=>$exam_title));
            }else{
                $fieldrow = [] ;
                $fieldrow["rule_key"] = "exam_title";
                $fieldrow["rule_value"] = $exam_title;
                $fieldrow["rule_enable"] = 1;
                Exam_RuleModel::getInstance()->add($fieldrow);
            }

            $model =Exam_RuleModel::getInstance() ->get("bannerimage");
            if($model){
                Exam_RuleModel::getInstance()->edit('bannerimage', array('rule_value'=>$bannerimage));
            }else{
                $fieldrow = [] ;
                $fieldrow["rule_key"] = "bannerimage";
                $fieldrow["rule_value"] = $bannerimage;
                $fieldrow["rule_enable"] = 1;
                Exam_RuleModel::getInstance()->add($fieldrow);
            }

            $model =Exam_RuleModel::getInstance() ->get("coupon_type");
            if($model){
                Exam_RuleModel::getInstance()->edit('coupon_type', array('rule_value'=>$coupon_type));
            }else{
                $fieldrow = [] ;
                $fieldrow["rule_key"] = "coupon_type";
                $fieldrow["rule_value"] = $coupon_type;
                $fieldrow["rule_enable"] = 1;
                Exam_RuleModel::getInstance()->add($fieldrow);
            }
            $model =Exam_RuleModel::getInstance() ->get("couponplat_id");
            if($model){
                Exam_RuleModel::getInstance()->edit('couponplat_id', array('rule_value'=>$couponplat_id));
            }else{
                $fieldrow = [] ;
                $fieldrow["rule_key"] = "couponplat_id";
                $fieldrow["rule_value"] = $couponplat_id;
                $fieldrow["rule_enable"] = 1;
                Exam_RuleModel::getInstance()->add($fieldrow);
            }
            $model =Exam_RuleModel::getInstance() ->get("couponsign_id");
            if($model){
                Exam_RuleModel::getInstance()->edit('couponsign_id', array('rule_value'=>$couponsign_id));
            }else{
                $fieldrow = [] ;
                $fieldrow["rule_key"] = "couponsign_id";
                $fieldrow["rule_value"] = $couponsign_id;
                $fieldrow["rule_enable"] = 1;
                Exam_RuleModel::getInstance()->add($fieldrow);
            }

            $model =Exam_RuleModel::getInstance() ->get("exam_status");
            if($model){
                Exam_RuleModel::getInstance()->edit('exam_status', array('rule_value'=>$exam_status));
            }else{
                $fieldrow = [] ;
                $fieldrow["rule_key"] = "exam_status";
                $fieldrow["rule_value"] = $exam_status;
                $fieldrow["rule_enable"] = 1;
                Exam_RuleModel::getInstance()->add($fieldrow);
            }



            $flag = true;


        }

        if($flag){

            $msg    = __('操作成功');
            $status = 200;

        }else{

            $msg    = $msg ? $msg : __('操作失败');
            $status = 250;

        }

        $this->render('default', $data, $msg, $status);
    }




    public function test(){

        $upfile = $_FILES["filedata"];

        $file_types = explode(".", $upfile['name']);
        $file_type = $file_types [count($file_types) - 1];

        //获取数组里面的值
        $name = $upfile["name"];//上传文件的文件名
        $type = $upfile["type"];//上传文件的类型
        $size = $upfile["size"];//上传文件的大小
        $tmp_name = $upfile["tmp_name"];//上传文件的临时存放路径

        $savePath = ROOT_PATH . '/shop/data/upload/excel/';
        if (!is_dir($savePath)) {
            mkdir($savePath, 0777, true);
        }
        $str = date('Ymdhis');

        $file_name = $str . "." . $file_type;

        $PHPExcel = new PHPExcel();
        $filename = $savePath . $file_name;          //导入的Excel
        if (strtolower($file_type) == 'xls') {

            $PHPReader = new PHPExcel_Reader_Excel5();
            $PHPExcel = $PHPReader->load($filename);
        }
        if (strtolower($file_type) == 'xlsx') {
            $PHPReader = new PHPExcel_Reader_Excel2007();
            $PHPExcel = $PHPReader->load($filename);
        }


        $currentSheet = $PHPExcel->getSheet(0);

        $allColumn = $currentSheet->getHighestColumn();
        $allRow    = $currentSheet->getHighestRow();

        $index = 0;
        $data  = [];
        for ($currentRow = 1; $currentRow <= $allRow; $currentRow++) {

            for ($currentColumn = 'A'; $currentColumn <= $allColumn; $currentColumn++) {
                $address = $currentColumn . $currentRow;
                $data[$currentRow][] = $currentSheet->getCell($address)->getValue();
            }

            $index++;
        }



        $data['allColumn'] = $allColumn;
        $data['allRow']    = $allRow;

        $this->render('default', $data);
    }


}
