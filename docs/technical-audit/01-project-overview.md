# 01 项目总体结构

审计日期：2026-10-19  
审计方式：只读阅读源码与 `wfwx.sql`。未连接数据库，未调用微信或支付接口。  
工作区：当前目录不是 Git 仓库（`git rev-parse` 返回 `fatal: not a git repository`）。

## 1. 技术栈

| 项 | 结论 | 证据 | 可信度 |
|---|---|---|---|
| 产品版本 | shop / account / shop_admin / db 均为 4.5.43 | `shop/configs/version.ini.php` | 已确认 |
| 后端语言 | PHP，框架声明最低 PHP 5.3，运行时按版本选择 `libraries/vendor/php5.4|5.5|5.6` | `index.php`、`libraries/__init__.php` | 已确认 |
| 框架 | ZeroPHP。入口加载 `shop/configs`，再 `Zero_App::start()` | `index.php` 定义 `LIB_PATH`、`INI_PATH` | 已确认 |
| 数据库 | MySQL，访问层 `Zero_Db`，有 PDO 时走 `Zero_Db_Pdo` | `shop/configs/db.ini.php`、`shop/configs/config.ini.php` 的 `DB_DRIVE` | 已确认 |
| 结构来源 | 全库 dump `wfwx.sql`，无应用级 migration 目录 | 根目录 `wfwx.sql` | 已确认 |
| PC 前台 | PHP 模板 `shop/views/default` | 目录与 `shop/controllers/*Ctl.php` | 已确认 |
| 管理后台 | `shop_admin`，入口 `administrator.php` 固定 `APP_DIR_NAME=shop_admin` | `administrator.php` | 已确认 |
| H5 | `wap/` 为已打包静态站 | `wap/index.html` | 已确认 |
| 小程序 / App | uni-app，`uniapp/pages.json`、`uniapp/manifest.json`、`uniapp/public/http.js` | 上述文件 | 已确认 |
| 缓存 | Memcache 池 + Redis | `shop/configs/cache.ini.php`、`shop/configs/redis.ini.php` | 已确认 |
| 消息队列 | 存在 RabbitMQ 封装，积分变更未接入 | `libraries/MQ/RabbitMQ.php` | 已确认封装存在；业务启用范围待核实 |
| 对象存储 | 阿里云 OSS 封装 | `libraries/Alyoss.php`、`shop/controllers/MediaCtl.php` | 已确认 |
| 定时任务 | `shop/task/crons/` 下 curl/CLI 脚本，无积分过期任务 | 目录清单 | 已确认 |
| 自动化测试 | 未发现 PHPUnit 套件。`shop/modules/test`、`TestCtl` 不是回归测试 | 目录检索 | 已确认 |

根 `README.md` 写了 `composer install`，但根目录没有业务 `composer.json`。依赖以 `libraries/vendor` 和 `libraries/Aliface` 形式随仓库提供。

## 2. 模块划分

| 入口 | 默认应用 | 职责 |
|---|---|---|
| `index.php` | `shop`（可用 `?app=` 切换） | 商城前台、大部分 JSON API |
| `account.php` | `account` | 账号、登录、微信连接、支付模块 |
| `administrator.php` | `shop_admin` | 平台后台 |
| `seller.php` | 包含 `admin.php` | 根目录未发现 `admin.php`，该入口当前不可用。待核实是否部署时另有文件 |

路由主形态是查询参数，不是 REST 资源路径：

`?mdu=<模块>&ctl=<控制器>&met=<方法>&typ=<e|json>`

友好 URL 规则在 `shop/configs/routes.ini.php`。控制器类名为 `{Ctl}Ctl`。

逻辑库配置名包括 `shop_data`、`account`、`pay`、`shop_admin`、`ypos`、`invoicing`、`cms`、`sns`、`catering`。dump 用表前缀区分。这些名字是否对应不同物理库，待核实。

## 3. 核心目录

```
index.php / account.php / administrator.php / seller.php
shop/                 商城应用：controllers、models、views、api、task/crons、modules
shop_admin/           后台：Rights、Log、Base/OuterCtl（外部渠道）
account/              账号与支付：LoginCtl、Connect/WeixinCtl、modules/pay
uniapp/               小程序 / App 源码
wap/                  H5 打包产物
libraries/            ZeroPHP、微信/支付 SDK、MQ、OSS、Sign
shop/configs/         全部入口共用的 ini 配置
wfwx.sql              结构与数据 dump
```

`shop/models` 中与本次对接相关的域：`User/`、`Order/`、`Base/ExternalChannelModel.php`、`BenLai/`、`WY/`、`Jingdong/`、`Points/`。

## 4. 外部依赖

| 依赖 | 代码位置 | 与本次需求的关系 |
|---|---|---|
| 微信登录 / 小程序码 | `account/controllers/Connect/WeixinCtl.php`、`libraries/Api/Wechat.php`、`libraries/vendor/php5.6/Zero/Api/Wechat.php` | 登录与码生成可复用，渠道专属码未闭环 |
| 微信支付 / 支付宝 / 银联 / 通联 | `account/modules/pay/models/Payment/` | 商城支付，不是物业缴费 |
| 短信 | `account/controllers/LoginCtl.php` 调用 `Zero_Utils_Sms` | 手机号验证码登录 |
| 快递鸟 | `libraries/Api/KdNiao.php` | 物流，与本次无关 |
| 本来生活 OpenAPI | `shop/models/BenLai/Api.php` 及 `OrderModel`、`ProductModel` | 商品、订单、售后同步，不是会员或积分同步 |
| 网易严选 | `shop/models/WY/`、`shop/api/wy_notify.php` | 供应链订单 |
| 京东 | `shop/models/Jingdong/`、`shop/task/crons/update_jd_*.php` | 商品与订单同步 |
| 外部渠道登录加积分 | `LoginCtl::thirdMobileLoginOrRegister` | 已有手机号登录和积分差额同步，能力不完整 |

配置中的微信 AppID 键名（只记录键名）：`wechat_xcx_app_id`、`wechat_xcx_app_secret`、`wechat_app_id`、`wechat_app_secret`、`weixin_app_id`、`weixin_app_key`。运行时从 `account_base_config` 经 `Base_ConfigModel` 读取，不在 `shop/configs` 明文维护微信密钥。

## 5. 部署与环境

- 所有入口的 `INI_PATH` 都指向 `shop/configs`。
- 未发现 `config.prod.php` 这类环境分层文件。
- 日志目录由 `config.ini.php` 的 `DATA_ID` 派生到 `shop/data/{DATA_ID}/logs`。
- 入口 `DEBUG` 为 false，`error_reporting(0)`。
- 部分第三方凭证写在 PHP 源码属性中（本来生活客户端、`libraries/Sign.php` 的签名盐、`libraries/HttpUtil/Auth.php`）。本审计不记录这些值。

## 6. 架构关系

```
uni-app / wap / PC
    |  perm_id + perm_key 或 cookie ukey
    v
index.php (shop)  /  account.php (account)
    |  Zero_Router -> *Ctl -> *Model
    v
MySQL: account_user_*  pay_user_resource  shop_order_*  shop_user_points_history
    |
    +-- 微信 API（登录、小程序码）
    +-- 支付渠道回调 -> Consume_DepositModel::processDeposit -> Order_BaseModel::setPaidYes
    +-- 本来生活 / 网易 / 京东（商品与订单，不是会员积分账本）
```
