# Server Startup Instructions

## The page is showing "127.0.0.1 refused to connect" because the development server is not running.

## To start the Laravel development server:

### Option 1: Using Laravel Artisan (Recommended)
1. Open Command Prompt or PowerShell
2. Navigate to the project directory:
   ```
   cd e:\student-hub
   ```
3. Start the Laravel development server:
   ```
   php artisan serve
   ```
   OR specify host and port explicitly:
   ```
   php artisan serve --host=127.0.0.1 --port=8000
   ```

### Option 2: Using PHP Built-in Server
1. Open Command Prompt or PowerShell
2. Navigate to the project directory:
   ```
   cd e:\student-hub
   ```
3. Start the PHP built-in server:
   ```
   php -S 127.0.0.1:8000 -t public
   ```

### Option 3: Run the batch file
1. Double-click on `start-server.bat` in the project root directory

## Expected Output
You should see something like:
```
Starting Laravel development server: http://127.0.0.1:8000
[Sun Aug  4 19:37:20 2025] PHP 8.2.12 Development Server (http://127.0.0.1:8000) started
```

## After Starting the Server
1. Go to http://127.0.0.1:8000/admin/course-assignments in your browser
2. The admin course assignments page should load properly
3. You can then test creating new faculty assignments

## Troubleshooting
- Make sure PHP is installed and in your PATH
- Ensure port 8000 is not being used by another application
- Check that all Laravel dependencies are installed by running `composer install`
- Verify the .env file exists and has correct configuration

## Alternative Ports
If port 8000 is in use, try:
- `php artisan serve --port=3000` (then use http://127.0.0.1:3000)
- `php artisan serve --port=8080` (then use http://127.0.0.1:8080)
