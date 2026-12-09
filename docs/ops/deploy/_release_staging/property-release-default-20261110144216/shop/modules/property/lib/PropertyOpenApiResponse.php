<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 物业 Open API 契约响应（独立于 Zero 协议）
 * PHP 5.6 兼容
 */
class PropertyOpenApiResponse
{
    public static function output($httpStatus, $code, $message, $requestId, $data = null)
    {
        while (ob_get_level() > 0)
        {
            @ob_end_clean();
        }

        if (!headers_sent())
        {
            header('Content-Type: application/json; charset=utf-8');
            header('X-Request-Id: ' . $requestId);
            if (function_exists('http_response_code'))
            {
                http_response_code(intval($httpStatus));
            }
            else
            {
                header('HTTP/1.1 ' . intval($httpStatus));
            }
        }

        if ($data === null)
        {
            $data = new stdClass();
        }

        $payload = array(
            'code'       => $code,
            'message'    => $message,
            'request_id' => $requestId,
            'data'       => $data,
        );

        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }

    public static function success($requestId, $message, $data = null, $httpStatus = 200)
    {
        self::output($httpStatus, 'SUCCESS', $message, $requestId, $data);
    }

    public static function accepted($requestId, $message, $data = null)
    {
        self::output(202, 'ACCEPTED', $message, $requestId, $data);
    }

    public static function fail($httpStatus, $code, $message, $requestId, $data = null)
    {
        self::output($httpStatus, $code, $message, $requestId, $data);
    }
}
