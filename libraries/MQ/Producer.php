<?php
namespace amqp;
/**
 * 生产者接口
 * Interface Producer
 */
interface Producer
{
    /**
     * 声明交换机
     * @return mixed
     */
    public function exchangeDeclare();

    /**
     * 声明队列
     * @return mixed
     */
    public function queueDeclare();

    /**
     * 推送消息
     * @return mixed
     */
    public function basicPublish($msg);

}