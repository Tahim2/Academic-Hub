@echo off
echo ==========================================
echo Laravel Student Hub Server Startup
echo ==========================================
echo.

cd /d "e:\student-hub"

echo Current directory: %CD%
echo.

echo Checking PHP installation...
php --version
if %errorlevel% neq 0 (
    echo ERROR: PHP is not installed or not in PATH
    echo Please install PHP and add it to your system PATH
    pause
    exit /b 1
)
echo.

echo Checking Laravel installation...
if not exist "artisan" (
    echo ERROR: Laravel artisan command not found
    echo Please make sure you are in the correct Laravel project directory
    pause
    exit /b 1
)
echo.

echo Checking vendor directory...
if not exist "vendor" (
    echo Installing Composer dependencies...
    composer install
    if %errorlevel% neq 0 (
        echo ERROR: Failed to install dependencies
        pause
        exit /b 1
    )
)
echo.

echo Clearing Laravel caches...
php artisan config:clear
php artisan route:clear
php artisan view:clear
echo.

echo Starting Laravel development server...
echo Server will be available at: http://127.0.0.1:8000
echo Admin Course Assignments: http://127.0.0.1:8000/admin/course-assignments
echo Faculty Courses: http://127.0.0.1:8000/faculty/courses
echo.
echo Press Ctrl+C to stop the server
echo ==========================================
echo.

php artisan serve --host=127.0.0.1 --port=8000

echo.
echo Server stopped.
pause
