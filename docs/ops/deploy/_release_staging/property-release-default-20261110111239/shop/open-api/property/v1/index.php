<?php
/**
 * 物业 Open API 入口（契约路径 /open-api/property/v1/*）
 * 独立模块：业务实现位于 shop/modules/property，不深度耦合存量控制器。
 *
 * Nginx 示例见 docs/ops/deploy/nginx/open-api-property.conf.example
 */
error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
define('DIST', 'src');
define('DS', DIRECTORY_SEPARATOR);

$rawBody = file_get_contents('php://input');
if ($rawBody === false)
{
    $rawBody = '';
}

// 解析路径：兼容直接访问本脚本或经 rewrite
$uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';
$path = parse_url($uri, PHP_URL_PATH);
$path = $path ? $path : '';

// 去掉站点子目录前缀（若有）
$marker = '/open-api/property/v1';
$pos = strpos($path, $marker);
if ($pos !== false)
{
    $apiPath = substr($path, $pos);
}
else
{
    // 直连 index.php?path=/members/sync
    $apiPath = $marker . (isset($_GET['path']) ? $_GET['path'] : '');
}

$requestPathForSign = $apiPath;
// 签名用路径不含 query
if (($qpos = strpos($requestPathForSign, '?')) !== false)
{
    $requestPathForSign = substr($requestPathForSign, 0, $qpos);
}

$method = isset($_SERVER['REQUEST_METHOD']) ? strtoupper($_SERVER['REQUEST_METHOD']) : 'GET';
$started = microtime(true);

// 仅加载配置与自动加载，避免 Zero_App::start 覆盖响应协议
$_REQUEST['ctl'] = 'Index';
$_REQUEST['met'] = 'index';
$_REQUEST['typ'] = 'json';

// 本文件位于 shop/open-api/property/v1/，配置由 config.ini.php 自行计算 ROOT_PATH
require_once dirname(__FILE__) . '/../../../configs/config.ini.php';

$propertyBase = ROOT_PATH . '/shop/modules/property';
require_once $propertyBase . '/lib/PropertyOpenApiConstants.php';
require_once $propertyBase . '/lib/PropertyOpenApiException.php';
require_once $propertyBase . '/lib/PropertyOpenApiResponse.php';
require_once $propertyBase . '/lib/PropertyDb.php';
require_once $propertyBase . '/services/PropertyHmacAuthService.php';
require_once $propertyBase . '/services/PropertyApiLogService.php';
require_once $propertyBase . '/services/PropertyCommunityService.php';
require_once $propertyBase . '/services/PropertyMemberService.php';
require_once $propertyBase . '/services/PropertyPointsRuleService.php';
require_once $propertyBase . '/services/PropertyPaymentEventService.php';
require_once $propertyBase . '/services/PropertyRefundCalcService.php';
require_once $propertyBase . '/services/PropertyRefundCheckService.php';

$requestId = '';
$client = null;
$httpStatus = 500;
$bizCode = 'INTERNAL_ERROR';
$message = 'error';
$eventId = null;
$orderId = null;

try
{
    $headers = function_exists('getallheaders') ? getallheaders() : array();
    if (!$headers)
    {
        $headers = array();
    }
    $requestId = '';
    foreach ($headers as $k => $v)
    {
        if (strtolower($k) === 'x-request-id')
        {
            $requestId = is_array($v) ? $v[0] : $v;
        }
    }
    if ($requestId === '' && isset($_SERVER['HTTP_X_REQUEST_ID']))
    {
        $requestId = $_SERVER['HTTP_X_REQUEST_ID'];
    }
    if ($requestId === '')
    {
        $requestId = 'req_' . date('YmdHis') . '_' . mt_rand(1000, 9999);
    }

    // 健康检查免鉴权
    $relEarly = substr($apiPath, strlen($marker));
    $relEarly = '/' . trim($relEarly, '/');
    if ($method === 'GET' && ($relEarly === '/' || $relEarly === '/health' || $relEarly === ''))
    {
        PropertyOpenApiResponse::success($requestId, 'property open-api up', array('version' => 'v1'));
    }

    $client = PropertyHmacAuthService::authenticate($method, $requestPathForSign, $rawBody, $headers);

    $body = array();
    if ($rawBody !== '')
    {
        $body = json_decode($rawBody, true);
        if (!is_array($body))
        {
            throw new PropertyOpenApiException(400, 'INVALID_ARGUMENT', 'JSON 无效');
        }
    }

    // 路由
    $rel = substr($apiPath, strlen($marker));
    $rel = '/' . trim($rel, '/');

    if ($method === 'POST' && $rel === '/communities/sync')
    {
        $data = PropertyCommunityService::sync($client, $body);
        $httpStatus = 200;
        $bizCode = 'SUCCESS';
        $message = '已接收小区信息';
        PropertyOpenApiResponse::output($httpStatus, $bizCode, $message, $requestId, $data);
    }
    elseif ($method === 'POST' && $rel === '/members/sync')
    {
        $data = PropertyMemberService::sync($client, $body);
        $httpStatus = 200;
        $bizCode = 'SUCCESS';
        $message = '会员同步请求已处理';
        PropertyOpenApiResponse::output($httpStatus, $bizCode, $message, $requestId, $data);
    }
    elseif ($method === 'POST' && $rel === '/payments/events')
    {
        $eventId = isset($body['event_id']) ? $body['event_id'] : null;
        $orderId = isset($body['payment']['property_order_id']) ? $body['payment']['property_order_id'] : null;
        $result = PropertyPaymentEventService::submit($client, $body, $rawBody);
        $httpStatus = $result['_http'];
        $bizCode = $result['_code'];
        $message = $result['_message'];
        PropertyOpenApiResponse::output($httpStatus, $bizCode, $message, $requestId, $result['data']);
    }
    elseif ($method === 'POST' && $rel === '/refunds/check')
    {
        $orderId = isset($body['property_order_id']) ? $body['property_order_id'] : null;
        $result = PropertyRefundCheckService::check($client, $body);
        $httpStatus = $result['_http'];
        $bizCode = $result['_code'];
        $message = $result['_message'];
        PropertyOpenApiResponse::output($httpStatus, $bizCode, $message, $requestId, $result['data']);
    }
    elseif ($method === 'GET' && preg_match('#^/events/([^/]+)$#', $rel, $m))
    {
        $eventId = urldecode($m[1]);
        $result = PropertyPaymentEventService::getByEventId($client, $eventId);
        $httpStatus = $result['_http'];
        $bizCode = $result['_code'];
        $message = $result['_message'];
        PropertyOpenApiResponse::output($httpStatus, $bizCode, $message, $requestId, $result['data']);
    }
    elseif ($method === 'GET' && preg_match('#^/members/([^/]+)/link-status$#', $rel, $m))
    {
        $pmid = urldecode($m[1]);
        $tenant = isset($_GET['property_tenant_id']) ? $_GET['property_tenant_id'] : $client['property_tenant_id'];
        $data = PropertyMemberService::linkStatus($client, $pmid, $tenant);
        $httpStatus = 200;
        $bizCode = 'SUCCESS';
        $message = 'ok';
        PropertyOpenApiResponse::output($httpStatus, $bizCode, $message, $requestId, $data);
    }
    elseif ($method === 'GET' && ($rel === '/' || $rel === '/health'))
    {
        PropertyOpenApiResponse::success($requestId, 'property open-api up', array('version' => 'v1'));
    }
    else
    {
        throw new PropertyOpenApiException(404, 'NOT_FOUND', '接口不存在');
    }
}
catch (PropertyOpenApiException $e)
{
    $httpStatus = $e->httpStatus;
    $bizCode = $e->bizCode;
    $message = $e->getMessage();
    $rid = $requestId !== '' ? $requestId : 'req_unknown';
    PropertyApiLogService::write(array(
        'request_id'        => $rid,
        'client_id'         => $client ? $client['client_id'] : '',
        'channel_id'        => $client ? intval($client['channel_id']) : 0,
        'api_path'          => isset($requestPathForSign) ? $requestPathForSign : '',
        'http_method'       => $method,
        'http_status'       => $httpStatus,
        'biz_code'          => $bizCode,
        'cost_ms'           => intval((microtime(true) - $started) * 1000),
        'event_id'          => $eventId,
        'property_order_id' => $orderId,
        'request_hash'      => hash('sha256', $rawBody),
        'error_message'     => $message,
    ));
    PropertyOpenApiResponse::fail($httpStatus, $bizCode, $message, $rid, $e->data);
}
catch (Exception $e)
{
    $rid = $requestId !== '' ? $requestId : 'req_unknown';
    PropertyApiLogService::write(array(
        'request_id'  => $rid,
        'client_id'   => $client ? $client['client_id'] : '',
        'channel_id'  => $client ? intval($client['channel_id']) : 0,
        'api_path'    => isset($requestPathForSign) ? $requestPathForSign : '',
        'http_method' => $method,
        'http_status' => 500,
        'biz_code'    => 'INTERNAL_ERROR',
        'cost_ms'     => intval((microtime(true) - $started) * 1000),
        'request_hash'=> hash('sha256', $rawBody),
        'error_message' => 'internal',
    ));
    PropertyOpenApiResponse::fail(500, 'INTERNAL_ERROR', '服务内部错误', $rid);
}
