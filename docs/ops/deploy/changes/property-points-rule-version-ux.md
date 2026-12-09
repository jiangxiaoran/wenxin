# 改动清单：property-points-rule-version-ux

| 项 | 内容 |
|----|------|
| 功能 | 积分规则「发新版本」过期旧版 + 列表展示澄清（同一商城小区 ID 多版本） |
| 目标站点 | `default`（shop_admin + shop 物业 lib 若分离则两边都有 ManageCtl；本改在 `shop_admin` + 依赖已有 `PropertyDb`） |
| 对应库 | 可选数据修复 SQL（见下），无结构变更 |
| 日期 | 2026-11-15 |

## 背景

生产列表出现两行均为商城小区 `#1`：v1=10 分/元、v2=1 分/元，但 v1 `expired_at` 仍空；名称一个显示「世界之门」、一个「未映射名称」，被误认为小区不一致。

根因：

1. 发版后网格用通用 callback 插行，未带 `community_name`，且未刷新旧行失效时间。
2. 过期 UPDATE 条件偏严 / 未校验；改为按同小区 `rule_version<新版本` 统一打 `expired_at`。
3. 67 个物业小区映到同一 `mall_community_id=1`，`MIN(community_name)` 易造成「换了个小区」错觉。

## 改动文件表

| 路径 | 操作 | 标记 | 可覆盖 | 说明 |
|------|------|------|--------|------|
| `shop_admin/controllers/Property/ManageCtl.php` | 修改 | `TOUCH_EXISTING` | 是（备份） | 列表 map_count/is_active；保存时过期旧版；返回名称 |
| `shop_admin/views/default/Property/Manage/pointsRule.php` | 修改 | `TOUCH_EXISTING` | 是（备份） | 文案、生效中列、发布后 refreshGrid |
| `docs/ops/deploy/changes/property-points-rule-version-ux.md` | 新增 | `DO_NOT_DEPLOY` | — | 本清单 |

## 生产数据修复（先执行、再发程序亦可）

```sql
USE wfwx;
-- 同小区只保留最高版本 expired_at 为空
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

SELECT id, mall_community_id, rule_version, enabled, points_per_yuan, effective_at, expired_at
FROM shop_property_points_rule
WHERE mall_community_id=1
ORDER BY rule_version;
```

期望：`rule_version=1` 有失效时间；`rule_version=2` 且 `points_per_yuan=1` 的 `expired_at` 为空。

## 部署

1. 备份上述两个 `TOUCH_EXISTING` 文件  
2. 增量拷贝到 `/home/wwwroot/default/` 对应路径  
3. 执行数据修复 SQL（若 v1 仍未失效）  
4. 后台强制刷新积分规则页，确认「生效中」仅一行、小区 ID 均为 `#1`

## 冒烟

- [ ] 再发一版（如 1.0→1.2）后旧版出现失效时间，列表自动刷新  
- [ ] 商城小区列显示 `#1 映N个物业小区`  
- [ ] 计算侧仍取当前生效版本（`PropertyPointsRuleService`）
