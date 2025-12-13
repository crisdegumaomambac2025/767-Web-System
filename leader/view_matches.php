<?php
$page_title = 'Match History';
include_once '../config/database.php';
include '../config/session.php';

// Get all matches data
$matchesData = getAllMatches($pdo);
$matchStats = getMatchStats($pdo);
$totalMatches = $matchStats['total_matches'];
$totalWins = $matchStats['wins'];
$totalLosses = $matchStats['losses'];

// Handle match deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_match_id'])) {
    $deleteMatchId = (int)$_POST['delete_match_id'];
    if (deleteMatch($pdo, $deleteMatchId)) {
        $success = "Match deleted successfully!";
        // Refresh data
        $matchesData = getAllMatches($pdo);
        $matchStats = getMatchStats($pdo);
        $totalMatches = $matchStats['total_matches'];
        $totalWins = $matchStats['wins'];
        $totalLosses = $matchStats['losses'];
    } else {
        $error = "Failed to delete match. Please try again.";
    }
}

// Handle form submission for adding new match
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['game_id'])) {
    $gameId = $_POST['game_id'] ?? '';
    $groupAName = '767'; // Always 767
    $groupAScore = (int)($_POST['group_a_score'] ?? 0);
    $groupBName = trim($_POST['group_b_name'] ?? '');
    $groupBScore = (int)($_POST['group_b_score'] ?? 0);
    $matchDate = $_POST['match_date'] ?? '';

    // Basic validation
    if (empty($gameId) || empty($groupBName) || empty($matchDate)) {
        $error = "Please fill in all required fields.";
    } elseif ($groupAScore < 0 || $groupBScore < 0) {
        $error = "Scores cannot be negative.";
    } else {
        // Add the match
        if (addMatch($pdo, $gameId, $groupAName, $groupAScore, $groupBName, $groupBScore, $matchDate)) {
            $success = "Match added successfully!";
            // Refresh data
            $matchesData = getAllMatches($pdo);
            $matchStats = getMatchStats($pdo);
            $totalMatches = $matchStats['total_matches'];
            $totalWins = $matchStats['wins'];
            $totalLosses = $matchStats['losses'];
        } else {
            $error = "Failed to add match. Please try again.";
        }
    }
}

// Handle form submission for editing match
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_match_id'])) {
    $editMatchId = (int)$_POST['edit_match_id'];
    $gameId = $_POST['edit_game_id'] ?? '';
    $groupAName = '767'; // Always 767
    $groupAScore = (int)($_POST['edit_group_a_score'] ?? 0);
    $groupBName = trim($_POST['edit_group_b_name'] ?? '');
    $groupBScore = (int)$_POST['edit_group_b_score'] ?? 0;
    $matchDate = $_POST['edit_match_date'] ?? '';

    // Basic validation
    if (empty($gameId) || empty($groupBName) || empty($matchDate)) {
        $error = "Please fill in all required fields.";
    } elseif ($groupAScore < 0 || $groupBScore < 0) {
        $error = "Scores cannot be negative.";
    } else {
        // Update the match
        if (updateMatch($pdo, $editMatchId, $gameId, $groupAName, $groupAScore, $groupBName, $groupBScore, $matchDate)) {
            $success = "Match updated successfully!";
            // Refresh data
            $matchesData = getAllMatches($pdo);
            $matchStats = getMatchStats($pdo);
            $totalMatches = $matchStats['total_matches'];
            $totalWins = $matchStats['wins'];
            $totalLosses = $matchStats['losses'];
        } else {
            $error = "Failed to update match. Please try again.";
        }
    }
}
?>

<?php include 'inc/navbar.php'; ?>

<style>
    /* Match History Specific Styles */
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
        border-radius: 4px;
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

    .stat-card.wins .stat-number {
        color: #4CAF50;
    }

    .stat-card.losses .stat-number {
        color: #f44336;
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

    /* Match Cards Grid */
    .matches-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 25px;
        margin-top: 30px;
    }

    .match-card {
        background: linear-gradient(135deg, #2a2a2a 0%, #1f1f1f 100%);
        border: 1px solid #404040;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        transition: all 0.3s ease;
        position: relative;
    }

    .match-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 212, 255, 0.2);
        border-color: #00d4ff;
    }

    .match-card-header {
        background: linear-gradient(135deg, #1a1a1a 0%, #2a2a2a 100%);
        padding: 15px 20px;
        border-bottom: 1px solid #404040;
        display: flex;
        align-items: center;
        gap: 10px;
        position: relative;
    }

    .match-game-icon {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #00d4ff, #0099cc);
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        font-size: 18px;
        color: #ffffff;
        overflow: hidden;
    }

    .match-game-icon img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .match-game-name {
        font-size: 16px;
        font-weight: 600;
        color: #ffffff;
        flex: 1;
        margin-right: 80px; /* Space for two buttons */
        white-space: normal; /* Allow wrapping */
        overflow-wrap: break-word;
        word-break: break-word;
    }

    .match-actions {
        position: absolute;
        top: 10px;
        right: 10px;
        display: flex;
        gap: 5px;
        z-index: 10;
    }

    .edit-match-btn {
        background: rgba(0, 212, 255, 0.1);
        border: 1px solid #00d4ff;
        color: #00d4ff;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .edit-match-btn:hover {
        background: rgba(0, 212, 255, 0.2);
        color: #4dd0e1;
        border-color: #4dd0e1;
        transform: scale(1.1);
    }

    .edit-match-btn:active {
        transform: scale(0.95);
    }

    .delete-match-btn {
        background: rgba(244, 67, 54, 0.1);
        border: 1px solid #f44336;
        color: #f44336;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .delete-match-btn:hover {
        background: rgba(244, 67, 54, 0.2);
        color: #ff6b6b;
        border-color: #ff6b6b;
        transform: scale(1.1);
    }

    .delete-match-btn:active {
        transform: scale(0.95);
    }

    .edit-match-btn {
        display: none;
    }

    .delete-match-btn {
        display: none;
    }

    .match-card-content {
        padding: 20px;
    }

    .match-result {
        font-size: 18px;
        font-weight: 600;
        color: #ffffff;
        text-align: center;
        margin-bottom: 15px;
        line-height: 1.4;
    }

    .match-result .vs {
        color: #00d4ff;
        margin: 0 10px;
    }

    .match-result .score {
        color: #00d4ff;
        font-weight: 700;
    }

    .match-result .status {
        display: inline-block;
        margin-left: 10px;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .match-result .status.win {
        background: rgba(76, 175, 80, 0.2);
        color: #4CAF50;
        border: 1px solid #4CAF50;
    }

    .match-result .status.lose {
        background: rgba(244, 67, 54, 0.2);
        color: #f44336;
        border: 1px solid #f44336;
    }

    .match-result .status.draw {
        background: rgba(255, 193, 7, 0.2);
        color: #ffc107;
        border: 1px solid #ffc107;
    }

    .match-card-date {
        font-size: 12px;
        color: #888888;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .match-card-date i {
        color: #00d4ff;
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
            gap: 20px;
        }

        .stat-card {
            min-width: 100px;
            padding: 15px;
        }

        .matches-grid {
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .match-card-content {
            padding: 15px;
        }

        .match-result {
            font-size: 16px;
        }
    }

    /* Medium Mobile Screens */
    @media (max-width: 600px) {
        .page-title {
            font-size: 28px;
            letter-spacing: 2px;
        }

        .page-subtitle {
            font-size: 16px;
        }

        .stats-bar {
            display: grid;
            grid-template-columns: 1fr 1fr;
            grid-template-rows: 1fr 1fr;
            gap: 15px;
            max-width: 400px;
            margin: 0 auto 40px auto;
            padding: 0 10px;
        }

        .stat-card {
            min-width: unset;
            width: 100%;
            padding: 20px 15px;
            flex: 1;
        }

        .stat-card:first-child {
            grid-column: 1 / 3;
        }

        .stat-number {
            font-size: 28px;
        }

        .stat-label {
            font-size: 13px;
        }

        .matches-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .match-card-header {
            padding: 12px 15px;
        }

        .match-game-icon {
            width: 35px;
            height: 35px;
            font-size: 16px;
        }

        .match-game-name {
            font-size: 14px;
        }

        .match-card-content {
            padding: 12px;
        }

        .match-result {
            font-size: 14px;
        }
    }

    /* Small Mobile Screens */
    @media (max-width: 480px) {
        .page-title {
            font-size: 24px;
            letter-spacing: 1px;
        }

        .page-subtitle {
            font-size: 15px;
        }

        .stats-bar {
            gap: 12px;
            max-width: 350px;
            padding: 0 5px;
        }

        .stat-card {
            padding: 18px 12px;
        }

        .stat-number {
            font-size: 24px;
        }

        .stat-label {
            font-size: 12px;
        }

        .matches-grid {
            gap: 12px;
        }

        .match-card-header {
            padding: 10px 12px;
        }

        .match-game-icon {
            width: 32px;
            height: 32px;
            font-size: 14px;
        }

        .match-game-name {
            font-size: 13px;
            margin-right: 35px;
        }

        .match-card-content {
            padding: 10px;
        }

        .match-result {
            font-size: 13px;
        }

        .match-card-date {
            font-size: 11px;
        }

        .delete-match-btn {
            width: 26px;
            height: 26px;
            font-size: 12px;
            top: 8px;
            right: 8px;
        }
    }

    /* Extra Small Mobile Screens */
    @media (max-width: 360px) {
        .main-container {
            padding: 15px 10px;
        }

        .page-title {
            font-size: 22px;
        }

        .stats-bar {
            gap: 10px;
            max-width: 300px;
        }

        .stat-card {
            padding: 15px 10px;
        }

        .stat-number {
            font-size: 22px;
        }

        .stat-label {
            font-size: 11px;
        }

        .match-result {
            font-size: 12px;
            line-height: 1.3;
        }

        .match-result .vs {
            margin: 0 5px;
        }

        .match-result .status {
            display: block;
            margin: 5px 0 0 0;
            font-size: 10px;
            padding: 3px 6px;
        }
    }
</style>

<style>
    /* Alert Messages */
    .alert {
        padding: 15px 20px;
        margin-bottom: 20px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 500;
    }

    .alert-success {
        background: rgba(76, 175, 80, 0.1);
        border: 1px solid #4CAF50;
        color: #4CAF50;
    }

    .alert-error {
        background: rgba(244, 67, 54, 0.1);
        border: 1px solid #f44336;
        color: #f44336;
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
        color: #ffffff;
        font-size: 24px;
        cursor: pointer;
        box-shadow: 0 8px 25px rgba(0, 212, 255, 0.3);
        transition: all 0.3s ease;
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .floating-add-btn:hover {
        transform: scale(1.1);
        box-shadow: 0 12px 35px rgba(0, 212, 255, 0.4);
        background: linear-gradient(135deg, #0099cc, #0077aa);
    }

    .floating-add-btn:active {
        transform: scale(0.95);
    }

    /* Modal Styles */
    .modal-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        z-index: 2000;
        backdrop-filter: blur(5px);
    }

    .modal-container {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: linear-gradient(135deg, #2a2a2a 0%, #1f1f1f 100%);
        border: 2px solid #00d4ff;
        border-radius: 12px;
        padding: 32px 28px 24px 28px;
        width: 90%;
        max-width: 450px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0 0 20px 0;
        border-bottom: 1px solid #444;
        margin-bottom: 20px;
    }

    .modal-header h2 {
        margin: 0;
        color: #ffffff;
        font-size: 24px;
        font-weight: 600;
    }

    .modal-close {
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
        transition: all 0.3s ease;
    }

    .modal-close:hover {
        color: #ffffff;
        background: rgba(255, 255, 255, 0.1);
    }

    .form-group {
        margin-bottom: 22px;
    }

    .form-group label {
        display: block;
        color: #cccccc;
        font-size: 14px;
        font-weight: 500;
        margin-bottom: 8px;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 12px;
        background: #333;
        border: 1px solid #555;
        border-radius: 6px;
        color: #ffffff;
        font-size: 16px;
        transition: all 0.3s ease;
    }

    .form-group input:focus,
    .form-group select:focus {
        outline: none;
        border-color: #00d4ff;
        box-shadow: 0 0 10px rgba(0, 212, 255, 0.3);
    }

    .form-group select {
        cursor: pointer;
    }

    .modal-actions {
        display: flex;
        gap: 10px;
        justify-content: flex-end;
        margin-top: 30px;
    }

    .btn-cancel,
    .btn-submit {
        padding: 12px 24px;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-cancel {
        background: #555;
        color: #cccccc;
    }

    .btn-cancel:hover {
        background: #666;
        color: #ffffff;
    }

    .btn-submit {
        background: linear-gradient(90deg, #00d4ff, #0099cc);
        color: #ffffff;
    }

    .btn-submit:hover {
        background: linear-gradient(90deg, #0099cc, #0077aa);
        transform: translateY(-1px);
    }

    /* Delete Modal Styles */
    .delete-modal-content {
        margin-bottom: 30px;
    }
    .delete-warning {
        text-align: center;
        margin-bottom: 25px;
    }
    .warning-icon {
        font-size: 48px;
        color: #f44336;
        margin-bottom: 15px;
    }
    .delete-warning h3 {
        color: #ffffff;
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 8px;
    }
    .delete-warning p {
        color: #cccccc;
        font-size: 14px;
        margin: 0;
    }
    .match-details {
        background: #333;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 20px;
    }
    .match-detail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    .match-detail-row:last-child {
        margin-bottom: 0;
    }
    .detail-label {
        color: #cccccc;
        font-weight: 500;
        font-size: 14px;
    }
    .detail-value {
        color: #ffffff;
        font-weight: 600;
        font-size: 14px;
    }
    .btn-delete {
        background: linear-gradient(90deg, #f44336, #d32f2f);
        color: #ffffff;
        border: none;
        padding: 12px 24px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .btn-delete:hover {
        background: linear-gradient(90deg, #d32f2f, #b71c1c);
        transform: translateY(-1px);
    }

    /* Responsive Modal */
    @media (max-width: 480px) {
        .modal-container {
            width: 95%;
            padding: 24px 20px 20px 20px;
        }

        .modal-header h2 {
            font-size: 20px;
        }

        .floating-add-btn {
            bottom: 20px;
            right: 20px;
            width: 50px;
            height: 50px;
            font-size: 20px;
        }
    }
</style>

<div class="main-container">
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-trophy"></i>
            Match History
        </h1>
        <p class="page-subtitle">Track Our Competitive Performance</p>
    </div>

    <?php if (isset($success)): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            <?php echo htmlspecialchars($success); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-triangle"></i>
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($matchesData)): ?>
        <div class="stats-bar">
            <div class="stat-card">
                <div class="stat-number"><?php echo $totalMatches; ?></div>
                <div class="stat-label">Total Matches</div>
            </div>
            <div class="stat-card wins">
                <div class="stat-number"><?php echo $totalWins; ?></div>
                <div class="stat-label">Wins</div>
            </div>
            <div class="stat-card losses">
                <div class="stat-number"><?php echo $totalLosses; ?></div>
                <div class="stat-label">Losses</div>
            </div>
        </div>

        <div class="matches-grid">
            <?php foreach ($matchesData as $match): ?>
                <?php
                // Determine if 767 won, lost, or drew
                $is767GroupA = $match['group_a_name'] === '767';
                $scoreA = $match['group_a_score'];
                $scoreB = $match['group_b_score'];

                if ($scoreA > $scoreB) {
                    $status = $is767GroupA ? 'win' : 'lose';
                } elseif ($scoreA < $scoreB) {
                    $status = $is767GroupA ? 'lose' : 'win';
                } else {
                    $status = 'draw';
                }

                $statusText = ucfirst($status);
                ?>
                <div class="match-card">
                    <div class="match-card-header">
                        <div class="match-game-icon">
                            <?php if (!empty($match['game_icon']) && file_exists('../images/game_icon/' . $match['game_icon'])): ?>
                                <img src="../images/game_icon/<?php echo htmlspecialchars($match['game_icon']); ?>"
                                     alt="<?php echo htmlspecialchars($match['game_name']); ?>">
                            <?php else: ?>
                                <i class="fas fa-gamepad"></i>
                            <?php endif; ?>
                        </div>
                        <div class="match-game-name"><?php echo htmlspecialchars($match['game_name']); ?></div>
                        <div class="match-actions">
                            <button class="edit-match-btn" onclick="openEditModal(<?php echo $match['id']; ?>, '<?php echo htmlspecialchars($match['game_name'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($match['group_a_name'], ENT_QUOTES); ?>', <?php echo $match['group_a_score']; ?>, '<?php echo htmlspecialchars($match['group_b_name'], ENT_QUOTES); ?>', <?php echo $match['group_b_score']; ?>, '<?php echo $match['match_date']; ?>')">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button type="button" class="delete-match-btn" title="Delete Match" onclick="openDeleteModal(<?php echo $match['id']; ?>, '<?php echo htmlspecialchars(addslashes($match['game_name'])); ?>', '<?php echo htmlspecialchars(addslashes($match['group_a_name'])); ?>', '<?php echo $match['group_a_score']; ?>', '<?php echo htmlspecialchars(addslashes($match['group_b_name'])); ?>', '<?php echo $match['group_b_score']; ?>')">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <div class="match-card-content">
                        <div class="match-result">
                            <?php echo htmlspecialchars($match['group_a_name']); ?>
                            <span class="score">[<?php echo $match['group_a_score']; ?>]</span>
                            <span class="vs">VS</span>
                            <?php echo htmlspecialchars($match['group_b_name']); ?>
                            <span class="score">[<?php echo $match['group_b_score']; ?>]</span>
                            <span class="status <?php echo $status; ?>"><?php echo $statusText; ?></span>
                        </div>
                        <div class="match-card-date">
                            <i class="fas fa-calendar-alt"></i>
                            <?php echo date('M j, Y H:i', strtotime($match['match_date'])); ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-trophy"></i>
            </div>
            <h2 class="empty-title">No Matches Yet</h2>
            <p class="empty-message">The match history will appear here once games are played!</p>
        </div>
    <?php endif; ?>
</div>

<!-- Floating Add Match Button -->
<button id="add-match-btn" class="floating-add-btn" title="Add New Match">
    <i class="fas fa-plus"></i>
</button>

<!-- Add Match Modal -->
<div id="add-match-modal" class="modal-overlay">
    <div class="modal-container">
        <div class="modal-header">
            <h2>Add New Match</h2>
            <button class="modal-close" id="modal-close" onclick="closeAddMatchModal()">&times;</button>
        </div>
        <form id="add-match-form" method="POST">
            <div class="form-group">
                <label for="game_id">Game</label>
                <select id="game_id" name="game_id" required>
                    <option value="">Select a game</option>
                    <?php
                    $games = getAllGames($pdo);
                    foreach ($games as $game): ?>
                        <option value="<?php echo $game['id']; ?>"><?php echo htmlspecialchars($game['game_name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="group_a_score">767 Score</label>
                <input type="number" id="group_a_score" name="group_a_score" min="0" required>
            </div>
            <div class="form-group">
                <label for="group_b_name">Opponent Name</label>
                <input type="text" id="group_b_name" name="group_b_name" required>
            </div>
            <div class="form-group">
                <label for="group_b_score">Opponent Score</label>
                <input type="number" id="group_b_score" name="group_b_score" min="0" required>
            </div>
            <div class="form-group">
                <label for="match_date">Match Date & Time</label>
                <input type="datetime-local" id="match_date" name="match_date" required>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-cancel" id="cancel-btn" onclick="closeAddMatchModal()">Cancel</button>
                <button type="submit" class="btn-submit">Add Match</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Match Modal -->
<div id="delete-match-modal" class="modal-overlay">
    <div class="modal-container">
        <div class="modal-header">
            <h2>Delete Match</h2>
            <button class="modal-close" id="delete-modal-close">&times;</button>
        </div>
        <div class="delete-modal-content">
            <div class="delete-warning">
                <i class="fas fa-exclamation-triangle warning-icon"></i>
                <h3>Are you sure you want to delete this match?</h3>
                <p>This action cannot be undone.</p>
            </div>
            <div class="match-details">
                <div class="match-detail-row">
                    <span class="detail-label">Game:</span>
                    <span class="detail-value" id="delete-game-name"></span>
                </div>
                <div class="match-detail-row">
                    <span class="detail-label">Match:</span>
                    <span class="detail-value">
                        <span id="delete-group-a-name"></span>
                        [<span id="delete-group-a-score"></span>] vs
                        <span id="delete-group-b-name"></span>
                        [<span id="delete-group-b-score"></span>]
                    </span>
                </div>
            </div>
        </div>
        <div class="modal-actions">
            <button type="button" class="btn-cancel" id="delete-cancel-btn">Cancel</button>
            <button type="button" class="btn-delete" id="delete-confirm-btn">Delete Match</button>
        </div>
        <form id="delete-match-form" method="POST" style="display: none;">
            <input type="hidden" name="delete_match_id" id="delete-match-id-input">
        </form>
    </div>
</div>

<!-- Edit Match Modal -->
<div id="edit-match-modal" class="modal-overlay">
    <div class="modal-container">
        <div class="modal-header">
            <h2>Edit Match</h2>
            <button class="modal-close" id="edit-modal-close">&times;</button>
        </div>
        <form id="edit-match-form" method="POST">
            <input type="hidden" name="edit_match_id" id="edit-match-id">
            <div class="form-group">
                <label for="edit_game_id">Game</label>
                <select id="edit_game_id" name="edit_game_id" required>
                    <option value="">Select a game</option>
                    <?php
                    $games = getAllGames($pdo);
                    foreach ($games as $game): ?>
                        <option value="<?php echo $game['id']; ?>"><?php echo htmlspecialchars($game['game_name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="edit_group_a_score">767 Score</label>
                <input type="number" id="edit_group_a_score" name="edit_group_a_score" min="0" required>
            </div>
            <div class="form-group">
                <label for="edit_group_b_name">Opponent Name</label>
                <input type="text" id="edit_group_b_name" name="edit_group_b_name" required>
            </div>
            <div class="form-group">
                <label for="edit_group_b_score">Opponent Score</label>
                <input type="number" id="edit_group_b_score" name="edit_group_b_score" min="0" required>
            </div>
            <div class="form-group">
                <label for="edit_match_date">Match Date & Time</label>
                <input type="datetime-local" id="edit_match_date" name="edit_match_date" required>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-cancel" id="edit-cancel-btn">Cancel</button>
                <button type="submit" class="btn-submit">Update Match</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const addMatchBtn = document.getElementById('add-match-btn');
    const modal = document.getElementById('add-match-modal');
    const modalClose = document.getElementById('modal-close');
    const cancelBtn = document.getElementById('cancel-btn');
    const form = document.getElementById('add-match-form');

    // Set default datetime to now
    const now = new Date();
    const datetimeLocal = now.toISOString().slice(0, 16);
    if (document.getElementById('match_date')) {
        document.getElementById('match_date').value = datetimeLocal;
    }

    // Close modal function
    function closeModal() {
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
            if (form) {
                form.reset();
                if (document.getElementById('match_date')) {
                    document.getElementById('match_date').value = datetimeLocal;
                }
            }
        }
    }

    // Open modal
    if (addMatchBtn) {
        addMatchBtn.addEventListener('click', function() {
            if (modal) {
                modal.style.display = 'block';
                document.body.style.overflow = 'hidden';
            }
        });
    }

    // Close button event listener
    if (modalClose) {
        modalClose.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            closeModal();
        });

        // Also add mousedown event as backup
        modalClose.addEventListener('mousedown', function(e) {
            e.preventDefault();
            closeModal();
        });
    }

    // Cancel button event listener
    if (cancelBtn) {
        cancelBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            closeModal();
        });

        // Also add mousedown event as backup
        cancelBtn.addEventListener('mousedown', function(e) {
            e.preventDefault();
            closeModal();
        });
    }

    // Close modal when clicking outside
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeModal();
            }
        });

        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && modal.style.display === 'block') {
                closeModal();
            }
        });
    }

    // Alternative close method for debugging
    window.closeAddMatchModal = function() {
        closeModal();
    };

    // Form submission validation
    if (form) {
        form.addEventListener('submit', function(e) {
            const formData = new FormData(form);
            const data = Object.fromEntries(formData);

            // Basic validation
            if (!data.game_id || !data.group_a_score || !data.group_b_name || !data.group_b_score || !data.match_date) {
                e.preventDefault();
                alert('Please fill in all fields.');
                return false;
            }

            if (data.group_a_score < 0 || data.group_b_score < 0) {
                e.preventDefault();
                alert('Scores cannot be negative.');
                return false;
            }

            // If validation passes, let the form submit normally
            // The page will reload and the modal will be closed by default
        });
    }

    // Delete Modal Functionality
    const deleteModal = document.getElementById('delete-match-modal');
    const deleteModalClose = document.getElementById('delete-modal-close');
    const deleteCancelBtn = document.getElementById('delete-cancel-btn');
    const deleteConfirmBtn = document.getElementById('delete-confirm-btn');
    const deleteForm = document.getElementById('delete-match-form');

    // Function to open delete modal
    window.openDeleteModal = function(matchId, gameName, groupAName, groupAScore, groupBName, groupBScore) {
        document.getElementById('delete-match-id-input').value = matchId;
        document.getElementById('delete-game-name').textContent = gameName;
        document.getElementById('delete-group-a-name').textContent = groupAName;
        document.getElementById('delete-group-a-score').textContent = groupAScore;
        document.getElementById('delete-group-b-name').textContent = groupBName;
        document.getElementById('delete-group-b-score').textContent = groupBScore;

        deleteModal.style.display = 'block';
        document.body.style.overflow = 'hidden';
    };

    // Function to close delete modal
    function closeDeleteModal() {
        deleteModal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }

    // Event listeners for closing delete modal
    if (deleteModalClose) {
        deleteModalClose.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            closeDeleteModal();
        });
    }

    if (deleteCancelBtn) {
        deleteCancelBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            closeDeleteModal();
        });
    }

    // Close delete modal when clicking outside
    if (deleteModal) {
        deleteModal.addEventListener('click', function(e) {
            if (e.target === deleteModal) {
                closeDeleteModal();
            }
        });
    }

    // Handle delete confirmation
    if (deleteConfirmBtn) {
        deleteConfirmBtn.addEventListener('click', function() {
            deleteForm.submit();
        });
    }

    // Edit Modal Functionality
    const editModal = document.getElementById('edit-match-modal');
    const editModalClose = document.getElementById('edit-modal-close');
    const editCancelBtn = document.getElementById('edit-cancel-btn');
    const editForm = document.getElementById('edit-match-form');

    // Function to open edit modal
    window.openEditModal = function(matchId, gameName, groupAName, groupAScore, groupBName, groupBScore, matchDate) {
        document.getElementById('edit-match-id').value = matchId;

        // Find the game ID by name
        const gameSelect = document.getElementById('edit_game_id');
        for (let i = 0; i < gameSelect.options.length; i++) {
            if (gameSelect.options[i].text === gameName) {
                gameSelect.selectedIndex = i;
                break;
            }
        }

        document.getElementById('edit_group_a_score').value = groupAScore;
        document.getElementById('edit_group_b_name').value = groupBName;
        document.getElementById('edit_group_b_score').value = groupBScore;

        // Convert match date to datetime-local format
        const date = new Date(matchDate);
        const datetimeLocal = date.toISOString().slice(0, 16);
        document.getElementById('edit_match_date').value = datetimeLocal;

        editModal.style.display = 'block';
        document.body.style.overflow = 'hidden';
    };

    // Function to close edit modal
    function closeEditModal() {
        editModal.style.display = 'none';
        document.body.style.overflow = 'auto';
        editForm.reset();
    }

    // Event listeners for closing edit modal
    if (editModalClose) {
        editModalClose.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            closeEditModal();
        });
    }

    if (editCancelBtn) {
        editCancelBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            closeEditModal();
        });
    }

    // Close edit modal when clicking outside
    if (editModal) {
        editModal.addEventListener('click', function(e) {
            if (e.target === editModal) {
                closeEditModal();
            }
        });
    }

    // Edit form submission validation
    if (editForm) {
        editForm.addEventListener('submit', function(e) {
            const formData = new FormData(editForm);
            const data = Object.fromEntries(formData);

            // Basic validation
            if (!data.edit_game_id || !data.edit_group_a_score || !data.edit_group_b_name || !data.edit_group_b_score || !data.edit_match_date) {
                e.preventDefault();
                alert('Please fill in all fields.');
                return false;
            }

            if (data.edit_group_a_score < 0 || data.edit_group_b_score < 0) {
                e.preventDefault();
                alert('Scores cannot be negative.');
                return false;
            }

            // If validation passes, let the form submit normally
            // The page will reload and the modal will be closed by default
        });
    }
});
</script>

</body>
</html>