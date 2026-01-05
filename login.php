<?php
// login.php

// Include the database connection
require_once 'db.php';

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = trim($_POST['student_id']);
    $password = $_POST['password'];

    if (!empty($student_id) && !empty($password)) {
        try {
            // Prepare an SQL statement to find the user
            $stmt = $pdo->prepare("SELECT id, name, password FROM students WHERE student_id = :student_id");
            $stmt->bindParam(':student_id', $student_id);
            $stmt->execute();

            // Fetch the user record
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                // Password is correct, start a session
                session_start();
                $_SESSION['logged_in'] = true;
                $_SESSION['student_id'] = $user['id']; // Store user ID for potential future use
                $_SESSION['name'] = $user['name'];

                // Redirect to the dashboard
                header("Location: dashboard.php");
                exit();
            } else {
                $message = "Invalid Student ID or Password.";
            }
        } catch(PDOException $e) {
            $message = "Database error: " . $e->getMessage();
        }
    } else {
        $message = "Please enter both Student ID and Password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Student Grade Portal</title>
</head>
<body>
    <h2>Student Login</h2>

    <?php if (!empty($message)): ?>
        <p style="color:red;"><?php echo $message; ?></p>
    <?php endif; ?>

    <form method="post" action="">
        <label for="student_id">Student ID:</label><br>
        <input type="text" id="student_id" name="student_id" required><br><br>

        <label for="password">Password:</label><br>
        <input type="password" id="password" name="password" required><br><br>

        <input type="submit" value="Login">
    </form>

    <p><a href="register.php">Don't have an account? Register here</a></p>
</body>
</html>