# 物业侧 Open API 模拟器（本地优先）

模拟物业平台调用商城 `/open-api/property/v1/*`：覆盖契约 **T01–T20**、**PT01–PT05 合同档**、异常边界、并发与压力。  

**环境节奏（强制）：本地 → 测试站 → 生产。** 正式域名/正式库禁止跑本模拟器与压测。见 [`ENV-ISOLATION.md`](../deploy/ENV-ISOLATION.md)。

## 今日严格测试

按会话推进、对照契约/V2.0 的完整计划见：**[TEST-PLAN.md](./TEST-PLAN.md)**（推荐看板 + CLI + 后台对账）。  
商城后台五页验收见：**[ADMIN-TEST.md](./ADMIN-TEST.md)**（`admin_property_test.py` / `admin_logic_php_test.php`）。

## 前置

1. 本地商城可访问 Open API（见 `docs/ops/deploy/dev-env/README-property-local-test.md`）
2. 已执行 SQL：`001`～`003` +（T03/T13）`005` +（健壮性）`006` + 周期字段 `012`/`015` + 等级渠道 `014`
3. Python 3.6+；健壮性对账用例需 `pymysql` + `config.json` 的 `db` 段
4. **合同档 + 等级 7**：先跑 `python _prep_contract_rule_and_levels.py`（发布三档规则、会员对齐渠道 1003/等级 7、核对等级 7 商品）
5. **套件种子（T03/T13/RULE04 等）**：切到线上租户后跑 `python _seed_suite_fixtures_for_active_tenant.py`
6. **跳转/绑定**：看板「跳转 / 绑定」标签，或 `python run_suite.py --env test --bind-jump`（silentJump + 出站 bind，配置见 `bind_jump`）

## 配置（线上业务参数 + 环境切换）

业务侧（租户 / 水榭花都小区 / 联调会员 / 渠道等级）**固定用线上口径**；  
只切换打哪台机器：默认 **测试机** `154.9.226.169:8088`，看板可切 **正式** `www.wenxinkj.top`。

```bat
copy config.example.json config.local.json
python _sync_online_business_to_test_db.py
```

| 字段 | 说明 |
|------|------|
| `active_env` | `test`（默认）或 `prod` |
| `business.*` | 线上租户/小区/会员等（两环境共用） |
| `environments.test` | 测站 `base_url` + `property_dev_client` |
| `environments.prod` | 正式 `base_url` + `property_prod_client_ts`（禁压测） |
| `points_rule_mode` 等 | 合同档 / V1.2 period·fee |

CLI：

```bat
python run_suite.py --env test --only PT01,T01
python run_suite.py --env prod --confirm-prod --only EX00,T01
```

看板右上角 **测试机 | 正式** 切换；切正式需确认框。

## 可视化看板（推荐）

双栏对照：**左=物业发出**（URL/头/body），**右=商城回包**（code/积分/余额等 focus），中间用例进度。

```bat
cd docs\ops\property-simulator
python web_server.py
```

浏览器打开 [http://127.0.0.1:8765](http://127.0.0.1:8765)

- **套件 / 压测**：跑 T01–T16、核心链路、压测；点左侧用例看双边详情  
- **单接口手工**：选 health / sync / payments / events 查询等，改 JSON，可勾「坏签名 / 过期时间戳」，发送后左右对照

## 跑功能用例（命令行）

```bat
cd docs\ops\property-simulator
python run_suite.py
python run_suite.py --only T01,T06,T10,T11
python run_suite.py --report report.json
```

| 编号 | 覆盖点 |
|------|--------|
| EX00–EX03 | health、小区同步、未知手机号、非法金额 |
| PT01–PT03 | 合同三档：3 月×1.0 / 6 月×1.2 / 12 月×1.5（金额 1000） |
| PT04 | 周期规则缺 period → `BILLING_MONTHS_REQUIRED` |
| PT05 | `fee_item_code=B002` 车位费半年档 |
| T01/T02 | 线上/线下缴费发奖（带 period/fee） |
| T03 | 规则关闭 → `NOT_GRANTED`（需手工关规则） |
| T04/T05 | 未映射小区 / 未关联会员 |
| T06/T07/T08 | 幂等、event_id 冲突、订单级防重 |
| T09 | 响应丢失后 API-04 查询 |
| T10/T11 | 坏签名、过期时间戳、nonce 重放 |
| T12 | 多小区不拆全局关联 |
| T13 | 手机号冲突（可选数据） |
| T14 | 禁止 `points` 字段、缺字段等异常 |
| T15 | 撤销事件（实扣，`REVERSED` / `REVERSAL_APPLIED`） |
| T17–T20 | 退款前置校验 `refunds/check` + 部分退累计 |
| RFCHK-* | 冲正幂等 / 积分不足提示 / 允许负余额 |
| T16 | 跨租户拒绝 |
| EX01b / MEM01/05/06/09 / T12R | 新小区 PENDING、唯一号 LINKED、重复 sync、不转绑、已绑 CONFLICT、真多小区 |
| RULE04/05/07 / MAPINACT | 无规则、历史不重算、floor 取整、停用小区 |
| AUTHSKEW/HDR/KEY / API404 / PAYVAL | 时间窗、缺头、错 key、查无、字段校验 |
| IDEM10 / T15S / E2E10 / SEC08 | 关联后同 event 恢复、冲正严格、三联对账、审计脱敏 |

## 压测

```bat
python run_suite.py --stress
python run_suite.py --stress --mode grant --workers 20 --requests 200
python run_suite.py --stress --mode idempotent --workers 30 --requests 300
python run_suite.py --stress --mode order_idempotent --workers 10 --requests 40
python run_suite.py --stress --mode auth_noise --workers 10 --requests 100
python stress.py config.json mixed
```

| mode | 含义 |
|------|------|
| `mixed` | health + link-status + 缴费混合 |
| `grant` | 每请求新 event_id 发奖（注意积分会涨） |
| `idempotent` | 少量固定 event_id 被并发抢（验证不重复入账） |
| `order_idempotent` | 同订单不同 event 并发；DB 断言仅 1 笔 `GRANTED` |
| `auth_noise` | 约 10% 坏签名，其余正常 |

输出含 RPS、p50/p95/p99、业务码分布。

## 异常与重试约定（模拟器侧）

- 收到 `AUTH_FAILED` / `EVENT_ID_CONFLICT` / `INVALID_ARGUMENT` → **不可盲目重试**
- 收到 `MEMBER_NOT_LINKED` / `COMMUNITY_NOT_MAPPED` → 先修数据再重试同一 `event_id`
- 网络超时或 `ACCEPTED` → 用 **相同 event_id + 相同 body** 重试，或 `GET /events/{event_id}`
- 禁止在请求中传 `points` / `reward_points`

## 按手机号查四步状态（只读）

联调时快速核对：**跳转 → 绑定 → 缴费推送 → 积分入账**。

```bat
cd docs\ops\property-simulator
python query_user_flow.py 15011111111
python query_user_flow.py 15233115568 --days 30
python query_user_flow.py --member 983526026253103104
```

默认读 `config.mall-dev.json` 的 `db`（本机隧道 `127.0.0.1:3307`）。手工 SQL 对照见 `query_user_flow.sql`。

说明：silentJump **无独立审计表**，第 1 步用「商城账号 + 物业 channel_id/token」推断；未绑定的缴费失败只在 `shop_channel_api_log`（`MEMBER_NOT_LINKED`），**不落** `shop_channel_point_event`。

## 目录

| 文件 | 作用 |
|------|------|
| `client.py` | HMAC-SHA256 客户端 |
| `scenarios.py` | T01–T16 + 边界 |
| `stress.py` | 多线程压测 |
| `run_suite.py` | 入口 |
| `query_user_flow.py` | 按手机号/会员查跳转·绑定·缴费·积分 |
| `query_user_flow.sql` | 同上四步手工 SQL 模板 |
| `web_server.py` | 本地看板 HTTP（8765） |
| `web/` | 看板前端 |
| `config.example.json` | 示例配置（可提交） |
| `config.json` | 本地密钥（勿提交） |

## 与测试站

本地全部 PASS（含你关心的压测指标）后，再：

1. 在测试站登记正式联调 client（勿复用 `dev_only_secret`）
2. 改 `base_url` 指向测试站，IP 白名单收紧
3. 把本模拟器交给物业侧作对照实现
