# 邮件通知（唯一告警通道）

监控告警**只走邮件**（QQ SMTP）。状态指纹变化才发，恢复也可发，避免每 5 分钟刷信。

## 1. 申请 QQ 邮箱授权码

1. 登录 [QQ 邮箱](https://mail.qq.com) → 设置 → 账户  
2. 开启 **POP3/SMTP**，生成 **授权码**（不是 QQ 登录密码）  
3. 发件账号建议用 `config.json` 里的 `username`（当前样例 `1160491982@qq.com`）

## 2. 服务器配置

```bash
cd /opt/mall-ops-monitor
cp -n config.example.json config.json   # 若尚无
chmod 600 config.json
vi config.json
```

`email` 段必填：

| 字段 | 说明 |
|------|------|
| `password` | QQ **授权码** |
| `to` | 收件人列表（可多个） |
| `enabled` | `true` |
| `only_on_change` | `true`（推荐） |
| `notify_recovery` | `true`：从异常恢复时再发一封 |
| `subject_prefix` | 如 `[MallOps]`，方便过滤 |
| `dashboard_hint` | 邮件末尾看板地址提示 |

## 3. 发送测试信（必做）

```bash
cd /opt/mall-ops-monitor
python agent/mall_ops_agent.py /opt/mall-ops-monitor/config.json --test-email
```

成功应打印 `TEST EMAIL OK: sent to ...`，收件箱出现 `[测试] 运维邮件通道连通`。

常见失败：

| 现象 | 处理 |
|------|------|
| 未配置有效授权码 | `password` 仍是占位文案 |
| Authentication failed | 授权码错误或未开 SMTP |
| Connection timed out | 出站 587/465 被安全组拦截 |
| `enabled=false` | 测试仍会 force 发；正式告警需 `true` |

## 4. 正式告警何时发

| 场景 | 是否发信 |
|------|----------|
| 某检查项 ok→crit/warn | 是（P0/P1） |
| crit→ok（全部恢复） | 是（恢复信，可关 `notify_recovery`） |
| 状态完全不变 | 否 |
| 首次部署且全绿 | 否（避免误报「恢复」） |
| `--test-email` | 是（强制） |

邮件正文含：**现象 + 可能原因 + 推荐动作 + 升级条件**（来自 `playbooks.json`）。

## 5. 与 cron 的关系

`deploy/crontab.example` 每 5 分钟跑 agent；只有状态变了才会 SMTP。  
测试信与探测分离，互不依赖。
