# 物业 × 商城 · 生产上线 Runbook（2026-11-09）

| 项 | 内容 |
|----|------|
| 目标 | 今日生产增量热更：Open API + 绑定/静默跳转 + 退款冲正；**尽量不重启业务进程** |
| 依据 | `ENV-ISOLATION.md`、`property-integration-hot-deploy.md`、`changes/property-integration.md`、`property-member-bind.md`、`property-refund-check.md` |
| 原则 | 只打一个站/一个库 → 冒烟通过 → 再打下一站；**禁止**整包覆盖、开发种子、联调密钥进生产 |
| 已具备 | 你已做过程序**全量备份**；本 Runbook 另提供「变更文件按目录结构」备份脚本 |

---

## 0. 上线前门禁（必须全部勾选）

- [ ] **目标站确认**（一次只勾一个，禁止混目录混库）  
  - [ ] `default` → 库 `wfwx` → `SITE_ROOT=/home/wwwroot/default`  
  - [ ] `default2` → 库 `wfwx2` → `SITE_ROOT=/home/wwwroot/default2`  
- [ ] **测试站 mall-dev** 近期联调结论仍有效（health / silentJump / 缴费 SUCCESS）  
- [ ] 生产 **API client / BOSS 出站密钥 / 跳转验签密钥** 已单独准备（**禁止** `dev_only_secret` / `e2e-sign-secret` / 联调 `wy10001xzy` 直接当生产长期密钥，除非业务书面确认临时联调）  
- [ ] 生产真实租户 ID、小区映射、积分规则口径已书面确认  
- [ ] 小程序（uniapp）若需入口 A/B：另排**微信发版波次**；可先上 Web/API，小程序后发  
- [ ] 变更窗口与回滚人已指定；业务低峰执行  

> **安全提示**：商品「安全猫→物业货架」复制属于**运营配置**，不在本次代码发布包内；用商家后台拷贝或 SQL 方案 C/A 另案执行，勿与本次热更绑死。

---

## 1. 热更边界（能做到什么）

| 动作 | 是否停服 | 说明 |
|------|----------|------|
| 增量拷贝 NEW/覆盖已备份的 PHP | **否** | 下一请求走新代码 |
| 执行 `001/004/007/008` SQL | **否** | 与 Web 进程无关 |
| 后台登记 client / 映射 / 规则 | **否** | |
| nginx 首次加 `location /open-api/property/` | **仅 reload** | `nginx -t && nginx -s reload`，**禁止 restart** |
| OPcache | 多数环境 mtime 自动失效；若 `validate_timestamps=0` 再 `php-fpm reload`（仍非 stop） |

**禁止**：整站 rsync、覆盖 `*config*.ini.php` / `db.ini.php` / `redis.ini.php` / `cache.ini.php` / `global.ini.php`、覆盖各站 `*/data`、把 `docs/` 与模拟器当发布物、对生产跑模拟器压测 / `002～006` 种子。

---

## 2. 发布物清单（相对站点根）

### 2.1 NEW（目录不存在则 `mkdir -p` 后拷贝）

```
shop/modules/property/lib/
shop/modules/property/services/          # 含 Bind/Silent/Refund 等全部服务
shop/modules/property/config/bind_outbound.example.json
shop/modules/property/config/.gitignore
shop/open-api/property/v1/index.php
shop/controllers/Property/               # BindCtl.php EntryCtl.php
shop_admin/controllers/Property/
shop_admin/views/default/Property/
```

### 2.2 TOUCH_EXISTING（**先备份线上 → 以线上为基线合入**；default2 强制 diff）

| 路径 | 说明 |
|------|------|
| `account/controllers/Connect/WeixinCtl.php` | 登录 hook |
| `shop_admin/controllers/Base/OuterCtl.php` | channel_code 唯一 |
| `shop/models/User/PointsHistoryModel.php` | 冲正 `allow_negative` |
| `account/modules/pay/models/User/ResourceModel.php` | points 允许负分参数 |

### 2.3 配置（生产机现场生成，禁止从 mall-dev 原样覆盖）

| 路径 | 说明 |
|------|------|
| `shop/modules/property/config/bind_outbound.json` | 从 example 复制后填**生产** `base_url` / `bind_path` / `secret_key`；`profiles` key = 生产 `property_tenant_id`；`silent_jump_require_sign` 按安全要求开启 |

### 2.4 不上业务目录

- `docs/**`、`docs/ops/property-simulator/**`、`bind_outbound.json`（本机联调版）、`002～006` 种子 SQL  

### 2.5 小程序（独立波次）

`uniapp/common/propertyChannel.js`、`App.vue`、`pages/index/index.vue`、`login.vue` → 微信提审/发版，不阻塞 API 热更完成判定。

---

## 3. 数据库（目标库执行）

### 3.1 生产允许

| 顺序 | 脚本 | 说明 |
|------|------|------|
| 1 | `docs/ops/sql/property/001_property_integration_tables.sql` | `CREATE IF NOT EXISTS`，已存在可再跑（注意人工核对） |
| 2 | `docs/ops/sql/property/004_admin_menu.sql` | 菜单 91000～ |
| 3 | `docs/ops/sql/property/007_admin_menu_api_client.sql` | API 密钥菜单（若 004 已含可核对后跳过） |
| 4 | `docs/ops/sql/property/008_refund_check_and_reversal.sql` | 删 `uk_order_reward` + 结算表；**执行前先检查索引是否仍存在** |

### 3.2 生产禁止

`002` / `003` / `005` / `006` 及任何开发 grant 种子。

### 3.3 执行前库备份（必须）

使用专业脚本（推荐，含库名白名单、行数快照、sha256、gzip、确认提示）：

`docs/ops/deploy/scripts/backup_property_mysql.sh`

```bash
# 生产机或跳板（密码勿写进命令行历史时用 defaults-file）
export MYSQL_DEFAULTS_FILE=/root/.my-property-backup.cnf   # chmod 600
export MYSQL_DATABASE=wfwx    # 或 wfwx2
# 默认 mode=property（仅物业相关表）；全库加 --mode full
bash docs/ops/deploy/scripts/backup_property_mysql.sh

# 或显式参数：
# bash backup_property_mysql.sh --database wfwx --host 127.0.0.1 --port 3306 --user ... --mode property
```

脚本会输出带时间戳目录：`$OUT_ROOT/${库}_${mode}_${时间}_主机/`，内含 `.sql.gz`、`.sha256`、`META.txt`、`ROW_COUNTS.tsv`、`MANIFEST.txt`。

```bash
# 008 前再确认索引
mysql ... -N -e "SHOW INDEX FROM wfwx.shop_channel_point_event WHERE Key_name='uk_order_reward';"
```

若 `uk_order_reward` **已不存在**：跳过 008 中 `DROP INDEX` 行，只保留 `CREATE TABLE IF NOT EXISTS shop_property_refund_settlement`。

### 3.4 执行 SQL

```bash
mysql ... "$DB" < docs/ops/sql/property/001_property_integration_tables.sql
mysql ... "$DB" < docs/ops/sql/property/004_admin_menu.sql
mysql ... "$DB" < docs/ops/sql/property/007_admin_menu_api_client.sql
# 008：按 §3.3 检查后执行（或手工改成幂等版）
mysql ... "$DB" < docs/ops/sql/property/008_refund_check_and_reversal.sql
```

核对：

```sql
SHOW TABLES LIKE 'shop_property%';
SHOW TABLES LIKE 'shop_channel_point%';
SELECT menu_id, menu_name FROM admin_base_menu WHERE menu_id BETWEEN 91000 AND 91020;
SHOW INDEX FROM shop_channel_point_event;
```

### 3.5 生产数据配置（SQL/后台均可，禁止开发种子）

1. `shop_external_channel`：物业渠道 code（如生产约定值）、`user_level_id`、`channel_secret`（跳转验签）  
2. `shop_property_api_client`：**新** `client_id/key_id/secret`，`property_tenant_id`=生产租户，`ACTIVE`，按需 `allowed_ips`  
3. 小区映射 `MAPPED` + `mall_community_id`  
4. 积分规则 `enabled` + `points_per_yuan`  
5. `bind_outbound.json` profiles 与 client 租户一致  

---

## 4. 程序发布步骤（热更）

### 约定变量

```bash
SITE_ROOT=/home/wwwroot/default          # 或 default2
BACKUP_ROOT=/home/backup/property-files-$(date +%Y%m%d%H%M%S)
RELEASE_SRC=/path/to/release-package     # 你打好的增量包解压目录
```

### 步骤 A — 变更文件结构备份（在全量备份之外再做）

将仓库脚本拷到服务器后：

```bash
# 脚本路径：docs/ops/deploy/scripts/backup_property_changed_files.sh
chmod +x backup_property_changed_files.sh
SITE_ROOT=$SITE_ROOT BACKUP_ROOT=$BACKUP_ROOT \
  bash backup_property_changed_files.sh
# 记录 MANIFEST.txt 路径
```

### 步骤 B — TOUCH 以线上为基线合并

```bash
# 1) 从 BACKUP_ROOT 或现网取出 TOUCH 四文件
# 2) 与发布包 diff；default2 若有漂移，只合入物业相关 hunk
# 3) 合并结果放入 RELEASE_SRC 对应路径后再整体拷贝
```

### 步骤 C — 增量拷贝（无 restart）

```bash
# 示例：仅清单路径（按实机改用户）
rsync -av \
  "$RELEASE_SRC/shop/modules/property/" \
  "$SITE_ROOT/shop/modules/property/"

rsync -av \
  "$RELEASE_SRC/shop/open-api/property/" \
  "$SITE_ROOT/shop/open-api/property/"

rsync -av \
  "$RELEASE_SRC/shop/controllers/Property/" \
  "$SITE_ROOT/shop/controllers/Property/"

rsync -av \
  "$RELEASE_SRC/shop_admin/controllers/Property/" \
  "$SITE_ROOT/shop_admin/controllers/Property/"

rsync -av \
  "$RELEASE_SRC/shop_admin/views/default/Property/" \
  "$SITE_ROOT/shop_admin/views/default/Property/"

# TOUCH 四文件（确认已是「线上基线+合入」）
cp -a "$RELEASE_SRC/account/controllers/Connect/WeixinCtl.php" \
      "$SITE_ROOT/account/controllers/Connect/"
cp -a "$RELEASE_SRC/shop_admin/controllers/Base/OuterCtl.php" \
      "$SITE_ROOT/shop_admin/controllers/Base/"
cp -a "$RELEASE_SRC/shop/models/User/PointsHistoryModel.php" \
      "$SITE_ROOT/shop/models/User/"
cp -a "$RELEASE_SRC/account/modules/pay/models/User/ResourceModel.php" \
      "$SITE_ROOT/account/modules/pay/models/User/"

# 权限
chown -R www:www \
  "$SITE_ROOT/shop/modules/property" \
  "$SITE_ROOT/shop/open-api/property" \
  "$SITE_ROOT/shop/controllers/Property" \
  "$SITE_ROOT/shop_admin/controllers/Property" \
  "$SITE_ROOT/shop_admin/views/default/Property"
```

### 步骤 D — 生产 `bind_outbound.json`（现场）

```bash
EX="$SITE_ROOT/shop/modules/property/config/bind_outbound.example.json"
CFG="$SITE_ROOT/shop/modules/property/config/bind_outbound.json"
# 若尚无：从 example 复制后编辑；若已有：先已在 BACKUP_ROOT 备份
[ -f "$CFG" ] || cp -a "$EX" "$CFG"
# 手工编辑：enabled、profiles[生产租户]、secret_key、silent_jump_*
# 权限：仅 www 可读
chown www:www "$CFG"
chmod 640 "$CFG"
```

### 步骤 E — Nginx（仅首次或缺 location 时）

合并 `docs/ops/deploy/nginx/open-api-property.conf.example` 片段；`SCRIPT_FILENAME` / `fastcgi_pass` 与现网一致。

```bash
nginx -t && nginx -s reload
```

已存在且无改 → **跳过**。

---

## 5. 冒烟（发布当场，受控）

| # | 检查 | 预期 |
|---|------|------|
| 1 | `GET /open-api/property/v1/health` | `SUCCESS` |
| 2 | 坏签名 / 错租户 | `AUTH_FAILED` / `PERMISSION_DENIED` |
| 3 | 未关联会员缴费 | `MEMBER_NOT_LINKED` |
| 4 | body 带 `points` | `400 INVALID_ARGUMENT` |
| 5 | **受控** 1 笔小额已关联缴费 | `GRANTED`，积分按规则；后台「缴费事件」可见 |
| 6 | 同 `event_id` 重放 | 不重复加分 |
| 7 | `silentJump`（生产密钥+测试号） | `status=200` 有 `user`；bind 按物业数据 SUCCESS/40403 |
| 8 | 后台：设置→物业集成 各页可开 | 菜单/权限正常 |
| 9 | （可选）`refunds/check` + 冲正 | 按 V1.2；**生产慎用真实大额** |

**禁止**对生产跑完整 `run_suite` / stress。

---

## 6. 回滚（优先热回滚）

### 6.1 业务止血（最快，可不动代码）

```sql
-- 关积分规则 → 新缴费 NOT_GRANTED
UPDATE shop_property_points_rule SET enabled=0 WHERE ...;

-- 或停用 API client
UPDATE shop_property_api_client SET status='DISABLED' WHERE client_id='...';
```

### 6.2 代码回滚（无 restart）

```bash
# 用 §4 步骤 A 的 BACKUP_ROOT 原路径还原
rsync -a "$BACKUP_ROOT/shop/modules/property/" "$SITE_ROOT/shop/modules/property/"
# TOUCH
cp -a "$BACKUP_ROOT/account/controllers/Connect/WeixinCtl.php" \
      "$SITE_ROOT/account/controllers/Connect/"
cp -a "$BACKUP_ROOT/shop_admin/controllers/Base/OuterCtl.php" \
      "$SITE_ROOT/shop_admin/controllers/Base/"
cp -a "$BACKUP_ROOT/shop/models/User/PointsHistoryModel.php" \
      "$SITE_ROOT/shop/models/User/"
cp -a "$BACKUP_ROOT/account/modules/pay/models/User/ResourceModel.php" \
      "$SITE_ROOT/account/modules/pay/models/User/"
# 若曾改 nginx：还原 conf 后 nginx -t && nginx -s reload
```

### 6.3 数据库

- **优先不撤表**；空表可保留。  
- 必须撤：用 `001_property_integration_tables_rollback.sql`（确认无业务流水）。  
- 表数据：用 §3.3 的 `property-db-*.sql` 按表恢复。  
- **不要**在已有多条冲正后盲目恢复 `uk_order_reward`。

### 6.4 你已有的全量程序备份

出现结构级灾难时，用全量备份回整站；日常问题优先用「变更文件备份 + 止血 SQL」。

---

## 7. 发布记录（复制填写）

```text
日期：2026-11-09
站点：default / default2
SITE_ROOT：
库：
全量程序备份位置：（你已备份）
变更文件备份 BACKUP_ROOT：
库备份 OUT：
SQL：001□ 004□ 007□ 008□（uk_order_reward 已处理□）
代码：NEW□ TOUCH□ bind_outbound 现场配置□
nginx reload：是□ 否（已存在）□
冒烟：health□ 拒非法□ 受控发奖□ 幂等□ silentJump□ 后台□
对物业正式开放：是□ 否□（可代码先上、开放后开）
异常与处理：
回滚演练：文件还原命令已记录□
```

---

## 8. 今日推荐执行顺序（压缩版）

1. 确认站/库 + 密钥材料  
2. 库表备份 → SQL 001/004/007/008（幂等检查）  
3. `backup_property_changed_files.sh`  
4. 增量拷贝 + 现场 `bind_outbound.json`  
5. nginx（如需）reload  
6. 后台配置映射/规则/client  
7. 冒烟 §5  
8. 业务确认后再对物业开放正式流量  

预计单站（含冒烟）**30～60 分钟**；双站串行，勿并行混库。
