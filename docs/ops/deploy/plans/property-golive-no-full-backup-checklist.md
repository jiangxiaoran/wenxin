# 物业同步上线 · 最短检查清单（无全库备份版）

| 项 | 内容 |
|----|------|
| 适用 | 磁盘紧张、**暂不能** `--mode full` 全库备份 |
| 目标 | 用「表级备份 + 文件备份 + 云盘快照」把风险压到可接受后增量上线 |
| 配套 | `property-production-golive-20261109.md`（完整 Runbook）、本清单只保留必做项 |
| 日期 | 2026-11-09 |

**结论口径：** 无全库可以上，但下面 **§0～§2 必须全部勾完**；缺任一项不要部署。

---

## 0. 门禁（不勾完不准动生产代码）

- [ ] 目标站一次只选一个（禁止混目录混库）  
  - [ ] A：`default` + 库 `wfwx` + `SITE_ROOT=/home/wwwroot/default`  
  - [ ] B：`default2` + 库 `wfwx2` + `SITE_ROOT=/home/wwwroot/default2`  
- [ ] mall-dev 联调仍有效：health / silentJump / 缴费 GRANTED（`15033116635` 已验证可参考）  
- [ ] 生产密钥已单独准备（API client / BOSS / 跳转 sign）；**禁止**把 `dev_only_secret`、`e2e-sign-secret`、`wy10001xzy` 当长期生产密钥（除非书面临时联调）  
- [ ] 生产 `property_tenant_id`、小区映射、积分规则口径已确认  
- [ ] 回滚人已指定；低峰窗口  
- [ ] 小程序发版可后置；本波次可只上 **PHP/OpenAPI**（跳转真机需另发小程序）

---

## 1. 磁盘与清理（先于任何备份/拷贝）

```bash
df -h /
df -h /home/wwwroot
```

- [ ] `/` 可用建议 **≥ 5GB**（更好 ≥ 8GB）；不足先清系统日志/`yum clean`，**禁止**往根盘写大备份  
- [ ] `/home/wwwroot` 可用建议 **≥ 15GB**（清日志后更稳）  
- [ ] 已清理超大应用日志（优先 truncate，勿乱删 upload）：

```bash
# 示例：确认路径后执行（线上路径）
ls -lhS /home/wwwroot/default/shop/data/logs | head
# truncate -s 0 .../default.log
# truncate -s 0 .../wy_notifyyicai.sku.inventory.count.check.callback.log
# find .../logs -name '*.log' -mtime +30 -delete   # 先 -print 确认
```

- [ ] 备份输出目录建在业务盘，例如：

```bash
mkdir -p /home/wwwroot/_ops_backup
df -h /home/wwwroot/_ops_backup
```

---

## 2. 最低备份组合（替代全库）

### 2.1 云盘快照（整机兜底）

- [ ] 阿里云 ECS：**系统盘 + 数据盘** 均在上线前新打快照（今天有效）  
- [ ] 记下快照 ID / 时间，回滚人知道怎么从控制台恢复  

> 快照**不占**实例 `df` 空间，但不能替代「改错单个 PHP 后快速 cp 回来」。

### 2.2 物业相关表备份（小体积，必做）

```bash
export MYSQL_DEFAULTS_FILE=/root/.my-property-backup.cnf   # chmod 600
export MYSQL_DATABASE=wfwx    # 或 wfwx2，与目标站一致
# 默认 mode=property，不要加 --mode full
bash docs/ops/deploy/scripts/backup_property_mysql.sh \
  --out-dir /home/wwwroot/_ops_backup
# 提示时输入 YES
```

- [ ] 命令成功结束，目录下有 `.sql.gz` + `.sha256` + `META.txt`  
- [ ] `df -h` 确认备份未把盘写满  

### 2.3 将覆盖的程序文件备份（必做）

```bash
SITE_ROOT=/home/wwwroot/default \   # 或 default2
BACKUP_ROOT=/home/wwwroot/_ops_backup/property-files-$(date +%Y%m%d%H%M%S) \
bash docs/ops/deploy/scripts/backup_property_changed_files.sh
```

- [ ] 输出树形清单已保存；含将 TOUCH 的存量文件（若线上已有）  

### 2.4 本波次不做

- [ ] **不做** `--mode full`（空间不够）  
- [ ] **不**整站 rsync、不覆盖 `db.ini.php` / redis / cache / global / `*/data`

---

## 3. 部署（增量，按 Runbook）

对**当前勾选的那一个站**执行：

- [ ] 按改动清单拷贝 NEW 目录（`shop/modules/property`、`shop/open-api/property`、`shop/controllers/Property`、后台 Property 等）  
- [ ] TOUCH_EXISTING：**以线上文件为基线合入**后再覆盖（尤其 default2）  
- [ ] 现场生成 `bind_outbound.json`（从 example 复制，填**生产** URL/密钥/租户 profile）  
- [ ] SQL 仅允许：`001` → `004` → `007` → `008`（执行前看 Runbook；**禁止** `002/003/005/006`）  
- [ ] 若首次暴露 Open API：nginx 增加 location 后 `nginx -t && nginx -s reload`（禁止 restart）  
- [ ] 后台登记：渠道 / API client / 小区映射 / 积分规则（与生产租户一致）  

**渠道一致性提醒（mall-dev 已踩过坑）：**  
跳转 `channel_code`（如 `10001`→内部 `1001`）与 Open API client 的 `channel_id` **必须一致**，否则会出现「已绑定仍 MEMBER_NOT_LINKED」。

---

## 4. 冒烟（通过再打下一家）

- [ ] `GET /open-api/property/v1/health` → SUCCESS  
- [ ] 非法签名/错 client → 拒绝  
- [ ] 测试号 `silentJump`（生产密钥）→ 有 `user`；业主预期可 LINKED  
- [ ] 测一笔 `payments/events` → SUCCEEDED / GRANTED（或按规则 NOT_GRANTED）  
- [ ] 安全猫五参旧链路抽测仍正常（回归）  
- [ ] 后台能看到会员映射 / 事件  

任一项失败 → **停**，按 §5 回滚，不要继续打第二站。

---

## 5. 回滚（无全库时怎么退）

| 层级 | 动作 |
|------|------|
| 代码 | 从 `BACKUP_ROOT` 按相对路径拷回 TOUCH/覆盖文件；NEW 目录可改名禁用或删掉（确认无流量依赖后） |
| 配置 | 恢复上线前的 `bind_outbound.json` |
| 表数据 | 用 §2.2 的 property 包恢复相关表（先在临时库验证再导入） |
| 整机灾难 | 阿里云快照恢复磁盘（影响面大，最后手段） |

- [ ] 回滚后复测：首页/登录/下单或安全猫入口可用  

---

## 6. 执行记录（填空）

| 项 | 填写 |
|----|------|
| 执行人 / 回滚人 | |
| 目标站 | default / default2 |
| 快照时间 / ID | |
| property 备份目录 | |
| 文件备份目录 | |
| 开始 / 结束时间 | |
| 冒烟结果 | 通过 / 失败（原因） |
| 是否已打第二站 | 否 / 是 |

---

## 7. 一句话

**清日志 → 快照 → property 表备 → 文件备 → 增量部署 → 冒烟 →（可选）再打另一站。**  
全库可等扩容后再补；不挡本次物业同步上线。
