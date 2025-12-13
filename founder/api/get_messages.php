<?php
require_once '../../config/database.php';
require_once '../../config/session.php';

// Set timezone to Asia/Hong_Kong for consistent timestamps
date_default_timezone_set('Asia/Hong_Kong');

header('Content-Type: application/json');

// Check if user is logged in and has founder privileges
if (!isLoggedIn() || !hasPrivilege('Founder')) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$userId = getCurrentUserId();
$conversationWith = $_GET['with'] ?? null;
$limit = min(50, max(1, intval($_GET['limit'] ?? 20))); // Limit between 1 and 50
$offset = max(0, intval($_GET['offset'] ?? 0));

try {
    if ($conversationWith) {
        // Get specific conversation
        $stmt = $pdo->prepare("
            SELECT 
                m.*,
                sender.name as sender_name,
                sender.profile_picture as sender_picture,
                receiver.name as receiver_name,
                receiver.profile_picture as receiver_picture
            FROM messages m
            JOIN users sender ON m.sender_id = sender.id
            JOIN users receiver ON m.receiver_id = receiver.id
            WHERE (m.sender_id = ? AND m.receiver_id = ?) 
               OR (m.sender_id = ? AND m.receiver_id = ?)
            ORDER BY m.sent_at DESC
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$userId, $conversationWith, $conversationWith, $userId, $limit, $offset]);
    } else {
        // Get all conversations (latest message from each conversation)
        $stmt = $pdo->prepare("
            SELECT DISTINCT
                m.*,
                sender.name as sender_name,
                sender.profile_picture as sender_picture,
                receiver.name as receiver_name,
                receiver.profile_picture as receiver_picture,
                CASE 
                    WHEN m.sender_id = ? THEN m.receiver_id 
                    ELSE m.sender_id 
                END as conversation_partner_id,
                CASE 
                    WHEN m.sender_id = ? THEN receiver.name 
                    ELSE sender.name 
                END as conversation_partner_name,
                CASE 
                    WHEN m.sender_id = ? THEN receiver.profile_picture 
                    ELSE sender.profile_picture 
                END as conversation_partner_picture
            FROM messages m
            JOIN users sender ON m.sender_id = sender.id
            JOIN users receiver ON m.receiver_id = receiver.id
            WHERE m.sender_id = ? OR m.receiver_id = ?
            ORDER BY m.sent_at DESC
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$userId, $userId, $userId, $userId, $userId, $limit, $offset]);
    }
    
    $messages = $stmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'messages' => $messages,
        'count' => count($messages)
    ]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
?>