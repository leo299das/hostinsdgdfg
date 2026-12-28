@echo off
title Mine X Hosting - Local Server Launcher
echo ===================================================
echo   Mine X Hosting (Laravel 12 + MySQL)
echo ===================================================
echo.
echo [1/2] Starting XAMPP MySQL...
start "" /B "C:\xampp\mysql\bin\mysqld.exe" --defaults-file="C:\xampp\mysql\bin\my.ini"
timeout /t 3 /nobreak >nul

echo [2/2] Starting Laravel Server at http://127.0.0.1:8000 ...
echo Press Ctrl+C to stop the web server.
echo.
start "" http://127.0.0.1:8000
"C:\xampp\php\php.exe" artisan serve --host=127.0.0.1 --port=8000
pause
