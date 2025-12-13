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

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$userId = getCurrentUserId();

try {
    // Get all users except the current user for messaging
    $stmt = $pdo->prepare("
        SELECT 
            u.id,
            u.name,
            u.profile_picture,
            r.rank_name as rank,
            r.rank_icon,
            u.status
        FROM users u
        JOIN ranks r ON u.rank_id = r.id
        WHERE u.id != ? AND u.status != 'Kicked'
        ORDER BY 
            CASE
                WHEN r.rank_name = 'Founder' THEN 1
                WHEN r.rank_name = 'Co-Founder' THEN 2
                WHEN r.rank_name = 'Leader' THEN 3
                WHEN r.rank_name = 'OG' THEN 4
                ELSE 5
            END ASC,
            u.name ASC
    ");
    $stmt->execute([$userId]);
    $users = $stmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'users' => $users
    ]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
?>