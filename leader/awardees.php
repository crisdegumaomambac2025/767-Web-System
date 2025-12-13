<?php

$page_title = 'Awardees';
include_once '../config/database.php';
include '../config/session.php';

// Require Leader privilege
requirePrivilege('Leader', '../index.php');

// Handle award addition
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_award'])) {
    $userId = $_POST['user_id'] ?? null;
    $medalIds = $_POST['medal_ids'] ?? null;
    
    if ($userId && $medalIds) {
        $medalIdArray = explode(',', $medalIds);
        $successCount = 0;
        $errors = [];
        
        foreach ($medalIdArray as $medalId) {
            $medalId = trim($medalId);
            if (!empty($medalId)) {
                if (addAward($pdo, $userId, $medalId)) {
                    $successCount++;
                } else {
                    $errors[] = "Failed to add award for medal ID: $medalId";
                }
            }
        }
        
        if ($successCount > 0) {
            // Success - redirect to refresh the page
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        } else {
            $error = "Failed to add any awards. " . implode(' ', $errors);
        }
    } else {
        $error = "Please select both a user and at least one medal.";
    }
}

// Get awardees data
$awardeesData = getAwardeesData($pdo);

// Get all users and medals for the form
$allUsers = getAllUsers($pdo);
$allMedals = getAllMedals($pdo);

// Group data by user
$groupedAwardees = [];
foreach ($awardeesData as $awardee) {
    $userId = $awardee['user_id'];
    if (!isset($groupedAwardees[$userId])) {
        $groupedAwardees[$userId] = [
            'name' => $awardee['name'],
            'rank' => $awardee['rank'],
            'rank_icon' => $awardee['rank_icon'],
            'profile_picture' => $awardee['profile_picture'],
            'total_points' => 0,
            'medals' => []
        ];
    }
    $groupedAwardees[$userId]['total_points'] += $awardee['points'];
    $groupedAwardees[$userId]['medals'][] = [
        'name' => $awardee['medal_name'],
        'description' => $awardee['medal_description'],
        'requirement' => $awardee['requirement'],
        'points' => $awardee['points'],
        'image' => $awardee['medal_image']
    ];
}

// Sort by total_points descending
usort($groupedAwardees, function($a, $b) {
    return $b['total_points'] <=> $a['total_points'];
});
?>

<?php include 'inc/navbar.php'; ?>

<style>
    /* Awardees Specific Styles */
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
        text-shadow: 0 4px 15px rgba(0, 212, 255, 0.3);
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
        background: linear-gradient(90deg, #00d4ff, #0099cc);
        border-radius: 2px;
    }

    .page-subtitle {
        font-size: 18px;
        color: #cccccc;
        font-weight: 400;
        margin-top: 20px;
        letter-spacing: 1px;
    }

    .awardees-table {
        width: 100%;
        border-collapse: collapse;
        background: transparent;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        margin-bottom: 20px;
    }

    .awardees-table th {
        background: linear-gradient(135deg, #00d4ff, #0099cc);
        color: #ffffff;
        padding: 15px;
        text-align: left;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 14px;
    }

    .awardees-table td {
        padding: 15px;
        border-bottom: none;
        color: #ffffff;
        vertical-align: middle;
    }

    .awardees-table tr:hover {
        background: rgba(0, 212, 255, 0.05);
    }

    .position {
        font-size: 18px;
        font-weight: 700;
        color: #666666;
        text-align: center;
        min-width: 60px;
    }

    .awardees-table tr:nth-child(1) .position { color: #FFD700; }
    .awardees-table tr:nth-child(2) .position { color: #C0C0C0; }
    .awardees-table tr:nth-child(3) .position { color: #CD7F32; }

    .profile-image {
        width: 50px;
        height: 50px;
        border-radius: 8px;
        object-fit: cover;
        transition: all 0.3s ease;
    }

    .profile-image:hover {
        box-shadow: 0 0 10px rgba(0, 212, 255, 0.3);
    }

    .profile-placeholder {
        font-size: 24px;
        color: #666666;
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: transparent;
    }

    .leader-name {
        font-size: 18px;
        font-weight: 600;
        color: #ffffff;
        letter-spacing: 1px;
    }

    .leader-rank {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .rank-founder {
        background: linear-gradient(135deg, #FFD700, #FFA500);
        color: #1a1a1a;
        box-shadow: 0 4px 15px rgba(255, 215, 0, 0.3);
    }

    .rank-cofounder {
        background: linear-gradient(135deg, #C0C0C0, #A0A0A0);
        color: #1a1a1a;
        box-shadow: 0 4px 15px rgba(192, 192, 192, 0.3);
    }

    .rank-leader {
        background: linear-gradient(135deg, #00d4ff, #0099cc);
        color: #ffffff;
        box-shadow: 0 4px 15px rgba(0, 212, 255, 0.3);
    }

    .rank-og {
        background: linear-gradient(135deg, #8A2BE2, #6A1B9A);
        color: #ffffff;
        box-shadow: 0 4px 15px rgba(138, 43, 226, 0.3);
    }

    .rank-icon-small {
        width: 20px;
        height: 20px;
        object-fit: cover;
        margin-right: 8px;
        border-radius: 4px;
    }

    .total-points {
        font-size: 18px;
        font-weight: 700;
        color: #FFD700;
        text-align: center;
    }

    .medals-container {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        overflow: visible;
        position: relative;
    }

    .medal-small {
        width: 30px;
        height: 30px;
        border-radius: 4px;
        object-fit: cover;
        transition: all 0.3s ease;
    }

    .medal-small:hover {
        box-shadow: 0 0 8px rgba(0, 212, 255, 0.3);
        transform: scale(1.1);
    }

    .medal-small-placeholder {
        font-size: 16px;
        color: #666666;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 4px;
        background: transparent;
    }

    /* Table Achievement */
    .table-achievement {
        font-size: 14px;
        color: #cccccc;
        line-height: 1.4;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 200px;
    }

    .table-achievement strong {
        color: #00d4ff;
        font-weight: 600;
    }

    .achievement-medals {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        align-items: center;
    }

    .achievement-medal {
        width: 24px;
        height: 24px;
        border-radius: 3px;
        object-fit: cover;
        transition: all 0.3s ease;
    }

    .achievement-medal:hover {
        transform: scale(1.2);
        box-shadow: 0 0 6px rgba(0, 212, 255, 0.4);
    }

    .achievement-medal-placeholder {
        font-size: 14px;
        color: #666666;
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 3px;
        background: transparent;
    }

    /* Sleek Tooltip Styles */
    .medal-tooltip {
        position: relative;
        display: inline-block;
    }

    .medal-tooltip .achievement-medal,
    .medal-tooltip .medal-small {
        cursor: pointer;
    }

    .tooltip-popup {
        position: fixed;
        background: rgba(0, 0, 0, 0.95);
        color: #ffffff;
        padding: 10px 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
        line-height: 1.4;
        z-index: 9999;
        opacity: 1;
        visibility: visible;
        transition: all 0.2s ease;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.4);
        border: 1px solid rgba(0, 212, 255, 0.4);
        max-width: 280px;
        word-wrap: break-word;
        white-space: normal;
        text-align: left;
        pointer-events: none;
    }

    /* Mobile tooltip adjustments */
    @media (max-width: 768px) {
        .tooltip-popup {
            font-size: 12px;
            padding: 8px 12px;
            max-width: 250px;
            border-radius: 6px;
        }
    }

    @media (max-width: 480px) {
        .tooltip-popup {
            font-size: 11px;
            padding: 6px 10px;
            max-width: 200px;
            border-radius: 4px;
        }
    }

    .no-achievement {
        color: #666666;
        font-style: italic;
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .main-container {
            max-width: 100%;
            padding: 30px 15px;
        }

        .page-title {
            font-size: 42px;
            letter-spacing: 2px;
        }

        .awardees-table th,
        .awardees-table td {
            padding: 12px;
        }
    }

    @media (max-width: 768px) {
        .main-container {
            padding: 20px 10px;
        }

        .page-header {
            margin-bottom: 30px;
        }

        .page-title {
            font-size: 32px;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }

        .page-title::after {
            width: 80px;
            height: 2px;
        }

        .page-subtitle {
            font-size: 16px;
            margin-top: 15px;
        }

        .awardees-table {
            font-size: 13px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .awardees-table th,
        .awardees-table td {
            padding: 8px 6px;
        }

        .position {
            font-size: 16px;
            min-width: 50px;
        }

        .profile-image,
        .profile-placeholder {
            width: 35px;
            height: 35px;
        }

        .leader-name {
            font-size: 15px;
            letter-spacing: 0.5px;
        }

        .leader-rank {
            padding: 4px 8px;
            font-size: 12px;
            gap: 6px;
        }

        .rank-icon-small {
            width: 16px;
            height: 16px;
        }

        .total-points {
            font-size: 16px;
        }

        .medal-small,
        .medal-small-placeholder,
        .achievement-medal,
        .achievement-medal-placeholder {
            width: 22px;
            height: 22px;
        }

        .table-achievement {
            font-size: 12px;
            max-width: 150px;
        }

        .floating-add-btn {
            bottom: 20px;
            right: 20px;
            width: 50px;
            height: 50px;
            font-size: 20px;
        }

        .modal-content {
            margin: 5% auto;
            padding: 20px;
            width: 95%;
            max-width: 450px;
        }

        .modal-title {
            font-size: 20px;
        }

        .form-label {
            font-size: 15px;
        }

        .search-input,
        .form-select {
            font-size: 15px;
            padding: 10px 12px;
        }

        .option {
            padding: 10px 12px;
            font-size: 14px;
        }

        .medal-tag {
            font-size: 12px;
            padding: 4px 8px;
        }

        .submit-btn {
            padding: 12px;
            font-size: 15px;
        }
    }

    @media (max-width: 480px) {
        .main-container {
            padding: 15px 8px;
        }

        .page-title {
            font-size: 24px;
            letter-spacing: 1px;
        }

        .page-subtitle {
            font-size: 14px;
        }

        .awardees-table {
            overflow-x: auto;
            display: block;
            white-space: nowrap;
            font-size: 12px;
            border-radius: 8px;
        }

        .awardees-table thead,
        .awardees-table tbody,
        .awardees-table th,
        .awardees-table td,
        .awardees-table tr {
            display: block;
        }

        .awardees-table thead tr {
            position: absolute;
            top: -9999px;
            left: -9999px;
        }

        .awardees-table tr {
            border: 1px solid rgba(0, 212, 255, 0.1);
            border-radius: 8px;
            margin-bottom: 10px;
            padding: 10px;
            background: rgba(255, 255, 255, 0.02);
        }

        .awardees-table td {
            border: none;
            position: relative;
            padding: 6px 10px 6px 50%;
            white-space: normal;
            text-align: left;
            min-height: 30px;
            display: flex;
            align-items: center;
        }

        .awardees-table td:before {
            content: attr(data-label);
            position: absolute;
            left: 10px;
            width: 45%;
            padding-right: 10px;
            white-space: nowrap;
            font-weight: 600;
            color: #00d4ff;
            font-size: 11px;
            text-transform: uppercase;
        }

        .awardees-table td:nth-child(1):before { content: "Position"; }
        .awardees-table td:nth-child(2):before { content: "Profile"; }
        .awardees-table td:nth-child(3):before { content: "Name"; }
        .awardees-table td:nth-child(4):before { content: "Rank"; }
        .awardees-table td:nth-child(5):before { content: "Points"; }
        .awardees-table td:nth-child(6):before { content: "Medals"; }

        .position {
            font-size: 14px;
            min-width: auto;
            justify-content: flex-start;
        }

        .profile-image,
        .profile-placeholder {
            width: 30px;
            height: 30px;
        }

        .leader-name {
            font-size: 14px;
        }

        .leader-rank {
            padding: 3px 6px;
            font-size: 11px;
        }

        .rank-icon-small {
            width: 14px;
            height: 14px;
        }

        .total-points {
            font-size: 14px;
        }

        .achievement-medal,
        .achievement-medal-placeholder {
            width: 18px;
            height: 18px;
        }

        .table-achievement {
            font-size: 11px;
            max-width: none;
        }

        .floating-add-btn {
            bottom: 15px;
            right: 15px;
            width: 45px;
            height: 45px;
            font-size: 18px;
        }

        .modal-content {
            margin: 2% auto;
            padding: 15px;
            width: 98%;
            max-width: none;
        }

        .modal-header {
            margin-bottom: 15px;
            padding-bottom: 10px;
        }

        .modal-title {
            font-size: 18px;
        }

        .close-btn {
            font-size: 24px;
            width: 25px;
            height: 25px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-label {
            font-size: 14px;
            margin-bottom: 6px;
        }

        .search-input {
            font-size: 14px;
            padding: 8px 10px;
        }

        .dropdown-options {
            max-height: 150px;
        }

        .option {
            padding: 8px 10px;
            font-size: 13px;
        }

        .selected-medals {
            padding: 6px;
            min-height: 35px;
        }

        .medal-tag {
            font-size: 11px;
            padding: 3px 6px;
            gap: 4px;
        }

        .submit-btn {
            padding: 10px;
            font-size: 14px;
        }

        .error-message {
            padding: 8px;
            font-size: 13px;
        }
    }

    @media (max-width: 360px) {
        .main-container {
            padding: 10px 5px;
        }

        .page-title {
            font-size: 20px;
            letter-spacing: 0.5px;
        }

        .page-subtitle {
            font-size: 12px;
        }

        .awardees-table td {
            padding: 4px 8px 4px 40%;
            font-size: 11px;
        }

        .awardees-table td:before {
            font-size: 10px;
            left: 8px;
            width: 35%;
        }

        .position {
            font-size: 12px;
        }

        .profile-image,
        .profile-placeholder {
            width: 25px;
            height: 25px;
        }

        .leader-name {
            font-size: 12px;
        }

        .leader-rank {
            padding: 2px 4px;
            font-size: 10px;
        }

        .rank-icon-small {
            width: 12px;
            height: 12px;
        }

        .total-points {
            font-size: 12px;
        }

        .achievement-medal,
        .achievement-medal-placeholder {
            width: 16px;
            height: 16px;
        }

        .floating-add-btn {
            bottom: 10px;
            right: 10px;
            width: 40px;
            height: 40px;
            font-size: 16px;
        }

        .modal-content {
            padding: 10px;
        }

        .modal-title {
            font-size: 16px;
        }

        .form-label {
            font-size: 13px;
        }

        .search-input {
            font-size: 13px;
            padding: 6px 8px;
        }

        .option {
            padding: 6px 8px;
            font-size: 12px;
        }

        .medal-tag {
            font-size: 10px;
            padding: 2px 4px;
        }

        .submit-btn {
            padding: 8px;
            font-size: 13px;
        }
    }

    /* Floating Add Button */
    .floating-add-btn {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #00d4ff, #0099cc);
        border: none;
        border-radius: 50%;
        color: white;
        font-size: 24px;
        cursor: pointer;
        box-shadow: 0 4px 15px rgba(0, 212, 255, 0.4);
        transition: all 0.3s ease;
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;
        display: none;
    }

    .floating-add-btn:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 20px rgba(0, 212, 255, 0.6);
    }

    .floating-add-btn:active {
        transform: scale(0.95);
    }

    /* Modal Styles */
    .modal {
        display: none;
        position: fixed;
        z-index: 10000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.7);
        backdrop-filter: blur(5px);
    }

    .modal-content {
        background: linear-gradient(135deg, #1a1a1a, #2a2a2a);
        margin: 10% auto;
        padding: 30px;
        border: 1px solid rgba(0, 212, 255, 0.3);
        border-radius: 12px;
        width: 90%;
        max-width: 500px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
        animation: modalFadeIn 0.3s ease-out;
    }

    @keyframes modalFadeIn {
        from { opacity: 0; transform: scale(0.9); }
        to { opacity: 1; transform: scale(1); }
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        border-bottom: 1px solid rgba(0, 212, 255, 0.2);
        padding-bottom: 15px;
    }

    .modal-title {
        color: #ffffff;
        font-size: 24px;
        font-weight: 600;
        margin: 0;
    }

    .close-btn {
        background: none;
        border: none;
        color: #cccccc;
        font-size: 28px;
        cursor: pointer;
        padding: 0;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: all 0.2s ease;
    }

    .close-btn:hover {
        background: rgba(255, 255, 255, 0.1);
        color: #ffffff;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        color: #ffffff;
        font-weight: 500;
        margin-bottom: 8px;
        font-size: 16px;
    }

    .form-select {
        width: 100%;
        padding: 12px 15px;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(0, 212, 255, 0.3);
        border-radius: 8px;
        color: #ffffff;
        font-size: 16px;
        transition: all 0.3s ease;
    }

    .form-select:focus {
        outline: none;
        border-color: #00d4ff;
        box-shadow: 0 0 0 2px rgba(0, 212, 255, 0.2);
        background: rgba(255, 255, 255, 0.15);
    }

    .form-select option {
        background: #2a2a2a;
        color: #ffffff;
    }

    .submit-btn {
        width: 100%;
        padding: 15px;
        background: linear-gradient(135deg, #00d4ff, #0099cc);
        border: none;
        border-radius: 8px;
        color: white;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 10px;
    }

    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0, 212, 255, 0.4);
    }

    .submit-btn:active {
        transform: scale(0.98);
    }

    .error-message {
        background: rgba(255, 0, 0, 0.1);
        border: 1px solid rgba(255, 0, 0, 0.3);
        color: #ff6b6b;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-weight: 500;
    }

    /* Responsive Modal */
    @media (max-width: 768px) {
        .modal-content {
            margin: 5% auto;
            padding: 20px;
            width: 95%;
        }

        .modal-title {
            font-size: 20px;
        }
    }

    /* Custom Searchable Dropdown Styles */
    .custom-dropdown {
        position: relative;
        width: 100%;
    }

    .search-input {
        width: 100%;
        padding: 12px 15px;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(0, 212, 255, 0.3);
        border-radius: 8px;
        color: #ffffff;
        font-size: 16px;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .search-input:focus {
        outline: none;
        border-color: #00d4ff;
        box-shadow: 0 0 0 2px rgba(0, 212, 255, 0.2);
        background: rgba(255, 255, 255, 0.15);
    }

    .search-input::placeholder {
        color: #cccccc;
    }

    .dropdown-options {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: rgba(42, 42, 42, 0.95);
        border: 1px solid rgba(0, 212, 255, 0.3);
        border-radius: 8px;
        max-height: 200px;
        overflow-y: auto;
        z-index: 10001;
        display: none;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.5);
    }

    .dropdown-options.show {
        display: block;
    }

    .option {
        padding: 12px 15px;
        color: #ffffff;
        cursor: pointer;
        transition: background 0.2s ease;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .option:hover,
    .option.selected {
        background: rgba(0, 212, 255, 0.2);
    }

    .option:last-child {
        border-bottom: none;
    }

    .selected-medals {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 10px;
        min-height: 40px;
        padding: 8px;
        border: 1px solid rgba(0, 212, 255, 0.3);
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.05);
    }

    .medal-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        background: linear-gradient(135deg, #00d4ff, #0099cc);
        color: white;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
    }

    .medal-tag .remove-tag {
        cursor: pointer;
        font-weight: bold;
        margin-left: 4px;
        opacity: 0.8;
        transition: opacity 0.2s ease;
    }

    .medal-tag .remove-tag:hover {
        opacity: 1;
    }

    .dropdown-options .option.disabled {
        opacity: 0.5;
        pointer-events: none;
        background: rgba(255, 255, 255, 0.1);
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tooltips = document.querySelectorAll('.medal-tooltip');

    tooltips.forEach(tooltip => {
        let tooltipEl = null;
        let isMobile = window.innerWidth <= 768;

        // Use touch events on mobile, mouse events on desktop
        if (isMobile) {
            tooltip.addEventListener('touchstart', function(e) {
                e.preventDefault();
                showTooltip(this);
            });

            // Hide tooltip when touching elsewhere
            document.addEventListener('touchstart', function(e) {
                if (!tooltip.contains(e.target) && tooltipEl) {
                    hideTooltip();
                }
            });
        } else {
            tooltip.addEventListener('mouseenter', function(e) {
                showTooltip(this);
            });

            tooltip.addEventListener('mouseleave', function(e) {
                hideTooltip();
            });
        }

        function showTooltip(element) {
            const tooltipText = element.getAttribute('data-tooltip');
            const rect = element.getBoundingClientRect();

            // Remove existing tooltip
            if (tooltipEl) {
                document.body.removeChild(tooltipEl);
            }

            // Create tooltip element
            tooltipEl = document.createElement('div');
            tooltipEl.className = 'tooltip-popup';
            tooltipEl.innerHTML = tooltipText.replace(/\n/g, '<br>');
            document.body.appendChild(tooltipEl);

            // Position tooltip
            const tooltipRect = tooltipEl.getBoundingClientRect();
            let top, left;

            if (isMobile) {
                // On mobile, position above or below based on available space
                const spaceAbove = rect.top;
                const spaceBelow = window.innerHeight - rect.bottom;

                if (spaceAbove > spaceBelow && spaceAbove > tooltipRect.height + 20) {
                    // Position above
                    top = rect.top - tooltipRect.height - 10;
                } else {
                    // Position below
                    top = rect.bottom + 10;
                }

                // Center horizontally
                left = rect.left + (rect.width / 2) - (tooltipRect.width / 2);
            } else {
                // Desktop positioning
                top = rect.top - tooltipRect.height - 10;
                if (top < 10) {
                    top = rect.bottom + 10;
                }
                left = rect.left + (rect.width / 2) - (tooltipRect.width / 2);
            }

            // Adjust horizontal position to keep on screen
            left = Math.max(10, Math.min(left, window.innerWidth - tooltipRect.width - 10));

            tooltipEl.style.left = left + 'px';
            tooltipEl.style.top = top + 'px';
        }

        function hideTooltip() {
            if (tooltipEl) {
                document.body.removeChild(tooltipEl);
                tooltipEl = null;
            }
        }
    });

    // Update mobile detection on resize
    window.addEventListener('resize', function() {
        const wasMobile = window.innerWidth <= 768;
        const isMobileNow = window.innerWidth <= 768;

        if (wasMobile !== isMobileNow) {
            location.reload(); // Simple way to rebind events
        }
    });

    // Hide tooltips on scroll
    window.addEventListener('scroll', function() {
        const tooltips = document.querySelectorAll('.tooltip-popup');
        tooltips.forEach(tooltip => {
            if (tooltip.parentNode) {
                tooltip.parentNode.removeChild(tooltip);
            }
        });
    });
});

// Modal functionality
function openModal() {
    document.getElementById('addAwardModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('addAwardModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('addAwardModal');
    if (event.target === modal) {
        closeModal();
    }
}

// Custom Searchable Dropdown Functionality
document.addEventListener('DOMContentLoaded', function() {
    // Initialize dropdowns
    initializeDropdown('user-dropdown', 'user_id_hidden', false);
    initializeDropdown('medal-dropdown', 'medal_ids_hidden', true);
});

function initializeDropdown(dropdownId, hiddenInputId, isMultiple = false) {
    const dropdown = document.getElementById(dropdownId);
    const searchInput = dropdown.querySelector('.search-input');
    const optionsContainer = dropdown.querySelector('.dropdown-options');
    const hiddenInput = document.getElementById(hiddenInputId);
    const options = Array.from(optionsContainer.querySelectorAll('.option'));

    let selectedValues = [];

    // Toggle dropdown on input click
    searchInput.addEventListener('click', function() {
        optionsContainer.classList.add('show');
    });

    // Filter options on input
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        let hasResults = false;

        options.forEach(option => {
            const text = option.textContent.toLowerCase();
            const isSelected = selectedValues.includes(option.getAttribute('data-value'));
            
            if (text.includes(searchTerm) && (!isMultiple || !isSelected)) {
                option.style.display = 'block';
                hasResults = true;
            } else {
                option.style.display = 'none';
            }
        });

        // Show no results message if needed
        let noResults = optionsContainer.querySelector('.no-results');
        if (!hasResults && !noResults) {
            noResults = document.createElement('div');
            noResults.className = 'no-results';
            noResults.textContent = 'No results found';
            optionsContainer.appendChild(noResults);
        } else if (hasResults && noResults) {
            noResults.remove();
        }
    });

    // Select option
    options.forEach(option => {
        option.addEventListener('click', function() {
            const value = this.getAttribute('data-value');
            const name = this.getAttribute('data-name');
            const points = this.getAttribute('data-points');

            if (isMultiple) {
                if (!selectedValues.includes(value)) {
                    selectedValues.push(value);
                    addMedalTag(value, name, points);
                    updateHiddenInput();
                    this.classList.add('disabled');
                }
                // Keep dropdown open for multiple selections
            } else {
                searchInput.value = this.textContent;
                hiddenInput.value = value;
                optionsContainer.classList.remove('show');
                
                // Remove selected class from all options
                options.forEach(opt => opt.classList.remove('selected'));
                this.classList.add('selected');
            }
        });
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!dropdown.contains(e.target)) {
            optionsContainer.classList.remove('show');
        }
    });

    // Prevent form submission on enter in search input
    searchInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
        }
    });

    function addMedalTag(value, name, points) {
        const selectedContainer = document.getElementById('selected-medals');
        const placeholder = selectedContainer.querySelector('.medals-placeholder');
        if (placeholder) placeholder.style.display = 'none';
        
        const tag = document.createElement('div');
        tag.className = 'medal-tag';
        tag.setAttribute('data-value', value);
        tag.innerHTML = `
            <span>${name} (${points} pts)</span>
            <span class="remove-tag" onclick="removeMedalTag('${value}')">&times;</span>
        `;
        selectedContainer.appendChild(tag);
    }

    function updateHiddenInput() {
        hiddenInput.value = selectedValues.join(',');
    }

    // Make functions global for tag removal
    window.removeMedalTag = function(value) {
        selectedValues = selectedValues.filter(v => v !== value);
        updateHiddenInput();
        
        // Remove tag from UI
        const tag = document.querySelector(`.medal-tag[data-value="${value}"]`);
        if (tag) tag.remove();
        
        // Re-enable option in dropdown
        const option = optionsContainer.querySelector(`.option[data-value="${value}"]`);
        if (option) option.classList.remove('disabled');
        
        // Show placeholder if no medals selected
        const selectedContainer = document.getElementById('selected-medals');
        const placeholder = selectedContainer.querySelector('.medals-placeholder');
        if (placeholder && selectedValues.length === 0) {
            placeholder.style.display = 'block';
        }
    };
}

// Form validation
document.getElementById('addAwardForm').addEventListener('submit', function(e) {
    const userHidden = document.getElementById('user_id_hidden');
    const medalHidden = document.getElementById('medal_ids_hidden');
    
    if (!userHidden.value) {
        e.preventDefault();
        alert('Please select a user to award medals to.');
        return false;
    }
    
    if (!medalHidden.value) {
        e.preventDefault();
        alert('Please select at least one medal to award. You can select multiple medals at once.');
        return false;
    }
});
</script>

<div class="main-container">
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-trophy"></i>
            Awardees
        </h1>
        <p class="page-subtitle">Members Who Have Earned Medals</p>
    </div>

    <?php if (!empty($groupedAwardees)): ?>
        <table class="awardees-table">
            <thead>
                <tr>
                    <th>Position</th>
                    <th>Profile</th>
                    <th>Name</th>
                    <th>Rank</th>
                    <th>Total Points</th>
                    <th>Medals</th>
                </tr>
            </thead>
            <tbody>
                <?php $position = 1; foreach ($groupedAwardees as $awardee): ?>
                    <tr>
                        <td class="position">#<?php echo $position++; ?></td>
                        <td>
                            <?php if (!empty($awardee['profile_picture']) && file_exists('../images/profile_picture/' . $awardee['profile_picture'])): ?>
                                <img src="../images/profile_picture/<?php echo htmlspecialchars($awardee['profile_picture']); ?>" 
                                     alt="Profile" 
                                     class="profile-image">
                            <?php else: ?>
                                <i class="fas fa-user profile-placeholder"></i>
                            <?php endif; ?>
                        </td>
                        <td class="leader-name"><?php echo htmlspecialchars($awardee['name']); ?></td>
                        <td>
                            <div class="leader-rank <?php echo getRankColorClass($awardee['rank']); ?>">
                                <img src="../images/rank_icon/<?php echo htmlspecialchars($awardee['rank_icon']); ?>" alt="Rank" class="rank-icon-small">
                                <?php echo formatRankDisplay($awardee['rank']); ?>
                            </div>
                        </td>
                        <td class="total-points"><?php echo htmlspecialchars($awardee['total_points']); ?></td>
                        <td>
                            <?php if (!empty($awardee['medals'])): ?>
                                <div class="table-achievement">
                                    <div class="achievement-medals">
                                        <?php foreach ($awardee['medals'] as $medal): ?>
                                            <?php if (!empty($medal['image']) && file_exists('../images/medals/' . $medal['image'])): ?>
                                                <div class="medal-tooltip" data-tooltip="<?php echo htmlspecialchars($medal['name'] . ' (' . $medal['points'] . ' points): ' . $medal['description'] . ' (Requirement: ' . $medal['requirement'] . ')'); ?>">
                                                    <img src="../images/medals/<?php echo htmlspecialchars($medal['image']); ?>"
                                                         alt="<?php echo htmlspecialchars($medal['name']); ?>"
                                                         class="achievement-medal">
                                                </div>
                                            <?php else: ?>
                                                <div class="medal-tooltip" data-tooltip="<?php echo htmlspecialchars($medal['name'] . ' (' . $medal['points'] . ' points): ' . $medal['description'] . ' (Requirement: ' . $medal['requirement'] . ')'); ?>">
                                                    <i class="fas fa-medal achievement-medal-placeholder"></i>
                                                </div>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php else: ?>
                                <span class="no-achievement">No Achievement</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-trophy"></i>
            </div>
            <h2 class="empty-title">No Awardees Yet</h2>
            <p class="empty-message">The awardees list is waiting for its first medal recipients!</p>
        </div>
    <?php endif; ?>
</div>

<!-- Floating Add Button -->
<button class="floating-add-btn" onclick="openModal()" title="Add Multiple Awards">
    <i class="fas fa-plus"></i>
</button>

<!-- Add Award Modal -->
<div id="addAwardModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 class="modal-title">
                <i class="fas fa-trophy"></i>
                Add Multiple Awards
            </h2>
            <p style="color: #cccccc; font-size: 14px; margin: 5px 0 0 0; font-weight: 400;">
                Award multiple medals to a user in one action
            </p>
            <button class="close-btn" onclick="closeModal()">&times;</button>
        </div>
        
        <?php if (isset($error)): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-triangle"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="" id="addAwardForm">
            <div class="form-group">
                <label for="user_search" class="form-label">
                    <i class="fas fa-user"></i>
                    Select User
                </label>
                <div id="user-dropdown" class="custom-dropdown">
                    <input type="text" id="user_search" class="search-input" placeholder="Search and select a user..." autocomplete="off">
                    <input type="hidden" name="user_id" id="user_id_hidden" required>
                    <div class="dropdown-options">
                        <?php foreach ($allUsers as $user): ?>
                            <div class="option" data-value="<?php echo $user['id']; ?>">
                                <?php echo htmlspecialchars($user['name'] . ' (' . $user['rank'] . ')'); ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            
            <div class="form-group">
                <label for="medal_search" class="form-label">
                    <i class="fas fa-medal"></i>
                    Select Medals (Multiple)
                </label>
                <div id="selected-medals" class="selected-medals">
                    <small class="medals-placeholder" style="color: #cccccc; font-size: 12px; display: block; padding: 8px 0;">
                        <i class="fas fa-info-circle"></i> Select multiple medals from the dropdown below. Click × to remove selected medals.
                    </small>
                </div>
                <div id="medal-dropdown" class="custom-dropdown">
                    <input type="text" id="medal_search" class="search-input" placeholder="Search and select medals..." autocomplete="off">
                    <input type="hidden" name="medal_ids" id="medal_ids_hidden">
                    <div class="dropdown-options">
                        <?php foreach ($allMedals as $medal): ?>
                            <div class="option" data-value="<?php echo $medal['id']; ?>" data-name="<?php echo htmlspecialchars($medal['medal_name']); ?>" data-points="<?php echo $medal['points']; ?>">
                                <?php echo htmlspecialchars($medal['medal_name'] . ' (' . $medal['points'] . ' points)'); ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            
            <button type="submit" name="add_award" class="submit-btn">
                <i class="fas fa-plus"></i>
                Add Awards
            </button>
        </form>
    </div>
</div>

</body>
</html>
