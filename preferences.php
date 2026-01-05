<?php
// preferences.php

// Check if the user is logged in
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    // Redirect to login if not logged in
    header("Location: login.php");
    exit();
}

// Get the current theme preference from cookie or set default
$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';

// Process form submission (this logic is now handled by JavaScript)
// if ($_SERVER["REQUEST_METHOD"] == "POST") {
//     $selected_theme = $_POST['theme'];
//     setcookie('theme', $selected_theme, time() + (86400 * 30), "/");
//     header("Location: " . $_SERVER['PHP_SELF']);
//     exit();
// }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preferences - Student Grade Portal</title>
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

            // Set the radio button based on the cookie
            const lightRadio = document.getElementById('light');
            const darkRadio = document.getElementById('dark');
            if (theme === 'dark') {
                darkRadio.checked = true;
            } else {
                lightRadio.checked = true;
            }
        });

        // Function to handle theme change
        function changeTheme() {
            const selectedTheme = document.querySelector('input[name="theme"]:checked').value;

            // Set the cookie
            document.cookie = `theme=${selectedTheme}; path=/; max-age=${30 * 24 * 60 * 60}`; // 30 days in seconds

            // Apply the theme class to the body
            const body = document.body;
            if (selectedTheme === 'dark') {
                body.classList.add('dark-mode');
                body.classList.remove('light-mode');
            } else {
                body.classList.add('light-mode');
                body.classList.remove('dark-mode');
            }

            // Update classes on elements that might change based on theme
            document.querySelectorAll('.card, .header, .welcome, h1, h2, nav a').forEach(el => {
                el.classList.remove('light-mode', 'dark-mode');
                el.classList.add(selectedTheme + '-mode');
            });
        }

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
        <div class="back">
            <a href="dashboard.php">Back to Dashboard</a>
        </div>
    </header>

    <div class="main-container">
        <div class="card <?php echo ($theme === 'dark' ? 'dark-mode' : 'light-mode'); ?>">
            <h1 class="<?php echo ($theme === 'dark' ? 'dark-mode' : 'light-mode'); ?>">User Preferences</h1>

            <form method="post" action="" onsubmit="changeTheme(); return false;"> <!-- Prevent default submission -->
                <div class="form-group">
                    <label>Select Theme:</label><br>
                    <div class="radio-group">
                        <label>
                            <input type="radio" id="light" name="theme" value="light" onchange="changeTheme();"> Light Mode
                        </label>
                        <label>
                            <input type="radio" id="dark" name="theme" value="dark" onchange="changeTheme();"> Dark Mode
                        </label>
                    </div>
                </div>
                <input type="submit" value="Save Preferences (Now Immediate)">
            </form>
        </div>
    </div>
</body>
</html>