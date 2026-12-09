# 部署注意点（来自线上只读探测 + 代码指纹）

更新：2026-10-21

## 双站

| 站点 | 目录 | 域名 | 库 |
|------|------|------|-----|
| 主站 | `/home/wwwroot/default` | www.wenxinkj.top | `wfwx` |
| 副站 | `/home/wwwroot/default2` | shop.wenxinkj.top | `wfwx2` |

- 同一套 ZeroPHP 产品线（4.5.43），**两套实例两套库**，不是「商城 vs 小程序」拆分。
- SSL：两站共用 `/etc/nginx/cert/wenxinkj.top.pem` + `.key`。
- 小程序源码（`uniapp/`）一般不在 wwwroot；接口域名绑哪站看小程序配置。

## 与本地仓库关系（代码-only 指纹）

- **default**：约 7586/7591 相同，仅约 5 个业务文件内容不同 → 很接近本地。
- **default2**：约 37 个业务 PHP/JS 与本地不同，线上另有 3 个仅线上文件 → **副站勿用本地整包覆盖**。
- 配置 / 图片 / 日志 / `wap/static` 构建物不一致 → **正常，部署时忽略**。
- 本地 `docs/` 为运维新建 → **不发布**。

## 禁止覆盖（线上）

- `shop/configs/config.ini.php`、`cache.ini.php`、`redis.ini.php`、`global.ini.php`、`version.ini.php` 等环境配置
- `shop/data/**`、`shop_admin/data/**`、`account/data/**`（含 upload、logs）

## 推荐发布方式

1. 改动清单里列出的文件 → 增量 `scp`/`rsync` 到目标站对应相对路径。
2. 覆盖同名文件前先在服务器 `cp` 备份（带日期后缀）。
3. 新功能尽量独立路径，减少碰已漂移的存量文件。
4. 磁盘紧张：不要在生产打包含 `data` 的大包；拉代码用 rsync 并 exclude data。

## 环境其它提醒（运维，非发版必做）

- 生产磁盘占用高；日志体积大；备份策略需单独落地。
- PHP 5.6.40 + Zend Guard Loader；已见入口为明文源码，少数文件仍可能编码，改前先 `head` 确认。
