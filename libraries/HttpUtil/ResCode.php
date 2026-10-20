<?php
class ResCode
{
    const SUCCESS = 200;//成功
    const FAILURE = 250;//失败
    const INVALID_TOKEN = 210;//token验证失败
    const INVALID_PARAMS = 220;//请求参数不正确
    const TIMEOUT = 230;//请求超时

    public static $messages = [
        200 => "请求成功",
        250 => "请求失败",
        210 => "token验证失败",
        220 => "请求参数不正确",
        230 => "请求超时"
    ];
    public static function getMessage($code){
        return self::$messages[$code];
    }
}