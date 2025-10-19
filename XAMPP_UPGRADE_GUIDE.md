# XAMPP 8.2.12 Upgrade Guide

## Step 1: Backup Your Current Setup
1. Export your MySQL databases (if needed):
   - Open phpMyAdmin: http://localhost/phpmyadmin
   - Select your database → Export → Go

## Step 2: Download & Install XAMPP 8.2.12
1. Download: https://sourceforge.net/projects/xampp/files/XAMPP%20Windows/8.2.12/xampp-windows-x64-8.2.12-0-VS16-installer.exe
2. During installation:
   - Choose same directory: C:\xampp (or create new folder)
   - Keep Apache, MySQL, PHP, phpMyAdmin checked

## Step 3: Update Your Project Path
1. Copy your project to XAMPP htdocs:
   ```
   xcopy "E:\student-hub" "C:\xampp\htdocs\student-hub" /E /I /Y
   ```
   
2. Or create junction (keep your project on E:\):
   ```
   mklink /J "C:\xampp\htdocs\student-hub" "E:\student-hub"
   ```

## Step 4: Test Laravel
1. Open Command Prompt in your project:
   ```
   cd E:\student-hub
   php artisan serve
   ```
   
2. Should now work! Visit: http://127.0.0.1:8000

## Step 5: Alternative - Use XAMPP's PHP directly
If you want to keep current XAMPP and just update PATH:
1. Add to Windows PATH: `C:\xampp\php` (new version)
2. Restart Command Prompt
3. Test: `php -v` (should show 8.2.12)

## What This Fixes:
- ✅ php artisan serve will work
- ✅ All Laravel commands functional  
- ✅ Modern PHP 8.2+ features available
- ✅ No more "readonly" syntax errors
- ✅ Full Laravel development environment

## Your Work is Safe!
- All your Laravel files are intact
- Controllers, views, routes, models - everything preserved
- Database schema and data can be imported to new XAMPP
- Just need PHP version upgrade to access it all
