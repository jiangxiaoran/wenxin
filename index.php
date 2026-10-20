<?php



/**
 * 入口文件
 *
 * Tel: 400-888-2815
 *
 * @category   Framework
 * @package    __init__
 * @author     Javi <javi@xunyou021.com>
 * @copyright  Copyright (c) 2010, 讯有公司
 * @version    1.0
 * @todo
 */
error_reporting(0);
 function cache_shutdown_error() {
    $_error = error_get_last();
if ($_error && in_array($_error['type'], array(1, 4, 16, 64, 256, 4096, E_ALL))) {
        echo '<font color=red>你的代码出错了：</font></br>';
        echo '致命错误:' . $_error['message'] . '</br>';
        echo '文件:' . $_error['file'] . '</br>';
         echo '在第' . $_error['line'] . '行</br>';
     }
}
 register_shutdown_function("cache_shutdown_error");
define('DIST', 'src');
define('DS', DIRECTORY_SEPARATOR);

//是否开启runtime，如果为false，则不生成runtime缓存
define('RUNTIME', false);

//是否开启debug，如果为true，则不生成runtime缓存
define('DEBUG', false);

//设置开始的时间
$mtime =  explode(' ',  microtime());
$app_starttime = $mtime[1] + $mtime[0];

//通过不同的PHP，rewrite来完成吧
if (array_key_exists('app', $_GET))
{
    $app_name = strtolower($_GET['app']);
}
else
{
    $app_name = 'shop';
}

$index_page = pathinfo(__FILE__, PATHINFO_BASENAME);

define('APP_DIR_NAME', $app_name);
define('ROOT_PATH', str_replace('\\', '/', dirname(__FILE__)));
define('LIB_PATH', ROOT_PATH . '/libraries');   //ZeroPHP Framework 所在目录
define('APP_PATH', ROOT_PATH . '/' . APP_DIR_NAME);         //应用程序目录
define('MOD_PATH', APP_PATH . '/models');       //应用程序模型目录
define('INI_PATH', ROOT_PATH . '/shop/configs');      //应用程序配置文件目录
define('MESSAGE_PATH', APP_PATH . DS. 'messages');  //国际化语言包

//加载协议解析文件
require_once INI_PATH . '/protocol.ini.php';
$version_row = require_once INI_PATH . '/version.ini.php';

//版本
if ($version_row)
{
	define('VER', isset($version_row['shop']) ? $version_row['shop'] : '4.2.08');
}
else
{
	define('VER', '4.1.02');
}

if (RUNTIME)
{
	/**
	 * runtime文件名称
	 *
	 * @var string
	 */
	global $runtime;
       
    if (isset($_SERVER['PATH_INFO']))
    {
        $value = $_SERVER['PATH_INFO'];
    }
    elseif (isset($_SERVER['ORIG_PATH_INFO']))
    {
        $value = $_SERVER['ORIG_PATH_INFO'];
    }
    else
    {
        $value = @getenv('PATH_INFO');
        if (empty($value))
        {
            $value = @getenv('ORIG_PATH_INFO');
        }
    }
    
    $_SERVER['PATH_INFO'] = trim($value, '/');
    
    if (isset($_SERVER['PATH_INFO']) && $_SERVER['PATH_INFO'])
    {
        $path_info_get = explode('/', $_SERVER['PATH_INFO']);
        
        if (isset($path_info_get[0]))
        {
            $runtime = implode('/', explode('_', $path_info_get[0]));
        }
        else
        {
            $runtime = 'Index';
        }
    }
    else
    {
        if (isset($_REQUEST['ctl']))
        {
            $runtime = implode('/', explode('_', $_REQUEST['ctl']));
        }
        else
        {
            $runtime = 'Index';
        }
    }


	/**
	 * runtime文件路径
	 *
	 * @var string
	 */
	$runtime_file = APP_PATH . '/data/runtime/' . VER . '/' .  $runtime . '.php';
}



/**
 * 保存加载过的文件，只记录class或者记录按照顺序执行的全局文件。
 *
 * @var array
 */
global $import_file_row;

$import_file_row = array();

try
{
	/**
	 * 计算是否需要从runtime运行
	 */
	if (RUNTIME && is_file($runtime_file))
	{
		include_once $runtime_file;
	}
	else
	{

		array_push($import_file_row, LIB_PATH . '/__init__.php');
		array_push($import_file_row, APP_PATH . '/configs/config.ini.php');

		//初始化Zero
		require_once LIB_PATH . '/__init__.php';
	
		//引入用户配置文件
		require_once INI_PATH . '/config.ini.php';
	}

	if (RUNTIME)
	{
		Zero_Registry::set('runtime', $runtime);
		Zero_Registry::set('runtime_file', $runtime_file);
	}

	//var_dump($import_file_row);
	//程序控制器启动，计算结果

	Zero_App::start();
	$formvars = $_POST;
	Log_BaseModel::getInstance()->save(array("ip"=>getIp(),"session_id"=>Zero_Cookie::getInstance()->getCookie('vid'),"store_id"=>isset($formvars['store_id'])?$formvars['store_id']:0));
	$PluginManager->trigger('end', '');
}
catch(Zero_Exception_Protocol $e)
{
	if ('cli' != SAPI)
	{
		if (Zero_Registry::get('error_url') && 'e'==$_REQUEST['typ'])
		{
			$error_msg = $e->getMessage();

			$error_code = $e->getCode();
			$app_url = Zero_Registry::get('app_url');

			if (DEBUG)
			{
                $error_file = TPL_DEFAULT_PATH . '/Index/error.php';
                
                if (is_file($error_file))
                {
                    include $error_file;
                }
                else
                {
                    echo $error_msg;
                }
			}
			else
			{
				if($error_msg && is_string($error_msg)){
					$error_msg = urlencode($error_msg) ;
				}
				location_to(sprintf('%s?msg=%s&code=%s&app_url=%s', Zero_Registry::get('error_url'), $error_msg, $error_code, urlencode($app_url)));
			}

			die();
		}

		$Data = new Zero_Data();

		$Data->setError($e->getMessage(), $e->getCode(), $e->getId());
		$d = $Data->getDataRows();

		$protocol_data = Zero_Data::encodeProtocolData($d);

		echo $protocol_data;
	}
	else
	{
		print_r($e->getMessage());
	}
}
catch(Exception $e)
{
	if ('cli' != SAPI)
	{
		if (Zero_Registry::get('error_url') && 'e'==$_REQUEST['typ'])
		{
			$error_msg = $e->getMessage();
			$error_code = $e->getCode();
			$app_url = Zero_Registry::get('app_url');

			if (DEBUG)
			{
				$error_file = TPL_DEFAULT_PATH . '/Index/error.php';

				if (is_file($error_file))
				{
					include $error_file;
				}
				else
				{
					echo $error_msg;
				}
			}
			else
			{
				if($error_msg && is_string($error_msg)){
					$error_msg = urlencode($error_msg) ;
				}
				location_to(sprintf('%s?msg=%s&code=%s&app_url=%s', Zero_Registry::get('error_url'), urlencode($error_msg), $error_code, urlencode($app_url)));
			}

			die();
		}

		$Data = new Zero_Data();

		$Data->setError($e->getMessage(), $e->getCode());
		$d = $Data->getDataRows();

		$protocol_data = Zero_Data::encodeProtocolData($d);

		echo $protocol_data;
	}
	else
	{
		print_r($e->getMessage());
	}
}

//fb($import_file_row);
$Zero_Registry = Zero_Registry::getInstance();
//print_r($Zero_Registry);

$mtime =  explode(' ',  microtime());
$app_endtime = $mtime[1] + $mtime[0];
fb($app_endtime - $app_starttime, 'time:');


//$Base_CrontabModel = new Base_CrontabModel();
//$rows = $Base_CrontabModel->checkTask();
function getIp()
{
	if ($_SERVER["HTTP_CLIENT_IP"] && strcasecmp($_SERVER["HTTP_CLIENT_IP"], "unknown")) {
		$ip = $_SERVER["HTTP_CLIENT_IP"];
	} else {
		if ($_SERVER["HTTP_X_FORWARDED_FOR"] && strcasecmp($_SERVER["HTTP_X_FORWARDED_FOR"], "unknown")) {
			$ip = $_SERVER["HTTP_X_FORWARDED_FOR"];
		} else {
			if ($_SERVER["REMOTE_ADDR"] && strcasecmp($_SERVER["REMOTE_ADDR"], "unknown")) {
				$ip = $_SERVER["REMOTE_ADDR"];
			} else {
				if (isset ($_SERVER['REMOTE_ADDR']) && $_SERVER['REMOTE_ADDR'] && strcasecmp($_SERVER['REMOTE_ADDR'],
						"unknown")
				) {
					$ip = $_SERVER['REMOTE_ADDR'];
				} else {
					$ip = "unknown";
				}
			}
		}
	}
	return $ip;
}

?>
