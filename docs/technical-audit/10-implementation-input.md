# 10 后续架构设计输入

本文件只汇总已确认事实和未决问题。不选定积分权威账本，不设计新接口契约。

## 1. 已确认的技术事实

1. 系统是 ZeroPHP 多应用商城，版本 4.5.43。入口为 `index.php`、`account.php`、`administrator.php`。配置统一在 `shop/configs`。
2. 会员主键是 `account_user_base.user_id`。登录名 `user_account` 唯一。资料手机号不唯一。
3. 小程序手机号快捷登录已实现：`Connect_WeixinCtl::wxXcxMobileLoginOrRegister`。该接口不保存 openid/unionid。
4. 会话是加密 cookie / `perm_key`，不是 JWT。
5. 商城可消费积分是 `pay_user_resource.user_points`。流水是 `shop_user_points_history`。余额为存储列，流水快照是变更前余额。
6. 积分变更入口是 `User_ResourceModel::points()` → `User_PointsHistoryModel::addPoints()`。除注册、登录、以及同步日志上的手机号+时间戳查询外，没有幂等唯一索引，也没有行锁。
7. 购物积分在支付成功时只写入 `order_points_add`，确认收货才发放。比例是全局配置 `points_consume_rate`、`points_consume_max`。
8. 已有第三方“手机号登录 + 累计积分差额”接口 `thirdMobileLoginOrRegister` / `syncThirdPoints`。渠道查找按主键，签名使用类内固定盐，不使用 `channel_secret`。
9. 已有小程序码生成，scene 用于分销邀请。小程序不解析 scene。渠道后台能维护渠道，不能生成渠道码。
10. 支付回调用 `pay_consume_deposit.deposit_state` 做状态幂等。
11. 当前商城未发现物业、小区、房屋、业主、缴费账单模块。`pages/property` 是会员资产页。
12. 本来生活、网易、京东集成的是商品和订单，不是会员或积分账本。
13. 工作区不是 Git 仓库。结构以 `wfwx.sql` 为准，且与代码中的 `admin_channel_id` 不一致。

## 2. 源码与 SQL 位置

| 主题 | 位置 |
|---|---|
| 会员表 | `wfwx.sql` `account_user_base` 约 923 行，`account_user_info` 约 1840 行，`account_user_bind_connect` 约 1360 行 |
| 登录注册 | `account/models/LoginModel.php` `login` / `register` / `doLogin` |
| 微信手机号 | `account/controllers/Connect/WeixinCtl.php::wxXcxMobileLoginOrRegister`；`uniapp/pages/index/login.vue` |
| 渠道登录与积分 | `account/controllers/LoginCtl.php::thirdMobileLoginOrRegister`；`account/modules/pay/models/User/ResourceModel.php::syncThirdPoints` |
| 积分类型 | `account/modules/pay/models/PointsTypeModel.php` |
| 积分落账 | `shop/models/User/PointsHistoryModel.php::addPoints` |
| 积分表 | `wfwx.sql` `pay_user_resource` 约 1287218 行，`shop_user_points_history` 约 1578998 行，`shop_third_point_sync_log` 约 1575695 行 |
| 购物发积分 | `shop/models/Order/BaseModel.php::setPaidYes` 约 2974 行；收货发放约 3488 行 |
| 小程序码 | `shop/controllers/Distribution/UserCtl.php::invite_wap`；`Connect_WeixinCtl::getMiniAppQRCodeUnlimit` |
| 启动参数 | `uniapp/pages/index/index.vue` `onLoad` |
| 渠道后台 | `shop_admin/controllers/Base/OuterCtl.php`；表 `shop_external_channel` 约 1305890 行 |
| 支付幂等 | `account/modules/pay/models/Consume/DepositModel.php::processDeposit` |
| 本来生活 | `shop/models/BenLai/Api.php`、`OrderModel.php`、`ProductModel.php` |
| 权限 | `shop_admin/controllers/AdminController.php::checkRoleRights` |
| 标准 API 签名 | `libraries/vendor/php5.6/Zero/Api/Controller.php`，`libraries/__init__.php` `check_url_with_encrypt` |

## 3. 可复用模块

- 手机号登录 / 自动注册 / 绑定行
- 微信 `code` 换 session、手机号解密
- `User_ResourceModel::points()` 与流水表（需新类型和幂等键，不能沿用类型 4 或 15 的现语义）
- `shop_external_channel` 渠道主数据和后台 CRUD
- `getwxacodeunlimit` 调用与 PNG 落盘
- 支付回调的“处理状态位”思路
- 后台 ctl/met 权限点机制
- 会员端积分展示页

## 4. 需要新增或改造的模块

| 模块 | 原因 |
|---|---|
| 渠道查询改为 `channel_code`，签名改为每渠道密钥 | 当前实现与表设计不符 |
| 小程序 scene 协议与 `onLoad` 解析 | 生成与接收断开 |
| 渠道码管理（生成、下载、作废） | 后台没有 |
| 外部会员映射与冲突处理 | 只有手机号 |
| 积分同步契约（累计或流水）及唯一索引、状态、补偿 | 现有差额同步会与商城消费互相覆盖 |
| 物业缴费单、小区策略 | 业务不存在 |
| 对账、请求号、告警 | 不存在 |
| `admin_channel_id` 与 dump 对齐 | 代码和建表不一致 |

## 5. 需要与本来生活团队确认的接口

当前代码里的本来生活接口是商品、库存、价格、下单、取消、物流、售后、加密回调。没有会员查询、积分查询、积分增减。

需确认：

1. 本次“第三方平台”是否就是本来生活，还是另一个会员/积分系统。
2. 若是本来生活，对方是否另有未接入的会员和积分 API，字段与幂等键是什么。
3. 现有 OpenAPI 的环境、回调事件列表、失败重试是否仍与 `BenLai_Api::request` 一致。
4. 凭证是否仍使用源码中的客户端配置，还是应改为配置中心。不要在确认过程中扩散源码里的密钥。

## 6. 需要与物业系统团队确认的业务规则

1. 小区、房屋、业主的主数据在哪一侧，商城是否只保存映射。
2. 线上缴费在物业系统完成还是在商城完成。若在物业系统，商城只收“缴费成功”事件。
3. 线下缴费的录入人、凭证、审核和撤销。
4. 奖励基数、比例、封顶、取整、是否与商品购物积分叠加。
5. 同一缴费单重复通知、部分缴费、退费是否追回积分。
6. 业主变更手机号、一房多业主、一业主多房时奖励发给谁。
7. 从物业打开商城的页面路径、回跳和渠道参数。不要把手机号和积分放进可被转发的二维码。

## 7. 积分权威账本尚未确定的事项

以下全部未确定，本审计不代为选择：

1. 可消费余额以 `pay_user_resource.user_points` 为准，还是以外部累计为准。
2. `syncThirdPoints` 的差额方向在商城发生消费后是否仍然正确。当前实现会把“外部累计 − 上次外部累计”加到商城余额，不减去商城已消费。
3. 外部推送的是累计获得、当前可用，还是本次数值。代码按累计处理，但没有契约文档。
4. 购物赠送、管理员调整、第三方差额是否允许进入同一个可消费余额。
5. POS `ypos_member_base.member_points` 是否还在使用，要不要并入。
6. `user_points_frozen` 是否有未找到的写入路径。
7. 积分是否过期。表和 cron 都没有过期实现。

## 8. 账号同步与手机号匹配尚未确定的事项

1. 外部会员 ID 是否存在。现有接口没有该字段。
2. 一个手机号对应一个商城用户。若对方允许多人共用手机号，无法表达。
3. `user_info.user_mobile` 与 `user_account`、绑定行三者不一致时以谁为准。
4. 快捷登录不落 openid。换绑微信是否生成新会员，取决于手机号是否变化。
5. 渠道登录会覆盖 `channel_id` 和 `user_level_id`。多渠道用户的等级和归属规则未定。
6. `getOne(channel_code)` 与主键不一致。线上调用方实际传的是编码还是数字主键，待核实。

## 9. 高风险问题与建议验证方式

验证只读进行：查库、读日志、在测试号上走通。不要对生产做写入。

| 风险 | 建议验证 |
|---|---|
| 渠道接口按主键查询，编码对不上 | 在测试库用 `channel_code` 调一次登录，看返回“渠道不存在”还是成功 |
| 全局签名盐，`channel_secret` 未使用 | 代码审查已确认。轮换盐会影响所有调用方，需先盘点调用方 |
| 差额同步把已消费积分加回 | 用测试用户：同步 100，商城消费 40，再同步 100，看余额是否回到 100 |
| `addPoints` 并发超扣 | 测试环境并发两笔扣减，核对余额与流水和 |
| 小程序码 scene 未被解析 | 测试号生成 `invite_wap` 码，扫码看 `onLoad` 的参数键是 `scene` 还是 `invite` |
| `admin_channel_id` 列缺失 | `SHOW COLUMNS FROM account_user_base` 与 dump 对比，只读 |
| 操作日志为空实现 | 在测试环境做一次改积分，看 `admin_log_action` 是否增加 |
| 日志含解密手机号和签名串 | 检查 `wx_decryptData` 与签名日志的保留和权限 |
| 支付并发回调 | 测试环境重放同一通知，核对 `deposit_state` 与订单只入账一次 |

## 10. 当前项目无法提供、设计阶段仍需要的信息

1. 生产库相对 `wfwx.sql` 的增量结构，尤其是 `admin_channel_id`。
2. 真实部署的 PHP 版本、MySQL 版本、Redis/Rabbit 是否启用。
3. 微信小程序是否只有一个，渠道码落在哪个页面。
4. 第三方系统的接口文档、会员主键、积分字段口径、重试策略。
5. 物业系统的小区编码、缴费单号、退费规则。
6. 积分权威账本的业务决定。
7. 谁可以手工补录线下缴费，是否要审批。
8. 现网渠道登录的实际调用方和参数样例（脱敏）。
9. 生产操作日志是否写到 dump 未包含的库或外部日志系统。

## 11. 审计边界

- 未修改业务源码、配置、数据库和依赖。
- 未调用微信、支付和本来生活接口。
- 未输出 AppSecret、签名盐、本来生活客户端密钥、用户密码和证件号。
- `shop/controllers/Api` 数量大，未逐文件阅读。矩阵中的“未发现实现”指在会员、积分、微信、订单、渠道、物业关键词和已打开的调用链中没有实现，不是对每一行代码的形式化证明。
- 核心类 `Zero_Controller` 有混淆，路由细节以入口和已打开的控制器为准。
