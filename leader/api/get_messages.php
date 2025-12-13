<?php
require_once '../../config/database.php';
require_once '../../config/session.php';

// Set timezone to Asia/Hong_Kong for consistent timestamps
date_default_timezone_set('Asia/Hong_Kong');

header('Content-Type: application/json');

// Check if user is logged in and has at least OG privileges (all roles can use messages)
if (!isLoggedIn() || !hasPrivilege('OG')) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$userId = getCurrentUserId();
$conversationWith = $_GET['with'] ?? null;
$groupId = $_GET['group'] ?? null;
$limit = min(50, max(1, intval($_GET['limit'] ?? 20))); // Limit between 1 and 50
$offset = max(0, intval($_GET['offset'] ?? 0));

try {
    if ($groupId) {
        // Get group conversation messages
        // First check if user is member of this group
        $stmt = $pdo->prepare("SELECT 1 FROM group_members WHERE group_id = ? AND user_id = ?");
        $stmt->execute([$groupId, $userId]);
        if (!$stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'You are not a member of this group']);
            exit;
        }
        
        $stmt = $pdo->prepare("
            SELECT 
                m.*,
                sender.name as sender_name,
                sender.profile_picture as sender_picture,
                gc.group_name,
                gc.group_icon
            FROM messages m
            JOIN users sender ON m.sender_id = sender.id
            JOIN group_chats gc ON m.group_id = gc.id
            WHERE m.group_id = ? AND m.message_type = 'group'
            ORDER BY m.sent_at DESC
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$groupId, $limit, $offset]);
        
    } else if ($conversationWith) {
        // Get specific individual conversation
        $stmt = $pdo->prepare("
            SELECT 
                m.*,
                sender.name as sender_name,
                sender.profile_picture as sender_picture,
                receiver.name as receiver_name,
                receiver.profile_picture as receiver_picture
            FROM messages m
            JOIN users sender ON m.sender_id = sender.id
            LEFT JOIN users receiver ON m.receiver_id = receiver.id
            WHERE m.message_type = 'individual' AND 
                ((m.sender_id = ? AND m.receiver_id = ?) 
               OR (m.sender_id = ? AND m.receiver_id = ?))
            ORDER BY m.sent_at DESC
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$userId, $conversationWith, $conversationWith, $userId, $limit, $offset]);
        
    } else {
        // Get all conversations (both individual and group)
        $conversations = [];
        
        // Get individual conversations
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
                END as conversation_partner_picture,
                'individual' as conversation_type
            FROM messages m
            JOIN users sender ON m.sender_id = sender.id
            LEFT JOIN users receiver ON m.receiver_id = receiver.id
            WHERE m.message_type = 'individual' AND (m.sender_id = ? OR m.receiver_id = ?)
            ORDER BY m.sent_at DESC
        ");
        $stmt->execute([$userId, $userId, $userId, $userId, $userId]);
        $individualMessages = $stmt->fetchAll();
        
        // Get group conversations
        $stmt = $pdo->prepare("
            SELECT 
                m.*,
                sender.name as sender_name,
                sender.profile_picture as sender_picture,
                gc.group_name as conversation_partner_name,
                gc.group_icon as conversation_partner_picture,
                gc.id as conversation_partner_id,
                'group' as conversation_type
            FROM messages m
            JOIN users sender ON m.sender_id = sender.id
            JOIN group_chats gc ON m.group_id = gc.id
            JOIN group_members gm ON gc.id = gm.group_id
            WHERE m.message_type = 'group' AND gm.user_id = ?
            ORDER BY m.sent_at DESC
        ");
        $stmt->execute([$userId]);
        $groupMessages = $stmt->fetchAll();
        
        // Combine and sort by sent_at
        $allMessages = array_merge($individualMessages, $groupMessages);
        usort($allMessages, function($a, $b) {
            return strtotime($b['sent_at']) - strtotime($a['sent_at']);
        });
        
        // Apply limit and offset
        $messages = array_slice($allMessages, $offset, $limit);
        
        echo json_encode([
            'success' => true,
            'messages' => $messages,
            'count' => count($messages)
        ]);
        exit;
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