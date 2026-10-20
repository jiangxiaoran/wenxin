# 04 微信小程序与渠道二维码

## 1. 配置读取

微信 AppID 不在 `shop/configs/*.ini.php`。`Base_ConfigModel` 读表 `account_base_config`。

| 键名 | 用途 |
|---|---|
| `wechat_xcx_app_id` / `wechat_xcx_app_secret` | 小程序登录、小程序码 |
| `wechat_app_id` / `wechat_app_secret` | 公众号 |
| `weixin_app_id` / `weixin_app_key` | 开放平台扫码登录 |
| `wechat_token` / `wechat_encodingaeskey` | 公众号服务器 |

读取点：`Connect_WeixinCtl` 构造函数、`Distribution_UserCtl::invite_wap()`、支付模型按场景定义 `APPID_DEF`。后台表单在 `shop_admin/modules/mobile/views/default/Config/settings.php`。本文档不记录键值。

全局只有一套小程序 AppID。未发现按渠道切换小程序。

## 2. 服务端封装

| 类 | 路径 |
|---|---|
| `Zero_Api_Wechat` | `libraries/vendor/php5.6/Zero/Api/Wechat.php`，缓存 access_token |
| `Api_Wechat` | `libraries/Api/Wechat.php` |
| `Connect_WeixinCtl` | `account/controllers/Connect/WeixinCtl.php` |
| 公众号入口 | `shop/api/wechat.php`、`shop/modules/mobile/controllers/WechatCtl.php` |

已封装的方法：`getQRCode`（公众号带参二维码）、`getWxAcode`、`getWxAcodeUnlimit`、`getJsCode2Session`。

## 3. 小程序登录与手机号

见 `02-member-system-audit.md`。调用链：

`login.vue getPhoneNumber` → `wxXcxMobileLoginOrRegister` → `getJsCode2Session` + `WXBizDataCrypt` → 按手机号登录或注册。

openid 仅放进当次响应。UnionID 未解密、未落库。

首页还存在一条渠道参数登录：`uniapp/pages/index/index.vue` `onLoad` 约 903–917 行。当 URL 同时带 `channel_code`、`mobile`、`points`、`sign`、`timestamp` 时，POST `Login&met=thirdMobileLoginOrRegister`。这是普通查询参数，不是扫小程序码的 `scene`。

## 4. 二维码生成

### 分销小程序码

`shop/controllers/Distribution/UserCtl.php::invite_wap()`（约 390–459 行）：

1. 校验 `invite` 对应用户存在
2. 用 `wechat_xcx_app_id` / `wechat_xcx_app_secret` 换 access_token
3. POST `https://api.weixin.qq.com/wxa/getwxacodeunlimit`
4. body 只有 `scene="&invite={userId}"`，没有 `page`
5. 图片写到 `shop/data/qrcode_{md5(invite)}.png`，已存在则删除后重写
6. 返回 `base_url/shop/data/{file}`

客户端 `uniapp/pages/distribution/share.vue` 调用该接口。同目录 H5 推广用 `invite()` / `invite_s()` 生成普通链接二维码，带下载参数 `d=1`。

红包分享：`shop/controllers/Share/RedenvelopesCtl.php` 同样调用 `getwxacodeunlimit`，`scene="&share={share}"`。

### 后台 / 账号侧

| 方法 | 行为 |
|---|---|
| `Connect_WeixinCtl::getQRCode()` | 公众号二维码，scene 可带 `fxid`、`chain_id` |
| `getMiniAppQRCode()` | `getWxAcode`，固定写入 `account/data/media/plantform/xcx/acode.png`，并保存配置键 `xcx_img_url` |
| `getMiniAppQRCodeUnlimit()` | 从 `path` 解析 query 作为 scene、path 作为 page，文件名是参数 JSON 的 md5 |

`shop/api/config.php` 将小程序码文档映射到 `Connect_Weixin&met=getMiniAppQRCode`。

未发现：按渠道生成码、码的有效期、作废、版本、下载权限、重新生成记录表。文件存在即覆盖。微信侧码本身长期有效，业务侧没有失效机制。

## 5. 小程序如何接收参数

`uniapp/pages/index/index.vue` `onLoad(e)`（约 834–869 行）只读：

- `e.invite`：未登录则写入 storage 并跳转登录
- `e.channel_code`：写入 storage
- `e.share`

`uniapp/pages/index/login.vue` 从 storage 读 `invite`，作为 `source_user_id` 提交。服务端 `User_BaseModel::addSourceUserId()` 写入分销关系 `shop_distribution_plantform_user`。

`uniapp/App.vue` 的 `onLaunch` 只恢复登录态和检查更新，没有 `getLaunchOptionsSync`，也没有解析 `scene`。

全库 uni-app（排除 node_modules 的检索）没有把微信小程序码 `scene` 解码成 `invite` 或 `channel_code`。`scene: "WXSceneSession"` 出现在分享代码里，是分享场景值，不是码参数。

因此当前闭环的是：

`分享链接 /pages/index/index?invite={userId}` → `onLoad` → 登录时 `source_user_id` → 分销上级。

未闭环的是：

`invite_wap` 生成的小程序码 → 微信把 scene 交给 `onLoad` → 客户端不解析 scene → 邀请关系丢失。

scene 字符串写成 `&invite=`，还包含 `&`。微信 scene 只支持有限字符集。是否能被微信接受，待用测试号核实，本任务不调用微信接口。

## 6. 渠道管理现状

后台可以维护渠道主数据：

- 控制器 `shop_admin/controllers/Base/OuterCtl.php`
- 视图 `shop_admin/views/default/Base/Outer/externalChannelsManage.php`
- 表 `shop_external_channel`：`channel_name`、`channel_code`、`channel_secret`、`channel_logo_image`、`user_level_id`、`is_delete`

渠道码字段没有唯一索引。保存时没有生成小程序码。

小程序入口若 URL 带 `channel_code`，首页会记住并在带齐签名参数时走第三方登录。这要求调用方把手机号、积分、签名放进启动参数，不是“扫渠道码进入商城再登录”。

`shop_order_info.channel_id` 存在。订单是否在下单时写入该字段，本次未逐单追踪到赋值点，标记待核实。

跨小程序：`uniapp/pages/user/user.vue` 有 `uni.navigateToMiniProgram`。`otherAppid` 的配置来源待核实。没有物业系统跳入商城的专用页面。

## 7. 渠道专属码的缺口

已有积木：微信 unlimited 接口调用、图片落盘、渠道主数据、URL 上的 `channel_code`、分销 `invite`。

缺少：

1. 管理端“为渠道生成 / 下载 / 重新生成小程序码”
2. 码与 `channel_id` 的关联表
3. 小程序解析 `scene` 并只携带 `channel_code`（不应把手机号和积分放进码）
4. 多 AppID
5. 码失效与审计
