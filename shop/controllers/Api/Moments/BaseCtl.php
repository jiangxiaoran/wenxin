<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 动态信息控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-09-25, Javi
 * @request int $moments_id ID
 * @request int $user_id 会员ID
 * @request string $moments_title 标题
 * @request string $moments_content 内容(HTMl)
 * @request string $moments_file 图片(DOT)
 * @request int $moments_type 类型(ENUM): 1-文字; 2-图片; 3-音乐; 4-视频; 5-商品
 * @request int $moments_src_id 转发源
 * @request int $moments_time 添加时间
 * @request int $moments_status 状态(ENUM);0-草稿;1-发布
 * @request int $moments_enable 是否删除(BOOL):0-删除;1-有效
 * @request int $moments_privacy 隐私可见度(ENUM):0-所有人可见; 1-好友可见; 2-仅自己可见
 * @request int $moments_comment_count 评论数
 * @request int $moments_forward_count 转发数
 * @request int $moments_like_count 点赞数
 * @request int $moments_collection_count 帖子收藏数
 * @request int $moments_forward 是否可以转发(BOOL):0-不可以;1-可以
 */
class Api_Moments_BaseCtl extends Api_Controller
{
    /* @var $momentsBaseModel Moments_BaseModel */
    public $momentsBaseModel = null;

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

        //$this->momentsBaseModel = new Moments_BaseModel();
        $this->momentsBaseModel = Moments_BaseModel::getInstance();
        
        $this->model = $this->momentsBaseModel;
    }

    /**
     * 动态信息首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 动态信息管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 动态信息列表数据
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

        if( $moments_title = s('moments_title') ){
            $column_row['moments_title:LIKE'] = '%'.$moments_title.'%';
        }

        if($moments_time_start = s('moments_datetime_start')){
            $column_row['moments_time:>='] = $moments_time_start;
        }

        if($moments_time_end = s('moments_datetime_end')){
            $column_row['moments_time:<='] =$moments_time_end;
        }

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $user_id = Zero_Perm::getUserId();
            $column_row['user_id'] = $user_id;
            $column_row['moments_status']=1;
        }
      file_put_contents('66.txt',json_encode($column_row));
        $data = $this->momentsBaseModel->getLists($column_row, $sort, $page, $rows);

        $user_id_row = array_column($data['items'], 'user_id');
        $user_info_row = User_InfoModel::getInstance()->getUser( $user_id_row );

        foreach ($data['items'] as $key => $value) {
            $data['items'][$key]['moments_user_account'] = $user_info_row[$value['user_id']]['user_account'];
            $data['items'][$key]['user_avatar']   = $user_info_row[$value['user_id']]['user_avatar'];
            $data['items'][$key]['user_nickname'] = $user_info_row[$value['user_id']]['user_nickname'];
        }
        $this->render('default', $data);
    }

    /**
     * 读取动态信息
     * 
     * @access public
     */
    public function get()
    {
        $moments_id_row = i('moments_id'); //ID

        $rows = $this->momentsBaseModel->get($moments_id_row);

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
     * 删除动态
     *
     * @access public
     */
    public function sort(){
        $moments_id = i('moments_id'); //ID
        $data['moments_sort'] = i('moments_sort');
        if (Zero_Api_Controller::getPlantformRole())
        {
            $flag = $this->momentsBaseModel->edit($moments_id,$data);

            if ($flag !== false)
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $msg = __('操作失败1');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败2');
            $status = 250;
        }

        $data['moments_id'] = $moments_id;

        $this->render('default', $data, $msg, $status);

    }
    /**
     * 删除动态
     *
     * @access public
     */
    public function remove()
    {
        $moments_id_row = id('moments_id'); //ID
        $moments_row=$this->momentsBaseModel->getOne($moments_id_row);
        $user_ids=$moments_row['user_id'];
        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->momentsBaseModel->get($moments_id_row), 'user_id'))
        {
            $flag = $this->momentsBaseModel->remove($moments_id_row);
            $flag1=Moments_AnalyticsModel::getInstance()->edit($user_ids,array('moments_count' => -1),true);
            if ($flag !== false && $flag1 !==false )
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

        $data['moments_id'] = $moments_id_row;

        $this->render('default', $data, $msg, $status);
    }
    

    public function status(){
        $data['moments_id'] = i('moments_id');
        $data['moments_status'] = i('moments_status');

        $moments_id = $data['moments_id']; //ID
        unset( $data['moments_id'] );

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->momentsBaseModel->get($moments_id_row), 'user_id'))
        {
            $flag = $this->momentsBaseModel->edit($moments_id,$data);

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

        $this->render('default', $data, $msg, $status);

    }

}
