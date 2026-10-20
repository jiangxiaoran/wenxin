<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 平台推广员控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-03-05, Javi
 * @request int $user_id 用户id
 * @request int $user_fans_num 粉丝数量:冗余
 * @request int $user_active 是否有效(BOOL):0-未生效;1-有效
 * @request int $user_time 注册时间
 */
class Distribution_UserCtl extends AdminController
{
    /**
     * 平台推广员首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 平台推广员管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }
    
    public function setDA()
    {
        $this->render('manage');
    }
    
    public function setCA()
    {
        $this->render('manage');
    }

}
