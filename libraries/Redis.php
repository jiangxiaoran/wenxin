<?php

namespace Libraries;
class Redis
{
    //服务器连接地址
    private $host;

    //服务器连接端口号
    private $port;

    //连接超时时间
    private $timeout;

    //过期时间
    private $expire;

    //链接密码
    private $password;

    //默认使用第一个数据库 与缓存分开
    private $dbNum = 1;

    private static $instance = NULL;

    //REDIS对象
    private $redis = NULL;



    //构造器私有化:禁止从类外部实例化
    private function __construct(){
        $config = \Zero_Registry::get('redis_cfg');
        if( !$config ){
            $config = [
                'host' => '127.0.0.1',  //服务器连接地址。默认='127.0.0.1'
                'port' => '6379',  //端口号。默认='6379'
                'expire' => 3600,  // 默认全局过期时间，单位秒。不填默认3600
                'password' => 'foobared987',  // 连接密码，如果有设置密码的话
                'db' => 1,   //缓存库选择。默认0
                'timeout' => 10  // 连接超时时间（秒）。默认10
            ];
        }
        $this->host = $config['host'];
        $this->port = $config['port'];
        $this->expire = $config['expire'];
        $this->timeout = $config['timeout'];
        $this->password = $config['password'];
        $this->dbNum = $config['db'];
        $redis = new \Redis();
        $result = $redis->connect($this->host, $this->port,$this->timeout);
        if($result==false){
            throw new \Exception('redis connect fail');
        }
        if($this->password){
            $redis->auth($this->password); //密码验证
        }
        $redis->select($this->dbNum);
        $this->redis = &$redis;
    }

    //克隆方法私有化:禁止从外部克隆对象
    private function __clone(){}

    //唤醒方法私有化
    private function __wakeup(){}

    /**
     * 获取单例
     */
    public static function getInstance(){
        if(static::$instance === null){
            static::$instance = new self;
        }
        return static::$instance;
    }

    /**
     * 获取redis对象本身
     */
    public function getRedis(){
        return $this->redis;
    }

    /**
     * 储存值
     */
    public function set($key, $value){
        $this->redis->set($key,$value);
    }


    /**
     * 获取值
     */
    public function get($key){
        return $this->redis->get($key);
    }

    /**
     * 删除值
     */
    public function del($key){
        return $this->redis->del($key);
    }


    /**
     * 为一个key设定过期时间 单位为秒
     * @param $key
     * @param $expire
     */
    public function expire($key,$expire)
    {
        return $this->redis->expire($key,$expire);
    }

    /**
     * 为一个key设定过期时间 单位为时间戳
     * @param $key
     * @param $expire
     */
    public function expireAt($key,$expire)
    {
        return $this->redis->expireAt($key,$expire);
    }

    /**
     * 返回一个key还有多久过期，单位秒
     * @param unknown $key
     */
    public function ttl($key)
    {
        return $this->redis->ttl($key);
    }

    /**
     * 关闭服务器链接
     */
    public function close()
    {
        return $this->redis->close();
    }

    /*********************事务的相关方法************************/

    /**
     * 监控key,就是一个或多个key添加一个乐观锁
     * 在此期间如果key的值如果发生的改变，刚不能为key设定值
     * 可以重新取得Key的值。
     * @param unknown $key
     */
    public function watch($key)
    {
        return $this->redis->watch($key);
    }

    /**
     * 取消当前链接对所有key的watch
     *  EXEC 命令或 DISCARD 命令先被执行了的话，那么就不需要再执行 UNWATCH 了
     */
    public function unwatch()
    {
        return $this->redis->unwatch();
    }

    /**
     * 开启一个事务
     * 事务的调用有两种模式Redis::MULTI和Redis::PIPELINE，
     * 默认是Redis::MULTI模式，
     * Redis::PIPELINE管道模式速度更快，但没有任何保证原子性有可能造成数据的丢失
     */
    public function multi($type=\Redis::MULTI)
    {
        return $this->redis->multi($type);
    }

    /**
     * 执行一个事务
     * 收到 EXEC 命令后进入事务执行，事务中任意命令执行失败，其余的命令依然被执行
     */
    public function exec()
    {
        return $this->redis->exec();
    }

    /**
     * 回滚一个事务
     */
    public function discard()
    {
        return $this->redis->discard();
    }

}