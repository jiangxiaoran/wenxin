<?php
use Libraries\Redis;
//取餐码
class Store_Settled
{
    private $redis;

    public function __construct()
    {
        include LIB_PATH . "/Redis.php";
        //直接使用redis
        $this->redis = Redis::getInstance();
    }

    /**
     * 保存店铺信息
     * @access public
     * @params Int $userId 用户ID
     * @params Int $field 字段标记
     * @params Array $storeData 店铺信息
     * @return void
     */
    public function set($userId,$field,$data){
        if(!$userId){
            return false;
        };
        if(!$data || !is_array($data)){
            return false;
        }
        $key = $this->key($userId);
        $value = json_encode($data);
        $redis = $this->redis->getRedis();

        $result = $redis->hSet($key,$field, $value);
        if($result !== false){
            $this->redis->expire($key,strtotime("+1 year"));//保存1年的时间
        }
        return $result;
    }

    /**
     * 获取店铺信息
     * @access public
     * @params Int $userId 用户ID
     * @params Int $field 字段标记
     * @return Array $data 店铺信息
     */
    public function get($userId,$field){
        if(!$userId){
            return false;
        }
        $key = $this->key($userId);
        $redis = $this->redis->getRedis();
        $result = $redis->hGet($key,$field);
        $data = [];
        if( $result ){
            $data = [
                $field => json_decode($result,true)
            ];
        }
        return $data;
    }

    /**
     * 获取店铺信息
     * @access public
     * @params Int $userId 用户ID
     * @return Array $data 店铺信息
     */
    public function getAll($userId){
        if(!$userId){
            return false;
        }
        $key = $this->key($userId);
        $redis = $this->redis->getRedis();
        $result = $redis->hGetAll($key);
        $data = [];
        if( $result ){
            foreach ($result as $field => $value){
               if( $value ){
                   $row = json_decode($value,true);
                   if($row){
                       $data[$field] = $row;
                   }
               }
            }
        }
        return $data;
    }

    /**
     * 删除入驻信息
     * @access public
     * @params Int $userId 用户ID
     */
    public function del($userId){
        if(!$userId){
            return false;
        }
        $key = $this->key($userId);
        $redis = $this->redis->getRedis();
        $result = $redis->hDel($key);
        return $result;
    }

    /**
     * KEY
     * @access public
     * @params Int $userId 用户ID
     * @return String $key
     */
    public function key($userId){
        return sprintf('%s|%s', $userId,'settled');
    }
}