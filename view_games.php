<?php
$page_title = 'Games';
include_once 'config/database.php';

// Get all games data
$gamesData = getAllGames($pdo);
$totalGames = count($gamesData);
?>

<?php include 'inc/navbar.php'; ?>

<style>
    /* Games List Specific Styles */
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
        border-color: #00d4ff;
        box-shadow: 0 0 10px rgba(0, 212, 255, 0.3);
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

    /* Games Cards Grid */
    .games-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 25px;
        margin-top: 30px;
    }

    .game-card {
        background: linear-gradient(135deg, #2a2a2a 0%, #1f1f1f 100%);
        border: 1px solid #404040;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        transition: all 0.3s ease;
        position: relative;
    }

    .game-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 212, 255, 0.2);
        border-color: #00d4ff;
    }

    .game-card-icon {
        width: 100%;
        height: 180px;
        background: linear-gradient(135deg, #1a1a1a 0%, #2a2a2a 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .game-card-icon::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, rgba(0, 212, 255, 0.1) 0%, transparent 50%, rgba(0, 212, 255, 0.1) 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .game-card:hover .game-card-icon::before {
        opacity: 1;
    }

    .game-card-icon img {
        width: 120px;
        height: 120px;
        object-fit: contain;
        border-radius: 8px;
        transition: transform 0.3s ease;
    }

    .game-card:hover .game-card-icon img {
        transform: scale(1.05);
    }

    .game-card-icon .game-icon-placeholder {
        font-size: 60px;
        color: #666666;
        transition: color 0.3s ease;
    }

    .game-card:hover .game-icon-placeholder {
        color: #00d4ff;
    }

    .game-card-content {
        padding: 20px;
    }

    .game-card-title {
        font-size: 18px;
        font-weight: 600;
        color: #ffffff;
        margin-bottom: 8px;
        text-align: center;
        line-height: 1.3;
    }

    .game-card-description {
        font-size: 14px;
        color: #cccccc;
        text-align: center;
        line-height: 1.4;
        margin-bottom: 12px;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .game-card-date {
        font-size: 12px;
        color: #888888;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .game-card-date i {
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

        .games-grid {
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .game-card-icon {
            height: 150px;
        }

        .game-card-icon img {
            width: 100px;
            height: 100px;
        }

        .game-card-icon .game-icon-placeholder {
            font-size: 50px;
        }

        .game-card-content {
            padding: 15px;
        }

        .game-card-title {
            font-size: 16px;
        }

        .game-card-description {
            font-size: 13px;
            -webkit-line-clamp: 2;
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

        .games-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .game-card-icon {
            height: 120px;
        }

        .game-card-icon img {
            width: 80px;
            height: 80px;
        }

        .game-card-icon .game-icon-placeholder {
            font-size: 40px;
        }

        .game-card-content {
            padding: 12px;
        }

        .game-card-title {
            font-size: 14px;
        }

        .game-card-description {
            font-size: 12px;
            -webkit-line-clamp: 2;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('gameSearch');

    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        const cards = document.querySelectorAll('.game-card');

        cards.forEach(card => {
            const name = card.querySelector('.game-card-title').textContent.toLowerCase();
            const description = card.querySelector('.game-card-description').textContent.toLowerCase();

            if (name.includes(searchTerm) || description.includes(searchTerm)) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    });
});
</script>

<div class="main-container">
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-gamepad"></i>
            Games
        </h1>
        <p class="page-subtitle">Explore Our Game Library</p>
    </div>

    <?php if (!empty($gamesData)): ?>
        <div class="stats-bar">
            <div class="stat-card">
                <div class="stat-number"><?php echo $totalGames; ?></div>
                <div class="stat-label">Total Games</div>
            </div>
        </div>

        <div class="search-container">
            <div class="search-wrapper">
                <i class="fas fa-search search-icon"></i>
                <input type="text" id="gameSearch" class="search-input" placeholder="Search games by name...">
            </div>
        </div>

        <div class="games-grid">
            <?php foreach ($gamesData as $game): ?>
                <div class="game-card">
                    <div class="game-card-icon">
                        <?php if (!empty($game['game_icon']) && file_exists('images/game_icon/' . $game['game_icon'])): ?>
                            <img src="images/game_icon/<?php echo htmlspecialchars($game['game_icon']); ?>"
                                 alt="<?php echo htmlspecialchars($game['game_name']); ?>">
                        <?php else: ?>
                            <i class="fas fa-gamepad game-icon-placeholder"></i>
                        <?php endif; ?>
                    </div>
                    <div class="game-card-content">
                        <div class="game-card-title"><?php echo htmlspecialchars($game['game_name']); ?></div>
                        <div class="game-card-description"><?php echo htmlspecialchars($game['game_description']); ?></div>
                        <div class="game-card-date">
                            <i class="fas fa-calendar-alt"></i>
                            <?php echo date('M j, Y', strtotime($game['created_at'])); ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-gamepad"></i>
            </div>
            <h2 class="empty-title">No Games Yet</h2>
            <p class="empty-message">The game library is waiting for its first entries!</p>
        </div>
    <?php endif; ?>
</div>

</body>
</html>