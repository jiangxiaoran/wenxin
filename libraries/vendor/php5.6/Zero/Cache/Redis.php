<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
class Zero_Cache_Redis implements Zero_Cache_Interface
{
	static public $_instance;
	static public $servers;
	public $expire;
	public $key;
	static public $cacheServer;
	static public $persistent = true;
	static public $retry;
	private $moduleName;

	protected function __construct($servers = null)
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

    final static public function getInstance($name='redis_data')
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
        if(!$configCache['redis'][$name])
        {
            throw new Zero_Exception_Protocol(sprintf(__('Redis Config Name: %s 未设置! see : /configs/cache.ini.php'), $name));
        }

        self::$servers = $configCache['redis'][$name];
        self::$cacheServer[$this->moduleName] = new Redis();

        foreach (self::$servers as $host)
        {

            if(self::$persistent)
            {
                self::$cacheServer[$this->moduleName]->connect(key($host), current($host));
            }
            else
            {
                self::$cacheServer[$this->moduleName]->pconnect(key($host), current($host));
            }

            self::$cacheServer[$this->moduleName]->auth($configCache[$name]['auth']);
            self::$cacheServer[$this->moduleName]->setOption(Redis::OPT_SERIALIZER, Redis::SERIALIZER_PHP);
            if(!isset($configCache[$name]['dbName']))
            {
                $this->select($configCache[$name]['dbName']);
            }
            else
            {
                $this->select(0);
            }
//            if(isset($configCache[$name]['serializer']))
//            {
//                if(Redis::SERIALIZER_PHP == $configCache[$name]['serializer'])
//                {
//                    self::$cacheServer[$this->moduleName]->setOption(Redis::OPT_SERIALIZER, Redis::SERIALIZER_PHP);
//                }
//                if(Redis::SERIALIZER_IGBINARY == $configCache[$name]['serializer'])
//                {
//                    if(!extension_loaded('igbinary'))
//                    {
//                        throw new Zero_Exception_Protocol(__('igbinary 扩展不存在'));
//                    }
//                    if(function_exists('igbinary_serialize'))
//                    {
//                        self::$cacheServer[$this->moduleName]->setOption(Redis::OPT_SERIALIZER, Redis::SERIALIZER_IGBINARY);
//                    }
//                }
//            }
            break;
        }
		$this->expire = $configCache[$name]['lifeTime'];
	}

    public function startTrans($pipe=false)
    {
        if($pipe)
        {
            $result = self::$cacheServer[$this->moduleName]->multi(Redis::PIPELINE);
        }
        else
        {
            $result = self::$cacheServer[$this->moduleName]->multi(Redis::MULTI);
        }

        return $result;
    }

	public function commit()
	{
		return self::$cacheServer[$this->moduleName]->exec();
	}

	public function rollback()
	{
		return self::$cacheServer[$this->moduleName]->discard();
	}

	public function watch($key)
	{
		return self::$cacheServer[$this->moduleName]->watch($key);
	}

	public function get($key, $group = NULL)
	{
		$this->key = $key;
		if(is_array($key))
        {
            $data = self::$cacheServer[$this->moduleName]->getMultiple($key);
            $data = array_combine($key, $data);
        }
        else
        {
            $data = self::$cacheServer[$this->moduleName]->get($key);
        }
        if(false !== $data)
		{
			foreach ($data as $key => $val)
			{
				if(false === $val)
				{
                    unset($data[$key]);
				}
			}
		}
		return $data;
	}

	public function exists($key)
	{
		return self::$cacheServer[$this->moduleName]->exists($key);
	}

    public function save($var, $key=null, $group=null, $compress=0, $expire=null)
    {
        if (null === $expire)
        {
            $expire = $this->expire;
        }

        if (null === $key)
        {
            $key = $this->key;
        }

        if ($group)
        {
            $group_key_row = $this->get($group);

            if (!is_array($group_key_row))
            {
                $group_key_row = array();
            }

            if (!in_array($key, $group_key_row))
            {
                $group_key_row[] = $key;
            }

            $this->set($group, $group_key_row, $compress, $expire);
        }
        
        return $this->set($key, $var, $compress, $expire);
    }

	public function set($key, $var, $compress = 0, $expire = NULL)
	{
		if(NULL === $expire)
        {
            return self::$cacheServer[$this->moduleName]->set($key, $var);
        }
		else
        {
            return self::$cacheServer[$this->moduleName]->setex($key, $expire, $var);
        }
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
		return self::$cacheServer[$this->moduleName]->delete($key);
	}

	public function remove($key, $group = NULL, $timeout = 0)
	{
		return self::$cacheServer[$this->moduleName]->delete($key, $timeout);
	}

	public function expire($key, $time, $flag=1)
	{
	    if($flag)
        {
            return self::$cacheServer[$this->moduleName]->expire($key, $time);
        }
		else
        {
            return self::$cacheServer[$this->moduleName]->expireAt($key, $time);
        }
	}

	public function deleteGroup($group, $timeout = 0)
	{
		$data = $this->get($group);
        if(!empty($data))
        {
            foreach ($data as $key)
            {
                $this->delete($key, $timeout);
            }
        }

		$this->delete($group, $timeout);
	}

	public function clean($group = NULL, $timeout = 0)
	{
        $data = $this->get($group);
        if(!empty($data))
        {
            foreach ($data as $key)
            {
                $this->delete($key);
            }
        }
        $this->delete($group);
		$this->flush();
		return true;
	}

	public function getMulti(array $xmKfN, array &$wJqMx = NULL, $group = NULL)
	{
	}

	public function setMulti(array $i6ce0, $group = NULL, $expire = 0)
	{
	}

	public function deleteMulti(array $xmKfN, $group = NULL, $time = 0)
	{
	}

	public function increment($key, $FNuAH = 1, $TQFme = 0, $expire = 0)
	{
		return self::$cacheServer[$this->moduleName]->incrBy($key, $FNuAH);
	}

	public function decrement($key, $FNuAH = 1, $TQFme = 0, $expire = 0)
	{
		return self::$cacheServer[$this->moduleName]->decrBy($key, $FNuAH);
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
		self::$cacheServer[$this->moduleName]->flushDB();
	}

	public function select($Vyeb6)
	{
		self::$cacheServer[$this->moduleName]->select($Vyeb6);
	}

	public function moveKey($key, $dnT2D)
	{
		self::$cacheServer[$this->moduleName]->move($key, $dnT2D);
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
		$Logger = Log::singleton('file', APP_PATH . '/data/logs/redis.log', 'ident', $conf);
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

	public function lPush($key, $FNuAH)
	{
		return self::$cacheServer[$this->moduleName]->lPush($key, $FNuAH);
	}

	public function rPush($key, $FNuAH)
	{
		return self::$cacheServer[$this->moduleName]->rPush($key, $FNuAH);
	}

	public function lPushx($key, $FNuAH)
	{
		return self::$cacheServer[$this->moduleName]->lPushx($key, $FNuAH);
	}

	public function rPushx($key, $FNuAH)
	{
		return self::$cacheServer[$this->moduleName]->rPushx($key, $FNuAH);
	}

	public function lPop($key)
	{
		return self::$cacheServer[$this->moduleName]->lPop($key);
	}

	public function rPop($key)
	{
		return self::$cacheServer[$this->moduleName]->rPop($key);
	}

	public function blPop($LoWjE, $smcjG, $eBV6g)
	{
		return self::$cacheServer[$this->moduleName]->blPop($LoWjE, $smcjG, $eBV6g);
	}

	public function brPop($LoWjE, $smcjG, $eBV6g)
	{
		return self::$cacheServer[$this->moduleName]->brPop($LoWjE, $smcjG, $eBV6g);
	}

	public function lSize($key)
	{
		return self::$cacheServer[$this->moduleName]->lSize($key);
	}

	public function lGet($key, $kDojR)
	{
		return self::$cacheServer[$this->moduleName]->lGet($key, $kDojR);
	}

	public function lSet($key, $kDojR, $FNuAH)
	{
		return self::$cacheServer[$this->moduleName]->lSet($key, $kDojR, $FNuAH);
	}

	public function lRange($key, $XWDsM, $u9SK2 = -1)
	{
		return self::$cacheServer[$this->moduleName]->lRange($key, $XWDsM, $u9SK2);
	}

	public function lTrim($key, $XWDsM, $u9SK2)
	{
		return self::$cacheServer[$this->moduleName]->lTrim($key, $XWDsM, $u9SK2);
	}

	public function lRem($key, $FNuAH, $Ze2FN)
	{
		return self::$cacheServer[$this->moduleName]->lRem($key, $FNuAH, $Ze2FN);
	}

	public function keys($zq_kk)
	{
		$BbtaZ = self::$cacheServer[$this->moduleName]->keys($zq_kk);
		return $BbtaZ;
	}

    public function hashGet($hash, $key=null)
    {
        if(is_null($key))
        {
            $data = self::$cacheServer[$this->moduleName]->hGetAll($hash);
        }
        else
        {
            if(is_array($key))
            {
                foreach($key as $k => $v)
                {
                    $key[$k] = (string) $v;
                }

                $data = self::$cacheServer[$this->moduleName]->hMget($hash, $key);
            }
            else
            {
                $key = (string)$key;
                $data = self::$cacheServer[$this->moduleName]->hGet($hash, $key);
            }
        }

        return $data;
    }

    public function hashSet($hash, $key, $value=false)
    {
        if(is_array($key))
        {
            $result = self::$cacheServer[$this->moduleName]->hMset($hash, $key);
        }
        else
        {
            $result = self::$cacheServer[$this->moduleName]->hSet($hash, $key, $value);
        }

        return $result;
    }

	public function hashDelete($aWfSq, $key)
	{
		return self::$cacheServer[$this->moduleName]->hDel($aWfSq, $key);
	}

	public function hashKeys($aWfSq)
	{
		$BbtaZ = self::$cacheServer[$this->moduleName]->hKeys($aWfSq);
		return $BbtaZ;
	}

	public function hashIncr($aWfSq, $key, $mg9fr = 1)
	{
		$BbtaZ = self::$cacheServer[$this->moduleName]->hIncrBy($aWfSq, $key, $mg9fr);
		return $BbtaZ;
	}

	public function hashLen($aWfSq)
	{
		$BbtaZ = self::$cacheServer[$this->moduleName]->hLen($aWfSq);
		return $BbtaZ;
	}

	public function sAdd($key, $lNMCP)
	{
		$BbtaZ = self::$cacheServer[$this->moduleName]->sAdd($key, $lNMCP);
		return $BbtaZ;
	}

	public function sCard($key)
	{
		return self::$cacheServer[$this->moduleName]->sCard($key);
	}

	public function sMembers($key)
	{
		return self::$cacheServer[$this->moduleName]->sMembers($key);
	}

	public function sPop($key)
	{
		return self::$cacheServer[$this->moduleName]->sPop($key);
	}

	public function sRandMember($key)
	{
		return self::$cacheServer[$this->moduleName]->sRandMember($key);
	}

	public function sRem($key, $lNMCP)
	{
		return self::$cacheServer[$this->moduleName]->sRem($key, $lNMCP);
	}

	public function sIsMember($key, $lNMCP)
	{
		return self::$cacheServer[$this->moduleName]->sIsMember($key, $lNMCP);
	}

	public function zsetsAdd($nkfAE, $lNMCP, $HdpSb)
	{
		$BbtaZ = self::$cacheServer[$this->moduleName]->zAdd($nkfAE, $HdpSb, $lNMCP);
		return $BbtaZ;
	}

	public function zsetsDel($nkfAE, $lNMCP)
	{
		$BbtaZ = self::$cacheServer[$this->moduleName]->zRem($nkfAE, $lNMCP);
		return $BbtaZ;
	}

	public function zsetCard($key)
	{
		return self::$cacheServer[$this->moduleName]->zCard($key);
	}

    public function zsetsAll($sets, $asc=true, $start=0, $end=-1)
    {
        if($asc)
        {
            $data = self::$cacheServer[$this->moduleName]->zRange($sets, $start, $end);
        }
        else
        {
            $data = self::$cacheServer[$this->moduleName]->zRevRange($sets, $start, $end);
        }

        return $data;
    }

    public function zsetsAllByScore($sets, $scoreMin, $scoreMax, $asc=true, $start=null, $limit=null)
    {
        $option = array();
        if($start!==null && $limit!==null)
        {
            $option = array(
                'limit' => array($start, $limit),
            );
        }

        if($asc)
        {
            if(empty($option))
            {
                $data = self::$cacheServer[$this->moduleName]->zRangeByScore($sets, $scoreMin, $scoreMax);
            }
            else
            {
                $data = self::$cacheServer[$this->moduleName]->zRangeByScore($sets, $scoreMin, $scoreMax, $option);
            }
        }
        else
        {
            if(empty($option))
            {
                $data = self::$cacheServer[$this->moduleName]->zRevRangeByScore($sets, $scoreMax, $scoreMin);
            }
            else
            {
                $data = self::$cacheServer[$this->moduleName]->zRevRangeByScore($sets, $scoreMax, $scoreMin, $option);
            }
        }

        return $data;
    }

	public function zsetsSize($key)
	{
		$BbtaZ = self::$cacheServer[$this->moduleName]->zSize($key);
		return $BbtaZ;
	}

	public function zsetsScore($key, $lNMCP)
	{
		$BbtaZ = self::$cacheServer[$this->moduleName]->zScore($key, $lNMCP);
		return $BbtaZ;
	}

	public function zsetsCount($key, $UwUCU, $A1o7a)
	{
		$BbtaZ = self::$cacheServer[$this->moduleName]->zCount($key, $UwUCU, $A1o7a);
		return $BbtaZ;
	}

    public function zsetsRank($sets, $member, $asc=true)
    {
        if($asc)
        {
            $result = self::$cacheServer[$this->moduleName]->zRank($sets, $member);
        }
        else
        {
            $result = self::$cacheServer[$this->moduleName]->zRevRank($sets, $member);
        }

        return $result;
    }

    public function zsetsRange($sets, $start, $end,$asc=true)
    {
        if($asc)
        {
            $result = self::$cacheServer[$this->moduleName]->zRange($sets, $start, $end);
        }
        else
        {
            $result = self::$cacheServer[$this->moduleName]->zRevRange($sets, $start, $end);
        }

        return $result;
    }

	public function zsetRem($nkfAE, $lNMCP)
	{
		return self::$cacheServer[$this->moduleName]->zRem($nkfAE, $lNMCP);
	}

	public function publish($key, $FNuAH)
	{
		return self::$cacheServer[$this->moduleName]->publish($key, $FNuAH);
	}

	public function subscribe($xmKfN, $WpJRD)
	{
		return self::$cacheServer[$this->moduleName]->subscribe($xmKfN, $WpJRD);
	}
}

?>
