<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
class Zero_Api_Mobile
{
	public function __construct($options)
	{
		$this->cacheName = isset($options['cache_name']) ? $options['cache_name'] : 'mobile';
		$this->debug = false;
		$this->logcallback = false;
	}
	protected function log($log)
	{
        reutrn;
	}
	protected function setCache($key, $value, $expire)
	{

        $name = $this->cacheName != "" ? $this->cacheName : 'default';

		$cache = Zero_Cache::create($name);
		if($expire)
        {
            $cache->setLifeTime($expire);
            return $cache->save($value, $key, NULL, 0, $expire);
        }
		else
        {
            return $cache->save($value, $key);
        }

		$HVmDL = Zero_Registry::getInstance();
	}
	protected function getCache($key)
	{
        $name = $this->cacheName != "" ? $this->cacheName : 'default';
		$cache = Zero_Cache::create($name);
        return $cache->get($key);
	}
	protected function removeCache($key)
	{
        $name = $this->cacheName != "" ? $this->cacheName : 'default';
        $cache = Zero_Cache::create($name);
		return $cache->remove($key);
	}
}
?>