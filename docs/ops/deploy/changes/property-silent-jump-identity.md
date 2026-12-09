# 改动清单：property-silent-jump-identity

| 项 | 内容 |
|----|------|
| 功能 | 物业 silentJump 身份加固 + 小程序保留/补拉 openId（修错改号与支付 PARAM_ERROR） |
| 目标站点 | 服务端：生产 **`default`**；小程序：商城微信小程序下次统一发版 |
| 对应库 | 无结构变更 |
| 日期 | 2026-11-17 |
| 发布节奏 | **先发服务端 PHP** → **下次再发小程序**（代码已改好，勿漏发） |

## 问题结论（摘要）

物业带新手机号跳转 → `silentJump` 曾覆盖 `user_mobile`（界面新号、资产老号）；`$login` 整对象覆盖丢掉 `openId` → 支付 `PARAM_ERROR`。  
根因不是多端登录。

## 方案

### Phase1 — 服务端（先部署）

1. 跳转号已绑其他 `user_id` → silentJump 失败  
2. 账号已有不同非空 `user_mobile` → **不覆盖**  
3. 回包：`mobile_preserved` / `wx_bound` / `need_openid`  
4. `user` 带回库内真实 `user_mobile`

### Phase2 — 小程序（下次发版，代码已合入本仓库）

1. `$login` **合并**会话，保留已有 `openId`  
2. `silentJump` 成功后 `refreshMpOpenId`（`wx.login` + `getOpendidByCode`）  
3. 下单页 / 支付弹层：无 openId 时补拉（兼容 `undefined`）

## 改动文件表

| 路径 | 操作 | 标记 | 何时发 | 说明 |
|------|------|------|--------|------|
| `shop/modules/property/services/PropertySilentLoginService.php` | 修改 | `TOUCH_EXISTING` | **先发 PHP** | ensureMobileBind 加固 |
| `shop/controllers/Property/EntryCtl.php` | 修改 | `TOUCH_EXISTING` | **先发 PHP** | silentJump 扩展回包 |
| `uniapp/public/store.js` | 修改 | `TOUCH_EXISTING` | **下次小程序** | login 合并保留 openId |
| `uniapp/common/propertyChannel.js` | 修改 | `TOUCH_EXISTING` | **下次小程序** | `refreshMpOpenId`；silent 后补拉 |
| `uniapp/pages/order/orderConfirm.vue` | 修改 | `TOUCH_EXISTING` | **下次小程序** | openId 空值判断 |
| `uniapp/components/xzw-payPopup/xzw-payPopup.vue` | 修改 | `TOUCH_EXISTING` | **下次小程序** | 支付前 `ensureOpenIdThen` |
| 本清单 | 新增 | `DO_NOT_DEPLOY` | — | |

**不发：** config、data、模拟器；渠道小程序码**不用**重做（path 未变）。

## 部署 A：服务端 default

```bash
TS=$(date +%Y%m%d%H%M%S)
ROOT=/home/wwwroot/default
BAK=/home/wwwroot/_ops_backup/property-silent-jump-identity-$TS
mkdir -p "$BAK"
for f in \
  shop/modules/property/services/PropertySilentLoginService.php \
  shop/controllers/Property/EntryCtl.php
do
  mkdir -p "$BAK/$(dirname "$f")"
  cp -a "$ROOT/$f" "$BAK/$f"
done
echo "BAK=$BAK"
# 增量拷贝上述两文件后 chown www:www
```

## 部署 B：小程序（下次）

用 HBuilder/CI 打包含上表 4 个 uniapp 文件的版本 → 上传微信后台审核发布。  
用户更新后 silentJump 支付链路才完整生效。

## 冒烟

### 本机（2026-11-17）`127.0.0.1:8080`

脚本：`docs/ops/property-simulator/_tmp_smoke_silent_identity.py`  
报告：`docs/ops/property-simulator/report-silent-identity-local.json`

| 项 | 结果 |
|----|------|
| P0 health / 渠道 10003 | PASS |
| S1 已有账号 silentJump + `need_openid`/`wx_bound`/`mobile_preserved` 回包 | PASS |
| S2 跳转号误绑老账号 → `mobile_preserved=true` 且资料手机号不覆盖 | PASS |
| S3 账号存在但 MOBILE 绑其他 user → 250「已绑定其他商城账号」 | PASS |
| S1r 全新注册 | SKIP（本机 MySQL 缺 `user_runner_radius` 等默认值，与本次改动无关） |
| JS `store.js` / `propertyChannel.js` syntax | PASS（`node --check`） |
| 缴费回归 T01/PT04 | 见同次执行 |

**合计服务端身份加固：PASS=15 FAIL=0 SKIP=1**

**小程序发版后（真机）：**

- [ ] 物业跳转进店后本地 `userInfo.openId` 有值  
- [ ] 微信支付不再因空 openid 报 PARAM_ERROR  
- [ ] 普通微信登录/支付回归正常  

## 回滚

- PHP：用 `BAK` 两文件拷回  
- 小程序：微信后台回退上一版本  
