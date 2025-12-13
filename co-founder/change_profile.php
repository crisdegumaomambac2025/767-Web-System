<?php
// change_profile.php - Handle profile update for co-founder
require_once '../config/database.php';
require_once '../config/session.php';

// Check if user is logged in and has Co-Founder role
requirePrivilege('Co-Founder', '../index.php');

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $profilePicture = $_FILES['profile_picture'] ?? null;

    // Validate input
    if (empty($name) || empty($username)) {
        $_SESSION['error'] = 'Name and username are required.';
        header('Location: home.php');
        exit;
    }

    try {
        $userId = getCurrentUserId();
        $updateFields = [];
        $params = [];

        // Handle profile picture upload
        if ($profilePicture && $profilePicture['error'] === UPLOAD_ERR_OK) {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            if (!in_array($profilePicture['type'], $allowedTypes)) {
                $_SESSION['error'] = 'Invalid file type. Only JPG, PNG, and GIF are allowed.';
                header('Location: home.php');
                exit;
            }

            if ($profilePicture['size'] > 2 * 1024 * 1024) { // 2MB limit
                $_SESSION['error'] = 'File size too large. Maximum 2MB allowed.';
                header('Location: home.php');
                exit;
            }

            $uploadDir = '../images/profile_picture/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $fileExt = pathinfo($profilePicture['name'], PATHINFO_EXTENSION);
            $fileName = 'profile_' . $userId . '_' . time() . '.' . $fileExt;
            $filePath = $uploadDir . $fileName;

            if (move_uploaded_file($profilePicture['tmp_name'], $filePath)) {
                $updateFields[] = 'profile_picture = :profile_picture';
                $params[':profile_picture'] = $fileName;
            } else {
                $_SESSION['error'] = 'Failed to upload profile picture.';
                header('Location: home.php');
                exit;
            }
        }

        // Update name and username
        $updateFields[] = 'name = :name';
        $updateFields[] = 'username = :username';
        $params[':name'] = $name;
        $params[':username'] = $username;
        $params[':id'] = $userId;

        $sql = "UPDATE users SET " . implode(', ', $updateFields) . " WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }

        if ($stmt->execute()) {
            // Update session if name changed
            if ($name !== $_SESSION['user_name']) {
                $_SESSION['user_name'] = $name;
            }
            $_SESSION['success'] = 'Profile updated successfully!';
        } else {
            $_SESSION['error'] = 'Failed to update profile. Please try again.';
        }

    } catch (PDOException $e) {
        error_log("Profile update error: " . $e->getMessage());
        $_SESSION['error'] = 'An error occurred. Please try again.';
    }

    header('Location: home.php');
    exit;
}

// If not POST, redirect to home
header('Location: home.php');
exit;
?>