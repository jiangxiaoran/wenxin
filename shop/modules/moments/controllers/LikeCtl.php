<?php if (!defined('ROOT_PATH')) exit('No Permission');

/**
 * @author Luo
 */
class LikeCtl extends MomentsController
{
    /* @var $momentsLikeModel Moments_LikeModel */
    public $momentsLikeModel = null;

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

        //$this->momentsLikeModel = new Moments_LikeModel();
        $this->momentsLikeModel = Moments_LikeModel::getInstance();
        
        $this->model = $this->momentsLikeModel;
    }



    /**
     * 点赞列表数据
     * 
     * @access public
     */
    public function lists()
    {
        
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();
    
        if( $user_id = Zero_Perm::getUserId() ){
            $column_row['user_id'] = $user_id;
        }

        $data = $this->momentsLikeModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取点赞
     * 
     * @access public
     */
    public function get()
    {
        $like_id = i('like_id'); //ID

        $rows = $this->momentsLikeModel->get($like_id);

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
     * 添加点赞
     *
     * @access public
     */
    public function add()
    {
        $data['like_id']             = i('like_id')                ; // ID              
        $data['user_id']                   = i('user_id')                      ; // 会员ID          
        $data['moments_id']                = i('moments_id')                   ; // 原帖ID                  
        $data['like_time']           = get_datetime()                    ; // 添加时间        

        unset($data['like_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $data['user_id'] = $user_id;
        $moments = Moments_BaseModel::getInstance()->getOne($data['moments_id']);
        if(!$moments){
            throw new Zero_Exception_Db(__('动态不存在或已删除!'));
        }
        $like = $this->momentsLikeModel->findOne(['user_id' => $user_id,'moments_id' => $data['moments_id']]);
        if($like){
            throw new Zero_Exception_Db(__('动态已点赞!'));
        }

        $rs_row = array();
        $this->momentsLikeModel->sql->startTransactionDb();
        $like_id = $this->momentsLikeModel->add($data, true);
        if (false === check_rs($like_id, $rs_row))
        {
            throw new Zero_Exception_Db(__('添加点赞失败!'));
        }

       

        $flag = Moments_BaseModel::getInstance()->edit($data['moments_id'],array('moments_like_count'=>1),true);
        check_rs($flag, $rs_row);

    
        if (is_ok($rs_row) && $this->momentsLikeModel->sql->commitDb() )
        {   
            Moments_AnalyticsModel::getInstance()->edit($moments['user_id'],array('moments_like_count'=>1),true);
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {   
            $this->momentsLikeModel->sql->rollBackDb();
            $msg = __('操作失败');
            $status = 250;
        }

        $data['like_id'] = $like_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除点赞
     *
     * @access public
     */
    public function remove()
    {
        $like_id = i('like_id'); //ID

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if ( Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->momentsLikeModel->get($like_id), 'user_id'))
        {   

           
            $rs_row = array();
            $rows=$this->momentsLikeModel->get($like_id);

            $this->momentsLikeModel->sql->startTransactionDb();
            $flag = $this->momentsLikeModel->remove($like_id);
            check_rs($flag, $rs_row);

            $data['moments_id'] = $rows[$like_id]['moments_id'];
            $flag = Moments_BaseModel::getInstance()->edit($data['moments_id'],array('moments_like_count'=>-1),true);
            check_rs($flag, $rs_row);

            if ( is_ok($rs_row) && $this->momentsLikeModel->sql->commitDb())
            {   
                Moments_AnalyticsModel::getInstance()->edit($user_id,array('moments_like_count'=>-1),true);
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {   
                $this->momentsLikeModel->sql->rollBackDb();
                $msg = __('操作失败2');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败1');
            $status = 250;
        }

        $data['like_id'] = $like_id;

        $this->render('default', $data, $msg, $status);
    }
}
