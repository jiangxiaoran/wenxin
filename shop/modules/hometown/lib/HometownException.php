<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 家乡模块业务异常：message 面向用户，errorCode 供前端分支判断。
 */
class HometownException extends Exception
{
    public $errorCode;

    public function __construct($message, $errorCode = 'HOMETOWN_ERROR', $httpStatus = 400)
    {
        parent::__construct(strval($message), intval($httpStatus));
        $this->errorCode = strval($errorCode);
    }
}
