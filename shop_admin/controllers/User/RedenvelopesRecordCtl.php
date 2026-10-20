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
 * @request int $user_id 会员编号
 * @request int $points_log_points 可用积分
 * @request int $user_points 当前积分
 * @request string $points_log_time 创建时间
 * @request string $points_log_desc 描述
 * @request int $store_id 所属店铺
 */
class User_RedenvelopesRecordCtl extends AdminController
{
    /**
     * 会员积分日志首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 会员积分日志管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    public function log(){
        $this->render('default');
    }
}
