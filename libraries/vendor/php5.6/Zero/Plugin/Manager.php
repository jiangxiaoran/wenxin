<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
if (realpath(__FILE__) == realpath($_SERVER['SCRIPT_FILENAME']))
{
    include_once '../configs/config.ini.php';
}
class Zero_Plugin_Manager
{
	static private $_instance;
	static private $_listeners = array();
	static private $_filterListeners = array();
	static private $_plugins = array();

	private function __construct()
	{
	}

	final static public function getInstance()
	{
		if(self::$_instance == null)
		{
            self::$_instance = new self();
            $args = func_get_args();
            call_user_func_array(array(self::$_instance, 'init'), $args);
		}
        return self::$_instance;
	}

	public function register($hook, &$reference, $method, $i = 10)
	{
        $key = get_class($reference) . '->' . $method;
		self::$_listeners[$hook][$i][$key] = array(&$reference, $method);
        return self::$_instance;

	}

	public function trigger()
	{
		/*$plugin = self::getPlugin($hook)*/

        $args = func_get_args();
        $hook = array_shift($args);
        $result = '';

        if(isset(self::$_listeners[$hook]) && is_array(self::$_listeners[$hook]) && 0 < count(self::$_listeners[$hook]))
		{
            foreach (self::$_listeners[$hook] as $plugin_name=>$listener)
			{
                $listener = end($listener);
                $class = &$listener[0];
                $method = &$listener[1];
				//var_dump($class);
				if(method_exists($class, $method))
				{
                    $plugin_name = get_class($class) . '::' . $method;
                    $result[$plugin_name] = call_user_func_array(array($class, $method), $args);
				}
			}
		}

        return $result;
	}

	public function registerFilter($hook, &$reference, $method, $i = 10)
	{
		$key = get_class($reference) . '->' . $method;
		self::$_filterListeners[$hook][$i][$key] = array(&$reference, $method);
		return self::$_instance;
	}

    public function triggerFilters()//这里可用购物车页面测试
    {
        $args = func_get_args();
        $hook = array_shift($args);
        $result = '';

        if(isset(self::$_filterListeners[$hook]) && is_array(self::$_filterListeners[$hook]) && 0 < count(self::$_filterListeners[$hook]))
        {
            ksort(self::$_filterListeners[$hook]);
            foreach (self::$_filterListeners[$hook] as $plugin_name=>$listener)
            {
                $listener = end($listener);
                //array_pop($args);
                $class = &$listener[0];
                $method = &$listener[1];
                if(method_exists($class, $method))
                {
                    $plugin_name = get_class($class) . '::' . $method;
                    $result[$plugin_name] = call_user_func_array(array($class, $method), $args);
                }
            }
        }

        $result = array_values($result);

        return isset($result[0]) ? $result[0] :$result;

		//$plugin = self::getPlugin($hook))
    }
	public function init($plugins = array())
	{
		/*
		is_object(self::$_plugins[$plugin['name']])
		*/

		if ($plugins)
		{
			foreach ($plugins as $plugin)
			{
                if (isset($plugin['cli']) && false==$plugin['cli'])
                {
                    if ('cli' == SAPI)
                    {
                        continue;
                    }
                }

                $plugin_file = LIB_PATH . '/vendor/php' . floatval(PHP_VERSION) . '/' . str_replace('_', DS, $plugin['name']) . '.php';
                if(is_file($plugin_file))
				{
                    include_once $plugin_file;
                    $class = $plugin['name'];
                    if(class_exists($class, false))
					{
                        self::$_plugins[$class] = new $class();
					}
				}
				else
				{
                    Zero_Log::log(__('插件{plugin}不存在！',['plugin' =>$plugin['name']]));
				}

                $plugin_file = ROOT_PATH . '/shop/controllers/' . str_replace('_', DS, $plugin['name']) . '.php';
                if(is_file($plugin_file))
                {
                    include_once $plugin_file;
                    $class = $plugin['name'];
                    if(class_exists($class, false))
                    {
                        self::$_plugins[$class] = new $class();
                    }
                }
                else
                {
                    Zero_Log::log(__('插件{plugin}不存在！',['plugin' =>$plugin['name']]));
                }
			}
		}

	}



	static public function getPlugin($hook)
	{
		if(is_string($hook))
		{
            $name = sprintf('Zero_Plugin_%s', ucfirst(strtolower($hook)));
            if(isset(self::$_plugins[$name]) && is_object(self::$_plugins[$name]))
			{
                return self::$_plugins[$name];
			}

            $name = sprintf('Plugin_%s', ucfirst(strtolower($hook)));
            if(isset(self::$_plugins[$name]) && is_object(self::$_plugins[$name]))
            {
                return self::$_plugins[$name];
            }
            return NULL;
		}

		else
		{
            return NULL;
		}
	}


    static public function getPluginOption()
    {

        $plugins = array();

        $dir = LIB_PATH . '/vendor/php' . floatval(PHP_VERSION) . '/Zero/Plugin/';
        if(is_dir($dir))
		{
            $filelists = scandir($dir);
            foreach ($filelists as $file)
            {
                $fileinfo = pathinfo($file);
                $plug = 'Zero_Plugin_' . $fileinfo['filename'];
                if('..' != $file && '..' != $file && is_file($dir . '/' . $file) && 'Manager.php' != $file )
                {
                	if(class_exists($plug))
					{
                        $desc = $plug::desc();
                        $allow= $plug::isAllowDisabled();
                        $plugins[] = array('plugin_id' => $plug, 'plugin_name' => $plug, 'plugin_desc' => $desc, 'plugin_buildin' => 0, 'plugin_allow_disabled' => $allow);
					}

                }
            }
		}

        $dir = LIB_PATH . '/Zero/Plugin/';
        if(is_dir($dir))
        {
            $filelists = scandir($dir);
            foreach ($filelists as $file)
            {
                $fileinfo = pathinfo($file);
                $plug = 'Plugin_' . $fileinfo['filename'];
                if('..' != $file && '..' != $file && is_file($dir . '/' . $file) && 'Manager.php' != $file )
                {
                    if(class_exists($plug))
                    {
                        $desc = $plug::desc();
                        $allow= $plug::isAllowDisabled();
                        $plugins[] = array('plugin_id' => $plug, 'plugin_name' => $plug, 'plugin_desc' => $desc, 'plugin_buildin' => 0, 'plugin_allow_disabled' => $allow);
                    }

                }
            }
        }

        $dir = ROOT_PATH . '/shop/controllers/Plugin/';
        if(is_dir($dir))
        {
            $filelists = scandir($dir);
            foreach ($filelists as $file)
            {
                $fileinfo = pathinfo($file);
                $plug = 'Plugin_' . $fileinfo['filename'];
                if('..' != $file && '..' != $file && is_file($dir . '/' . $file) && 'Manager.php' != $file )
                {
                    if(class_exists($plug))
                    {
                        $desc = $plug::desc();
                        $allow= $plug::isAllowDisabled();
                        $plugins[] = array('plugin_id' => $plug, 'plugin_name' => $plug, 'plugin_desc' => $desc, 'plugin_buildin' => 0, 'plugin_allow_disabled' => $allow);
                    }

                }
            }
        }

        return $plugins;

    }

	final private function __clone()
	{

	}
}
?>
