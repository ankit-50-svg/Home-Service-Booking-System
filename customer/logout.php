<?php

session_start();
require_once "../includes/db.php";

// Get user data before destroying session
$userId = $_SESSION["user_id"] ?? null;
$userEmail = $_SESSION["user_email"] ?? null;

// Save logout activity
if ($userId && $userEmail) {

    $ipAddress = $_SERVER["REMOTE_ADDR"] ?? "Unknown";

    $stmt = $conn->prepare("
        INSERT INTO login_activity
        (user_id, email, ip_address, status)
        VALUES (?, ?, ?, 'Logout')
    ");

    $stmt->execute([
        $userId,
        $userEmail,
        $ipAddress
    ]);
}

// Destroy user session
session_unset();
session_destroy();

// Go to home page
header("Location: ../index.php");
exit;

?>