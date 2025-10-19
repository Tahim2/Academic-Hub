# Troubleshooting Instructions for Course Assignment Page

## Current Issue: Server Connection Problem

The page shows "127.0.0.1 refused to connect" which indicates the Laravel development server is not running.

## Steps to Resolve:

### Step 1: Start the Server
1. **Open Command Prompt or PowerShell as Administrator**
2. **Navigate to project directory:**
   ```
   cd e:\student-hub
   ```
3. **Run one of these startup methods:**

   **Method A - Use the batch file:**
   ```
   start-server.bat
   ```

   **Method B - Use PowerShell script:**
   ```
   powershell -ExecutionPolicy Bypass -File start-server.ps1
   ```

   **Method C - Manual Laravel command:**
   ```
   php artisan serve --host=127.0.0.1 --port=8000
   ```

   **Method D - PHP built-in server:**
   ```
   php -S 127.0.0.1:8000 -t public
   ```

### Step 2: Verify Server is Running
You should see output like:
```
Laravel development server started: http://127.0.0.1:8000
[Sun Aug  4 19:37:20 2025] PHP 8.2.12 Development Server (http://127.0.0.1:8000) started
```

### Step 3: Test Basic Connectivity
1. Go to: http://127.0.0.1:8000
2. You should see the Laravel welcome page or login page

### Step 4: Access Admin Course Assignments
1. Go to: http://127.0.0.1:8000/admin/course-assignments
2. If prompted to login, use admin credentials

## Common Issues and Solutions:

### Issue 1: PHP Not Found
**Error:** `'php' is not recognized as an internal or external command`
**Solution:** Install PHP or add it to your system PATH

### Issue 2: Port Already in Use
**Error:** `Address already in use` or `Port 8000 is already in use`
**Solution:** 
- Try different port: `php artisan serve --port=3000`
- Or kill existing process using the port

### Issue 3: Permission Denied
**Error:** Permission denied when starting server
**Solution:** Run Command Prompt as Administrator

### Issue 4: Missing Dependencies
**Error:** Various composer/vendor errors
**Solution:** Run `composer install` in the project directory

### Issue 5: Laravel Cache Issues
**Solution:** Clear caches:
```
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

## Alternative Testing URLs:
- Main app: http://127.0.0.1:8000
- Admin Dashboard: http://127.0.0.1:8000/admin/dashboard  
- Course Assignments: http://127.0.0.1:8000/admin/course-assignments
- Faculty Courses: http://127.0.0.1:8000/faculty/courses

## If Server Starts Successfully:
1. The CSRF token fix we implemented should resolve the assignment creation issue
2. You should be able to create new faculty course assignments
3. Assignments should appear in the faculty courses page with the consistent design we implemented

## Need Further Help:
If the server still won't start, check:
1. Windows Firewall settings
2. Antivirus software blocking the connection
3. Run Windows updates and restart
4. Try using a different port (3000, 8080, etc.)

The key is getting the Laravel development server running first - once that's working, the course assignment functionality should work properly with our CSRF fixes.
