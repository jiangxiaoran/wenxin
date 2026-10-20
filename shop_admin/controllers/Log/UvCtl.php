<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 用户行为日志控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-01-10, Javi
 * @request string $log_id 日志id
 * @request int $user_id 玩家Id
 * @request string $user_account 角色账户
 * @request string $user_name 角色名称
 * @request int $action_id 行为id:protocal_id -> rights_id
 * @request int $action_type_id 操作类型id:right_parent_id
 * @request string $log_param 请求的参数
 * @request string $log_ip 日志IP
 * @request string $log_date 日志日期
 * @request string $log_time 记录时间
 */
class Log_UvCtl extends AdminController
{
    public $logActionModel = null;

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

        $this->logActionModel = new Log_BaseModel();
    }

    /**
     * 用户行为日志首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 用户行为日志管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    public function pv()
    {
        $this->render('pv');
    }

    public function uv()
    {
        $this->render('uv');
    }

    /**
     * 用户行为日志列表数据
     * 
     * @access public
     */
    public function lists()
    {

        $user_id = Zero_Perm::getUserId();

		$page = i('page', 1);  //当前页码/
		$rows = i('rows', 10); //每页记录条数
		$sort = grid_sort();

		
		$where = array();

        if (10001 != $user_id)
        {
            $where['store_id'] = Zero_Perm::getStoreId();
        }

        if ($start_date = s('start_datetime'))
        {
            $where['ct:>=']  = $start_date;

        }

        if ($end_date = s('end_datetime'))
        {
            $where['ct:<=']  = $end_date;

        }

		$data = $this->logActionModel->getLists2($where, $sort, $page, $rows, 'ip');

        $this->render('default', $data);
    }

    public function push(){

        $user_id = Zero_Perm::getUserId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 5000); //每页记录条数
        $sort = grid_sort();

        $where = array();

        if (10001 != $user_id)
        {
            $where['store_id'] = Zero_Perm::getStoreId();
        }

        if ($start_date = s('start_datetime'))
        {
            $where['ct:>=']  = $start_date;

        }

        if ($end_date = s('end_datetime'))
        {
            $where['ct:<=']  = $end_date;

        }

        $data = $this->logActionModel->getLists($where, $sort, $page, $rows, "session_id");

        if (i('export',0) === 1){
            $filename = "UV导出";
            header("Content-type: application/vnd.ms-excel; charset=utf-8");
            header("Content-Disposition: attachment; filename=$filename.xls");
        }

        $this->render('default', $data);
    }

}
