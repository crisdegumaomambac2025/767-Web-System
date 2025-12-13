<?php
require_once '../../config/database.php';
require_once '../../config/session.php';

header('Content-Type: application/json');

// Check if user is logged in and has at least OG privileges (all roles can use groups)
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
    // Get all groups where user is a member
    $stmt = $pdo->prepare("
        SELECT 
            gc.id,
            gc.group_name,
            gc.group_description,
            gc.group_icon,
            gc.created_by,
            gc.created_at,
            gm.role,
            creator.name as creator_name,
            (SELECT COUNT(*) FROM group_members WHERE group_id = gc.id) as member_count
        FROM group_chats gc
        JOIN group_members gm ON gc.id = gm.group_id
        LEFT JOIN users creator ON gc.created_by = creator.id
        WHERE gm.user_id = ?
        ORDER BY gc.updated_at DESC
    ");
    $stmt->execute([$userId]);
    $groups = $stmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'groups' => $groups
    ]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
?>