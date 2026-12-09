# 发布手册：物业积分 V1.2 周期档 + 规则列表修复

| 项 | 内容 |
|----|------|
| 合并清单 | `property-points-contract-tiers.md` + `property-points-rule-status.md`（含 11-17 计算方式展示修复） |
| **目标站** | **仅 `default`** → `/home/wwwroot/default`（www / 库 **`wfwx`**） |
| **不发** | `default2` / `wfwx2`；`docs/`、模拟器、本地 config |
| 日期 | 2026-11-17 |
| 本机验收 | 旧协议+V1.2 缴费 **7/7**；套件 PT/T **9/9**（见 contract-tiers 清单） |

---

## 0. 发布前确认

- [ ] 窗口：低峰；有人可回滚
- [ ] 本机已测通；本手册只指导 **生产 default**
- [ ] **禁止**整包覆盖；**禁止**覆盖任何 `*config*.ini.php` / `cache.ini.php` / `redis.ini.php` / `global.ini.php` / `db` 配置
- [ ] **禁止**覆盖整个 `shop/data`、`shop_admin/data`、`account/data`
- [ ] **禁止**对生产跑模拟器 / seed SQL / `run_suite`

本地待拷文件根目录：`q:\work\wenxin\code\`（或你打包机上的同源路径）。

---

## 1. 只拷这些文件（增量）

相对站点根 `/home/wwwroot/default/`：

| # | 本地路径 → 线上路径 | 操作 |
|---|---------------------|------|
| 1 | `shop/modules/property/services/PropertyPointsRuleService.php` | 覆盖 |
| 2 | `shop/modules/property/services/PropertyPaymentEventService.php` | 覆盖 |
| 3 | `shop_admin/controllers/Property/ManageCtl.php` | 覆盖 |
| 4 | `shop_admin/views/default/Property/Manage/pointsRule.php` | 覆盖 |
| 5 | `shop_admin/views/default/Property/Manage/ruleEdit.php` | 覆盖 |
| 6 | `account/modules/pay/models/User/ResourceModel.php` | 覆盖 |

SQL 脚本（拷到服务器临时目录执行即可，**不必**放进站点 web 目录）：

- `docs/ops/sql/property/012_points_rule_config_billing_months.sql`
- `docs/ops/sql/property/015_payment_period_fee_item.sql`

---

## 2. 服务器：备份（必须先做）

```bash
TS=$(date +%Y%m%d%H%M%S)
ROOT=/home/wwwroot/default
BAK=/home/wwwroot/_ops_backup/property-points-v12-$TS
mkdir -p "$BAK"

FILES=(
  shop/modules/property/services/PropertyPointsRuleService.php
  shop/modules/property/services/PropertyPaymentEventService.php
  shop_admin/controllers/Property/ManageCtl.php
  shop_admin/views/default/Property/Manage/pointsRule.php
  shop_admin/views/default/Property/Manage/ruleEdit.php
  account/modules/pay/models/User/ResourceModel.php
)
for f in "${FILES[@]}"; do
  [ -f "$ROOT/$f" ] || { echo "MISSING: $ROOT/$f"; exit 1; }
  mkdir -p "$BAK/$(dirname "$f")"
  cp -a "$ROOT/$f" "$BAK/$f"
  echo "OK  $f"
done
find "$BAK" -type f | sort
echo "BAK=$BAK"
```

---

## 3. 数据库（库 `wfwx`）

先确认库名，再检查列是否已存在：

```sql
SELECT DATABASE();
SHOW COLUMNS FROM shop_property_points_rule LIKE 'rule_config';
SHOW COLUMNS FROM shop_channel_point_event LIKE 'billing_months';
SHOW COLUMNS FROM shop_channel_point_event LIKE 'fee_item_code';
SHOW COLUMNS FROM shop_channel_point_event LIKE 'period_start';
SHOW COLUMNS FROM shop_channel_point_event LIKE 'period_end';
SHOW COLUMNS FROM shop_channel_point_event LIKE 'points_multiplier';
```

| 检查结果 | 动作 |
|----------|------|
| `rule_config` / `billing_months` / `points_multiplier` **无** | 执行 **012** |
| `fee_item_code` / `period_start` / `period_end` **无** | 执行 **015** |
| 列已存在 | **跳过**对应 ALTER（重复执行会报 Duplicate column，可忽略） |

执行示例（按实际账号改）：

```bash
# 在跳板/生产 MySQL 上，确认 USE wfwx 后再 source
mysql -u... -p wfwx < 012_points_rule_config_billing_months.sql
mysql -u... -p wfwx < 015_payment_period_fee_item.sql
```

执行后再跑一遍上面的 `SHOW COLUMNS`，五列 + `rule_config` 应齐全。

---

## 4. 上传代码并权限

把本地 6 个文件拷到对应路径后：

```bash
ROOT=/home/wwwroot/default
# 若用 www 用户跑 PHP：
chown www:www \
  "$ROOT/shop/modules/property/services/PropertyPointsRuleService.php" \
  "$ROOT/shop/modules/property/services/PropertyPaymentEventService.php" \
  "$ROOT/shop_admin/controllers/Property/ManageCtl.php" \
  "$ROOT/shop_admin/views/default/Property/Manage/pointsRule.php" \
  "$ROOT/shop_admin/views/default/Property/Manage/ruleEdit.php" \
  "$ROOT/account/modules/pay/models/User/ResourceModel.php"

# 抽查文件头（确认已是新版本）
grep -n 'annotateStrategyDisplay\|amount_multiplier_by_months\|fee_item_code\|period_start' \
  "$ROOT/shop/modules/property/services/PropertyPointsRuleService.php" \
  "$ROOT/shop/modules/property/services/PropertyPaymentEventService.php" \
  "$ROOT/shop_admin/controllers/Property/ManageCtl.php" | head -40

grep -n 'strategy_label\|按缴清周期' \
  "$ROOT/shop_admin/views/default/Property/Manage/pointsRule.php" | head -20
```

有 `annotateStrategyDisplay`、`strategy_label`、`fee_item_code` / `period_start` 即代码就位。

---

## 5. 后台配置（发周期规则）

1. 登录 **www 后台** → 物业集成 → **积分规则**
2. 浏览器 **强刷**（避免旧 JS 缓存）
3. 若同小区多条「未失效」：点 **整理重叠版本**
4. **发布新版本**：
   - 选已映射商城小区（如水榭花都对应 ID）
   - 计算方式：**按缴清周期倍率（合同档）**
   - 倍率保持 1 / 1.2 / 1.5
   - 「未传周期时」选 **按积分/元发分**（兼容旧物业包）
   - 生效时间：当前或业务约定时间
5. 列表绿色「当前生效」行：计算方式应显示 **按缴清周期**，并有档位提示；**不要**再显示成「统一积分/元」

---

## 6. 冒烟（生产慎用真实大额）

| # | 检查 | 期望 |
|---|------|------|
| A | `GET /open-api/property/v1/health` | `SUCCESS` |
| B | 后台积分规则列表 | 当前生效 = 按缴清周期 |
| C | 物业侧小额/联调单：带 `period_start`+`period_end`（或仅 `billing_months`） | `GRANTED`，积分符合档位 |
| D | **旧包**不传 period/fee | 仍 `SUCCESS`，按 `points_per_yuan` 发分（兼容） |
| E | 后台「缴费事件」能搜到新单；有则可见 `fee_item_code` / 周期字段 | 落库正常 |

生产**不要**跑 `run_suite` / stress。

---

## 7. 回滚

```bash
# 用第 2 步记下的 BAK（相对路径与站点根一致）
BAK=/home/wwwroot/_ops_backup/property-points-v12-XXXXXXXX
ROOT=/home/wwwroot/default
for f in \
  shop/modules/property/services/PropertyPointsRuleService.php \
  shop/modules/property/services/PropertyPaymentEventService.php \
  shop_admin/controllers/Property/ManageCtl.php \
  shop_admin/views/default/Property/Manage/pointsRule.php \
  shop_admin/views/default/Property/Manage/ruleEdit.php \
  account/modules/pay/models/User/ResourceModel.php
do
  cp -a "$BAK/$f" "$ROOT/$f"
  chown www:www "$ROOT/$f"
done
```

- SQL 新增列：**可保留不删**（兼容旧代码读不到也不影响）。
- 若已发周期规则导致行为不符：后台再发一版「统一积分/元」或关掉当前规则即可，不必删列。

---

## 8. 兼容说明（给物业侧）

| 调用 | 行为 |
|------|------|
| 旧包：无 period / fee | 照常受理；周期规则下回退金额×积分/元 |
| 仅 `billing_months` | 按月数命中 1.0 / 1.2 / 1.5 |
| V1.2：`period_start`+`period_end` + 可选 `fee_item_code` | 日期推算月数后命中档位；费项缺省 B001 |
| 日期与 billing_months 不一致 | **按日期**，不拒单 |

---

## 勾选进度

- [ ] 0 确认目标 default / wfwx
- [ ] 2 备份完成，记下 `BAK=...`
- [ ] 3 SQL 012/015（缺啥补啥）
- [ ] 4 六文件已覆盖 + grep 抽查通过
- [ ] 5 后台发周期规则，列表显示「按缴清周期」
- [ ] 6 冒烟 A–E
- [ ] 异常则按 7 回滚
