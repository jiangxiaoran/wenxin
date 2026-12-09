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
- **主导航（按用户确认）**：App 主 tabBar 沿用商城原来的 5 个 Tab（首页/分类/发现/购物车/我的，小程序仍隐藏「发现」），只把「首页」换成「家乡」（`pages/index/hometown`），图标沿用商城原图标、选中态绿色（新增 `static/icon/tab_cate_select_green.png`、`tab_find_select_green.png`）。进入家乡二级页后，底部用家乡导航 hx-tabbar（家乡/商城/购物车/我的），其中「商城」以普通页面打开原商城首页 `pages/index/index`，可返回。
- **返回首页**：`main.js` 的 `reLaunch('/index/index')` 统一改回家乡首页；订单完成页「返回首页」同样回家乡。发现页里明确写着「商城」的入口改为 `jump('/index/index')` 打开商城首页。分享/邀请链接仍落到 `pages/index/index`（由商城首页处理邀请参数），家乡首页收到旧参数也会转过去。
- **商城首页**：不再是 Tab 页，底部加家乡导航（商城高亮），可一键回家乡；发现页自带底栏里的「商城」也改为打开商城首页。
- 旧的 `static/icon/tab_hometown*.png` 已不再引用，**暂未删除**（删除需另行确认）。
- **区块图标**：新增 `static/hometown/` 60 个原创图标（区块标题、宫格、数据卡、支柱产业、赛道、奖牌、排名、游览信息、搜索分组等）。后台未上传图标时前端按顺序用这些默认图标。
- **页面**：镇首页 / 村首页 / 沿革 / 古迹 / 非遗 / 由来 / 名人馆 / 村史村志 / 大事记 / 搜索 按效果图逐块重排；横向滑动区一律隐藏滚动条（`show-scrollbar=false` + CSS）。
- **后端小改**：
  - 子项类型新增 `SECTION 图文段落`（由来页「仓颉与鸟迹书」左文右图），见 `HometownConstants`。
  - `Content&met=lists` 返回新增 `banners`：取 `hx_banner.position = 栏目编码` 的头图（如 `CELEBRITY` 名人馆头图）。
- **种子数据（004）**：按效果图校对文案：由来引文、鸟迹书段落、非遗三则故事（天雨粟/鬼夜哭/龙潜藏）+ 提示 + 三项保护、名人标签、大事记 7 条、村史村志小标题、名人馆头图。仍只用 INSERT，库里已有数据不会被覆盖。
- **配图**：首批内容图片仍为空（显示绿色占位），上线前需在后台上传**有授权**的实拍图。效果图里的图片只在本机做演示用（`shop/data/upload/hometown-demo/`，已被 git 忽略，不上传、不上线）。
- **本机预览工具**（不在仓库内）：`C:\Users\ammie	ools\hometown-preview`，`php -S 127.0.0.1:8099 router.php` 后打开 `/preview.html?page=pages/index/hometown`；改完页面先运行 `php build.php`。
## 部署勾选（测站，待确认后执行）

1. [ ] 备份库；按 001 → 004 执行 SQL（**不执行 005**）
2. [ ] 上传后端新增文件；`shop/modules/hometown/config/` 下按需放 `hometown.local.json`
3. [ ] 用 HBuilderX 重新发行 H5（`wap/`）与微信小程序；发行前确认 `http.js` baseUrl
4. [ ] 冒烟：家乡 Tab → 圣城街道首页 → 下辖村 → 三元朱村 → 村史村志/大事记；搜索「村」；选择家乡；后台「家乡」菜单增删改、村管理员只见本村、审核
5. [ ] 视觉回归：首页、分类、商品详情、购物车、下单、支付结果、订单、我的（改绿）

## 回滚

- 前端：回退 pages.json / uni.scss / main.js / index.vue 等 `TOUCH_EXISTING` 文件并重新发行。
- 后端：新增文件可留存（无入口即不生效）；如需移除菜单，删除 `menu_id` 93000–93099（需另行确认）。
- 数据：`hx_*` 为独立新表，不影响原有业务。
