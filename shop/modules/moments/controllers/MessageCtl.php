<?php if (!defined('ROOT_PATH')) exit('No Permission');

/**
 * @author Luo
 */
class MessageCtl extends MomentsController
{
    /* @var $userMessageModel */
    public $userMessageModel = null;
    public $momentsLikeModel = null;
    public $momentsFollowModel = null;
    public $momentsCommentModel = null;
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

       
        $this->userMessageModel = User_MessageModel::getInstance();
        $this->momentsLikeModel = Moments_LikeModel::getInstance();
        $this->momentsFollowModel = Moments_FollowModel::getInstance();
        $this->momentsCommentModel = Moments_CommentModel::getInstance();
        $this->momentsBaseModel = Moments_BaseModel::getInstance();
    }



    /**
     * 点赞列表数据
     * 
     * @access public
     */
    public function collectAndLike()
    {
        
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        
        $user_id = Zero_Perm::getUserId();
        $moments_rows = $this->momentsBaseModel->find(array('user_id'=>$user_id));
        $moments_id_row = array_column($moments_rows,'moments_id');
        $offset = $rows * ($page - 1);
        $sql = 'select * from (select user_id, moments_id,collection_time as     time,1 as type from shop_moments_collection union all  select user_id, mome    nts_id,like_time as time,2 as type from shop_moments_like ) as new_tables wh    ere moments_id in ( '. implode(',',$moments_id_row) . ') ORDER BY time LIMIT     ' . $offset . ', ' . $rows;
        $this->sql = $this->momentsBaseModel->sql;
        $res = $this->sql->getAll($sql);
        $query = 'SELECT FOUND_ROWS() total';

        $row = $this->sql->getRow($query);
        $total = $row['total'];
    
        $data = array();
        $data['page'] = $page;
        $data['total'] = ceil_r($total / $rows);
        $data['records'] = $total;
        $data['items'] = array_values($res);

        $user_id_row = array_column($data['items'], 'user_id');
        $user_rows   = User_InfoModel::getInstance()->getUser( $user_id_row );
        foreach ($data['items'] as $key => $value) {
            $data['items'][$key]['user_avatar']   = $user_rows[$value['user_id']]['user_avatar'];
            $data['items'][$key]['user_nickname'] = $user_rows[$value['user_id']]['user_nickname'];
            $data['items'][$key]['moments_image'] = $moments_rows[$value['moments_id']]['moments_image'];
            $data['items'][$key]['time']   = date('Y-m-d',strtotime($value['time']));
        }

        $this->render('default', $data);
    }


    /**
     * 关注
     * 
     * @access public
     */
    public function follow()
    {
        
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();

        $column_row = array();
    
        if( $user_id = Zero_Perm::getUserId() ){
            $column_row['up_user_id'] = $user_id;
        } else {
            $column_row['up_user_id'] = 10001;
        }

        $sort['follow_time'] = 'desc';
        $data = $this->momentsFollowModel->getLists($column_row, $sort, $page, $rows);

        $user_id_row = array_column($data['items'], 'user_id');
        $user_rows   = User_InfoModel::getInstance()->getUser( $user_id_row );
        foreach ($data['items'] as $key => $value) {
            $data['items'][$key]['user_avatar']   = $user_rows[$value['user_id']]['user_avatar'];
            $data['items'][$key]['user_nickname'] = $user_rows[$value['user_id']]['user_nickname'];
            $data['items'][$key]['follow_time']   = date('Y-m-d',strtotime($value['follow_time']));

        }


        $this->render('default', $data);
    }


    /**
     * 关注
     * @access public
     */
    public function comment()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();
        $user_id = Zero_Perm::getUserId();
        $column_row['to_user_id'] = $user_id;
        $sort['comment_time'] = 'DESC';
        $data = $this->momentsCommentModel->getLists($column_row, $sort, $page, $rows);
        $moments_ids = array_column($data['items'],'moments_id');
        $moments_rows = $this->momentsBaseModel->get($moments_ids);
        $user_id_row = array_column($data['items'], 'user_id');
        $user_rows   = User_InfoModel::getInstance()->getUser( $user_id_row );
        foreach ($data['items'] as $key => $value) {
            $data['items'][$key]['user_avatar']   = $user_rows[$value['user_id']]['user_avatar'];
            $data['items'][$key]['user_nickname'] = $user_rows[$value['user_id']]['user_nickname'];
            $data['items'][$key]['moments_image'] = $moments_rows[$value['moments_id']]['moments_image'];
            $data['items'][$key]['comment_time']   = date('Y-m-d',strtotime($value['comment_time']));
        }

        $this->render('default', $data);
    }

   
}
