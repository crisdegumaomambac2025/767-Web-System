<?php
require_once '../../config/database.php';
require_once '../../config/session.php';

// Set timezone to Asia/Hong_Kong for consistent timestamps
date_default_timezone_set('Asia/Hong_Kong');

header('Content-Type: application/json');

// Check if user is logged in and has co-founder privileges
if (!isLoggedIn() || !hasPrivilege('Co-Founder')) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Invalid JSON data']);
    exit;
}

$userId = getCurrentUserId();
$messageIds = $data['message_ids'] ?? [];

if (empty($messageIds) || !is_array($messageIds)) {
    echo json_encode(['success' => false, 'message' => 'Message IDs are required']);
    exit;
}

try {
    // Mark messages as read (only messages sent to the current user)
    $placeholders = str_repeat('?,', count($messageIds) - 1) . '?';
    $stmt = $pdo->prepare("
        UPDATE messages 
        SET is_read = 1, read_at = NOW() 
        WHERE id IN ($placeholders) 
        AND receiver_id = ? 
        AND is_read = 0
    ");
    
    $params = array_merge($messageIds, [$userId]);
    $stmt->execute($params);
    
    $updatedCount = $stmt->rowCount();
    
    echo json_encode([
        'success' => true,
        'message' => "Marked $updatedCount messages as read",
        'updated_count' => $updatedCount
    ]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
?>