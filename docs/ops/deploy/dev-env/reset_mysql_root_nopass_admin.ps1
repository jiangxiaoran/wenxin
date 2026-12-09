#Requires -RunAsAdministrator
# 重置 MySQL80 root@localhost 为无密码；失败则设为 root
$ErrorActionPreference = 'Continue'
$mysqld = 'C:\Program Files\MySQL\MySQL Server 8.0\bin\mysqld.exe'
$mysql = 'C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql.exe'
$defaults = 'C:\ProgramData\MySQL\MySQL Server 8.0\my.ini'
$initSql = Join-Path $env:TEMP 'mysql_reset_root_nopass.sql'
$port = 3307

function Invoke-Mysql([string[]]$ExtraArgs) {
    $all = @("--host=127.0.0.1", "--port=$port", '--protocol=tcp') + $ExtraArgs
    & $mysql @all 2>&1 | Out-String
}

@"
FLUSH PRIVILEGES;
UNINSTALL COMPONENT 'file://component_validate_password';
ALTER USER 'root'@'localhost' IDENTIFIED WITH mysql_native_password BY '';
CREATE USER IF NOT EXISTS 'root'@'127.0.0.1' IDENTIFIED WITH mysql_native_password BY '';
ALTER USER 'root'@'127.0.0.1' IDENTIFIED WITH mysql_native_password BY '';
GRANT ALL PRIVILEGES ON *.* TO 'root'@'localhost' WITH GRANT OPTION;
GRANT ALL PRIVILEGES ON *.* TO 'root'@'127.0.0.1' WITH GRANT OPTION;
ALTER USER 'wfwx'@'localhost' IDENTIFIED WITH mysql_native_password BY 'z3hrNypL2spfFn7S@&';
ALTER USER 'wfwx'@'%' IDENTIFIED WITH mysql_native_password BY 'z3hrNypL2spfFn7S@&';
FLUSH PRIVILEGES;
"@ | Set-Content -Path $initSql -Encoding ASCII

Write-Host '=== stop MySQL80 ==='
Stop-Service MySQL80 -Force -ErrorAction SilentlyContinue
Start-Sleep -Seconds 2
Get-Process mysqld -ErrorAction SilentlyContinue | Stop-Process -Force -ErrorAction SilentlyContinue
Start-Sleep -Seconds 2

Write-Host '=== start skip-grant-tables + init-file ==='
$p = Start-Process -FilePath $mysqld -ArgumentList @(
    "--defaults-file=$defaults",
    '--skip-grant-tables',
    '--skip-networking=0',
    "--port=$port",
    "--init-file=$initSql"
) -PassThru -WindowStyle Hidden
Write-Host "temp mysqld pid=$($p.Id)"

$ready = $false
for ($i = 0; $i -lt 60; $i++) {
    Start-Sleep -Seconds 1
    $out = Invoke-Mysql @('-uroot', '-e', "SELECT 'UP' AS s;")
    if ($out -match 'UP') { Write-Host $out; $ready = $true; break }
    if (($i % 5) -eq 0) { Write-Host "wait $i ..." }
}
if (-not $ready) {
    Write-Host 'ERROR: temp mysqld not ready'
    Get-Content 'C:\ProgramData\MySQL\MySQL Server 8.0\Data\DESKTOP-S0OJ7UU.err' -Tail 30
}

Write-Host '=== shutdown temp / start service ==='
Invoke-Mysql @('-uroot', '-e', 'SHUTDOWN;') | Out-Null
Start-Sleep -Seconds 3
Get-Process mysqld -ErrorAction SilentlyContinue | Stop-Process -Force -ErrorAction SilentlyContinue
Start-Sleep -Seconds 2
Start-Service MySQL80
Start-Sleep -Seconds 5
Get-Service MySQL80 | Format-Table Name, Status

Write-Host '=== verify root empty password ==='
$v = Invoke-Mysql @('-uroot', '-e', "SELECT 'ROOT_OK' AS s, USER() AS u, CURRENT_USER() AS cu, @@port AS p;")
Write-Host $v
if ($v -notmatch 'ROOT_OK') {
    Write-Host 'empty password failed; try set password=root via second init'
    Stop-Service MySQL80 -Force
    Start-Sleep -Seconds 2
    Get-Process mysqld -ErrorAction SilentlyContinue | Stop-Process -Force -ErrorAction SilentlyContinue
    @"
FLUSH PRIVILEGES;
ALTER USER 'root'@'localhost' IDENTIFIED WITH mysql_native_password BY 'root';
ALTER USER 'root'@'127.0.0.1' IDENTIFIED WITH mysql_native_password BY 'root';
FLUSH PRIVILEGES;
"@ | Set-Content -Path $initSql -Encoding ASCII
    $p2 = Start-Process -FilePath $mysqld -ArgumentList @(
        "--defaults-file=$defaults",
        '--skip-grant-tables',
        '--skip-networking=0',
        "--port=$port",
        "--init-file=$initSql"
    ) -PassThru -WindowStyle Hidden
    Start-Sleep -Seconds 8
    Invoke-Mysql @('-uroot', '-e', 'SHUTDOWN;') | Out-Null
    Start-Sleep -Seconds 2
    Get-Process mysqld -ErrorAction SilentlyContinue | Stop-Process -Force -ErrorAction SilentlyContinue
    Start-Service MySQL80
    Start-Sleep -Seconds 5
    $v2 = Invoke-Mysql @('-uroot', '-proot', '-e', "SELECT 'ROOT_OK_ROOTPASS' AS s, @@port AS p;")
    Write-Host $v2
}

Remove-Item $initSql -Force -ErrorAction SilentlyContinue
Write-Host 'DONE'
# 不要 pause，避免卡住无人值守
