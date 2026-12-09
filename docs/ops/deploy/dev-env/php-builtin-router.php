<?php
/**
 * PHP 内置服务器路由（本地开发）
 * 用法：
 *   php -S 127.0.0.1:8080 -t <repo根> docs/ops/deploy/dev-env/php-builtin-router.php
 *
 * 将 /open-api/property/v1/* 转到 shop/open-api/property/v1/index.php
 */
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = $_SERVER['DOCUMENT_ROOT'] . $uri;

// 静态文件直接返回
if ($uri !== '/' && is_file($file)) {
    return false;
}

// 物业 Open API
if (strpos($uri, '/open-api/property/v1') === 0) {
    require $_SERVER['DOCUMENT_ROOT'] . '/shop/open-api/property/v1/index.php';
    return true;
}

// 常见入口
if ($uri === '/' || $uri === '') {
    require $_SERVER['DOCUMENT_ROOT'] . '/index.php';
    return true;
}

return false;
