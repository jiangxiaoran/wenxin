# 物业小区 → 生产映射 SQL

| 项 | 内容 |
|----|------|
| 来源 | `projectsnew.json`（已校验） |
| 脚本 | `011_prod_community_map_from_projects.sql` |
| 清洗副本 | `projects.fixed.csv` |
| 条数 | **67** |
| 库 | `wfwx` |
| 渠道 | `channel_id=1003`（10003 天山物业） |
| 租户 | `541477594512961536` |
| 商城小区 | 全部暂映 `mall_community_id=1`（与水榭花都一致） |

校验：水榭花都 Id = `543049067815972864`（与生产已有映射一致）。

## 服务器执行

```bash
# 上传 011_prod_community_map_from_projects.sql 后
mysql --defaults-file=/root/.my-property-backup.cnf -D wfwx < 011_prod_community_map_from_projects.sql
```

或 `USE wfwx;` 后 `source /path/011_prod_community_map_from_projects.sql;`

期望末尾 `mapped_cnt` ≥ 67；水榭花都一行 Id 正确。

## 说明

- 可重复执行（`ON DUPLICATE KEY UPDATE`）
- 会员绑定仍靠跳转/API 自动写；本脚本只配**小区映射**
- 若某小区要映到别的商城小区，改对应行的 `mall_community_id` 后再跑或单独 UPDATE
