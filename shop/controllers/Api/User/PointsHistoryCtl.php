<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 会员积分日志控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-26, Javi
 * @request int $points_log_id 
 * @request int $points_kind_id 类型(ENUM):1-获取积分;2-消费积分;
 * @request int $points_type_id 积分类型(ENUM):1-会员注册;2-会员登录;3-商品评论;4-购买商品;5-管理员操作;7-积分换购商品;8-积分兑换优惠券
 * @request int $store_id 会员编号
 * @request int $points_log_points 可用积分
 * @request int $user_points 当前积分
 * @request string $points_log_time 创建时间
 * @request string $points_log_desc 描述
 * @request int $store_id 所属店铺
 */
class Api_User_PointsHistoryCtl extends Api_Controller
{
    /* @var $userPointsHistoryModel User_PointsHistoryModel */
    public $userPointsHistoryModel = null;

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

        //$this->userPointsHistoryModel = new User_PointsHistoryModel();
        $this->userPointsHistoryModel = User_PointsHistoryModel::getInstance();
        
        $this->model = $this->userPointsHistoryModel;
    }

    /**
     * 会员积分日志列表数据
     * 
     * @access public
     */
    public function lists()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();


        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();
            $column_row['store_id'] = $store_id;
        }
    
        if ($user_id = i('user_id'))
        {
            $column_row['user_id'] = $user_id;
        }


        if ($user_account = s('user_account'))
        {
            $user_rows = User_BaseModel::getInstance()->find(['user_account'=>$user_account]);
            $column_row['user_id'] = array_merge((array)$column_data['user_id'],array_column($user_rows, 'user_id'));
        }


        $data = $this->userPointsHistoryModel->getLists($column_row, $sort, $page, $rows);
        $data = $this->userPointsHistoryModel->fixUser( $data );
        $this->render('default', $data);
    }

    /**
     * 读取会员积分日志
     * 
     * @access public
     */
    public function get()
    {
        $points_log_id_str = s('points_log_id'); // ","分割
        $points_log_id_row = explode(',', $points_log_id_str);

        $rows = $this->userPointsHistoryModel->get($points_log_id_row);

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();
    
            if (!Zero_Perm::checkDataRights($store_id, $rows, 'store_id'))
            {
                $rows = array();
            }
        }
        

        $this->render('default', $rows);
    }

    /**
     * 添加会员积分日志
     *
     * @access public
     */
    public function add()
    {
        $user_id = i('user_id') ;

        $data['points_kind_id']         = i('points_kind_id')             ; // 类型(ENUM):1-获取积分;2-消费积分;
        $data['points_type_id']         = 5                               ; // 积分类型(ENUM):1-会员注册;2-会员登录;3-商品评论;4-购买商品;5-管理员操作;7-积分换购商品;8-积分兑换优惠券
        $data['user_id']                = $user_id                        ; // 会员编号
        $data['points_log_points']      = i('points_log_points')          ; // 可用积分
        $data['points_log_desc']        = s('points_log_desc'); // 描述

        if($data['points_kind_id']){
            $data['points_log_points']      = $data['points_log_points']          ; // 可用积分
        } else {
            $data['points_log_points']      = -$data['points_log_points'] ;
        }
        
        $data['points_log_desc']        = s('points_log_desc'); // 描述

//
//        //权限判断
//        $store_id = Zero_Perm::getStoreId();
//        $data['store_id'] = $store_id;

        //权限判断
        $this->userPointsHistoryModel->sql->startTransactionDb();
        $point_arr = $this->userPointsHistoryModel->addPoints($data, false);
//
//
        if ($point_arr && $this->userPointsHistoryModel->sql->commitDb())
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $this->userPointsHistoryModel->sql->rollBackDb();

            $msg = __('操作失败');

            $status = 250;
        }


        $data['points_log_id']   = $point_arr['points_log_id'];
        $data['user_points']     = $point_arr['user_points'];
        $data['points_log_time'] = get_datetime();

        $this->render('default', $data, $msg, $status);
    }
}
