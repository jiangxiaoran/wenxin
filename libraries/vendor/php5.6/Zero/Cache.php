<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
final class Zero_Cache
{
    static public $cache = array();
    static public function create($name = 'default')
    {
        $configCache = Zero_Registry::get('config_cache');

        if(!@is_dir($configCache[$name])) {
            $name = 'default';
        }

        if(1 == $configCache[$name]['cacheType']) {
            if (!is_dir($configCache[$name]['cacheDir']))
            {
                mkdir_r($configCache[$name]['cacheDir']);
            }

            $key = '_file_' . $name;
            self::$cache[$key] = new Zero_Cache_File($configCache[$name]);
        }
        elseif (2 == $configCache[$name]['cacheType']) {
            if(!extension_loaded('memcache')) {
                throw new Zero_Exception_Protocol(__('Memcache 客户端没有安装'));
            }
            $key = '_memcache_' . $name;
            self::$cache[$key] = Zero_Cache_Memcache::getInstance($name);
        }
        elseif (3 == $configCache[$name]['cacheType']) {
            if(!extension_loaded('redis')) {
                throw new Zero_Exception_Protocol(__('Redis 客户端没有安装'));
            }
            $key = '_redis_' . $name;
            self::$cache[$key] = Zero_Cache_Redis::getInstance($name);
        }
        else {
            //以下为系统预留
        }
        return isset(self::$cache[$key]) ? self::$cache[$key] : NULL;
    }
    static public function getCacheId($id)
    {
        return sprintf('s|%s|%s|', DATA_ID, $id);
    }
    static public function flush()
    {
        //die("DSDSd");
        //以下为系统预留
        $sucess = array();
        $error = array();
        return array('success' => $sucess, 'error' => $error);
    }
    private function __construct()
    {
    }
}
?>