@echo off
setlocal
cd /d "%~dp0"

if exist "C:\xampp\php\php.exe" set "PATH=%PATH%;C:\xampp\php"

where php >nul 2>nul || (
    echo PHP is not installed.
    goto fail
)

php -r "exit(extension_loaded('pdo_sqlite') ? 0 : 1);" || (
    echo Enable extension=pdo_sqlite in php.ini.
    goto fail
)

if not exist .env copy /y .env.example .env >nul

if not exist vendor\autoload.php (
    call composer install --prefer-dist --no-interaction
    if errorlevel 1 goto fail
)

set "DB_CONNECTION=sqlite"
set "DB_DATABASE=%CD%\database\database.sqlite"
set "DATABASE_URL="

php artisan config:clear
if errorlevel 1 goto fail

findstr /b /c:"APP_KEY=base64:" .env >nul
if errorlevel 1 (
    php artisan key:generate
    if errorlevel 1 goto fail
)

if not exist database\database.sqlite type nul > database\database.sqlite

php artisan migrate --seed --no-interaction
if errorlevel 1 goto fail

echo Starting server...
echo Open http://127.0.0.1:8000/home

php artisan serve --host=127.0.0.1 --port=8000
exit /b

:fail
pause
exit /b 1