<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 佣金划转到余额申请控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-03-06, Javi
 * @request int $duw_id ID
 * @request int $user_id 会员支付ID
 * @request float $duw_amount 提现额度
 * @request int $duw_state 是否成功(BOOL):0-申请中;1-提现通过
 * @request int $duw_user_id 操作管理员
 * @request string $duw_time 创建时间
 */
class Distribution_UserWithdrawCtl extends AdminController
{
    /**
     * 佣金划转到余额申请首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 佣金划转到余额申请管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }
}