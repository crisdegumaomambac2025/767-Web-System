<?php
require_once '../../config/database.php';
require_once '../../config/session.php';

// Set timezone to Asia/Hong_Kong for consistent timestamps
date_default_timezone_set('Asia/Hong_Kong');

header('Content-Type: application/json');

// Check if user is logged in and has at least OG privileges (all roles can send messages)
if (!isLoggedIn() || !hasPrivilege('OG')) {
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

$senderId = getCurrentUserId();
$receiverId = $data['receiver_id'] ?? null;
$groupId = $data['group_id'] ?? null;
$messageText = trim($data['message_text'] ?? '');

// Validate inputs
if (!$messageText) {
    echo json_encode(['success' => false, 'message' => 'Message text is required']);
    exit;
}

// Must have either receiver_id OR group_id, but not both
if (($receiverId && $groupId) || (!$receiverId && !$groupId)) {
    echo json_encode(['success' => false, 'message' => 'Must specify either receiver_id OR group_id']);
    exit;
}

try {
    if ($groupId) {
        // Group message
        // Check if sender is a member of the group
        $stmt = $pdo->prepare("SELECT 1 FROM group_members WHERE group_id = ? AND user_id = ?");
        $stmt->execute([$groupId, $senderId]);
        if (!$stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'You are not a member of this group']);
            exit;
        }
        
        // Insert group message
        $stmt = $pdo->prepare("INSERT INTO messages (sender_id, group_id, message_text, message_type, sent_at) VALUES (?, ?, ?, 'group', NOW())");
        $stmt->execute([$senderId, $groupId, $messageText]);
        
    } else {
        // Individual message
        if ($senderId == $receiverId) {
            echo json_encode(['success' => false, 'message' => 'Cannot send message to yourself']);
            exit;
        }
        
        // Check if receiver exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE id = ? AND status != 'Kicked'");
        $stmt->execute([$receiverId]);
        if (!$stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Invalid receiver']);
            exit;
        }
        
        // Insert individual message
        $stmt = $pdo->prepare("INSERT INTO messages (sender_id, receiver_id, message_text, message_type, sent_at) VALUES (?, ?, ?, 'individual', NOW())");
        $stmt->execute([$senderId, $receiverId, $messageText]);
    }
    
    echo json_encode([
        'success' => true, 
        'message' => 'Message sent successfully',
        'message_id' => $pdo->lastInsertId(),
        'message_type' => $groupId ? 'group' : 'individual'
    ]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Failed to send message']);
}
?>