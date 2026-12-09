#!/usr/bin/env bash
# 按改动清单备份「将要覆盖/已存在」的线上文件，保留相对站点根目录结构，便于原路径回滚。
# 用法（在生产机或跳板执行）：
#   SITE_ROOT=/home/wwwroot/default \
#   BACKUP_ROOT=/home/backup/property-files-$(date +%Y%m%d%H%M%S) \
#   bash backup_property_changed_files.sh
#
# 说明：
# - 只备份清单内路径；不碰 ini / data / 整站
# - 源文件不存在则跳过（首次 NEW 部署正常）
# - 备份完成后打印树形清单与回滚示例

set -euo pipefail

SITE_ROOT="${SITE_ROOT:-/home/wwwroot/default}"
BACKUP_ROOT="${BACKUP_ROOT:-/home/backup/property-files-$(date +%Y%m%d%H%M%S)}"
SITE_ROOT="${SITE_ROOT%/}"

mkdir -p "$BACKUP_ROOT"
echo "SITE_ROOT=$SITE_ROOT"
echo "BACKUP_ROOT=$BACKUP_ROOT"

# 相对 SITE_ROOT 的路径（与改动清单 NEW/TOUCH 对齐）
FILES=(
  # —— Open API / 物业模块 ——
  "shop/modules/property"
  "shop/open-api/property"
  "shop/controllers/Property"
  "shop_admin/controllers/Property"
  "shop_admin/views/default/Property"

  # —— TOUCH_EXISTING ——
  "account/controllers/Connect/WeixinCtl.php"
  "shop_admin/controllers/Base/OuterCtl.php"
  "shop/models/User/PointsHistoryModel.php"
  "account/modules/pay/models/User/ResourceModel.php"

  # —— 出站配置（若已存在，务必备份；勿用联调密钥覆盖生产）——
  "shop/modules/property/config/bind_outbound.json"
  "shop/modules/property/config/bind_outbound.example.json"
)

backup_one() {
  local rel="$1"
  local src="$SITE_ROOT/$rel"
  local dst="$BACKUP_ROOT/$rel"
  if [ ! -e "$src" ]; then
    echo "SKIP (missing): $rel"
    return 0
  fi
  mkdir -p "$(dirname "$dst")"
  cp -a "$src" "$dst"
  echo "OK   $rel"
}

for f in "${FILES[@]}"; do
  backup_one "$f"
done

# 额外：若 open-api 入口单独存在
if [ -f "$SITE_ROOT/shop/open-api/property/v1/index.php" ]; then
  mkdir -p "$BACKUP_ROOT/shop/open-api/property/v1"
  cp -a "$SITE_ROOT/shop/open-api/property/v1/index.php" \
        "$BACKUP_ROOT/shop/open-api/property/v1/index.php"
fi

# 清单与校验
{
  echo "# property changed-files backup"
  echo "time=$(date -Iseconds 2>/dev/null || date)"
  echo "SITE_ROOT=$SITE_ROOT"
  echo "BACKUP_ROOT=$BACKUP_ROOT"
  echo
  (cd "$BACKUP_ROOT" && find . -type f | sort)
} > "$BACKUP_ROOT/MANIFEST.txt"

echo
echo "==== MANIFEST ===="
cat "$BACKUP_ROOT/MANIFEST.txt"
echo
echo "回滚示例（按相对路径还原）："
echo "  rsync -a --relative $BACKUP_ROOT/./shop/modules/property $SITE_ROOT/"
echo "  # 或逐文件："
echo "  # cp -a $BACKUP_ROOT/account/controllers/Connect/WeixinCtl.php $SITE_ROOT/account/controllers/Connect/"
echo
echo "DONE backup -> $BACKUP_ROOT"
