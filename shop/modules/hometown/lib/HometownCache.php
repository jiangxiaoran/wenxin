<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 家乡模块 Redis 缓存（可降级）：
 *  - Redis 扩展或服务不可用时所有方法静默返回 miss，业务照常走库；
 *  - 失效采用「全局版本号」：后台任意保存 → bump()，所有页面缓存 key 自动换代，无需逐个删除。
 *  - 键前缀 hx:，与商城其他缓存隔离。
 */
class HometownCache
{
    const PREFIX = 'hx:';

    /** @var Redis|null|false  false=已尝试且不可用 */
    private static $redis = null;
    private static $version = null;

    public static function redis()
    {
        if (self::$redis !== null)
        {
            return self::$redis ? self::$redis : null;
        }
        self::$redis = false;
        if (!class_exists('Redis'))
        {
            return null;
        }
        $file = ROOT_PATH . '/shop/configs/redis.ini.php';
        if (!is_file($file))
        {
            return null;
        }
        $cfg = include $file;
        $c = isset($cfg['redis_cfg']) ? $cfg['redis_cfg'] : array();
        try
        {
            $r = new Redis();
            $host = isset($c['host']) ? $c['host'] : '127.0.0.1';
            $port = isset($c['port']) ? intval($c['port']) : 6379;
            if (!@$r->connect($host, $port, 1.5))
            {
                return null;
            }
            if (!empty($c['password']) && !$r->auth($c['password']))
            {
                return null;
            }
            if (isset($c['db']))
            {
                $r->select(intval($c['db']));
            }
            self::$redis = $r;
            return $r;
        }
        catch (Exception $e)
        {
            return null;
        }
    }

    public static function version()
    {
        if (self::$version !== null)
        {
            return self::$version;
        }
        self::$version = '0';
        $r = self::redis();
        if ($r)
        {
            try
            {
                $v = $r->get(self::PREFIX . 'ver');
                self::$version = ($v === false || $v === null) ? '0' : strval($v);
            }
            catch (Exception $e)
            {
            }
        }
        return self::$version;
    }

    /** 后台保存后调用：让所有页面缓存失效 */
    public static function bump()
    {
        $r = self::redis();
        if (!$r)
        {
            return;
        }
        try
        {
            self::$version = strval($r->incr(self::PREFIX . 'ver'));
        }
        catch (Exception $e)
        {
        }
    }

    private static function key($key)
    {
        return self::PREFIX . 'v' . self::version() . ':' . $key;
    }

    /** 不随内容版本失效的键值（如微信 access_token），JSON 存取 */
    public static function kvGet($key)
    {
        $r = self::redis();
        if (!$r)
        {
            return null;
        }
        try
        {
            $v = $r->get(self::PREFIX . 'kv:' . $key);
            return $v === false || $v === null ? null : json_decode($v, true);
        }
        catch (Exception $e)
        {
            return null;
        }
    }

    public static function kvSet($key, $data, $ttl)
    {
        $r = self::redis();
        if (!$r)
        {
            return;
        }
        try
        {
            $r->setex(self::PREFIX . 'kv:' . $key, max(1, intval($ttl)), json_encode($data, JSON_UNESCAPED_UNICODE));
        }
        catch (Exception $e)
        {
        }
    }

    public static function getJson($key)
    {
        $r = self::redis();
        if (!$r)
        {
            return null;
        }
        try
        {
            $raw = $r->get(self::key($key));
            if ($raw === false || $raw === null)
            {
                return null;
            }
            $data = json_decode($raw, true);
            return is_array($data) ? $data : null;
        }
        catch (Exception $e)
        {
            return null;
        }
    }

    public static function setJson($key, $data, $ttl)
    {
        $r = self::redis();
        if (!$r)
        {
            return;
        }
        try
        {
            $r->setex(self::key($key), max(1, intval($ttl)), json_encode($data, JSON_UNESCAPED_UNICODE));
        }
        catch (Exception $e)
        {
        }
    }

    /**
     * 浏览量计数：Redis 累加，每满 $flushEvery 次返回待回写的增量，否则返回 0。
     * Redis 不可用时返回 1（调用方直接 +1 落库）。
     */
    public static function hitCounter($type, $id, $flushEvery = 10)
    {
        $r = self::redis();
        if (!$r)
        {
            return 1;
        }
        try
        {
            $k = self::PREFIX . 'pv:' . $type . ':' . intval($id);
            $n = intval($r->incr($k));
            if ($n >= $flushEvery)
            {
                $r->decrBy($k, $n);
                return $n;
            }
            return 0;
        }
        catch (Exception $e)
        {
            return 1;
        }
    }

    /** 简单限频：$window 秒内最多 $max 次，超过返回 false */
    public static function rateLimit($bucket, $max, $window)
    {
        $r = self::redis();
        if (!$r)
        {
            return true;
        }
        try
        {
            $k = self::PREFIX . 'rl:' . $bucket;
            $n = intval($r->incr($k));
            if ($n === 1)
            {
                $r->expire($k, intval($window));
            }
            return $n <= intval($max);
        }
        catch (Exception $e)
        {
            return true;
        }
    }

    /** 配额计数：只读当前值（不累加），配合 quotaAdd 实现「成功后才计数」 */
    public static function quotaUsed($bucket)
    {
        $r = self::redis();
        if (!$r)
        {
            return 0;
        }
        try
        {
            return intval($r->get(self::PREFIX . 'q:' . $bucket));
        }
        catch (Exception $e)
        {
            return 0;
        }
    }

    public static function quotaAdd($bucket, $window)
    {
        $r = self::redis();
        if (!$r)
        {
            return;
        }
        try
        {
            $k = self::PREFIX . 'q:' . $bucket;
            if (intval($r->incr($k)) === 1)
            {
                $r->expire($k, intval($window));
            }
        }
        catch (Exception $e)
        {
        }
    }
}
