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
$messageText = trim($data['message_text'] ?? '');

// Validate inputs
if (!$receiverId || !$messageText) {
    echo json_encode(['success' => false, 'message' => 'Receiver ID and message text are required']);
    exit;
}

if ($senderId == $receiverId) {
    echo json_encode(['success' => false, 'message' => 'Cannot send message to yourself']);
    exit;
}

// Check if receiver exists
try {
    $stmt = $pdo->prepare("SELECT id FROM users WHERE id = ? AND status != 'Kicked'");
    $stmt->execute([$receiverId]);
    if (!$stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Invalid receiver']);
        exit;
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error']);
    exit;
}

// Insert message with explicit timezone
try {
    $stmt = $pdo->prepare("INSERT INTO messages (sender_id, receiver_id, message_text, sent_at) VALUES (?, ?, ?, NOW())");
    $stmt->execute([$senderId, $receiverId, $messageText]);
    
    echo json_encode([
        'success' => true, 
        'message' => 'Message sent successfully',
        'message_id' => $pdo->lastInsertId()
    ]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Failed to send message']);
}
?>