# 商城平台 × 物业系统跨系统集成 API 契约 V1.2

> **【正式对接基线 2026-10-20 / 周期积分字段扩展 2026-11-16】**  
> 前提澄清：**双方都要开发**——商城承担接口实现、规则、算分、入账、幂等与对账等主要工作；物业承担在既有业务节点**调用本契约接口**、持久化 `event_id`、超时查询与同单重试等对接逻辑。  
> 接口由商城侧定义并冻结；本文为**对外正式契约**。  
> `docs/technical-design/物业积分同步开放接口契约 V2.0.md` 降为**商城现网落地附录**（ZeroPHP 路由、表结构等），不与本文并行对外。

---

> 文档性质：双方开发对接基线  
> 适用范围：物业系统通过 API 向商城平台提交小区、会员及物业缴费业务信息，由商城平台完成会员关联、积分计算、入账、流水与小程序积分展示。  
> 设计目标：商城主责业务能力；物业做标准、可控的接口调用改造；不要求物业接商城库、不把商城积分逻辑嵌入物业核心微服务。  
> 版本：V1.2（兼容扩展：缴费事件增加应收起止、费项类型；与 `billing_months` 协同）  
> 状态：**正式对接稿；V1.2 新增字段为可选兼容扩展，旧调用方不传仍可按统一积分/元规则运行**

---

## 1. 设计原则与责任边界

### 1.1 核心原则

1. **物业系统是物业业务事实的来源**：小区、业主标识、缴费单号、缴费金额、缴费成功/撤销状态由物业系统产生并维护。
2. **商城是会员积分账户与算分的唯一权威**：物业不得直改商城余额；**不得在请求中传「应加积分」**；余额以商城查询为准。
3. **双方均需开发，但职责不对称**：商城实现开放 API、规则引擎、入账与运维；物业在会员变更、缴费成功、退费等节点开发调用、落库 `event_id`、重试与查询。
4. **一笔物业业务对应稳定业务编号**：重试必须同一 `event_id` + 同一业务内容，禁止每次重试换新单号。
5. **请求受理与业务完成分开**：`ACCEPTED`/超时 ≠ 已入账；须用结果查询确认。
6. **多小区显式标识**：请求必须带物业平台标识和小区标识，禁止用手机号/二维码推断小区。
7. **可追溯、可对账**：保留外部业务编号、请求编号、处理状态、积分变更与错误信息。
8. **默认物业主动推送**：不要求物业提供回调接收服务或消息中间件；不要求商城首期反调物业内网。

### 1.2 职责边界

| 能力 | 物业系统（需开发） | 商城平台（主责开发） |
|---|---|---|
| 小区、业主、房屋、缴费单主数据 | 维护并提供必要字段 | 保存映射/快照，不取代主数据 |
| 缴费/退费真实性 | 确认成功与撤销事实后发事件 | 校验后算分、入账 |
| 会员同步 | 调用会员同步 API | 关联/建档策略、冲突处理 |
| 积分规则与计算 | **不维护、不计算、不传 points** | **统一配置并执行**小区开关/比例/封顶等 |
| 积分账户 | 不修改商城余额 | 唯一入账、流水、余额 |
| 调用与重试 | 封装 HTTPS 客户端；本地发送记录；同 `event_id` 重试；超时先查 | 双层幂等、状态查询、限流与鉴权 |
| 渠道二维码 | 下载商城码做宣传/跳转配置 | 生成、管理、scene 约定 |
| 业务对账 | 保留物业侧业务与发送结果 | 提供处理结果与流水摘要/导出 |

### 1.3 最小交互模式

- 物业 → 商城：会员同步、缴费成功/撤销事件（**事实事件，非积分数值**）。
- 物业 → 商城：失败后同一 `event_id` 重试；超时先查 API-04。
- 物业 → 商城：查询事件结果、会员关联状态。
- 商城 → 小程序：用户登录后读商城 `user_points`。
- 不要求物业开放数据库；不要求物业实现商城 webhook；不要求分布式事务。

---

## 2. 系统标识与多小区模型

### 2.1 标识字段

| 字段 | 含义 | 生成方 | 规则 |
|---|---|---|---|
| `property_tenant_id` | 物业平台/运营主体标识 | 双方约定，商城登记 | 在商城侧完成接入登记后固定 |
| `property_community_id` | 物业系统中的小区 ID | 物业系统 | 使用物业现有稳定 ID，不要每次请求临时生成 |
| `mall_community_id` | 商城侧小区映射 ID | 商城平台 | 由商城维护映射，物业方不必生成 |
| `property_member_id` | 物业系统中的业主/会员稳定 ID | 物业系统 | 在同一物业租户范围内稳定且不可复用 |
| `property_order_id` | 物业缴费业务单号 | 物业系统 | 一笔缴费业务全生命周期不变 |
| `event_id` | 单次业务事件 ID | 物业系统 | 同一事件重试时必须保持不变 |
| `request_id` | 单次 HTTP 请求追踪 ID | 调用方生成 | 每次 HTTP 尝试可不同，用于日志追踪 |
| `mall_user_id` | 商城会员 ID | 商城平台 | 由商城返回；物业系统只保存映射结果（如有需要） |

### 2.2 多小区映射

商城后台应维护以下映射：

`property_tenant_id + property_community_id → mall_community_id`

约束：

- 一个物业小区在同一物业租户下只能映射到一个有效商城小区。
- 小区映射未建立、已停用或存在歧义时，缴费奖励不得入账，应返回明确业务错误。
- 小区 A 的开关或赠送比例不得影响小区 B。
- 二维码中的渠道参数仅用于渠道归因/页面入口，不可作为业主身份认证，也不可替代请求中的 `property_community_id`。
- 若同一业主关联多个小区或多套房屋，会员关联与小区/房屋关系分开保存，不把“会员”简单等同于“单一小区”。

---

## 3. 基础协议

### 3.1 Base URL

由商城部署方提供环境地址，示例仅用于说明：

- 测试环境：`https://api-test.example.com`
- 生产环境：`https://api.example.com`

实际域名、网段限制及证书由双方上线前登记，不得直接使用示例地址。

### 3.2 API 路径前缀

统一前缀：

`/open-api/property/v1`

所有接口使用 HTTPS + UTF-8 JSON。

### 3.3 通用请求头

| Header | 必需 | 说明 |
|---|---:|---|
| `Content-Type: application/json` | 是 | 请求体为 JSON |
| `X-Client-Id` | 是 | 商城为该物业接入方分配的客户端 ID |
| `X-Timestamp` | 是 | Unix 时间戳，单位毫秒 |
| `X-Nonce` | 是 | 每次 HTTP 尝试生成的随机字符串，建议至少 16 字节随机数的十六进制/URL-safe 编码 |
| `X-Request-Id` | 是 | 本次 HTTP 请求的唯一追踪 ID |
| `X-Signature` | 是 | 按本文件约定计算的 HMAC-SHA256 签名 |
| `X-Key-Id` | 是 | 用于密钥轮换的密钥版本标识 |

### 3.4 请求签名

V1.0 推荐 HMAC-SHA256，不在 URL 或请求体中传递密钥。

待签名字符串按以下顺序用换行符 `\n` 拼接：

```text
HTTP_METHOD
REQUEST_PATH
X_TIMESTAMP
X_NONCE
X_REQUEST_ID
SHA256_HEX(RAW_REQUEST_BODY)
```

其中：

- `HTTP_METHOD`：大写，如 `POST`。
- `REQUEST_PATH`：只包含路径，不包含域名与 query string；路径必须与实际请求完全一致。
- `X_TIMESTAMP`：与请求头一致。
- `X_NONCE`：与请求头一致。
- `X_REQUEST_ID`：与请求头一致。
- `RAW_REQUEST_BODY`：实际发送的原始 UTF-8 请求体字节；空请求体按空字节串计算。
- `SHA256_HEX`：请求体 SHA-256 的小写十六进制值。
- `X-Signature`：`hex(HMAC_SHA256(secret, canonical_string))`，使用小写十六进制。
- `X-Key-Id` 用于选择当前密钥；其值由服务端在签名校验前用于查找密钥，不需要加入待签名字符串。若双方希望将其纳入签名，也可以在联调前统一升级规则，不能单方变更。

服务端必须：

1. 校验客户端 ID 与密钥状态。
2. 校验时间戳偏差，建议默认不超过 ±300 秒。
3. 在时间窗口内对 `X-Client-Id + X-Nonce` 做防重放检查；重复 nonce 返回 `401`。
4. 校验签名并采用恒定时间比较方式。
5. 生产环境优先启用 IP 白名单；白名单是附加防护，不替代签名。
6. 密钥按环境隔离，测试密钥不得用于生产。
7. 支持密钥轮换，轮换期可短暂允许新旧两个 Key ID；完成切换后吊销旧密钥。
8. 禁止将签名密钥写入前端、小程序、日志、代码仓库或 URL。

> 签名防重放与业务幂等是两件事：HTTP 重试可以使用新的 nonce/request_id，但必须保留同一业务 `event_id` 与业务单号。

### 3.5 通用响应格式

```json
{
  "code": "SUCCESS",
  "message": "处理成功",
  "request_id": "req_20261020_000001",
  "data": {}
}
```

字段说明：

| 字段 | 类型 | 说明 |
|---|---|---|
| `code` | string | 业务结果代码 |
| `message` | string | 可读的结果说明，不应包含敏感数据 |
| `request_id` | string | 对应本次请求的追踪 ID |
| `data` | object/null | 业务结果；无结果时可为空对象 |

HTTP 状态码与业务码配合使用：

- `200`：请求已完成处理或查询成功。
- `202`：请求已受理，仍在处理中。
- `400`：JSON 格式或字段校验失败。
- `401`：签名、时间戳、nonce 或客户端身份校验失败。
- `403`：客户端无该小区/接口权限。
- `404`：接口或查询目标不存在。
- `409`：业务编号冲突、重复事件内容不一致或状态冲突。
- `422`：字段格式正确但业务规则不允许。
- `429`：限流，请稍后重试。
- `500/503`：商城服务内部错误或暂时不可用。

### 3.6 通用错误码

| 错误码 | 含义 | 调用方建议 |
|---|---|---|
| `SUCCESS` | 成功 | 记录结果 |
| `ACCEPTED` | 已受理，待处理 | 通过结果查询接口查询 |
| `INVALID_ARGUMENT` | 参数缺失/格式错误 | 修正参数后再提交 |
| `AUTH_FAILED` | 认证或签名失败 | 检查签名、时间戳、密钥 |
| `PERMISSION_DENIED` | 无权限访问该小区/接口 | 联系双方管理员核对授权 |
| `COMMUNITY_NOT_MAPPED` | 小区未建立映射 | 由商城侧完成小区映射后重试 |
| `MEMBER_NOT_LINKED` | 会员未关联 | 先提交会员同步，或处理关联冲突 |
| `MEMBER_CONFLICT` | 会员关联冲突 | 转人工核验，不自动合并账户 |
| `EVENT_ID_CONFLICT` | 同一事件 ID 对应不同内容 | 停止自动重试，检查调用方数据 |
| `ORDER_ID_CONFLICT` | 同一业务单号出现不允许的业务冲突 | 检查缴费业务状态与单号 |
| `DUPLICATE_EVENT` | 同一事件已处理 | 返回既有处理结果，不重复发放积分 |
| `COMMUNITY_DISABLED` | 小区积分奖励已关闭 | 记录为不发奖结果，不重复重试 |
| `RULE_NOT_CONFIGURED` | 奖励规则未配置 | 联系商城管理员配置规则 |
| `INVALID_PAYMENT_STATE` | 缴费状态不符合要求 | 核对物业缴费状态 |
| `PROCESSING` | 正在处理中 | 延迟后查询结果 |
| `RETRYABLE_ERROR` | 暂时性错误 | 按重试策略重试 |
| `NON_RETRYABLE_ERROR` | 不可自动重试的业务错误 | 修正数据或人工处理 |

---

## 4. 接口清单

V1.0 建议只提供以下 5 类接口。物业方只需要在现有业务节点调用，不需要实现反向回调服务器。

| 编号 | 方法与路径 | 调用方向 | 用途 | 优先级 |
|---|---|---|---|---|
| API-01 | `POST /communities/sync` | 物业 → 商城 | 批量同步/登记小区基础信息 | 必需 |
| API-02 | `POST /members/sync` | 物业 → 商城 | 会员信息同步与关联 | 必需 |
| API-03 | `POST /payments/events` | 物业 → 商城 | 提交缴费成功、撤销/退款等业务事件 | 必需 |
| API-04 | `GET /events/{event_id}` | 物业 → 商城 | 查询某业务事件处理结果 | 必需 |
| API-05 | `GET /members/{property_member_id}/link-status` | 物业 → 商城 | 查询会员关联状态 | 建议 |

如果小区数据量较少、且小区映射只由商城管理员手工配置，API-01 可以不开发，物业方工作量会进一步减少。首期不要求物业推送完整房屋清单，除非积分资格明确依赖房屋关系。

---

## 5. API-01 小区同步（可选）

### 5.1 用途

物业方在新增小区、更新小区名称或停用小区时调用。若小区映射由商城管理员手工维护，可省略本接口，物业方无需为此开发。

### 5.2 请求

`POST /open-api/property/v1/communities/sync`

```json
{
  "property_tenant_id": "tenant_001",
  "communities": [
    {
      "property_community_id": "community_1024",
      "community_name": "示例花园",
      "status": "ACTIVE",
      "updated_at": "2026-10-20T08:00:00Z"
    }
  ]
}
```

字段规则：

| 字段 | 必需 | 说明 |
|---|---:|---|
| `property_tenant_id` | 是 | 已登记的物业平台/运营主体标识 |
| `communities` | 是 | 数组，建议每批不超过 100 条 |
| `property_community_id` | 是 | 物业侧稳定小区 ID |
| `community_name` | 是 | 小区名称，仅用于展示/核对，不作为唯一键 |
| `status` | 是 | `ACTIVE` 或 `INACTIVE` |
| `updated_at` | 是 | 物业侧更新时间，ISO 8601 |

### 5.3 响应

```json
{
  "code": "SUCCESS",
  "message": "已接收小区信息",
  "request_id": "req_001",
  "data": {
    "items": [
      {
        "property_community_id": "community_1024",
        "result": "RECEIVED",
        "mall_community_id": null,
        "mapping_status": "PENDING_MAPPING"
      }
    ]
  }
}
```

`RECEIVED` 仅表示信息已接收；`PENDING_MAPPING` 表示商城仍需完成映射，映射完成前该小区的积分奖励请求会被拒绝处理。

### 5.4 注意事项

- 不允许仅凭名称自动合并两个小区。
- `INACTIVE` 不应删除历史映射和历史积分记录。
- 已停用小区提交新的奖励事件时应按明确业务规则拒绝发奖或进入人工核查；默认建议停止新奖励。

---

## 6. API-02 会员同步与关联

### 6.1 用途

物业方在业主创建、手机号更新或必要的会员资料变更时调用。为减少物业方工作量，只提交商城会员匹配与积分业务必需的最小字段，不要求上传完整业主档案或全部房屋资料。

### 6.2 请求

`POST /open-api/property/v1/members/sync`

```json
{
  "property_tenant_id": "tenant_001",
  "property_community_id": "community_1024",
  "members": [
    {
      "property_member_id": "owner_8891",
      "mobile": "+8613800000000",
      "display_name": "张先生",
      "status": "ACTIVE",
      "updated_at": "2026-10-20T08:05:00Z"
    }
  ]
}
```

字段规则：

| 字段 | 必需 | 说明 |
|---|---:|---|
| `property_tenant_id` | 是 | 物业平台标识 |
| `property_community_id` | 是 | 该会员关系对应的小区 |
| `members` | 是 | 数组，建议每批不超过 100 条 |
| `property_member_id` | 是 | 物业侧稳定业主/会员 ID |
| `mobile` | 条件必需 | 手机号；若手机号不可用，应通过另行约定的身份核验流程处理 |
| `display_name` | 否 | 展示名称，尽量避免提交无关个人信息 |
| `status` | 是 | `ACTIVE` 或 `INACTIVE` |
| `updated_at` | 是 | 物业侧更新时间，ISO 8601 |

手机号必须按双方约定的国际格式规范化。生产日志不得记录完整手机号；可记录脱敏值或不可逆摘要。

### 6.3 响应

```json
{
  "code": "SUCCESS",
  "message": "会员同步请求已处理",
  "request_id": "req_002",
  "data": {
    "items": [
      {
        "property_member_id": "owner_8891",
        "result": "LINKED",
        "mall_user_id": "mall_user_12345",
        "link_status": "LINKED"
      }
    ]
  }
}
```

`result` 可取：

- `LINKED`：已关联商城会员。
- `CREATED_AND_LINKED`：按双方约定的策略创建商城会员并完成关联。
- `PENDING_VERIFICATION`：需要额外身份核验。
- `CONFLICT`：与现有会员关联冲突，不自动合并。
- `REJECTED`：数据校验失败或业务不允许。

### 6.4 会员匹配规则

1. 首选已建立的 `(property_tenant_id, property_member_id)` 关联记录。
2. 对尚未关联的记录，可使用规范化手机号辅助匹配商城账户。
3. 如果手机号匹配到唯一商城账户，且不违反账户绑定规则，可建立关联。
4. 如果匹配到多个候选账户、手机号不一致、物业会员 ID 已绑定到另一个商城用户，必须返回 `CONFLICT` 或 `PENDING_VERIFICATION`，不得自动合并或覆盖关联。
5. 手机号变更不能自动把物业会员从一个商城账户转绑到另一个账户；应走有审计记录的核验流程。
6. 同一物业会员可能属于多个小区。会员主关联按物业租户和物业会员 ID 建立；小区关系单独维护，不应因某个小区解绑而删除全局会员关联。

### 6.5 会员同步的时序建议

- 物业在创建业主或手机号更新后推送会员信息。
- 如果缴费事件先于会员同步到达，商城返回 `MEMBER_NOT_LINKED`，物业可以先同步会员后重试缴费事件。
- 不建议商城在会员信息不完整时，仅凭缴费事件里的手机号自动创建并绑定会员。
- 若业务要求用户首次通过小程序手机号快捷登录后才完成绑定，应由商城登录流程完成身份核验，并在登录成功后建立关联；物业 API 返回待关联状态即可。

---

## 7. API-03 缴费业务事件（核心接口）

### 7.1 设计说明

一个接口承载缴费状态事件，减少物业方开发多个接口的成本。V1.0 事件类型：

- `PAYMENT_SUCCEEDED`：物业费已确认成功。
- `PAYMENT_REVERSED`：原缴费已撤销或退款，需按双方确定的冲正规则处理。

不应通过再次发送 `PAYMENT_SUCCEEDED` 表达退款，也不应直接删除原缴费记录。所有事件都保留历史。

### 7.2 请求

`POST /open-api/property/v1/payments/events`

```json
{
  "property_tenant_id": "tenant_001",
  "property_community_id": "community_1024",
  "property_member_id": "owner_8891",
  "event_id": "evt_20261020_000001",
  "event_type": "PAYMENT_SUCCEEDED",
  "occurred_at": "2026-10-20T08:10:00Z",
  "payment": {
    "property_order_id": "PAY202610200001",
    "payment_type": "ONLINE",
    "business_type": "PROPERTY_FEE",
    "fee_item_code": "B001",
    "payment_status": "SUCCEEDED",
    "amount": "300.00",
    "currency": "CNY",
    "paid_at": "2026-10-20T08:09:30Z",
    "period_start": "2026-01-01",
    "period_end": "2026-06-30"
  },
  "metadata": {
    "source_system": "property-platform",
    "source_version": "1.2"
  }
}
```

> 上例**未传** `billing_months`：周期倍率规则下商城按 `period_start`/`period_end` 用 §7.3.2 自然月闭区间推算月数（本例=6）再命中档位。无起止、仅有 `billing_months` 时用传入月数；两者都有时**以日期推算为准**。

### 7.3 字段定义

| 字段 | 必需 | 说明 |
|---|---:|---|
| `property_tenant_id` | 是 | 物业平台/运营主体标识 |
| `property_community_id` | 是 | 物业小区 ID |
| `property_member_id` | 是 | 物业业主/会员 ID |
| `event_id` | 是 | 事件唯一 ID；重试必须不变 |
| `event_type` | 是 | `PAYMENT_SUCCEEDED` 或 `PAYMENT_REVERSED` |
| `occurred_at` | 是 | 物业业务事件发生时间 |
| `payment.property_order_id` | 是 | 原始物业缴费业务单号 |
| `payment.payment_type` | 是 | `ONLINE` 或 `OFFLINE` |
| `payment.business_type` | 是 | 业务大类；当前固定为 `PROPERTY_FEE`（物业缴费业务）。细费项见 `fee_item_code`，二者勿混用 |
| `payment.fee_item_code` | 条件 | **V1.2**：费项类型。建议成功事件始终传入；缺省按 `B001`。枚举见 §7.3.1 |
| `payment.payment_status` | 是 | 成功事件必须为 `SUCCEEDED`；撤销事件按规则传 `REVERSED` 或 `REFUNDED` |
| `payment.amount` | 是 | 金额，十进制字符串，两位小数，不能使用浮点数 |
| `payment.currency` | 是 | 固定 `CNY` |
| `payment.paid_at` | 成功事件必需 | 实际缴费成功时间；线下缴费为物业确认收款时间 |
| `payment.period_start` | 条件 | **V1.2**：应收开始日期 `YYYY-MM-DD`（闭区间起点）。周期倍率规则下与 `period_end` 成对必填，或改传 `billing_months`。见 §7.3.2 |
| `payment.period_end` | 条件 | **V1.2**：应收结束日期 `YYYY-MM-DD`（闭区间终点）。须 ≥ `period_start` |
| `payment.billing_months` | 条件 | 开票/应收覆盖月数，正整数。**有 `period_start`+`period_end` 时可不传**（商城按 §7.3.2 推算）；无日期且规则为周期倍率时必填。见 §7.3.3 |
| `payment.reversal_of_order_id` | 撤销时必需 | 指向原始缴费业务单号 |
| `metadata.source_system` | 否 | 来源系统标识 |
| `metadata.source_version` | 否 | 调用方接口版本 |

**金额口径必须统一：**`amount` 是物业系统确认的、**针对本事件 `fee_item_code` 的、可参与赠积分计算的实收金额**，不包含双方明确排除的滞纳金、押金或其他未约定奖励的收费项目。`business_type` 仍为 `PROPERTY_FEE`。一次收银同时含物业费与车位费时：可拆成多条 `payments/events`（`B001`/`B002` 各一条，不同 `event_id`，建议不同 `property_order_id` 或稳定后缀）；**或**合为一条并传 `fee_item_code=MUITI`，`amount` 为可奖励的合并实收合计。不得由商城根据含滞纳金/押金等的混合总金额猜测可奖励金额。

**禁止字段：** 请求体不得包含 `points` / `reward_points` / `points_granted` 等「应由商城计算」的字段；若传入，商城返回 `400 INVALID_ARGUMENT` 并拒绝处理。积分由商城按小区有效规则，结合 `amount`、应收周期（或 `billing_months`）、费项等计算。

#### 7.3.1 费项类型 `fee_item_code`

| 码值 | 含义 |
|---|---|
| `B001` | 物业费 |
| `B002` | 车位费 |
| `MUITI` | 物业费与车位费**合并项**（一笔事件、一份可奖励实收合计） |

- 大小写敏感，仅允许上表枚举；非法值返回 `400 INVALID_ARGUMENT`。
- 未传时商城按 `B001` 处理（兼容旧调用方）。
- `MUITI` 与「拆成 B001+B002 两条」二选一即可；幂等键含 `fee_item_code`，勿对同一笔实收既传 `MUITI` 又拆传 B001/B002（否则可能重复发分）。
- 本阶段各费项默认适用**同一小区积分规则**（`MUITI` 按合并 `amount` 命中档位）；若后续按费项分档，商城规则配置升级后另行通知，字段本身不再变更。
- `PAYMENT_REVERSED` 可不传；若传须与原成功事件一致或由商城忽略并以原单为准。

#### 7.3.2 应收起止 `period_start` / `period_end`

- 格式：日历日 `YYYY-MM-DD`（**不要**传带时区的长日期时间，避免跨日争议）。
- 语义：本笔缴费对应的**应收账期闭区间**（含首尾月）。
- 成对规则：只传其一 → `400 INVALID_ARGUMENT`；都未传则视为「无账期日期」（见 §7.3.3）。
- `period_end` &lt; `period_start` → `400 INVALID_ARGUMENT`。

**月数推算（双方必须一致）：** 按自然月闭区间计数：

```text
billing_months = (year_end - year_start) * 12 + (month_end - month_start) + 1
```

示例：

| period_start | period_end | 推算月数 |
|---|---|---:|
| `2026-01-01` | `2026-06-30` | 6 |
| `2026-01-01` | `2026-12-31` | 12 |
| `2026-07-01` | `2026-09-30` | 3 |

#### 7.3.3 与 `billing_months`、规则模式的配合

商城小区规则支持两类（后台配置，物业不传积分数）：

| 规则模式 | 无周期字段时 | 有 `period_start`+`period_end` | 仅有 `billing_months` |
|---|---|---|---|
| 统一积分/元（现网） | 按 `amount × points_per_yuan` 取整发分 | 建议仍传，便于对账；**不强制**参与倍率 | 可忽略或仅落库 |
| 按缴清周期倍率 | **默认按现网** `amount × points_per_yuan` 发分（兼容旧调用；后台可改为不发分/默认倍率） | 用 §7.3.2 推算月数后命中档位 | 用该月数命中档位 |

**合同默认档位（实缴金额 × 倍率后向下取整；1 积分抵扣 1 元现金）：**

| 一次性缴清周期 | 月数 | 赠送比例 |
|---|---|---|
| 不足半年 | 1～5 | 1 : 1（×1.0） |
| 半年 | 6～11 | 1 : 1.2（×1.2） |
| 一年及以上 | ≥12 | 1 : 1.5（×1.5） |

> 积分使用期限 1 年：属商城账户侧业务规则，不由本事件接口字段表达；过期清零策略由商城另行说明。

**优先级（同时传入日期与月数时）：**

1. 以 `period_start` / `period_end` 推算的月数为准参与算分；
2. 若传入的 `billing_months` 与推算值不一致，商城**仍按日期推算发分**，并在事件处理记录中保留双方数值供对账（不因此拒绝整单，除非联调约定升级为严格校验）；
3. 无日期仅有 `billing_months` → 用传入月数；
4. 周期倍率规则下三者皆无 → **按规则行的 `points_per_yuan` 走现网算法**（与 V1.1 一致；后台若配置 `on_unknown_months=REJECT` 则不发分）。

旧调用方完全不传 V1.2 新字段：行为与 V1.1 一致（金额 × 积分/元）。

### 7.4 成功响应：已完成

```json
{
  "code": "SUCCESS",
  "message": "缴费事件处理完成",
  "request_id": "req_003",
  "data": {
    "event_id": "evt_20261020_000001",
    "event_status": "SUCCEEDED",
    "property_order_id": "PAY202610200001",
    "reward_status": "GRANTED",
    "points_granted": 3000,
    "mall_points_balance": 8300,
    "processed_at": "2026-10-20T08:10:02Z"
  }
}
```

### 7.5 已受理响应：仍在处理

```json
{
  "code": "ACCEPTED",
  "message": "事件已受理，正在处理",
  "request_id": "req_003",
  "data": {
    "event_id": "evt_20261020_000001",
    "event_status": "PROCESSING",
    "property_order_id": "PAY202610200001"
  }
}
```

物业收到 `ACCEPTED` 或网络超时，不能推断积分已成功或失败，应使用 API-04 查询最终结果。

### 7.6 不发奖但业务已受理的结果

例如小区积分奖励开关关闭时，缴费事实仍应被记录，但不发积分：

```json
{
  "code": "SUCCESS",
  "message": "缴费事件已记录，小区当前未启用积分奖励",
  "request_id": "req_003",
  "data": {
    "event_id": "evt_20261020_000001",
    "event_status": "SUCCEEDED",
    "property_order_id": "PAY202610200001",
    "reward_status": "NOT_GRANTED",
    "reason": "COMMUNITY_DISABLED",
    "points_granted": 0
  }
}
```

注意：`reward_status=NOT_GRANTED` 是一个已完成的业务结果，不是系统错误，不应无限重试。

### 7.7 事件类型及处理规则

| 事件 | 处理要求 |
|---|---|
| `PAYMENT_SUCCEEDED` | 验证小区、会员、业务单号、缴费状态和金额；**由商城**按有效规则版本计算积分并入账（调用方不传积分数） |
| `PAYMENT_REVERSED` | 查找原缴费与原奖励流水，按已确认的冲正规则生成反向积分流水；不删除原流水 |
| 同一 `event_id`、相同内容再次提交 | 返回已保存的原处理结果，不重复发放积分 |
| 同一 `event_id`、内容不同 | 返回 `409 EVENT_ID_CONFLICT`，停止自动重试 |
| 不同 `event_id`、相同订单再次提交成功事件 | 检查订单与奖励业务唯一约束，不得重复发奖 |
| 会员未关联 | 返回 `MEMBER_NOT_LINKED`，先完成会员同步后再重试 |
| 小区未映射 | 返回 `COMMUNITY_NOT_MAPPED`，不得入账 |
| 接口暂时不可用 | 物业使用相同业务事件和相同业务内容重试 |

### 7.8 关于撤销、退款与冲正

为保证账务一致性，`PAYMENT_REVERSED` 的接口结构可以预留，但**冲正业务必须先确定可执行规则**：

- 全额退款：撤销该笔缴费对应的全部奖励积分。
- 部分退款：按双方确定的公式计算应冲回积分，并处理取整差异。
- 原奖励积分已经被消费：商城积分可能出现负余额限制或其他业务冲突，需要明确处理方式。
- 原奖励尚未成功：撤销事件应与原事件状态进行协调，不能产生无来源的扣分。
- 同一撤销事件重复提交：只能冲正一次。

若本期没有时间完成完整退款规则，建议 V1.0 先正式支持 `PAYMENT_SUCCEEDED`，对 `PAYMENT_REVERSED` 返回 `NON_RETRYABLE_ERROR` / `REVERSAL_NOT_ENABLED` 并转人工处理，不能接收后静默忽略。是否将退款冲正纳入本期范围需在开发前明确。

---

## 8. API-04 业务事件处理结果查询

### 8.1 请求

`GET /open-api/property/v1/events/{event_id}`

查询某个事件的最终处理状态。`event_id` 是物业生成并持久保存的事件 ID。

### 8.2 响应示例

```json
{
  "code": "SUCCESS",
  "message": "查询成功",
  "request_id": "req_004",
  "data": {
    "event_id": "evt_20261020_000001",
    "event_type": "PAYMENT_SUCCEEDED",
    "event_status": "SUCCEEDED",
    "property_order_id": "PAY202610200001",
    "reward_status": "GRANTED",
    "points_granted": 3000,
    "processed_at": "2026-10-20T08:10:02Z",
    "error_code": null,
    "error_message": null
  }
}
```

### 8.3 状态定义

| `event_status` | 含义 | 是否应重试 |
|---|---|---|
| `RECEIVED` | 已收到，尚未处理 | 否；稍后查询 |
| `PROCESSING` | 正在处理 | 否；稍后查询 |
| `SUCCEEDED` | 事件处理完成 | 否 |
| `FAILED_RETRYABLE` | 系统暂时失败，可重试 | 是，按退避策略 |
| `FAILED_FINAL` | 业务校验失败或不可自动恢复 | 否；修正数据或人工处理 |

`reward_status` 可取：

- `GRANTED`：积分已成功入账。
- `NOT_GRANTED`：事件完成但按规则不发奖。
- `PENDING`：尚未形成最终奖励结果。
- `REVERSED`：原奖励已完成冲正。
- `NOT_APPLICABLE`：该事件不涉及积分奖励。

状态查询必须返回商城已持久化的结果，不得仅返回当前内存中的临时状态。

---

## 9. API-05 会员关联状态查询

### 9.1 请求

`GET /open-api/property/v1/members/{property_member_id}/link-status?property_community_id=community_1024`

### 9.2 响应示例

```json
{
  "code": "SUCCESS",
  "message": "查询成功",
  "request_id": "req_005",
  "data": {
    "property_tenant_id": "tenant_001",
    "property_member_id": "owner_8891",
    "property_community_id": "community_1024",
    "link_status": "LINKED",
    "mall_user_id": "mall_user_12345",
    "updated_at": "2026-10-20T08:12:00Z"
  }
}
```

`link_status` 可取：

- `LINKED`
- `PENDING_VERIFICATION`
- `CONFLICT`
- `NOT_FOUND`
- `INACTIVE`

接口不得返回商城账户密码、登录凭证、完整敏感资料或不必要的个人信息。

---

## 10. 幂等与数据一致性要求

本章是双方必须遵守的行为约定，不只是实现建议。

### 10.1 两层幂等

**第一层：事件幂等**

唯一键建议为：

`property_tenant_id + event_id`

同一事件 ID 再次提交时：

- 内容一致：返回原事件处理结果。
- 内容不同：返回 `409 EVENT_ID_CONFLICT`。
- 不得因重试产生第二笔积分流水。

**第二层：缴费奖励幂等**

针对一笔缴费成功奖励，建立唯一业务约束，建议逻辑键为：

`property_tenant_id + property_order_id + reward_type`  
（V1.2 起建议逻辑键包含费项：`… + fee_item_code`，缺省费项视为 `B001`）

其中 `reward_type` 为 `PROPERTY_FEE_REWARD`。

即使物业错误地为同一缴费单生成了两个不同的 `event_id`，商城也不得重复发放同一笔奖励。  
**一单多费项**须拆事件，并保证每条事件的业务唯一键不同（推荐不同 `property_order_id`，或同单号但不同 `fee_item_code` 且商城按含费项的唯一键防重）。

### 10.2 事务边界

商城处理缴费奖励时，以下动作应在同一数据库事务内完成，或通过具有等效原子性保障的实现完成：

1. 保存/锁定事件处理记录。
2. 校验订单及奖励业务唯一性。
3. 读取适用的小区开关与积分规则。
4. 创建积分流水。
5. 更新积分余额。
6. 保存最终事件处理状态及奖励结果。

不能出现“余额已增加但流水不存在”或“流水成功但余额未更新”的部分成功状态。若商城现有积分模型无法在同一事务中完成，应增加可靠的本地事务/账务处理机制，不可仅靠应用层先后调用两个接口。

### 10.3 规则变更与历史订单

- 物业缴费事件的 `paid_at` 表示业务发生时间。
- 商城应明确按“缴费发生时有效规则”还是“商城接收事件时有效规则”计算奖励。推荐在首期约定：**使用商城确认的缴费业务有效时间对应的奖励规则**；若商城无法可靠回溯历史规则，则必须在规则变更时保存版本，并在事件记录中保存实际使用的规则版本。
- 规则变更不应自动重新计算已经完成的历史奖励。
- 每次奖励记录应保存规则版本、奖励金额口径、计算结果和来源业务单号；V1.2 起还应保存（若有）`fee_item_code`、`period_start`、`period_end`、实际用于算分的 `billing_months` 与倍率。

### 10.4 处理时序

推荐处理逻辑：

1. 完成认证、签名、时间戳与 nonce 校验。
2. 校验 JSON、必填字段与数据格式。
3. 检查 `event_id` 是否已存在。
4. 检查小区映射、会员关联、业务单号和缴费状态。
5. 按事务约束执行奖励入账或记录不发奖结果。
6. 持久化事件最终状态。
7. 返回结果；如果请求超时，调用方通过事件查询接口确认。

如果响应在网络中丢失，物业方必须查询原 `event_id`，不得生成新事件再次触发奖励。

### 10.5 物业侧建议的最小本地记录

为实现可靠重试，物业系统至少应能记录：

- `event_id`
- `property_order_id`
- `event_type`
- 请求内容摘要
- 首次提交时间、最近提交时间、重试次数
- 最近一次 HTTP 状态码和业务码
- 商城最终 `event_status`、`reward_status`、`points_granted`

物业方无需建设通用消息平台。可以复用现有任务调度/重试机制；如果没有，则建立简单的待发送记录表或可靠任务队列。

---

## 11. 重试与超时策略

### 11.1 调用方重试

适合自动重试的情况：

- 连接超时、DNS/网络失败。
- HTTP `429`、`500`、`503`。
- `code=RETRYABLE_ERROR`。
- 已收到 `202 ACCEPTED` 时不重提新事件，而是查询状态。

建议重试间隔：5 秒、15 秒、60 秒、5 分钟、15 分钟，之后转入待处理队列或人工告警。具体间隔可按双方基础设施调整。

不应自动重试：

- `400 INVALID_ARGUMENT`
- `401 AUTH_FAILED`
- `403 PERMISSION_DENIED`
- `409 EVENT_ID_CONFLICT`
- `422` 业务校验错误
- `MEMBER_CONFLICT`
- `COMMUNITY_NOT_MAPPED`

修复数据后重发时，若属于原业务事件，保留原 `event_id`；如果业务事实本身发生了新变化，应按新事件建模，不可修改旧事件内容后复用旧 ID。

### 11.2 超时建议

- 连接超时：3 秒。
- 读取超时：10 秒。
- 若商城可能进行异步处理，快速返回 `202`，再通过查询接口获取结果。
- 超时后不允许直接认定失败；必须查询原事件结果。

---

## 12. 安全与隐私要求

1. 全部接口只允许 HTTPS，生产环境使用有效 TLS 证书。
2. 每个物业接入方分配独立 `client_id`、密钥和权限范围。
3. 密钥按环境隔离并可轮换、吊销。
4. 使用 HMAC-SHA256 签名，校验时间戳、nonce 和签名，防止伪造与重放。
5. 为不同物业租户配置接口和小区访问权限，不能仅相信请求体里的 `property_tenant_id`。
6. 生产环境优先启用 IP 白名单；如物业出口 IP 不固定，须采用其他经双方认可的网络安全措施。
7. 使用速率限制、异常频率监测和必要的请求体大小限制。
8. 日志不得写入密钥、完整签名密钥材料、密码、登录 token；手机号默认脱敏。
9. 只采集完成会员关联与积分业务所需的最少个人信息。
10. 对会员冲突、人工解绑、手机号变更、退款冲正等高风险操作保留操作人、时间、原因和变更前后摘要。
11. 对错误响应避免泄露内部 SQL、堆栈、服务器路径或其他租户数据。
12. 所有接口都要验证调用方是否拥有请求小区的权限，防止跨小区越权。

---

## 13. 监控、对账与运维

### 13.1 必须记录的关联字段

建议日志与业务记录至少可按以下字段关联：

- `property_tenant_id`
- `property_community_id`
- `property_member_id`
- `property_order_id`
- `event_id`
- `request_id`
- `event_status`
- `reward_status`
- `points_granted`
- `error_code`
- `received_at`、`processed_at`

日志中手机号必须脱敏。不得只用 `request_id` 作为业务幂等键，因为每次 HTTP 重试的 request ID 可以不同。

### 13.2 对账机制

V1.0 至少提供可按日期、小区和物业业务单号查询的后台/运维查询能力，核对：

1. 物业提交的缴费成功笔数。
2. 商城接收的缴费事件笔数。
3. 已发奖笔数与总积分。
4. 按规则未发奖笔数及原因。
5. 失败、处理中及长期未完成事件。
6. 已撤销/退款的原订单与积分冲正状态。

如果短期没有开发对账页面，至少要有可导出的后台查询/数据库运维报表，但不得把直接查询生产数据库作为物业方的日常操作方式。

### 13.3 告警建议

以下情况应可查询并触发告警：

- 事件连续重试仍失败。
- 事件长时间处于 `PROCESSING`。
- 同一订单出现奖励唯一约束冲突。
- 会员冲突率异常上升。
- 小区映射缺失或奖励规则未配置。
- 商城积分流水与余额核对失败。
- 物业推送量突然下降或接口错误率上升。

---

## 14. 小程序二维码与积分展示的边界

渠道二维码不需要物业系统自己生成。商城后台负责：

1. 生成目标小程序的渠道专属二维码。
2. 保存渠道 ID、小区映射（若适用）、二维码状态与创建时间。
3. 提供二维码下载。
4. 在小程序入口解析渠道参数并记录归因。

物业方只需要下载二维码并制作宣传材料，不需要调用微信二维码接口。

用户扫码后的积分展示流程：

1. 用户进入目标小程序。
2. 用户完成微信/手机号快捷登录。
3. 商城根据已核验的会员关联记录定位商城会员。
4. 从商城积分账户读取实时余额。
5. 如果关联状态冲突或待核验，不显示其他会员积分，也不自动把积分转到当前账户。

二维码渠道归因与物业业主资格验证是两个不同维度，不应通过渠道码自动授权会员关系。

---

## 15. 测试与验收用例

| 编号 | 场景 | 预期结果 |
|---|---|---|
| T01 | 已映射小区、已关联会员、线上缴费成功 | 商城按规则发奖并生成流水 |
| T02 | 已映射小区、已关联会员、线下缴费成功 | 与线上缴费走同一奖励逻辑 |
| T03 | 小区奖励开关关闭 | 记录业务事件，积分为 0，返回 `NOT_GRANTED` |
| T04 | 小区尚未映射 | 返回 `COMMUNITY_NOT_MAPPED`，不得发奖 |
| T05 | 会员尚未关联 | 返回 `MEMBER_NOT_LINKED`，不得发奖 |
| T06 | 相同 event_id、相同请求体重复提交 | 返回原结果，不重复发奖 |
| T07 | 相同 event_id、不同请求体 | 返回 `409 EVENT_ID_CONFLICT` |
| T08 | 不同 event_id、同一缴费单重复成功事件 | 依赖订单级唯一约束，不重复发奖 |
| T09 | 请求已处理但响应丢失 | 查询原 event_id 可获得最终结果 |
| T10 | 签名错误或时间戳过期 | 拒绝请求，不写入业务记录 |
| T11 | 重放同一 nonce | 拒绝请求 |
| T12 | 一个业主关联多个小区 | 不因小区关系覆盖或删除全局会员关联 |
| T13 | 手机号匹配到多个商城会员 | 返回冲突/待核验，不自动合并 |
| T14 | 商城积分服务暂时失败 | 事件保持可追踪，可安全重试，不出现部分入账 |
| T15 | 退款/撤销事件 | 仅在冲正规则启用后按原奖励记录冲正一次 |
| T16 | 跨租户访问其他小区 | 返回权限错误，不泄露数据 |

---

## 16. 2.5 周实施安排

| 时间 | 商城侧 | 物业侧 | 阶段交付 |
|---|---|---|---|
| D1–D2 | 确定商城小区映射、会员关联、积分规则与接口契约 | 提供物业小区 ID、会员 ID、缴费单号及状态定义；确认调用节点 | 冻结接口字段和业务口径 |
| D3 | 完成接口骨架、认证签名与模拟数据 | 按接口契约开发调用封装 | 双方可进行联调 |
| D4–D7 | 开发会员同步、缴费事件、积分事务与幂等、结果查询、二维码 | 在现有会员变更与缴费成功/撤销节点调用 API；记录发送结果并支持重试 | 核心功能完成 |
| D8–D9 | 提供测试环境与处理日志 | 使用真实测试业务数据联调 | 主链路打通 |
| D10–D11 | 修复接口、积分一致性和权限问题 | 修复数据映射、调用与重试问题 | 核心测试通过 |
| D12–D13 | 预发布、验收、交付接口与运维说明 | 配合验收及生产网络/证书配置 | 具备上线条件 |

排期成立的前提：物业方能在 D3 左右提供可联调接口或稳定的模拟调用程序；若物业侧需要修改多个微服务、审批发布窗口较长或缺少可用测试环境，必须在 D2 重新估算排期。

---

## 17. 双方需要最终确认的业务事项

只确认会改变业务结果的事项，不要求物业方确认商城内部技术实现。

1. **积分赠送口径**：按实收物业费金额还是其他金额计算；滞纳金、押金等是否排除；取整规则是什么。
2. **规则归属（已建议默认）**：由商城统一配置并执行各小区开关与赠送比例；物业只传缴费事实。若需改由物业维护规则，须另签附录（不推荐）。
3. **会员关联**：是否同意以物业稳定会员 ID 建立映射，手机号仅用于辅助匹配与核验。
4. **线下缴费时点**：物业工作人员录入后立即视为成功，还是经复核后才提交奖励事件。
5. **退款/撤销**：本期是否必须支持自动冲正；部分退款与积分已消费时如何处理。
6. **小区映射维护方式**：商城后台手工维护，还是物业通过 API 同步；首期建议少量小区由商城后台手工维护。
7. **会员首次进入小程序**：如果物业会员尚未同步或手机号冲突，采用待核验流程，不自动合并账户。
8. **接口可用性与联调条件**：物业测试环境、出口 IP、测试账号、测试小区和测试缴费单；物业侧调用封装与重试表就绪时间。

---

## 18. V1.1 明确不做的事项

为控制工期，除非业务明确要求，本期不做：

- 不要求物业重构内部微服务架构（仅在既有节点增加调用与发送记录即可）。
- 不让物业直接写入商城数据库或积分账户。
- 不要求物业部署消息中间件或实现商城回调接收服务。
- 不同步完整房屋、合同、账单历史等非必要数据。
- 不把渠道二维码作为身份验证凭据。
- 不自动合并存在冲突的商城会员。
- 不通过删除积分流水处理退款或撤销。
- 不接受物业传入积分数绕过商城规则。
- 不把“HTTP 200”直接等同于积分成功，必须以 `event_status` / `reward_status` 为准。
- 不复用商城旧接口 `thirdMobileLoginOrRegister` / `syncThirdPoints`。

---

## 19. 联调前检查清单

- [ ] 双方确认 `property_tenant_id`、`property_community_id`、`property_member_id`、`property_order_id` 的来源和稳定性。
- [ ] 商城侧完成小区映射与接入方权限配置。
- [ ] 双方确认金额口径、赠送比例、取整规则和规则生效时间。
- [ ] 双方确认 `fee_item_code`（B001/B002/MUITI）、应收起止日期格式与自然月闭区间月数算法；确认周期倍率规则下字段必填策略。
- [ ] 双方确认会员冲突和手机号变更处理流程。
- [ ] 双方确认缴费成功、线下缴费确认、退款/撤销的状态定义。
- [ ] 商城提供测试 Base URL、`client_id`、`key_id` 与测试密钥的安全交付方式。
- [ ] 双方完成签名样例与错误签名测试。
- [ ] 物业方实现原 `event_id` 重试与结果查询，不因超时生成新事件。
- [ ] 商城验证事件级和订单级双层幂等。
- [ ] 商城验证积分余额、积分流水和事件状态的一致性。
- [ ] 双方准备至少两个测试小区、线上缴费和线下缴费样例。
- [ ] 生产发布前完成验收、日志、告警和回滚检查。

---

## 附录 A：推荐的标准业务事件样例

### A.1 线上物业缴费成功（物业费 · 半年账期）

```json
{
  "property_tenant_id": "tenant_001",
  "property_community_id": "community_1024",
  "property_member_id": "owner_8891",
  "event_id": "evt_online_0001",
  "event_type": "PAYMENT_SUCCEEDED",
  "occurred_at": "2026-10-20T08:10:00Z",
  "payment": {
    "property_order_id": "PAY_ONLINE_0001",
    "payment_type": "ONLINE",
    "business_type": "PROPERTY_FEE",
    "fee_item_code": "B001",
    "payment_status": "SUCCEEDED",
    "amount": "300.00",
    "currency": "CNY",
    "paid_at": "2026-10-20T08:09:30Z",
    "period_start": "2026-01-01",
    "period_end": "2026-06-30",
    "billing_months": 6,
    "reversal_of_order_id": null
  }
}
```

### A.2 线下车位费缴费成功（全年账期）

```json
{
  "property_tenant_id": "tenant_001",
  "property_community_id": "community_1024",
  "property_member_id": "owner_8891",
  "event_id": "evt_offline_0001",
  "event_type": "PAYMENT_SUCCEEDED",
  "occurred_at": "2026-10-20T09:20:00Z",
  "payment": {zhuan
    "property_order_id": "PAY_OFFLINE_PARKING_0001",
    "payment_type": "OFFLINE",
    "business_type": "PROPERTY_FEE",
    "fee_item_code": "B002",
    "payment_status": "SUCCEEDED",
    "amount": "500.00",
    "currency": "CNY",
    "paid_at": "2026-10-20T09:20:00Z",
    "period_start": "2026-01-01",
    "period_end": "2026-12-31",
    "billing_months": 12,
    "reversal_of_order_id": null
  }
}
```

### A.3 全额退款/撤销（仅在启用冲正后使用）

```json
{
  "property_tenant_id": "tenant_001",
  "property_community_id": "community_1024",
  "property_member_id": "owner_8891",
  "event_id": "evt_reverse_0001",
  "event_type": "PAYMENT_REVERSED",
  "occurred_at": "2026-10-21T10:00:00Z",
  "payment": {
    "property_order_id": "PAY_ONLINE_0001",
    "payment_type": "ONLINE",
    "business_type": "PROPERTY_FEE",
    "fee_item_code": "B001",
    "payment_status": "REFUNDED",
    "amount": "300.00",
    "currency": "CNY",
    "paid_at": "2026-10-20T08:09:30Z",
    "reversal_of_order_id": "PAY_ONLINE_0001"
  }
}
```

> 注意：撤销事件中的金额字段在正式联调前必须确定语义。推荐将 `amount` 定义为本次被撤销/退款的金额；原始缴费金额通过 `property_order_id` 查询商城保存的原始事件记录。部分退款需要在接口字段或业务规则中明确，不可含糊使用全额退款样例。

---

## 附录 B：商城现网落地映射（实现附录）

对外路径仍以本文 `/open-api/property/v1/...` 为准。商城 ZeroPHP 无独立 REST 网关时，可用如下映射（细节见落地附录文档）：

| 契约路径 | 建议 ctl/met |
|---|---|
| `POST .../members/sync` | `Open_Member.upsert`（或批量 met） |
| `POST .../payments/events` | `Open_Biz.submitPaymentEvent` |
| `GET .../events/{event_id}` | `Open_Biz.queryEvent` |
| `GET .../members/.../link-status` | `Open_Member.query` |

鉴权：每接入方 `X-Client-Id` 对应商城 `shop_external_channel`（或等价接入表）及 `channel_secret`；签名规则见本文 §3.4。  
入账：调用现有 `User_ResourceModel::points()`，类型建议 credit=16、debit=17；Open 层事务 + `FOR UPDATE`。  
禁止对接旧 `syncThirdPoints`。

更细的表名、状态机与本地联调说明见：`docs/technical-design/物业积分同步开放接口契约 V2.0.md`（**仅作商城实现附录**）。

---

## 修订记录

| 版本 | 日期 | 说明 |
|---|---|---|
| V1.0 | 2026-10-20 | 双方对接契约初稿 |
| V1.1 | 2026-10-20 | 明确双方都开发、商城主责算分；禁传 points；恢复为正式基线；增加现网映射附录 |
| V1.2 | 2026-11-16 | API-03 兼容扩展：`payment.period_start` / `period_end`（应收起止）、`payment.fee_item_code`（B001 物业费 / B002 车位费）；明确与 `billing_months` 优先级、自然月闭区间月数算法、一单多费项拆事件；奖励唯一键建议含费项 |
| V1.2.1 | 2026-11-18 | `fee_item_code` 增加 `MUITI`（物业费+车位费合并项）；允许合并一笔或继续拆 B001/B002；勿对同一实收重复申报 |

---

**文档结束**
