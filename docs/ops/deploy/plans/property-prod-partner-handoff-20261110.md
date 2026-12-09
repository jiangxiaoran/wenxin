# 天山物业 × 商城 · 生产联调交接单（A 站 www）

| 项 | 内容 |
|----|------|
| 日期 | 2026-11-10 |
| 商城环境 | 生产 www · `https://www.wenxinkj.top` |
| 库 | `wfwx` / 站点 `/home/wwwroot/default` |
| 商城侧状态 | Open API health ✅；无签拒绝 ✅；小程序通用入口可后置发版 |

---

## 1. 商城已就绪（请物业核对）

| 参数 | 生产值 |
|------|--------|
| Open API Base | `https://www.wenxinkj.top/open-api/property/v1` |
| Health | `GET /health` → `{"code":"SUCCESS",...}` |
| `channel_code`（跳转） | `10003` |
| `channel_id`（库内，须与 OpenAPI client 一致） | `1003` |
| 跳转验签 `channel_secret` | `e80dfb8a1ab1b501463e93c6496e7a084b68e1efc2909718` |
| `X-Client-Id` | `property_prod_client_ts` |
| `X-Key-Id` | `key_v1` |
| OpenAPI HMAC `secret` | `6f489f8d74761aaed94e179929df325a8cd1045ffa76ffcb` |
| `property_tenant_id` | `541477594512961536` |
| 已映射小区 `property_community_id` | `543049067815972864`（水榭花都）→ 商城小区 `1` |
| 积分规则 | 10 分/元，已启用 |
| 商城出站 bind | `https://tssf.hbzhsq.cn/gateway/boss-enterprise-interface/gateway/mall/member/bind` |
| 商城出站 BOSS `secret-key` | `e2e-sign-secret`（物业提供；商城已配置） |

> 跳转验签密钥 ≠ OpenAPI HMAC ≠ BOSS `secret-key`，三套独立。

---

## 2. Open API 鉴权（物业 → 商城）

请求头必填：

| Header | 说明 |
|--------|------|
| `X-Client-Id` | `property_prod_client_ts` |
| `X-Key-Id` | `key_v1` |
| `X-Timestamp` | Unix 秒（或毫秒，商城兼容） |
| `X-Nonce` | 随机串，防重放 |
| `X-Request-Id` | 请求唯一 ID |
| `X-Signature` | 下方 HMAC-SHA256，小写 hex |
| `Content-Type` | `application/json` |

签名串（`\n` 换行）：

```text
METHOD
REQUEST_PATH
TIMESTAMP
NONCE
REQUEST_ID
SHA256_HEX(raw_body)
```

`REQUEST_PATH` 示例：`/open-api/property/v1/members/sync`  
`X-Signature = HMAC_SHA256(签名串, HMAC_secret)`（hex 小写）

### 主要接口

| 方法 | 路径 | 用途 |
|------|------|------|
| GET | `/open-api/property/v1/health` | 探活（可无签） |
| POST | `/open-api/property/v1/members/sync` | 会员同步 |
| POST | `/open-api/property/v1/payments/events` | 缴费事件推送发积分 |

`property_tenant_id` / 小区 ID 必须与上表一致；`channel` 侧以 client 绑定的 `1003` 为准。

---

## 3. 小程序跳转（物业 → 商城）

| 项 | 值 |
|----|-----|
| 商城小程序 AppId | `wx334b909f5300c622`（以公众平台为准） |
| path | `pages/index/index?...` |
| 必填 query | `channel_code=10003`、`mobile`、`timestamp`、`sign` |
| 强烈建议 | `comm_id=543049067815972864`（完整 ID，勿截断） |
| 验签算法 | 参数名 ASCII 排序 → `k=v&...` → **串尾直接拼** `channel_secret` → **MD5 小写** |
| 时间窗 | ±now - timestamp| ≤ 600 秒 |
| 禁止 | 携带 `points` 等安全猫五参字段 |

示例待签串：

```text
channel_code=10003&comm_id=543049067815972864&mobile=13800000001&timestamp=1730770000e80dfb8a1ab1b501463e93c6496e7a084b68e1efc2909718
```

> 商城小程序「通用渠道入口」若尚未发体验版/正式版，跳转真机可稍候；**Open API 会员同步 / 缴费可先联调**。

---

## 4. 物业侧需确认 / 提供

- [ ] 用上表 OpenAPI 凭证能调通 `health`（无签）与带签 `members/sync`
- [ ] 缴费推送用同一 client；订单号 / event_id 幂等
- [ ] bind 网关对商城出站 IP 放行；`secret-key=e2e-sign-secret` 仍有效（长期建议轮换）
- [ ] 跳转白名单已加商城小程序 AppId
- [ ] 测试手机号、完整 `comm_id`（若还有其它小区，告知商城补 MAPPED）

---

## 5. 联调验收清单

| # | 用例 | 期望 |
|---|------|------|
| P1 | `GET .../health` | `SUCCESS` |
| P2 | 无认证头 POST | `AUTH_FAILED` / 401 |
| P3 | 错 HMAC | `AUTH_FAILED` |
| P4 | `members/sync` 正确租户+小区 | 业务 SUCCESS |
| P5 | 跳转（有体验版后）`channel_code=10003`+签 | 静默登录；业主可 LINKED |
| P6 | 已 LINKED 后推一笔小额 `payments/events` | 事件成功；按 10 分/元发奖 |
| P7 | 重复同一 `event_id` | 幂等，不双发 |

---

## 6. 商城联系人备注

- 渠道名：天山物业（`10003` / `1003`）
- 勿再用联调渠道 `10001` / `wy10001xzy` 打生产
- 新增小区：商城后台「物业集成 → 小区映射」补 MAPPED 即可
