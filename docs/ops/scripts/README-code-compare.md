# 本地代码 vs 线上部署 比对说明

## 结论先看

线上目录（`/home/wwwroot/default`、`default2`）**没有 `.git`**，不能靠 `git pull` 对 commit。  
`shop/configs/version.ini.php` 两边都是产品号 `4.5.43`，只能说明产品线版本，**不能**证明部署包与仓库一致。

可靠做法：**对业务源码做文件指纹清单，再 diff**（排除 `data/upload/logs`、含密码的 `config.ini.php`，以及本地运维文档 `docs/`——指纹脚本白名单不含该目录）。

## 操作步骤

### 1. 本地生成指纹

Windows 推荐 Python（已生成样例见 `result/local-wenxin-*.sha256`）：

```bash
python docs/ops/scripts/mall-code-fingerprint.py . docs/ops/scripts/result/local-wenxin.sha256
```

或 Git Bash / Linux：

```bash
bash docs/ops/scripts/mall-code-fingerprint.sh . > /tmp/local-wenxin.sha256
```

### 2. 线上两套站各打一份

生产有双站，建议都比：

| 站点 | 目录 | 库 |
|------|------|-----|
| www / 主站 | `/home/wwwroot/default` | wfwx |
| shop / 副站 | `/home/wwwroot/default2` | wfwx2 |

把脚本拷到服务器后：

```bash
bash mall-code-fingerprint.sh /home/wwwroot/default  > /tmp/prod-default.sha256
bash mall-code-fingerprint.sh /home/wwwroot/default2 > /tmp/prod-default2.sha256
```

用 `scp` 拉回本机，或在服务器上直接 diff。

### 3. 比对

```bash
# 只看差异行
diff -u local-wenxin.sha256 prod-default2.sha256 | less

# 统计
diff -u local-wenxin.sha256 prod-default2.sha256 | grep -E '^[-+][a-f0-9]' | wc -l
```

| 现象 | 含义 |
|------|------|
| 无差异 | 业务源码一致（配置/上传本来就排除了） |
| 同路径 hash 不同 | 文件内容不一致（线上改过或本地更新未发布） |
| 只在一侧出现的路径 | 多文件 / 少文件 |

### 4. 抽样人工确认（建议）

对 diff 出来的路径，再比几个关键文件 mtime/内容：

- `index.php`、`shop/controllers/`、`libraries/`
- 物业/积分相关新接口目录（若已合入仓库）

**不要**拿整个 `shop/data`（上传+日志可达几十 G）做全文比对。

## 以后怎么保持「可对版本」

发布时在服务器写一个标记文件（任选其一）：

```bash
# 例：发布脚本末尾
git rev-parse HEAD > /home/wwwroot/default2/.deploy_revision
date -Iseconds >> /home/wwwroot/default2/.deploy_revision
```

之后本地 `git rev-parse HEAD` 与线上 `.deploy_revision` 一眼就能对上。

## 注意

- 比对的是「仓库业务代码」与「线上代码目录」，不是数据库内容。  
- `config.ini.php` 故意排除：线上有密钥，和仓库示例本来就不该一样。  
- 主站 `default` 与副站 `default2` 可能彼此也不完全相同，请分别对比、不要混成一套。
