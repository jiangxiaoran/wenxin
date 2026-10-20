<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 平台反馈-举报控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-12-10, Javi
 * @request int $feedback_id 
 * @request int $feedback_category_id 
 * @request int $user_id 用户id
 * @request string $user_name 
 * @request string $feedback_question 反馈问题-在这里描述您遇到的问题
 * @request string $feedback_question_url 页面链接（选填）
 * @request string $feedback_question_answer 
 * @request string $feedback_question_time 时间
 * @request string $feedback_question_answer_time 时间
 * @request int $feedback_question_status 举报状态(1未处理/2已处理)
 * @request int $feedback_question_result 举报处理结果(1无效举报/2恶意举报/3有效举报)
 * @request string $product_id 举报产品id
 * @request int $admin_id 
 */
class Api_Plantform_FeedbackCtl extends Api_Controller
{
    /* @var $plantformFeedbackModel Plantform_FeedbackModel */
    public $plantformFeedbackModel = null;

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

        //$this->plantformFeedbackModel = new Plantform_FeedbackModel();
        $this->plantformFeedbackModel = Plantform_FeedbackModel::getInstance();
        
        $this->model = $this->plantformFeedbackModel;
    }

    /**
     * 平台反馈-举报首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 平台反馈-举报管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 平台反馈-举报列表数据
     * 
     * @access public
     */
    public function lists()
    {
        $user_id = Zero_Perm::getUserId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $user_id = Zero_Perm::getUserId();
            $column_row['user_id'] = $user_id;
        }
    

        $data = $this->plantformFeedbackModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取平台反馈-举报
     * 
     * @access public
     */
    public function get()
    {
        $feedback_id_row = id('feedback_id'); //

        $rows = $this->plantformFeedbackModel->get($feedback_id_row);

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $user_id = Zero_Perm::getUserId();
    
            if (!Zero_Perm::checkDataRights($user_id, $rows, 'user_id'))
            {
                $rows = array();
            }
        }
        

        $this->render('default', $rows);
    }

    /**
     * 添加平台反馈-举报
     *
     * @access public
     */
    public function add()
    {
        $data['feedback_id']            = i('feedback_id')                ; //                 
        $data['feedback_category_id']   = i('feedback_category_id')       ; //                 
        $data['user_id']                = i('user_id')                    ; // 用户id          
        $data['user_name']              = s('user_name')                  ; //                 
        $data['feedback_question']      = s('feedback_question')          ; // 反馈问题-在这里描述您遇到的问题
        $data['feedback_question_url']  = s('feedback_question_url')      ; // 页面链接（选填）
        $data['feedback_question_answer'] = s('feedback_question_answer')   ; //                 
        $data['feedback_question_time'] = s('feedback_question_time')     ; // 时间            
        $data['feedback_question_answer_time'] = s('feedback_question_answer_time'); // 时间            
        $data['feedback_question_status'] = i('feedback_question_status')   ; // 举报状态(1未处理/2已处理)
        $data['feedback_question_result'] = i('feedback_question_result')   ; // 举报处理结果(1无效举报/2恶意举报/3有效举报)
        $data['product_id']             = s('product_id')                 ; // 举报产品id      
        $data['admin_id']               = i('admin_id')                   ; //                 

        unset($data['feedback_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $data['user_id'] = $user_id;

        $feedback_id = $this->plantformFeedbackModel->add($data, true);

        if ($feedback_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['feedback_id'] = $feedback_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除平台反馈-举报
     *
     * @access public
     */
    public function remove()
    {
        $feedback_id_row = id('feedback_id'); //

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->plantformFeedbackModel->get($feedback_id_row), 'user_id'))
        {
            $flag = $this->plantformFeedbackModel->remove($feedback_id_row);

            if ($flag !== false)
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['feedback_id'] = $feedback_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改平台反馈-举报
     *
     * @access public
     */
    public function edit()
    {
        $data['feedback_id']            = i('feedback_id')                ; //                 
        $data['feedback_category_id']   = i('feedback_category_id')       ; //                 
        $data['user_id']                = i('user_id')                    ; // 用户id          
        $data['user_name']              = s('user_name')                  ; //                 
        $data['feedback_question']      = s('feedback_question')          ; // 反馈问题-在这里描述您遇到的问题
        $data['feedback_question_url']  = s('feedback_question_url')      ; // 页面链接（选填）
        $data['feedback_question_answer'] = s('feedback_question_answer')   ; //                 
        $data['feedback_question_time'] = s('feedback_question_time')     ; // 时间            
        $data['feedback_question_answer_time'] = s('feedback_question_answer_time'); // 时间            
        $data['feedback_question_status'] = i('feedback_question_status')   ; // 举报状态(1未处理/2已处理)
        $data['feedback_question_result'] = i('feedback_question_result')   ; // 举报处理结果(1无效举报/2恶意举报/3有效举报)
        $data['product_id']             = s('product_id')                 ; // 举报产品id      
        $data['admin_id']               = i('admin_id')                   ; //                 


        $feedback_id = $data['feedback_id'];
        $data_rs = $data;
        unset($data['feedback_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->plantformFeedbackModel->get($feedback_id), 'user_id'))
        {
            $flag = $this->plantformFeedbackModel->edit($feedback_id, $data);

            if ($flag !== false)
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data_rs, $msg, $status);
    }
    
  
}
