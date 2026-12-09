@echo off
setlocal
set ADB=%LOCALAPPDATA%\Android\Sdk\platform-tools\adb.exe
set APK=%~dp0dist\wxpay-webview-demo-debug.apk

if not exist "%ADB%" (
  echo adb not found: %ADB%
  exit /b 1
)
if not exist "%APK%" (
  echo APK not found: %APK%
  exit /b 1
)

echo Devices:
"%ADB%" devices -l
echo.
echo Installing %APK% ...
"%ADB%" install -r "%APK%"
echo.
echo Done. Open app: WxPay WebView Demo
endlocal
