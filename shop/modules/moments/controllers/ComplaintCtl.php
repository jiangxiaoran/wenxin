<?php if (!defined('ROOT_PATH')) exit('No Permission');

/**
 * @author Luo
 */
class ComplaintCtl extends MomentsController
{
    /* @var $momentsComplaintModel Moments_ComplaintModel */
    public $momentsComplaintModel = null;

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

        //$this->momentsComplaintModel = new Moments_ComplaintModel();
        $this->momentsComplaintModel = Moments_ComplaintModel::getInstance();
        
        $this->model = $this->momentsComplaintModel;
    }

    /**
     * 投诉首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 投诉管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 投诉列表数据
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
        
        if( $comment_id = i('comment_id') ){
            $column_row['comment_id'] = $comment_id;
        }

        if( $complaint_content = s('complaint_content') ){
            $column_row['complaint_content:LIKE'] = '%'.$complaint_content.'%';
        }

        $data = $this->momentsComplaintModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取投诉
     * 
     * @access public
     */
    public function get()
    {
        $complaint_id_row = i('complaint_id'); //ID

        $rows = $this->momentsComplaintModel->get($complaint_id_row);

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
     * 详情
     * 
     * @access public
     */
    public function detail()
    {   
        $user_id = Zero_Perm::getUserId();

        $complaint_id = i('complaint_id'); //ID

        $data = $this->momentsComplaintModel->getOne($complaint_id);        

        $this->render('default', $data);
    }


    /**
     * 添加投诉
     *
     * @access public
     */
    public function add()
    {   
        $user_id = Zero_Perm::getUserId();
        $data['user_id']                = $user_id                 ; // 会员ID   
        $data['comment_id']             = i('comment_id')          ; // 评论ID          
        $data['complaint_reason_id']    = i('complaint_reason_id') ; // 投诉原因           
        $data['complaint_content']      = s('complaint_content')   ; // 投诉内容   
        $data['complaint_image']        = s('complaint_image')     ; // 投诉图片
        $data['complaint_time']         = get_datetime()           ; // 添加时间        

        
        $complaint_id = $this->momentsComplaintModel->add($data, true);

        if ($complaint_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['complaint_id'] = $complaint_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除投诉
     *
     * @access public
     */
    public function remove()
    {
        $complaint_id_row = i('complaint_id'); //ID

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->momentsComplaintModel->get($complaint_id_row), 'user_id'))
        {
            $flag = $this->momentsComplaintModel->remove($complaint_id_row);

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

        $data['complaint_id'] = $complaint_id_row;

        $this->render('default', $data, $msg, $status);
    }

    

}
