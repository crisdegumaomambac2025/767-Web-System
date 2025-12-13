<?php
// change_password.php - Handle password change for co-founder
require_once '../config/database.php';
require_once '../config/session.php';
require_once '../inc/bcrypt.php';

// Check if user is logged in and has Co-Founder role
requirePrivilege('Co-Founder', '../index.php');

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $currentPassword = trim($_POST['current_password'] ?? '');
    $newPassword = trim($_POST['new_password'] ?? '');
    $confirmPassword = trim($_POST['confirm_password'] ?? '');

    // Validate input
    if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
        $_SESSION['error'] = 'All fields are required.';
        header('Location: home.php');
        exit;
    }

    if ($newPassword !== $confirmPassword) {
        $_SESSION['error'] = 'New passwords do not match.';
        header('Location: home.php');
        exit;
    }

    if (strlen($newPassword) < 6) {
        $_SESSION['error'] = 'New password must be at least 6 characters long.';
        header('Location: home.php');
        exit;
    }

    try {
        // Get current user data
        $userId = getCurrentUserId();
        $stmt = $pdo->prepare("SELECT password FROM users WHERE id = :id");
        $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
        $stmt->execute();
        $user = $stmt->fetch();

        if (!$user) {
            $_SESSION['error'] = 'User not found.';
            header('Location: home.php');
            exit;
        }

        // Verify current password
        if (!verify_password($currentPassword, $user['password'])) {
            $_SESSION['error'] = 'Current password is incorrect.';
            header('Location: home.php');
            exit;
        }

        // Hash new password
        $hashedPassword = hash_password($newPassword);

        // Update password in database
        $stmt = $pdo->prepare("UPDATE users SET password = :password WHERE id = :id");
        $stmt->bindParam(':password', $hashedPassword, PDO::PARAM_STR);
        $stmt->bindParam(':id', $userId, PDO::PARAM_INT);

        if ($stmt->execute()) {
            $_SESSION['success'] = 'Password changed successfully!';
        } else {
            $_SESSION['error'] = 'Failed to change password. Please try again.';
        }

    } catch (PDOException $e) {
        error_log("Password change error: " . $e->getMessage());
        $_SESSION['error'] = 'An error occurred. Please try again.';
    }

    header('Location: home.php');
    exit;
}

// If not POST, redirect to home
header('Location: home.php');
exit;
?>