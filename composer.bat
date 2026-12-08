@echo off
setlocal
set "PROJECT_ROOT=%~dp0"

if "%~1"=="" goto setup
if /I "%~1"=="setup" goto setup
if /I "%~1"=="check" goto check
if /I "%~1"=="--help" goto help
if /I "%~1"=="help" goto help

if not exist "%PROJECT_ROOT%composer.phar" (
    echo ERROR: composer.phar was not found beside this batch file.
    exit /b 1
)
php "%PROJECT_ROOT%composer.phar" %*
exit /b %ERRORLEVEL%

:setup
cd /d "%PROJECT_ROOT%" || exit /b 1

if not exist "composer.json" (
    echo ERROR: composer.json was not found in "%PROJECT_ROOT%".
    exit /b 1
)
if not exist "composer.lock" (
    echo ERROR: composer.lock was not found. Refusing to install unlocked dependencies.
    exit /b 1
)
if not exist "package.json" (
    echo ERROR: package.json was not found.
    exit /b 1
)
if not exist "package-lock.json" (
    echo ERROR: package-lock.json was not found. Refusing to install without the lock file.
    exit /b 1
)
if not exist "%PROJECT_ROOT%composer.phar" (
    echo ERROR: composer.phar was not found beside this batch file.
    exit /b 1
)
where php >nul 2>nul
if errorlevel 1 (
    echo ERROR: PHP was not found on PATH. Install PHP or add it to PATH.
    exit /b 1
)
where node >nul 2>nul
if errorlevel 1 (
    echo ERROR: Node.js was not found on PATH. Install Node.js or add it to PATH.
    exit /b 1
)
where npm >nul 2>nul
if errorlevel 1 (
    echo ERROR: npm was not found on PATH. Install npm or add it to PATH.
    exit /b 1
)

if not exist ".env" (
    if not exist ".env.example" (
        echo ERROR: .env.example was not found; cannot create .env.
        exit /b 1
    )
    copy /Y ".env.example" ".env" >nul
    if errorlevel 1 (
        echo ERROR: Could not create .env from .env.example.
        exit /b 1
    )
    echo Created .env from .env.example. Review its database settings before migrating.
)

echo Installing PHP dependencies from composer.lock...
php "%PROJECT_ROOT%composer.phar" install --no-interaction
if errorlevel 1 (
    echo ERROR: Composer dependency installation failed.
    exit /b 1
)

findstr /R /C:"^APP_KEY=." ".env" >nul
if errorlevel 1 (
    echo Generating Laravel application key...
    php artisan key:generate
    if errorlevel 1 (
        echo ERROR: Could not generate the application key.
        exit /b 1
    )
) else (
    echo Existing APP_KEY found; leaving it unchanged.
)

echo Installing frontend dependencies from package-lock.json...
call npm install --no-audit --no-fund
if errorlevel 1 (
    echo ERROR: npm dependency installation failed.
    exit /b 1
)

echo Building frontend assets...
call npm run build
if errorlevel 1 (
    echo ERROR: Frontend build failed.
    exit /b 1
)

echo.
echo Setup completed. No database migrations or seeders were run.
echo Review DB settings in .env, then inspect pending changes with:
echo   php artisan migrate:status
echo   php artisan migrate --pretend
echo Run php artisan migrate only after confirming the target database.
exit /b 0

:help
echo Usage:
echo   composer.bat           Install project dependencies and build frontend.
echo   composer.bat setup     Same as above.
echo   composer.bat check     Show environment information with Composer.
echo   composer.bat ^<command^> Pass a standard command to the bundled Composer PHAR.
echo.
echo Setup does not run migrations, seeders, or destructive database commands.
exit /b 0

:check
cd /d "%PROJECT_ROOT%" || exit /b 1
if not exist "%PROJECT_ROOT%composer.phar" (
    echo ERROR: composer.phar was not found beside this batch file.
    exit /b 1
)
php "%PROJECT_ROOT%composer.phar" diagnose
exit /b %ERRORLEVEL%
