<?php
// register.php

// Include the database connection
require_once 'db.php';

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = trim($_POST['student_id']);
    $name = trim($_POST['name']);
    $password = $_POST['password'];

    // Basic validation
    if (!empty($student_id) && !empty($name) && !empty($password)) {
        try {
            // Hash the password
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);

            // Prepare an SQL statement to prevent SQL injection
            $stmt = $pdo->prepare("INSERT INTO students (student_id, name, password) VALUES (:student_id, :name, :password)");

            // Bind parameters
            $stmt->bindParam(':student_id', $student_id);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':password', $hashed_password);

            // Execute the statement
            if ($stmt->execute()) {
                // Redirect to login page after successful registration
                header("Location: login.php");
                exit(); // Important: Stop script execution after redirect
            } else {
                $message = "Registration failed. Please try again.";
            }
        } catch(PDOException $e) {
            // Handle potential duplicate student_id error
            if ($e->getCode() == 23000) { // Integrity constraint violation
                $message = "Student ID already exists. Please choose a different one.";
            } else {
                $message = "Database error: " . $e->getMessage();
            }
        }
    } else {
        $message = "Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Student Grade Portal</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h2>Student Registration</h2>

        <?php if (!empty($message)): ?>
            <p class="message"><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>

        <form method="post" action="">
            <div class="form-group">
                <label for="student_id">Student ID:</label>
                <input type="text" id="student_id" name="student_id" required>
            </div>
            <div class="form-group">
                <label for="name">Full Name:</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <input type="submit" value="Register">
        </form>

        <div class="link">
            <a href="login.php">Already have an account? Login here</a>
        </div>
    </div>
</body>
</html>