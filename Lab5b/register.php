<?php
require 'Lab5b.php';

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric = trim($_POST['matric']);
    $name = trim($_POST['name']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Basic validation
    if (empty($matric) || empty($name) || empty($password) || empty($role)) {
        $message = "All fields are required!";
    } else {
        // Hash the password for security
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        try {
            // Prepare the SQL statement to prevent SQL injection
            $stmt = $pdo->prepare("INSERT INTO users (matric, name, password, role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$matric, $name, $hashed_password, $role]);
            $message = "Registration successful! You can now log in.";
        } catch (\PDOException $e) {
            if ($e->getCode() == '23000') {
                $message = "Error: Matric number already exists.";
            } else {
                $message = "Database Error: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>User Registration</title>
</head>
<body>
    <h2>User Registration</h2>
    <form method="post" action="register.php">
        <label for="matric">Matric:</label>
        <input type="text" id="matric" name="matric" required><br><br>

        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required><br><br>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br><br>

        <label for="role">Role:</label>
        <select id="role" name="role" required>
            <option value="">Please select</option>
            <option value="student">student</option>
            <option value="lecturer">lecturer</option>
        </select><br><br>

        <input type="submit" value="Submit">
    </form>

    <?php if ($message): ?>
        <p style="color: green;"><?php echo $message; ?></p>
    <?php endif; ?>
    
    <p>Already registered? <a href="login.php">Login here.</a></p>
</body>
</html>