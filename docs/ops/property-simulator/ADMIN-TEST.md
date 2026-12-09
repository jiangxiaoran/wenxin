# 商城侧「物业集成」后台验收

| 项 | 内容 |
|----|------|
| 范围 | 小区映射 / 积分规则 / 会员关联 / 缴费事件 / 渠道码 |
| 环境 | **仅本地** `127.0.0.1:8080` + MySQL `3307/wfwx`（隔离见 `docs/ops/deploy/ENV-ISOLATION.md`） |
| 脚本 | `admin_property_test.py`（登录+页面+JSON）· `admin_logic_php_test.php`（无登录逻辑） |
| 日期 | 2026-10-22 |

## 前置

1. PHP `8080` + MySQL `3307` 已起  
2. SQL `001`～`006` 已执行  
3. 管理员账号默认 `admin` / `admin123456`（可用环境变量 `ADMIN_USER` / `ADMIN_PASS`）  
4. **临时本地通行证**（测 HTTP 页面前）：

```bat
python _passport_local_toggle.py --apply
"C:\Program Files\Redis\redis-cli.exe" -p 6380 -a foobared987 FLUSHDB
php admin_logic_php_test.php
python admin_property_test.py
python _passport_local_toggle.py --restore
"C:\Program Files\Redis\redis-cli.exe" -p 6380 -a foobared987 FLUSHDB
```

> 默认 `passport_app_url` 指向测试站 8088，跨域 cookie 无法登录本地后台；测完务必 `--restore`。

仅测落库逻辑可不改 passport：

```bat
php admin_logic_php_test.php
```

## 覆盖矩阵

| 模块 | 测什么 | 判定 |
|------|--------|------|
| 页面 | 5 列表 + 3 弹层 HTML | 200 且含标题关键字、无登录框 |
| 小区映射 | 列表/筛选 PENDING；MAPPED 无 mall_id 拒；填 ID 自动 MAPPED | status 200/250 |
| 积分规则 | mall=1 有启用 10/元；坏比例拒；新版本写入可删 | 同上 |
| 会员关联 | owner_e2e_linked=LINKED；PENDING 筛选；LINKED 不可核验；已绑用户拒；PENDING→LINKED 可还原 | 同上 |
| 缴费事件 | GRANTED 筛选；仅异常；event_id 唯一 | 列表与 DB 一致 |
| 渠道 | channelOptions；checkChannelCode；qr 列表 | 可用 |
| 对账 | GRANTED↔流水↔余额；同单不双 GRANTED | DB |

## 浏览器手工补测（建议）

登录后打开：`administrator.php?ctl=Property_Manage&met=<下表>&typ=e`

1. **小区映射**：查 `community_1024` → 配置映射弹层改名保存  
2. **积分规则**：对测试小区发一版关闭规则，再在模拟器打 RULE04/T03  
3. **会员关联**：勾「仅待核验」→ 人工核验一笔 PENDING → 再用缴费事件验证可发奖  
4. **缴费事件**：粘贴模拟器 `event_id` → 对三联字段  
5. **渠道二维码**：有小程序配置再点生成（无配置时列表为空属正常）

## 已知限制

| 项 | 说明 |
|----|------|
| 渠道码生成 | 依赖微信小程序 appid/secret，本地常 SKIP |
| 登录 hook / 小程序 | 非本后台页，见 Open API / uniapp 另测 |
| passport 临时切换 | 只用于本机验收，勿提交 backup 到生产库 |
