# 部署与改动清单

## 用法（强制）

1. **凡改业务程序**（PHP/视图/SQL/小程序等），必须有对应 `changes/<功能短名>.md`；本地测通后再按清单增量同步服务端。
2. 复制 `changes/_TEMPLATE.md` 建清单；开发过程中持续更新「改动文件表」：路径、新增/修改/删除、`NEW`/`TOUCH_EXISTING`/`DO_NOT_DEPLOY`、目标站（mall-dev / default / default2）、**是否可覆盖线上同名**。
3. `TOUCH_EXISTING` 必须写清：改了哪一段、为什么必须改、部署时以**线上文件为基线**如何合并。
4. 部署时**只拷清单中可发布项**，不整包同步；不覆盖 `*config*.ini.php` / `data` 等（见 `DEPLOY-NOTES-FROM-AUDIT.md`、`ENV-ISOLATION.md`）。
5. 节奏：**本机 L → 测站 T（mall-dev）→ 生产 P**；数据类操作（如商品副本）各环境各自执行，禁止本机库整包灌生产。

## 目录

| 路径 | 说明 |
|------|------|
| `ENV-ISOLATION.md` | L/T/P 隔离与硬禁止 |
| `DEPLOY-NOTES-FROM-AUDIT.md` | 线上审计结论 → 部署注意点 |
| `changes/_TEMPLATE.md` | 单功能改动清单模板 |
| `changes/*.md` | 各开发项实际清单 |
| `plans/property-integration-hot-deploy.md` | 物业集成无感（热）部署计划 |
| `plans/property-integration-full-deploy.md` | 完整部署（含小程序波次） |
| `plans/property-integration-test-handover.md` | 测试站对物业开放联调清单 |
| `../property-simulator/TEST-PLAN.md` | 模拟器驱动的严格测试计划（本地验收） |
| `../HANDOVER-30DAY.md` | 商城项目接手 30 天勾选清单 |

## 近期清单（对服同步用）

| 清单 | 功能 | 服务端代码要点 | 本机状态 |
|------|------|----------------|----------|
| `changes/property-channel-product-clone.md` | 安全猫→物业独立副本 | **仅** `shop/models/Product/BaseModel.php`（`product_update_time`）；数据各环境自跑复制 | L 全量完成；待 T |
| `changes/property-points-billing-months.md` | 缴费积分按开票月数 | Property 服务 + 后台规则页 + SQL 012 | 已上 mall-dev |
| `changes/property-points-contract-tiers.md` | 合同三档 + V1.2 应收/费项 | Rule/Payment 服务 + 后台 + SQL 015 | 本机已改；待发版规则 |
