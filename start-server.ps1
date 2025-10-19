# Laravel Student Hub Server Startup Script
Write-Host "==========================================" -ForegroundColor Green
Write-Host "Laravel Student Hub Server Startup" -ForegroundColor Green
Write-Host "==========================================" -ForegroundColor Green
Write-Host ""

# Change to project directory
Set-Location "e:\student-hub"
Write-Host "Current directory: $(Get-Location)" -ForegroundColor Yellow
Write-Host ""

# Check PHP installation
Write-Host "Checking PHP installation..." -ForegroundColor Cyan
try {
    $phpVersion = php --version
    Write-Host $phpVersion[0] -ForegroundColor Green
} catch {
    Write-Host "ERROR: PHP is not installed or not in PATH" -ForegroundColor Red
    Write-Host "Please install PHP and add it to your system PATH" -ForegroundColor Red
    Read-Host "Press Enter to exit"
    exit 1
}
Write-Host ""

# Check Laravel installation
Write-Host "Checking Laravel installation..." -ForegroundColor Cyan
if (-not (Test-Path "artisan")) {
    Write-Host "ERROR: Laravel artisan command not found" -ForegroundColor Red
    Write-Host "Please make sure you are in the correct Laravel project directory" -ForegroundColor Red
    Read-Host "Press Enter to exit"
    exit 1
}
Write-Host "Laravel artisan found ✓" -ForegroundColor Green
Write-Host ""

# Check vendor directory
Write-Host "Checking vendor directory..." -ForegroundColor Cyan
if (-not (Test-Path "vendor")) {
    Write-Host "Installing Composer dependencies..." -ForegroundColor Yellow
    composer install
    if ($LASTEXITCODE -ne 0) {
        Write-Host "ERROR: Failed to install dependencies" -ForegroundColor Red
        Read-Host "Press Enter to exit"
        exit 1
    }
} else {
    Write-Host "Vendor directory found ✓" -ForegroundColor Green
}
Write-Host ""

# Clear Laravel caches
Write-Host "Clearing Laravel caches..." -ForegroundColor Cyan
php artisan config:clear | Out-Null
php artisan route:clear | Out-Null
php artisan view:clear | Out-Null
Write-Host "Caches cleared ✓" -ForegroundColor Green
Write-Host ""

# Start server
Write-Host "Starting Laravel development server..." -ForegroundColor Cyan
Write-Host "Server will be available at: http://127.0.0.1:8000" -ForegroundColor Yellow
Write-Host "Admin Course Assignments: http://127.0.0.1:8000/admin/course-assignments" -ForegroundColor Yellow
Write-Host "Faculty Courses: http://127.0.0.1:8000/faculty/courses" -ForegroundColor Yellow
Write-Host ""
Write-Host "Press Ctrl+C to stop the server" -ForegroundColor Magenta
Write-Host "==========================================" -ForegroundColor Green
Write-Host ""

try {
    php artisan serve --host=127.0.0.1 --port=8000
} catch {
    Write-Host "Error starting server: $_" -ForegroundColor Red
}

Write-Host ""
Write-Host "Server stopped." -ForegroundColor Yellow
Read-Host "Press Enter to exit"
