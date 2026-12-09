# 改动清单：admin-login-points-zero-config

| 项 | 内容 |
|----|------|
| 功能 | 修复后台登录「保存数据失败!」：`points_login=0` 时 `getConfig` 误返 `false` → 写入 `points_log_points=''`，MySQL 8 拒绝 |
| 目标站点 | **mall-dev**；生产 `default` 若同为 MySQL 8 / STRICT 也需带 |
| 对应库 | 共享测站库 / `wfwx`（逻辑修复，可不改配置值） |
| 日期 | 2026-11-16 |

## 根因

`libraries/vendor/php5.6/Zero/Config.php`：

```php
$val = trim($config['config_value']) ? trim($config['config_value']) : $switch;
```

`account_base_config.points_login = '0'` 时，PHP 认为 `'0'` 为假，返回默认 `$switch=false`。登录 `LoginModel` 调用 `User_ResourceModel::points(..., false, LOGIN, ...)`，INSERT decimal 变成 `''` → `HY000 1366 Incorrect decimal value`。

## 改动文件表

| 路径 | 操作 | 标记 | 可覆盖 | 目标站 | 说明 |
|------|------|------|--------|--------|------|
| `libraries/vendor/php5.6/Zero/Config.php` | 修改 | `TOUCH_EXISTING` | 合并后是 | mall-dev → default | `getConfigValue`：用 `!== ''` 保留合法 `'0'` |
| `account/modules/pay/models/User/ResourceModel.php` | 修改 | `TOUCH_EXISTING` | 合并后是 | mall-dev → default | `points()`：空/false 当 0；积分为 0 直接 return，不写流水 |
| 本清单 | 新增 | `DO_NOT_DEPLOY` | — | — | |

## 部署勾选（mall-dev）

1. [x] 备份线上两文件（`.bak.loginfix.20261116104733`）
2. [x] 增量上传
3. [x] 清 Redis `points_login` / `points_reg` / `exp_login`；重启 php-fpm
4. [ ] 冒烟：`administrator.php` 登录成功，不再报「保存数据失败!」（待你确认）

## 回滚

恢复两文件备份即可。
