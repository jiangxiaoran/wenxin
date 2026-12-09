# 测试站开放物业联调 · 处理清单

| 项 | 内容 |
|----|------|
| 目标 | 在 **测试站 mall-dev** 提供 Open API，供物业方做数据接口同步测试 |
| 环境 | `http://154.9.226.169:8088` → `/home/wwwroot/mall-dev`（**不是**生产 default/default2） |
| 依据 | `ENV-ISOLATION.md` · `property-integration-full-deploy.md` §5 / §8 · 改动清单 |
| 日期 | 2026-10-26 |

> **当前探测（2026-10-26）**：`GET .../open-api/property/v1/health` 已返回 `SUCCESS`。  
> 说明核心 API 路由与模块已在测试站；对物业开放前仍须完成：**专用密钥、映射/规则、IP 白名单、交接包、受控冒烟**。

---

## 1. 怎么处理（决策摘要）

| 问题 | 做法 |
|------|------|
| 部署到哪 | **仅测试站** `mall-dev:8088`；禁止指向生产域名/生产库 |
| 代码 | 按改动清单增量同步最新物业模块 + 后台（见 §3）；不整包覆盖 |
| 密钥 | **新建联调专用** `client_id` / `key_id` / secret；勿把本地 `property_dev_client`/`dev_only_secret` 当「给物业的正式联调密钥」长期共用（可先用于我方冒烟，交接前轮换） |
| 种子 SQL | 测试站可用最小映射/规则；`002` 类仅作样板，交接密钥应后台新建 |
| 对物业暴露 | Base URL + HMAC 头 + 契约；建议启用 `allowed_ips` |
| 小程序 | **本波次可不发**；物业同步测的是 Open API，不依赖扫码 |
| 压测 | 禁止对测试站跑大规模 `stress`/`grant`；物业侧小流量即可 |

推荐顺序：

```text
① 确认/补齐测试站代码与菜单
② 后台配置：专用 API 密钥 + 小区映射 + 积分规则
③ 我方受控冒烟（health + members/sync + 一笔小额或未关联拒绝）
④ 配 IP 白名单（物业出口 IP）
⑤ 密件交接：URL / client / secret / 契约 / 重试约定
⑥ 物业联调窗口 + 我方后台对账值班
```

---

## 2. 给物业的接入信息（交接包模板）

密件通道发送（勿进群聊明文长期留存）：

```text
环境：商城测试站（非生产）
Base URL：http://154.9.226.169:8088/open-api/property/v1

探活（免鉴权）：
  GET {Base URL}/health
  期望：{"code":"SUCCESS",...}

鉴权头（每请求）：
  X-Client-Id: <联调 client_id>
  X-Key-Id: <联调 key_id>
  X-Timestamp: <Unix 秒>
  X-Nonce: <随机串>
  X-Signature: <HMAC-SHA256 小写 hex>
  Content-Type: application/json

签名规则：见《跨系统集成 API 契约 V1.0》§3.4
契约文档：docs/商城平台 × 物业系统跨系统集成 API 契约 V1.0.md

联调租户 / 小区（与后台映射一致后填写）：
  property_tenant_id: ________
  property_community_id: ________（须已 MAPPED）

主路径：
  POST /communities/sync
  POST /members/sync
  POST /payments/events
  GET  /events/{event_id}
  GET  /members/{property_member_id}/link-status?...

重试约定：
  - 超时 / 不确定：同一业务 event_id 重试（可换 nonce）
  - AUTH_FAILED / EVENT_ID_CONFLICT / INVALID_ARGUMENT：勿盲目重试，先修请求
  - MEMBER_NOT_LINKED：先完成会员关联（手机号匹配或人工），再发缴费

联系人 / 联调窗口：________
出口 IP（我方白名单）：________
```

---

## 3. 我方操作步骤（可勾选）

### 3.1 代码与 SQL（若与本地有差距则执行）

SSH 到 `154.9.226.169`，或本机设 `OPS_SSH_PASS` 后跑既有脚本（需补全近期文件）：

```powershell
# 本机（需 SSH 密码）
$env:OPS_SSH_PASS = '<测试站 root 密码>'
python docs\ops\deploy\dev-env\deploy_property_module.py   # 核心 Open API
python docs\ops\deploy\dev-env\deploy_property_admin.py    # 后台页
python docs\ops\deploy\dev-env\deploy_property_phase4.py   # 渠道码等（可选）
```

手工核对远程应有：

- `shop/modules/property/**`
- `shop/open-api/property/v1/index.php`
- `shop_admin/controllers/Property/**`
- `shop_admin/views/default/Property/Manage/**`（含 `apiClient.php` 等）

库（测试站库，历史脚本曾用本机隧道 `3307/wfwx`——**以实机为准**）：

```bash
# 表结构 / 菜单（可重复执行）
mysql ... < 001_property_integration_tables.sql
mysql ... < 004_admin_menu.sql
mysql ... < 007_admin_menu_api_client.sql   # 若缺「API密钥」菜单
```

- [ ] health 仍为 SUCCESS  
- [ ] 后台能进：**设置 → 物业集成**（六页）

> nginx location `/open-api/property/v1/` 若已存在且 health 通，**不必** reload。

### 3.2 后台配置（联调专用）

登录：`http://154.9.226.169:8088/administrator.php`

1. **API 密钥**  
   - 新建：`client_id` / `key_id` / 强随机 `secret`  
   - `property_tenant_id` 与物业约定一致（如 `tenant_001`）  
   - `channel_id` 绑到测试渠道  
   - `status=ACTIVE`  
   - `allowed_ips`：填物业出口 IP（多个逗号分隔）；联调初期若 IP 未定可先空，**正式联调前务必加上**

2. **小区映射**  
   - 物业 `property_community_id` → 商城 `mall_community_id`  
   - 状态 `MAPPED`、物业侧 `ACTIVE`

3. **积分规则**  
   - 对该 `mall_community_id` 启用；`points_per_yuan` 与契约/业务确认一致（常见验收 10）

4. （可选）准备一个已关联测试会员，便于物业测缴费发奖；或明确告知先测 `MEMBER_NOT_LINKED` / `PENDING_VERIFICATION`

- [ ] 密钥已建且已记录到密件交接单  
- [ ] 映射 + 规则已配

### 3.3 我方冒烟（开放前）

```bash
curl -sS "http://154.9.226.169:8088/open-api/property/v1/health"
```

用**联调密钥**（本机模拟器临时改 `config.json`，测完改回本地）：

```bat
cd docs\ops\property-simulator
rem base_url=http://154.9.226.169:8088
rem client/secret=联调专用
python run_suite.py --only EX00,EX02,T05,T10 --report report-mall-dev-handover.json
rem 立刻把 base_url 改回 http://127.0.0.1:8080
```

| 检查 | 预期 | ☐ |
|------|------|---|
| health | SUCCESS | |
| 坏签名 | AUTH_FAILED | |
| 未知手机号 sync | PENDING_VERIFICATION | |
| 未关联缴费 | MEMBER_NOT_LINKED | |
| （可选）已关联小额 | GRANTED | |

### 3.4 开放与值班

- [ ] 交接包已发物业  
- [ ] 约定联调窗口与回滚联系人  
- [ ] 联调期间后台可查：会员关联、缴费事件  
- [ ] 异常：可先把 client 设非 ACTIVE 止血，无需下代码

---

## 4. 明确不要做的

1. 不要把测试站密钥配进生产，也不要用生产库给物业测。  
2. 不要对测试站跑大规模压测 / grant 刷积分。  
3. 不要整包 rsync `mall-dev`。  
4. 不要覆盖 `*.ini.php` 与 `*/data`。  
5. 模拟器 `config.json` 联调完**必须**改回 `127.0.0.1:8080`。

---

## 5. 联调完成后

- [ ] 评估是否进入生产波次 B（见 `property-integration-full-deploy.md`）  
- [ ] 测试站联调密钥是否轮换/停用  
- [ ] 发布记录补一行（波次 A 对物业开放）

---

## 6. 发布记录（本波次）

```text
日期：
执行人：
health：□
代码同步：□ 无需 / □ 已同步
联调 client_id：
映射小区：
规则：□
冒烟：□
IP 白名单：□
交接时间：
物业联系人：
备注：
```
