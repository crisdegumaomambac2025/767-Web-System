<?php
require_once '../../config/database.php';
require_once '../../config/session.php';

header('Content-Type: application/json');

// Check if user is logged in and has at least OG privileges (all roles can use groups)
if (!isLoggedIn() || !hasPrivilege('OG')) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$groupId = $_GET['group_id'] ?? null;
$userId = getCurrentUserId();

if (!$groupId) {
    echo json_encode(['success' => false, 'message' => 'Group ID is required']);
    exit;
}

try {
    // Check if user is member of the group
    $stmt = $pdo->prepare("SELECT 1 FROM group_members WHERE group_id = ? AND user_id = ?");
    $stmt->execute([$groupId, $userId]);
    if (!$stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'You are not a member of this group']);
        exit;
    }
    
    // Get group members
    $stmt = $pdo->prepare("
        SELECT 
            u.id,
            u.name,
            u.profile_picture,
            r.rank_name as rank,
            gm.role,
            gm.joined_at
        FROM group_members gm
        JOIN users u ON gm.user_id = u.id
        JOIN ranks r ON u.rank_id = r.id
        WHERE gm.group_id = ?
        ORDER BY 
            CASE WHEN gm.role = 'admin' THEN 0 ELSE 1 END,
            gm.joined_at ASC
    ");
    $stmt->execute([$groupId]);
    $members = $stmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'members' => $members
    ]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
?>