<?php

require_once __DIR__ . '/../../vendor/autoload.php';
$config = include_once __DIR__."/../config.php";

use amqp\TestProducer;

$msg = "hello world";
$testProducer = new TestProducer($config);
$testProducer->exchangeDeclare();
$testProducer->queueDeclare();
$testProducer->queueBind();
$testProducer->basicPublish($msg);