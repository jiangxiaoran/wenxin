# 改动清单：hometown（家乡模块 P0：镇村门户 + 后台 + 全站改绿）

| 项 | 内容 |
|----|------|
| 功能 | 新增「家乡」底部 Tab（镇街首页 / 村首页 / 文化内容 / 搜索 / 选择家乡）、家乡后台（菜单 93000 段）、小程序/H5 全站主色改绿 |
| 设计依据 | 项目文件 `hometown/家乡模块-产品与技术设计-V1.0.md`（V1.1）、效果图 `docs/乡村app/` |
| 目标站点 | 先本地 → 测站；生产 `default` / `default2` 均需（同一套代码），**须另行确认后再部署** |
| 对应库 | `wfwx`（新增 47 张 `hx_*` 表 + 菜单 + 字典/种子），不改任何已有表结构 |
| 运行环境 | PHP 5.6 与 PHP 8.5 均已 `php -l` 通过；MySQL 5.5 已执行；SQL 不用 JSON 类型，可直接上 MySQL 8.4 |
| 日期 | 2026-12-09 |

## 改动文件表

### 后端（全部新增，可直接覆盖）

| 路径 | 操作 | 标记 | 可覆盖 | 目标站 | 说明 |
|------|------|------|--------|--------|------|
| `shop/modules/hometown/config/hometown.json` | 新增 | — | 是 | default/default2 | 模块配置（默认区域 370783001000、缓存秒数、限流）。密钥类放 `hometown.local.json`（不入库） |
| `shop/modules/hometown/lib/*.php`（8 个） | 新增 | — | 是 | default/default2 | Bootstrap、Db（utf8mb4、事务、转义）、Cache（Redis 版本号失效、限流）、Html（富文本白名单）、Auth（区域数据权限）、Constants、Exception、CtlTrait |
| `shop/modules/hometown/services/*.php`（9 个） | 新增 | — | 是 | default/default2 | 区域、页面装配、内容、搜索、我的家乡、后台 CRUD/元数据/操作日志 |
| `shop/controllers/Hometown/{Region,Page,Content,Search}Ctl.php` | 新增 | — | 是 | default/default2 | 前台接口 `index.php?ctl=Hometown_*&typ=json` |
| `shop_admin/controllers/Hometown/ManageCtl.php` | 新增 | — | 是 | default/default2 | 后台页面与接口；自带准入校验（AdminController 对 typ=json 不校验菜单权限） |
| `shop_admin/views/default/Hometown/Manage/*.php`（16 个） | 新增 | — | 是 | default/default2 | 元数据驱动的通用列表 `_crud.php` + 编辑弹窗 `edit.php` + 13 个实体页 |

### SQL（按顺序执行，均可重复执行）

| 路径 | 操作 | 标记 | 可上生产 | 说明 |
|------|------|------|----------|------|
| `docs/ops/sql/hometown/001_hx_schema.sql` | 新增 | — | 是 | 47 张 `hx_*` 表（`CREATE TABLE IF NOT EXISTS`） |
| `docs/ops/sql/hometown/002_admin_menu.sql` | 新增 | — | 是 | 后台菜单 93000 家乡 / 93010 区域 / 93020 装修 / 93030 内容 / 93090 权限，共 18 项；`rights_id` 复用 201 |
| `docs/ops/sql/hometown/003_base_dict_seed.sql` | 新增 | — | 是 | 19 个栏目、标签字典、12 个全局宫格入口 |
| `docs/ops/sql/hometown/004_first_regions_seed.sql` | 新增 | — | 是（内容待核实） | 首批区域：圣城街道 + 4 村、孙家集街道 + 三元朱村，及效果图初稿内容。**区划代码与统计数据标注「待核实」，图片为空待换授权素材** |
| `docs/ops/sql/hometown/005_local_demo_boards.sql` | 新增 | `DEV_ONLY` | **否** | 本地演示用榜单人物（虚构），**禁止上测站/生产** |
| `docs/ops/sql/hometown/006_p1_admin_menu.sql` | 新增 | — | 是 | 第二期后台菜单 93040–93082、栏目「红白理事会」「志愿服务」、宫格入口改指向（只改仍指向「建设中」的） |
| `docs/ops/sql/hometown/007_p1_subscribe.sql` | 新增 | — | 是 | 第二期订阅消息授权表 `hx_subscribe` |
| `docs/ops/sql/hometown/008_p2_civil_exchange.sql` | 新增 | — | 是 | 第三期：兑换单加幂等键/商城积分流水号/失败原因；后台菜单 93083、93084 |

### uniapp（小程序 / H5）

| 路径 | 操作 | 标记 | 可覆盖 | 说明 |
|------|------|------|--------|------|
| `uniapp/pages.json` | 修改 | `TOUCH_EXISTING` | 合并后是 | 启动页改为 `pages/index/hometown`；tabBar 改为 家乡/商城/购物车/我的；新增分包 `pages/hometown` 与预下载；所有 `#E50F41` 导航色改 `#2EA353`；选中图标换绿色新文件 |
| `uniapp/uni.scss` | 修改 | `TOUCH_EXISTING` | 合并后是 | 主题色改绿（`$mainColor #2EA353` 等）；新增 `$hx-*` 色板、字号、尺寸变量 |
| `uniapp/main.js` | 修改 | `TOUCH_EXISTING` | 合并后是 | `$mainColor` 等改绿；`jump()` 的 Tab 列表改为新 4 个；`carIndex` 统一为 2；APP 端不再把下标 2 改成「消息」 |
| `uniapp/pages/index/index.vue` | 修改 | `TOUCH_EXISTING` | 合并后是 | 商城页顶部加「分类」「发现(非微信)」入口；搜索框改自适应宽度 |
| `uniapp/pages/goods/detail.vue`、`goods/searchList.vue`、`order/orderTransport.vue`、`seller/goodList.vue`、`shop/goods.vue`、`shop/store.vue`、`store/goodSearch.vue`、`store/store.vue`、`user/declare.vue`、`user/declareDetail.vue`、`components/uni-rate/uni-rate.vue` | 修改 | `TOUCH_EXISTING` | 合并后是 | 硬编码红色改为 `$mainColor/$lightColor` 变量（模板内改为 `#2EA353`） |
| `uniapp/common/hometown.js` | 新增 | — | 是 | 家乡接口与跳转公共方法 |
| `uniapp/components/hx-nav/`、`hx-head/`、`hx-img/`、`hx-title/`、`hx-region-page/` | 新增 | — | 是 | 绿色导航栏、频道+面包屑、图片占位、区块标题、镇/村首页（主包，Tab 页要用） |
| `uniapp/pages/index/hometown.vue` | 新增 | — | 是 | 「家乡」Tab 页（主包）；带 invite/channel_code/scene 等旧参数时转回商城首页处理 |
| `uniapp/pages/hometown/*`（8 页 + `hometown.scss`） | 新增 | — | 是 | 分包：region、content、list、record、chronicle、search、picker、soon |
| `uniapp/static/icon/tab_hometown.png`、`tab_hometown_select.png`、`tab_{home,car,my}_select_green.png` | 新增 | — | 是 | Tab 图标（原红色图标未覆盖） |
| `uniapp/public/http.js` | **不改** | — | — | 本地联调时临时改 baseUrl，提交前须改回生产 |
| 本清单 | 新增 | `DO_NOT_DEPLOY` | — | |

## 与设计文档的偏差（已知）

1. Tab 页路径为 `pages/index/hometown`（设计写 `pages/hometown/index`）：小程序分包根 `pages/hometown` 下不能放主包页面。
2. 镇首页「历史沿革」按时间正序取前 5 条（夏/商/西周/春秋战国/秦），与效果图挑选的 5 条略有不同；可在后台调排序。
3. 区块标题图标、宫格图标、荣誉奖章、页面宣纸纹理等需设计切图；目前用色块/文字占位，后台上传图标后自动替换。
4. 频道「产业招商/便民服务/好物直达/农技在线」与「地图模式」为 P1，点击提示「即将开放」。
5. 字号按推荐方案（正文 28rpx、最小 24rpx），全部集中在 `uni.scss` 的 `$hx-fs-*`，改方案只改这里。

## 第二轮：按效果图整改（底部导航、视觉还原、滚动条）

- **底部导航**：新增组件 `components/hx-tabbar`，所有家乡子页面（区域页、详情、名人馆、村史村志、大事记、搜索、选择家乡、建设中）底部都显示 家乡/商城/购物车/我的，与效果图一致；Tab 页仍用原生 tabBar。
- **主导航（用户 2026-12-10 定为方案 A）**：App 主 tabBar 与原商城完全一致（首页/分类/发现/购物车/我的，小程序仍隐藏「发现」），「首页」就是原商城首页 `pages/index/index`，也是启动页；图标沿用商城原图标、选中态绿色（新增 `static/icon/tab_cate_select_green.png`、`tab_find_select_green.png`）。分类、发现、返回首页等跳转全部是商城原逻辑。
- **家乡入口**：只在商城首页——顶部搜索框右侧「家乡」图标，以及金刚区下方「我的家乡」入口卡片。家乡首页 `pages/index/hometown` 是普通页面（不在 tabBar），左上角返回回商城首页；家乡各页底部用家乡导航 hx-tabbar（家乡/商城/购物车/我的），「家乡」退回家乡首页，「商城」回 App 首页。
- 分享/邀请链接仍落到 `pages/index/index`；家乡首页收到旧参数也会转过去。
- 旧的 `static/icon/tab_hometown*.png` 已不再引用，**暂未删除**（删除需另行确认）。
- **区块图标**：新增 `static/hometown/` 60 个原创图标（区块标题、宫格、数据卡、支柱产业、赛道、奖牌、排名、游览信息、搜索分组等）。后台未上传图标时前端按顺序用这些默认图标。
- **页面**：镇首页 / 村首页 / 沿革 / 古迹 / 非遗 / 由来 / 名人馆 / 村史村志 / 大事记 / 搜索 按效果图逐块重排；横向滑动区一律隐藏滚动条（`show-scrollbar=false` + CSS）。
- **后端小改**：
  - 子项类型新增 `SECTION 图文段落`（由来页「仓颉与鸟迹书」左文右图），见 `HometownConstants`。
  - `Content&met=lists` 返回新增 `banners`：取 `hx_banner.position = 栏目编码` 的头图（如 `CELEBRITY` 名人馆头图）。
- **种子数据（004）**：按效果图校对文案：由来引文、鸟迹书段落、非遗三则故事（天雨粟/鬼夜哭/龙潜藏）+ 提示 + 三项保护、名人标签、大事记 7 条、村史村志小标题、名人馆头图。仍只用 INSERT，库里已有数据不会被覆盖。
- **配图**：首批内容图片仍为空（显示绿色占位），上线前需在后台上传**有授权**的实拍图。效果图里的图片只在本机做演示用（`shop/data/upload/hometown-demo/`，已被 git 忽略，不上传、不上线）。
- **本机预览工具**（不在仓库内）：`C:\Users\ammie\tools\hometown-preview`，`php -S 127.0.0.1:8099 router.php` 后打开 `/preview.html?page=pages/index/hometown`；改完页面先运行 `php build.php`。
## 第二期（P1 治理互动）

### 1. 排行榜评选投票（设计 §4.5）
- **前台接口** `shop/controllers/Hometown/BoardCtl.php`：`lists`（区域榜单+前三）、`detail`（排名+本人今日剩余票数）、`candidate`（事迹）、`vote`（仅 POST）。逻辑在 `services/HometownBoardService.php`。
- **投票防刷**：须登录且绑定手机号；每人每榜每天 N 票、同一候选人每天 M 票（事务内锁本人当天投票行再判断，`hx_vote_log` 唯一键兜底）；同设备每天不超过 N 票、同 IP 每天不超过 N×20 票（Redis，只统计成功的票）；单候选人 10 分钟增票超过阈值自动冻结并写后台日志。
- **阶段**：草稿 → 开始投票 → 到点自动截止（或手动结束）→ 后台「确认公示」写入最终名次（同票同名次，冻结者不排名）→ 归档。确认前前台只显示实时票数、不显示最终名次。认定型榜单（星级文明户等）无投票，直接「发布」。
- **后台**：家乡 → 排行榜评选（菜单 93040–93043，SQL `006_p1_admin_menu.sql`）：榜单（开始/结束/重新计票/确认公示/发布/归档）、候选人（通过/驳回/冻结/解冻）、投票记录（按榜单/日期/IP/设备查，作废须填原因，票数按明细重算）。所有动作写 `hx_admin_log`。投票开始后不能改限票规则、不能新增或驳回候选人；有票的候选人不能删除。
- **前端页面** `pages/hometown/board.vue`（按效果图「排行榜」）：同类榜单切换、领奖台前三、第 4 名起列表、投票按钮（已投/用完/核查中三态）、事迹弹层、评选规则；镇/村首页的榜单区块点击进入。
- **登录态修正**：`HometownCtlTrait::hxUid()` 在父类未解析登录时显式调用 `Zero_Perm::checkUserPerm()`（原来只有开了统计插件才会解析 perm_id/perm_key，家乡需要登录的接口拿不到用户）。
- **SQL**：本期无表结构变更（`hx_board/hx_candidate/hx_vote_log` 已在 001 建好）。上线只需执行 006（可重复执行）。本机演示数据 `local_p1_board_voting.sql` 在仓库外，**禁止在测站/生产执行**。

### 2. 书记会客厅（设计 §4.6）
- **前台接口**：`Hometown_Message`（`hall` 会客厅首页 / `publicList` 办理公示 / `create` 提交〔POST〕/ `myList` / `detail` / `rate` 评价〔POST〕）、`Hometown_Appointment`（`slots` 未来 14 天时段 / `book`〔POST〕/ `myList` / `cancel`〔POST〕）。逻辑在 `services/HometownGuestService.php`。
- **三个渠道**：在线留言（实名，可选是否同意公示）、意见信箱（可匿名：前台不显示，后台仍能看到留言人，防滥用）、监督举报（固定交镇街办理，村管理员看不到，不公示）。提交须登录且绑定手机号；每人每天最多 10 条（`message_daily_limit`）；敏感词表 `sensitive_words`（私有词库放 `hometown.local.json`）；图片最多 6 张，走商城 `Media&met=uploadImage`。
- **办理流程**：待受理 →「受理」→ 办理中（可多次「回复」）→「办结」（必须填办理回复）→ 村民评价（满意/基本满意/不满意，只能评一次）；「关闭」须填原因；村级可「转镇街」。每步写 `hx_guest_message_log`、`hx_admin_log`，并给留言人发站内信（`shop_user_message`，系统消息）。状态更新带原状态条件，两人同时操作不会互相覆盖。
- **督办**：超过 3 天未受理的留言，后台打开「留言办理」列表时自动标记督办（`urged_at`）并写日志，列表标红「超期」。无需定时任务。
- **办理公示**：只展示「留言人同意公开 + 管理员点了公示 + 有办理回复」的留言；内容自动隐去手机号、身份证号、门牌号；不显示留言人。
- **办理数据**：回复率、已办结件数、平均响应天数（受理时间 − 提交时间），只统计留言和信箱，缓存 5 分钟，办理后立即刷新。
- **预约面谈**：后台按村设时段和名额（新增时可一次复制到后续 N 天、可跳过周末）；预约用条件更新 `booked<quota` 防超约，同一时段同一人只能约一次，每人最多 3 个未完成预约；本人可在时段开始前取消（释放名额）；后台确认/完成/未到/取消（取消须填原因）并站内信通知。已有人预约的时段不能改日期/时段，名额不能少于已约人数。
- **后台**：家乡 → 书记会客厅（菜单 93050–93054）：留言办理、预约记录、预约时段、村干部名片。
- **前端页面**：`hall.vue`（按效果图「村03」：干部名片、服务入口四宫格、办理数据、办理公示）、`message-form.vue`、`appointment.vue`、`messages.vue`（我的留言/我的预约、办理公示列表）、`message-detail.vue`（办理过程与评价）。村首页宫格「书记会客厅」由 006 末尾的 UPDATE 从「建设中」改为会客厅（只改仍指向建设中的默认入口）。
- **SQL**：无表结构变更（001 已建）。006 已追加会客厅菜单和入口链接，可重复执行。

### 3. 三务公开 + 监督举报（设计 §4.8）
- **前台**：`pages/hometown/affairs.vue`（按效果图「村06」）：村务公开 / 财务公开 / 惠民政策三个 Tab，条目显示日期、附件标记、浏览量；底部「监督举报」显示已公开总数，进入举报表单（选择类型：村务/财务/惠民政策/干部作风/其他），举报直达镇街。惠民政策同时显示所属镇街发布的政策。接口 `Hometown_Content&met=affairs`（Tab 与条数），列表沿用 `met=lists`（新增 `with_parent=1`）。Tab 可在 `hometown.json` 的 `affairs_columns` 增加（如党务公开）。
- **附件**：后台内容编辑新增「附件」（PDF/Word/Excel/PPT/图片，最多 10 个，单个 ≤ 20MB），走商城 `Media&met=uploadFile`。文档地址自动从 `image.php/` 改为直链（`image.php` 只处理图片，文档会返回空内容）。详情页显示附件大小；图片附件直接预览，文档 H5 新窗口打开、小程序下载后 `openDocument` 预览。
- **留痕**：村务、财务公开已发布后修改须填写修改原因并保存历史版本（P0 已有）；详情页公开「发布后修改过 N 次、最近一次时间和原因」，历史快照只在后台。
- **其他**：面包屑在 H5 下会折成两行（`text` 默认 `white-space: pre-line`），已在 `hx-head` 修正为单行横滑。
- **SQL**：无表结构变更。006 末尾追加村首页宫格「三务公开」入口改为三务公开页，可重复执行。

### 4. 议事协商（设计 §4.7，投票只作民意参考）
- **前台接口** `Hometown_Topic`：`home`（当前议题 + 列表）、`detail`、`comments`、`comment`〔POST〕、`vote`〔POST，YES/NO/ABSTAIN〕、`propose`〔POST〕、`mine`。逻辑在 `services/HometownTopicService.php`。
- **流程**：提出议题 → 民主协商（有人发表意见自动进入）→ 后台「开始投票」（须先设截止时间，至少 1 小时后）→ 到点自动截止或「提前截止」→ 后台选「采纳 / 部分采纳 / 暂不采纳」并填写说明后公示 →「执行」，在编辑里填写执行进度（文字 + 图片，公开展示）→ 归档。
- **投票口径**：登录并绑定手机号的会员每个议题 1 票，截止前可改票（以最后一次为准）；投票时锁议题行串行处理，票数每次按明细重算，并发改票测试票数一致。前台只显示比例和票数，不显示通过与否，固定显示「不替代村民会议表决」声明。
- **提议与审核**：村民提议进入「待审核」，村管理员审核通过或不予立项（须填原因，站内信通知提议人）；村管理员自己发起的议题需镇街审核，镇街/平台发起的直接发布。投票开始后不能改议题内容，只能延长截止时间；已开始投票的议题不能删除。
- **协商意见**：敏感词检查，每人每天 20 条；昵称脱敏显示（不显示手机号）；后台「协商意见」可隐藏/恢复（须填原因，写日志）。
- **后台**：家乡 → 议事协商（菜单 93060–93062）：议题管理、协商意见。后台管理对象名允许下划线（`topic_comment`），新增按父表区域过滤的 `parent` 数据范围。
- **前端页面**：`topics.vue`（按效果图「村05」：协商流程、进行中议题票数条、议题列表、我要提议/我的提议）、`topic.vue`（说明、投票/改票、采纳意见、执行进度、协商意见）、`topic-propose.vue`；组件 `hx-topic-flow`。村首页宫格「议事协商」由 006 改为议事协商页。
- **SQL**：无表结构变更（001 已建 `hx_topic*`，投票明细复用 `hx_vote_log`，biz_type=TOPIC）。

### 5. 村民认证（设计 §2 角色、§9-2 个人信息保护）
- **上线前必须配置密钥**：在服务器 `shop/modules/hometown/config/hometown.local.json` 里加 `"id_card_hmac_key": "<64 位随机十六进制>"`（可用 `php -r "echo bin2hex(random_bytes(32));"` 生成）。该文件已加入 `.gitignore`，不入仓库；**密钥一旦启用不要更换**，换了以后已有记录无法再做同证查重。未配置时前台显示「暂未开放」，接口拒绝受理。
- **前台接口** `Hometown_Resident`：`status`（本人认证状态）、`apply`〔POST region_id, real_name, id_card, household_no, is_household_head〕、`revoke`〔POST id，本人撤销〕。逻辑在 `services/HometownResidentService.php`。
- **规则**：须登录并绑定手机号；只能认证村级；18 位身份证带校验码检查；同一会员同时只能在一个村待审/已认证；同一身份证在同一个村只能由一个账号认证。
- **个人信息保护**：身份证号不存原文，只存 HMAC-SHA256 摘要 + 后 4 位；驳回、后台撤销、本人撤销都会清空姓名、身份证摘要、后 4 位和户号；后台列表手机号脱敏；操作日志只记脱敏姓名。
- **后台**：家乡 → 村民认证（菜单 93070–93071），村管理员核对后「通过 / 驳回（填原因）/ 撤销（填原因）」，均站内信通知本人。
- **联动**：议题详情里认证村民的意见显示「本村村民」标识，投票区显示「其中本村认证村民 N 票」（只作参考维度）。
- **前端页面**：`resident.vue`；村首页底部新增「我是本村村民，申请认证」入口。
- **SQL**：无表结构变更（001 已建 `hx_resident`）；006 末尾追加菜单，可重复执行。

### 6. 乡风文明 + 文明积分（设计 §4.9）
- **前台接口** `Hometown_Civil`：`page`（文明评选、文明实践 6 宫格、本人积分动态）、`mine`（余额、本年累计、已兑换、本村排名、规则、明细第一页）、`logs`（明细分页）。逻辑在 `services/HometownCivilService.php`。
- **账本**：`hx_civil_points` 按「会员 + 村 + 年度」记账，`hx_civil_points_log` 只增不改，`idem_key` 唯一防重复；每次变动锁账户行，余额不能为负。
- **后台发放**：家乡 → 文明积分（菜单 93080–93082）→「发放积分」：选村，填写发放对象（手机号、会员账号或会员 ID，每行一个，单次最多 200 人）、分值（每人 1–100，负数为扣减冲正）、事由和说明。同一事由同一分值 10 分钟内对同一人只发一次；返回成功人数、合并的重复行、未找到的会员、余额不足的人。每笔都站内信通知。「积分账户」页按村按年度看排名。
- **年度清零**：每年 12 月 31 日后清零上一年度余额（写「年度清零」流水，幂等）；12 月 1–3 日、24–26 日各提醒一次有余额的村民。**需加定时任务**：`10 1 * * * curl -L 域名/shop/task/crons/hometown_civil.php`；访问乡风文明页时也会补跑清零（每小时最多一次）。
- **兑换**（兑换商城积分 / 兑换商品，成本由村级店铺承担）属第三期「产业与交易」，本期前台显示「即将开放」。
- **文明评选**：取本村「文明评选」类榜单（没有则取所属镇街的），在后台排行榜里新建分类为「文明评选」的榜单即可（如五好家庭、好媳妇、好婆婆）。
- **文明实践宫格**：村规民约、红白理事会、志愿服务、道德讲堂打开对应栏目列表；诚信榜打开编码为 `CREDIT` 的榜单（没有则显示建设中）；可在 `hometown.json` 的 `civil_practice` 覆盖。006 新增栏目「红白理事会」（CIVIL_COUNCIL）、「志愿服务」（VOLUNTEER）。
- **前端页面**：`civil.vue`（按效果图「乡风文明」）、`civil-points.vue`；图标和评选插画从效果图裁切，放在 `static/hometown/civil-*.png`。村首页宫格「乡风文明」由 006 改为乡风文明页。
- **顺带修复（乡风文明一节）**：后台通用列表页把管理对象名里的下划线去掉了，导致「协商意见」列表打不开；已改为允许下划线。

### 7. 地图模式（设计 §4.15）
- **前台接口** `Hometown_Region&met=map&region_id=&kind=VILLAGES|SCENE`：镇街返回下辖村庄点位，村返回本村风貌点位；中心点取本区域坐标，没有则取点位平均值；没录坐标的放在 `unplaced` 单独列出。
- **前端**：镇街首页「下辖村庄」、村首页「本村风貌」的「地图模式」由「即将开放」改为打开 `map.vue`：地图标注（选中变橙色）、点选后显示卡片（查看 / 导航）、点位列表、暂未标注位置列表；首次进入自动缩放到全部点位。
- **数据**：坐标用 GCJ-02（腾讯/高德坐标），在后台「区域管理」和内容编辑里填经纬度，字段说明里写了坐标拾取器地址。**上线前需录入首批村庄和风貌点坐标**，否则地图页只显示「还没有标注位置」。
- **H5 地图**：用 manifest 里已有的腾讯地图 key；正式域名需在腾讯位置服务控制台把该 key 的域名白名单加上 H5 域名。小程序端用自带地图，无需 key。
- **SQL**：无。

### 8. 小程序订阅消息（设计 §5.4）
- **作用**：在站内信之外，给开启了提醒的用户发微信订阅消息。五个场景：留言办理进度（GUEST）、预约面谈结果（APPOINTMENT）、议题进展（TOPIC）、村民认证结果（RESIDENT）、文明积分变动及年底清零提醒（CIVIL）。
- **前端**：提交留言、预约、提议、认证申请时，先弹微信「允许发送通知」，然后照常提交；用户拒绝不影响提交。「我的积分」页有「开启积分变动提醒」按钮。只在微信小程序里出现，H5/App 不弹。
- **一次性订阅**：用户每点一次「允许」只能发一条，后端按「会员+模板」记剩余次数（上限 20），发一条减一次；用户在微信里关掉通知（43101）后不再发。
- **新增接口**：`Hometown_Notify&met=templates`（已配置的模板）、`Hometown_Notify&met=subscribe`（POST code、accepted）。
- **SQL**：`007_p1_subscribe.sql`（新建 `hx_subscribe`，可重复执行）。
- **上线前要做**：
  1. 在微信公众平台 → 小程序 → 订阅消息，从公共模板库选五个模板，记下模板ID和字段名。
  2. 在服务器的 `hometown.local.json`（不入仓库）里加 `wx_subscribe`，按模板字段把内容对上，例如：
     ```json
     "wx_subscribe": {
       "GUEST": {"id": "模板ID", "page": "pages/hometown/message-detail", "fields": {"thing1": "title", "phrase2": "status", "thing3": "remark", "time4": "time"}}
     }
     ```
     `fields` 的值可选 `title`（事项）、`status`（状态）、`remark`（说明）、`time`（时间）、`name`（村名）；内容按微信字段类型自动截断（thing 20 字、phrase 5 字等）。没配置的场景不发。
  3. 小程序 AppID/AppSecret 沿用商城后台已有的 `wechat_xcx_app_id/secret`；access_token 缓存在 Redis，不依赖会话。
  4. 正式发版前可先设 `"wx_subscribe_state": "trial"`（体验版），上线后改回 `formal` 或删掉。
- **本机测试**：`wx_subscribe_dry_run: true` 时不调微信，只把要发的内容写到日志和 Redis，用来核对字段。**线上不要开这个开关。**

### 9. 村长手机管理端（设计 §8.2）
- **谁能用**：在后台「管理员区域绑定」里绑定了镇街或村的会员（`hx_admin_region` 启用中）。登录后「我的」页出现「村务管理」入口；没有绑定的看不到，直接打开页面也会提示无权限。商城后台的平台运营不走手机端，仍用电脑后台。
- **能做什么**（`pages/hometown/admin/*`）：
  - 工作台：管辖镇村切换、四类待办数（留言、预约、提议、认证）、超期未受理提醒。
  - 留言办理：待办/已办列表，详情里受理、回复、回复并办结、转镇街、关闭；匿名留言在手机上不显示留言人。
  - 预约面谈：确认、已接待、未到、取消（取消须填原因）。
  - 审核：村民提议通过/不予立项（村委自己发起的仍由镇街审核）、村民认证通过/驳回、已认证村民名单。
  - 发放文明积分：勾选本村认证村民发放或扣减，不能手输手机号，结果弹框显示成功和跳过人数。
- **规则**：所有办理动作复用电脑后台同一套方法，区域权限、状态校验、操作日志（`hx_admin_log`，操作人为该会员）、站内信和微信提醒都一致。村管理员看不到转到镇街办理的举报。
- **暂不在手机端**：发布村务、三务公开、栏目内容、排行榜维护，仍在电脑后台。
- **新增接口**：`Hometown_Mgr&met=entry|home|messages|message|appointments|topics|residents`，POST `act`、`grant`。
- **SQL**：无。
- **订阅消息补充**：留言「已受理」只发站内信，微信提醒留给回复、办结、关闭（一次性订阅只能发一条）。

## 第三期（P2 产业与交易）

### 1. 文明积分兑换商城积分（设计 §4.9「使用」）

按商城现有积分系统入账，不另建积分体系：

- **商城积分**：调商城的 `User_ResourceModel::points()`，写 `shop_user_points_history`、加 `pay_user_resource.user_points`。新增积分类型 **20「文明积分兑换」**（`account/modules/pay/models/PointsTypeModel.php` 加常量，`shop/models/User/PointsHistoryModel.php` 的 `fixPointType` 加显示名；16 留给物业缴费奖励）。会员在商城「我的积分」里看到，在积分商城里和其它积分一样用。
- **文明积分**：照旧走家乡独立账本，流水类型「兑换商城积分」。
- **比例、成本、额度**：后台「文明积分 → 村级店铺与兑换设置」每村一行：承担成本的商城店铺、1 文明积分换多少商城积分（0 = 不开放）、每分折算成本（分）、每月成本上限（分，0 = 不限）、线下结算收款方。只有平台运营能改。
- **防错**：同一次提交重复点只记一笔（请求号幂等）；月度上限在锁住设置行后检查，并发不会超；商城积分入账失败自动退回文明积分；进程中断留下的「处理中」单由每日任务核对（商城有流水记成功，没有则退回）。
- **对账**：后台「文明积分 → 兑换记录」按结算月份筛选，列表上方显示各店铺当月成功兑换笔数、积分和应承担成本。
- **前台**：我的文明积分 →「兑换商城积分」页：两边余额、比例、快捷数量、确认弹窗、兑换记录、去积分商城。本村未配置时显示「暂未开放」。
- **改了商城核心文件两处**（只加不改）：`PointsTypeModel.php`、`PointsHistoryModel.php`，上线时随家乡模块一起覆盖。

## 第二期上线说明

### 本机实测结果（2026-12-10）
- 后台：家乡下 35 个菜单都能找到对应页面；25 个管理对象的列表和字段说明接口全部正常。
- 前台 H5：家乡 30 个页面逐个打开，无报错、无「加载失败」；村长手机端 6 个页面实际点过受理、回复、审核、发积分。
- 权限：解绑后手机端立即无权限；只绑村的管理员看不到转镇街的举报，也打不开其他村的数据。
- PHP 5.6 和 PHP 8.5 语法检查全部通过。订阅消息只做了模拟发送（本机没有真实模板）。

### 上线前需要准备
1. **微信订阅消息模板**：在微信公众平台为小程序选 5 个模板（见第 8 节），把模板 ID 和字段写进服务器的 `hometown.local.json`。没配的场景只发站内信，不影响使用。
2. **身份证摘要密钥**：服务器 `hometown.local.json` 里配置 `id_card_hmac_key`（32 位以上随机串，**上线后不能再改**，改了已认证的身份证会对不上）。不配则村民认证提示「未开通」。
3. **地图坐标**：后台给镇村和风貌点录入 GCJ-02 经纬度；H5 要在腾讯位置服务控制台把正式域名加进 key 白名单。
4. **管理员绑定**：后台「管理员与权限 → 区域管理员」按手机号把村干部绑定到村，绑定后手机端才出现「村务管理」。
5. **定时任务**：`10 1 * * * curl -L 域名/shop/task/crons/hometown_civil.php`（文明积分年度清零、年底提醒；会客厅超过 3 天未受理的留言也由它自动督办；文明积分兑换中断单由它核对）。

## 部署勾选（测站，待确认后执行）

1. [ ] 备份库；按 001 → 004 执行 SQL（**不执行 005**），再执行 006、007、008
2. [ ] 上传后端新增/修改文件（`shop/modules/hometown/`、`shop/controllers/Hometown/`、`shop_admin/controllers/Hometown/`、`shop_admin/views/default/Hometown/`、`shop/task/crons/hometown_civil.php`）；服务器上放 `hometown.local.json`（不入仓库，含 HMAC 密钥和订阅模板）
3. [ ] 加定时任务（见上）
4. [ ] 用 HBuilderX 重新发行 H5（`wap/`）与微信小程序；发行前确认 `http.js` baseUrl；小程序后台确认已开通订阅消息、`request` 合法域名含接口域名
5. [ ] 冒烟（第一期）：家乡 Tab → 圣城街道首页 → 下辖村 → 三元朱村 → 村史村志/大事记；搜索「村」；选择家乡；后台「家乡」菜单增删改、村管理员只见本村、审核
6. [ ] 冒烟（第二期）：排行榜投票；会客厅留言 → 后台/手机端受理回复办结 → 留言人收到站内信；预约面谈；三务公开附件；议事提议 → 审核 → 投票 → 采纳；村民认证申请 → 审核；后台发文明积分 → 我的积分；地图模式；「我的」→ 村务管理
7. [ ] 视觉回归：首页、分类、商品详情、购物车、下单、支付结果、订单、我的（改绿，新增「村务管理」入口只对绑定的管理员显示）

## 回滚

- 前端：回退 pages.json / uni.scss / main.js / index.vue / user.vue 等 `TOUCH_EXISTING` 文件并重新发行。
- 后端：新增文件可留存（无入口即不生效）；如需移除菜单，删除 `menu_id` 93000–93099（需另行确认）。
- 数据：`hx_*` 为独立新表，不影响原有业务；第二期新增 `hx_subscribe` 同样独立。
- 定时任务：注释掉 `hometown_civil.php` 一行即可停用清零和提醒。
