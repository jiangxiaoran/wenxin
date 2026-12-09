# 事故记录：本地 `backup0519` 部分删除（2026-11-24）

## 结论先说

**没有完整的「已删除文件逐条清单」。**  
删除用的是 `Remove-Item -Recurse -Force`，未写删除日志、不进回收站。  
下面是根据**删除前顶层列表**与**中止后残留**对照还原的记录。

## 涉及路径

- 误删目标：`H:\wenxin\backup0519`
- 删除前体积：约 **44.10 GB**
- 中止后残留：约 **39.76 GB**（约损失 **4.3 GB+**）
- 删除进程已强制停止，未再继续删

## 删除前顶层（有记录）

目录：`.svn`、`account`、`css`、`fonts`、`images`、`libraries`、`shop`、`shop_admin`、`thumb`、`wap`、`xcxfile`  

根文件：`.htaccess`、`404.html`、`66/77/88/996.txt`、`account.php`、`administrator.php`、`dump.rdb`、`error.php`、`favicon.ico`、`image.php`、`index.php`、`LICENSE.md`、`lock.txt`、两个 `MP_verify_*.txt`、`README.md`、`robots.txt`、`seller.php`、`settlement.txt`、`sitemap.xml`、`sitemap_index.xml`、`sw.js`、`update_browser.html`

## 确认已丢失的顶层（对照后）

| 项 | 状态 |
|---|---|
| `.svn` | **已删**（整目录） |
| `account` | **已删**（整目录） |
| `css` | **已删**（整目录） |
| `fonts` | **已删**（整目录） |
| `images` | **已删**（整目录） |
| `libraries` | **已删**（整目录） |

以上目录内部的**具体文件名没有清单**（删除过程未枚举）。

## 中止后仍在的顶层（2026-11-24 复核）

| 项 | 约体积 |
|---|---|
| `shop` | 35.70 GB |
| `shop_admin` | 0.18 GB |
| `thumb` | 3.84 GB |
| `wap` | 0.03 GB |
| `xcxfile` | 0.01 GB |
| 根部 php/html/txt 等 | 仍在 |
| **合计** | **39.76 GB** |

说明：`shop` 下大头为 `shop/data`（删除前量过 upload≈36.39 GB）；因递归删除在中途被杀，**不能 100% 保证 `shop`/`shop_admin` 内部零损坏**，仅能确认顶层目录与总体积仍接近预期。

## 同日对 `default` / `default2` 的误操作（日志，非 backup0519）

仅动日志（用户已要求以后全量备份永远不要动）：

- **置空**：`default/shop/data/logs` 下 `default.log`、两条 `wy_notifyyicai*.log`；`default2/.../default.log`；以及三处 logs 中 ≥50MB 的其它 `.log`
- **删除**：上述 logs 目录中 LastWriteTime>14 天且文件名带日期的轮转日志  
- **未动**：两边 `upload`、业务代码、配置

## 后续约束

- 规则：`.cursor/rules/protect-local-prod-backup.mdc`
- 规则：`.cursor/rules/no-delete-without-confirm.mdc`
- `H:\wenxin\default`、`default2`、`backup*` = 生产全量备份，**禁止再改**
