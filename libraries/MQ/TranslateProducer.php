<?php
namespace amqp;
class TranslateProducer extends RabbitMQ implements Producer
{
    public $exchange = "translate";

    public $queue = "translate";

    public $route = "translate";

    public function __construct($config)
    {
        parent::__construct($config);
    }

}


