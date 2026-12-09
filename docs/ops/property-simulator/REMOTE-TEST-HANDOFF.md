# 物业侧 · 远程测试站联调说明（mall-dev）

## 1. 商城测试站地址（对方直接调这个）

| 项 | 值 |
|----|-----|
| 商城 Open API Base | `http://154.9.226.169:8088/open-api/property/v1` |
| 健康检查 | `GET http://154.9.226.169:8088/open-api/property/v1/health` |
| 期望 | `{"code":"SUCCESS", ...}` |

**说明：** 物业系统应把上述 Base 配进对方环境，用正式契约（HMAC 头 + JSON body）调用。  
本仓库 `http://127.0.0.1:8765` 只是**商城开发侧**用来模拟「物业发请求」的看板，**不是**给物业部署的服务地址。

## 2. 鉴权（与契约一致）

请求头（名称以现网 Open API 实现为准，常见为）：

- Client / Key：与测试站登记的 `shop_property_api_client` 一致  
- 时间戳 + 签名（HMAC）；时钟偏差按契约时间窗  

联调密钥：**使用测试站独立 client**，不要用生产密钥。  
若仍用本地种子名 `property_dev_client` / `key_v1`，须确认测试站库已同步同套密钥；否则向商城要测试站专用 `client_id` / `key_id` / `secret`。

## 3. 建议冒烟顺序

1. `GET .../health` → `SUCCESS`  
2. `POST .../communities/sync`（小区映射）  
3. 会员绑定：按《商城会员绑定接口 V1.1》由**商城出站**调物业 bind；或先完成跳转/扫码绑定后再推缴费  
4. `POST .../payments/events`（缴费积分事件，带唯一 `event_id`）  
5. `GET .../events/{event_id}` 查结果  

绑定成功前推缴费，通常无法发奖（需 `LINKED`）。

## 4. 商城开发侧看板（可选，仅我方自测）

| 项 | 值 |
|----|-----|
| 看板 | http://127.0.0.1:8765 |
| 应对准的商城 | `http://154.9.226.169:8088` |
| 配置文件优先级 | `config.local.json` > `config.json` |

改地址后若页面仍显示旧 Base：强制刷新（Ctrl+F5）或重启 `web_server.py`。  
核对：`GET http://127.0.0.1:8765/api/config` 里 `active_env=test`，`base_url` 为 `http://154.9.226.169:8088`。  
业务参数（租户/水榭花都/会员）与线上一致；看板右上角可切 **正式**（需确认，禁压测）。

测站库对齐线上业务口径：

```bat
python _sync_online_business_to_test_db.py
```

## 5. 环境隔离

- 默认测试站：`154.9.226.169:8088` / `mall-dev`  
- 正式：`https://www.wenxinkj.top`（仅显式切换 + 确认；**禁止压测**）  
- **禁止**对生产库执行开发种子 SQL  


## 6. 联调前我方需保持

- 测试站 Nginx `:8088` 可访问  
- 本机 MySQL `3307` + 反向隧道（`mysql_reverse_tunnel.py`）在跑（测试站库经隧道连本机）  
- Redis 按测试站配置可达  
