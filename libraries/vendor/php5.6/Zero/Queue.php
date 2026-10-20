<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
//系统预留类
class Zero_Queue
{
    static public $keyPre = '_msg_|';
    static public $type = 'file';
    static private $fileQueueInstances = array();

    static public function getKey($key)
    {
        if(array_key_exists($key, self::$fileQueueInstances) && 'msg-queue' == self::$type)
        {
            self::$keyPre = Zero_Registry::get('queue_key_prefix');
            $key = self::$keyPre . $key;
            $dir = DATA_PATH . DS . 'file-queue';
            $queue_key = new \Zero\Queue\File(array('role' => 'customer', 'queueNamespace' => 'demo', 'queueDir' => $dir, 'queueFileName' => $key));
            self::$fileQueueInstances[$key] = $queue_key;
            self::$type = 'file';
        }
        return $key;
    }

    static public function send($key, $data)
    {
        return;
    }

    static public function receive($key)
    {
        return;
    }

    static public function all($key)
    {
        return;
    }

    static public function remove($key)
    {
        return;
    }

    static public function msgStat($key)
    {
        return;
    }

    static public function msgStatQueueNum($key)
    {
        return;
    }

    private function __construct()
    {
    }
}


?>
