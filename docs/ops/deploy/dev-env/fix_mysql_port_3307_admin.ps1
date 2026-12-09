#Requires -RunAsAdministrator
# 把本机 MySQL80 监听端口改回 3307，并尽量把 wfwx 改成 mysql_native_password（兼容 PHP5.6）
$ErrorActionPreference = 'Stop'
$ini = 'C:\ProgramData\MySQL\MySQL Server 8.0\my.ini'
$stamp = Get-Date -Format 'yyyyMMddHHmmss'
Copy-Item $ini "$ini.bak-before-3307-$stamp" -Force

$text = Get-Content $ini -Raw
$text = [regex]::Replace($text, '(?m)^port=3306\s*$', 'port=3307')
if ($text -notmatch '(?m)^default_authentication_plugin\s*=') {
    $text = $text -replace '(?m)^(\[mysqld\]\r?\n)', "`$1default_authentication_plugin=mysql_native_password`r`n"
}
Set-Content -Path $ini -Value $text -Encoding ASCII

Write-Host '=== my.ini ports ==='
Select-String -Path $ini -Pattern '^port=|^default_authentication_plugin'

Write-Host '=== restart MySQL80 ==='
Restart-Service MySQL80 -Force
Start-Sleep -Seconds 3
Get-Service MySQL80 | Format-Table Name, Status
netstat -an | findstr ':3307'
netstat -an | findstr ':3306'

$mysql = 'C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql.exe'
$wfwxPass = 'z3hrNypL2spfFn7S@&'
$rootCandidates = @('root', '123456', 'z3hrNypL2spfFn7S@&', '')

foreach ($rp in $rootCandidates) {
    $args = @('-h127.0.0.1', '-P3307', '-uroot')
    if ($rp -ne '') { $args += "-p$rp" }
    $args += @('-e', "SELECT 'root_ok' AS s, @@port; ALTER USER 'wfwx'@'localhost' IDENTIFIED WITH mysql_native_password BY '$wfwxPass'; ALTER USER 'wfwx'@'%' IDENTIFIED WITH mysql_native_password BY '$wfwxPass'; FLUSH PRIVILEGES; SELECT user,host,plugin FROM mysql.user WHERE user='wfwx';")
    Write-Host "try root password len=$($rp.Length)"
    & $mysql @args 2>&1 | Out-String | Write-Host
    if ($LASTEXITCODE -eq 0) {
        Write-Host 'AUTH FIX OK'
        break
    }
}

Write-Host 'DONE. DBeaver 请用 host=127.0.0.1 port=3307 user=root（或 wfwx），不要把 host 写成 root@localhost'
pause
