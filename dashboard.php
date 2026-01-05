<?php
// dashboard.php

// Check if the user is logged in
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    // Redirect to login if not logged in
    header("Location: login.php");
    exit();
}

// Get the theme preference from cookie or set default
$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';

// Logout logic
if (isset($_GET['logout'])) {
    session_destroy();
    setcookie('theme', '', time() - 3600, '/'); // Expire the cookie
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Student Grade Portal</title>
    <link rel="stylesheet" href="styles.css">
    <script>
        // Apply theme based on cookie when the page loads
        document.addEventListener('DOMContentLoaded', function() {
            const theme = getCookie('theme') || 'light';
            const body = document.body;
            if (theme === 'dark') {
                body.classList.add('dark-mode');
                body.classList.remove('light-mode');
            } else {
                body.classList.add('light-mode');
                body.classList.remove('dark-mode');
            }
        });

        // Helper function to get cookie value
        function getCookie(name) {
            const value = `; ${document.cookie}`;
            const parts = value.split(`; ${name}=`);
            if (parts.length === 2) return parts.pop().split(';').shift();
        }
    </script>
</head>
<body class="<?php echo $theme; ?>-mode"> <!-- Add initial theme class -->
    <header class="header <?php echo ($theme === 'dark' ? 'dark-mode' : 'light-mode'); ?>">
        <h2 class="welcome <?php echo ($theme === 'dark' ? 'dark-mode' : 'light-mode'); ?>">Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h2>
        <div class="logout">
            <a href="?logout=true">Logout</a>
        </div>
    </header>

    <div class="main-container">
        <div class="card <?php echo ($theme === 'dark' ? 'dark-mode' : 'light-mode'); ?>">
            <h1 class="<?php echo ($theme === 'dark' ? 'dark-mode' : 'light-mode'); ?>">Student Dashboard</h1>
            <p>This is your personalized dashboard.</p>
        </div>

        <div class="card <?php echo ($theme === 'dark' ? 'dark-mode' : 'light-mode'); ?>">
            <nav>
                <ul>
                    <li><a href="dashboard.php" class="<?php echo ($theme === 'dark' ? 'dark-mode' : 'light-mode'); ?>">Home</a></li>
                    <li><a href="preferences.php" class="<?php echo ($theme === 'dark' ? 'dark-mode' : 'light-mode'); ?>">Preferences</a></li>
                </ul>
            </nav>
        </div>
    </div>
</body>
</html>