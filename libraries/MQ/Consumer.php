<?php
namespace amqp;
/**
 * Interface Consumer
 * 消费者接口
 */
interface Consumer
{
    /**
     * 声明交换机
     * @return mixed
     */
    public function exchangeDeclare();

    /**
     * 绑定队列
     * @return mixed
     */
    public function queueBind();

    /**
     * 消费消息
     * @param $callback
     * @return mixed
     */
    public function basicConsume($callback);
}