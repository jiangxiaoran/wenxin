# 改动清单：property-channel-product-clone

| 项 | 内容 |
|----|------|
| 功能 | 安全猫渠道商品 → 天山物业渠道 **独立副本**（等级 **6 → 7**，与线上一致） |
| 目标站点 | **先 T：`mall-dev`**；生产评估后 **`default`（shop/`wfwx`）**；不涉及 `default2`/`wfwx2` 除非确认店铺商品也在该站 |
| 对应库 | 本机 `3307/wfwx`（已测）；测站库；生产 `wfwx` |
| 日期 | 2026-11-16 |
| 本机验收 | 曾按 2→6 全量复制后，已按线上口径把物业副本迁到等级 **7**（2599）；等级/渠道对齐见 `align-levels-channels-to-prod.md` |

## 设计原则

- [x] 尽量独立新文件；业务复制复用现有 `copyProduct`，仅修一处存量缺陷
- [x] 未改 `*config*.ini.php` / Redis / DB 配置文件（CLI 仅进程内改 registry）
- [x] 不整包覆盖；上线只增量拷贝下表「可发布」项
- [x] 商品数据**不**从本机整包导入服务端（各环境各自跑复制，避免 `product_id` 冲突）

## 机制

商品不绑 `channel_id`。渠道 `user_level_id` → 用户等级 → `shop_product_index.access_user_level_id`。

| 渠道 | ID / Code | 等级（与线上一致） |
|------|-----------|-------------------|
| 安全猫 | 1001 / 10001 | **6 安全猫会员** |
| 天山物业 | 1003 / 10003 | **7 天山物业会员** |

独立副本走 `Product_BaseModel::copyProduct()`（与后台「分类商品批量复制」同源）：新 `product_id` / `item_id`，积分价随源商品复制，现金价按 `ratio`（本机用 `1` 保持原价）。默认 CLI：`--src-level=6 --dst-level=7`。

## 改动文件表

| 路径（相对仓库/站点根） | 操作 | 标记 | 可覆盖线上同名 | 目标站 | 说明 |
|-------------------------|------|------|----------------|--------|------|
| `shop/models/Product/BaseModel.php` | 修改 | `TOUCH_EXISTING` | **是（合并后）** | mall-dev → default | `copyProduct` 内新增一行：写入前强制 `product_update_time = get_datetime()` |
| `docs/ops/sql/property/013_property_level_and_channel_local.sql` | 新增 | 已过时 | 否 | — | 早期 6=物业；请改用 **014** |
| `docs/ops/sql/property/014_align_levels_channels_to_prod.sql` | 新增 | SQL | 否（手工） | 本机/测站共享库 | 等级 1～7 + 渠道 1001→6 / 1003→7，与线上一致 |
| `docs/ops/deploy/dev-env/batch_copy_aqm_to_property.php` | 新增 | `DO_NOT_DEPLOY` | — | 仅本机/运维机 | CLI 批量复制；内含本机 Redis `6379`/空密码 patch |
| `docs/ops/deploy/dev-env/_clone_all.log` | 新增 | `DO_NOT_DEPLOY` | — | — | 本机全量跑批日志 |
| 本清单 | 新增 | `DO_NOT_DEPLOY` | — | — | |

### `BaseModel.php` 精确改动（部署合并用）

位置：`copyProduct()`，在设置 `product_add_time` / `product_sale_time` 之后、`proportion_id` 之前：

```php
// MySQL 8 拒绝源商品遗留的 null/'0000-00-00' 写入 datetime
$product_base['product_update_time']   = get_datetime();
```

- **原因**：源商品 `product_update_time` 常为 `NULL` 或 `0000-00-00 00:00:00`；本机 MySQL 8 / 严格 sql_mode 下 `save` 失败（`Incorrect datetime value`）。测站/生产若同为 MySQL 8 或同等严格模式，**必须带此修复**，否则后台批量复制与 CLI 都会失败。
- **合并规则**：以**目标站线上文件为基线**合入上述 2 行；勿用整文件无脑覆盖（`default` 与本地可能有存量漂移）。
- **影响面**：所有走 `copyProduct` 的复制（分类/品牌批量复制、本 CLI），不改价逻辑、不改等级写入逻辑。

## 数据库 / 配置

| 项 | 是否需要 | 说明 |
|----|----------|------|
| SQL：等级 6 + 渠道 1003 | 按环境 | 本机已执行 013。测站：可跑 013 或手工插入同等数据，**换测站专用 `channel_secret`**。生产：**禁止**使用 013 中的 `local_wy10003_dev_only`；若线上已有等级/渠道则只核对 `user_level_id=6` 绑定，缺则手工建 |
| 商品副本数据 | 各环境自建 | **不要**把本机 2599 条副本 SQL dump 到服务端；在目标环境执行 CLI 或后台「分类商品批量复制」 |
| 配置 ini | 否 | 不改 cache/redis/db 配置文件 |

### 核对 SQL（各环境执行后）

```sql
SELECT user_level_id, user_level_name, price_increase_rate
FROM account_base_user_level WHERE user_level_id IN (2,6);

SELECT channel_id, channel_code, channel_name, user_level_id, is_delete
FROM shop_external_channel WHERE channel_id IN (1001,1003);

-- 副本完成后
SELECT COUNT(*) AS level6_onsale
FROM shop_product_index
WHERE store_id=14 AND FIND_IN_SET('6', access_user_level_id) AND product_state_id=1001;
```

## 本机验收记录（L）

| 步骤 | 结果 |
|------|------|
| 013：等级 6 + 渠道 1003 | 已就绪 |
| CLI Redis：配置 6380 vs 本机 6379 | 脚本内临时改 registry，未改 ini |
| dry-run `--limit=5` | 通过 |
| 小批 `--limit=3` | `5276→16292`、`7404→16293`、`7405→16294`；价不变、等级 6 |
| 全量 `--all` | `ok=2596 skip=3 fail=0`；等级 6 上架 2599；源等级 2 仍在 |
| 渠道 `10003` 静默登录验列表 | **待做** |

默认跑批参数：`store_id=14`，`proportion_id=16`，`ratio=1`，仅 `product_state_id=1001`，`src-level=6`，`dst-level=7`。

## 同步到服务端（T → 可选 P）

### 节奏

1. **先发代码**：`BaseModel.php`（合并后增量拷贝）
2. **再库**：确认等级 6 + 渠道 1003（测站可参考 013；生产手工/已有则跳过）
3. **再数据**：在**目标机**跑复制（CLI 或后台），不要搬本机商品 ID
4. **冒烟**：后台复制一条；渠道 `10003` 登录只见等级 6

### 部署勾选（测站 mall-dev）

1. [ ] 确认目录：`/home/wwwroot/mall-dev`（勿碰 `default`/`default2`）
2. [ ] 备份线上：`shop/models/Product/BaseModel.php` → `BaseModel.php.bak.product-clone.YYYYMMDD`
3. [ ] 以线上 BaseModel 为基线合入 `product_update_time` 两行后上传
4. [ ] 库：等级 6 / 渠道 1003（测站密钥，非本机 secret）
5. [ ] 数据：小批复制（后台或 CLI `--limit=20`）→ 确认后再全量
6. [ ] 冒烟见下表
7. [ ] 回滚：恢复 BaseModel 备份；副本商品按 `access_user_level_id=6 AND copy_product_id>0` 删除（勿动等级 2 源）

### 生产（default）额外注意

- [ ] 目标确认后再动手；**禁止**混 `default2`/`wfwx2`
- [ ] 013 **不**直接用于生产；渠道密钥全新
- [ ] 先小批冒烟再全量；全量约 2600 SKU，选业务低峰
- [ ] 禁止模拟器/本机 grant 打正式域名

### CLI 在服务端使用时

- **本机专用**：`batch_copy_aqm_to_property.php`（内含 Redis 6379 patch，**禁止**上生产）
- **测站/生产**：`batch_copy_aqm_to_property_server.php`（不改 Redis；生产须 `--confirm-prod`）
- 操作手册：`docs/ops/deploy/dev-env/RUN-batch-copy-aqm-to-property-prod.md`
- 或改用后台：**商品 → 分类商品批量复制**，源等级=**6**，目标=**7**，上浮比例=`1`，分销选 proportion_id=16（0% 模板）

### 生产现状（2026-11-18）

线上 `wfwx`：等级 6 上架约 **3697**；等级 7 副本仅 **1** → 需在 **`/home/wwwroot/default`** 跑服务端脚本全量复制（勿 dump 本机商品 ID）。

## 冒烟检查

| 项 | 期望 |
|----|------|
| 后台复制 1 个等级 2 商品 → 6 | 成功；新 `product_id`；`copy_product_id=源`；`access_user_level_id=6` |
| 现金价（`ratio=1`） | 与源一致 |
| 源安全猫等级 6 商品 | 仍在、未删 |
| 渠道 10003 用户 | 见等级 **7** 物业副本 |
| 渠道 10001 用户 | 见等级 **6** 安全猫商品 |

## 回滚

- **代码**：恢复 `BaseModel.php` 备份（去掉 `product_update_time` 行即可回退该修复）
- **数据**：删除 `store_id=14 AND access_user_level_id` 含 **7** 且 `copy_product_id>0` 的物业副本
- **勿删**安全猫源商品（等级 6）
- **渠道/等级**：一般保留；仅误建时可再评估删除渠道 1003（需确认无业务引用）

## 关联

- 环境隔离：`docs/ops/deploy/ENV-ISOLATION.md`
- 周期积分（另一项，已单独清单）：`property-points-billing-months.md`
