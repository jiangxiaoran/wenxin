<?php
define('DEBUG', true);
$root = realpath(dirname(__FILE__) . '/../../../..');
chdir($root . '/shop');
require $root . '/shop/configs/config.ini.php';
echo 'ROOT=' . ROOT_PATH . PHP_EOL;
echo 'SAPI=' . SAPI . PHP_EOL;
$lv = Base_UserLevelModel::getInstance()->getOne(6);
echo 'level6=';
var_export($lv);
echo PHP_EOL;
$ch = Base_ExternalChannelModel::getInstance()->getOne(1003);
echo 'ch1003=';
var_export($ch);
echo PHP_EOL;
$Index = Product_IndexModel::getInstance();
echo 'table=' . $Index->_tableName . PHP_EOL;
$rows = $Index->sql->getAll(
    "SELECT product_id, product_name FROM {$Index->_tableName} WHERE store_id=14 AND FIND_IN_SET('2', access_user_level_id) AND product_state_id=1001 LIMIT 3"
);
echo 'sample=';
var_export($rows);
echo PHP_EOL;
