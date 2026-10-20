<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Api_Base_CrontabCtl extends Api_Controller
{
	public $baseCrontabModel = null;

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

		$this->baseCrontabModel = new Base_CrontabModel();
	}


	/**
	 * 列表数据
	 *
	 * @access public
	 */
	public function lists()
	{
		$page = i('page', 1);
		$rows = i('rows', 500);
		$sort = grid_sort();

		$data = $this->baseCrontabModel->getLists(array(), $sort, $page, $rows);

		$this->render('default', $data);
	}

	/**
	 * 修改
	 *
	 * @access public
	 */
	public function enable($render = false)
	{
		$data['crontab_enable']            = request_string('crontab_enable')   ; // 其是启用
		
		$crontab_id = request_int('crontab_id');
		$data_rs = $data;
		
		unset($data['crontab_id']);
		
		$flag = $this->baseCrontabModel->edit($crontab_id, $data);
		
		$data_rs['crontab_id'] = array($crontab_id);
		
		
		$this->render('default', $data_rs);
	}
	
	/**
	 * 添加
	 *
	 * @access public
	 */
	public function add()
	{
		$data['crontab_name']           = s('crontab_name')               ; // 名称
		$data['crontab_file']           = s('crontab_file')               ; // 脚本
		//$data['crontab_last_exe_time']  = i('crontab_last_exe_time')      ; // 上次执行时间
  
		$data['crontab_minute']         = s('crontab_minute')             ; // 分钟
		$data['crontab_hour']           = s('crontab_hour')               ; // 小时
		$data['crontab_day']            = s('crontab_day')                ; // 每天
		$data['crontab_month']          = s('crontab_month')              ; // 月
		$data['crontab_week']           = s('crontab_week')               ; // 每周
        $data['crontab_enable']         = i('crontab_enable')             ; // 是否启用
        
        
        $cron_string = sprintf('%s %s %s %s %s', $data['crontab_minute'], $data['crontab_hour'], $data['crontab_day'], $data['crontab_month'], $data['crontab_week']);
        
        $data['crontab_next_exe_time']  = Zero_Utils_Crontab::parse($cron_string, time());      ; // 下次执行时间


		$crontab_id = $this->baseCrontabModel->add($data, true);

		if ($crontab_id)
		{
			$msg = __('操作成功');
			$status = 200;
		}
		else
		{
			$msg = __('操作失败');
			$status = 250;
		}

		$data['crontab_id'] = array($crontab_id);

		$this->render('default', $data, $msg, $status);
	}

	/**
	 * 删除操作
	 *
	 * @access public
	 */
	public function remove()
	{
		$crontab_id_str = s('crontab_id');
		$crontab_id_row = explode(',', $crontab_id_str);

		$flag = $this->baseCrontabModel->remove($crontab_id_row);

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

		$data['crontab_id'] = $crontab_id_row;

		$this->render('default', $data, $msg, $status);
	}

	/**
	 * 修改
	 *
	 * @access public
	 */
	public function edit()
	{
		$data['crontab_id']             = i('crontab_id')                 ; // 任务id
		$data['crontab_name']           = s('crontab_name')               ; // 名称
		$data['crontab_file']           = s('crontab_file')               ; // 脚本
//		$data['crontab_last_exe_time']  = i('crontab_last_exe_time')      ; // 上次执行时间
//		$data['crontab_next_exe_time']  = i('crontab_next_exe_time')      ; // 下次执行时间
		$data['crontab_minute']         = s('crontab_minute')             ; // 分钟
		$data['crontab_hour']           = s('crontab_hour')               ; // 小时
		$data['crontab_day']            = s('crontab_day')                ; // 每天
		$data['crontab_month']          = s('crontab_month')              ; // 月
		$data['crontab_week']           = s('crontab_week')               ; // 每周
		$data['crontab_enable']         = i('crontab_enable')             ; // 是否启用
        
        $cron_string = sprintf('%s %s %s %s %s', $data['crontab_minute'], $data['crontab_hour'], $data['crontab_day'], $data['crontab_month'], $data['crontab_week']);
        $data['crontab_next_exe_time']  = Zero_Utils_Crontab::parse($cron_string, time());      ; // 下次执行时间


		$crontab_id_str = s('crontab_id');
		$crontab_id_row = explode(',', $crontab_id_str);

		$data_rs = $data;

		unset($data['crontab_id']);

		$flag = $this->baseCrontabModel->edit($crontab_id_row, $data);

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
?>