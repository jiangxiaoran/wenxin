#!/usr/bin/env bash
# =============================================================================
# 物业 × 商城 · MySQL 专业备份脚本（生产可用）
# =============================================================================
# 用途：在拿到「库名 + 连接信息」后，安全、可校验地备份线上库。
# 默认：只备份物业集成相关表（体积小、回滚快）；可选全库。
#
# 依赖：mysql、mysqldump、sha256sum（或 shasum）、gzip（可选）
#
# ---------- 推荐用法（密码不进命令行历史）----------
#   export MYSQL_HOST=127.0.0.1
#   export MYSQL_PORT=3306
#   export MYSQL_USER=backup_user
#   export MYSQL_PASSWORD='******'    # 或改用 MYSQL_DEFAULTS_FILE
#   export MYSQL_DATABASE=wfwx
#   bash backup_property_mysql.sh
#
#   # 使用 defaults-extra-file（更安全，推荐生产）
#   # 文件权限必须 600，内容示例见脚本末尾注释
#   export MYSQL_DEFAULTS_FILE=/root/.my-property-backup.cnf
#   export MYSQL_DATABASE=wfwx
#   bash backup_property_mysql.sh
#
# ---------- 常用参数 ----------
#   --database NAME       库名（或环境变量 MYSQL_DATABASE）
#   --host/--port/--user  连接信息（或 MYSQL_HOST/PORT/USER）
#   --mode property|full|schema   默认 property
#   --out-dir DIR         备份根目录，默认 /home/backup/mysql
#   --no-gzip             不压缩
#   --dry-run             只打印将执行的动作，不写库不写盘（除 dry 日志）
#   --allow-db REGEX      允许的库名正则，默认 '^(wfwx|wfwx2)$'
#   --extra-table T       追加表名，可多次
#   --skip-confirm        跳过交互确认（CI/自动化；生产建议保留确认）
#
# 退出码：0 成功；非 0 失败（不会生成「伪成功」空包）
# =============================================================================

set -euo pipefail

SCRIPT_NAME="$(basename "$0")"
STAMP="$(date +%Y%m%d%H%M%S)"
HOSTNAME_SHORT="$(hostname -s 2>/dev/null || hostname 2>/dev/null || echo unknown)"

# ---- defaults ----
MYSQL_HOST="${MYSQL_HOST:-127.0.0.1}"
MYSQL_PORT="${MYSQL_PORT:-3306}"
MYSQL_USER="${MYSQL_USER:-}"
MYSQL_PASSWORD="${MYSQL_PASSWORD:-}"
MYSQL_DATABASE="${MYSQL_DATABASE:-}"
MYSQL_DEFAULTS_FILE="${MYSQL_DEFAULTS_FILE:-}"
MODE="property"
OUT_ROOT="${OUT_ROOT:-/home/backup/mysql}"
DO_GZIP=1
DRY_RUN=0
SKIP_CONFIRM=0
ALLOW_DB_REGEX='^(wfwx|wfwx2)$'
EXTRA_TABLES=()

# 物业集成核心表（与 001/008 及运行时读写对齐）
PROPERTY_TABLES=(
  shop_property_api_client
  shop_property_api_nonce
  shop_property_community_map
  shop_channel_user_map
  shop_property_member_community
  shop_property_points_rule
  shop_channel_point_event
  shop_channel_api_log
  shop_channel_qrcode
  shop_property_refund_settlement
)

# 配置/菜单相关（回滚与核对常用；表不存在则自动跳过）
RELATED_TABLES=(
  shop_external_channel
  admin_base_menu
  account_number_seq
  shop_number_seq
)

usage() {
  sed -n '2,40p' "$0" | sed 's/^# \?//'
  exit "${1:-0}"
}

log()  { printf '[%s] %s\n' "$(date '+%F %T')" "$*"; }
die()  { log "ERROR: $*"; exit 1; }
have() { command -v "$1" >/dev/null 2>&1; }

# ---- parse args ----
while [ $# -gt 0 ]; do
  case "$1" in
    -h|--help) usage 0 ;;
    --database|--db) MYSQL_DATABASE="${2:-}"; shift 2 ;;
    --host) MYSQL_HOST="${2:-}"; shift 2 ;;
    --port) MYSQL_PORT="${2:-}"; shift 2 ;;
    --user) MYSQL_USER="${2:-}"; shift 2 ;;
    --password) MYSQL_PASSWORD="${2:-}"; shift 2 ;;
    --defaults-file) MYSQL_DEFAULTS_FILE="${2:-}"; shift 2 ;;
    --mode) MODE="${2:-}"; shift 2 ;;
    --out-dir) OUT_ROOT="${2:-}"; shift 2 ;;
    --no-gzip) DO_GZIP=0; shift ;;
    --dry-run) DRY_RUN=1; shift ;;
    --skip-confirm) SKIP_CONFIRM=1; shift ;;
    --allow-db) ALLOW_DB_REGEX="${2:-}"; shift 2 ;;
    --extra-table) EXTRA_TABLES+=("${2:-}"); shift 2 ;;
    *) die "未知参数: $1（--help 查看用法）" ;;
  esac
done

case "$MODE" in
  property|full|schema) ;;
  *) die "--mode 仅支持 property|full|schema" ;;
esac

[ -n "$MYSQL_DATABASE" ] || die "必须指定库名：--database wfwx 或 export MYSQL_DATABASE=wfwx"

# 库名白名单，防止误备错库
if ! printf '%s' "$MYSQL_DATABASE" | grep -Eq "$ALLOW_DB_REGEX"; then
  die "库名 '$MYSQL_DATABASE' 不在允许范围 ($ALLOW_DB_REGEX)。确认无误后用 --allow-db '.*' 显式放行。"
fi

have mysql || die "未找到 mysql 客户端"
have mysqldump || die "未找到 mysqldump"

# ---- build mysql client args（密码不出现在 ps 列表时优先 defaults-file）----
MYSQL_ARGS=()
DUMP_ARGS=()
if [ -n "$MYSQL_DEFAULTS_FILE" ]; then
  [ -f "$MYSQL_DEFAULTS_FILE" ] || die "MYSQL_DEFAULTS_FILE 不存在: $MYSQL_DEFAULTS_FILE"
  PERM="$(stat -c '%a' "$MYSQL_DEFAULTS_FILE" 2>/dev/null || stat -f '%OLp' "$MYSQL_DEFAULTS_FILE" 2>/dev/null || echo '')"
  if [ -n "$PERM" ] && [ "$PERM" != "600" ] && [ "$PERM" != "400" ]; then
    log "WARN: $MYSQL_DEFAULTS_FILE 权限为 $PERM，建议 chmod 600"
  fi
  MYSQL_ARGS+=(--defaults-extra-file="$MYSQL_DEFAULTS_FILE")
  DUMP_ARGS+=(--defaults-extra-file="$MYSQL_DEFAULTS_FILE")
else
  [ -n "$MYSQL_USER" ] || die "未设置 MYSQL_USER，且未提供 --defaults-file"
  MYSQL_ARGS+=(-h"$MYSQL_HOST" -P"$MYSQL_PORT" -u"$MYSQL_USER")
  DUMP_ARGS+=(-h"$MYSQL_HOST" -P"$MYSQL_PORT" -u"$MYSQL_USER")
  if [ -n "$MYSQL_PASSWORD" ]; then
    # 使用环境变量避免 argv 泄露（部分版本仍可能暴露，生产优先 defaults-file）
    export MYSQL_PWD="$MYSQL_PASSWORD"
  else
    die "未设置 MYSQL_PASSWORD；请 export 或改用 --defaults-file"
  fi
fi

MYSQL_ARGS+=(--protocol=TCP --connect-timeout=10)
DUMP_ARGS+=(--protocol=TCP)

mysql_cli() {
  mysql "${MYSQL_ARGS[@]}" "$@"
}

sha_cmd() {
  if have sha256sum; then
    sha256sum "$@"
  elif have shasum; then
    shasum -a 256 "$@"
  else
    die "需要 sha256sum 或 shasum"
  fi
}

# ---- connectivity & identity ----
log "检查连接与库身份..."
SERVER_UUID="$(mysql_cli -N -e "SELECT @@server_uuid;" 2>/dev/null || true)"
SERVER_ID="$(mysql_cli -N -e "SELECT @@server_id;" 2>/dev/null || true)"
VERSION="$(mysql_cli -N -e "SELECT VERSION();")" || die "无法连接 MySQL，请核对主机/端口/账号"
CURRENT_DB="$(mysql_cli -N -e "SELECT SCHEMA_NAME FROM information_schema.SCHEMATA WHERE SCHEMA_NAME='${MYSQL_DATABASE}';")"
[ "$CURRENT_DB" = "$MYSQL_DATABASE" ] || die "目标库不存在: $MYSQL_DATABASE"

READ_ONLY="$(mysql_cli -N -e "SELECT @@global.read_only;" 2>/dev/null || echo '?')"
HOSTNAME_DB="$(mysql_cli -N -e "SELECT @@hostname;" 2>/dev/null || echo '?')"

log "MySQL version=$VERSION host=$HOSTNAME_DB server_id=$SERVER_ID read_only=$READ_ONLY"
log "目标库=$MYSQL_DATABASE mode=$MODE"

if [ "$SKIP_CONFIRM" -ne 1 ] && [ "$DRY_RUN" -ne 1 ]; then
  printf '即将备份库 [%s] @ %s:%s ，mode=%s。输入 YES 继续: ' \
    "$MYSQL_DATABASE" "$MYSQL_HOST" "$MYSQL_PORT" "$MODE"
  read -r ANS || true
  [ "$ANS" = "YES" ] || die "已取消（未输入 YES）"
fi

OUT_DIR="${OUT_ROOT%/}/${MYSQL_DATABASE}_${MODE}_${STAMP}_${HOSTNAME_SHORT}"
META="$OUT_DIR/META.txt"
MANIFEST="$OUT_DIR/MANIFEST.txt"
DUMP_SQL="$OUT_DIR/${MYSQL_DATABASE}.${MODE}.sql"
COUNTS="$OUT_DIR/ROW_COUNTS.tsv"

if [ "$DRY_RUN" -eq 1 ]; then
  log "DRY-RUN: 将创建 $OUT_DIR"
  log "DRY-RUN: mode=$MODE database=$MYSQL_DATABASE"
  exit 0
fi

mkdir -p "$OUT_DIR"
chmod 700 "$OUT_DIR"

# ---- resolve table list ----
EXISTING_TABLES=()
resolve_tables() {
  local t
  for t in "$@"; do
    local exists
    exists="$(mysql_cli -N "$MYSQL_DATABASE" -e \
      "SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA='${MYSQL_DATABASE}' AND TABLE_NAME='${t}';")"
    if [ "$exists" = "1" ]; then
      EXISTING_TABLES+=("$t")
    else
      log "SKIP 表不存在: $t"
    fi
  done
}

TABLE_ARGS=()
case "$MODE" in
  property)
    resolve_tables "${PROPERTY_TABLES[@]}" "${RELATED_TABLES[@]}" "${EXTRA_TABLES[@]}"
    [ "${#EXISTING_TABLES[@]}" -gt 0 ] || die "property 模式下无任何可备份表"
    TABLE_ARGS=("${EXISTING_TABLES[@]}")
    ;;
  schema)
    # 全库结构，不含数据
    TABLE_ARGS=()
    ;;
  full)
    TABLE_ARGS=()
    ;;
esac

# ---- pre counts / index snapshot ----
{
  echo "# property mysql backup meta"
  echo "script=$SCRIPT_NAME"
  echo "time=$(date -Iseconds 2>/dev/null || date)"
  echo "operator=${USER:-unknown}"
  echo "client_host=$HOSTNAME_SHORT"
  echo "mysql_host=$MYSQL_HOST"
  echo "mysql_port=$MYSQL_PORT"
  echo "mysql_user=${MYSQL_USER:-"(defaults-file)"}"
  echo "database=$MYSQL_DATABASE"
  echo "mode=$MODE"
  echo "server_version=$VERSION"
  echo "server_hostname=$HOSTNAME_DB"
  echo "server_id=$SERVER_ID"
  echo "server_uuid=${SERVER_UUID:-}"
  echo "read_only=$READ_ONLY"
  echo "out_dir=$OUT_DIR"
} > "$META"

log "采集行数与索引状态..."
{
  echo -e "table\trows_approx\tengine\tcomment"
  mysql_cli -N "$MYSQL_DATABASE" -e "
    SELECT CONCAT(TABLE_NAME, '\t', TABLE_ROWS, '\t', ENGINE, '\t', IFNULL(TABLE_COMMENT,''))
    FROM information_schema.TABLES
    WHERE TABLE_SCHEMA='${MYSQL_DATABASE}'
      AND TABLE_TYPE='BASE TABLE'
    ORDER BY TABLE_NAME;
  "
} > "$COUNTS"

{
  echo
  echo "## index uk_order_reward on shop_channel_point_event"
  mysql_cli -N "$MYSQL_DATABASE" -e "
    SHOW INDEX FROM shop_channel_point_event WHERE Key_name='uk_order_reward';
  " 2>/dev/null || echo "(table or index missing)"
} >> "$META"

# ---- mysqldump ----
log "开始 mysqldump ..."
DUMP_COMMON=(
  --single-transaction
  --quick
  --hex-blob
  --default-character-set=utf8mb4
  --set-gtid-purged=OFF
  --column-statistics=0
)

# 部分旧版 mysqldump 无 --column-statistics；失败则去掉重试
run_dump() {
  if [ "$MODE" = "full" ]; then
    mysqldump "${DUMP_ARGS[@]}" "${DUMP_COMMON[@]}" \
      --routines --triggers --events \
      "$MYSQL_DATABASE" > "$DUMP_SQL"
  elif [ "$MODE" = "schema" ]; then
    mysqldump "${DUMP_ARGS[@]}" "${DUMP_COMMON[@]}" \
      --no-data --routines --triggers --events \
      "$MYSQL_DATABASE" > "$DUMP_SQL"
  else
    mysqldump "${DUMP_ARGS[@]}" "${DUMP_COMMON[@]}" \
      --routines=false --triggers \
      "$MYSQL_DATABASE" "${TABLE_ARGS[@]}" > "$DUMP_SQL"
  fi
}

set +e
run_dump
RC=$?
set -e
if [ $RC -ne 0 ]; then
  log "WARN: mysqldump 失败(rc=$RC)，尝试去掉 --column-statistics=0 重试"
  DUMP_COMMON=(
    --single-transaction
    --quick
    --hex-blob
    --default-character-set=utf8mb4
    --set-gtid-purged=OFF
  )
  run_dump
fi

# 完整性：文件非空且含完结标记
[ -s "$DUMP_SQL" ] || die "备份文件为空: $DUMP_SQL"
if ! grep -q "Dump completed" "$DUMP_SQL"; then
  # MariaDB/部分版本文案不同，再检查文件尾
  TAIL_OK="$(tail -n 5 "$DUMP_SQL" | tr '\n' ' ')"
  log "WARN: 未找到 'Dump completed' 标记，尾部: $TAIL_OK"
fi

BYTES="$(wc -c < "$DUMP_SQL" | tr -d ' ')"
log "dump 大小: $BYTES bytes"

FINAL_SQL="$DUMP_SQL"
if [ "$DO_GZIP" -eq 1 ]; then
  log "gzip 压缩..."
  gzip -9 -c "$DUMP_SQL" > "${DUMP_SQL}.gz"
  # 校验 gzip 可读
  gzip -t "${DUMP_SQL}.gz"
  rm -f "$DUMP_SQL"
  FINAL_SQL="${DUMP_SQL}.gz"
fi

HASH_LINE="$(sha_cmd "$FINAL_SQL")"
echo "$HASH_LINE" > "${FINAL_SQL}.sha256"
echo "$HASH_LINE" >> "$META"

{
  echo "# files"
  ls -la "$OUT_DIR"
  echo
  echo "# tables dumped (property mode list; full/schema = entire db)"
  if [ "$MODE" = "property" ]; then
    printf '%s\n' "${TABLE_ARGS[@]}"
  else
    echo "(all tables in $MYSQL_DATABASE, mode=$MODE)"
  fi
} > "$MANIFEST"

# 清理环境密码
unset MYSQL_PWD || true

log "==== 备份完成 ===="
log "目录: $OUT_DIR"
log "文件: $FINAL_SQL"
log "校验: ${FINAL_SQL}.sha256"
log "元数据: $META / $COUNTS / $MANIFEST"
log "恢复示例（property 包）:"
log "  gzip -dc $FINAL_SQL | mysql -h... -u... -p $MYSQL_DATABASE"
log "恢复前请先确认库名，并优先在从库/临时库演练。"

exit 0

# =============================================================================
# defaults-extra-file 示例（chmod 600）
# -----------------------------------------------------------------------------
# [client]
# host=127.0.0.1
# port=3306
# user=backup_user
# password=******
# =============================================================================
