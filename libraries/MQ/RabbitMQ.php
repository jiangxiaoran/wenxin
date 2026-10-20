<?php
namespace amqp;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;
/**
 * 消息队列中间件
 * RabbitMQ
 * Class RabbitMQ
 */
class RabbitMQ
{
    /**
     * 主机
     * @var string
     */
    private $host = "localhost";
    /**
     * 端口号
     * @var int
     */
    private $port = 5672;
    /**
     * 用户名
     * @var string
     */
    private $user = "admin";
    /**
     * 密码
     * @var string
     */
    private $password = "123456";
    /**
     * 虚拟主机
     * @var string
     */
    private $vhost = "/";
    /**
     * 连接超时时间
     * @var int
     */
    private $connectTimeout = 100;
    /**
     * 读写超时时间
     * @var int
     */
    private $readWriteTimeout = 100;
    /**
     * 连接实列
     * @var null
     */
    public $connection = null;
    /**
     * 频道
     * @var null
     */
    public $channel = null;
    /**
     * 交换机名称
     * @var null
     */
    public $exchange = "default";
    /**
     * 队列名称
     * @var string
     */
    public $queue = "default";
    /**
     * 路由名称
     * @var string
     */
    public $route = "default";
    /**
     * 交换机类型
     * @var string
     */
    public $type = "direct";

    public function __construct(array $config = [])
    {
        $this->host = $config["host"];
        $this->port = $config["port"];
        $this->user = $config["user"];
        $this->password = $config["password"];
        $this->connection = new AMQPStreamConnection(
            $this->host,
            $this->port,
            $this->user,
            $this->password,
            $this->vhost,
            false,
            'AMQPLAIN',
            null,
            'en_US',
            $this->connectTimeout, //Connection Timeout
            $this->readWriteTimeout // Read/Write Timeout
        );
        $this->channel = $this->connection->channel();
        echo "connection success";
    }

    /**
     * @return null
     */
    public function getConnection()
    {
        return $this->connection;
    }

    /**
     * @param null $connection
     */
    public function setConnection($connection)
    {
        $this->connection = $connection;
    }

    /**
     * @return null
     */
    public function getChannel()
    {
        return $this->channel;
    }

    /**
     * @param null $channel
     */
    public function setChannel($channel)
    {
        $this->channel = $channel;
    }


    /**
     * @return null
     */
    public function getExchange()
    {
        return $this->exchange;
    }

    /**
     * @param null $exchange
     */
    public function setExchange($exchange)
    {
        $this->exchange = $exchange;
    }

    /**
     * @return string
     */
    public function getQueue()
    {
        return $this->queue;
    }

    /**
     * @param string $queue
     */
    public function setQueue($queue)
    {
        $this->queue = $queue;
    }

    /**
     * @return string
     */
    public function getRoute()
    {
        return $this->route;
    }

    /**
     * @param string $route
     */
    public function setRoute($route)
    {
        $this->route = $route;
    }

    /**
     * @return string
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * @param string $type
     */
    public function setType($type)
    {
        $this->type = $type;
    }

    /**
     * 声明交换机
     * @return mixed
     */
    public function exchangeDeclare(){
        $this->channel->exchange_declare($this->exchange, $this->type, false, false, false);
    }

    /**
     * 声明队列
     */
    public function queueDeclare(){
        $this->channel->queue_declare($this->queue, false, true, false, false);
    }

    /**
     * 绑定队列
     * @return mixed
     */
    public function queueBind(){
         return $this->channel->queue_bind($this->queue, $this->exchange, $this->route, false, false);
    }

    /**
     * 消息推送
     * @param $msg
     * @return mixed
     */
    public function basicPublish($msg){
        $msg = new AMQPMessage($msg);
        $this->channel->basic_publish($msg, $this->exchange,$this->route);
        $this->channel->close();
        $this->connection->close();
    }

    /**
     * 消息推送
     * @param $callback
     * @return mixed
     */
    public function basicConsume($callback){
        $this->channel->basic_consume($this->queue, '', false, true, false, false, $callback);
        while ($this->channel->is_open()) {
            $this->channel->wait();
        }
    }

}
