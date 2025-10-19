<!DOCTYPE html>
<html>
<head>
    <title>Logging out...</title>
</head>
<body>
    <h2>Logging you out...</h2>
    <form id="logoutForm" method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Click here if not automatically logged out</button>
    </form>
    
    <script>
        // Auto-submit the logout form
        document.getElementById('logoutForm').submit();
        
        // Redirect to home after a short delay
        setTimeout(function() {
            window.location.href = '/';
        }, 1000);
    </script>
</body>
</html>
