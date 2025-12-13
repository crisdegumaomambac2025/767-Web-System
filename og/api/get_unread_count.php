<?php
require_once '../../config/database.php';
require_once '../../config/session.php';

// Set timezone to Asia/Hong_Kong for consistent timestamps
date_default_timezone_set('Asia/Hong_Kong');

header('Content-Type: application/json');

// Check if user is logged in and has at least OG privileges (all roles can check unread messages)
if (!isLoggedIn() || !hasPrivilege('OG')) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$userId = getCurrentUserId();

try {
    $totalUnread = 0;
    
    // Count unread individual messages for the current user
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as unread_count 
        FROM messages 
        WHERE receiver_id = ? AND is_read = 0 AND message_type = 'individual'
    ");
    $stmt->execute([$userId]);
    $result = $stmt->fetch();
    $totalUnread += intval($result['unread_count']);
    
    // Count unread group messages for groups the user is a member of
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as unread_count 
        FROM messages m
        JOIN group_members gm ON m.group_id = gm.group_id
        WHERE gm.user_id = ? AND m.is_read = 0 AND m.message_type = 'group' AND m.sender_id != ?
    ");
    $stmt->execute([$userId, $userId]);
    $result = $stmt->fetch();
    $totalUnread += intval($result['unread_count']);
    
    echo json_encode([
        'success' => true,
        'unread_count' => $totalUnread
    ]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
?>