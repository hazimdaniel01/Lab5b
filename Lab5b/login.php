<?php
session_start();
require 'Lab5b.php';

$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric = trim($_POST['matric']);
    $password = $_POST['password'];

    // 1. Fetch user data
    $stmt = $pdo->prepare("SELECT matric, password, role FROM users WHERE matric = ?");
    $stmt->execute([$matric]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // 2. Authentication successful
        $_SESSION['logged_in'] = true;
        $_SESSION['matric'] = $user['matric'];
        $_SESSION['role'] = $user['role'];
        header("Location: display_users.php");
        exit();
    } else {
        // 3. Authentication failed
        $error_message = "Invalid username or password, try <a href='login.php'>login</a> again."; // [cite: 187, 188]
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>User Login</title>
</head>
<body>
    <h2>Login</h2>
    <form method="post" action="login.php">
        <label for="matric">Matric:</label>
        <input type="text" id="matric" name="matric" required><br><br>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br><br>

        <input type="submit" value="Login"><br><br>
    </form>

    <?php if ($error_message): ?>
        <p style="color: red; font-weight: bold;"><?php echo $error_message; ?></p>
    <?php endif; ?>
    
    <p><a href="register.php">Register here if you have not.</a></p>
</body>
</html>