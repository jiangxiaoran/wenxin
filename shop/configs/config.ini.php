<?php
/**
 * main config
 *
 *
 * @category   Config
 * @package    Config
 * @author     Javi <javi@xunyou021.com>
 * @copyright  Copyright (c) 2010, 讯有公司
 * @version    1.0
 * @todo
 */
defined('SYS_TYPE') || define('SYS_TYPE', 'multi');
defined('DIST') || define('DIST', 'src');
defined('DS') || define('DS', DIRECTORY_SEPARATOR);
//是否开启debug，如果为true，则不生成runtime缓存
defined('DEBUG') || define('DEBUG', false);
defined('EXT') || define('EXT', '.php');
//是否开启runtime，如果为false，则不生成runtime缓存
defined('RUNTIME') || define('RUNTIME', false);

 
//错误显示
if (DEBUG)
{
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
}
else
{
    ini_set('display_errors', 0);
    error_reporting(E_ERROR | E_WARNING | E_PARSE);
}


//定义系统路径
if (!defined('ROOT_PATH'))
{
    define('APP_DIR_NAME', 'shop');
    define('ROOT_PATH', str_replace(DS, '/', substr(dirname(__FILE__), 0, -(7 + strlen(APP_DIR_NAME) + strlen(DS)*2))));
    define('LIB_PATH', ROOT_PATH . '/libraries');   //ZeroPHP Framework 所在目录
    define('APP_PATH', ROOT_PATH . DS . APP_DIR_NAME);         //应用程序目录
    define('MOD_PATH', APP_PATH . DS . 'models');       //应用程序模型目录
    define('INI_PATH', APP_PATH . '/configs');
    define('LAN_PATH', APP_PATH  . DS . 'lang');//国际化语言包
    
    global $import_file_row;

    if (!isset($import_file_row))
    {
        $import_file_row = array();
    }

    //公用函数库
    require_once LIB_PATH . '/__init__.php';

    //初始化Friendly Url
    //require_once APP_PATH . '/configs/routes.ini.php';
}
else
{
}

if ('cli' != SAPI)
{
    ob_start();
}

$data_id = 20250527001;
define('DATA_ID', $data_id);
define('DATA_PATH', APP_PATH . DS . 'data' . DS . $data_id);
define('LOG_PATH',  DATA_PATH . DS . 'logs');

// 平台管理员账号
define('PLANTFORM_UID',"10001");



if (!is_dir(DATA_PATH))
{
	mkdir_r(DATA_PATH);
}

$modules_row = array(
    'account'=>array(
        'pay',
        'service',
        'sns',
        'exchange'
    ),
    'shop'=>array(
        'invoicing',
        'mobile',
        'cms'
    )
);

$registry['modules'] = $modules_row;

//版本
if (!defined('VER'))
{
    $version_row = require_once INI_PATH . '/version.ini.php';

    if ($version_row)
    {
        define('VER', isset($version_row['shop']) ? $version_row['shop'] : '1.01');
    }
    else
    {
        define('VER', '1.01');
    }
}

//允许后台修改的设置信息, 可以考虑将所有的都设置进来. 将所有设置,都放到一个数组中,统一引入.
//$config_row = Base_ConfigModel::getInstance()->load('global');

//$config_row = require_once APP_PATH . '/configs/global.ini.php';
$config_row = Zero_Config::load('global');

define('HLP_PATH', APP_PATH . '/helpers');
defined('TYP') || define('TYP', isset($config_row['default_typ']) ? $config_row['default_typ'] : 'e');

//start request filed
$registry['request'] = new Zero_Request();
//end request filed

/**
 * 风格变量名称$themes_name勿修改
 *
 * @var string
 */

if (!array_key_exists('theme_id', $config_row))
{
    $config_row['theme_id'] = 'default';
}

$registry['theme_id'] = $config_row['theme_id'];

//启用的风格名称
$themes_name = isset($_REQUEST['themes']) ? $_REQUEST['themes'] : $registry['theme_id'];
$themes_path =  '/' . APP_DIR_NAME . '/static/' . DIST . '/' . $themes_name;
$registry['themes_name'] = $themes_name;

//系统默认风格
$themes_system_name = 'default';
$themes_system_path =  '/' . APP_DIR_NAME . '/static/' . DIST . '/' . $themes_system_name;
$registry['themes_system_name'] = $themes_system_name;

$pro_path =  '';

//支付方式 1：默认 2：通联 3：银联
if (!array_key_exists('pay_type', $config_row))
{
    $config_row['pay_type'] = 1;
}

$registry['pay_type'] = $config_row['pay_type'];

if (isset($_SERVER['DOCUMENT_ROOT']) && $_SERVER['DOCUMENT_ROOT'])
{
    $pro_path_row = explode($_SERVER['DOCUMENT_ROOT'], ROOT_PATH);

    if (isset($pro_path_row[1]) && $pro_path = trim($pro_path_row[1], '/'))
    {
        $pro_path = '/' . $pro_path;
        $themes = $pro_path . $themes_path;
        $themes_system = $pro_path . $themes_system_path;
    }
    else
    {
        $themes = $themes_path;
        $themes_system = $themes_system_path;
    }
}
else
{
    $themes = $themes_path;
    $themes_system = $themes_system_path;
}

//应用程序默认视图目录
define('TPL_DEFAULT_PATH', APP_PATH . '/views/' . $themes_system_name);
define('TPL_PATH', APP_PATH . '/views/' . $themes_name);

define('STATIC_PATH', ROOT_PATH . $themes_path);
define('STATIC_DEFAULT_PATH', ROOT_PATH . $themes_system_path);


if (!array_key_exists('date_default_timezone_set', $config_row))
{
    $config_row['date_default_timezone_set'] = 'PRC';
	$registry['date_default_timezone_set'] = $config_row['date_default_timezone_set'];
}

//设置时区
if (function_exists('date_default_timezone_set'))
{
	date_default_timezone_set($config_row['date_default_timezone_set']);
}
else
{
	ini_set('date.timezone', $config_row['date_default_timezone_set']);
}

//记录错误提示
ini_set('log_errors', 1);

//设置错误日志的路径
ini_set('error_log', APP_PATH . '/data/logs/error_log_' . date('Y-m-d') . '.log');
//ini_set('error_log', 'syslog');

define('CODE_TEMPLATE_PATH', ROOT_PATH . '/build_tools/code_template');
define("CONTROLLER_CLASS_NAME", ''); //控制器class前缀
define("MODEL_CLASS_NAME", ''); //模型class前缀

define("TABLE_PREFIX", 'shop_'); //表前缀
//define("TABLE_SHOP_BASE_PREFIX", 'shop_'); //基础数据表前缀
define("TABLE_SHOP_DATA_PREFIX", 'shop_'); //数据表前缀
//define("TABLE_SHOP_DATA_EXT_PREFIX", 'shop_'); //扩展数据表前缀
//define("TABLE_SHOP_LOG_PREFIX", 'shop_'); //日志表前缀
define("TABLE_ACCOUNT_PREFIX", 'account_'); //passport表前缀
define("TABLE_SERVICE_PREFIX", 'service_'); //基础服务表前缀
define("TABLE_PAY_PREFIX", 'pay_'); //支付表前缀
define("TABLE_SNS_PREFIX", 'sns_'); //SNS表前缀
define("TABLE_SHOP_ADMIN_PREFIX", 'admin_'); //表前缀
define("TABLE_INVOICING_PREFIX", 'invoicing_'); //表前缀
define("TABLE_CMS_PREFIX", 'cms_'); //表前缀
define("TABLE_EXCHANGE_PREFIX", 'exchange_'); //表前缀
define("TABLE_YPOS_PREFIX", 'ypos_'); //云pos表前缀
define("TABLE_CATERING_PREFIX", 'catering_'); //扫码点餐




if (isset($_SERVER['HTTP_HOST']))
{
	$host = $_SERVER['HTTP_HOST'];
}

$app_uri = $pro_path . DS . APP_DIR_NAME;

$base_url = (@$registry['site_is_https'] ? 'https://' : 'http://'). $host . $pro_path;

if (!isset($index_page))
{
    $index_page = 'index.php';
}

$registry['app_uri'] = $app_uri;
$registry['base_url'] = $base_url;
$registry['index_page'] = $index_page;
$registry['url'] = $base_url . '/' . $index_page;
$registry['wap_url'] = $base_url . '/wap';

$registry['static_url'] = '//'. $host . $themes;
$registry['static_default_url'] = '//'. $host . $themes_system;

if (defined('MODULES_PATH'))
{
    $registry['app_url'] = (@$registry['site_is_https'] ? 'https://' : 'http://') . $host . $pro_path . '/' . APP_DIR_NAME . '/modules/' . $_REQUEST['mdu'];
}
else
{
    $registry['app_url'] = (@$registry['site_is_https'] ? 'https://' : 'http://') . $host . $pro_path . '/' . APP_DIR_NAME;
}


$registry['static_lib_url'] = '//'. $host . $pro_path . '/' . APP_DIR_NAME . '/static/' . DIST . '/common';
$registry['error_url'] = $base_url . '/error.php';




function isMobile()
{
    // 脑残法，判断手机发送的客户端标志,兼容性有待提高
    if (isset($_SERVER['HTTP_USER_AGENT']))
    {
        $client_keywords = Array(
            '240x320',
            'acer',
            'acoon',
            'acs-',
            'abacho',
            'ahong',
            'airness',
            'alcatel',
            'amoi',
            'android',
            'anywhereyougo.com',
            'applewebkit/525',
            'applewebkit/532',
            'asus',
            'audio',
            'au-mic',
            'avantogo',
            'becker',
            'benq',
            'bilbo',
            'bird',
            'blackberry',
            'blazer',
            'bleu',
            'cdm-',
            'compal',
            'coolpad',
            'danger',
            'dbtel',
            'dopod',
            'elaine',
            'eric',
            'etouch',
            'fly ',
            'fly_',
            'fly-',
            'go.web',
            'goodaccess',
            'gradiente',
            'grundig',
            'haier',
            'hedy',
            'hitachi',
            'htc',
            'huawei',
            'hutchison',
            'inno',
            'ipad',
            'ipaq',
            'ipod',
            'jbrowser',
            'kddi',
            'kgt',
            'kwc',
            'lenovo',
            'lg ',
            'lg2',
            'lg3',
            'lg4',
            'lg5',
            'lg7',
            'lg8',
            'lg9',
            'lg-',
            'lge-',
            'lge9',
            'longcos',
            'maemo',
            'mercator',
            'meridian',
            'micromax',
            'midp',
            'mini',
            'mitsu',
            'mmm',
            'mmp',
            'mobi',
            'mot-',
            'moto',
            'nec-',
            'netfront',
            'newgen',
            'nexian',
            'nf-browser',
            'nintendo',
            'nitro',
            'nokia',
            'nook',
            'novarra',
            'obigo',
            'palm',
            'panasonic',
            'pantech',
            'philips',
            'phone',
            'pg-',
            'playstation',
            'pocket',
            'pt-',
            'qc-',
            'qtek',
            'rover',
            'sagem',
            'sama',
            'samu',
            'sanyo',
            'samsung',
            'sch-',
            'scooter',
            'sec-',
            'sendo',
            'sgh-',
            'sharp',
            'siemens',
            'sie-',
            'softbank',
            'sony',
            'spice',
            'sprint',
            'spv',
            'symbian',
            'tablet',
            'talkabout',
            'tcl-',
            'teleca',
            'telit',
            'tianyu',
            'tim-',
            'toshiba',
            'tsm',
            'up.browser',
            'utec',
            'utstar',
            'verykool',
            'virgin',
            'vk-',
            'voda',
            'voxtel',
            'vx',
            'wap',
            'wellco',
            'wig browser',
            'wii',
            'windows ce',
            'wireless',
            'xda',
            'xde',
            'zte'
        );


        // 从HTTP_USER_AGENT中查找手机浏览器的关键字
        if (preg_match("/(" . implode('|', str_replace('/', '\\/', $client_keywords)) . ")/i", strtolower($_SERVER['HTTP_USER_AGENT'])))
        {
            return true;
        }
    }

    // 协议法，因为有可能不准确，放到最后判断
    if (isset($_SERVER['HTTP_ACCEPT']))
    {
        // 如果只支持wml并且不支持html那一定是移动设备
        // 如果支持wml和html但是wml在html之前则是移动设备
        if ((strpos($_SERVER['HTTP_ACCEPT'], 'vnd.wap.wml') !== false) && (strpos($_SERVER['HTTP_ACCEPT'], 'text/html') === false || (strpos($_SERVER['HTTP_ACCEPT'], 'vnd.wap.wml') < strpos($_SERVER['HTTP_ACCEPT'], 'text/html'))))
        {
            return true;
        }
    }

    return false;
}

// if (s('typ') != 'json' && !s('redirect') && isMobile())
// {
//     if(s('ctl') == 'Login' )
//     {

//     }
//     else
//     {
//         header('location:' . $registry['wap_url']);
//         die();
//     }
// }


if ('cli' != SAPI)
{
    set_time_limit(15); //运行时间限制一定要有的。 切记！

	$gzipcompress = $config_row['gzipcompress'];

	//调用之前禁止任何输出
	//start response filed
	// Response
    $response = Zero_Response::getInstance();
	$response->addHeader('Content-Type: text/html; charset=utf-8');
	//$response->setCompression($config->get('config_compression'));

	$registry['response'] = $response;
	//end response filed

    //负载控制，理论上，不高于处理器数目*0.7，因为机器高峰负载，可以高一些。
    if (array_key_exists('loadctrl', $registry))
    {
        if (!function_exists('sys_getloadavg'))
        {
            function sys_getloadavg()
            {
                //$loadavg_file = '/proc/loadavg';
                //if (is_file($loadavg_file)) {
                //return explode(chr(32),file_get_contents($loadavg_file));
                //}

                if ('WIN' != substr(PHP_OS, 0, 3))
                {
                    if ($fp = @fopen('/proc/loadavg', 'r'))
                    {
                        $loadaverage = explode(' ', fread($fp, 6));
                        fclose($fp);

                        return $loadaverage;
                    }
                }
                else
                {
					return array(0, 0, 0);
                }
            }
        }

        $loadaverage = sys_getloadavg();

        if ($loadaverage[0] > $registry['loadctrl'])
        {
			$error_msg = __('Server Too busy, please try again later!');
			error_header(503,  $error_msg);

			throw new Zero_Exception_Protocol($error_msg, 503);
        }
    }
}

define('CHE', isset($config_row['cache']) ? $config_row['cache'] : 0);
fb(CHE);
if (true || CHE)
{
	//cacheType 1:file  2:memcache   3：redis
	if (extension_loaded('memcached') && class_exists('Memcached', false))
	{
		$cache_type = 2;
	}
	elseif (extension_loaded('memcache') && class_exists('Memcache', false))
	{
		$cache_type = 2;
	}
	else
	{
		$cache_type = 1;
	}

	//cache配置参数
	//$config_row['config_cache'] = require_once INI_PATH . '/cache.ini.php';
	//$config_row = Zero_Config::load('cache') + $config_row;
	Zero_Config::load('cache');

	//$config_cache = $registry['config_cache'];

}
//redis
if (extension_loaded("redis")){
    Zero_Config::load('redis');
}

//start db.ini 包含Db配置文件，如果使用DB，配置格式必须严格按照如下格式
//require_once INI_PATH . '/db.ini.php';
//$config_row = Zero_Config::load('db') + $config_row;
Zero_Config::load('db');


if (extension_loaded('PDO') && extension_loaded('pdo_mysql'))
{
    define('DB_DRIVE', 'Zero_Db_Pdo');
}
else
{
    define('DB_DRIVE', 'Zero_Db_Pear');
}

if (DEBUG)
{
    define('DB_DEBUG', true);
}
else
{
    define('DB_DEBUG', false);
}

//通过这儿设置默认Db， 决定master/slave
if (isset($ccmd_rows[$_REQUEST['ctl']][$_REQUEST['met']]['db']))
{
	$registry['db_cfg']['db_write_read'] = $ccmd_rows[$_REQUEST['ctl']][$_REQUEST['met']]['db'];
}
else
{
	$registry['db_cfg']['db_write_read'] = 'master';
}

//如果需要从slave库中读取， 需要设置如下：$registry['db_cfg']['default'] = $registry['db_cfg']['slave'];
//end db.ini

//start plugin
//不需要检测登录权限, 切必须开启的

$no_perm_row = array('Login', 'Api', 'Index','Connect_Instagram');

$no_perm_row = array_merge($no_perm_row, array('Product', 'Media', 'Category', 'Cart', 'Shopping', 'Wechat', 'Store', 'Store_Product', 'Page', 'Chain','Subsite','Tip'));
$no_perm_row = array_merge($no_perm_row, array('Connect_Weixin', 'Connect_Weibo', 'Connect_Qq', 'Connect_Mobile', 'VerifyCode'));
$no_perm_row = array_merge($no_perm_row, array('Base_Express', 'Base_WaybillTpl', 'XssFilter', 'Sms'));
$no_perm_row = array_merge($no_perm_row, array('Article', 'Point','Activity'));
$no_perm_row = array_merge($no_perm_row, array('Base_AppTpl'));

Zero_Plugin_Perm::setNoPermRow($no_perm_row);

//必须开启
if (true && !array_key_exists('Zero_Plugin_Perm', (array)$registry['plugin_rows']))
{
	$registry['plugin_rows']['Zero_Plugin_Perm'] = array (
		'name' => 'Zero_Plugin_Perm',
	);
}

$PluginManager = Zero_Plugin_Manager::getInstance($registry['plugin_rows']);
$PluginManager->trigger('init', '');

$registry['hook'] = $PluginManager;

//end plugin


if (isset($ccmd_rows))
{
	$registry['ccmd_rows'] = $ccmd_rows;
}
// var_dump( $registry['ccmd_rows'] );die;
$registry['queue_key_prefix'] = sprintf('_queue_%s_', $data_id);

//特殊的cache_id ,  统一调用,不要内部命名.

$registry['cache_site_index'] = 'site_index';

set_locale();

/*if(!isMobile()):
//城市分站
    if(Base_ConfigModel::ifSubsite()){

        if( $_GET['subsite_id'] ){
            $subsite_id = $_GET['subsite_id'];
            $subsite_row = Subsite_BaseModel::getInstance()->getSubsite($subsite_id);
            if($subsite_row){
                $subsite_id   = $subsite_row['subsite_id'];
                $subsite_name = $subsite_row['subsite_name'];
                $_COOKIE['subsite_id']   = $subsite_row['subsite_id'];
                $_COOKIE['subsite_name'] = $subsite_row['subsite_name'];
                setcookie('subsite_id',$subsite_row['subsite_id'],0,'/');
                setcookie('subsite_name',$subsite_row['subsite_name'],0,'/');
            }
        } else {
            $host = $_SERVER['HTTP_HOST'];
            $base_url_array = parse_url(Zero_Registry::get('base_url'));
            $base_url_host  =  $base_url_array['host'];

            $wap_url_array = parse_url(Zero_Registry::get('wap_url'));
            $wap_url_host  = $wap_url_array['host'];

            if($host != $base_url_host['host'] && $host != $local_wap_url_array['host']){
                //判断是否为二级域名
                $point_num =  substr_count($subsite_host, '.');
                if($point_num > 1){
                    $subsite = substr($subsite_host, 0,strpos($subsite_host,'.'));
                    $subsite_row = Subsite_BaseModel::getInstance()->getSubSiteByPrefix($subsite);
                    if($subsite_row){
                        $subsite_id   = $subsite_row['subsite_id'];
                        $subsite_name = $subsite_row['subsite_name'];
                        $_COOKIE['subsite_id']   = 0;
                        $_COOKIE['subsite_name'] = "全国";
                        setcookie('subsite_id',0,0,'/');
                        setcookie('subsite_name',"全国",0,'/');
                    }
                }
            }
        }

        if( !$_COOKIE['subsite_id'] && !$_COOKIE['subsite_name']){
            $subsite_row = Subsite_BaseModel::getInstance()->getSubSiteByIp();
            if( $subsite_row ){
                $subsite_id   = 0;
                $subsite_name = '全国';
                $_COOKIE['subsite_id']   = $subsite_id;
                $_COOKIE['subsite_name'] = $subsite_name;
                setcookie('subsite_id',$subsite_id,0,'/');
                setcookie('subsite_name',$subsite_name,0,'/');
            }
        }

        if( !$_COOKIE['subsite_id'] && !$_COOKIE['subsite_name']){
            setcookie('subsite_id',0,0,'/');
            setcookie('subsite_name','全国',0,'/');
        }

    } else {
        setcookie('subsite_id',0,time() - 1 );
        setcookie('subsite_name','',-1);
    }
endif;*/




