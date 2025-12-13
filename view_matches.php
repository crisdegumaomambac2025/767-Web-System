<?php
$page_title = 'Match History';
include_once 'config/database.php';

// Get all matches data
$matchesData = getAllMatches($pdo);
$matchStats = getMatchStats($pdo);
$totalMatches = $matchStats['total_matches'];
$totalWins = $matchStats['wins'];
$totalLosses = $matchStats['losses'];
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
    @media (max-width: 1024px) {
        .main-container {
            max-width: 1000px;
            padding: 30px 15px;
        }

        .page-title {
            font-size: 40px;
        }

        .stat-card {
            padding: 18px;
        }

        .matches-grid {
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 20px;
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
            font-size: 16px;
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

<div class="main-container">
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-trophy"></i>
            Match History
        </h1>
        <p class="page-subtitle">Track Our Competitive Performance</p>
    </div>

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
                            <?php if (!empty($match['game_icon']) && file_exists('images/game_icon/' . $match['game_icon'])): ?>
                                <img src="images/game_icon/<?php echo htmlspecialchars($match['game_icon']); ?>"
                                     alt="<?php echo htmlspecialchars($match['game_name']); ?>">
                            <?php else: ?>
                                <i class="fas fa-gamepad"></i>
                            <?php endif; ?>
                        </div>
                        <div class="match-game-name"><?php echo htmlspecialchars($match['game_name']); ?></div>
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

</body>
</html>