@echo off
echo Hazirliklar yapiliyor...

echo Veritabani olusturuluyor...
c:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE IF NOT EXISTS bilet_takas;"

echo Tablolar olusturuluyor ve ornek veriler yukleniyor...
c:\xampp\php\php.exe artisan migrate --seed

echo.
echo ===================================================
echo   KURULUM TAMAMLANDI!
echo   Sistem baslatiliyor...
echo   Tarayicidan http://127.0.0.1:8000 adresine gidin.
echo ===================================================
echo.

c:\xampp\php\php.exe artisan serve
