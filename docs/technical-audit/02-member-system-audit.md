# 02 会员与账号体系

## 1. 身份模型

商城会员的权威身份在账号中心，不在 `shop_user_base`。dump 中 `shop_user_base` 注释为废弃路径。

| 表 | 主键 | 唯一约束 | 作用 |
|---|---|---|---|
| `account_user_base` | `user_id` | `user_account`、`user_token` | 登录名、密码、盐、`user_key`、`channel_id`、等级、有效期、后台角色字段 |
| `account_user_info` | `user_id` | 无 | 资料。`user_mobile` 无唯一索引 |
| `account_user_login` | `user_id` | 无 | 注册/登录 IP 与次数 |
| `account_user_bind_connect` | (`bind_id`, `bind_type`) | (`bind_type`, `bind_openid`)；(`bind_type`, `user_id`, `bind_id`) | 手机、邮箱、微信 OpenID / UnionID |
| `account_user_bind_mobile` | `user_mobile` | 主键即手机号 | dump 中无业务使用证据，待核实是否仍被写入 |
| `shop_user_wechat` | 无主键、无唯一索引 | 无 | 公众号绑定表，dump 无数据 |
| `shop_external_channel` | `channel_id` | 无 `channel_code` 唯一索引 | 外部渠道 |

`account_user_bind_connect.bind_type` 注释：1 手机、2 邮箱、11 微博、12 QQ、13 微信。代码常量见 `account/models/User/BindConnectModel.php`：`MOBILE=1`、`EMAIL=2`、`WEIXIN=13`。

字段关系：

- 内部会员 ID：`account_user_base.user_id`
- 登录名：`user_account`。手机号快捷登录把手机号小写后当作 `user_account`
- 资料手机号：`account_user_info.user_mobile`，可与登录名不一致，且不唯一
- 手机绑定行：`bind_type=1` 时 `bind_id` 与 `bind_openid` 都写成手机号
- 微信 OpenID / UnionID：设计在 `bind_openid`、`bind_unionid`。小程序手机号登录主路径没有写入这两列
- 渠道：`account_user_base.channel_id` 指向 `shop_external_channel.channel_id`

dump 的 `account_user_base` 没有 `admin_channel_id`。后台 `AdminController`、`OuterCtl` 读取该字段。这是代码与 dump 结构不一致，生产库是否已加列，待核实。

## 2. 登录与会话

主会话不是 JWT。

1. `LoginModel::doLogin()`（`account/models/LoginModel.php`）轮换 `user_token`，调用 `Zero_Perm::encryptUserInfo()`。
2. `libraries/vendor/php5.6/Zero/Perm.php` 把 `user_id` 和加密 `ukey` 写入 cookie。
3. uni-app 把登录返回的 `userInfo.key` 存本地。`uniapp/public/http.js` 在已登录请求上附加 `perm_id`（user_id）和 `perm_key`。
4. `libraries/vendor/php5.6/Zero/Request.php` 把这两个参数注入 `$_COOKIE`，让服务端沿用 cookie 校验。

OAuth2 表 `oauth_users`、`oauth_access_tokens`、`oauth_jwt` 存在。已追踪的会员登录不走这套表。

退出：`LoginCtl::logout()` 调用 `Zero_Perm::removeUserInfo()`。

## 3. 注册、手机号登录、微信手机号

### 账号密码 / 手机号

`LoginModel::login()`：按 `user_account` 查找；账号不存在返回业务码 `9001`。`logintype=wxmobileLogin` 时跳过密码。

`LoginModel::register()`：`user_account` 已存在则失败。注册成功会走积分类型 `POINTS_TYPE_REG`。

### 微信小程序手机号快捷登录

客户端：`uniapp/pages/index/login.vue` 的 `getPhoneNumber`，POST  
`account.php?ctl=Connect_Weixin&met=wxXcxMobileLoginOrRegister&typ=json`  
参数：`iv`、`encryptedData`、`code`。

服务端 `Connect_WeixinCtl::wxXcxMobileLoginOrRegister()`（约 913–1074 行）：

1. `getJsCode2Session($code)` 得到 `openid`、`session_key`
2. `WXBizDataCrypt::decryptData()` 解密出 `phoneNumber`
3. 开启事务，`logintype=wxmobileLogin`，用手机号 `login()`，`9001` 则 `register()` + `doLogin()`
4. 若没有 `bind_type=1` 的绑定行，插入一条，`bind_id=手机号`
5. 更新 `account_user_info.user_mobile`
6. 响应带回 `openid`，然后提交或回滚

已确认缺口：该方法拿到了 `openid`，但没有插入 `bind_type=13`，也没有写 `bind_unionid`。同文件另有 `bindWxXcheUser`、`wxXcxMobileLogin`（`bind_id` 形如 `wxapp_{openid}`，部分写入被注释）。openid 与会员的持久绑定是否由别的接口完成，待核实调用方是否一定会再调绑定接口。

### 短信绑定

`account/controllers/User/SecurityCtl.php` 的 `bindMobile()` / `unBindMobile()`，经 `GeneralFactory` 到 `account/modules/service/models/XunyouPhoneBind.php`。

### 会员合并

未发现独立的会员合并表或合并接口。相近行为：

- `User_BindConnectModel::checkBind()`：绑定已有 `user_id` 则直接登录该用户
- `checkAccessToken()`：同一用户同一绑定类型只保留一个 bind，并回写 `user_info.user_mobile`

手机号变更是否同步改 `user_account`，待核实。

## 4. 第三方会员同步

入口：`account/controllers/LoginCtl.php::thirdMobileLoginOrRegister()`（约 2168–2333 行）。

参数：`channel_code`、`mobile`、`points`、`timestamp`、`sign`。

流程：

1. `Base_ExternalChannelModel::getOne($channel_code)`
2. `Sign::sign_build()` 校验签名
3. 与微信手机号登录相同：手机号登录，不存在则注册
4. 补手机绑定，把 `channel_id` 和渠道上的 `user_level_id` 写回用户
5. 事务提交之后，若 `points > 0`，调用 `User_ResourceModel::syncThirdPoints()`

渠道查询是已确认缺陷：`Base_ExternalChannelModel` 主键是 `channel_id`。`Zero_Model::getOne()`（`libraries/vendor/php5.6/Zero/Model.php` 约 1071 行）按主键取值。传入的是 `channel_code`。dump 中样例 `channel_id=1001`、`channel_code=10001`，两者不相等。按当前代码，用渠道编码调用会查不到渠道，除非调用方把 `channel_id` 当作 `channel_code` 传入。

签名不使用 `shop_external_channel.channel_secret`。`libraries/Sign.php` 的 `sign_build()` 把参数排序后拼接类内固定盐再 MD5。盐的具体值不写入本文档。`channel_secret` 列因此目前未被这条登录链路使用。

每次登录成功都会覆盖 `account_user_base.channel_id` 和等级。用户从渠道 A 再从渠道 B 进入时，渠道归属会被改写。没有第三方会员外部 ID 字段，匹配键只有手机号 / `user_account`。

若手机绑定行已属于另一个 `user_id`，这段代码只判断“有没有绑定行”，不校验归属，也不报冲突。

## 5. 多端与隔离

| 维度 | 现状 |
|---|---|
| 多小程序 | 配置是全局一套 `wechat_xcx_app_id`，未见按渠道切换 AppID |
| 渠道 | `channel_id` 打在用户和 `shop_order_info.channel_id` 上，不是租户级数据隔离 |
| 后台渠道管理员 | 代码读 `admin_channel_id`，dump 的用户表没有该列 |
| OpenID | 唯一索引是 (`bind_type`, `bind_openid`)，同一 openid 不能绑两次；unionid 没有单独唯一索引 |

## 6. 冲突与改造点

把第三方会员同步进现有体系时，已确认会碰到：

1. 只按手机号匹配。第三方会员 ID、证件号、房屋都没有映射表。
2. `user_account` 唯一，`user_mobile` 不唯一。资料手机号和登录名可能分叉。
3. 绑定行已属于他人时，第三方登录不报错、不合并。
4. 微信 openid 在快捷登录主路径不落库，无法用 openid 反查会员。
5. 渠道查询键用错，且签名是全局盐，不是每渠道 `channel_secret`。
6. 后一次渠道登录覆盖 `channel_id` 和会员等级。
7. 没有会员合并、解绑审计、手机号变更工单。

未发现“外部会员 ID → user_id”映射表。`shop_third_point_sync_log` 只记录手机号和 `user_id`，不是会员主数据同步。
