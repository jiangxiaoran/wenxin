<?php if (!defined('ROOT_PATH')) exit('No Permission');

/**
 * @author Luo
 */
class CollectionCtl extends MomentsController
{
    /* @var $momentsCollectionModel Moments_CollectionModel */
    public $momentsCollectionModel = null;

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

        //$this->momentsCollectionModel = new Moments_CollectionModel();
        $this->momentsCollectionModel = Moments_CollectionModel::getInstance();
        
        $this->model = $this->momentsCollectionModel;
    }

    /**
     * 收藏首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 收藏管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 收藏列表数据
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

        $data = $this->momentsCollectionModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取收藏
     * 
     * @access public
     */
    public function get()
    {
        $collection_id_row = i('collection_id'); //ID

        $rows = $this->momentsCollectionModel->get($collection_id_row);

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
     * 添加收藏
     *
     * @access public
     */
    public function add()
    {
        $data['collection_id']             = i('collection_id')                ; // ID              
        $data['user_id']                   = i('user_id')                      ; // 会员ID          
        $data['moments_id']                = i('moments_id')                   ; // 原帖ID                  
        $data['collection_time']           = get_datetime()                    ; // 添加时间        

        unset($data['collection_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        $data['user_id'] = $user_id;

        $moments = Moments_BaseModel::getInstance()->getOne($data['moments_id']);
        if(!$moments){
            throw new Zero_Exception_Db(__('动态不存在或已删除!'));
        }
        $collection = $this->momentsCollectionModel->findOne(['user_id' => $user_id,'moments_id' => $data['moments_id']]);
        if($collection){
            throw new Zero_Exception_Db(__('动态已收藏!'));
        }
        $rs_row = array();
        $this->momentsCollectionModel->sql->startTransactionDb();

        $collection_id = $this->momentsCollectionModel->add($data, true);
        if (false === check_rs($collection_id, $rs_row))
        {
            throw new Zero_Exception_Db(__('添加收藏失败!'));
        }
        $flag = Moments_BaseModel::getInstance()->edit($data['moments_id'],array('moments_collection_count'=>1),true);
        check_rs($flag, $rs_row);

        if (is_ok($rs_row) && $this->momentsCollectionModel->sql->commitDb() )
        {   
            Moments_AnalyticsModel::getInstance()->save(array('user_id' =>$moments['user_id'],'moments_collection_count'=>1), true);
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {   
            $this->momentsCollectionModel->sql->rollBackDb();
            $msg = __('操作失败');
            $status = 250;
        }

        $data['collection_id'] = $collection_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除收藏
     *
     * @access public
     */
    public function remove()
    {
        $collection_id_row = i('collection_id'); //ID

        //权限判断
        $user_id = Zero_Perm::getUserId();
        

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->momentsCollectionModel->get($collection_id_row), 'user_id'))
        {   
            $rs_row = array();
            $rows=$this->momentsCollectionModel->get($collection_id_row);

            $this->momentsCollectionModel->sql->startTransactionDb();
            $flag = $this->momentsCollectionModel->remove($collection_id_row);
            check_rs($flag, $rs_row);

            $data['moments_id'] = $rows[$collection_id_row]['moments_id'];
            $flag = Moments_BaseModel::getInstance()->edit($data['moments_id'],array('moments_collection_count'=>-1),true);
            check_rs($flag, $rs_row);

            if ( is_ok($rs_row) && $this->momentsCollectionModel->sql->commitDb())
            {   
                Moments_AnalyticsModel::getInstance()->edit($user_id,array('moments_collection_count'=>-1),true);
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {   
                $this->momentsCollectionModel->sql->rollBackDb();
                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['collection_id'] = $collection_id_row;

        $this->render('default', $data, $msg, $status);
    }


}
