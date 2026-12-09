# 微信小程序物业积分同步功能——最终发包检查报告

| 项 | 内容 |
|----|------|
| 检查日期 | 2026-11-12 |
| 性质 | **只读**；未改源码/配置、未编译、未上传、未 Git 提交 |
| 范围 | 指定 5 个 uniapp 文件 + 工作区变更边界 |

---

## 1. 五个文件检查结果

| 文件 | 存在 | Git | 引用 / 生效结论 |
|------|------|-----|-----------------|
| `uniapp/common/propertyChannel.js` | 是 | **未跟踪 `?? uniapp/common/`** | 被 App / index / login 引用；含 silentJump、bind、选小区、8s 锁、15s 防重 bind |
| `uniapp/App.vue` | 是 | `M` | `import ... from './common/propertyChannel.js'`；`onLaunch` 捕获参数 + `bootstrapPropertyEntry` |
| `uniapp/pages/index/index.vue` | 是 | `M` | `@/common/propertyChannel.js`；`onLoad` 捕获 + 非安全猫时 bootstrap |
| `uniapp/pages/index/login.vue` | 是 | `M` | 手机号快捷登录成功后 `afterLoginPropertyBind` |
| `uniapp/public/http.js` | 是 | `M`（相对 HEAD 仅多注释行） | **生效** `baseUrl = 'https://www.wenxinkj.top'` |

**propertyChannel 不可遗漏：** 目录目前 untracked；HBuilderX 打开本机工程会带上磁盘文件，但拷贝/打包清单必须显式包含 `uniapp/common/propertyChannel.js`。

---

## 2. 当前生产 API 地址

| 项 | 值 |
|----|-----|
| **当前生效 baseUrl** | `https://www.wenxinkj.top` |
| 测站 `http://154.9.226.169:8088` | 仅注释，未生效 |
| 本机 / UAT | 仅注释 |
| 发布阻断（测站生效） | **否** |

`mode = true`，请求走该 `baseUrl`；未发现其它配置覆盖全局 API。物业模块仅相对路径调用。

---

## 3. 业务入口流程检查

### 入口 A（silentJump）

- 条件：`jump_mobile` +（`channel_code` 或 `channel_id`）→ `shouldSilentJump`
- 接口：`Property_Entry/silentJump`（透传 mobile、channel_*、comm_id、timestamp、sign）
- 成功：`$login(user)` + `silent_done_at`；bind 结果进 `handlePropertyBindResult`
- 触发点：`App.onLaunch`（有 entry 即 bootstrap）；`index.onLoad`（非安全猫且 `shouldSilentJump`）

### 入口 B（登录后 bind）

- 条件：storage 有 `channel_code`/`channel_id`，无近期 silent 完成
- 接口：`Property_Bind/bindAfterEntry`
- 触发：登录页 `getPhoneNumber` 成功 → `afterLoginPropertyBind`；以及已登录时 `bootstrapPropertyEntry(hasLogin=true)`

### 手机号登录后绑定

- **已接：** MP `getPhoneNumber` → `$login` → `afterLoginPropertyBind`
- **未接：** 同页 `toLogin()`（账号密码/短信）登录成功路径 **未** 调用 `afterLoginPropertyBind`（见问题 P1-002）

### 选小区

- `NEED_COMMUNITY` / `40403` → `uni.showActionSheet` → `Property_Bind/bindWithCommId`
- 失败 toast，不阻断进店（非业主仅提示）

### App 与首页重复 bootstrap 保护

| 机制 | 说明 |
|------|------|
| `property_silent_jump_lock` | 约 **8s** 内二次 `tryPropertySilentJump` 直接 `inflight` 跳过 |
| `silent_done_at` | 约 **15s** 内 `tryPropertyBindAfterLogin` 跳过（除非 `force_rebind`） |
| App 门闩 | `getPropertyEntry()` 为空则不 bootstrap |

结论：双入口有保护，**不能 100% 排除竞态**（锁获取前双发），真机需确认 silentJump 只打一次。

---

## 4. 与安全猫入口互斥检查

| 位置 | 行为 |
|------|------|
| `index.onLoad` | `isAqmaoPack = channel_code+mobile+points+sign+timestamp` 时 **不** 调物业 bootstrap；后续仍走 `thirdMobileLoginOrRegister` |
| `App.onLaunch` | **无** 安全猫五参判断；五参含 mobile+channel_code 时会被 `captureChannelFromOptions` 当成入口 A，并可能 `silentJump` |

**结论：** 首页层互斥完整；**App 启动层缺少同等互斥** → 安全猫带参冷启动存在与物业 silentJump 并行风险（P1-001）。物业正式跳转（无 `points`）不受影响。

---

## 5. 其他工作区修改 / 未跟踪清单

### 小程序发包应包含

- `uniapp/common/propertyChannel.js`（及整个 `uniapp/common/`）
- `uniapp/App.vue`
- `uniapp/pages/index/index.vue`
- `uniapp/pages/index/login.vue`
- `uniapp/public/http.js`（当前已是生产；相对 HEAD 仅注释差异，可带可不纠结）

### 小程序发包不应混入

| 类型 | 路径示例 |
|------|----------|
| PHP 后端 | `shop/controllers/Property/`、`shop/modules/property/`、`shop/open-api/`、`shop_admin/.../Property/`、`account/...`、`PointsHistoryModel.php` 等 |
| 运维/文档 | `docs/**`、`docs/ops/**` |
| IDE | `uniapp/.hbuilderx/`、`.cursor/` |
| 模拟器 | `docs/ops/property-simulator*` |

**原则：** HBuilderX 只编译 `uniapp/` 源码树；勿把 PHP 拷进小程序包。后端已在生产部署的，与本次小程序上传分离。

---

## 6. 编译前兼容性（只读）

| 检查项 | 结果 |
|--------|------|
| Node/浏览器 API（`window`/`document`/`fs`） | `propertyChannel.js` **无** |
| 明显语法错误 | 未见 |
| 接口参数 | silentJump / bindAfterEntry / bindWithCommId 字段齐全；签名由服务端校验 |
| Promise | silentJump 有 `.catch`；login `afterLoginPropertyBind` 有空 `.catch`；App/index bootstrap **未** `.catch`（失败多在模块内转 failed） |
| 循环调用 | 无；双 bootstrap 靠锁抑制 |
| ActionSheet | 微信 `itemList` 通常 ≤6；小区过多可能失败（P2） |

---

## 7. 问题清单

### P0（发布阻断）

**无。** 生效 API 已是生产；业务四文件齐全且已引用。

### P1

| 编号 | 说明 | 建议 |
|------|------|------|
| P1-001 | App.onLaunch 未排除安全猫五参，可能与 `thirdMobileLoginOrRegister` 竞态 | 发版后真机/开发者工具用五参包回归；若失败再补互斥（本轮任务禁止改码） |
| P1-002 | MP 账号密码 `toLogin` 成功未走物业 bind | 入口 B 引导用「手机号快捷登录」；或下版补调用 |
| P1-003 | `propertyChannel.js` 仍 untracked，易漏拷 | 发包清单勾选确认磁盘文件在工程内 |

### P2

| 编号 | 说明 |
|------|------|
| P2-001 | App + 首页双 bootstrap，依赖 8s 锁；建议 Network 确认单次 silentJump |
| P2-002 | 选小区 ActionSheet 数量上限 |
| P2-003 | 空 `catch` / login 空 catch 不利排障 |

---

## 8. 是否允许进入 HBuilderX 编译

### **允许进入 HBuilderX 编译与微信开发者工具测试。**

前提（操作约束，非改码）：

1. 编译前再确认 `http.js` 第 1 行仍为 `https://www.wenxinkj.top`。  
2. 工程内包含 `uniapp/common/propertyChannel.js`。  
3. **不要**把 PHP/docs 当小程序上传内容。  
4. 编译后 Network 确认 Host 为 `www.wenxinkj.top`，并测：入口 A、入口 B（手机号登录）、安全猫五参、选小区（若有）。

**允许编译 ≠ 已可正式提审发布**；需体验版回归通过后再上传审核。

---

*报告路径：`docs/WECHAT_MINIPROGRAM_PROPERTY_FINAL_PACK_CHECK.md`*
