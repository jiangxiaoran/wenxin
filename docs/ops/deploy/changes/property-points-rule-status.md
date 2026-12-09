# 改动清单：property-points-rule-status

| 项 | 内容 |
|----|------|
| 功能 | 积分规则「当前生效」唯一可见：列表生命周期状态 + 发版/整理关旧版 |
| 目标站点 | 本机 → mall-dev → 生产 `default`（`shop` + `shop_admin`） |
| 对应库 | 无结构变更；可选数据整理（重叠 `expired_at IS NULL`） |
| 日期 | 2026-11-16 |

## 背景

列表用「时间窗内且开关开」标 `is_active`，同小区多行 `expired_at` 为空时会**多条都显示生效中**；计分实际是 `ORDER BY rule_version DESC LIMIT 1` 只命中一条。模拟器 prep 插入新版时未关旧版，加重该现象。

## 规则（逻辑）

同一 `mall_community_id`、同一时刻：

1. 候选：`effective_at <= T` 且 (`expired_at` 空或 `> T`)
2. 胜出：候选中 **版本号最大**（并列取 `id` 最大）
3. 胜出且 `enabled=1` → **当前生效**（发分）
4. 胜出且 `enabled=0` → **当前关闭**（占席位、不发分）
5. 其它：待生效 / 已过期 / 已被替代

## 改动文件表

| 路径 | 操作 | 标记 | 可覆盖 | 说明 |
|------|------|------|--------|------|
| `shop/modules/property/services/PropertyPointsRuleService.php` | 修改 | `TOUCH_EXISTING` | 是 | `annotateLifecycle` / `expireOpenOlderVersions` / `healOverlappingOpenRules` |
| `shop_admin/controllers/Property/ManageCtl.php` | 修改 | `TOUCH_EXISTING` | 是 | 列表生命周期；`pointsRuleHealOverlaps`；发版走 expire helper |
| `shop_admin/views/default/Property/Manage/pointsRule.php` | 修改 | `TOUCH_EXISTING` | 是 | 状态徽章、当前行高亮、仅看当前、整理按钮 |
| `shop_admin/views/default/Property/Manage/ruleEdit.php` | 修改 | `TOUCH_EXISTING` | 是 | 发版/生效时间说明 |
| `docs/ops/property-simulator/_prep_contract_rule_and_levels.py` | 修改 | `DO_NOT_DEPLOY` | — | 插入前关闭旧开放版本 |
| 本清单 | 新增 | `DO_NOT_DEPLOY` | — | |

## 数据整理（本机/测站若仍多行未失效）

后台「积分规则」→ **整理重叠版本**，或：

```sql
UPDATE shop_property_points_rule r
JOIN (
  SELECT mall_community_id, MAX(rule_version) AS max_v
  FROM shop_property_points_rule
  GROUP BY mall_community_id
) t ON t.mall_community_id=r.mall_community_id
SET r.expired_at = IFNULL(
  (SELECT effective_at FROM shop_property_points_rule x
   WHERE x.mall_community_id=r.mall_community_id AND x.rule_version=t.max_v LIMIT 1),
  NOW()
)
WHERE r.expired_at IS NULL AND r.rule_version < t.max_v;
```

## 后续修复（2026-11-17）

列表「计算方式」原先前端 `JSON.parse(rule_config)`，解析失败会误显示「统一积分/元」。改为服务端下发 `strategy` / `strategy_label` / `strategy_hint`；发版弹窗加高以免周期档表单被裁切。

涉及：`PropertyPointsRuleService.php`、`ManageCtl.php`、`pointsRule.php`（同表已列）。

## 冒烟

- [ ] 列表每小区最多一条「当前生效」（绿）或「当前关闭」（橙）
- [ ] 旧版显示「已被替代/已过期」，且有失效时间
- [ ] 发布新版后旧版自动失效，网格刷新
- [ ] 「整理重叠版本」可关闭脏数据
- [ ] 计分仍命中最高未失效版本
- [ ] 发布「按缴清周期」后，当前生效行计算方式显示「按缴清周期」+ 档位提示
