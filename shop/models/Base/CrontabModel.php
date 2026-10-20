<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 *
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <javi@xunyou021.com>
 * @copyright  Copyright (c) 2010, 讯有公司
 * @version    1.0
 * @todo
 */
/*
CREATE TABLE `shop_base_crontab` (
 `crontab_id` int(6) unsigned NOT NULL AUTO_INCREMENT COMMENT '任务id',
 `crontab_name` varchar(50) NOT NULL DEFAULT '' COMMENT '名称',
 `crontab_file` varchar(50) NOT NULL DEFAULT '' COMMENT '脚本',
 `crontab_last_exe_time` int(10) NOT NULL DEFAULT '0' COMMENT '上次执行时间',
 `crontab_next_exe_time` int(10) NOT NULL DEFAULT '0' COMMENT '下次执行时间',
 `crontab_minute` varchar(200) NOT NULL DEFAULT '*' COMMENT '分钟',
 `crontab_hour` varchar(200) NOT NULL DEFAULT '*' COMMENT '小时',
 `crontab_day` varchar(200) NOT NULL DEFAULT '*' COMMENT '每天',
 `crontab_month` varchar(200) NOT NULL DEFAULT '*' COMMENT '月',
 `crontab_week` varchar(200) NOT NULL DEFAULT '*' COMMENT '每周',
 `crontab_enable` tinyint(1) NOT NULL DEFAULT '1' COMMENT '是否启用',
 `crontab_buildin` tinyint(1) NOT NULL DEFAULT '0' COMMENT '内置',
 `crontab_remark` varchar(255) NOT NULL DEFAULT '' COMMENT '备注',
 PRIMARY KEY (`crontab_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC COMMENT='计划任务表'
*/
class Base_CrontabModel extends Zero_Model
{
	public $_cacheName       = 'base';
	public $_tableName       = 'base_crontab';
	public $_tablePrimaryKey = 'crontab_id';
	public $_useCache        = false;

	/**
	 *  默认key = $this->_tableName . '_cond'
	 * @access public
	 */
	public $_multiCond = array(
		'base_crontab_cond'=>array(
			'crontab_enable'=>null
		)
	);

	/**
	 * @param string $user  User Object
	 * @var   string $db_id 指定需要连接的数据库Id
	 * @return void
	 */
	public function __construct(&$db_id='shop_data', &$user=null)
	{
		$this->_useCache  = true;
		$this->_useListCache = true;

		$this->_tabelPrefix  = TABLE_SHOP_DATA_PREFIX;
		parent::__construct($db_id, $user);
	}

	/**
	 * 读取分页列表
	 *
	 * @param  int $column_row where查询条件, 需要设置在multiCond中, 方便处理为group名字,用来通过组更新缓存
	 * @param  string $group 组名称
	 * @param  int $page 当前页码
	 * @param  int $rows 每页显示记录数
	 * @param  int $sort 排序方式
	 * @return array $rows 返回的查询内容
	 * @access public
	 */
	public function getLists($column_row=array(), $sort=array(), $page=1, $rows=500)
	{
		//修改值 $column_row
		$data = $this->lists($column_row, $sort, $page, $rows);

		return $data;
	}


	public function getNextExeTask($refresh_flag = false, $key_id = 'next_exe_task_id')
	{
		$row = $this->findOne(array('crontab_enable'=>1), array('crontab_next_exe_time'=>'ASC'));

		return $row;
	}

	/**
	 * 执行需要的任务
	 *
	 * @return array $rows 下一条需要执行的任务信息
	 * @access public
	 */
	public function executeTask($crontab_row, $sys_time)
	{
		$locked = DATA_PATH . "/crontab/cron_sign_".$crontab_row['crontab_id'].".lock";

		if (!is_dir(dirname($locked)))
		{
			mkdir_r(dirname($locked));
		}

		if(is_writable($locked) && filemtime($locked) > $sys_time-60*1) //1分钟内的请求忽略, 最小单位为1分钟, 涉及到crontab 此处不判断,则符合条件的,每秒都会执行一次.
		{
			fb('1 分钟内的请求忽略');
			return false;
		}
		else
		{
			$rs = touch($locked);
		}

		$script = ROOT_PATH . DS .  'shop'  . DS .  'task' . DS . 'crons' . DS . $crontab_row['crontab_file'];

		if(file_exists($script))
		{
			$flag = include($script);
		}

		unlink($locked);


		//重新生成下一条信息, 放入task中执行,兼容linux crontab
		$crontab_row['crontab_last_exe_time'] = $sys_time;
		$this->editNextTaskTime($crontab_row);


		return $crontab_row = $this->getNextExeTask(true);
	}

	public function editNextTaskTime($crontab_row)
	{
		$cron_string = sprintf('%s %s %s %s %s', $crontab_row['crontab_minute'], $crontab_row['crontab_hour'], $crontab_row['crontab_day'], $crontab_row['crontab_month'], $crontab_row['crontab_week']);

		fb($cron_string);
		$crontab_next_exe_time = Zero_Utils_Crontab::parse($cron_string, $crontab_row['crontab_last_exe_time']);

		//确保解析正确
		if ($crontab_next_exe_time)
		{
			/*
			//下一次时间就是当前时间，满足条件。
			if ($crontab_next_exe_time == $crontab_row['crontab_last_exe_time'])
			{
				$crontab_next_exe_time = $crontab_next_exe_time + 60; //修正,最小间隔必须达到1分钟
			}
			*/
		
			if ($crontab_next_exe_time < $crontab_row['crontab_last_exe_time'] + 60)
			{
				$crontab_next_exe_time = $crontab_row['crontab_last_exe_time'] + 60; //修正,最小间隔必须达到1分钟
			}

			fb($crontab_next_exe_time);
			fb(date('H:i:s', $crontab_next_exe_time));

			$data = array();
			$data['crontab_last_exe_time'] = $crontab_row['crontab_last_exe_time'];
			$data['crontab_next_exe_time'] = $crontab_next_exe_time;

			return $this->edit($crontab_row['crontab_id'], $data);
		}
		else
		{
			//格式有误，禁掉此条
			$data = array();
			$data['crontab_enable'] = 0;
			$data['crontab_remark'] = '时间配置有误, 禁用';

			return $this->edit($crontab_row['crontab_id'], $data);
		}
	}

	/**
	 * 检测是否有需要执行的任务
	 *
	 * @return array $rows 下一条需要执行的任务信息
	 * @access public
	 */
	public function checkTask()
	{
		//不舍弃秒
		//$sys_time = time();

		//舍弃秒
    	$sys_time = strtotime(date('Y-m-d H:i'));

		if ('cli' != SAPI)
		{
			@set_time_limit(0);
			ignore_user_abort(TRUE);
		}

		$times = 0;
		while(true)
		{
			//最多运行N个
			if ($times >= 2)
			{
				break;
			}

			$crontab_row = $this->getNextExeTask();

			if ($crontab_row)
			{
				if ($crontab_row['crontab_file'] && $crontab_row['crontab_next_exe_time'] && $crontab_row['crontab_next_exe_time'] <= $sys_time)
				{
					$crontab_row = $this->executeTask($crontab_row, $sys_time);

					//usleep(100);
				}
				else
				{
					fb(date('Y-m-d H:i:s', $crontab_row['crontab_next_exe_time']));
					break;
				}
			}
			else
			{
				break;
			}

			$times ++;
		}

		return $crontab_row;
	}


	/*
	 * 文件名列表
	 */
	public static function getTaskFile()
	{
		$dir =  ROOT_PATH . DS .  'shop' . "/task/crons/";//这里输入其它路径

		//PHP遍历文件夹下所有文件
		$handle = opendir($dir . ".");
		//定义用于存储文件名的数组
		$task_file_row = array();

		if ($handle)
		{
			while (false !== ($file = readdir($handle)))
			{
				if ($file != "." && $file != ".." && $file != ".htaccess")
				{
					$task_file_row[] = array('id'=>md5($file), 'name'=>$file); //输出文件名
				}
			}

			closedir($handle);
		}


		if (!empty($task_file_row))
		{
			$msg    = __('操作成功');
			$status = 200;
		}
		else
		{
			$msg    = __('操作失败');
			$status = 250;
		}
		
		return $task_file_row;
	}

}
?>
