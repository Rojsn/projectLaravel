@echo off
setlocal
cd /d "%~dp0"
if exist "C:\xampp\php\php.exe" set "PATH=%PATH%;C:\xampp\php"
where php >nul 2>nul || (echo Install PHP 8.2 and add it to PATH. & goto fail)
php -r "exit(extension_loaded('pdo_sqlite') ? 0 : 1);" || (echo Enable extension=pdo_sqlite in php.ini. & php --ini & goto fail)
if not exist .env copy /y .env.example .env >nul
if not exist vendor\autoload.php (
    where composer >nul 2>nul || (echo Install Composer and reopen this window. & goto fail)
    call composer install --prefer-dist --no-interaction
    if errorlevel 1 goto fail
)
findstr /b /c:"APP_KEY=base64:" .env >nul
if errorlevel 1 (
    php artisan key:generate
    if errorlevel 1 goto fail
)
findstr /x /c:"DB_CONNECTION=sqlite" .env >nul || (echo This launcher requires the SQLite demo configuration. & goto fail)
if not exist database\database.sqlite type nul > database\database.sqlite
php artisan migrate --seed --no-interaction || goto fail
echo Open http://127.0.0.1:8000/home in your browser.
php artisan serve --host=127.0.0.1 --port=8000
exit /b
:fail
pause
exit /b 1
