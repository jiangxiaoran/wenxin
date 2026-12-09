# 商城只读探测摘要 20261021-090637

- 主机: iZ2ze2p4ob41x9b6tmifj3Z
- 时间: 2026-10-21T09:06:56+0800
- APP_ROOT: /home/wwwroot/backup0519
- 完整报告: `mall-probe-20261021-090637.txt`

## 请重点人工核对
1. PHP 是否为 5.6.x，short_open_tag=On
2. MySQL/Redis 是否仅本机/内网监听
3. 备份目录是否有近 7 日 dump，是否有异地
4. 证书到期日与自动续期
5. crontab 是否调用 shop/task/crons
