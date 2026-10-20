<?php
namespace amqp;
class TestProducer extends RabbitMQ implements Producer
{
    public $exchange = "test";

    public $queue = "test";

    public $route = "test";

    public function __construct($config)
    {
        parent::__construct($config);
    }

}


