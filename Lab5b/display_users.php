<?php
session_start();
// Check if user is logged in (Question 8 requirement)
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

require 'Lab5b.php';

$users = [];
try {
    $stmt = $pdo->query("SELECT matric, name, role FROM users");
    $users = $stmt->fetchAll();
} catch (\PDOException $e) {
    // Handle error
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>User Management (CRUD)</title>
    <style>
        table { border-collapse: collapse; width: 60%; margin-top: 20px; }
        th, td { border: 2px solid black; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>User List (Access Level: <?php echo $_SESSION['role']; ?>)</h2>
    <p><a href="logout.php">Logout</a></p>

    <table>
        <thead>
            <tr>
                <th>Matric</th>
                <th>Name</th>
                <th>Level</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
            <tr>
                <td><?php echo htmlspecialchars($user['matric']); ?></td>
                <td><?php echo htmlspecialchars($user['name']); ?></td>
                <td><?php echo htmlspecialchars($user['role']); ?></td>
                <td>
                    <a href="update_user.php?matric=<?php echo urlencode($user['matric']); ?>">Update</a> | 
                    <a href="delete_user.php?matric=<?php echo urlencode($user['matric']); ?>" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>