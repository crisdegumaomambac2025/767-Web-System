<?php
include '../config/session.php';

// Require login and Co-Founder role for this page
requirePrivilege('Co-Founder', '../index.php');

$page_title = 'Warnings';
include_once '../config/database.php';

// Get all warnings data
$warningsData = getAllWarnings($pdo);

// Group warnings by user
$groupedWarnings = [];
foreach ($warningsData as $warning) {
    $userId = $warning['user_id'];
    if (!isset($groupedWarnings[$userId])) {
        $groupedWarnings[$userId] = [
            'user_id' => $userId,
            'user_name' => $warning['user_name'],
            'user_rank' => $warning['user_rank'],
            'warnings' => [],
            'issuers' => [],
            'total_warnings' => 0,
            'max_severity' => 0,
            'last_warning_date' => null
        ];
    }
    
    $groupedWarnings[$userId]['warnings'][] = $warning;
    $groupedWarnings[$userId]['total_warnings']++;
    
    // Track unique issuers
    if ($warning['issuer_name'] && !in_array($warning['issuer_name'], $groupedWarnings[$userId]['issuers'])) {
        $groupedWarnings[$userId]['issuers'][] = $warning['issuer_name'];
    }
    
    // Track highest severity
    if ((int)$warning['severity'] > $groupedWarnings[$userId]['max_severity']) {
        $groupedWarnings[$userId]['max_severity'] = (int)$warning['severity'];
    }
    
    // Track last warning date
    $warningDate = strtotime($warning['created_at']);
    if ($groupedWarnings[$userId]['last_warning_date'] === null || $warningDate > strtotime($groupedWarnings[$userId]['last_warning_date'])) {
        $groupedWarnings[$userId]['last_warning_date'] = $warning['created_at'];
    }
}

$totalWarnings = count($groupedWarnings);

// Count warnings by severity (keep existing logic)
$severityCounts = [
    '1' => 0,
    '2' => 0,
    '3' => 0,
    '4' => 0,
    '5' => 0
];

foreach ($groupedWarnings as $userWarnings) {
    $severityCounts[$userWarnings['max_severity']]++;
}

// Handle AJAX request for adding new warning
if (isset($_POST['action']) && $_POST['action'] === 'add_warning') {
    header('Content-Type: application/json');
    
    $response = ['success' => false, 'message' => ''];
    
    try {
        $userId = $_POST['user_id'] ?? '';
        $reason = trim($_POST['reason'] ?? '');
        
        // Validation
        if (empty($userId) || !is_numeric($userId)) {
            $response['message'] = 'Please select a valid user.';
        } elseif (empty($reason)) {
            $response['message'] = 'Please provide a reason for the warning.';
        } else {
            // Calculate severity based on existing warnings count for the user
            $sql = "SELECT COUNT(*) as count FROM warnings WHERE user_id = :user_id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetch();
            $existingCount = $result['count'];
            $severity = min($existingCount + 1, 5);
            
            // Get the current user ID (issuer)
            $issuedBy = $_SESSION['user_id'] ?? null;
            
            // Add the warning
            if (addWarning($pdo, $userId, $issuedBy, $reason, $severity)) {
                // Check if user should be kicked (severity level 5)
                if ($severity == '5') {
                    updateUserStatus($pdo, $userId, 'Kicked');
                }
                $response['success'] = true;
                $response['message'] = 'Warning added successfully.';
            } else {
                $response['message'] = 'Failed to add warning. Please try again.';
            }
        }
    } catch (Exception $e) {
        $response['message'] = 'An error occurred: ' . $e->getMessage();
    }
    
    echo json_encode($response);
    exit;
}

// Handle AJAX request for updating existing warning
if (isset($_POST['action']) && $_POST['action'] === 'update_warning') {
    header('Content-Type: application/json');
    
    $response = ['success' => false, 'message' => ''];
    
    try {
        $warningId = $_POST['warning_id'] ?? '';
        $userId = $_POST['user_id'] ?? '';
        $reason = trim($_POST['reason'] ?? '');
        $severity = $_POST['severity'] ?? '1';
        
        // Validation
        if (empty($warningId) || !is_numeric($warningId)) {
            $response['message'] = 'Invalid warning ID.';
        } elseif (empty($userId) || !is_numeric($userId)) {
            $response['message'] = 'Please select a valid user.';
        } elseif (empty($reason)) {
            $response['message'] = 'Please provide a reason for the warning.';
        } else {
            // Update the warning (severity is preserved from hidden field)
            if (updateWarning($pdo, $warningId, $userId, $reason, $severity)) {
                // Check if user should be kicked (highest severity level 5)
                $highestSeverity = getHighestSeverityForUser($pdo, $userId);
                if ($highestSeverity == 5) {
                    updateUserStatus($pdo, $userId, 'Kicked');
                }
                $response['success'] = true;
                $response['message'] = 'Warning updated successfully.';
            } else {
                $response['message'] = 'Failed to update warning. Please try again.';
            }
        }
    } catch (Exception $e) {
        $response['message'] = 'An error occurred: ' . $e->getMessage();
    }
    
    echo json_encode($response);
    exit;
}

// Handle AJAX request for getting a specific warning
if (isset($_POST['action']) && $_POST['action'] === 'get_warning') {
    header('Content-Type: application/json');
    
    $response = ['success' => false, 'message' => '', 'warning' => null];
    
    try {
        $warningId = $_POST['warning_id'] ?? '';
        
        if (empty($warningId) || !is_numeric($warningId)) {
            $response['message'] = 'Invalid warning ID.';
        } else {
            $warning = getWarningById($pdo, $warningId);
            if ($warning) {
                $response['success'] = true;
                $response['warning'] = $warning;
            } else {
                $response['message'] = 'Warning not found.';
            }
        }
    } catch (Exception $e) {
        error_log("Error getting warning: " . $e->getMessage());
        $response['message'] = 'An error occurred while fetching the warning.';
    }
    
    echo json_encode($response);
    exit;
}

// Handle AJAX request for getting user warnings
if (isset($_POST['action']) && $_POST['action'] === 'get_user_warnings') {
    header('Content-Type: application/json');
    
    $response = ['success' => false, 'message' => '', 'warnings' => []];
    
    try {
        $userId = $_POST['user_id'] ?? '';
        
        if (empty($userId) || !is_numeric($userId)) {
            $response['message'] = 'Invalid user ID.';
        } else {
            // Get all warnings for the specific user
            $sql = "SELECT 
                    w.id,
                    w.reason,
                    w.severity,
                    w.created_at,
                    w.updated_at,
                    issuer.name as issuer_name,
                    issuer_r.rank_name as issuer_rank
                FROM warnings w
                LEFT JOIN users issuer ON w.issued_by = issuer.id
                LEFT JOIN ranks issuer_r ON issuer.rank_id = issuer_r.id
                WHERE w.user_id = :user_id
                ORDER BY w.created_at DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
            $stmt->execute();
            $warnings = $stmt->fetchAll();
            
            $response['success'] = true;
            $response['warnings'] = $warnings;
        }
    } catch (Exception $e) {
        error_log("Error getting user warnings: " . $e->getMessage());
        $response['message'] = 'An error occurred while fetching user warnings.';
    }
    
    echo json_encode($response);
    exit;
}

// Handle AJAX request for deleting warning
if (isset($_POST['action']) && $_POST['action'] === 'delete_warning') {
    header('Content-Type: application/json');
    
    $response = ['success' => false, 'message' => ''];
    
    try {
        $warningId = $_POST['warning_id'] ?? '';
        
        // Validation
        if (empty($warningId) || !is_numeric($warningId)) {
            $response['message'] = 'Invalid warning ID.';
        } else {
            // Delete the warning
            if (deleteWarning($pdo, $warningId)) {
                $response['success'] = true;
                $response['message'] = 'Warning deleted successfully.';
            } else {
                $response['message'] = 'Failed to delete warning. Please try again.';
            }
        }
    } catch (Exception $e) {
        $response['message'] = 'An error occurred: ' . $e->getMessage();
    }
    
    echo json_encode($response);
    exit;
}

// Handle AJAX request for getting warning data for editing
if (isset($_GET['action']) && $_GET['action'] === 'get_warning') {
    header('Content-Type: application/json');
    
    $response = ['success' => false, 'data' => null, 'message' => ''];
    
    try {
        $warningId = $_GET['warning_id'] ?? '';
        
        if (empty($warningId) || !is_numeric($warningId)) {
            $response['message'] = 'Invalid warning ID.';
        } else {
            $warning = getWarningById($pdo, $warningId);
            if ($warning) {
                $response['success'] = true;
                $response['warning'] = $warning;
            } else {
                $response['message'] = 'Warning not found.';
            }
        }
    } catch (Exception $e) {
        $response['message'] = 'An error occurred: ' . $e->getMessage();
    }
    
    echo json_encode($response);
    exit;
}

// Handle AJAX request for getting user warnings for details modal
if (isset($_GET['action']) && $_GET['action'] === 'get_user_warnings') {
    header('Content-Type: application/json');
    
    $response = ['success' => false, 'data' => null, 'message' => ''];
    
    try {
        $userId = $_GET['user_id'] ?? '';
        
        if (empty($userId) || !is_numeric($userId)) {
            $response['message'] = 'Invalid user ID.';
        } else {
            // Get user information
            $userSql = "SELECT u.id, u.name, r.rank_name as rank 
                       FROM users u 
                       INNER JOIN ranks r ON u.rank_id = r.id 
                       WHERE u.id = :user_id";
            $userStmt = $pdo->prepare($userSql);
            $userStmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
            $userStmt->execute();
            $user = $userStmt->fetch();
            
            if (!$user) {
                $response['message'] = 'User not found.';
            } else {
                // Get all warnings for the user
                $warningSql = "SELECT 
                              w.id,
                              w.reason,
                              w.severity,
                              w.created_at,
                              w.updated_at,
                              issuer.name as issuer_name,
                              issuer_r.rank_name as issuer_rank
                          FROM warnings w
                          LEFT JOIN users issuer ON w.issued_by = issuer.id
                          LEFT JOIN ranks issuer_r ON issuer.rank_id = issuer_r.id
                          WHERE w.user_id = :user_id
                          ORDER BY w.created_at DESC";
                $warningStmt = $pdo->prepare($warningSql);
                $warningStmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
                $warningStmt->execute();
                $warnings = $warningStmt->fetchAll();
                
                $response['success'] = true;
                $response['data'] = [
                    'user' => $user,
                    'warnings' => $warnings
                ];
            }
        }
    } catch (Exception $e) {
        $response['message'] = 'An error occurred: ' . $e->getMessage();
    }
    
    echo json_encode($response);
    exit;
}

// Get users for the dropdown
$usersForWarning = getUsersForWarning($pdo, $_SESSION['user_id'] ?? null);

// Filter out users with rank "Founder" or "Co-Founder"
$usersForWarning = array_filter($usersForWarning, function($user) {
    return !in_array($user['rank'], ['Founder', 'Co-Founder']);
});
?>

<?php include 'inc/navbar.php'; ?>

<style>
    /* Warnings List Specific Styles */
    .main-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px;
    }

    .page-header {
        text-align: center;
        margin-bottom: 50px;
        position: relative;
    }

    .page-title {
        font-size: 48px;
        font-weight: 700;
        color: #ffffff;
        text-transform: uppercase;
        letter-spacing: 3px;
        margin-bottom: 15px;
        text-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
        position: relative;
    }

    .page-title::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 100px;
        height: 3px;
        background: linear-gradient(90deg, #ff6b6b, #ff4757);
        border-radius: 2px;
    }

    .page-subtitle {
        font-size: 18px;
        color: #cccccc;
        font-weight: 400;
        margin-top: 20px;
        letter-spacing: 1px;
    }

    .search-container {
        display: flex;
        justify-content: center;
        margin-bottom: 30px;
    }

    .search-wrapper {
        position: relative;
        width: 100%;
        max-width: 400px;
    }

    .search-icon {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #888888;
        font-size: 16px;
        pointer-events: none;
        z-index: 1;
    }

    .search-input {
        width: 100%;
        padding: 12px 20px 12px 45px;
        background: linear-gradient(135deg, #2a2a2a 0%, #1f1f1f 100%);
        border: 1px solid #404040;
        border-radius: 8px;
        color: #ffffff;
        font-size: 16px;
        outline: none;
        transition: all 0.3s ease;
    }

    .search-input:focus {
        border-color: #ff6b6b;
        box-shadow: 0 0 10px rgba(255, 107, 107, 0.3);
    }

    .search-input::placeholder {
        color: #888888;
    }

    .stats-bar {
        display: flex;
        justify-content: center;
        gap: 40px;
        margin-bottom: 40px;
        flex-wrap: wrap;
    }

    .stat-card {
        background: linear-gradient(135deg, #2a2a2a 0%, #1f1f1f 100%);
        border: 1px solid #404040;
        border-radius: 4px;
        padding: 20px;
        text-align: center;
        min-width: 120px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
    }

    .stat-number {
        font-size: 32px;
        font-weight: 700;
        color: #ff6b6b;
        margin-bottom: 5px;
    }

    .stat-label {
        font-size: 14px;
        color: #cccccc;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 500;
    }

    .warnings-table-responsive {
        background: linear-gradient(135deg, #2a2a2a 0%, #1f1f1f 100%);
        border: 1px solid #404040;
        border-radius: 4px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        margin-bottom: 20px;
    }

    .warnings-table {
        width: 100%;
        border-collapse: collapse;
        color: #ffffff;
    }

    .warnings-table thead {
        background: linear-gradient(135deg, #333333 0%, #262626 100%);
    }

    .warnings-table th {
        padding: 15px 12px;
        text-align: left;
        font-weight: 600;
        font-size: 14px;
        color: #cccccc;
        text-transform: uppercase;
        letter-spacing: 1px;
        border-bottom: 2px solid #404040;
    }

    .warnings-table tbody tr {
        border-bottom: 1px solid #333333;
        transition: background-color 0.3s ease;
    }

    .warnings-table tbody tr:hover {
        background-color: rgba(255, 107, 107, 0.05);
    }

    .warnings-table tbody tr:last-child {
        border-bottom: none;
    }

    .warnings-table td {
        padding: 15px 12px;
        vertical-align: middle;
    }

    /* Column widths */
    .user-col { min-width: 200px; }
    .warnings-col { width: 120px; text-align: center; }
    .severity-col { width: 140px; text-align: center; }
    .issuers-col { min-width: 180px; }
    .actions-col { width: 100px; text-align: center; }

    /* Severity badges */
    .severity-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .severity-1 {
        background: #10b981;
        color: #fff;
    }

    .severity-2 {
        background: #84cc16;
        color: #000;
    }

    .severity-3 {
        background: #eab308;
        color: #000;
    }

    .severity-4 {
        background: #f97316;
        color: #fff;
    }

    .severity-5 {
        background: #ef4444;
        color: #fff;
    }

    /* New severity level badges */
    .severity-level-1 {
        background: #10b981;
        color: #fff;
    }

    .severity-level-2 {
        background: #84cc16;
        color: #000;
    }

    .severity-level-3 {
        background: #eab308;
        color: #000;
    }

    .severity-level-4 {
        background: #f97316;
        color: #fff;
    }

    .severity-level-5 {
        background: #ef4444;
        color: #fff;
    }

    /* Warning count styling */
    .warning-count-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 2px;
    }

    .warning-count {
        font-size: 24px;
        font-weight: 700;
        color: #ff6b6b;
    }

    .warning-label {
        font-size: 11px;
        color: #888888;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Issuers list styling */
    .issuers-list {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
    }

    .issuer-tag {
        background: rgba(255, 107, 107, 0.1);
        border: 1px solid rgba(255, 107, 107, 0.3);
        color: #ff6b6b;
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 500;
    }

    /* Rank color classes */
    .rank-founder {
        color: #ffd700 !important;
    }

    .rank-cofounder {
        color: #ff6b6b !important;
    }

    .rank-leader {
        color: #3b82f6 !important;
    }

    .rank-og {
        color: #10b981 !important;
    }

    .rank-default {
        color: #888888 !important;
    }

    /* Action buttons */
    .action-buttons {
        display: flex;
        gap: 8px;
        justify-content: center;
        align-items: center;
    }

    .action-btn {
        width: 36px;
        height: 36px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        transition: all 0.3s ease;
        color: white;
    }

    .edit-btn {
        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        border: 1px solid #3b82f6;
    }

    .edit-btn:hover {
        background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
        box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
        transform: translateY(-2px);
    }

    .delete-btn {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        border: 1px solid #ef4444;
    }

    .delete-btn:hover {
        background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
        box-shadow: 0 4px 15px rgba(239, 68, 68, 0.4);
        transform: translateY(-2px);
    }

    .view-btn {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border: 1px solid #10b981;
    }

    .view-btn:hover {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
        transform: translateY(-2px);
    }

    .action-btn:active {
        transform: translateY(0);
    }

    /* User info */
    .user-info {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .user-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #404040;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        color: #fff;
        font-weight: 600;
    }

    .user-details {
        display: flex;
        flex-direction: column;
    }

    .user-name {
        font-size: 14px;
        font-weight: 600;
        color: #ffffff;
    }

    .user-rank {
        font-size: 12px;
        color: #888888;
    }

    /* Reason text */
    .warning-reason {
        font-size: 14px;
        color: #cccccc;
        line-height: 1.4;
    }

    /* Date */
    .warning-date {
        font-size: 12px;
        color: #888888;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #666666;
    }

    .empty-icon {
        font-size: 64px;
        margin-bottom: 20px;
        opacity: 0.5;
    }

    .empty-title {
        font-size: 24px;
        margin-bottom: 10px;
        color: #888888;
    }

    .empty-message {
        font-size: 16px;
        color: #666666;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .main-container {
            padding: 20px 15px;
        }

        .page-title {
            font-size: 32px;
            letter-spacing: 2px;
        }

        .stats-bar {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .stat-card {
            min-width: 100px;
            padding: 15px;
        }

        .warnings-table-card {
            /* overflow-x: auto; removed to disable horizontal scrolling */
        }

        .warnings-table {
            min-width: auto;
        }

        .warnings-table thead {
            display: none;
        }

        .warnings-table tr {
            display: block;
            border: 1px solid #333;
            margin-bottom: 10px;
            padding: 10px;
            background: rgba(42, 42, 42, 0.8);
        }

        .warnings-table td {
            display: flex;
            align-items: center;
            border: none;
            padding: 5px 0;
            text-align: left;
        }

        .warnings-table td::before {
            content: attr(data-label) ": ";
            font-weight: bold;
            color: #ff6b6b;
            flex: 0 0 120px;
        }

        .warnings-table th,
        .warnings-table td {
            padding: 10px 8px;
        }

        .user-col { min-width: 150px; }
        .warnings-col { width: 100px; }
        .severity-col { width: 120px; }
        .issuers-col { min-width: 150px; }
        .actions-col { width: 80px; }

        .user-avatar {
            width: 28px;
            height: 28px;
            font-size: 12px;
        }

        .user-name {
            font-size: 13px;
        }

        .user-rank {
            font-size: 11px;
        }
    }

    @media (max-width: 480px) {
        .page-title {
            font-size: 24px;
            letter-spacing: 1px;
        }

        .page-subtitle {
            font-size: 16px;
        }

        .stats-bar {
            flex-direction: column;
            align-items: center;
        }

        .warnings-table th,
        .warnings-table td {
            padding: 8px 6px;
            font-size: 12px;
        }

        .user-name {
            font-size: 12px;
        }

        .user-rank {
            font-size: 10px;
        }

        .warning-reason {
            font-size: 12px;
        }

        .action-btn {
            width: 32px;
            height: 32px;
            font-size: 12px;
        }

        .action-buttons {
            gap: 6px;
        }

        /* Mobile styles for user warnings modal table */
        .user-warnings-table thead {
            display: none;
        }

        .user-warnings-table tr {
            display: block;
            border: 1px solid #333;
            margin-bottom: 10px;
            padding: 10px;
            background: rgba(42, 42, 42, 0.8);
            border-radius: 8px;
        }

        .user-warnings-table td {
            display: flex;
            align-items: center;
            border: none;
            padding: 5px 0;
            text-align: left;
            font-size: 12px;
        }

        .user-warnings-table td::before {
            content: attr(data-label) ": ";
            font-weight: bold;
            color: #ff6b6b;
            flex: 0 0 80px;
            font-size: 11px;
        }

        .user-warnings-table .action-buttons {
            justify-content: flex-start;
        }

        .user-warnings-table .action-btn {
            width: 28px;
            height: 28px;
            font-size: 10px;
        }
    }

    /* Floating Add Button */
    .floating-add-btn {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #ff6b6b 0%, #ff4757 100%);
        border: none;
        border-radius: 50%;
        color: white;
        font-size: 24px;
        cursor: pointer;
        box-shadow: 0 8px 25px rgba(255, 107, 107, 0.4);
        transition: all 0.3s ease;
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .floating-add-btn:hover {
        transform: scale(1.1);
        box-shadow: 0 12px 35px rgba(255, 107, 107, 0.6);
    }

    .floating-add-btn:active {
        transform: scale(0.95);
    }

    /* Modal Styles */
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.8);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 2000;
        backdrop-filter: blur(5px);
        padding: 20px;
        box-sizing: border-box;
    }

    .modal-overlay.show {
        display: flex;
    }

    .modal-container {
        background: linear-gradient(135deg, #2a2a2a 0%, #1f1f1f 100%);
        border: 1px solid #404040;
        border-radius: 12px;
        padding: 30px;
        width: 90%;
        max-width: 500px;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        position: relative;
        opacity: 0;
        transform: scale(0.8);
        transition: all 0.3s ease;
        /* Ensure modal stays centered */
        margin: auto;
    }

    .modal-overlay.show .modal-container {
        opacity: 1;
        transform: scale(1);
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 1px solid #404040;
    }

    .modal-title {
        color: #ffffff;
        font-size: 24px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .modal-close {
        background: none;
        border: none;
        color: #cccccc;
        font-size: 24px;
        cursor: pointer;
        padding: 5px;
        border-radius: 4px;
        transition: all 0.3s ease;
    }

    .modal-close:hover {
        background: rgba(255, 107, 107, 0.1);
        color: #ff6b6b;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        color: #cccccc;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-select,
    .form-textarea {
        width: 100%;
        padding: 12px 15px;
        background: linear-gradient(135deg, #333333 0%, #2a2a2a 100%);
        border: 1px solid #404040;
        border-radius: 8px;
        color: #ffffff;
        font-size: 14px;
        outline: none;
        transition: all 0.3s ease;
        font-family: inherit;
    }

    .form-select:focus,
    .form-textarea:focus {
        border-color: #ff6b6b;
        box-shadow: 0 0 10px rgba(255, 107, 107, 0.3);
    }

    /* Dropdown options styling for dark theme */
    .form-select option {
        background: #2a2a2a;
        color: #ffffff;
        padding: 8px;
        font-family: inherit;
        font-size: 14px;
    }

    /* Alternative approach for better browser compatibility */
    select.form-select {
        background-color: #2a2a2a;
        color: #ffffff;
    }

    /* Webkit browsers (Chrome, Safari, Edge) */
    .form-select::-webkit-scrollbar {
        width: 8px;
    }

    .form-select::-webkit-scrollbar-track {
        background: #2a2a2a;
    }

    .form-select::-webkit-scrollbar-thumb {
        background: #404040;
        border-radius: 4px;
    }

    .form-select::-webkit-scrollbar-thumb:hover {
        background: #555555;
    }

    /* Ensure dropdown has custom arrow */
    .form-select {
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23cccccc' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6,9 12,15 18,9'%3e%3c/polyline%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 12px center;
        background-size: 16px;
        padding-right: 40px;
    }

    /* Custom dropdown arrow styling */
    .form-select::-ms-expand {
        display: none;
    }

    .form-textarea {
        resize: vertical;
        min-height: 100px;
        max-height: 200px;
    }

    .form-textarea::placeholder {
        color: #888888;
    }

    .severity-options {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 10px;
        margin-top: 8px;
    }

    .severity-option {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 15px 10px;
        background: linear-gradient(135deg, #333333 0%, #2a2a2a 100%);
        border: 2px solid #404040;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
    }

    .severity-option input[type="radio"] {
        display: none;
    }

    .severity-option:hover {
        border-color: #ff6b6b;
        background: linear-gradient(135deg, #404040 0%, #333333 100%);
    }

    .severity-option input[type="radio"]:checked + .severity-content {
        color: #ff6b6b;
    }

    .severity-option input[type="radio"]:checked ~ .severity-option {
        border-color: #ff6b6b;
        background: linear-gradient(135deg, #ff6b6b 0%, #ff4757 100%);
    }

    .severity-option.selected {
        border-color: #ff6b6b;
        background: linear-gradient(135deg, rgba(255, 107, 107, 0.2) 0%, rgba(255, 71, 87, 0.2) 100%);
    }

    .severity-number {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .severity-label {
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #888888;
    }

    .severity-option.selected .severity-label {
        color: #cccccc;
    }

    .modal-actions {
        display: flex;
        gap: 15px;
        justify-content: flex-end;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #404040;
    }

    .btn {
        padding: 12px 25px;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-cancel {
        background: transparent;
        color: #cccccc;
        border: 1px solid #404040;
    }

    .btn-cancel:hover {
        background: rgba(255, 255, 255, 0.05);
        border-color: #666666;
    }

    .btn-primary {
        background: linear-gradient(135deg, #ff6b6b 0%, #ff4757 100%);
        color: white;
        border: 1px solid #ff6b6b;
    }

    .btn-primary:hover:not(:disabled) {
        background: linear-gradient(135deg, #ff5252 0%, #ff3838 100%);
        box-shadow: 0 8px 25px rgba(255, 107, 107, 0.4);
    }

    .btn-primary:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    /* Loading state */
    .loading {
        opacity: 0.7;
        pointer-events: none;
    }

    /* Success/Error Messages */
    .alert {
        padding: 12px 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
        display: none;
    }

    .alert.show {
        display: block;
    }

    .alert-success {
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid #10b981;
        color: #10b981;
    }

    .alert-error {
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid #ef4444;
        color: #ef4444;
    }

    /* User Warnings Modal Styles */
    .user-warnings-table-responsive {
        background: linear-gradient(135deg, #2a2a2a 0%, #1f1f1f 100%);
        border: 1px solid #404040;
        border-radius: 4px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
    }

    .user-warnings-table {
        width: 100%;
        border-collapse: collapse;
        color: #ffffff;
    }

    .user-warnings-table thead {
        background: linear-gradient(135deg, #333333 0%, #262626 100%);
    }

    .user-warnings-table th {
        padding: 12px;
        text-align: left;
        font-weight: 600;
        font-size: 12px;
        color: #cccccc;
        text-transform: uppercase;
        letter-spacing: 1px;
        border-bottom: 2px solid #404040;
    }

    .user-warnings-table tbody tr {
        border-bottom: 1px solid #333333;
        transition: background-color 0.3s ease;
    }

    .user-warnings-table tbody tr:hover {
        background-color: rgba(255, 107, 107, 0.05);
    }

    .user-warnings-table tbody tr:last-child {
        border-bottom: none;
    }

    .user-warnings-table td {
        padding: 12px;
        vertical-align: middle;
    }

    .user-warnings-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
        padding: 20px;
        background: linear-gradient(135deg, #333333 0%, #2a2a2a 100%);
        border-radius: 8px;
    }

    .user-warnings-info {
        flex: 1;
    }

    .user-warnings-name {
        font-size: 20px;
        font-weight: 700;
        color: #ffffff;
        margin: 0 0 5px 0;
    }

    .user-warnings-rank {
        font-size: 14px;
        margin: 0;
    }

    .user-warnings-count {
        background: rgba(255, 107, 107, 0.1);
        border: 1px solid rgba(255, 107, 107, 0.3);
        color: #ff6b6b;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 600;
        white-space: nowrap;
    }

    .warnings-details-list {
        max-height: 400px;
        overflow-y: auto;
    }

    .warning-detail-item {
        background: linear-gradient(135deg, #333333 0%, #2a2a2a 100%);
        border: 1px solid #404040;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
    }

    .warning-detail-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 10px;
        flex-wrap: wrap;
        gap: 10px;
    }

    .warning-detail-meta {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .warning-detail-issuer {
        font-size: 12px;
        color: #888888;
    }

    .warning-detail-date {
        font-size: 11px;
        color: #666666;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .warning-detail-reason {
        color: #cccccc;
        line-height: 1.4;
        margin-top: 8px;
        padding-top: 8px;
        border-top: 1px solid #404040;
    }

    .warning-detail-actions {
        display: flex;
        gap: 8px;
        margin-top: 10px;
    }

    /* Responsive Modal */
    @media (max-width: 768px) {
        .modal-overlay {
            padding: 15px;
        }

        .modal-container {
            padding: 20px;
            width: 100%;
            max-width: none;
            max-height: calc(100vh - 30px);
        }

        .floating-add-btn {
            bottom: 20px;
            right: 20px;
            width: 50px;
            height: 50px;
            font-size: 20px;
        }

        .modal-title {
            font-size: 20px;
        }

        .severity-options {
            grid-template-columns: repeat(3, 1fr);
        }

        .modal-actions {
            flex-direction: column;
        }

        .btn {
            width: 100%;
            margin-bottom: 10px;
        }
    }

    @media (max-width: 480px) {
        .modal-overlay {
            padding: 10px;
        }

        .modal-container {
            padding: 15px;
            max-height: calc(100vh - 20px);
        }

        .modal-title {
            font-size: 18px;
        }

        .severity-options {
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
        }

        .severity-option {
            padding: 12px 8px;
        }

        .severity-number {
            font-size: 16px;
        }

        .severity-label {
            font-size: 9px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-label {
            font-size: 13px;
        }

        .form-select,
        .form-textarea {
            font-size: 13px;
            padding: 10px 12px;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('warningSearch');
    const warningModal = document.getElementById('warningModal');
    const warningForm = document.getElementById('warningForm');
    const submitBtn = document.getElementById('submitBtn');
    const successAlert = document.getElementById('successAlert');
    const errorAlert = document.getElementById('errorAlert');

    // Search functionality
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('.warning-row');

            rows.forEach(row => {
                const userName = row.querySelector('.user-name').textContent.toLowerCase();
                const issuerName = row.querySelector('.issuer-name') ? row.querySelector('.issuer-name').textContent.toLowerCase() : '';
                const reason = row.querySelector('.warning-reason').textContent.toLowerCase();
                const severity = row.querySelector('.severity-badge').textContent.toLowerCase();

                if (userName.includes(searchTerm) || issuerName.includes(searchTerm) || reason.includes(searchTerm) || severity.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }

    // No severity selection needed for add form since it's now automatic

    // Form submission for adding new warning
    warningForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(warningForm);
        formData.append('action', 'add_warning');
        
        // Show loading state
        submitBtn.disabled = true;
        submitBtn.textContent = 'Adding...';
        hideAlerts();
        
        fetch(window.location.href, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccessAlert(data.message);
                resetForm();
                
                // Refresh the page after a short delay to show the new warning
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                showErrorAlert(data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showErrorAlert('An unexpected error occurred. Please try again.');
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Add Warning';
        });
    });

    // Form submission for editing warning
    const editWarningForm = document.getElementById('editWarningForm');
    const editSubmitBtn = document.getElementById('editSubmitBtn');
    
    editWarningForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(editWarningForm);
        formData.append('action', 'update_warning');
        
        // Show loading state
        editSubmitBtn.disabled = true;
        editSubmitBtn.textContent = 'Updating...';
        hideEditAlerts();
        
        fetch(window.location.href, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showEditSuccessAlert(data.message);
                
                // Refresh the page after a short delay to show the updated warning
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                showEditErrorAlert(data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showEditErrorAlert('An unexpected error occurred. Please try again.');
        })
        .finally(() => {
            editSubmitBtn.disabled = false;
            editSubmitBtn.textContent = 'Update Warning';
        });
    });

    // Close modal when clicking outside
    warningModal.addEventListener('click', function(e) {
        if (e.target === warningModal) {
            closeWarningModal();
        }
    });

    const editWarningModal = document.getElementById('editWarningModal');
    const deleteConfirmModal = document.getElementById('deleteConfirmModal');

    editWarningModal.addEventListener('click', function(e) {
        if (e.target === editWarningModal) {
            closeEditWarningModal();
        }
    });

    deleteConfirmModal.addEventListener('click', function(e) {
        if (e.target === deleteConfirmModal) {
            closeDeleteConfirmModal();
        }
    });

    const userWarningsModal = document.getElementById('userWarningsModal');
    userWarningsModal.addEventListener('click', function(e) {
        if (e.target === userWarningsModal) {
            closeUserWarningsModal();
        }
    });

    // Escape key to close modals
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            if (warningModal.classList.contains('show')) {
                closeWarningModal();
            } else if (editWarningModal.classList.contains('show')) {
                closeEditWarningModal();
            } else if (deleteConfirmModal.classList.contains('show')) {
                closeDeleteConfirmModal();
            } else if (userWarningsModal.classList.contains('show')) {
                closeUserWarningsModal();
            }
        }
    });

    function showSuccessAlert(message) {
        successAlert.textContent = message;
        successAlert.classList.add('show');
        errorAlert.classList.remove('show');
    }

    function showErrorAlert(message) {
        errorAlert.textContent = message;
        errorAlert.classList.add('show');
        successAlert.classList.remove('show');
    }

    function hideAlerts() {
        successAlert.classList.remove('show');
        errorAlert.classList.remove('show');
    }

    function resetForm() {
        warningForm.reset();
        hideAlerts();
    }

    // Edit warning alert functions
    const editSuccessAlert = document.getElementById('editSuccessAlert');
    const editErrorAlert = document.getElementById('editErrorAlert');

    function showEditSuccessAlert(message) {
        editSuccessAlert.textContent = message;
        editSuccessAlert.classList.add('show');
        editErrorAlert.classList.remove('show');
    }

    function showEditErrorAlert(message) {
        editErrorAlert.textContent = message;
        editErrorAlert.classList.add('show');
        editSuccessAlert.classList.remove('show');
    }

    function hideEditAlerts() {
        editSuccessAlert.classList.remove('show');
        editErrorAlert.classList.remove('show');
    }

    // Delete warning alert functions
    const deleteSuccessAlert = document.getElementById('deleteSuccessAlert');
    const deleteErrorAlert = document.getElementById('deleteErrorAlert');

    function showDeleteSuccessAlert(message) {
        deleteSuccessAlert.textContent = message;
        deleteSuccessAlert.classList.add('show');
        deleteErrorAlert.classList.remove('show');
    }

    function showDeleteErrorAlert(message) {
        deleteErrorAlert.textContent = message;
        deleteErrorAlert.classList.add('show');
        deleteSuccessAlert.classList.remove('show');
    }

    function hideDeleteAlerts() {
        deleteSuccessAlert.classList.remove('show');
        deleteErrorAlert.classList.remove('show');
    }
});

// Global functions for modal control
function openWarningModal() {
    const modal = document.getElementById('warningModal');
    modal.classList.add('show');
    document.body.style.overflow = 'hidden'; // Prevent background scrolling
}

function closeWarningModal() {
    const modal = document.getElementById('warningModal');
    modal.classList.remove('show');
    document.body.style.overflow = ''; // Restore scrolling
    
    // Reset form
    const form = document.getElementById('warningForm');
    form.reset();
    
    // Hide alerts
    document.getElementById('successAlert').classList.remove('show');
    document.getElementById('errorAlert').classList.remove('show');
}

// Edit warning functions
function editWarning(warningId) {
    // Hide user warnings modal if it's open
    const userWarningsModal = document.getElementById('userWarningsModal');
    if (userWarningsModal.classList.contains('show')) {
        userWarningsModal.style.display = 'none';
    }
    
    // Fetch warning data
    fetch(window.location.href + '?action=get_warning&warning_id=' + warningId)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                populateEditForm(data.warning);
                openEditWarningModal();
            } else {
                console.error('Failed to fetch warning data:', data.message);
            }
        })
        .catch(error => {
            console.error('Error fetching warning data:', error);
        });
}

function populateEditForm(warning) {
    // Set warning ID
    document.getElementById('editWarningId').value = warning.id;
    
    // Set user selection
    document.getElementById('editUserId').value = warning.user_id;
    
    // Set reason
    document.getElementById('editReason').value = warning.reason;
    
    // Set severity (hidden field - preserve existing severity)
    document.getElementById('editSeverity').value = warning.severity;
}

function openEditWarningModal() {
    const modal = document.getElementById('editWarningModal');
    modal.classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeEditWarningModal() {
    const modal = document.getElementById('editWarningModal');
    modal.classList.remove('show');
    
    // Show user warnings modal again if it was hidden
    const userWarningsModal = document.getElementById('userWarningsModal');
    if (userWarningsModal.style.display === 'none') {
        userWarningsModal.style.display = '';
        userWarningsModal.classList.add('show');
        document.body.style.overflow = 'hidden';
    } else {
        document.body.style.overflow = '';
    }
    
    // Reset form
    const form = document.getElementById('editWarningForm');
    form.reset();
    
    // Hide alerts
    document.getElementById('editSuccessAlert').classList.remove('show');
    document.getElementById('editErrorAlert').classList.remove('show');
}

// Delete warning functions
let currentDeleteWarningId = null;

function deleteWarningConfirm(warningId) {
    // Hide user warnings modal if it's open
    const userWarningsModal = document.getElementById('userWarningsModal');
    if (userWarningsModal.classList.contains('show')) {
        userWarningsModal.style.display = 'none';
    }
    
    currentDeleteWarningId = warningId;
    openDeleteConfirmModal();
}

function openDeleteConfirmModal() {
    const modal = document.getElementById('deleteConfirmModal');
    modal.classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeDeleteConfirmModal() {
    const modal = document.getElementById('deleteConfirmModal');
    modal.classList.remove('show');
    currentDeleteWarningId = null;
    
    // Show user warnings modal again if it was hidden
    const userWarningsModal = document.getElementById('userWarningsModal');
    if (userWarningsModal.style.display === 'none') {
        userWarningsModal.style.display = '';
        userWarningsModal.classList.add('show');
        document.body.style.overflow = 'hidden';
    } else {
        document.body.style.overflow = '';
    }
    
    // Hide alerts
    const deleteSuccessAlert = document.getElementById('deleteSuccessAlert');
    const deleteErrorAlert = document.getElementById('deleteErrorAlert');
    deleteSuccessAlert.classList.remove('show');
    deleteErrorAlert.classList.remove('show');
}

// User warnings details functions
function viewUserWarnings(userId) {
    // Fetch user warnings data
    fetch(window.location.href + '?action=get_user_warnings&user_id=' + userId)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                populateUserWarningsModal(data.data);
                openUserWarningsModal();
            } else {
                console.error('Failed to fetch user warnings:', data.message);
            }
        })
        .catch(error => {
            console.error('Error fetching user warnings:', error);
        });
}

function populateUserWarningsModal(userData) {
    const content = document.getElementById('userWarningsContent');
    
    let html = `
        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px; padding: 20px; background: linear-gradient(135deg, #333333 0%, #2a2a2a 100%); border-radius: 8px;">
            <div style="width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, #ff6b6b 0%, #ff4757 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 18px; font-weight: 700;">
                ${userData.user.name.charAt(0).toUpperCase()}
            </div>
            <div style="text-align: left;">
                <div style="font-size: 20px; font-weight: 700; color: #ffffff; margin-bottom: 5px;">${userData.user.name}</div>
                <div style="font-size: 14px; color: #888888;">${userData.user.rank}</div>
            </div>
        </div>
        
        <div style="margin-bottom: 20px;">
            <div style="display: flex; justify-content: space-around; gap: 20px; margin-bottom: 20px;">
                <div style="text-align: center;">
                    <div style="font-size: 24px; font-weight: 700; color: #ff6b6b;">${userData.warnings.length}</div>
                    <div style="font-size: 12px; color: #cccccc; text-transform: uppercase;">Total Warnings</div>
                </div>
                <div style="text-align: center;">
                    <span class="severity-badge severity-${Math.max(...userData.warnings.map(w => parseInt(w.severity)))}" style="font-size: 18px; padding: 8px 16px;">
                        ${Math.max(...userData.warnings.map(w => parseInt(w.severity)))}
                    </span>
                    <div style="font-size: 12px; color: #cccccc; text-transform: uppercase; margin-top: 5px;">Highest Severity</div>
                </div>
            </div>
        </div>
        
        <div style="max-height: 400px; overflow-y: auto;">
            <table class="user-warnings-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Issued By</th>
                        <th>Reason</th>
                        <th style="text-align: center;">Severity</th>
                        <th style="text-align: center;">Date</th>
                        <th style="text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
    `;
    
    userData.warnings.forEach(warning => {
        html += `
                    <tr>
                        <td data-label="ID" style="color: #ff6b6b; font-weight: 600;">${warning.id}</td>
                        <td data-label="Issued By" style="color: #cccccc;">
                            ${warning.issuer_name ? warning.issuer_name : '<span style="color: #888888; font-style: italic;">System</span>'}
                        </td>
                        <td data-label="Reason" style="color: #cccccc; word-break: break-word;">${warning.reason}</td>
                        <td data-label="Severity" style="text-align: center;">
                            <span class="severity-badge severity-${warning.severity}">${warning.severity}</span>
                        </td>
                        <td data-label="Date" style="text-align: center; color: #888888; font-size: 12px;">
                            ${new Date(warning.created_at).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })}
                        </td>
                        <td data-label="Actions" style="text-align: center;">
                            <div class="action-buttons" style="justify-content: center;">
                                <button class="action-btn edit-btn" onclick="editWarning(${warning.id})" title="Edit Warning" style="width: 28px; height: 28px; font-size: 12px;">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="action-btn delete-btn" onclick="deleteWarningConfirm(${warning.id})" title="Delete Warning" style="width: 28px; height: 28px; font-size: 12px;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
        `;
    });
    
    html += `
                </tbody>
            </table>
        </div>
    `;
    
    content.innerHTML = html;
}

function getRankClass(rank) {
    const rankMap = {
        'Founder': 'rank-founder',
        'Co-Founder': 'rank-cofounder',
        'Leader': 'rank-leader',
        'OG': 'rank-og'
    };
    return rankMap[rank] || 'rank-default';
}

function openUserWarningsModal() {
    const modal = document.getElementById('userWarningsModal');
    modal.classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeUserWarningsModal() {
    const modal = document.getElementById('userWarningsModal');
    modal.classList.remove('show');
    modal.style.display = ''; // Reset display property
    document.body.style.overflow = '';
}

function closeUserWarningsModal() {
    const modal = document.getElementById('userWarningsModal');
    modal.classList.remove('show');
    document.body.style.overflow = '';
}

function confirmDeleteWarning() {
    if (!currentDeleteWarningId) {
        return;
    }

    const confirmBtn = document.getElementById('confirmDeleteBtn');
    
    // Show loading state
    confirmBtn.disabled = true;
    confirmBtn.textContent = 'Deleting...';
    
    // Hide alerts
    const deleteSuccessAlert = document.getElementById('deleteSuccessAlert');
    const deleteErrorAlert = document.getElementById('deleteErrorAlert');
    deleteSuccessAlert.classList.remove('show');
    deleteErrorAlert.classList.remove('show');
    
    const formData = new FormData();
    formData.append('action', 'delete_warning');
    formData.append('warning_id', currentDeleteWarningId);
    
    fetch(window.location.href, {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok: ' + response.status);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            deleteSuccessAlert.textContent = data.message;
            deleteSuccessAlert.classList.add('show');
            deleteErrorAlert.classList.remove('show');
            
            // Refresh the page after a short delay
            setTimeout(() => {
                window.location.reload();
            }, 1500);
        } else {
            deleteErrorAlert.textContent = data.message;
            deleteErrorAlert.classList.add('show');
            deleteSuccessAlert.classList.remove('show');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        deleteErrorAlert.textContent = 'An unexpected error occurred. Please try again.';
        deleteErrorAlert.classList.add('show');
        deleteSuccessAlert.classList.remove('show');
    })
    .finally(() => {
        confirmBtn.disabled = false;
        confirmBtn.textContent = 'Delete Warning';
    });
}
</script>

<div class="main-container">
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-exclamation-triangle"></i>
            Warnings
        </h1>
        <p class="page-subtitle">Monitor Member Warnings and Disciplinary Actions</p>
    </div>

    <?php if (!empty($groupedWarnings)): ?>
        <div class="stats-bar">
            <div class="stat-card">
                <div class="stat-number"><?php echo $totalWarnings; ?></div>
                <div class="stat-label">Total Warnings</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $severityCounts['1']; ?></div>
                <div class="stat-label">Level 1</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $severityCounts['2']; ?></div>
                <div class="stat-label">Level 2</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $severityCounts['3']; ?></div>
                <div class="stat-label">Level 3</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $severityCounts['4']; ?></div>
                <div class="stat-label">Level 4</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $severityCounts['5']; ?></div>
                <div class="stat-label">Level 5</div>
            </div>
        </div>

        <div class="search-container">
            <div class="search-wrapper">
                <i class="fas fa-search search-icon"></i>
                <input type="text" id="warningSearch" class="search-input" placeholder="Search warnings by user, issuer, reason, or severity...">
            </div>
        </div>

        <div class="warnings-table-responsive">
            <table class="warnings-table">
                <thead>
                    <tr>
                        <th class="user-col">User</th>
                        <th class="warnings-col">Warnings</th>
                        <th class="severity-col">Highest Severity</th>
                        <th class="issuers-col">Issued By</th>
                        <th class="actions-col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($groupedWarnings as $userWarnings): ?>
                        <tr class="warning-row" data-user-id="<?php echo $userWarnings['user_id']; ?>">
                            <td class="user-cell" data-label="User">
                                <div class="user-details">
                                    <div class="user-name"><?php echo htmlspecialchars($userWarnings['user_name']); ?></div>
                                    <div class="user-rank <?php echo getRankColorClass($userWarnings['user_rank']); ?>"><?php echo htmlspecialchars($userWarnings['user_rank']); ?></div>
                                </div>
                            </td>
                            <td class="warnings-cell" data-label="Warnings">
                                <div class="warning-count-container">
                                    <div class="warning-count"><?php echo $userWarnings['total_warnings']; ?></div>
                                    <div class="warning-label">warning<?php echo $userWarnings['total_warnings'] == 1 ? '' : 's'; ?></div>
                                </div>
                            </td>
                            <td class="severity-cell" data-label="Highest Severity">
                                <span class="severity-badge severity-level-<?php echo $userWarnings['max_severity']; ?>">
                                    Level <?php echo $userWarnings['max_severity']; ?>
                                </span>
                            </td>
                            <td class="issuers-cell" data-label="Issued By">
                                <div class="issuers-list">
                                    <?php foreach ($userWarnings['issuers'] as $issuer): ?>
                                        <div class="issuer-tag"><?php echo htmlspecialchars($issuer); ?></div>
                                    <?php endforeach; ?>
                                </div>
                            </td>
                            <td class="actions-cell" data-label="Actions">
                                <div class="action-buttons">
                                    <button class="action-btn view-btn" onclick="viewUserWarnings(<?php echo $userWarnings['user_id']; ?>)" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h2 class="empty-title">No Warnings Yet</h2>
            <p class="empty-message">The disciplinary system is clean - no warnings have been issued!</p>
        </div>
    <?php endif; ?>
</div>

<!-- Floating Add Warning Button -->
<button class="floating-add-btn" onclick="openWarningModal()" title="Add Warning">
    <i class="fas fa-plus"></i>
</button>

<!-- Add Warning Modal -->
<div class="modal-overlay" id="warningModal">
    <div class="modal-container">
        <div class="modal-header">
            <h3 class="modal-title">
                <i class="fas fa-exclamation-triangle"></i>
                Add Warning
            </h3>
            <button class="modal-close" onclick="closeWarningModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="alert alert-success" id="successAlert"></div>
        <div class="alert alert-error" id="errorAlert"></div>

        <form id="warningForm">
            <div class="form-group">
                <label class="form-label" for="userId">Select Member</label>
                <select class="form-select" id="userId" name="user_id" required>
                    <option value="">Choose a member...</option>
                    <?php foreach ($usersForWarning as $user): ?>
                        <option value="<?php echo $user['id']; ?>">
                            <?php echo htmlspecialchars($user['name'] . ' (' . $user['rank'] . ')'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="reason">Reason</label>
                <textarea class="form-textarea" id="reason" name="reason" required 
                          placeholder="Describe the rule violation or reason for this warning..."></textarea>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn btn-cancel" onclick="closeWarningModal()">Cancel</button>
                <button type="submit" class="btn btn-primary" id="submitBtn">Add Warning</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Warning Modal -->
<div class="modal-overlay" id="editWarningModal">
    <div class="modal-container">
        <div class="modal-header">
            <h3 class="modal-title">
                <i class="fas fa-edit"></i>
                Edit Warning
            </h3>
            <button class="modal-close" onclick="closeEditWarningModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="alert alert-success" id="editSuccessAlert"></div>
        <div class="alert alert-error" id="editErrorAlert"></div>

        <form id="editWarningForm">
            <input type="hidden" id="editWarningId" name="warning_id">
            <input type="hidden" id="editSeverity" name="severity">
            
            <div class="form-group">
                <label class="form-label" for="editUserId">Select Member</label>
                <select class="form-select" id="editUserId" name="user_id" required>
                    <option value="">Choose a member...</option>
                    <?php foreach ($usersForWarning as $user): ?>
                        <option value="<?php echo $user['id']; ?>">
                            <?php echo htmlspecialchars($user['name'] . ' (' . $user['rank'] . ')'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="editReason">Reason</label>
                <textarea class="form-textarea" id="editReason" name="reason" required 
                          placeholder="Describe the rule violation or reason for this warning..."></textarea>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn btn-cancel" onclick="closeEditWarningModal()">Cancel</button>
                <button type="submit" class="btn btn-primary" id="editSubmitBtn">Update Warning</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal-overlay" id="deleteConfirmModal">
    <div class="modal-container" style="max-width: 400px;">
        <div class="modal-header">
            <h3 class="modal-title">
                <i class="fas fa-trash"></i>
                Confirm Deletion
            </h3>
            <button class="modal-close" onclick="closeDeleteConfirmModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="alert alert-success" id="deleteSuccessAlert"></div>
        <div class="alert alert-error" id="deleteErrorAlert"></div>

        <div style="padding: 20px 0; text-align: center; color: #cccccc;">
            <i class="fas fa-exclamation-triangle" style="font-size: 48px; color: #ff6b6b; margin-bottom: 15px;"></i>
            <p style="font-size: 16px; margin-bottom: 10px;">Are you sure you want to delete this warning?</p>
            <p style="font-size: 14px; color: #888888;">This action cannot be undone.</p>
        </div>

        <div class="modal-actions">
            <button type="button" class="btn btn-cancel" onclick="closeDeleteConfirmModal()">Cancel</button>
            <button type="button" class="btn btn-primary" id="confirmDeleteBtn" onclick="confirmDeleteWarning()">Delete Warning</button>
        </div>
    </div>
</div>

<!-- User Warnings Details Modal -->
<div class="modal-overlay" id="userWarningsModal">
    <div class="modal-container" style="max-width: 800px;">
        <div class="modal-header">
            <h3 class="modal-title">
                <i class="fas fa-user"></i>
                User Warnings Details
            </h3>
            <button class="modal-close" onclick="closeUserWarningsModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div id="userWarningsContent">
            <!-- Content will be loaded dynamically -->
        </div>
    </div>
</div>

</body>
</html>