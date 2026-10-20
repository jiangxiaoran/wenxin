<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 管家题库控制器
 *
 * @package    Controller
 * @author     Sxl <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-26, Javi

 */
class Api_Exam_RecordCtl extends Api_Controller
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
     * 平台 - 管家考题记录
     * 
     * @access public
     */
    public function lists()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();
        $data = array();

        if($start_datetime = s('start_datetime')){
            $column_row['start_datetime:>='] = $start_datetime;
        }

        if($end_datetime = s('end_datetime')){
            $column_row['end_datetime:<='] = $end_datetime;
        }

        if($pass_or_not = s('pass_or_not')){
            $column_row['pass_or_not'] = $pass_or_not;
        }

        if($user_account = s('user_account')){
            $column_row['user_account:LIKE'] = "%". $user_account . '%';
        }
        $column_row = [] ;
        $data = Exam_UserModel::getInstance()->getLists($column_row,$sort, $page,$rows);
        if($data['items']){
            $User_BaseModel = User_BaseModel::getInstance();
            foreach ($data['items'] as $key=>$val){
                $user_nickname = $User_BaseModel->getOne($val['user_id']);
                $data['items'][$key]['user_nickname'] = $user_nickname["user_nickname"];
            }
        }
        $this->render('default', $data);
    }




}
