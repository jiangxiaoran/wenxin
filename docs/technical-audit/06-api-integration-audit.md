# 06 接口与外部系统集成

## 1. 路由形态

主接口不是 REST 资源风格。

```
index.php?ctl=Api_Xxx&met=yyy&typ=json
account.php?ctl=Login&met=thirdMobileLoginOrRegister&typ=json
account.php?mdu=pay&ctl=Index&met=pay
administrator.php?ctl=...&met=...
```

`typ` 由 `shop/configs/routes.ini.php` 约束。独立脚本在 `shop/api/*.php`，部分脚本自己设置 `ctl` / `met`。

`shop/controllers/Api/` 约有一百多个控制器，覆盖商品、订单、店铺、用户。本次没有逐个打开。下面只列与会员、积分、渠道、支付、供应链相关、且已读到实现的接口。

## 2. 与本次需求直接相关的接口

| 接口 | 认证 | 作用 | 缺口 |
|---|---|---|---|
| `account.php?ctl=Connect_Weixin&met=wxXcxMobileLoginOrRegister` | 微信 `code` + 加密手机号数据 | 手机号快捷登录/注册 | 不落 openid/unionid |
| `account.php?ctl=Login&met=thirdMobileLoginOrRegister` | `Sign::sign_build` MD5 | 渠道手机号登录，可选积分差额 | 按主键误查渠道；全局盐；无外部会员 ID |
| `account.php?ctl=Connect_Weixin&met=getMiniAppQRCode` | 后台或会话，待核实调用方权限 | 固定小程序码 | 不带渠道 |
| `account.php?ctl=Connect_Weixin&met=getMiniAppQRCodeUnlimit` | 同上 | 按 path 生成 unlimited 码 | 小程序不解析 scene |
| `index.php?ctl=Distribution_User&met=invite_wap` | 需存在 `invite` 用户 | 分销小程序码 | scene 为邀请人，不是渠道 |
| `User_ResourceModel::points` 的后台包装 `Api_User_ResourceCtl::setPoints` | `Zero_Api_Controller` 平台角色 | 手工改积分 | 无审批、无业务单号 |
| `shop/controllers/Api/User/PointsHistoryCtl.php` `lists` / `add` | 标准 API token | 查流水、记一笔类型 5 | 不是外部流水同步 |
| `shop/controllers/PointCtl.php::api()` | `token = md5(参数 + 51youdian_key)` | 按手机号和金额给积分，注释为 51 油店 | 独立密钥注入 Registry，不是渠道体系 |
| `shop/api/user_passport.php` | `Sign::sign_build` | 注册/登录脚本 | 与渠道登录重复，密钥模型相同 |
| 支付回调 `account/modules/pay/api/payment/*/notify_url.php` | 各渠道验签 | 支付结果 | 与物业无关 |

标准 API 基类 `libraries/vendor/php5.6/Zero/Api/Controller.php` 要求 `token`、`app_id_from`。`check_url_with_encrypt()`（`libraries/__init__.php`）对参数排序后加 `app_key` 做 MD5，并要求 `rtime` 与服务器时间差小于 60 秒。`app_key` 来自 `account_base_app`。这套机制没有被 `thirdMobileLoginOrRegister` 使用。

`libraries/HttpUtil/Auth.php` 是另一套 token + timestamp，密钥写在源码里。本审计不记录密钥值。

## 3. 供应链调用（不是会员/积分）

| 系统 | 类 | 能力 |
|---|---|---|
| 本来生活 | `shop/models/BenLai/Api.php` | `request()`、token 缓存与刷新。网关域名为代码中的 openapi 地址 |
| 本来生活订单 | `BenLai_OrderModel` | `createOrder`、`confirmOrder`、`cancelOrder`、`queryOrder`、物流 |
| 本来生活商品 | `BenLai_ProductModel` | 库存、价格、上下架、全量同步 |
| 本来生活售后 | `BenLai_ReturnModel` | 售后创建与完成 |
| 本来生活回调 | `BenLai_Sm4::processNotification`、表 `shop_bl_callback` | 通知解密，时间窗 300 秒 |
| 网易严选 | `shop/models/WY/`、`shop/api/wy_notify.php` | 渠道订单与 `requestId` |
| 京东 | `shop/models/Jingdong/`、cron `update_jd_*` | 商品池与订单 |

本来生活客户端 ID 和密钥硬编码在 `BenLai_Api` 私有属性。审计文档不抄录。该集成不能当作“本来生活会员/积分开放接口”。需要向本来生活团队确认的是商品订单接口是否还要承担会员或积分，当前仓库里没有这类方法。

## 4. 安全、幂等、重试、日志

| 能力 | 现状 |
|---|---|
| 统一请求 ID | 未发现应用层 request id |
| 限流 | 未发现 API 网关限流。极光推送代码只解析上游限流响应头 |
| 幂等 | 支付靠 `deposit_state`；注册积分每用户一次；登录积分每天一次；第三方积分靠手机号+时间戳查询。均无对应唯一索引 |
| 超时 | 本来生活 cURL timeout 10 秒。渠道登录同步积分无单独超时和重试 |
| 重试 | 本来生活 token 失效重试一次。积分同步无重试队列 |
| 错误码 | 业务多使用 `status=200/250` 加中文 `msg`，另有 `9001` 账号不存在。没有对外错误码表 |
| 异常 | 入口捕获 `Zero_Exception_Protocol` 和 `Exception`，编码协议数据或跳转错误页 |
| 日志 | `Zero_Log::log` 写文件。微信解密、签名原文会被记日志（`wx_decryptData`、`Sign::sign_build` 打了待签名字符串）。存在敏感信息落日志的风险 |
| 监控 | 未发现 APM、告警或对账任务 |

`Sign::sign_build` 在计算 MD5 前把拼接串写入日志。日志文件可能含签名材料。部署时需要限制日志权限。本文档不引用日志内容。

## 5. 会员同步与积分同步还缺的接口能力

现有 `thirdMobileLoginOrRegister` 不能直接当作生产级开放接口，原因见 02、03 篇。若后续要支持第三方推送，至少缺少：

1. 按 `channel_code` 查询渠道，并使用该渠道 `channel_secret` 签名，而不是全局盐
2. 时间窗、nonce、重放拒绝（现在时间戳只参与幂等，不校验是否过期）
3. 外部会员 ID 映射，冲突时返回明确错误而不是静默忽略绑定归属
4. 积分推送与登录解耦。支持累计同步或流水同步两种契约，并声明哪边是权威账本
5. 业务单号唯一索引，`sync_status` 与失败重试
6. 商城扣减后的余额回传或对账文件
7. 幂等冲突、签名失败、手机号冲突的稳定错误码

未发现 RPC 框架。消息队列类存在，但会员和积分链路是同步 HTTP。
