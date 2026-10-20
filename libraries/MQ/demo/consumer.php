<?php

require_once __DIR__ . '/../../vendor/autoload.php';
use amqp\TestConsumer;

$config = include_once __DIR__."/../config.php";
$testConsumer = new TestConsumer($config);
$testConsumer->exchangeDeclare();
$testConsumer->queueDeclare();
$testConsumer->queueBind();
$testConsumer->basicConsume(function ($msg){
    echo ' [x] ', $msg->delivery_info['routing_key'], ':', $msg->body, "\n";
});