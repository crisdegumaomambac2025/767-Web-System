<?php
$page_title = 'Members';
include_once 'config/database.php';

// Get all users data and group by rank
$membersData = getAllUsers($pdo);
$totalMembers = count($membersData);
$activeMembers = count(array_filter($membersData, function($member) {
    return $member['status'] === 'Active';
}));
$semiActiveMembers = count(array_filter($membersData, function($member) {
    return $member['status'] === 'Semi-active';
}));
$inactiveMembers = count(array_filter($membersData, function($member) {
    return $member['status'] === 'In-active';
}));
$totalGamesPlayed = getTotalGamesCount($pdo);

// Group members by rank
$membersByRank = [
    'Founder' => [],
    'Co-Founder' => [],
    'Leader' => [],
    'OG' => []
];

foreach ($membersData as $member) {
    $membersByRank[$member['rank']][] = $member;
}

// Function to get status color class (simplified for awardees data)
function getStatusColorClass($status) {
    switch ($status) {
        case 'Active':
            return 'status-active';
        case 'Semi-active':
            return 'status-semi-active';
        case 'In-active':
            return 'status-in-active';
        default:
            return 'status-in-active';
    }
}

// Function to get status icon
function getStatusIcon($rank) {
    // All awardees members are active
    return 'fas fa-circle';
}
?>

<?php include 'inc/navbar.php'; ?>

<style>
    /* Members List Specific Styles */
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
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        min-width: 120px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
    }

    .stat-number {
        font-size: 32px;
        font-weight: 700;
        color: #00d4ff;
        margin-bottom: 5px;
    }

    .stat-label {
        font-size: 14px;
        color: #cccccc;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 500;
    }

    .stat-card-active .stat-number {
        color: #28a745;
    }

    .stat-card-semi-active .stat-number {
        color: #ffc107;
    }

    .stat-card-in-active .stat-number {
        color: #dc3545;
    }

    .rank-section {
        margin-bottom: 60px;
    }

    .rank-header {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 30px;
        padding-bottom: 15px;
        border-bottom: 2px solid #404040;
    }

    .rank-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: #ffffff;
    }

    .rank-founder-icon {
        background: linear-gradient(135deg, #FFD700, #FFA500);
    }

    .rank-cofounder-icon {
        background: linear-gradient(135deg, #C0C0C0, #A0A0A0);
    }

    .rank-leader-icon {
        background: linear-gradient(135deg, #00d4ff, #0099cc);
    }

    .rank-og-icon {
        background: linear-gradient(135deg, #8A2BE2, #6A1B9A);
    }

    .rank-icon-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 8px;
    }

    .rank-title {
        font-size: 32px;
        font-weight: 700;
        color: #ffffff;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin: 0;
    }

    .rank-count {
        font-size: 18px;
        color: #cccccc;
        margin-left: auto;
        background: rgba(0, 212, 255, 0.1);
        padding: 8px 16px;
        border-radius: 20px;
        border: 1px solid #00d4ff;
    }

    .rank-table-card {
        background: linear-gradient(135deg, #2a2a2a 0%, #1f1f1f 100%);
        border: 1px solid #404040;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        margin-bottom: 20px;
    }

    .members-table {
        width: 100%;
        border-collapse: collapse;
        color: #ffffff;
    }

    .members-table thead {
        background: linear-gradient(135deg, #333333 0%, #262626 100%);
    }

    .members-table th {
        padding: 15px 12px;
        text-align: left;
        font-weight: 600;
        font-size: 14px;
        color: #cccccc;
        text-transform: uppercase;
        letter-spacing: 1px;
        border-bottom: 2px solid #404040;
    }

    .members-table tbody tr {
        border-bottom: 1px solid #333333;
        transition: background-color 0.3s ease;
    }

    .members-table tbody tr:hover {
        background-color: rgba(0, 212, 255, 0.05);
    }

    .members-table tbody tr:last-child {
        border-bottom: none;
    }

    .members-table td {
        padding: 15px 12px;
        vertical-align: middle;
    }

    /* Column widths */
    .avatar-col { width: 80px; text-align: center; }
    .name-col { min-width: 200px; }
    .rank-col { width: 120px; }
    .status-col { width: 100px; }
    .joined-col { width: 120px; }
    .achievement-col { min-width: 200px; }

    /* Table Avatar */
    .table-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        overflow: hidden;
        border: 2px solid #404040;
        margin: 0 auto;
        background: #1a1a1a;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .members-table tbody tr:hover .table-avatar {
        border-color: #00d4ff;
        box-shadow: 0 0 10px rgba(0, 212, 255, 0.3);
    }

    .table-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .table-avatar-placeholder {
        font-size: 20px;
        color: #666666;
    }

    /* Table Member Name */
    .table-member-name {
        font-size: 16px;
        font-weight: 600;
        color: #ffffff;
        margin-bottom: 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 180px;
    }

    /* Table Rank */
    .table-member-rank {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 1px;
        white-space: nowrap;
    }

    /* Table Status */
    .table-member-status {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 1px;
        white-space: nowrap;
    }

    .status-active {
        background-color: #28a745;
        color: #ffffff;
    }

    .status-semi-active {
        background-color: #ffc107;
        color: #000000;
    }

    .status-in-active {
        background-color: #dc3545;
        color: #ffffff;
    }

    /* Table Join Date */
    .table-join-date {
        font-size: 12px;
        color: #888888;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .table-rank-icon {
        width: 16px;
        height: 16px;
        object-fit: cover;
        margin-right: 6px;
        border-radius: 2px;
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

    .medal-tooltip:hover::after,
    .medal-tooltip:not(:hover)::after,
    .medal-tooltip:hover::before,
    .medal-tooltip:not(:hover)::before {
        display: none;
    }

    .no-achievement {
        color: #666666;
        font-style: italic;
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
    @media (max-width: 1024px) {
        .main-container {
            max-width: 1000px;
            padding: 30px 15px;
        }

        .page-title {
            font-size: 40px;
        }

        .rank-title {
            font-size: 28px;
        }

        .members-table th,
        .members-table td {
            padding: 12px;
        }

        .stat-card {
            padding: 18px;
        }
    }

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

        .rank-table-card {
            /* overflow-x: auto; removed to disable horizontal scrolling */
        }

        .members-table {
            min-width: auto;
        }

        .members-table thead {
            display: none;
        }

        .members-table tr {
            display: block;
            border: 1px solid #333;
            margin-bottom: 10px;
            padding: 10px;
            background: rgba(42, 42, 42, 0.8);
        }

        .members-table td {
            display: flex;
            align-items: center;
            border: none;
            padding: 5px 0;
            text-align: left;
        }

        .members-table td::before {
            content: attr(data-label) ": ";
            font-weight: bold;
            color: #00d4ff;
            flex: 0 0 120px;
        }

        .members-table th,
        .members-table td {
            padding: 10px 8px;
        }

        .avatar-col { width: 60px; }
        .name-col { min-width: 150px; }
        .rank-col { width: 100px; }
        .status-col { width: 80px; }
        .joined-col { width: 100px; }
        .achievement-col { min-width: 150px; }

        .table-avatar {
            width: 40px;
            height: 40px;
        }

        .table-avatar-placeholder {
            font-size: 16px;
        }

        .table-member-name {
            font-size: 14px;
        }

        .table-avatar {
            display: inline-flex;
            width: 30px;
            height: 30px;
            margin-left: 10px;
            vertical-align: middle;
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

        .members-table {
            min-width: 500px;
        }

        .members-table th,
        .members-table td {
            padding: 8px 6px;
            font-size: 12px;
        }

        .rank-title {
            font-size: 20px;
        }

        .rank-count {
            font-size: 12px;
        }

        .table-member-name {
            font-size: 13px;
        }

        .table-achievement {
            font-size: 12px;
        }

        .achievement-medal {
            width: 20px;
            height: 20px;
        }

        .achievement-medal-placeholder {
            font-size: 12px;
            width: 20px;
            height: 20px;
        }
    }

    @media (max-width: 320px) {
        .main-container {
            padding: 10px 5px;
        }

        .page-title {
            font-size: 20px;
            letter-spacing: 1px;
        }

        .page-subtitle {
            font-size: 14px;
        }

        .stats-bar {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .stat-card {
            min-width: 80px;
            padding: 10px;
            max-width: none;
        }

        .stat-number {
            font-size: 24px;
        }

        .stat-label {
            font-size: 12px;
        }

        .rank-title {
            font-size: 20px;
            white-space: nowrap;
        }

        .rank-count {
            white-space: nowrap;
        }

        .rank-icon {
            width: 40px;
            height: 40px;
            font-size: 18px;
        }

        .members-table tr {
            padding: 10px;
            margin-bottom: 10px;
        }

        .members-table td:before {
            width: 100px;
            font-size: 12px;
        }

        .achievement-medals {
            margin-left: 100px;
        }

        .table-avatar {
            width: 30px;
            height: 30px;
        }

        .table-avatar-placeholder {
            font-size: 14px;
        }

        .table-member-name {
            font-size: 12px;
        }

        .table-member-rank,
        .table-member-status {
            font-size: 11px;
            padding: 3px 6px;
        }

        .table-join-date {
            font-size: 11px;
        }

        .table-achievement {
            font-size: 11px;
        }

        .achievement-medal {
            width: 16px;
            height: 16px;
        }

        .achievement-medal-placeholder {
            font-size: 10px;
            width: 16px;
            height: 16px;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tooltips = document.querySelectorAll('.medal-tooltip');

    tooltips.forEach(tooltip => {
        let tooltipEl = null;

        tooltip.addEventListener('mouseenter', function(e) {
            const tooltipText = this.getAttribute('data-tooltip');
            const rect = this.getBoundingClientRect();

            // Create tooltip element
            tooltipEl = document.createElement('div');
            tooltipEl.className = 'tooltip-popup';
            tooltipEl.textContent = tooltipText;
            document.body.appendChild(tooltipEl);

            // Position tooltip above the element
            const tooltipRect = tooltipEl.getBoundingClientRect();
            let top = rect.top - tooltipRect.height - 10; // Position above with 10px gap
            let left = rect.left + (rect.width / 2) - (tooltipRect.width / 2);

            // Adjust if tooltip would go off the top
            if (top < 10) {
                top = rect.bottom + 10; // Position below if not enough space above
            }

            // Adjust horizontal position to keep on screen
            left = Math.max(10, Math.min(left, window.innerWidth - tooltipRect.width - 10));

            tooltipEl.style.left = left + 'px';
            tooltipEl.style.top = top + 'px';
        });

        tooltip.addEventListener('mouseleave', function(e) {
            if (tooltipEl) {
                document.body.removeChild(tooltipEl);
                tooltipEl = null;
            }
        });
    });
});
</script>

<div class="main-container">
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-users"></i>
            Members
        </h1>
        <p class="page-subtitle">Meet Our Gaming Community</p>
    </div>

    <?php if (!empty($membersData)): ?>
        <div class="stats-bar">
            <div class="stat-card">
                <div class="stat-number"><?php echo $totalMembers; ?></div>
                <div class="stat-label">Total Members</div>
            </div>
            <div class="stat-card stat-card-active">
                <div class="stat-number"><?php echo $activeMembers; ?></div>
                <div class="stat-label">Active</div>
            </div>
            <div class="stat-card stat-card-semi-active">
                <div class="stat-number"><?php echo $semiActiveMembers; ?></div>
                <div class="stat-label">Semi-active</div>
            </div>
            <div class="stat-card stat-card-in-active">
                <div class="stat-number"><?php echo $inactiveMembers; ?></div>
                <div class="stat-label">In-active</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $totalGamesPlayed; ?></div>
                <div class="stat-label">Games Played</div>
            </div>
        </div>

    <?php if (!empty($membersData)): ?>
    <?php
    $rankOrder = ['Founder', 'Co-Founder', 'Leader', 'OG'];
    ?>

        <?php foreach ($rankOrder as $rank): ?>
            <?php if (!empty($membersByRank[$rank])): ?>
                <div class="rank-section">
                    <div class="rank-header">
                        <div class="rank-icon rank-<?php echo strtolower(str_replace('-', '', $rank)); ?>-icon">
                            <img src="images/rank_icon/<?php echo htmlspecialchars($membersByRank[$rank][0]['rank_icon']); ?>" alt="<?php echo $rank; ?>" class="rank-icon-img">
                        </div>
                        <h2 class="rank-title"><?php echo $rank; ?>s</h2>
                        <div class="rank-count"><?php echo count($membersByRank[$rank]); ?> member<?php echo count($membersByRank[$rank]) !== 1 ? 's' : ''; ?></div>
                    </div>                    <div class="rank-table-card">
                        <table class="members-table">
                            <thead>
                                <tr>
                                    <th class="avatar-col">Avatar</th>
                                    <th class="name-col">Member Name</th>
                                    <th class="rank-col">Rank</th>
                                    <th class="status-col">Status</th>
                                    <th class="joined-col">Joined</th>
                                    <th class="achievement-col">Achievement</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($membersByRank[$rank] as $member): ?>
                                    <tr class="member-row">
                                        <td data-label="Avatar" class="avatar-cell">
                                            <div class="table-avatar">
                                                <?php
                                                // Get all user achievements for medals display
                                                $userAchievements = getUserAchievements($pdo, $member['id']);
                                                $profileImage = !empty($member['profile_picture']) ? $member['profile_picture'] : null;
                                                // Always display user profile from users table and profile_picture folder
                                                if ($profileImage && file_exists('images/profile_picture/' . $profileImage)) {
                                                    echo '<img src="images/profile_picture/' . htmlspecialchars($profileImage) . '" alt="' . htmlspecialchars($member['name']) . '">';
                                                } else {
                                                    echo '<i class="fas fa-user table-avatar-placeholder"></i>';
                                                }
                                                ?>
                                            </div>
                                        </td>
                                        <td data-label="Member Name" class="name-cell">
                                            <div class="table-member-name">
                                                <?php echo htmlspecialchars($member['name']); ?>
                                                <?php if (isset($member['special_role'])): ?>
                                                    <?php if ($member['special_role'] === 'Owner'): ?>
                                                        <div class="medal-tooltip" data-tooltip="Owner">
                                                            <i class="fas fa-crown" style="color: yellow; margin-left: 5px;"></i>
                                                        </div>
                                                    <?php elseif ($member['special_role'] === 'Co-Owner'): ?>
                                                        <div class="medal-tooltip" data-tooltip="Co-Owner">
                                                            <i class="fas fa-crown" style="color: silver; margin-left: 5px;"></i>
                                                        </div>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td data-label="Rank" class="rank-cell">
                                            <div class="table-member-rank <?php echo getRankColorClass($member['rank']); ?>">
                                                <img src="images/rank_icon/<?php echo htmlspecialchars($member['rank_icon']); ?>" alt="Rank" class="table-rank-icon">
                                                <?php echo formatRankDisplay($member['rank']); ?>
                                            </div>
                                        </td>
                                        <td data-label="Status" class="status-cell">
                                            <div class="table-member-status <?php echo getStatusColorClass($member['status']); ?>">
                                                <i class="<?php echo getStatusIcon($member['rank']); ?>"></i>
                                                <?php echo htmlspecialchars($member['status']); ?>
                                            </div>
                                        </td>
                                        <td data-label="Joined" class="joined-cell">
                                            <div class="table-join-date">
                                                <i class="fas fa-calendar-alt"></i>
                                                <?php echo date('M j, Y', strtotime($member['created_at'])); ?>
                                            </div>
                                        </td>
                                        <td data-label="Achievement" class="achievement-cell">
                                            <div class="table-achievement">
                                                <?php if (!empty($userAchievements)): ?>
                                                    <div class="achievement-medals">
                                                        <?php foreach ($userAchievements as $achievement): ?>
                                                            <?php if (!empty($achievement['medal_image']) && file_exists('images/medals/' . $achievement['medal_image'])): ?>
                                                                <div class="medal-tooltip" data-tooltip="<?php echo htmlspecialchars($achievement['medal_name'] . ': ' . $achievement['medal_description'] . ' (Requirement: ' . $achievement['requirement'] . ')'); ?>">
                                                                    <img src="images/medals/<?php echo htmlspecialchars($achievement['medal_image']); ?>"
                                                                         alt="<?php echo htmlspecialchars($achievement['medal_name']); ?>"
                                                                         class="achievement-medal">
                                                                </div>
                                                            <?php else: ?>
                                                                <div class="medal-tooltip" data-tooltip="<?php echo htmlspecialchars($achievement['medal_name'] . ': ' . $achievement['medal_description'] . ' (Requirement: ' . $achievement['requirement'] . ')'); ?>">
                                                                    <i class="fas fa-medal achievement-medal-placeholder"></i>
                                                                </div>
                                                            <?php endif; ?>
                                                        <?php endforeach; ?>
                                                    </div>
                                                <?php else: ?>
                                                    <span class="no-achievement">No Achievement</span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-users"></i>
            </div>
            <h2 class="empty-title">No Members Yet</h2>
            <p class="empty-message">The community is waiting for its first members!</p>
        </div>
    <?php endif; ?>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-users"></i>
            </div>
            <h2 class="empty-title">No Members Yet</h2>
            <p class="empty-message">The community is waiting for its first members!</p>
        </div>
    <?php endif; ?>
</div>

</body>
</html>