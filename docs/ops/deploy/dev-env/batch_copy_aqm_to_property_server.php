<?php
/**
 * 服务端批量复制：安全猫会员商品(等级6) → 天山物业会员独立副本(等级7)
 *
 * - 走 Product_BaseModel::copyProduct（与后台「分类商品批量复制」同源）
 * - ratio=1：现金价保持源价；SKU/积分价字段随源商品一并复制（含 item_unit_points / product_unit_points）
 * - 幂等：已有 copy_product_id=源 且 access_user_level_id=目标等级 → SKIP
 * - 本脚本**不**改 Redis/配置；使用站点 config.ini.php 原样连接
 *
 * 放置位置（推荐运维目录，勿长期放 web 可访问路径）：
 *   /opt/mall-ops/batch_copy_aqm_to_property_server.php
 * 或临时放到站点外目录，通过 --root 指向 /home/wwwroot/default
 *
 * 用法（在生产机）：
 *   php batch_copy_aqm_to_property_server.php --root=/home/wwwroot/default --dry-run --limit=5
 *   php batch_copy_aqm_to_property_server.php --root=/home/wwwroot/default --confirm-prod --limit=20
 *   php batch_copy_aqm_to_property_server.php --root=/home/wwwroot/default --confirm-prod --all
 *
 * 测站：
 *   php batch_copy_aqm_to_property_server.php --root=/home/wwwroot/mall-dev --limit=20
 */
$is_cli = preg_match('/cli/i', php_sapi_name()) ? true : false;
if (!$is_cli)
{
    fwrite(STDERR, "CLI only\n");
    exit(1);
}

$opts = array(
    'root' => '',
    'src-level' => 6,
    'dst-level' => 7,
    'store-id' => 14,
    'proportion-id' => 16,
    'ratio' => 1.0,
    'on-sale-only' => 1,
    'dry-run' => false,
    'limit' => 0,
    'category' => 0,
    'offset' => 0,
    'all' => false,
    'confirm-prod' => false,
    'log' => '',
);

foreach ($argv as $i => $arg)
{
    if ($i === 0)
    {
        continue;
    }
    if ($arg === '--dry-run')
    {
        $opts['dry-run'] = true;
        continue;
    }
    if ($arg === '--all')
    {
        $opts['all'] = true;
        continue;
    }
    if ($arg === '--confirm-prod')
    {
        $opts['confirm-prod'] = true;
        continue;
    }
    if (preg_match('/^--([^=]+)=(.*)$/', $arg, $m))
    {
        $k = $m[1];
        $v = $m[2];
        if ($k === 'ratio')
        {
            $opts['ratio'] = floatval($v);
        }
        elseif ($k === 'root' || $k === 'log')
        {
            $opts[$k] = $v;
        }
        elseif ($k === 'dry-run' || $k === 'all' || $k === 'confirm-prod')
        {
            $opts[$k] = ($v === '1' || strtolower($v) === 'true');
        }
        elseif (isset($opts[$k]))
        {
            $opts[$k] = is_float($opts[$k]) ? floatval($v) : intval($v);
        }
    }
}

$root = $opts['root'] !== '' ? realpath($opts['root']) : realpath(dirname(__FILE__) . '/../../../..');
if (!$root || !is_file($root . '/shop/configs/config.ini.php'))
{
    fwrite(STDERR, "Invalid --root (need shop/configs/config.ini.php): {$opts['root']}\n");
    exit(1);
}

// 生产目录硬门禁
$isProdPath = (strpos($root, '/home/wwwroot/default') !== false)
    && (strpos($root, 'mall-dev') === false)
    && (strpos($root, 'default2') === false);
if ($isProdPath && !$opts['dry-run'] && !$opts['confirm-prod'])
{
    fwrite(STDERR, "Production path detected. Add --confirm-prod for WRITE, or use --dry-run.\n");
    exit(2);
}
if ($isProdPath && (strpos($root, 'default2') !== false))
{
    fwrite(STDERR, "Refuse default2 / wfwx2. Use default only.\n");
    exit(2);
}

chdir($root . '/shop');
require_once $root . '/shop/configs/config.ini.php';

$srcLevel = intval($opts['src-level']);
$dstLevel = intval($opts['dst-level']);
$storeId = intval($opts['store-id']);
$proportionId = intval($opts['proportion-id']);
$ratio = floatval($opts['ratio']);
$limit = intval($opts['limit']);
$offset = max(0, intval($opts['offset']));
$categoryId = intval($opts['category']);
$dryRun = (bool)$opts['dry-run'];
$onSaleOnly = intval($opts['on-sale-only']) === 1;
$all = (bool)$opts['all'];

$logFh = null;
if ($opts['log'] !== '')
{
    $logFh = fopen($opts['log'], 'a');
}

function out_line($msg, $logFh = null)
{
    echo $msg . "\n";
    if ($logFh)
    {
        fwrite($logFh, $msg . "\n");
    }
}

if ($ratio <= 0)
{
    fwrite(STDERR, "--ratio must be > 0 (use 1 to keep cash price & points from source)\n");
    exit(2);
}
if (!$dryRun && $limit <= 0 && !$all && $categoryId <= 0)
{
    fwrite(STDERR, "Refuse full write without --limit / --category / --all\n");
    exit(2);
}

$dstLv = Base_UserLevelModel::getInstance()->getOne($dstLevel);
if (!$dstLv)
{
    fwrite(STDERR, "Missing user_level_id={$dstLevel}\n");
    exit(3);
}
$proportion = Distribution_ProportionModel::getInstance()->getOne($proportionId);
if (!$proportion)
{
    fwrite(STDERR, "Missing proportion_id={$proportionId}\n");
    exit(3);
}

$channels = Base_ExternalChannelModel::getInstance()->find(array('is_delete' => 0));
$srcCh = null;
$dstCh = null;
foreach ($channels as $ch)
{
    if (intval($ch['user_level_id']) === $srcLevel && !$srcCh)
    {
        $srcCh = $ch;
    }
    if (intval($ch['user_level_id']) === $dstLevel && !$dstCh)
    {
        $dstCh = $ch;
    }
}
if (!$dstCh)
{
    fwrite(STDERR, "No channel bound to user_level_id={$dstLevel}\n");
    exit(3);
}

out_line('=== batch copy AQM(level ' . $srcLevel . ') -> Property(level ' . $dstLevel . ') ===', $logFh);
out_line('root=' . $root . ($isProdPath ? ' [PRODUCTION]' : ''), $logFh);
out_line('src_channel=' . ($srcCh ? ($srcCh['channel_code'] . '/' . $srcCh['channel_name']) : '(none)'), $logFh);
out_line('dst_channel=' . $dstCh['channel_code'] . '/' . $dstCh['channel_name'], $logFh);
out_line("store_id={$storeId} proportion_id={$proportionId} ratio={$ratio}", $logFh);
out_line('mode=' . ($dryRun ? 'DRY-RUN' : 'WRITE') . " limit={$limit} offset={$offset} category={$categoryId} on_sale_only=" . ($onSaleOnly ? '1' : '0'), $logFh);
out_line('note: points (product_unit_points / item_unit_points) copied from source via copyProduct', $logFh);

$Index = Product_IndexModel::getInstance();
$sql = 'SELECT product_id, product_name, category_id, access_user_level_id, product_state_id,'
    . ' product_unit_points, product_unit_price, IFNULL(copy_product_id,0) AS copy_product_id'
    . ' FROM ' . $Index->_tableName
    . ' WHERE store_id=' . $storeId
    . " AND FIND_IN_SET('{$srcLevel}', access_user_level_id)";
if ($onSaleOnly)
{
    $sql .= ' AND product_state_id=1001';
}
if ($categoryId > 0)
{
    $sql .= ' AND category_id=' . $categoryId;
}
// 只要「源」：非副本，或 copy 指向自身
$sql .= ' AND (IFNULL(copy_product_id,0)=0 OR copy_product_id=product_id)';
$sql .= ' ORDER BY product_id ASC';
if ($limit > 0)
{
    $sql .= ' LIMIT ' . intval($offset) . ',' . $limit;
}
elseif ($offset > 0)
{
    // 全量时也允许 offset 续跑（无 limit 时 MySQL 需巨大 limit）
    $sql .= ' LIMIT ' . intval($offset) . ',1000000';
}

$rows = $Index->sql->getAll($sql);
$total = $rows ? count($rows) : 0;
out_line("candidates={$total}", $logFh);
if (!$rows)
{
    out_line('nothing to do', $logFh);
    exit(0);
}

$ok = 0;
$skip = 0;
$fail = 0;
$t0 = microtime(true);
foreach ($rows as $row)
{
    $pid = intval($row['product_id']);
    $name = $row['product_name'];
    $srcPts = isset($row['product_unit_points']) ? $row['product_unit_points'] : '';
    $srcPrice = isset($row['product_unit_price']) ? $row['product_unit_price'] : '';

    $exist = $Index->findOne(array(
        'copy_product_id' => $pid,
        'access_user_level_id' => $dstLevel,
    ));
    if ($exist)
    {
        out_line("[SKIP exists] src={$pid} dst={$exist['product_id']} pts={$srcPts} {$name}", $logFh);
        $skip++;
        continue;
    }
    if ($dryRun)
    {
        out_line("[DRY] src={$pid} cat={$row['category_id']} price={$srcPrice} pts={$srcPts} {$name}", $logFh);
        $ok++;
        continue;
    }
    try
    {
        $flag = Product_BaseModel::getInstance()->copyProduct(
            $storeId,
            $pid,
            $name,
            $proportionId,
            $dstLevel,
            $ratio
        );
        if ($flag === false)
        {
            out_line("[FAIL] src={$pid} {$name}", $logFh);
            $fail++;
        }
        else
        {
            $newRow = $Index->findOne(array(
                'copy_product_id' => $pid,
                'access_user_level_id' => $dstLevel,
            ));
            $newId = $newRow ? $newRow['product_id'] : '?';
            $dstPts = $newRow && isset($newRow['product_unit_points']) ? $newRow['product_unit_points'] : '?';
            out_line("[OK] src={$pid} -> dst={$newId} src_pts={$srcPts} dst_pts={$dstPts} {$name}", $logFh);
            $ok++;
        }
    }
    catch (Exception $e)
    {
        out_line('[ERR] src=' . $pid . ' ' . $e->getMessage(), $logFh);
        $fail++;
    }
}

$sec = round(microtime(true) - $t0, 2);
out_line("=== done ok={$ok} skip={$skip} fail={$fail} sec={$sec} ===", $logFh);
if ($logFh)
{
    fclose($logFh);
}
exit($fail > 0 ? 4 : 0);
