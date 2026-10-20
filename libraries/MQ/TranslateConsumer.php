<?php
namespace amqp;
class TranslateConsumer extends RabbitMQ implements Consumer
{
    public $exchange = "translate";

    public $queue = "translate";

    public $route = "translate";
    /**
     * TranslateProducter constructor.
     */
    public function __construct($config)
    {
        parent::__construct($config);
    }
}