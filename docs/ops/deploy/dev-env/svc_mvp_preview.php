<?php
/**
 * 本机上门服务 MVP 视觉预览（服务端渲染，免登录）
 * http://127.0.0.1:8080/docs/ops/deploy/dev-env/svc_mvp_preview.php
 */
error_reporting(E_ALL);
ini_set('display_errors', '1');

$root = realpath(dirname(__FILE__) . '/../../../..');
if (!$root || !is_file($root . '/shop/modules/service/lib/ServiceBootstrap.php')) {
    header('Content-Type: text/plain; charset=utf-8');
    echo "ROOT invalid\n";
    exit(1);
}

define('ROOT_PATH', $root);
chdir($root . '/shop');

// 不加载整站 config（会调 mkdir_r）；ServiceDb 只读 db.ini.php
require_once $root . '/shop/modules/service/lib/ServiceBootstrap.php';
ServiceBootstrap::load();

$err = '';
$items = array();
try {
    $rows = ServiceCatalogService::listItems(array('on_sale_only' => 1, 'limit' => 50));
    foreach ($rows as $r) {
        $items[] = ServiceCatalogService::formatItemPublic($r);
    }
} catch (Exception $e) {
    $err = $e->getMessage();
}

header('Content-Type: text/html; charset=utf-8');
?><!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>上门服务 MVP 预览</title>
  <style>
    body{margin:0;font-family:"Segoe UI","PingFang SC","Microsoft YaHei",sans-serif;background:linear-gradient(180deg,#efe8df,#f4f1ec 45%,#e7eee9);color:#1a1a1a;min-height:100vh}
    .wrap{max-width:720px;margin:0 auto;padding:28px 18px 60px}
    .brand{font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:#777}
    h1{font-size:28px;margin:8px 0}
    .sub{color:#666;margin-bottom:18px;line-height:1.5}
    .card{background:#fff;border-radius:14px;padding:18px;margin-bottom:14px;box-shadow:0 8px 24px rgba(40,30,20,.06);border:1px solid rgba(0,0,0,.04)}
    .name{font-size:18px;font-weight:600}
    .price{color:#c45c26;font-size:22px;margin-top:8px;font-weight:650}
    .desc{color:#666;margin-top:8px;line-height:1.55;font-size:14px}
    .meta{margin-top:10px;color:#999;font-size:12px}
    .ok{background:#f0faf3;color:#1b6b3a;padding:10px 12px;border-radius:10px;margin-bottom:14px;font-size:13px}
    .err{background:#fff1f0;color:#a61d24;padding:12px;border-radius:10px}
    a{color:#1a5fb4}
  </style>
</head>
<body>
<div class="wrap">
  <div class="brand">Wenxin Service MVP</div>
  <h1>上门服务</h1>
  <p class="sub">服务端渲染预览 · 数据来自 <code>svc_item</code> 上架商品</p>
  <?php if ($err !== '') { ?>
    <div class="err"><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></div>
  <?php } else { ?>
    <div class="ok">已加载 <?php echo count($items); ?> 个上架服务</div>
    <?php if (!$items) { ?>
      <div class="card">暂无上架服务。请到后台运营台创建。</div>
    <?php } ?>
    <?php foreach ($items as $it) { ?>
      <div class="card">
        <div class="name"><?php echo htmlspecialchars($it['service_name'], ENT_QUOTES, 'UTF-8'); ?></div>
        <div class="price">¥<?php echo htmlspecialchars($it['base_price_yuan'], ENT_QUOTES, 'UTF-8'); ?></div>
        <div class="desc"><?php echo htmlspecialchars($it['description'] ? $it['description'] : ($it['service_content'] ? $it['service_content'] : '专业上门服务'), ENT_QUOTES, 'UTF-8'); ?></div>
        <div class="meta">#<?php echo intval($it['id']); ?> · <?php echo htmlspecialchars($it['pricing_type'], ENT_QUOTES, 'UTF-8'); ?> · <?php echo htmlspecialchars($it['service_code'], ENT_QUOTES, 'UTF-8'); ?></div>
      </div>
    <?php } ?>
  <?php } ?>
  <p class="meta">
    <a href="/index.php?ctl=Service_Catalog&met=items&typ=json">items JSON</a>
    ·
    <a href="/administrator.php?ctl=Service_Manage&met=index&typ=e">后台运营台</a>
  </p>
</div>
</body>
</html>
