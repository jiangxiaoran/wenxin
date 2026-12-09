# 环境隔离（物业 × 商城）— 强制约定

原则：**本地测通 → 测试站复验 → 生产增量发布**。  
正式生产域名与正式库必须与本地/测试站**完全隔离**，禁止任何探活、模拟器、压测、种子 SQL 打到生产。

---

## 三档环境（禁止混用）

| 档 | 用途 | 应用 / 域名 | 库 | 模拟器 / 压测 | 种子 SQL |
|----|------|-------------|----|---------------|----------|
| **L 本地** | 开发与严格自测 | `127.0.0.1:8080`（本机 PHP） | 本机 `127.0.0.1:3307` / `wfwx` | **允许**（看板 8765） | 允许 `002`～`006` |
| **T 测试站** | 商城完整测试 + 部署验证 | **`60.205.148.114`**（目录对齐生产：`/home/wwwroot/default`→`wfwx`；`default2` 待补） | 测站自有库 `wfwx`（**非**生产实例） | 仅联调前、**小流量**、**独立 client** | 仅联调需要的最小种子；勿用生产密钥 |

> 详表：`docs/ops/deploy/dev-env/TEST-SERVER-FULL.md`。旧 `mall-dev`/`154.9.226.169:8088` 仅历史参考，**新测试默认用 60.205.148.114**。
| **P 生产** | 正式业务 | 正式域名；`default`→`wfwx`，`default2`→`wfwx2` | **仅生产库** | **禁止**模拟器 grant/压测 | **禁止** `002/003/005/006` |

> 测试站 ≠ 生产。测站虽目录名与生产同为 `default`/`default2`，但是**另一台机器、另一套库**；禁止与生产 IP/域名混用。

---

## 硬性禁止（生产）

1. 模拟器 `config.json` / 看板 **不得** 填写正式域名或生产 IP。  
2. **不得** 对生产跑 `run_suite` / `stress` / `grant` / `mixed` / `order_idempotent`。  
3. **不得** 在生产库执行开发种子：`002_seed_*`、`003_*`、`005_*`、`006_*`。  
4. **不得** 把本地/测试站的 `dev_only_secret`、`property_dev_client` 配进生产。  
5. **不得** 用本地仓库整包覆盖 `default` / `default2`；只按改动清单增量拷贝。  
6. **不得** 覆盖生产 `*config*.ini.php` / `db` / `redis` / `cache` / `global` 及各站 `*/data`。  
7. 临时改本地 `passport_app_url`（后台验收）**只允许本机库**；测完必须 restore，禁止对测试站/生产改通行证指回本机。

---

## 推荐节奏（当前）

```text
① 本地 L
   - Open API：property-simulator TEST-PLAN（40 用例 + 压测）
   - 后台：ADMIN-TEST.md（页面 + JSON + 对账）
   - 全部 PASS 后再进入 ②

② 测试站 T（60.205.148.114，目录同生产 default）
   - 按改动清单增量部署到测站 `/home/wwwroot/default`
   - 生产禁用类种子不在此执行（或仅专用联调库）
   - 换独立 API client / 密钥；小流量冒烟 + 联调
   - 通过后再进入 ③

③ 生产 P（default / default2 分波次）
   - 仅 001 表结构 + 004 菜单（如需）+ 业务代码增量
   - 手工配置 client/映射/规则；密钥全新
   - 冒烟：health + 单笔受控发奖（业务确认金额）
   - 无模拟器压测、无开发种子
```

---

## 配置核对清单（每次跑脚本前）

| 检查 | 本地 | 测试站 | 生产 |
|------|------|--------|------|
| `base_url` | `http://127.0.0.1:8080` | `http://60.205.148.114` | **不要配进模拟器** |
| MySQL | `3307` / 本机 `wfwx` | 测站 `3306/wfwx` | `wfwx` / `wfwx2` 分站 |
| client | `property_dev_client` | 联调专用 | 生产专用 |
| 压测 | 仅本地 | 慎用 / 限流 | **禁止** |

模拟器本地配置文件：`docs/ops/property-simulator/config.json`（已 gitignore，勿提交含生产地址的副本）。

---

## 相关文档

- 接手 30 天清单：`docs/ops/HANDOVER-30DAY.md`  
- 改动清单：`docs/ops/deploy/changes/property-integration.md`  
- 完整部署方案：`docs/ops/deploy/plans/property-integration-full-deploy.md`  
- 无感发布摘要：`docs/ops/deploy/plans/property-integration-hot-deploy.md`  
- 本地节奏：`docs/ops/deploy/dev-env/README-property-local-test.md`  
- API 测试：`docs/ops/property-simulator/TEST-PLAN.md`  
- 后台测试：`docs/ops/property-simulator/ADMIN-TEST.md`  
