<?php
include '../config/session.php';

// Require login and OG role for this page
requirePrivilege('OG', '../index.php');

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
            'highest_severity' => 0,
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
    if ((int)$warning['severity'] > $groupedWarnings[$userId]['highest_severity']) {
        $groupedWarnings[$userId]['highest_severity'] = (int)$warning['severity'];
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
    $severityCounts[$userWarnings['highest_severity']]++;
}

// Handle AJAX request for getting user warnings for details modal (view-only)
if (isset($_GET['action']) && $_GET['action'] === 'get_user_warnings') {
    header('Content-Type: application/json');
    
    $response = ['success' => false, 'data' => null, 'message' => ''];
    
    try {
        $userId = $_GET['user_id'] ?? '';
        
        if (empty($userId) || !is_numeric($userId)) {
            $response['message'] = 'Invalid user ID.';
        } else {
            // Get all warnings for this user
            $userWarnings = array_filter($warningsData, function($warning) use ($userId) {
                return $warning['user_id'] == $userId;
            });
            
            if (!empty($userWarnings)) {
                // Get user info from first warning
                $firstWarning = reset($userWarnings);
                
                // Calculate aggregated data
                $issuers = [];
                $highestSeverity = 0;
                $lastDate = null;
                
                foreach ($userWarnings as $warning) {
                    if ($warning['issuer_name'] && !in_array($warning['issuer_name'], $issuers)) {
                        $issuers[] = $warning['issuer_name'];
                    }
                    
                    if ((int)$warning['severity'] > $highestSeverity) {
                        $highestSeverity = (int)$warning['severity'];
                    }
                    
                    $warningDate = strtotime($warning['created_at']);
                    if ($lastDate === null || $warningDate > strtotime($lastDate)) {
                        $lastDate = $warning['created_at'];
                    }
                }
                
                $response['success'] = true;
                $response['data'] = [
                    'user_id' => $userId,
                    'user_name' => $firstWarning['user_name'],
                    'user_rank' => $firstWarning['user_rank'],
                    'warnings' => array_values($userWarnings),
                    'total_warnings' => count($userWarnings),
                    'highest_severity' => $highestSeverity,
                    'last_warning_date' => $lastDate
                ];
            } else {
                $response['message'] = 'No warnings found for this user.';
            }
        }
    } catch (Exception $e) {
        $response['message'] = 'An error occurred: ' . $e->getMessage();
    }
    
    echo json_encode($response);
    exit;
}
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

    .warnings-table-card {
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
    .total-col { width: 120px; text-align: center; }
    .severity-col { width: 120px; text-align: center; }
    .issuers-col { min-width: 200px; }
    .date-col { width: 150px; }
    .actions-col { width: 120px; text-align: center; }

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

        .user-col,
        .issuer-col { min-width: 150px; }
        .reason-col { min-width: 200px; }
        .severity-col { width: 100px; }
        .date-col { width: 120px; }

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

        .warnings-table {
            min-width: 650px;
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

        .severity-badge {
            padding: 3px 8px;
            font-size: 11px;
        }

        .user-avatar {
            width: 24px;
            height: 24px;
            font-size: 10px;
        }

        .action-btn {
            width: 32px;
            height: 32px;
            font-size: 12px;
        }

        .action-buttons {
            gap: 6px;
        }

        /* Mobile modal styles */
        .modal-overlay {
            padding: 15px;
        }

        .modal-container {
            padding: 20px;
            width: 100%;
            max-width: none;
            max-height: calc(100vh - 30px);
        }

        .modal-title {
            font-size: 20px;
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

        .action-btn {
            width: 28px;
            height: 28px;
            font-size: 11px;
        }

        .action-buttons {
            gap: 4px;
        }

        /* User warnings table mobile styles for small screens */
        .user-warnings-table td {
            font-size: 11px;
            padding: 4px 0;
        }

        .user-warnings-table td::before {
            font-size: 10px;
            flex: 0 0 70px;
        }

        .user-warnings-table .action-btn {
            width: 24px;
            height: 24px;
            font-size: 9px;
        }

        .warning-severity {
            padding: 2px 6px;
            font-size: 10px;
        }
    }

    /* User Warnings Modal and Table Styles */
    .user-warnings-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .user-warnings-table th,
    .user-warnings-table td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #444;
        vertical-align: middle;
    }

    .user-warnings-table th {
        background-color: rgba(64, 64, 64, 0.8);
        font-weight: 600;
        color: #ffffff;
    }

    .user-warnings-table tbody tr:hover {
        background-color: rgba(64, 64, 64, 0.4);
    }

    .user-warnings-table .id-col { 
        width: 80px; 
        text-align: center; 
    }

    .user-warnings-table .reason-col { 
        min-width: 300px; 
    }

    .user-warnings-table .issuer-col { 
        min-width: 150px; 
    }

    .user-warnings-table .date-col { 
        width: 150px; 
    }

    .user-warnings-table .severity-col { 
        width: 120px; 
        text-align: center; 
    }

    .warning-severity {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .warning-severity.high {
        background-color: #ef4444;
        color: white;
    }

    .warning-severity.medium {
        background-color: #f97316;
        color: white;
    }

    .warning-severity.low {
        background-color: #10b981;
        color: white;
    }

    /* Modal specific responsive styles */
    @media (max-width: 768px) {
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

    /* Action Button Styles */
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

    .action-buttons {
        display: flex;
        gap: 8px;
        justify-content: center;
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
        max-width: 800px;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        position: relative;
        opacity: 0;
        transform: scale(0.8);
        transition: all 0.3s ease;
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
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('warningSearch');
    const userWarningsModal = document.getElementById('userWarningsModal');

    // Search functionality (updated for grouped warnings)
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('.warning-row');

            rows.forEach(row => {
                const userName = row.querySelector('.user-name').textContent.toLowerCase();
                const issuers = row.querySelector('.issuers-list').textContent.toLowerCase();
                const severity = row.querySelector('.severity-badge').textContent.toLowerCase();

                if (userName.includes(searchTerm) || issuers.includes(searchTerm) || severity.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }

    // Close modal when clicking outside
    if (userWarningsModal) {
        userWarningsModal.addEventListener('click', function(e) {
            if (e.target === userWarningsModal) {
                closeUserWarningsModal();
            }
        });
    }

    // Escape key to close modal
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            if (userWarningsModal && userWarningsModal.classList.contains('show')) {
                closeUserWarningsModal();
            }
        }
    });
});

// User warnings details functions (view-only)
function viewUserWarnings(userId) {
    // Fetch user warnings data
    fetch(window.location.href + '?action=get_user_warnings&user_id=' + userId)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                populateUserWarningsModal(data.data);
                openUserWarningsModal();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while fetching user warnings data.');
        });
}

function populateUserWarningsModal(userData) {
    const content = document.getElementById('userWarningsContent');
    
    let html = `
        <div style="margin-bottom: 20px; text-align: center;">
            <div style="display: inline-flex; align-items: center; gap: 15px; background: rgba(255, 107, 107, 0.1); padding: 15px 25px; border-radius: 8px;">
                <div style="width: 50px; height: 50px; border-radius: 50%; background: #404040; display: flex; align-items: center; justify-content: center; font-size: 18px; color: #fff; font-weight: 600;">
                    ${userData.user_name.charAt(0).toUpperCase()}
                </div>
                <div style="text-align: left;">
                    <div style="font-size: 20px; font-weight: 700; color: #ffffff; margin-bottom: 5px;">${userData.user_name}</div>
                    <div style="font-size: 14px; color: #888888;">${userData.user_rank}</div>
                </div>
            </div>
        </div>
        
        <div style="margin-bottom: 20px;">
            <div style="display: flex; justify-content: space-around; gap: 20px; margin-bottom: 20px;">
                <div style="text-align: center;">
                    <div style="font-size: 24px; font-weight: 700; color: #ff6b6b;">${userData.total_warnings}</div>
                    <div style="font-size: 12px; color: #cccccc; text-transform: uppercase;">Total Warnings</div>
                </div>
                <div style="text-align: center;">
                    <span class="severity-badge severity-${userData.highest_severity}" style="font-size: 18px; padding: 8px 16px;">
                        ${userData.highest_severity}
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
</script>

<div class="main-container">
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-exclamation-triangle"></i>
            Warnings
        </h1>
        <p class="page-subtitle">Monitor Member Warnings and Disciplinary Actions</p>
    </div>

    <?php if (!empty($warningsData)): ?>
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

        <div class="warnings-table-card">
            <table class="warnings-table">
                <thead>
                    <tr>
                        <th class="user-col">Warned User</th>
                        <th class="total-col">Total Warnings</th>
                        <th class="severity-col">Highest Severity</th>
                        <th class="issuers-col">Issued By</th>
                        <th class="date-col">Last Warning</th>
                        <th class="actions-col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($groupedWarnings as $userWarnings): ?>
                        <tr class="warning-row" data-user-id="<?php echo $userWarnings['user_id']; ?>">
                            <td class="user-cell" data-label="Warned User">
                                <div class="user-info">
                                    <div class="user-avatar">
                                        <?php echo strtoupper(substr($userWarnings['user_name'], 0, 1)); ?>
                                    </div>
                                    <div class="user-details">
                                        <div class="user-name"><?php echo htmlspecialchars($userWarnings['user_name']); ?></div>
                                        <div class="user-rank"><?php echo htmlspecialchars($userWarnings['user_rank']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="total-cell" data-label="Total Warnings">
                                <div style="text-align: center; font-weight: 600; color: #ff6b6b; font-size: 18px;">
                                    <?php echo $userWarnings['total_warnings']; ?>
                                </div>
                            </td>
                            <td class="severity-cell" data-label="Highest Severity">
                                <span class="severity-badge severity-<?php echo $userWarnings['highest_severity']; ?>">
                                    <?php echo $userWarnings['highest_severity']; ?>
                                </span>
                            </td>
                            <td class="issuers-cell" data-label="Issued By">
                                <div class="issuers-list">
                                    <?php if (!empty($userWarnings['issuers'])): ?>
                                        <?php foreach ($userWarnings['issuers'] as $index => $issuer): ?>
                                            <span class="issuer-tag"><?php echo htmlspecialchars($issuer); ?></span><?php if ($index < count($userWarnings['issuers']) - 1): ?>, <?php endif; ?>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <span style="color: #888888; font-style: italic;">System</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="date-cell" data-label="Last Warning">
                                <div class="warning-date">
                                    <i class="fas fa-calendar-alt"></i>
                                    <?php echo date('M j, Y', strtotime($userWarnings['last_warning_date'])); ?>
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

<!-- User Warnings Details Modal (View-Only) -->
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