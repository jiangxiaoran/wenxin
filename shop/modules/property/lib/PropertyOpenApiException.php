<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

class PropertyOpenApiException extends Exception
{
    public $httpStatus;
    public $bizCode;
    public $data;

    public function __construct($httpStatus, $bizCode, $message, $data = null)
    {
        parent::__construct($message, 0);
        $this->httpStatus = intval($httpStatus);
        $this->bizCode = $bizCode;
        $this->data = $data;
    }
}
