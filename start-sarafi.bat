@echo off
REM ================================================================
REM  SARAFI - local server starter (Windows, no internet needed)
REM  اجرای محلی سرافی — این فایل را دابل‌کلیک کنید؛ این پنجره باز بماند.
REM ================================================================
setlocal EnableExtensions

REM Persian text needs a UTF-8 console; ignore failure on very old Windows.
chcp 65001 >nul 2>&1

REM Work from the folder containing this file (safe with spaces in the path).
pushd "%~dp0"

REM ---------------- 1) Project folder must be complete ----------------
if not exist "router.php" goto :wrong_place
if not exist "assets\vendor\js\jquery-3.7.1.min.js" goto :no_vendor

REM ---------------- 2) Find PHP ----------------
set "PHP_BIN="
if exist "C:\xampp\php\php.exe" set "PHP_BIN=C:\xampp\php\php.exe"
if not defined PHP_BIN if exist "D:\xampp\php\php.exe" set "PHP_BIN=D:\xampp\php\php.exe"
if not defined PHP_BIN (
  where php >nul 2>&1
  if not errorlevel 1 set "PHP_BIN=php"
)
if not defined PHP_BIN if exist "C:\php\php.exe" set "PHP_BIN=C:\php\php.exe"
if not defined PHP_BIN goto :no_php

REM ---------------- 3) PHP version + SQLite extension ----------------
"%PHP_BIN%" -r "exit(PHP_VERSION_ID>=80100 ? 0 : 1);" >nul 2>&1
if errorlevel 1 goto :old_php
"%PHP_BIN%" -r "exit(extension_loaded('pdo_sqlite') ? 0 : 1);" >nul 2>&1
if errorlevel 1 goto :no_sqlite

REM ---------------- 4) data\ folder must be writable ----------------
if not exist "data" mkdir "data" >nul 2>&1
copy /y nul "data\.write-test" >nul 2>&1
if errorlevel 1 goto :data_ro
del "data\.write-test" >nul 2>&1

REM ---------------- 5) Find a free port ----------------
set "PORT="
if defined SARAFI_PORT call :try_port %SARAFI_PORT%
if not defined PORT (
  if not defined SARAFI_PORT (
    for /L %%P in (8899,1,8908) do if not defined PORT call :try_port %%P
  )
)
if not defined PORT goto :no_port

set "SARAFI_BIND=127.0.0.1"
set "SARAFI_URL=http://%SARAFI_BIND%:%PORT%/index.php?page=dashboard"

cls
echo.
echo   ================================================
echo    SARAFI local server — سرور محلی سرافی
echo   ================================================
echo    Using PHP : %PHP_BIN%
echo    Address   : %SARAFI_URL%
echo    (opens automatically; no internet needed)
echo.
echo    این پنجره را نبندید — برای توقف Ctrl+C بزنید.
echo.

REM Open the browser after the server has had a moment to start.
start "" /min cmd /c "timeout /t 2 /nobreak >nul & start %SARAFI_URL%"

REM Start the server. Docroot = project folder (pushd above); no path quoting.
"%PHP_BIN%" -S %SARAFI_BIND%:%PORT% router.php

echo.
echo   Server stopped. — سرور بسته شد.
pause
exit /b 0

REM ================= helpers and error messages =================
:try_port
"%PHP_BIN%" -r "exit(@fsockopen('127.0.0.1',%1) ? 0 : 1);" >nul 2>&1
if errorlevel 1 set "PORT=%1"
exit /b 0

:wrong_place
echo.
echo   [ERROR] router.php not found next to this file.
echo   خطا: این فایل را از پوشه اصلی پروژه خارج نکنید؛ کنار router.php باشد.
pause & exit /b 1

:no_vendor
echo.
echo   [ERROR] Incomplete copy: the assets\vendor folder is missing.
echo   خطا: کل پوشه پروژه — از جمله assets\vendor — باید کپی شود.
pause & exit /b 1

:no_php
echo.
echo   [ERROR] PHP was not found on this laptop.
echo   راه‌حل: XAMPP را نصب کنید (پیش‌فرض C:\xampp) یا php.exe را به PATH اضافه کنید.
pause & exit /b 1

:old_php
echo.
echo   [ERROR] PHP 8.1 or newer is required. This one is too old:
"%PHP_BIN%" -v
pause & exit /b 1

:no_sqlite
echo.
echo   [ERROR] The pdo_sqlite extension is disabled in this PHP.
echo   راه‌حل: در C:\xampp\php\php.ini علامت ; اول سطر extension=pdo_sqlite را بردارید.
pause & exit /b 1

:data_ro
echo.
echo   [ERROR] The data\ folder is not writable.
echo   راه‌حل: پروژه را از داخل Program Files یا Desktop محافظت‌شده به پوشه‌ای مثل
echo   C:\sarafi منتقل کنید تا دیتابیس قابل نوشتن باشد.
pause & exit /b 1

:no_port
echo.
echo   [ERROR] No free port found (8899-8908), or SARAFI_PORT is already in use.
echo   راه‌حل: پنجره‌های قبلی سرافی/سرور را ببندید و دوباره امتحان کنید.
pause & exit /b 1
