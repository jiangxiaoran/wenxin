# 商城侧手工页面验收清单（仅本地）

测完执行：`python _passport_local_toggle.py --restore` 并 `redis-cli -p 6380 -a foobared987 FLUSHDB`

| 项 | 值 |
|----|-----|
| 后台入口 | http://127.0.0.1:8080/administrator.php |
| 账号 | `admin` / `admin123456` |
| 模拟器看板 | http://127.0.0.1:8765 （单接口 / 套件对照） |

基址页面：`http://127.0.0.1:8080/administrator.php?ctl=Property_Manage&met=<met>&typ=e`

---

## A. 已自动测过（你可抽查 UI 观感）

| 模块 | 自动结论 | 你手点时看什么 |
|------|----------|----------------|
| API 密钥列表/增改/轮换 | — | 设置→物业集成→API密钥；明文仅一次 |
| 小区映射列表/筛选/保存规则 | PASS | 表格、筛选、弹层是否好用 |
| 积分规则列表/校验/发版 | PASS | 发版表单、开关文案 |
| 会员关联列表/核验规则 | PASS | PENDING 筛选、核验弹层 |
| 缴费事件筛选/对账键 | PASS | 列是否齐、仅异常是否干净 |
| 渠道选项/编码检查 | PASS | 列表页布局（生成码见 C） |
| Open API 全套 + 压测 | 40/40 + 压测绿 | 看板左右对照即可 |

---

## B. 请你手工走一遍（完整业务逻辑 + 页面表现）

建议开两个窗口：左后台、右模拟器「单接口手工」。

### B1 小区映射 `met=communityMap`

- [ ] 列表能看到 `community_1024`，状态 **已映射**，商城小区 ID=1  
- [ ] **新增映射**：选渠道、填租户/物业小区ID/名称/商城小区ID → 保存成功、列表出现  
- [ ] 重复同一「渠道+租户+物业小区」再新增 → 应提示已存在  
- [ ] 点「编辑」改名称 → 提示成功、列表刷新  
- [ ] 点「停用」→ 映射/物业状态变停用；「启用」可恢复  
- [ ] 筛「待映射」只有 PENDING；不依赖物业同步接口亦可完整配置

### B2 积分规则 `met=pointsRule`

- [ ] mall_community_id=1：启用、约 10 分/元  
- [ ] mall=90001（规则关闭小区）：enabled=0  
- [ ] 点发布：对 **90002** 或测试小区发一版「关闭」→ 列表多一行新版本  
- [ ] 模拟器跑缴费到「无规则/关规则」小区 → 事件页应为 NOT_GRANTED（不误发分）

### B3 会员关联 `met=memberLink`

- [ ] 查 `owner_e2e_linked` → **LINKED**，mall_user_id=10001  
- [ ] 筛 PENDING：点人工核验 → 填一个**未绑定**的商城用户 ID → 变 LINKED  
- [ ] 故意填 `10001` 核验另一 PENDING → 应提示已关联其他会员  
- [ ] 对刚核验的会员：模拟器发一笔小额缴费 → 应 GRANTED

### B4 缴费事件 `met=paymentEvent`（主对账）

- [ ] 模拟器 T01/手工发一笔成功 → 复制 `event_id` 粘贴查询 → **仅 1 行**  
- [ ] 核对：订单号、会员、金额、GRANTED、points、流水 ID、mall_user_id  
- [ ] 勾「仅异常」→ 能看到 NOT_GRANTED / 有 reason，不应大量无故成功单  
- [ ] 同 event 再发一次（幂等）→ 仍 1 行，积分余额不双加（看会员积分或事件 pts）

### B5 渠道二维码 `met=channelQr`

- [ ] 页面能开、渠道下拉有选项  
- [ ] **生成小程序码**：若本地未配微信 appid/secret → 失败可接受，记 SKIP  
- [ ] 有配置时：生成成功、列表出现记录、file_url 可打开

### B6 端到端串一次（完整逻辑）

1. 模拟器：未知手机号 `members/sync` → 后台会员页出现 PENDING  
2. 后台：人工核验绑定到空闲用户  
3. 模拟器：该会员缴费 1.00 元 → GRANTED 10 分  
4. 后台缴费事件页 +（可选）用户积分流水/余额一致  
5. 模拟器：同订单再换 event → 不重复加分  

---

## C. 明确未纳入「商城后台本日必过」（另场）

| 项 | 原因 |
|----|------|
| 微信登录 PropertyLoginHook（MEM-03） | 要真机/测试号登录 |
| 小程序扫渠道码入库 | 要体验版小程序 |
| 积分服务故障注入 | 需改桩，已登记缺口 |
| 自动冲正扣回 | 产品为挂起确认，非自动 |
| 正式域名 / 正式库 | 禁止；见 ENV-ISOLATION |

---

## 测完收尾

```bat
cd docs\ops\property-simulator
python _passport_local_toggle.py --restore
"C:\Program Files\Redis\redis-cli.exe" -p 6380 -a foobared987 FLUSHDB
```
