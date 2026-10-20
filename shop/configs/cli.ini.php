<?php
//服务器端命令行运行模式配置文件

if ('cli' == SAPI)
{
	Zero_Db::setConnectMode(false);
}
else
{
	die('该程序只能运行在CLI模式下!');
}


$server_config = array (
  'STC' => '/static/',
  'THEMES' => '/static/themes/default/',
  'DEFAULT_TITLE' => '纵横天下',
  'DOMAIN' => 'yl.com',
  'HOST' => 's1.yl.com',
  'create_date' => '2009-06-05 11:59:39',
  'server_end' => '2009-12-12 16:02:41',
  'server_start' => '2009-12-12 21:00:00',
  'server_status' => '1',
  'PHPBIN' => 'php',
  'exp_rate' => '0.6'
);
