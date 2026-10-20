<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
class Zero_Cache_Memcache implements Zero_Cache_Interface
{
	static public $_instance;
	static public $servers;
	public $expire;
	public $key;
	static public $cacheServer;
	static public $persistent = true;
	static public $retry;
	private $moduleName;

	protected function __construct($yn_s4 = NULL)
	{
        if('cli' == SAPI)
        {
            self::$persistent = false;
        }
        else
        {
            self::$persistent = true;
        }
	}

	public function __set($key, $var)
	{
		$this->save($var, $key);
	}

	public function __get($key)
	{
		return $this->get($key);
	}

	public function __isset($key)
	{
		return $this->get($key);
	}

	public function __unset($key)
	{
		return $this->remove($key);
	}

	final static public function getInstance($name = 'default')
	{
        if (!@(self::$_instance[$name] instanceof self))
		{
            self::$_instance[$name] = new self();
            self::$_instance[$name]->init($name);
		}
		return self::$_instance[$name];
	}

	public function init($name)
	{
        $this->moduleName = $name;
        $configCache = Zero_Registry::get('config_cache');
        self::$servers = $configCache['memcache'][$name];
        self::$cacheServer[$this->moduleName] = new Memcache();
        foreach (self::$servers as $host)
		{
            $flag = self::$cacheServer[$this->moduleName]->addServer(key($host), current($host), self::$persistent, 1, 1, 1, true, array(self::$_instance[$name], 'failureCallback'));
		}

		$this->expire = $configCache[$name]['lifeTime'];
	}

	public function get($key, $group = NULL)
	{
        $this->key = $key;
		$data = @self::$cacheServer[$this->moduleName]->get($key);
		return $data;
	}

	public function save($var, $key = NULL, $group = NULL, $compress = 0, $expire = NULL)
	{
		if (null === $expire)
        {
            $expire = $this->expire;
        }

         if (null === $key)
         {
             $key = $this->key;
         }

         if($group)
		 {
             $groups = $this->get($group);
             if(!is_array($groups))
			 {
                 $groups = array();
			 }

			 if(in_array($key, $groups))
			 {
                 $groups[] = $key;
			 }

             $this->set($group, $groups);
		 }
		return $this->set($key, $var, $compress, $expire);
	}

	public function set($key, $var, $compress = 0, $expire = 0)
	{
		return self::$cacheServer[$this->moduleName]->set($key, $var, $compress ? MEMCACHE_COMPRESSED : NULL, $expire);
	}

	public function add($key, $var, $compress = 0, $expire = 0)
	{
		return self::$cacheServer[$this->moduleName]->add($key, $var, $compress ? MEMCACHE_COMPRESSED : NULL, $expire);
	}

	public function replace($key, $var, $compress = 0, $expire = 0)
	{
		return self::$cacheServer[$this->moduleName]->replace($key, $var, $compress ? MEMCACHE_COMPRESSED : NULL, $expire);
	}

	public function delete($key, $timeout = 0)
	{
		return self::$cacheServer[$this->moduleName]->delete($key, $timeout);
	}

	public function remove($key, $group = NULL, $timeout = 0)
	{
		return self::$cacheServer[$this->moduleName]->delete($key, $timeout);
	}

	public function deleteGroup($group, $timeout = 0)
	{
		$groups = $this->get($group);

		if(!empty($groups))
		{
			foreach ($groups as $key)
			{
                $this->delete($key, $timeout);
			}
		}

		$this->delete($group, $timeout);
	}

	public function clean($group = NULL, $timeout = 0)
	{
        $groups = $this->get($group);
        if(!empty($groups))
        {
            foreach ($groups as $key)
            {
                $this->delete($key, $timeout);
            }
        }
        $this->delete($group);
        $this->flush();
        return true;
	}

	public function getMulti(array $a, array &$b = NULL, $group = NULL)
	{
	}

	public function setMulti(array $a, $group = NULL, $expire = 0)
	{
	}

	public function deleteMulti(array $a, $group = NULL, $expire = 0)
	{
	}

	public function increment($key, $value = 1, $domain = 0, $expire = 0)
	{
		return self::$cacheServer[$this->moduleName]->increment($key, $value);
	}

	public function decrement($key, $value = 1, $domain = 0, $expire = 0)
	{
		return self::$cacheServer[$this->moduleName]->decrement($key, $value);
	}

	public function getExtendedStats()
	{
		return self::$cacheServer[$this->moduleName]->getExtendedStats();
	}

	public function getStats()
	{
		return self::$cacheServer[$this->moduleName]->getStats();
	}

	public function getVersion()
	{
		return self::$cacheServer[$this->moduleName]->getVersion();
	}

	public function flush()
	{
		self::$cacheServer[$this->moduleName]->flush();
	}

	public function close()
	{
		self::$cacheServer[$this->moduleName]->close();
	}

	public function failureCallback($host, $port, $domain, $errStr, $errNo)
	{
		$this->errorLog('SERVER|' . $host . ':' . $port . ' ERROR_NO|' . $errNo . ' ERROR_STR|' . $errStr . ' POST=' . var_export($_POST, true) . ('FILE=' . $_SERVER['SCRIPT_FILENAME']));
	}

	public function errorLog($log)
	{
		$conf = array('mode' => 384, 'timeFormat' => '%X %x');
        $Logger = Log::singleton('file', APP_PATH . '/data/logs/memcache.log', 'ident', $conf);
		$Logger->log($log);
	}

	final private function __clone()
	{
	}

	public function start($id, $group = NULL, $doNotTestCacheValidity = false)
	{
        $data = $this->get($id, $group, $doNotTestCacheValidity);
		if($data !== false)
		{
            echo $data;
            return true;
		}
		else
		{
            return false;
		}
	}

	public function end($id, $group = NULL)
	{
        $data = ob_get_end_clean_start();
        $this->save($data, $id, $group);
		echo $data;
	}
}

?>
