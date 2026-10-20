<?php if (!defined('ROOT_PATH')) exit('No Permission');

/**
 * @author Luo
 */
class TagCtl extends MomentsController
{
    /* @var $momentsTagModel Moments_TagModel */
    public $momentsTagModel = null;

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

        //$this->momentsTagModel = new Moments_TagModel();
        $this->momentsTagModel = Moments_TagModel::getInstance();
        
        $this->model = $this->momentsTagModel;
    }

    /**
     * 标签首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 标签管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 标签列表数据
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
        
        if( $tag_category_id = i('tag_category_id') ){
            $column_row['tag_category'] = $tag_category_id;
        }

        if( $tag_name = s('tag_name') ){
            $column_row['tag_name:LIKE'] = '%'.$tag_name.'%';
        }

        $data = $this->momentsTagModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取标签
     * 
     * @access public
     */
    public function get()
    {
        $tag_id_row = i('tag_id'); //ID

        $rows = $this->momentsTagModel->get($tag_id_row);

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

        $tag_id = i('tag_id'); //ID

        $data = $this->momentsTagModel->getOne($tag_id);        

        $data['is_follow'] = Moments_TagFollowModel::getInstance()->isFollow($tag_id,$user_id);

        $flag = $this->momentsTagModel->edit($tag_id,array('tag_view_count' => 1),true);
       
        $this->render('default', $data);
    }


    /**
     * 添加标签
     *
     * @access public
     */
    public function add()
    {   
        $user_id = Zero_Perm::getUserId();
        $data['user_id']                = $user_id                 ; // 会员ID             
        $data['tag_name']               = s('tag_name')            ; // 标签内容   
        $data['tag_category']           = i('tag_category')        ; // 标签内容  
        $data['tag_album']              = s('tag_album')           ; // 标签内容  
        $data['tag_content']            = s('tag_content')         ; // 标签内容         
        $data['tag_time']               = get_datetime()           ; // 添加时间        

        
        $tag_id = $this->momentsTagModel->add($data, true);

        if ($tag_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['tag_id'] = $tag_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除标签
     *
     * @access public
     */
    public function remove()
    {
        $tag_id_row = i('tag_id'); //ID

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->momentsTagModel->get($tag_id_row), 'user_id'))
        {
            $flag = $this->momentsTagModel->remove($tag_id_row);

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

        $data['tag_id'] = $tag_id_row;

        $this->render('default', $data, $msg, $status);
    }

    

}
