<#
  商城项目本机一键环境（只作用于本机，不连接测试站或生产）
  用法（在 C:\work\code 下双击 setup-local.cmd，或在 PowerShell 中）：
    .\docs\ops\deploy\dev-env\setup-local.ps1            # 安装 + 导入 + 启动
    .\docs\ops\deploy\dev-env\setup-local.ps1 -Reimport  # 强制重新导入 wfwx.sql
    .\docs\ops\deploy\dev-env\setup-local.ps1 -Stop      # 停止 PHP / Redis / MySQL
  所有程序装在 %USERPROFILE%\wenxin-local，不改系统目录（VC++ 运行库除外，缺失时会弹 UAC）。
  数据库账号密码、Redis 密码在运行时从 shop\configs\db.ini.php / redis.ini.php 读取，不写进本脚本。
#>
param([switch]$Reimport, [switch]$Stop)

$ErrorActionPreference = 'Stop'
[Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12
$ProgressPreference = 'SilentlyContinue'

$Root    = (Resolve-Path (Join-Path $PSScriptRoot '..\..\..\..')).Path
$Base    = Join-Path $env:USERPROFILE 'wenxin-local'
$Dl      = Join-Path $Base 'downloads'
$Logs    = Join-Path $Base 'logs'
$Router  = Join-Path $Root 'docs\ops\deploy\dev-env\php-builtin-router.php'
$SqlFile = Join-Path $Root 'wfwx.sql'
New-Item -ItemType Directory -Force -Path $Base, $Dl, $Logs | Out-Null

function Say($m) { Write-Host ("[{0}] {1}" -f (Get-Date -Format 'HH:mm:ss'), $m) -ForegroundColor Cyan }
function Warn($m) { Write-Host "  ! $m" -ForegroundColor Yellow }
function PortOpen([int]$p) {
  $c = New-Object Net.Sockets.TcpClient
  try { $c.Connect('127.0.0.1', $p); $true } catch { $false } finally { $c.Close() }
}
function WaitPort([int]$p, [int]$sec) {
  for ($i = 0; $i -lt $sec; $i++) { if (PortOpen $p) { return $true }; Start-Sleep 1 }
  return $false
}
function Fetch($urls, $out) {
  if (Test-Path $out) { return }
  foreach ($u in $urls) {
    try { Say "下载 $u"; Invoke-WebRequest -UseBasicParsing -Uri $u -OutFile "$out.part"; Move-Item "$out.part" $out; return }
    catch { Warn "下载失败：$($_.Exception.Message)" }
  }
  throw "无法下载 $out"
}
function Unzip($zip, $dest) {
  if (Test-Path $dest) { return }
  Say "解压 $(Split-Path $zip -Leaf)"
  $tmp = "$dest.tmp"; if (Test-Path $tmp) { Remove-Item $tmp -Recurse -Force }
  Expand-Archive -Path $zip -DestinationPath $tmp -Force
  $inner = Get-ChildItem $tmp
  if ($inner.Count -eq 1 -and $inner[0].PSIsContainer) { Move-Item $inner[0].FullName $dest; Remove-Item $tmp -Recurse -Force }
  else { Move-Item $tmp $dest }
}

# ---------- 读取项目配置 ----------
$dbIni = Get-Content (Join-Path $Root 'shop\configs\db.ini.php') -Raw
$m = [regex]::Match($dbIni, "'shop_data'\s*=>\s*array\(\s*array\(\s*'host'\s*=>\s*'([^']*)',\s*'port'\s*=>\s*'?(\d+)'?,\s*'user'\s*=>\s*'([^']*)',\s*'password'\s*=>\s*'([^']*)',\s*'database'\s*=>\s*'([^']*)'")
if (-not $m.Success) { throw '无法从 db.ini.php 解析 shop_data 连接配置' }
$DbHost = $m.Groups[1].Value; $DbPort = [int]$m.Groups[2].Value; $DbUser = $m.Groups[3].Value; $DbPass = $m.Groups[4].Value; $DbName = $m.Groups[5].Value
if ($DbHost -ne '127.0.0.1' -and $DbHost -ne 'localhost') { throw "db.ini.php 指向 $DbHost，不是本机，已停止（防止误连测试站或生产）" }
$redisIni = Get-Content (Join-Path $Root 'shop\configs\redis.ini.php') -Raw
$RedisPort = [int]([regex]::Match($redisIni, "'port'\s*=>\s*'?(\d+)").Groups[1].Value)
$RedisPass = [regex]::Match($redisIni, "'password'\s*=>\s*'([^']*)'").Groups[1].Value
Say "配置：MySQL 127.0.0.1:$DbPort 库 $DbName 用户 $DbUser；Redis 127.0.0.1:$RedisPort"

$MysqlDir = Join-Path $Base 'mysql-5.7.44'
$MysqlData = Join-Path $Base 'mysql-data'
$MyIni = Join-Path $Base 'my.ini'
$RedisDir = Join-Path $Base 'redis'
$PhpExisting = 'C:\Users\zxr\tools\php-5.6.40\php.exe'
$PhpDir = Join-Path $Base 'php-5.6.40'

# ---------- 停止 ----------
if ($Stop) {
  Say '停止 PHP 内置服务器'
  Get-CimInstance Win32_Process -Filter "Name='php.exe'" | Where-Object { $_.CommandLine -match '127\.0\.0\.1:808[012]' } | ForEach-Object { Stop-Process -Id $_.ProcessId -Force }
  Say '停止 Redis'
  Get-Process redis-server -ErrorAction SilentlyContinue | Where-Object { $_.Path -like "$RedisDir*" } | Stop-Process -Force
  Say '停止 MySQL'
  if (Test-Path "$MysqlDir\bin\mysqladmin.exe") { & "$MysqlDir\bin\mysqladmin.exe" -uroot -h127.0.0.1 -P $DbPort shutdown 2>$null }
  Say '已停止'; return
}

# ---------- VC++ 运行库 ----------
function EnsureVc($dll, $url, $name) {
  if (Test-Path (Join-Path $env:WINDIR "System32\$dll")) { return }
  $exe = Join-Path $Dl "$name.exe"; Fetch @($url) $exe
  Say "安装 $name（会弹出管理员确认）"
  Start-Process $exe -ArgumentList '/install','/quiet','/norestart' -Verb RunAs -Wait
}
EnsureVc 'msvcr110.dll' 'https://download.microsoft.com/download/1/6/B/16B06F60-3B20-4FF2-B699-5E9B7962F9AE/VSU_4/vcredist_x64.exe' 'vcredist2012_x64'
EnsureVc 'msvcr120.dll' 'https://aka.ms/highdpimfc2013x64enu' 'vcredist2013_x64'

# ---------- MySQL 5.7 ----------
$mysqlZip = Join-Path $Dl 'mysql-5.7.44-winx64.zip'
Fetch @('https://cdn.mysql.com/archives/mysql-5.7/mysql-5.7.44-winx64.zip', 'https://downloads.mysql.com/archives/get/p/23/file/mysql-5.7.44-winx64.zip') $mysqlZip
Unzip $mysqlZip $MysqlDir
$mysql = "$MysqlDir\bin\mysql.exe"

if (PortOpen $DbPort) {
  Say "端口 $DbPort 已有 MySQL 在运行，直接复用"
} else {
  if (-not (Test-Path $MysqlData)) {
@"
[mysqld]
basedir=$($MysqlDir -replace '\\','/')
datadir=$($MysqlData -replace '\\','/')
port=$DbPort
bind-address=127.0.0.1
character-set-server=utf8mb4
collation-server=utf8mb4_general_ci
sql_mode=NO_ENGINE_SUBSTITUTION
max_allowed_packet=1024M
innodb_buffer_pool_size=1G
innodb_log_file_size=256M
innodb_flush_log_at_trx_commit=2
lower_case_table_names=1
explicit_defaults_for_timestamp=1
log-error=$($Logs -replace '\\','/')/mysqld.err
[client]
port=$DbPort
default-character-set=utf8mb4
"@ | Set-Content -Path $MyIni -Encoding ASCII
    Say '初始化 MySQL 数据目录'
    & "$MysqlDir\bin\mysqld.exe" --defaults-file="$MyIni" --initialize-insecure
  }
  Say "启动 MySQL（127.0.0.1:$DbPort）"
  Start-Process "$MysqlDir\bin\mysqld.exe" -ArgumentList "--defaults-file=`"$MyIni`"" -WindowStyle Hidden
  if (-not (WaitPort $DbPort 60)) { throw "MySQL 没有在 60 秒内启动，看 $Logs\mysqld.err" }
}

function RunSql($sql, [switch]$AsApp) {
  $f = Join-Path $Base '_tmp.sql'; [IO.File]::WriteAllText($f, $sql, (New-Object Text.UTF8Encoding $false))
  $cred = if ($AsApp) { "-u$DbUser -p`"$DbPass`"" } else { '-uroot' }
  $out = cmd /c "`"$mysql`" -h127.0.0.1 -P$DbPort $cred --default-character-set=utf8mb4 -N < `"$f`" 2>&1"
  Remove-Item $f -Force; return $out
}

$esc = $DbPass.Replace('\','\\').Replace("'","\'")
$setup = RunSql @"
CREATE DATABASE IF NOT EXISTS ``$DbName`` DEFAULT CHARACTER SET utf8mb4;
CREATE USER IF NOT EXISTS '$DbUser'@'localhost' IDENTIFIED BY '$esc';
CREATE USER IF NOT EXISTS '$DbUser'@'127.0.0.1' IDENTIFIED BY '$esc';
GRANT ALL PRIVILEGES ON ``$DbName``.* TO '$DbUser'@'localhost';
GRANT ALL PRIVILEGES ON ``$DbName``.* TO '$DbUser'@'127.0.0.1';
FLUSH PRIVILEGES;
"@
if ($LASTEXITCODE -ne 0) { Warn "root 无法登录（可能复用了已有 MySQL）：$setup"; Warn '将直接用项目账号继续' }

$count = RunSql "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='$DbName';" -AsApp
$count = [int](($count | Select-Object -Last 1).ToString().Trim())
if ($count -eq 0 -or $Reimport) {
  if (-not (Test-Path $SqlFile)) { throw "找不到 $SqlFile" }
  Say "导入 wfwx.sql（$([math]::Round((Get-Item $SqlFile).Length/1MB)) MB），可能需要 5 到 20 分钟"
  $t = Get-Date
  cmd /c "`"$mysql`" -h127.0.0.1 -P$DbPort -u$DbUser -p`"$DbPass`" --default-character-set=utf8mb4 --max_allowed_packet=1024M $DbName < `"$SqlFile`" 2> `"$Logs\import.err`""
  if ($LASTEXITCODE -ne 0) { Warn "导入有错误，详见 $Logs\import.err" }
  Say ("导入完成，用时 {0:N0} 秒" -f ((Get-Date) - $t).TotalSeconds)
} else { Say "库 $DbName 已有 $count 张表，跳过导入（要重导加 -Reimport）" }

$count = RunSql "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='$DbName';" -AsApp
Say "库 $DbName 表数量：$(($count | Select-Object -Last 1))"

# 本机三端口：把通行证 / shop API 地址改成本机（只改本机库）
$switch = RunSql @"
USE ``$DbName``;
UPDATE shop_base_config    SET config_value='http://127.0.0.1:8082/account.php' WHERE config_key='passport_app_url';
UPDATE admin_base_config   SET config_value='http://127.0.0.1:8082/account.php' WHERE config_key='passport_app_url';
UPDATE account_base_config SET config_value='http://127.0.0.1:8082/account.php' WHERE config_key='passport_app_url';
UPDATE shop_base_config    SET config_value='http://127.0.0.1:8081/index.php'   WHERE config_key='shop_app_url';
UPDATE admin_base_config   SET config_value='http://127.0.0.1:8081/index.php'   WHERE config_key='shop_app_url';
UPDATE account_base_config SET config_value='http://127.0.0.1:8081/index.php'   WHERE config_key='shop_app_url';
"@ -AsApp
if ($LASTEXITCODE -ne 0) { Warn "切换本机地址失败：$switch" } else { Say '已把本机库里的通行证和 shop API 地址指向 8082 / 8081' }

# ---------- Redis ----------
$redisZip = Join-Path $Dl 'Redis-x64-5.0.14.1.zip'
Fetch @('https://github.com/tporadowski/redis/releases/download/v5.0.14.1/Redis-x64-5.0.14.1.zip') $redisZip
Unzip $redisZip $RedisDir
if (PortOpen $RedisPort) { Say "端口 $RedisPort 已有 Redis，复用" } else {
  $args = @('--port', "$RedisPort", '--bind', '127.0.0.1')
  if ($RedisPass) { $args += @('--requirepass', $RedisPass) }
  Say "启动 Redis（127.0.0.1:$RedisPort）"
  Start-Process "$RedisDir\redis-server.exe" -ArgumentList $args -WindowStyle Hidden
  if (-not (WaitPort $RedisPort 15)) { Warn 'Redis 没有启动' }
}
# 清 base_config 缓存，让新地址生效
if ($RedisPass) { & "$RedisDir\redis-cli.exe" -p $RedisPort -a $RedisPass --no-auth-warning -n 1 FLUSHDB | Out-Null } else { & "$RedisDir\redis-cli.exe" -p $RedisPort -n 1 FLUSHDB | Out-Null }

# ---------- PHP 5.6 ----------
if (Test-Path $PhpExisting) { $php = $PhpExisting; Say "复用已有 PHP：$php" } else {
  $phpZip = Join-Path $Dl 'php-5.6.40-nts-Win32-VC11-x64.zip'
  Fetch @('https://windows.php.net/downloads/releases/archives/php-5.6.40-nts-Win32-VC11-x64.zip') $phpZip
  Unzip $phpZip $PhpDir
  $php = Join-Path $PhpDir 'php.exe'
}
$phpHome = Split-Path $php
$phpIni = Join-Path $phpHome 'php.ini'
$redisDll = Join-Path $phpHome 'ext\php_redis.dll'
if (-not (Test-Path $redisDll)) {
  $rz = Join-Path $Dl 'php_redis-2.2.7-5.6-nts-vc11-x64.zip'
  Fetch @('https://windows.php.net/downloads/pecl/releases/redis/2.2.7/php_redis-2.2.7-5.6-nts-vc11-x64.zip') $rz
  $rt = Join-Path $Dl 'php_redis'; if (-not (Test-Path $rt)) { Expand-Archive $rz $rt }
  Copy-Item (Join-Path $rt 'php_redis.dll') $redisDll
}
if (-not (Test-Path $phpIni)) { Copy-Item (Join-Path $phpHome 'php.ini-development') $phpIni }
else { Copy-Item $phpIni "$phpIni.bak_$(Get-Date -Format yyyyMMddHHmmss)" }
$ini = Get-Content $phpIni -Raw
$ini = $ini -replace '(?m)^;?\s*extension_dir\s*=\s*"ext"', ('extension_dir = "' + (Join-Path $phpHome 'ext') + '"')
foreach ($e in 'curl','gd2','mbstring','mysql','mysqli','openssl','pdo_mysql','fileinfo','sockets') {
  $ini = $ini -replace "(?m)^;\s*extension\s*=\s*php_$e\.dll", "extension=php_$e.dll"
}
if ($ini -notmatch '(?m)^extension\s*=\s*php_redis\.dll') { $ini += "`r`nextension=php_redis.dll`r`n" }
$ini = $ini -replace '(?m)^;?\s*date\.timezone\s*=.*', 'date.timezone = Asia/Shanghai'
$ini = $ini -replace '(?m)^upload_max_filesize\s*=.*', 'upload_max_filesize = 20M'
$ini = $ini -replace '(?m)^post_max_size\s*=.*', 'post_max_size = 25M'
$ini = $ini -replace '(?m)^memory_limit\s*=.*', 'memory_limit = 512M'
Set-Content -Path $phpIni -Value $ini -Encoding ASCII
$mods = & $php -m
foreach ($need in 'curl','gd','mbstring','mysqli','pdo_mysql','openssl','redis') { if ($mods -notcontains $need) { Warn "PHP 缺少扩展 $need" } }

# ---------- 启动三个 PHP 内置服务器 ----------
foreach ($p in 8080, 8081, 8082) {
  if (PortOpen $p) { Say "端口 $p 已在监听，跳过"; continue }
  Say "启动 PHP 内置服务器 127.0.0.1:$p"
  Start-Process $php -ArgumentList '-S', "127.0.0.1:$p", '-t', "`"$Root`"", "`"$Router`"" -WorkingDirectory $Root -WindowStyle Hidden -RedirectStandardError "$Logs\php-$p.err.log" -RedirectStandardOutput "$Logs\php-$p.out.log"
  if (-not (WaitPort $p 10)) { Warn "端口 $p 没有起来，看 $Logs\php-$p.err.log" }
}

# ---------- 验证 ----------
foreach ($u in 'http://127.0.0.1:8080/', 'http://127.0.0.1:8080/administrator.php') {
  try {
    $r = Invoke-WebRequest -UseBasicParsing -Uri $u -TimeoutSec 60 -MaximumRedirection 0 -ErrorAction Stop
    $bad = $r.Content -match '你的代码出错了|Fatal error'
    Say ("{0} -> HTTP {1}{2}" -f $u, $r.StatusCode, $(if ($bad) { '，页面含 PHP 错误' } else { '' }))
  } catch {
    $code = $_.Exception.Response.StatusCode.value__
    if ($code) { Say "$u -> HTTP $code" } else { Warn "$u 访问失败：$($_.Exception.Message)" }
  }
}
Say '完成。前台 http://127.0.0.1:8080/  后台 http://127.0.0.1:8080/administrator.php'
Say "日志目录：$Logs；停止全部服务：setup-local.cmd -Stop"
