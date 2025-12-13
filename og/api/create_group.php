<?php
require_once '../../config/database.php';
require_once '../../config/session.php';

header('Content-Type: application/json');

// Check if user is logged in and has at least OG privileges (all roles can create groups)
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

$groupName = trim($data['group_name'] ?? '');
$groupDescription = trim($data['group_description'] ?? '');
$memberIds = $data['member_ids'] ?? [];
$createdBy = getCurrentUserId();

// Validate inputs
if (!$groupName) {
    echo json_encode(['success' => false, 'message' => 'Group name is required']);
    exit;
}

if (strlen($groupName) > 100) {
    echo json_encode(['success' => false, 'message' => 'Group name must be 100 characters or less']);
    exit;
}

if (!is_array($memberIds) || count($memberIds) < 1) {
    echo json_encode(['success' => false, 'message' => 'At least one member is required']);
    exit;
}

// Remove duplicates and ensure creator is included
$memberIds = array_unique($memberIds);
if (!in_array($createdBy, $memberIds)) {
    $memberIds[] = $createdBy;
}

try {
    // Start transaction
    $pdo->beginTransaction();
    
    // Validate that all member IDs exist and are not kicked
    $placeholders = str_repeat('?,', count($memberIds) - 1) . '?';
    $stmt = $pdo->prepare("SELECT id FROM users WHERE id IN ($placeholders) AND status != 'Kicked'");
    $stmt->execute($memberIds);
    $validMembers = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (count($validMembers) !== count($memberIds)) {
        throw new Exception('One or more invalid members selected');
    }
    
    // Create the group
    $stmt = $pdo->prepare("INSERT INTO group_chats (group_name, group_description, created_by) VALUES (?, ?, ?)");
    $stmt->execute([$groupName, $groupDescription, $createdBy]);
    $groupId = $pdo->lastInsertId();
    
    // Add members to the group
    $stmt = $pdo->prepare("INSERT INTO group_members (group_id, user_id, role) VALUES (?, ?, ?)");
    foreach ($memberIds as $memberId) {
        $role = ($memberId == $createdBy) ? 'admin' : 'member';
        $stmt->execute([$groupId, $memberId, $role]);
    }
    
    // Commit transaction
    $pdo->commit();
    
    echo json_encode([
        'success' => true,
        'message' => 'Group created successfully',
        'group_id' => $groupId,
        'group_name' => $groupName
    ]);
    
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
} catch (PDOException $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
?>