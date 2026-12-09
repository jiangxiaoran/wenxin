# 生产 · 物业专用渠道参数交接单

| 项 | 内容 |
|----|------|
| 站 | A · `default` / `wfwx` |
| 策略 | **新建**专用渠道（不复用 1001/10001 安全猫） |
| SQL 模板 | `docs/ops/sql/property/010_prod_property_channel_config.TEMPLATE.sql` |

## 1. 商城侧生成（填进模板后再执行）

本地生成示例：

```bash
openssl rand -hex 24    # 跳转 channel_secret
openssl rand -hex 24    # OpenAPI HMAC secret
```

| 参数 | 建议初值 | 说明 |
|------|----------|------|
| `channel_id` | `1003` | **已写入生产** |
| `channel_code` | `10003` | **已写入**；跳转入参 |
| `channel_name` | `天山物业` | **已写入** |
| `user_level_id` | `6` | **已写入** |
| `channel_secret` | （库内 len=48） | 跳转验签；给物业方 |
| `client_id` | `property_prod_client_ts` | **已写入** |
| `key_id` | `key_v1` | **已写入** |
| HMAC `secret` | （库内 len=48） | Open API；给物业方 |
| `property_tenant_id` | `541477594512961536` | **已写入** |
| 小区 | `543049067815972864` 水榭花都 → mall `1` | **MAPPED** |
| 积分 | `10`/元 enabled | **已写入** |

## 2. 物业侧提供（【填】缺一不可）

| 参数 | 值（手写） |
|------|------------|
| `property_tenant_id` | |
| 至少一个完整 `comm_id`（勿截断） | |
| 小区显示名 | |
| BOSS `base_url` | |
| BOSS `bind_path`（默认常 `/gateway/mall/member/bind`） | |
| BOSS `secret_key` | |
| 积分 `points_per_yuan` | |
| 规则是否启用 | 1 / 0 |

## 3. 商城侧另查

| 参数 | 值 |
|------|----|
| `mall_community_id` | （对应商城小区，须真实存在） |

探表：

```sql
SHOW TABLES LIKE '%community%';
-- 再按实表查可用小区 ID
```

## 4. 执行后写文件（非 SQL）

`/home/wwwroot/default/shop/modules/property/config/bind_outbound.json`：

```json
{
  "enabled": true,
  "default_profile": "【填租户ID】",
  "timeout_sec": 10,
  "connect_timeout_sec": 3,
  "retry_on_50000": 3,
  "retry_interval_sec": 1,
  "silent_jump_require_sign": true,
  "silent_jump_sign_skew_sec": 600,
  "silent_jump_sign_secret": "",
  "profiles": {
    "【填租户ID】": {
      "enabled": true,
      "base_url": "【填 BOSS base_url】",
      "bind_path": "【填 bind_path】",
      "secret_key": "【填 BOSS secret_key】"
    }
  }
}
```

`silent_jump_require_sign=true` 时，跳转验签用渠道表 `channel_secret`（不是 BOSS key）。

## 5. 交给物业方的清单（脱敏可进邮件）

```
环境：生产 www / OpenAPI
channel_code: 10003
channel_id(库内): 1003
跳转验签 secret: ……
X-Client-Id: property_prod_client
X-Key-Id: key_v1
HMAC secret: ……
property_tenant_id: ……
测试小区 property_community_id: ……
bind 回调由商城调你们：base_url + bind_path（你们提供的）
```

## 6. 硬规则

- `shop_property_api_client.channel_id` **必须** = 新建渠道 `1003`（或你们最终选的 id）
- 禁止联调密钥进生产长期使用
- 先填齐 §2，再执行模板；§0 占用检查 `n=0` 才继续
