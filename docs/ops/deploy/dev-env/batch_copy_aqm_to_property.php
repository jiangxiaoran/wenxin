<?php
/**
 * 独立副本：安全猫等级商品 → 物业等级（默认 2 → 6）
 *
 *   C:\Users\zxr\tools\php-5.6.40\php.exe docs\ops\deploy\dev-env\batch_copy_aqm_to_property.php --dry-run --limit=5
 *   C:\Users\zxr\tools\php-5.6.40\php.exe docs\ops\deploy\dev-env\batch_copy_aqm_to_property.php --limit=20
 *   C:\Users\zxr\tools\php-5.6.40\php.exe docs\ops\deploy\dev-env\batch_copy_aqm_to_property.php --category=1546
 *   C:\Users\zxr\tools\php-5.6.40\php.exe docs\ops\deploy\dev-env\batch_copy_aqm_to_property.php --all
 */
$is_cli = preg_match('/cli/i', php_sapi_name()) ? true : false;
if (!$is_cli)
{
    fwrite(STDERR, "CLI only\n");
    exit(1);
}

$root = realpath(dirname(__FILE__) . '/../../../..');
if (!$root)
{
    fwrite(STDERR, "ROOT not found\n");
    exit(1);
}
chdir($root . '/shop');
require_once $root . '/shop/configs/config.ini.php';

// 本机 Redis 在 6379 且无密码；配置默认 6380+auth。仅 CLI 脚本内改 registry，不改配置文件。
$cc = Zero_Registry::get('config_cache');
if (is_array($cc))
{
    if (isset($cc['redis']) && is_array($cc['redis']))
    {
        foreach ($cc['redis'] as $rk => $rv)
        {
            $cc['redis'][$rk] = array(array('127.0.0.1' => '6379'));
        }
    }
    foreach ($cc as $ck => $cv)
    {
        if (is_array($cv) && array_key_exists('auth', $cv))
        {
            $cc[$ck]['auth'] = '';
        }
    }
    Zero_Registry::set('config_cache', $cc);
}
$redisCfg = Zero_Registry::get('redis_cfg');
if (is_array($redisCfg))
{
    $redisCfg['host'] = '127.0.0.1';
    $redisCfg['port'] = '6379';
    $redisCfg['password'] = '';
    Zero_Registry::set('redis_cfg', $redisCfg);
}

$opts = array(
    // 与线上一致：安全猫=6，天山物业=7；物业副本默认 6→7（也可用 --src-level=2 从黄金源复制）
    'src-level' => 6,
    'dst-level' => 7,
    'store-id' => 14,
    'proportion-id' => 16,
    'ratio' => 1.0,
    'on-sale-only' => 1,
    'dry-run' => false,
    'limit' => 0,
    'category' => 0,
    'all' => false,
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
    if (preg_match('/^--([^=]+)=(.*)$/', $arg, $m))
    {
        $k = $m[1];
        $v = $m[2];
        if ($k === 'ratio')
        {
            $opts['ratio'] = floatval($v);
        }
        elseif ($k === 'dry-run' || $k === 'all')
        {
            $opts[$k] = ($v === '1' || strtolower($v) === 'true');
        }
        elseif (isset($opts[$k]))
        {
            $opts[$k] = is_float($opts[$k]) ? floatval($v) : intval($v);
        }
    }
}

$srcLevel = intval($opts['src-level']);
$dstLevel = intval($opts['dst-level']);
$storeId = intval($opts['store-id']);
$proportionId = intval($opts['proportion-id']);
$ratio = floatval($opts['ratio']);
$limit = intval($opts['limit']);
$categoryId = intval($opts['category']);
$dryRun = (bool)$opts['dry-run'];
$onSaleOnly = intval($opts['on-sale-only']) === 1;
$all = (bool)$opts['all'];

if ($ratio <= 0)
{
    fwrite(STDERR, "--ratio must be > 0 (use 1 to keep cash price)\n");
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
    fwrite(STDERR, "Missing user_level_id={$dstLevel}. Run 013_property_level_and_channel_local.sql first.\n");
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
    fwrite(STDERR, "No channel bound to user_level_id={$dstLevel}. Run 013 SQL first.\n");
    exit(3);
}

echo "=== batch copy (independent clone) ===\n";
echo 'src_level=' . $srcLevel . ' channel=' . ($srcCh ? ($srcCh['channel_code'] . '/' . $srcCh['channel_name']) : '(none)') . "\n";
echo 'dst_level=' . $dstLevel . ' channel=' . $dstCh['channel_code'] . '/' . $dstCh['channel_name'] . "\n";
echo "store_id={$storeId} proportion_id={$proportionId} ratio={$ratio}\n";
echo 'mode=' . ($dryRun ? 'DRY-RUN' : 'WRITE') . " limit={$limit} category={$categoryId} on_sale_only=" . ($onSaleOnly ? '1' : '0') . "\n";

$Index = Product_IndexModel::getInstance();
$sql = 'SELECT product_id, product_name, category_id, access_user_level_id, product_state_id, product_unit_points, IFNULL(copy_product_id,0) AS copy_product_id'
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
$sql .= ' AND (IFNULL(copy_product_id,0)=0 OR copy_product_id=product_id)';
$sql .= ' ORDER BY product_id ASC';
if ($limit > 0)
{
    $sql .= ' LIMIT ' . $limit;
}

$rows = $Index->sql->getAll($sql);
$total = $rows ? count($rows) : 0;
echo "candidates={$total}\n";
if (!$rows)
{
    echo "nothing to do\n";
    exit(0);
}

$ok = 0;
$skip = 0;
$fail = 0;
foreach ($rows as $row)
{
    $pid = intval($row['product_id']);
    $name = $row['product_name'];
    $exist = $Index->findOne(array(
        'copy_product_id' => $pid,
        'access_user_level_id' => $dstLevel,
    ));
    if ($exist)
    {
        echo "[SKIP exists] src={$pid} dst={$exist['product_id']} {$name}\n";
        $skip++;
        continue;
    }
    if ($dryRun)
    {
        echo "[DRY] would copy src={$pid} cat={$row['category_id']} pts={$row['product_unit_points']} {$name}\n";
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
            echo "[FAIL] src={$pid} {$name}\n";
            $fail++;
        }
        else
        {
            $newRow = $Index->findOne(array(
                'copy_product_id' => $pid,
                'access_user_level_id' => $dstLevel,
            ));
            $newId = $newRow ? $newRow['product_id'] : '?';
            echo "[OK] src={$pid} -> dst={$newId} {$name}\n";
            $ok++;
        }
    }
    catch (Exception $e)
    {
        echo '[ERR] src=' . $pid . ' ' . $e->getMessage() . "\n";
        $fail++;
    }
}

echo "=== done ok={$ok} skip={$skip} fail={$fail} ===\n";
exit($fail > 0 ? 4 : 0);
