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
class Api_User_RedenvelopesRecordCtl extends Api_Controller
{
  
    public $userRedenvelopesRecordModel = null;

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

        $this->userRedenvelopesRecordModel = User_RedenvelopesRecordModel::getInstance();
        
        $this->model = $this->userRedenvelopesRecordModel;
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


    
        if ($user_id = i('user_id'))
        {
            $column_row['user_id'] = $user_id;
        }
        if ($record_id = i('record_id'))
        {
            $column_row['record_id'] = $record_id;
        }

        $data = $this->userRedenvelopesRecordModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }
   

}
