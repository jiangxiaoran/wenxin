# 08 需求对照矩阵

状态只使用：已实现且有代码证据、部分实现、未发现实现、待核实。

| 需求 | 当前实现状态 | 代码证据 | 可复用模块 | 缺失能力 | 风险 | 待确认问题 |
|---|---|---|---|---|---|---|
| 1. 渠道新增与专属二维码 | 部分实现 | 渠道 CRUD：`shop_admin/controllers/Base/OuterCtl.php`，表 `shop_external_channel`。小程序码：`Distribution_UserCtl::invite_wap`、`Connect_WeixinCtl::getMiniAppQRCodeUnlimit`。码的 scene 是邀请人或 path，不是 `channel_id` | 渠道表、unlimited 接口调用、图片落盘 | 渠道与码的关联、后台下载、scene 协议、客户端解析 | scene 含 `&` 可能不被微信接受；码生成与扫码落地断开 | 一个渠道是否对应一个独立小程序 AppID |
| 2. 会员同步 | 部分实现 | `LoginCtl::thirdMobileLoginOrRegister` 按手机号登录或注册，并写 `channel_id` | 注册、手机绑定、渠道字段 | 外部会员 ID、冲突策略、按 `channel_code` 查渠道、每渠道签名 | `getOne(channel_code)` 实际按 `channel_id` 查；后一次登录覆盖渠道和等级 | 第三方主键是手机号还是会员 ID；手机号变更谁发起 |
| 3. 积分余额同步 | 部分实现 | `User_ResourceModel::syncThirdPoints` 用累计值差额改 `pay_user_resource.user_points` | 余额列、类型 15 | 权威账本声明、回写、对账、状态更新 | 商城消费后对方再推旧累计，会把已花积分加回；`points<=0` 不同步 | 哪边是积分权威；推送的是累计还是可用余额 |
| 4. 积分流水同步 | 未发现实现 | 只有商城内部 `shop_user_points_history` 和一条累计差额日志。无外部流水号列 | 流水表结构可借鉴 | 外部流水接入、方向、幂等单号 | 若把差额当成流水，无法逐笔勾对 | 对方是否提供逐笔流水及业务单号 |
| 5. 微信手机号快捷登录 | 已实现且有代码证据 | `login.vue` `getPhoneNumber` → `Connect_WeixinCtl::wxXcxMobileLoginOrRegister` → `getJsCode2Session` + `WXBizDataCrypt` | 整段登录注册 | openid/unionid 未在该接口落库 | 同一手机号多微信账号无法区分；解密失败只返回中文错误 | 是否还要绑定 unionid 以打通公众号 |
| 6. 会员身份匹配与冲突处理 | 部分实现 | 匹配键是 `user_account`/手机号。`user_account` 唯一。绑定行已存在时不校验 `user_id` | `LoginModel::login/register`、`account_user_bind_connect` | 冲突错误码、合并、解绑、手机号变更 | 绑定归属不一致时静默继续 | 一个手机号是否允许对应多个第三方会员 |
| 7. 积分展示 | 已实现且有代码证据 | `pages/point/point.vue`、`pages/property/point.vue`、`pages/point/pointHistory.vue` 展示 `user_points` 和商城流水 | 会员资产接口 | 不展示外部累计、冻结积分无业务、不区分渠道余额 | 页面把商城余额当成唯一积分。若外部账本不同，会展示错误数字 | 小程序展示哪一个余额 |
| 8. 物业线上缴费奖励 | 未发现实现 | 无物业账单、房屋、业主表和控制器。支付回调只服务商城订单 | `points()` 可作为发奖动作；支付回调幂等可参考 | 缴费单、支付、奖励规则、幂等 | 若复用购物积分，会在收货后按全局比例发放，与缴费无关 | 物业缴费发生在物业系统还是商城 |
| 9. 物业线下缴费奖励 | 未发现实现 | 商城 `payment_type_id=1305` 与 `payment_voucher_url` 属于商品订单 | 线下支付枚举、上传凭证字段 | 补录单、审核、与物业账单对账 | 把商城线下订单当成物业缴费会发错积分 | 线下凭证由谁录入、是否需要审核 |
| 10. 按小区启停奖励 | 未发现实现 | 无小区表。分站 subsite 是另一套运营单元 | 后台权限可挂新菜单 | 小区主数据、开关、生效时间 | 用分站或渠道冒充小区会导致范围错误 | 小区主数据在物业系统还是商城 |
| 11. 按小区设置奖励比例 | 未发现实现 | 仅全局 `points_consume_rate`、`points_consume_max` | 配置读取方式可参考 | 小区比例、封顶、四舍五入规则 | 全局比例会被所有订单共用 | 比例按实缴金额还是账单金额；是否封顶 |
| 12. 商城入口和跳转 | 部分实现 | 小程序页面 `pages.json`；URL 可带 `channel_code`；`navigateToMiniProgram` 存在 | 首页 `onLoad`、登录跳转 | 物业系统到商城的约定 path；scene 解析；回跳 | 渠道参数现在要求同时带手机号和积分，不适合作为公开入口 | 从物业跳入的落地页和回跳参数 |
| 13. 接口安全、幂等、重试和对账 | 部分实现 | API MD5+60 秒 `rtime`；支付 `deposit_state`；积分同步按手机号+时间戳查询 | 签名排序、支付状态位 | 每渠道密钥、nonce、唯一索引、重试队列、对账任务 | 全局签名盐；幂等无唯一索引；同步在事务外 | 重试谁负责；对账周期和差异处理 |
| 14. 监控、日志、审计和异常补偿 | 部分实现 | 文件日志 `Zero_Log`；积分流水；`admin_log_action` 表存在但 dump 无数据；`addLog()` 空实现 | 流水表、日志类 | 请求 ID、告警、补偿任务、审批 | 签名原文和微信解密结果会写日志；失败的积分同步没有补偿 | 生产是否另有日志平台；操作日志是否在别的库 |

## 工程项（支撑上述需求）

| 项 | 状态 | 证据 |
|---|---|---|
| 自动化测试 | 未发现实现 | 无 PHPUnit 套件 |
| 结构迁移 | 未发现实现 | 仅 `wfwx.sql` |
| 积分并发控制 | 未发现实现 | `addPoints` 无行锁、无事务 |
| 积分过期 | 未发现实现 | 无过期字段和 cron |
| 消息队列用于积分 | 未发现实现 | `libraries/MQ/RabbitMQ.php` 存在，积分调用是同步的 |
| 多环境配置 | 未发现实现 | 单一 `shop/configs` |
