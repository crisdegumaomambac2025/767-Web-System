<?php
include '../config/session.php';

// Require login and OG privilege for this page
requirePrivilege('OG', '../index.php');

$page_title = 'Awardees';
include_once '../config/database.php';

// Get awardees data
$awardeesData = getAwardeesData($pdo);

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

    .table-achievement {
        font-size: 14px;
        color: #cccccc;
        line-height: 1.4;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 200px;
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

    .no-achievement {
        color: #666666;
        font-style: italic;
    }

    .total-points {
        font-size: 18px;
        font-weight: 700;
        color: #FFD700;
        text-align: center;
    }





    /* Floating Tooltip Styles */
    .floating-medal-tooltip {
        position: absolute;
        background: rgba(0,0,0,0.97);
        color: #fff;
        padding: 12px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
        line-height: 1.5;
        box-shadow: 0 8px 32px rgba(0,0,0,0.5);
        border: 1px solid rgba(0,212,255,0.4);
        max-width: 320px;
        z-index: 99999;
        pointer-events: none;
        text-align: left;
        word-break: break-word;
        white-space: pre-line;
    }

    /* Mobile tooltip adjustments */
    @media (max-width: 768px) {
        .floating-medal-tooltip {
            font-size: 12px;
            padding: 8px 12px;
            max-width: 250px;
            border-radius: 6px;
        }
    }

    @media (max-width: 480px) {
        .floating-medal-tooltip {
            font-size: 11px;
            padding: 6px 10px;
            max-width: 200px;
            border-radius: 4px;
        }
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

        .achievement-medal,
        .achievement-medal-placeholder {
            width: 22px;
            height: 22px;
        }

        .table-achievement {
            font-size: 12px;
            max-width: 150px;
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
            tooltipEl.className = 'floating-medal-tooltip';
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
        const tooltips = document.querySelectorAll('.floating-medal-tooltip');
        tooltips.forEach(tooltip => {
            if (tooltip.parentNode) {
                tooltip.parentNode.removeChild(tooltip);
            }
        });
    });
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
                        <td class="achievement-cell">
                            <div class="table-achievement">
                                <?php if (!empty($awardee['medals'])): ?>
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
                                <?php else: ?>
                                    <span class="no-achievement">No Achievement</span>
                                <?php endif; ?>
                            </div>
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

</body>
</html>
