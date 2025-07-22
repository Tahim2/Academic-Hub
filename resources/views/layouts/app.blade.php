<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'UniHub') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .bg-primary { background-color: #1e293b; }
        .text-primary { color: #1e293b; }
        .bg-secondary { background-color: #f59e42; }
        .text-secondary { color: #f59e42; }
        .bg-accent { background-color: #22c55e; }
        .text-accent { color: #22c55e; }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-gray-100 dark:bg-gray-900">
    @yield('content')
</body>
</html>
