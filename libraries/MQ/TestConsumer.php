<?php
namespace amqp;
class TestConsumer extends RabbitMQ implements Consumer
{
    public $exchange = "test";

    public $queue = "test";

    public $route = "test";
    
    public function __construct($config)
    {
        parent::__construct($config);
    }
}