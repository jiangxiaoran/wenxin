# 物业 × 商城集成 · 专业测试计划（模拟器驱动）

| 项 | 内容 |
|----|------|
| 目的 | 用模拟器 + 后台核对，把契约 / V2.0 验收项测准、测健壮 |
| 环境 | **仅本地** `http://127.0.0.1:8080`（勿对测试站滥压；**禁止**正式域名/正式库） |
| 隔离 | 见 `docs/ops/deploy/ENV-ISOLATION.md`：本地 → mall-dev → 生产分波次 |
| 工具 | 看板 `http://127.0.0.1:8765`；CLI `run_suite.py`；单接口手工页 |
| 依据 | API 契约 V1.2（T01–T20 + period/fee）；方案 V2.0 §17；合同三档积分 |
| 改动清单 | `property-integration.md` / `property-points-contract-tiers.md` / `align-levels-channels-to-prod.md` |
| 日期 | 2026-11-16 |

---

## 0. 开测前检查（全部勾完再开跑）

| # | 检查项 | 通过标准 |
|---|--------|----------|
| P0 | PHP `8080` + Open API 路由 | `GET /open-api/property/v1/health` → `SUCCESS` |
| P1 | MySQL `3307` / Redis `6380` | 本机可连；库 `wfwx` |
| P2 | SQL | `001`～`006` + `012`/`014`/`015`（本地）；菜单 `004` |
| P3 | 模拟器配置 | `config.json`：`base_url=http://127.0.0.1:8080`，种子 client / 小区 / 会员；`points_rule_mode` 与库规则一致 |
| P3b | 合同档 + 等级 | `python _prep_contract_rule_and_levels.py` → 规则已发、会员 level=7/channel=1003、等级 7 商品数 >0 |
| P4 | 看板 | `python web_server.py` → 8765 可开 |
| P5 | 后台 | 能进「设置 → 物业集成」五页（或直链） |

**证据约定（每条用例）：**

1. 看板左侧用例状态 + 右侧商城回包截图/复制 `event_id`  
2. 后台对应列表能搜到同一业务键  
3. 本计划文末「执行记录」打勾并记实际结果  

CLI 可选留档：

```bat
cd docs\ops\property-simulator
python run_suite.py --report report-%DATE%.json
```

---

## 1. 测试分层与本日节奏

建议 **半天～一天** 按会话推进；每会话结束做「后台抽检 + 记录」。

| 会话 | 主题 | 时长 | 手段 | 对应文档 |
|------|------|------|------|----------|
| **S1** | 安全与认证 | 40min | 套件 T10/T11/T16 + 单接口坏签名 | SEC-01～06；契约 T10/T11/T16 |
| **S2** | 小区 / 会员 | 50min | EX01/EX02、T12/T13、手工 sync | API-01/02/05；MEM；RULE-03 |
| **S3** | 缴费发奖主路径 | 50min | T01/T02/T03/T04/T05、EX03、**PT01–PT05** | API-03；RULE；合同档；E2E-01～04 |
| **S4** | 幂等与一致性 | 50min | T06～T09 + 压测 idempotent | IDEM；契约 T06～T09 |
| **S5** | 异常与边界 | 40min | T14 字段拒绝、单接口缺字段/坏金额、T15 | RULE-06/08；T14/T15 |
| **S6** | 压力与噪声 | 40min | stress mixed / auth_noise /（慎用）grant | 健壮性 |
| **S7** | 后台核对与对账 | 40min | 人工：事件/会员/规则/积分余额 | E2E-10 |
| **S8** | 渠道码 / 登录（可选本日） | 40min | 后台+小程序；非模拟器主责 | QR；MEM-03 |

未覆盖或已知降级项见 **§5 缺口登记**（不得标「全绿交付」时隐瞒）。

---

## 2. 用例矩阵（文档项 → 怎么测 → 怎么验）

图例：✅ 模拟器已自动 / 🖐 单接口或后台手工 / ⚠ 当前实现降级或待注入 / ❌ 本日不做（小程序等）

### 2.1 契约 T01–T16

| ID | 场景 | 手段 | 商城侧核对 | 判定 |
|----|------|------|------------|------|
| PT01 | 不足半年 ×1.0 | ✅ | 1000 元 / 3 月 → 1000 | 需合同档规则 |
| PT02 | 半年 ×1.2 | ✅ | 1000 元 / 6 月 → 1200 | 同上 |
| PT03 | ≥1 年 ×1.5 | ✅ | 1000 元 / 12 月 → 1500 | 同上 |
| PT04 | 缺周期 | ✅ | `NOT_GRANTED` / `BILLING_MONTHS_REQUIRED` | 同上 |
| PT05 | B002 车位费 | ✅ | 半年档同倍率 | fee_item 落库 |
| T01 | 线上缴费发奖 | ✅ 套件 | `GRANTED`；积分按 `points_rule_mode`（合同档=amount×档位） | 回包 + 后台缴费事件 |
| T02 | 线下缴费发奖 | ✅ 套件 | 同 T01，`payment_type=OFFLINE` | 同上 |
| T03 | 规则关闭 | ✅（`community_rule_off`） | `NOT_GRANTED` / `COMMUNITY_DISABLED`，pts=0 | 事件有记录且未加分 |
| T04 | 小区未映射 | ✅ | `COMMUNITY_NOT_MAPPED` | 无新发奖流水 |
| T05 | 会员未关联 | ✅ | `MEMBER_NOT_LINKED` | 同上 |
| T06 | 同 event 同 body | ✅ | 余额不变 | 两次 focus 余额相同 |
| T07 | 同 event 不同 body | ✅ | `409 EVENT_ID_CONFLICT` | 仅一笔有效奖励 |
| T08 | 同订单不同 event | ✅ | 不重复加分 | 余额不变 |
| T09 | 响应丢失后查询 | ✅ | `GET events/{id}` 与提交一致 | API-04 |
| T10 | 坏签/过期 ts | ✅ + 🖐 | `AUTH_FAILED`；无业务写入 | 可选：nonce 表/事件无新增 |
| T11 | nonce 重放 | ✅ | 第二次 `AUTH_FAILED` | 同上 |
| T12 | 多小区关系 | ✅ | link 仍 `LINKED` | 会员关联页 |
| T13 | 手机号多匹配 | ✅（005 种子） | `CONFLICT` | 会员关联页 |
| T14 | 异常路径 | ✅ 部分（禁 `points`/缺字段） | `INVALID_ARGUMENT` | ⚠ 积分服务故障注入见 §5 |
| T15 | 撤销 | ✅ | `REVERSED` + `REVERSAL_APPLIED` 实扣 | 与 V1.2 冲正一致 |
| T17–T20 | 前置校验 | ✅ | `refunds/check` 充足/金额错/超额/部分退 | |
| RFCHK-* | 冲正扩展 | ✅ | 幂等、不足提示、负余额 | 需 `config.db` 的用例可 SKIP |
| T16 | 跨租户 | ✅ | `PERMISSION_DENIED` 等 | 无泄露他租户数据 |

### 2.2 方案 V2.0 §17 映射

| V2.0 | 覆盖方式 | 备注 |
|------|----------|------|
| SEC-01～04 | T01 成功签 + T10/T11 | |
| SEC-05～06 | T16 | SEC-07 密钥轮换 🖐 换 key 再签 |
| SEC-08 | 🖐 查 `shop_property_api_log` / 应用日志无完整 secret/手机号 | |
| MEM-01 | 🖐 唯一手机号 sync → LINKED（需库里有唯一用户） | 或登录 hook 另测 |
| MEM-02 | EX02 | |
| MEM-03 | ❌/另场 | 微信登录 + PropertyLoginHook |
| MEM-04 | T13 | |
| MEM-05 | 🖐 同会员再 sync | 不双关联 |
| MEM-06 | 🖐 已 LINKED 改手机再 sync | 不转绑 |
| MEM-07 | 🖐 后台「会员关联」人工核验 | |
| MEM-08 | T12 | |
| RULE-01～03 | T01/T03/T04 | |
| RULE-04 | 🖐 映射到无规则 mall_community | 期望不猜测发奖 |
| RULE-05 | 🖐 改规则版本后再缴费 | 旧事件不重算 |
| RULE-06 | EX03 | |
| RULE-07 | 🖐 金额 `1.15` 等 | 确认 `floor` |
| RULE-08 | T14 points 字段 | |
| IDEM-01～04 | T06～T09 | |
| IDEM-05 | 压测 `idempotent` | |
| IDEM-06～08 | ⚠ 故障注入 | §5 |
| IDEM-09～10 | T09 + 同 body 重试 | |
| QR-01～08 | 后台/小程序 | 不阻塞 API 会话 |
| E2E-01～04 | T01～T05 | |
| E2E-05～06 | 小程序/会员资产页 | 另场 |
| E2E-07 | 🖐 停 PHP 再查/重试 | |
| E2E-08 | T08 | |
| E2E-09 | T15 | 降级口径 |
| E2E-10 | S7 对账 | 事件 ↔ 流水 ↔ 余额 |

---

## 3. 分会话操作单（照着做）

### S1 安全与认证

```bat
python run_suite.py --only T10,T11,T16,EX00
```

看板：单接口勾「故意坏签名」「过期时间戳」各发一笔缴费，确认 `AUTH_FAILED`。  
后台：缴费事件列表 **不应** 出现这两笔新成功发奖。

**通过：** 上述全 PASS；坏签无 `GRANTED`。

---

### S2 小区 / 会员

```bat
python run_suite.py --only EX01,EX02,T12,T13
```

手工补充：

1. 单接口 `members/sync`：已关联会员再推一次 → 仍 LINKED，无第二行冲突乱绑  
2. API-05：`GET .../link-status` 对 `owner_e2e_linked` → `LINKED`  
3. 后台会员关联：可见 PENDING / CONFLICT / LINKED  

**通过：** EX/T 全绿；后台状态与回包一致。

---

### S3 缴费主路径

```bat
python run_suite.py --only T01,T02,T03,T04,T05,EX03
```

记下 T01 的 `event_id`、`points_granted`、`mall_points_balance` → 后台「缴费事件」搜同一 id。  
T03 必须走 `community_rule_off`，余额相对发奖前 **不增加**（或 pts=0）。

**通过：** 发奖数学正确（默认 30×10=300）；拒绝路径无加分。

---

### S4 幂等与一致性

```bat
python run_suite.py --only T06,T07,T08,T09
python run_suite.py --stress --mode idempotent --workers 20 --requests 100
```

关注压测报告：`ok` 合理、`EVENT_ID_CONFLICT` 可接受、**积分余额不按请求数倍增**（对同一固定 event 集合）。

**通过：** T06～T09 PASS；idempotent 压测后抽查余额无异常暴涨。

---

### S5 异常与边界

```bat
python run_suite.py --only T14,T15
```

单接口再测：

| 操作 | 预期 |
|------|------|
| body 缺 `payment.amount` | `INVALID_ARGUMENT` |
| `amount=30.001` | `INVALID_ARGUMENT`（EX03） |
| `business_type` 非 `PROPERTY_FEE` | `INVALID_ARGUMENT` |
| 撤销事件 | 有事件记录；**不**自动扣回积分（当前设计） |

**通过：** 非法请求全拒；T15 符合「冲正未启」口径并记入缺口。

---

### S6 压力与噪声

```bat
python run_suite.py --stress --mode mixed --workers 15 --requests 150
python run_suite.py --stress --mode auth_noise --workers 10 --requests 80
```

**慎用** `grant` 模式（会真实加积分）；若跑，先记下余额，跑完对账，并用小 amount（config 可临时改 `1.00`）。

记录：RPS、p95、错误码分布。  
**通过：** 无 5xx 风暴；auth_noise 下正常请求仍有 SUCCESS；服务可继续 health。

---

### S7 后台核对与对账（人工）

入口：设置 → **物业集成**（或直链 `Property_Manage`）。  
完整「完整性 / 准确性」核对步骤见下方 **§9**。

对 S3/S4 留下的 3～5 个 `event_id` 至少做一遍 §9.3 三联对账。

**通过：** 抽检 100% 可互指；无「回包成功但后台无单」。

---

### S8 渠道 / 登录（可改日）

| 项 | 做法 |
|----|------|
| QR-01～03 | 后台渠道码：校验唯一、生成（依赖微信配置） |
| QR-04～06 | 需发体验版/体验小程序 |
| MEM-03 | 测试号快捷登录后看 `shop_channel_user_map` |

不通过不阻塞「Open API 本地验收」，但阻塞「渠道码上线验收」。

---

## 4. 健壮性附加清单（建议本日至少做 5 条）

| # | 项 | 做法 | 预期 |
|---|-----|------|------|
| R1 | 大 body 小区批量 | 单接口 sync 20～50 小区 | SUCCESS 或明确限流/错 |
| R2 | 超长 event_id | 手工 | 拒绝或截断策略明确 |
| R3 | 并发双 event 同订单 | 两个终端近同时 T08 | 仅一笔奖励 |
| R4 | 连续坏签 50 次 | 单接口循环 | 均 AUTH_FAILED；服务仍 health |
| R5 | 查询不存在 event | `GET events/not_exist_xxx` | `NOT_FOUND` |
| R6 | 停 8080 再启 | 重启 PHP 后套件核心 | 仍 PASS |
| R7 | 时钟边界 | ts = now±4min / ±6min | 窗内过、窗外拒（skew=300s） |

---

## 5. 缺口与已知降级（必须登记，禁止当通过）

| 缺口 | 文档期望 | 当前实现 / 测法 | 上线态度 |
|------|----------|-----------------|----------|
| T14 积分服务失败 | 可追踪、可重试、无部分入账 | 未做故障注入；仅测了非法字段 | 生产观察 + 后续注入 |
| T15 自动冲正 | 冲正一次 | 实扣积分；T15/T15S 断言余额回落；T17+ 前置校验 | 负余额见 RFCHK-NEG |
| SEC-07 密钥轮换 | 双 key 过渡 | 需手工插第二 key 测 | 联调前补 |
| MEM-03/QR | 登录/小程序 | 非模拟器主路径 | 单独迭代 |
| IDEM-06～08 | 事务失败 | 需断库/改代码桩 | 风险写入发布计划 |
| 32 位 PHP 时间戳 | — | 本地已修 HMAC；**生产多为 64 位，仍需冒烟** | 每环境冒烟 T10/T01 |

### 5.1 已自动化补齐（2026-10-22 健壮性扩展）

执行前需 `006_seed_robustness.sql`；`config.json` 配 `db` + 唯一手机号。

| ID | 覆盖 |
|----|------|
| MEM01/05/06/09 | 唯一号 LINKED、重复 sync、改手机不转绑、mall 已绑 CONFLICT |
| EX01b / T12 / T12R | 新小区 PENDING；真多小区保持 LINKED |
| RULE04/05/07 | 无规则、历史不重算、floor(1.15→11) |
| MAPINACT | 停用小区拒发奖 |
| AUTHSKEW/HDR/KEY | 时间窗 / 缺头 / 错 key |
| API404 / PAYVAL / IDEM10 | 查无、字段校验、关联后同 event 恢复 |
| T15S / E2E10 / SEC08 | 冲正严格、三联对账、审计无 secret/手机号 |
| stress `order_idempotent` | 并发同订单不同 event → DB 仅 1 笔 GRANTED |

---

## 6. 出口标准（今日「严格测完」定义）

### 6.1 Open API 本地验收通过（P0）

- [ ] S1～S5 相关自动用例 **零 FAIL**（SKIP 仅允许 §5 已登记项）  
- [ ] S4 idempotent 压测完成并完成余额抽检  
- [ ] S7 至少 3 条事件全链路对账通过  
- [ ] §5 缺口已书面确认（产品/研发已知）  

### 6.2 健壮性达标（P1）

- [ ] S6 mixed + auth_noise 完成，无持续性 5xx  
- [ ] §4 附加清单至少完成 R4、R5、R6  

### 6.3 可进入部署波次 A 的前提

- [ ] 6.1 满足  
- [ ] 无感部署计划已读：`docs/ops/deploy/plans/property-integration-hot-deploy.md`  
- [ ] 测试站密钥方案确认（非 `dev_only_secret`）  

---

## 7. 执行记录（复制填空）

```text
日期：2026-10-22
环境：127.0.0.1:8080
执行人：

S1 安全：     PASS / FAIL    备注：
S2 会员小区： PASS / FAIL    备注：
S3 发奖主路径：PASS / FAIL    备注：
S4 幂等：     PASS / FAIL    压测：idempotent □
S5 异常：     PASS / FAIL    T15 降级已知 □
S6 压力：     PASS / FAIL    mixed□ auth_noise□
S7 对账：     PASS / FAIL    抽检 event_id：
S8 渠道登录： SKIP / PASS / FAIL

缺口确认签字：
是否允许进入部署波次 A： 是 / 否
报告文件：report-____.json
```

---

## 9. 商城后台：数据完整性 / 准确性检测法

原则：**模拟器回包是「期望」；后台四页是「落库真相」；两者键对齐才算准。**

登录后打开：

| 页面 | 直链 met |
|------|----------|
| 小区映射 | `communityMap` |
| 积分规则 | `pointsRule` |
| 会员关联 | `memberLink` |
| 缴费事件 | `paymentEvent`（主对账页） |

基址：`http://127.0.0.1:8080/administrator.php?ctl=Property_Manage&met=<上表>&typ=e`

### 9.1 先看配置是否完整（发奖前提）

**小区映射**

| 检查 | 准确标准 |
|------|----------|
| 模拟器用的 `community_1024` | 有一行，`mapping_status=MAPPED`，`mall_community_id` 有值（本地多为 1） |
| `community_rule_off`（T03） | `MAPPED`，`mall_community_id=90001` |
| 未映射小区 | 列表中 **没有** 或状态非 MAPPED |

**积分规则**

| 检查 | 准确标准 |
|------|----------|
| `mall_community_id=1` | `enabled=1`，`points_per_yuan=10`（与发奖公式一致） |
| `mall_community_id=90001` | `enabled=0`（T03 必须关） |
| 版本 | 同小区多版本时，看生效中的最新版；历史事件不应被新版本改写 |

**会员关联**

| 筛选 | 准确标准 |
|------|----------|
| `owner_e2e_linked` | `LINKED`，`mall_user_id` 非空 |
| 未知手机号 sync 产生的会员 | `PENDING`，`mall_user_id` 空 |
| T13 `owner_conflict_*` | `CONFLICT`，不可静默变 LINKED |
| 「仅待核验/冲突」按钮 | 列表应只剩 PENDING/CONFLICT |

> 完整性：每个会发奖的物业会员，必须能在本页找到 **且** LINKED；否则缴费页只应出现 MEMBER_NOT_LINKED / 失败，不应 GRANTED。

### 9.2 缴费事件页：单笔准确性（核心）

筛选栏可用：`event_id` / 订单号 / 物业会员 / 事件状态 / 奖励状态 / **仅异常**。

从模拟器右侧复制 `event_id`，粘贴查询，逐字段对：

| 后台字段 | 与模拟器/契约对齐 |
|----------|-------------------|
| `event_id` | 与请求完全一致 |
| `property_order_id` | 与 payment 单号一致 |
| `property_member_id` / `property_community_id` | 与请求一致 |
| `event_type` | `PAYMENT_SUCCEEDED` / `PAYMENT_REVERSED` |
| `amount` | 与请求金额字符串一致（如 30.00） |
| `event_status` | 成功处理多为 `SUCCEEDED`；失败路径可为 `FAILED` |
| `reward_status` | T01→`GRANTED`；T03→`NOT_GRANTED`；撤销→`NOT_GRANTED` |
| `points_granted` | T01 期望 `floor(amount×points_per_yuan)`；未发奖为 0 |
| `reason` | T03=`COMMUNITY_DISABLED`；T15=`REVERSAL_APPLIED`；失败有明确码 |
| `mall_user_id` | GRANTED 时必须有；未关联失败可空 |

**完整性抽查：**

1. 勾选「仅异常」→ 应能看到 NOT_GRANTED / FAILED / 带 reason 的单，不应混进大量无原因的成功单却标异常。  
2. 同一 `event_id` 查询 → **有且仅有一行**（幂等落库，不应双行）。  
3. T06/T08 后：同一订单不应出现两笔 `GRANTED`。

### 9.3 三联对账（完整性 = 三处能串起来）

任选一笔 T01 成功单：

```
模拟器回包 event_id
    → 缴费事件页（业务事实 + 奖励结果）
    → 会员关联页（property_member_id → mall_user_id）
    → 积分规则页（mall_community_id → 比例/开关）
```

再验数学：

```
points_granted ≟ floor(amount × points_per_yuan)   （规则开启时）
回包 mall_points_balance 变化 ≟ 本次 points_granted （相对发奖前余额）
```

余额若后台无直接展示，可在会员资产/积分相关页查看，或接受「连续两次发奖回包余额差 = 第二次点数」的间接验法。

**失败单对账：** T04/T05 在缴费事件中应能查到失败或未发奖记录（或仅 API 拒绝无落库——以实装为准）；**会员积分不得增加**。

### 9.4 按测试场景的后台速查表

| 场景 | 去哪查 | 应看到 |
|------|--------|--------|
| T01/T02 发奖 | 缴费事件 + 规则 | GRANTED，点数正确 |
| T03 关规则 | 缴费事件 + 规则 90001 | NOT_GRANTED + COMMUNITY_DISABLED；规则 enabled=0 |
| T04 未映射 | 小区映射无该小区；事件无 GRANTED | |
| T05 未关联 | 会员 PENDING；事件 MEMBER_NOT_LINKED / 未发奖 | |
| T06/T08 幂等 | 缴费事件按 order/event 查 | GRANTED 不重复 |
| T07 冲突 | 事件仍保留首次内容 | 第二次仅 API 409 |
| T13 冲突会员 | 会员关联 CONFLICT | 无 mall 自动合并 |
| T15 撤销 | 缴费事件 REVERSED 类 | REVERSED + REVERSAL_APPLIED；积分已扣；原 GRANTED 行仍在 |
| 坏签名 T10 | 缴费事件 | **不应**新增对应业务成功单 |

### 9.5 建议的日常巡检（测完/上线后）

1. 缴费事件 →「仅异常」：处理积压的 NOT_GRANTED / FAILED（映射、关联、规则）。  
2. 会员关联 →「仅待核验/冲突」：人工核验或联系物业改手机号。  
3. 小区映射：无长期 `PENDING_MAPPING` 却已有缴费流量。  
4. 抽 1% 成功单做 §9.3 数学核对。

### 9.6 后台暂时看不到时

页面空白/无菜单：确认已执行 `004_admin_menu.sql`，账号有渠道权限（rights 113）。  
能进列表但与模拟器不一致：先确认连的是同一库（本地 `3307/wfwx`），再对 `event_id` 精确搜（勿模糊错号）。

---

## 8. 快捷命令备忘

```bat
:: 看板
cd /d q:\work\wenxin\code\docs\ops\property-simulator
python web_server.py

:: 全量功能（含 T03/T13）
python run_suite.py --report report-full.json

:: 本日核心回归（约 1 分钟）
python run_suite.py --only EX00,EX01,EX02,T01,T03,T04,T05,T06,T07,T08,T09,T10,T11,T13,T15,T16

:: 幂等压测
python run_suite.py --stress --mode idempotent --workers 20 --requests 100
```

后台直链（登录后）：

- 缴费事件：`administrator.php?ctl=Property_Manage&met=paymentEvent&typ=e`  
- 会员关联：`...?met=memberLink&typ=e`  
- 积分规则：`...?met=pointsRule&typ=e`  
- 小区映射：`...?met=communityMap&typ=e`  
