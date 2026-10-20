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
class Log_ActionCtl extends AdminController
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

        $this->logActionModel = new Log_ActionModel();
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

		$page = i('page', 1);  //当前页码
		$rows = i('rows', 10); //每页记录条数
		$sort = grid_sort();
		
		$where = array();
		
		if (-1 != $user_id=i('user_id', -1))
        {
            $where['user_id'] = $user_id;
        }

		$data = $this->logActionModel->getLists($where, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取用户行为日志
     * 
     * @access public
     */
    public function get()
    {
        $user_id = Zero_Perm::getUserId();

		$log_id_str = s('log_id'); //日志id ","分割
		$log_id_row = explode(',', $log_id_str);

		//权限判断

		$rows = $this->logActionModel->get($log_id_row);

        $this->render('default', $rows);
    }

    /**
     * 添加用户行为日志
     *
     * @access public
     */
    public function add()
    {
        $data['log_id']                 = s('log_id')                     ; // 日志id          
        $data['user_id']                = i('user_id')                    ; // 玩家Id          
        $data['user_account']           = s('user_account')               ; // 角色账户        
        $data['user_name']              = s('user_name')                  ; // 角色名称        
        $data['action_id']              = i('action_id')                  ; // 行为id:protocal_id -> rights_id
        $data['action_type_id']         = i('action_type_id')             ; // 操作类型id:right_parent_id
        $data['log_param']              = s('log_param')                  ; // 请求的参数      
        $data['log_ip']                 = s('log_ip')                     ; // 日志IP          
        $data['log_date']               = s('log_date')                   ; // 日志日期        
        $data['log_time']               = s('log_time')                   ; // 记录时间        

		unset($data['log_id']);
        $log_id = $this->logActionModel->add($data, true);

        if ($log_id)
        {
			$msg = __('操作成功');
            $status = 200;
        }
        else
        {
			$msg = __('操作失败');
            $status = 250;
        }

        $data['log_id'] = $log_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除用户行为日志
     *
     * @access public
     */
    public function remove()
    {
        $log_id_str = s('log_id'); //日志id ","分割
		$log_id_row = explode(',', $log_id_str);

		//权限判断


        $flag = $this->logActionModel->remove($log_id_row);

        if ($flag !== false)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['log_id'] = $log_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改用户行为日志
     *
     * @access public
     */
    public function edit()
    {
        $data['log_id']                 = s('log_id')                     ; // 日志id          
        $data['user_id']                = i('user_id')                    ; // 玩家Id          
        $data['user_account']           = s('user_account')               ; // 角色账户        
        $data['user_name']              = s('user_name')                  ; // 角色名称        
        $data['action_id']              = i('action_id')                  ; // 行为id:protocal_id -> rights_id
        $data['action_type_id']         = i('action_type_id')             ; // 操作类型id:right_parent_id
        $data['log_param']              = s('log_param')                  ; // 请求的参数      
        $data['log_ip']                 = s('log_ip')                     ; // 日志IP          
        $data['log_date']               = s('log_date')                   ; // 日志日期        
        $data['log_time']               = s('log_time')                   ; // 记录时间        


		$log_id = $data['log_id'];
		$data_rs = $data;
        unset($data['log_id']);

		//权限判断

        $flag = $this->logActionModel->edit($log_id, $data);

        if ($flag !== false)
		{
			$msg = __('操作成功');
			$status = 200;
		}
		else
		{
			$msg = __('操作失败');
			$status = 250;
		}

        $this->render('default', $data_rs, $msg, $status);
    }
}
