# 商城运维监控（Python 2.7 / 静态看板）

> **演进蓝图**：[`OPS-PLATFORM-PLAN.md`](./OPS-PLATFORM-PLAN.md)  
> **业务手册**：`docs/ops/商城平台生产运维方案 V1.0.md`  
> 当前版本：**V1.1**（分组看板 + 诊断处方告警 + 备份/演练检查 + 业务探针）

面向现网 **CentOS7 + Python 2.7.5**：cron 探测 → `status.json` → 独立端口网页；状态变化发邮件（含推荐动作）。

## 设计约束

- 不挂业务 `80/443` 目录（**18080 + Basic Auth + IP 白名单**）
- 短超时、默认 ≥5 分钟一轮，避免压垮业务
- 仅标准库（无 pip）；密钥只在服务器 `config.json`（chmod 600）
- Agent **零写业务库**

## 目录

```
monitor/
  agent/mall_ops_agent.py    # 探测 + 告警
  agent/playbooks.json       # 诊断处方字典（可按项目改）
  web/index.html             # 专业看板（分组 / 诊断展开 / 事件流）
  config.example.json        # 样例（双站 + 物业 health + 备份）
  config.json                # 实机配置（勿提交）
  data/status.json           # agent 生成
  data/history.json          # 环形历史
  data/restore_drill.json    # 月度恢复演练登记（从 example 复制）
  deploy/                    # nginx / crontab / 备份脚本示例
```

## 服务器部署

```bash
sudo mkdir -p /opt/mall-ops-monitor /data/backup/mysql /etc/mall-ops
# 上传本目录内容到 /opt/mall-ops-monitor

cd /opt/mall-ops-monitor
cp config.example.json config.json
chmod 600 config.json
# 编辑：域名、备份 globs、SMTP 授权码、Redis 密码（如需）

# 演练登记（无记录时看板会 warn，属预期）
cp data/restore_drill.example.json data/restore_drill.json
# 首次可先改 result 或等真正演练后再标 pass

python agent/mall_ops_agent.py /opt/mall-ops-monitor/config.json
ls -l data/status.json

sudo yum install -y httpd-tools
sudo htpasswd -c /opt/mall-ops-monitor/data/.htpasswd opsadmin

# Nginx：deploy/nginx-ops-18080.conf.example → 安全组仅办公 IP
# crontab：deploy/crontab.example
```

访问：`http://服务器IP:18080/`

## 邮件通知（已选定通道）

详见 **[`EMAIL.md`](./EMAIL.md)**。摘要：

```bash
# 1) config.json 填写 QQ 授权码 → email.password
# 2) 发测试信
python agent/mall_ops_agent.py /opt/mall-ops-monitor/config.json --test-email
# 3) cron 正常跑探测；状态变化自动发告警/恢复信
```

收件人默认：`380753075@qq.com`、`1160491982@qq.com`（可在 config 改）。

## 看板能力（V1.1）

| 能力 | 说明 |
|------|------|
| 总览条 | 严重/警告/正常计数、证书最短剩余、备份可信 |
| 分组 | www / shop / property / infra / backup |
| 诊断 | 点击卡片展开：可能原因、推荐动作、升级条件 |
| 事件流 | 状态变化时间线（变化告警时写入） |
| 邮件 | **唯一告警通道**；变化才发；正文含处方 |

## 备份闭环（建议同步落地）

```bash
sudo cp deploy/mall-mysql-backup.sh.example /usr/local/bin/mall-mysql-backup.sh
sudo cp deploy/mysql-backup.env.example /etc/mall-ops/mysql-backup.env
sudo chmod 700 /usr/local/bin/mall-mysql-backup.sh
sudo chmod 600 /etc/mall-ops/mysql-backup.env
# 编辑 env：备份账号、库名 wfwx wfwx2、可选 rclone 异地

# cron 示例
# 15 3 * * * /usr/local/bin/mall-mysql-backup.sh
```

Agent 的 `backup_checks` 会查 `.sql.gz` 新鲜度 + `.sha256`；`restore_drill_checks` 查近 40 天是否有演练 pass。

## 物业探针

`property_health` 默认打 `.../open-api/property/v1/health` 且期望响应含 `SUCCESS`。  
**未部署物业模块前**可在 `config.json` 将该项删掉或改 URL；部署后务必打开。

## 多项目复用

1. 复制整目录为 `/opt/<project>-ops-monitor`  
2. 改 `meta.name`、检查列表、`playbooks.json` 条目  
3. 换 18081 等端口与独立 htpasswd  

Agent 内核勿 fork 改逻辑；差异留在配置与 playbook。

## 不影响业务

- 勿把本目录塞进 `/home/wwwroot/default` 发布流程  
- 18080 勿对 `0.0.0.0/0`  
- 模拟器/压测禁止打生产（见 ENV-ISOLATION）
