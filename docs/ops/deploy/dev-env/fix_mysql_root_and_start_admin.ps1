#Requires -RunAsAdministrator
# Windows：skip-grant-tables 会禁用 TCP，必须同时开 named-pipe / shared-memory
$ErrorActionPreference = 'Continue'
$mysql = 'C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql.exe'
$ini = 'C:\ProgramData\MySQL\MySQL Server 8.0\my.ini'
$log = 'C:\ProgramData\MySQL\MySQL Server 8.0\Data\_root_reset.log'
$sqlFile = Join-Path $env:TEMP 'mysql_root_reset.sql'
$cnf = Join-Path $env:TEMP 'mysql_wfwx_client.cnf'
$port = 3307
$begin = '# --- TEMP_SKIP_GRANT_BEGIN ---'
$end = '# --- TEMP_SKIP_GRANT_END ---'

function Log([string]$m) {
    $line = "$(Get-Date -Format o) $m"
    Add-Content -Path $log -Value $line -Encoding UTF8
    Write-Host $line
}

function Enable-SkipGrant {
    Disable-SkipGrant | Out-Null
    $block = @"
$begin
skip-grant-tables
enable-named-pipe
shared-memory
$end

"@
    $t = Get-Content $ini -Raw
    $t = $t -replace '(?m)^(\[mysqld\]\r?\n)', "`$1$block"
    Set-Content -Path $ini -Value $t -Encoding ASCII
    Log 'my.ini: skip-grant + named-pipe + shared-memory'
}

function Disable-SkipGrant {
    $t = Get-Content $ini -Raw
    $t = [regex]::Replace($t, "(?ms)$([regex]::Escape($begin)).*?$([regex]::Escape($end))\r?\n?", '')
    Set-Content -Path $ini -Value $t -Encoding ASCII
    Log 'my.ini: removed temp skip-grant block'
}

function MqPipe([string]$Execute) {
    # skip-grant 下 TCP 不可用，走 named pipe
    $out = & $mysql '--protocol=PIPE' '--host=.' '-uroot' '-e' $Execute 2>&1 | ForEach-Object { "$_" }
    return ($out -join "`n")
}

function MqTcpRoot([string]$Execute) {
    $out = & $mysql '--host=127.0.0.1' "--port=$port" '--protocol=tcp' '-uroot' '-e' $Execute 2>&1 | ForEach-Object { "$_" }
    return ($out -join "`n")
}

Set-Content -Path $log -Value '' -Encoding UTF8
Log 'begin'

Stop-Service MySQL80 -Force -ErrorAction SilentlyContinue
Start-Sleep -Seconds 4
Get-Process mysqld -ErrorAction SilentlyContinue | Stop-Process -Force -ErrorAction SilentlyContinue
Start-Sleep -Seconds 3

Enable-SkipGrant
Log 'Start-Service skip-grant mode'
Start-Service MySQL80
Start-Sleep -Seconds 10
Log ('service=' + (Get-Service MySQL80).Status)

$ready = $false
for ($i = 0; $i -lt 40; $i++) {
    $o = MqPipe "SELECT 'UP' AS s, @@port AS p;"
    if ($o -match '\bUP\b') { Log $o; $ready = $true; break }
    Start-Sleep -Seconds 2
    Log ("wait pipe $i : $o")
}

if (-not $ready) {
    Log 'FAIL pipe connect'
    Get-Content 'C:\ProgramData\MySQL\MySQL Server 8.0\Data\DESKTOP-S0OJ7UU.err' -Tail 25 | ForEach-Object { Log $_ }
    Disable-SkipGrant
    Restart-Service MySQL80 -Force -ErrorAction SilentlyContinue
    Log 'DONE-FAIL'
    Copy-Item $log "$env:USERPROFILE\Desktop\mysql_root_reset_result.txt" -Force
    exit 1
}

$sql = @"
FLUSH PRIVILEGES;
ALTER USER 'root'@'localhost' IDENTIFIED WITH mysql_native_password BY '';
CREATE USER IF NOT EXISTS 'root'@'127.0.0.1' IDENTIFIED WITH mysql_native_password BY '';
ALTER USER 'root'@'127.0.0.1' IDENTIFIED WITH mysql_native_password BY '';
GRANT ALL PRIVILEGES ON *.* TO 'root'@'localhost' WITH GRANT OPTION;
GRANT ALL PRIVILEGES ON *.* TO 'root'@'127.0.0.1' WITH GRANT OPTION;
ALTER USER 'wfwx'@'localhost' IDENTIFIED WITH mysql_native_password BY 'z3hrNypL2spfFn7S@&';
ALTER USER 'wfwx'@'%' IDENTIFIED WITH mysql_native_password BY 'z3hrNypL2spfFn7S@&';
FLUSH PRIVILEGES;
SELECT user,host,plugin FROM mysql.user WHERE user IN ('root','wfwx') ORDER BY 1,2;
"@
Set-Content -Path $sqlFile -Value $sql -Encoding ASCII
$r = cmd /c "`"$mysql`" --protocol=PIPE --host=. -uroot < `"$sqlFile`" 2>&1"
Log $r

Disable-SkipGrant
Log 'Restart-Service normal'
Restart-Service MySQL80 -Force
Start-Sleep -Seconds 8
Log ('service=' + (Get-Service MySQL80).Status)

$v = MqTcpRoot "SELECT 'ROOT_OK' AS s, USER() AS u, CURRENT_USER() AS cu, @@port AS p;"
Log $v

if ($v -notmatch 'ROOT_OK') {
    Log 'empty failed; set password=root'
    Stop-Service MySQL80 -Force
    Start-Sleep -Seconds 3
    Enable-SkipGrant
    Start-Service MySQL80
    Start-Sleep -Seconds 10
    $sql2 = @"
FLUSH PRIVILEGES;
ALTER USER 'root'@'localhost' IDENTIFIED WITH mysql_native_password BY 'root';
ALTER USER 'root'@'127.0.0.1' IDENTIFIED WITH mysql_native_password BY 'root';
FLUSH PRIVILEGES;
"@
    Set-Content -Path $sqlFile -Value $sql2 -Encoding ASCII
    cmd /c "`"$mysql`" --protocol=PIPE --host=. -uroot < `"$sqlFile`" 2>&1" | Out-Null
    Disable-SkipGrant
    Restart-Service MySQL80 -Force
    Start-Sleep -Seconds 8
    $v2 = & $mysql '--host=127.0.0.1' "--port=$port" '--protocol=tcp' '-uroot' '-proot' '-e' "SELECT 'ROOT_OK_ROOTPASS' AS s, @@port AS p;" 2>&1 | ForEach-Object { "$_" }
    Log ($v2 -join "`n")
}

@"
[client]
host=127.0.0.1
port=$port
user=wfwx
password=z3hrNypL2spfFn7S@&
"@ | Set-Content -Path $cnf -Encoding ASCII
$w = & $mysql "--defaults-extra-file=$cnf" --protocol=tcp -e "SELECT 'WFWX_OK' AS s, @@port AS p;" 2>&1 | ForEach-Object { "$_" }
Log ($w -join "`n")

Remove-Item $sqlFile, $cnf -Force -ErrorAction SilentlyContinue
Log 'DONE'
Copy-Item $log "$env:USERPROFILE\Desktop\mysql_root_reset_result.txt" -Force
