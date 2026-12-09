# 物业项目上线 · 今日执行单（2026-11-10）

| 项 | 内容 |
|----|------|
| 依据 | `property-production-golive-20261109.md` + `property-golive-no-full-backup-checklist.md` + `mall-miniprogram-channel-entry-release.md` |
| 原则 | **一次只打一站一库** → 冒烟通过 → 再考虑另一站；小程序可后置 |
| 审核结论 | 原方案可用；今日按本单「波次」执行，并强制渠道一致性 |

---

## 波次总览

| 波次 | 内容 | 是否今日必须 |
|------|------|--------------|
| **W0 门禁** | 选站、密钥、租户、磁盘、备份确认 | **必须** |
| **W1 数据库** | SQL `001→004→007→008` + 后台/SQL 配渠道·client·映射·规则 | **必须** |
| **W2 商城程序** | 增量拷贝 PHP + 现场 `bind_outbound.json` + nginx（如需） | **必须** |
| **W3 冒烟** | health / silentJump / 受控缴费 / 安全猫回归 | **必须** |
| **W4 小程序** | 体验版 → 提审 → 正式（通用渠道入口） | **可今日启动体验版，正式可稍后** |

---

## W0 · 门禁（你先回复勾选项）

### 目标站（必选其一）

- [x] **A** `default` + `wfwx` + `/home/wwwroot/default`（www）  ← **今日锁定**  
- [ ] **B** `default2` + `wfwx2` + `/home/wwwroot/default2`（shop）  ← 本波次不做  

### 已具备

- [x] 库已备份（你已完成；记下路径：________）  
- [ ] 云盘快照已打或可接受风险：________  
- [ ] `/` 与 `/home/wwwroot` 可用空间已看过（建议 wwwroot ≥10GB；日志已清或可接受）  
- [ ] 生产密钥材料已备（**勿用**长期 `dev_only_secret` / `e2e-sign-secret` / `wy10001xzy`）  

### 生产业务参数（填写后才能配库）

| 参数 | 生产值 |
|------|--------|
| `property_tenant_id` | |
| 跳转 `channel_code` / `channel_id` | |
| `channel_secret`（跳转验签） | |
| Open API `client_id` / `key_id` / `secret` | |
| Open API client 的 `channel_id`（**须与跳转渠道一致**） | |
| 物业 bind `base_url` + `bind_path` + BOSS `secret_key` | |
| 测试手机号 / 完整 `comm_id` | |
| 积分 `points_per_yuan` | |

**踩坑提醒（mall-dev）：** 跳转渠道 `1001` 与 API client `channel_id=1` 不一致 → 已绑定仍 `MEMBER_NOT_LINKED`。生产必须对齐。

---

## W1 · 数据库（目标库 = `wfwx`）

约定：

```bash
export SITE_ROOT=/home/wwwroot/default
export DB=wfwx
export OPS=/home/wwwroot/_ops_backup
export RELEASE=/home/wwwroot/_ops_release/property-release-default   # 解压后的包
mkdir -p "$OPS" "$RELEASE"
```

1. 确认连的是 **`wfwx`**（不是 `wfwx2`）  
2. 执行（**禁止** `002/003/005/006`）：

```bash
mysql ... "$DB" < "$RELEASE/docs/ops/sql/property/001_property_integration_tables.sql"
mysql ... "$DB" < "$RELEASE/docs/ops/sql/property/004_admin_menu.sql"
mysql ... "$DB" < "$RELEASE/docs/ops/sql/property/007_admin_menu_api_client.sql"
mysql ... -N -e "SHOW INDEX FROM wfwx.shop_channel_point_event WHERE Key_name='uk_order_reward';"
# 有行再跑完整 008；已无该索引则手工只跑 CREATE TABLE 段
mysql ... "$DB" < "$RELEASE/docs/ops/sql/property/008_refund_check_and_reversal.sql"
```

3. 后台或 SQL：渠道、API client、小区 MAPPED、积分规则（**client.channel_id = 跳转渠道**）  
4. 核对表/菜单存在  

---

## W2 · 商城程序

1. `backup_property_changed_files.sh`（若今日尚未做文件级备份）  
2. TOUCH 四文件：**线上基线合入**后再拷  
3. 按 `list_property_release_files.txt` 增量 rsync/cp（**不**覆盖 `db.ini.php` / data）  
4. 现场生成 `bind_outbound.json`（从 example；profiles key = 生产租户）  
5. nginx location（仅首次）：`nginx -t && nginx -s reload`  

---

## W3 · 冒烟（最短）

1. `GET /open-api/property/v1/health` → SUCCESS  
2. 错签拒绝  
3. 测试号 silentJump → 有 user；业主 LINKED  
4. 受控 1 笔 payments → GRANTED  
5. 安全猫五参抽测仍正常  

失败 → 停，回滚文件 / 停用 client，**不**打第二站。

---

## W4 · 小程序（可并行准备，不挡 API 上线判定）

见 `mall-miniprogram-channel-entry-release.md`：

- 必发：`propertyChannel.js`、`App.vue`、`index.vue`、`login.vue`  
- 先体验版联调，再提审正式  
- 协议冻结后，后续新渠道只配后台不发版  

---

## 今日推荐时间盒

| 时段 | 动作 |
|------|------|
| 第 1 小时 | W0 确认 + 文件备份 + 打发布包 |
| 第 2～3 小时 | W1 SQL + 配置 |
| 第 3～4 小时 | W2 拷贝 + bind_outbound + nginx |
| 第 4～5 小时 | W3 冒烟；通过后再谈对物业开放 |
| 并行/次日 | W4 小程序体验版 |

---

## 执行记录

| 项 | 填写 |
|----|------|
| 目标站 | **A · default / wfwx / `/home/wwwroot/default`** |
| 库备份路径 | |
| 文件备份路径 | |
| SQL | 001☑ 004☑ 007☑ 008☑ + 渠道配置☑（1003/10003 / client=property_prod_client_ts / 水榭花都 / chk=OK） |
| 代码 | NEW☑ TOUCH☑ bind_outbound☑（tssf + e2e-sign-secret） |
| nginx | reload☑（443.conf + unix sock；修过 open-api 目录权限） |
| 冒烟 | health☑；无签拒绝☑；members/sync☑ LINKED(mall_user=10810)；silentJump/缴费□ |
| 小程序 | 未做□ 体验□ 已提审□ |
