<?php
session_start();
// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

require 'Lab5b.php';

$message = '';
$user = null;
$matric = $_GET['matric'] ?? null;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['matric_hidden'])) {
    // Handle form submission (UPDATE)
    $matric_update = $_POST['matric_hidden'];
    $name = trim($_POST['name']);
    $role = $_POST['role'];

    try {
        $stmt = $pdo->prepare("UPDATE users SET name = ?, role = ? WHERE matric = ?");
        $stmt->execute([$name, $role, $matric_update]);
        $message = "User updated successfully!";
        // Redirect to list page after update
        header("Location: display_users.php?message=" . urlencode($message));
        exit();
    } catch (\PDOException $e) {
        $message = "Database Error: " . $e->getMessage();
    }

} elseif ($matric) {
    // Fetch current user details (READ for update form)
    $stmt = $pdo->prepare("SELECT matric, name, role FROM users WHERE matric = ?");
    $stmt->execute([$matric]);
    $user = $stmt->fetch();

    if (!$user) {
        $message = "User not found.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Update User</title>
</head>
<body>
    <h2>Update User</h2>
    <?php if ($message): ?>
        <p style="color: red;"><?php echo $message; ?></p>
    <?php endif; ?>

    <?php if ($user): ?>
    <form method="post" action="update_user.php">
        <input type="hidden" name="matric_hidden" value="<?php echo htmlspecialchars($user['matric']); ?>">

        <label for="matric">Matric:</label>
        <input type="text" id="matric" value="<?php echo htmlspecialchars($user['matric']); ?>" disabled><br><br>

        <label for="name">Name:</label>
        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required><br><br>

        <label for="role">Access Level:</label>
        <select id="role" name="role" required>
            <option value="student" <?php echo ($user['role'] == 'student' ? 'selected' : ''); ?>>student</option>
            <option value="lecturer" <?php echo ($user['role'] == 'lecturer' ? 'selected' : ''); ?>>lecturer</option>
        </select><br><br>

        <input type="submit" value="Update">
        <a href="display_users.php">Cancel</a>
    </form>
    <?php endif; ?>

</body>
</html>