@echo off
setlocal enabledelayedexpansion
cd /d "%~dp0"
echo ================================================================
echo  Alamat untuk pembeli (HP harus tersambung ke WiFi yang sama):
for /f "tokens=2 delims=:" %%a in ('ipconfig ^| findstr /c:"IPv4"') do (
    set ip=%%a
    set ip=!ip: =!
    echo     http://!ip!:8000
)
echo ================================================================
echo  Jika muncul jendela Windows Firewall, klik "Allow access".
echo  Tekan Ctrl+C untuk berhenti.
echo.
php artisan serve --host=0.0.0.0 --port=8000
