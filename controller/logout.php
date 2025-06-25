<?php
session_start();

// Clear all session variables
$_SESSION = [];

// Remove session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params['path'], $params['domain'],
        $params['secure'], $params['httponly']
    );
}

// Destroy the session
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Logging Out...</title>
    <script>
        // Clear browser localStorage
        localStorage.clear();

        // Redirect to login page after clearing
        window.location.href = '../view/HTML/login.html';  // Adjust path if needed
    </script>
</head>
<body>
    <p>Logging you out...</p>
</body>
</html>
