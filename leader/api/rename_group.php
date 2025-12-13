<?php
require_once '../../config/database.php';
require_once '../../config/session.php';

header('Content-Type: application/json');

// Check if user is logged in and has at least OG privileges (all roles can use groups)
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

$groupId = $data['group_id'] ?? null;
$newName = trim($data['new_name'] ?? '');
$userId = getCurrentUserId();

// Validate inputs
if (!$groupId || !$newName) {
    echo json_encode(['success' => false, 'message' => 'Group ID and new name are required']);
    exit;
}

if (strlen($newName) > 100) {
    echo json_encode(['success' => false, 'message' => 'Group name must be 100 characters or less']);
    exit;
}

try {
    // Check if user is admin of the group
    $stmt = $pdo->prepare("
        SELECT gm.role, gc.group_name 
        FROM group_members gm 
        JOIN group_chats gc ON gm.group_id = gc.id 
        WHERE gm.group_id = ? AND gm.user_id = ?
    ");
    $stmt->execute([$groupId, $userId]);
    $membership = $stmt->fetch();
    
    if (!$membership) {
        echo json_encode(['success' => false, 'message' => 'You are not a member of this group']);
        exit;
    }
    
    if ($membership['role'] !== 'admin') {
        echo json_encode(['success' => false, 'message' => 'Only group admins can rename the group']);
        exit;
    }
    
    // Update group name
    $stmt = $pdo->prepare("UPDATE group_chats SET group_name = ?, updated_at = NOW() WHERE id = ?");
    $stmt->execute([$newName, $groupId]);
    
    echo json_encode([
        'success' => true,
        'message' => 'Group renamed successfully',
        'old_name' => $membership['group_name'],
        'new_name' => $newName
    ]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
?>