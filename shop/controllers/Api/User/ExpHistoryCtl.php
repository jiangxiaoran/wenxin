<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 会员积分日志控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-26, Javi
 * @request int $exp_log_id 
 * @request int $exp_kind_id 类型(ENUM):1-获取积分;2-消费积分;
 * @request int $exp_type_id 积分类型(ENUM):1-会员注册;2-会员登录;3-商品评论;4-购买商品;5-管理员操作;7-积分换购商品;8-积分兑换优惠券
 * @request int $store_id 会员编号
 * @request int $exp_log_exp 可用积分
 * @request int $user_exp 当前积分
 * @request string $exp_log_time 创建时间
 * @request string $exp_log_desc 描述
 * @request int $store_id 所属店铺
 */
class Api_User_ExpHistoryCtl extends Api_Controller
{
  
    public $userExpHistoryModel = null;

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

        $this->userExpHistoryModel = User_ExpHistoryModel::getInstance();
        
        $this->model = $this->userExpHistoryModel;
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

        $data = $this->userExpHistoryModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取会员积分日志
     * 
     * @access public
     */
    public function get()
    {
        $exp_log_id_str = s('exp_log_id'); // ","分割
        $exp_log_id_row = explode(',', $exp_log_id_str);

        $rows = $this->userExpHistoryModel->get($exp_log_id_row);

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
      
        $data['exp_kind_id']         = i('exp_kind_id')             ; // 类型(ENUM):1-获取积分;2-消费积分;
        $data['exp_type_id']         = 5                               ; // 积分类型(ENUM):1-会员注册;2-会员登录;3-商品评论;4-购买商品;5-管理员操作;7-积分换购商品;8-积分兑换优惠券
        $data['user_id']                = $user_id                        ; // 会员编号
        $data['exp_log_value']      = i('exp_log_value')          ; // 可用积分
        $data['exp_log_desc']        = s('exp_log_desc'); // 描述

//  
//        //权限判断
//        $store_id = Zero_Perm::getStoreId();
//        $data['store_id'] = $store_id;

        //权限判断
        $this->userExpHistoryModel->sql->startTransactionDb();
        $exp_arr = $this->userExpHistoryModel->addExp($data, false);

        
        if ($exp_arr && $this->userExpHistoryModel->sql->commitDb())
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $this->userExpHistoryModel->sql->rollBackDb();

            $msg = __('操作失败');

            $status = 250;
        }


        $data['exp_log_id']   = $exp_arr['exp_log_id'];
        $data['user_exp']     = $exp_arr['user_exp'];
        $data['exp_log_time'] = get_datetime();

        $this->render('default', $data, $msg, $status);
    }
}
