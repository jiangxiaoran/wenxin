<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

class ServiceException extends Exception
{
    public $errorCode;

    public function __construct($message, $errorCode = 'SERVICE_ERROR', $httpStatus = 400)
    {
        parent::__construct($message, intval($httpStatus));
        $this->errorCode = strval($errorCode);
    }
}
