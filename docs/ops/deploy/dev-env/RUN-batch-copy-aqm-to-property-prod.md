# 生产跑批：安全猫商品 → 天山物业副本（含积分价）

| 项 | 内容 |
|----|------|
| 库 | **`wfwx`**（`default`） |
| 源 | `access_user_level_id` 含 **6**（安全猫），上架 `product_state_id=1001` |
| 目标 | 独立副本，`access_user_level_id=7`（天山物业），`copy_product_id=源 product_id` |
| 价格 | `--ratio=1` 现金价不变；**积分价随 `copyProduct` 从源复制** |
| 脚本 | `docs/ops/deploy/dev-env/batch_copy_aqm_to_property_server.php` |
| 前置 | 线上 `BaseModel::copyProduct` 须含 `product_update_time = get_datetime()`（见 `property-channel-product-clone.md`） |

当前线上核对（你已查）：等级 6≈3697，等级 7 副本≈1 → 需在**生产机**跑批，禁止本机 dump 导入。

---

## 0. 前置检查（生产 MySQL）

```sql
SELECT DATABASE();
SELECT user_level_id, user_level_name FROM account_base_user_level WHERE user_level_id IN (6,7);
SELECT channel_id, channel_code, user_level_id FROM shop_external_channel WHERE channel_id IN (1001,1003);
SELECT id FROM shop_distribution_proportion WHERE id=16 LIMIT 1;

-- 跑前
SELECT access_user_level_id, COUNT(*) cnt
FROM shop_product_index
WHERE store_id=14 AND product_state_id=1001
  AND (FIND_IN_SET('6', access_user_level_id) OR FIND_IN_SET('7', access_user_level_id))
GROUP BY access_user_level_id;

SELECT COUNT(*) AS property_copies
FROM shop_product_index
WHERE store_id=14 AND IFNULL(copy_product_id,0)>0 AND FIND_IN_SET('7', access_user_level_id);
```

确认 `BaseModel.php` 有更新时间修复：

```bash
grep -n 'product_update_time' /home/wwwroot/default/shop/models/Product/BaseModel.php | head
```

无则先按改动清单合入后再跑，否则 MySQL8 可能大量 FAIL。

---

## 1. 上传脚本（勿放可公网访问目录）

```bash
mkdir -p /opt/mall-ops
# 从本机 scp 到服务器：
# batch_copy_aqm_to_property_server.php → /opt/mall-ops/
```

---

## 2. 执行顺序（必须）

```bash
ROOT=/home/wwwroot/default
PHP=php   # 或站点同款 php5.6/php74
LOG=/home/wwwroot/_ops_backup/clone-aqm6-to7-$(date +%Y%m%d%H%M%S).log
SCRIPT=/opt/mall-ops/batch_copy_aqm_to_property_server.php

# ① dry-run 看候选数量（约三千+）
$PHP "$SCRIPT" --root="$ROOT" --dry-run --limit=5 --log="$LOG"

# ② 小批写入（先 20）
$PHP "$SCRIPT" --root="$ROOT" --confirm-prod --limit=20 --log="$LOG"

# ③ 核对积分是否带上
# SELECT product_id,copy_product_id,access_user_level_id,product_unit_points,product_unit_price
# FROM shop_product_index WHERE access_user_level_id='7' AND copy_product_id>0
# ORDER BY product_id DESC LIMIT 20;

# ④ 全量（低峰；可 screen/tmux）
screen -S clone67
$PHP "$SCRIPT" --root="$ROOT" --confirm-prod --all --log="$LOG"
```

续跑可用 `--offset=N`（与 `--limit` 或 `--all` 合用）。

---

## 3. 跑后核对

```sql
SELECT access_user_level_id, COUNT(*) cnt
FROM shop_product_index
WHERE store_id=14 AND product_state_id=1001
  AND (FIND_IN_SET('6', access_user_level_id) OR FIND_IN_SET('7', access_user_level_id))
GROUP BY access_user_level_id;

SELECT COUNT(*) AS property_copies
FROM shop_product_index
WHERE store_id=14 AND IFNULL(copy_product_id,0)>0 AND FIND_IN_SET('7', access_user_level_id);

-- 抽查：源与副本积分价一致
SELECT s.product_id src, d.product_id dst,
       s.product_unit_points src_pts, d.product_unit_points dst_pts,
       s.product_unit_price src_price, d.product_unit_price dst_price
FROM shop_product_index d
JOIN shop_product_index s ON s.product_id=d.copy_product_id
WHERE d.store_id=14 AND d.access_user_level_id='7' AND d.copy_product_id>0
ORDER BY d.product_id DESC LIMIT 10;
```

期望：等级 7 上架数接近等级 6 可复制源数量；`src_pts=dst_pts`；源等级 6 **仍在**。

---

## 4. 回滚（仅删物业副本）

```sql
-- 先 COUNT 再删；勿删等级 6
SELECT COUNT(*) FROM shop_product_index
WHERE store_id=14 AND IFNULL(copy_product_id,0)>0 AND FIND_IN_SET('7', access_user_level_id);
-- 删除需走后台/模型或按你们商品删除流程；禁止盲目 DELETE 多表
```

优先用后台按副本商品下架/删除；或联系研发按 `copy_product_id` 调 `removeProduct`。

---

## 5. 本机脚本（开发用，勿打生产）

`batch_copy_aqm_to_property.php` 内含本机 Redis 6379 patch，**只给本机**。  
生产/测站一律用 **`batch_copy_aqm_to_property_server.php`**。
