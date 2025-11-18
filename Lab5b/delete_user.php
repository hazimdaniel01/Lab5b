<?php
session_start();
// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

require 'Lab5b.php';

if (isset($_GET['matric'])) {
    $matric = $_GET['matric'];

    try {
        // Prepare the SQL statement for deletion
        $stmt = $pdo->prepare("DELETE FROM users WHERE matric = ?");
        $stmt->execute([$matric]);
        $message = "User with matric $matric deleted successfully.";
    } catch (\PDOException $e) {
        $message = "Database Error: Failed to delete user: " . $e->getMessage();
    }
} else {
    $message = "Error: No matric number provided.";
}

// Redirect back to the display page
header("Location: display_users.php?message=" . urlencode($message));
exit();
?>