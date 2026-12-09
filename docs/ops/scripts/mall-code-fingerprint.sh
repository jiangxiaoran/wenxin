#!/usr/bin/env bash
# 商城代码指纹：对业务源码做 sha256 清单（排除运行时数据/上传/日志/本地配置）
# 用法:
#   本地:  bash mall-code-fingerprint.sh /path/to/code > local.sha256
#   线上:  bash mall-code-fingerprint.sh /home/wwwroot/default2 > prod-shop.sha256
#   比对:  diff -u local.sha256 prod-shop.sha256 | less
#        或:  join / sort 后看只存在一侧或 hash 不同的路径
set -euo pipefail

ROOT="${1:-.}"
ROOT="$(cd "$ROOT" && pwd)"

# 只扫业务相关目录/入口（按仓库根布局）
INCLUDE_PATHS=(
  account.php administrator.php image.php index.php seller.php
  account shop shop_admin libraries tools
  wap uniapp xcxfile css fonts images thumb
)

# 排除：运行数据、上传、缓存、密钥配置、本机产物
EXCLUDES=(
  -path '*/.git/*'
  -o -path '*/shop/data/*'
  -o -path '*/shop_admin/data/*'
  -o -path '*/account/data/*'
  -o -path '*/runtime/*'
  -o -path '*/cache/*'
  -o -name '*.log'
  -o -name 'config.ini.php'
  -o -name 'db.ini.php'
  -o -name '*.sql'
  -o -name '.DS_Store'
)

echo "# root=$ROOT"
echo "# generated=$(date -Iseconds 2>/dev/null || date)"
echo "# note=paths relative to root; config.ini.php / data / upload excluded"

exist=()
for p in "${INCLUDE_PATHS[@]}"; do
  if [[ -e "$ROOT/$p" ]]; then
    exist+=("$p")
  fi
done

if [[ ${#exist[@]} -eq 0 ]]; then
  echo "ERROR: no include paths under $ROOT" >&2
  exit 2
fi

# 生成: HASH  relative/path
(
  cd "$ROOT"
  # shellcheck disable=SC2086
  find "${exist[@]}" -type f \( "${EXCLUDES[@]}" \) -prune -o -type f -print \
    | sed 's|^\./||' \
    | LC_ALL=C sort \
    | while IFS= read -r f; do
        # 跳过二进制大包可选：仅 hash 文本类可再过滤；这里全量业务文件
        if command -v sha256sum >/dev/null 2>&1; then
          sha256sum -- "$f"
        else
          # macOS
          shasum -a 256 -- "$f" | awk '{print $1"  "$2}'
        fi
      done
)
