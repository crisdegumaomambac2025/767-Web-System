<?php
$page_title = 'Group History';
include_once 'config/database.php';

// Get all history data
$historyData = getAllHistory($pdo);
$totalEntries = count($historyData);
?>

<?php include 'inc/navbar.php'; ?>

<style>
    /* History Timeline Specific Styles */
    .main-container {
        max-width: 1800px;
        margin: 0 auto;
        padding: 40px 20px;
    }

    .page-header {
        text-align: center;
        margin-bottom: 60px;
        position: relative;
    }

    .page-title {
        font-size: 48px;
        font-weight: 700;
        color: #ffffff;
        text-transform: uppercase;
        letter-spacing: 3px;
        margin-bottom: 15px;
        text-shadow: 0 4px 15px rgba(255, 215, 0, 0.3);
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
        background: linear-gradient(90deg, #ffd700, #daa520);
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
        margin-bottom: 50px;
        flex-wrap: wrap;
    }

    .stat-card {
        background: linear-gradient(135deg, #3a2a1a 0%, #2a1a0a 100%);
        border: 1px solid #5a4a2a;
        border-radius: 8px;
        padding: 20px;
        text-align: center;
        min-width: 120px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
    }

    .stat-number {
        font-size: 32px;
        font-weight: 700;
        color: #ffd700;
        margin-bottom: 5px;
    }

    .stat-label {
        font-size: 14px;
        color: #daa520;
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


    /* Centered Single Column History */
    .history-grid {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 30px;
        margin-top: 30px;
    }

    .history-entry {
        max-width: 1400px;
        width: 100%;
        margin: 0 auto;
    }

    .history-card {
        background: linear-gradient(135deg, #3a2a1a 0%, #2a1a0a 100%);
        border: 1px solid #ffd700;
        border-radius: 12px;
        padding: 40px 60px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        max-width: 1400px;
        width: 100%;
        margin: 0 auto;
    }

    .history-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #ffd700, #daa520);
    }

    .history-card:hover {
        transform: translateY(-5px);
        border-color: #ffd700;
    }

    .history-date {
        font-size: 14px;
        color: #daa520;
        font-weight: 600;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .history-date i {
        color: #ffd700;
    }

    .history-text {
        font-size: 16px;
        color: #ffffff;
        line-height: 1.6;
        margin: 0;
        text-align: justify;
        text-justify: inter-word;
    }

    .history-images {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-top: 20px;
    }

    .image-row {
        display: flex;
        gap: 10px;
    }

    .image-row img {
        flex: 1;
        max-width: 100%;
        height: auto;
        max-height: 250px;
        object-fit: cover;
        object-position: top;
        border-radius: 8px;
    }

    .full-width-image {
        width: 100%;
        height: auto;
        max-height: 300px;
        object-fit: cover;
        object-position: top;
        border-radius: 8px;
    }

    /* Responsive Design */

    @media (max-width: 1024px) {
        .main-container {
            max-width: 1600px;
            padding: 30px 15px;
        }

        .page-title {
            font-size: 40px;
        }

        .history-card {
            padding: 30px 40px;
        }
    }

    @media (max-width: 768px) {
        .main-container {
            padding: 20px 10px;
        }

        .page-title {
            font-size: 32px;
            letter-spacing: 2px;
        }

        .history-grid {
            gap: 25px;
        }

        .history-card {
            padding: 18px;
            max-width: 100%;
        }

        .history-entry {
            max-width: 100%;
        }

        .stats-bar {
            gap: 20px;
        }

        .stat-card {
            min-width: 100px;
            padding: 15px;
        }

        .image-row {
            flex-direction: column;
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

        .history-grid {
            gap: 20px;
        }

        .history-card {
            padding: 10px;
            max-width: 100%;
        }

        .history-entry {
            max-width: 100%;
        }

        .history-text {
            font-size: 15px;
        }

        .image-row {
            flex-direction: column;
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

        .history-grid {
            gap: 15px;
        }

        .history-card {
            padding: 8px;
        }

        .history-text {
            font-size: 14px;
        }

        .stat-card {
            min-width: 80px;
            padding: 10px;
        }

        .stat-number {
            font-size: 24px;
        }

        .stat-label {
            font-size: 12px;
        }

        .image-row {
            flex-direction: column;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add fade-in animation to history cards
    const cards = document.querySelectorAll('.history-card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        setTimeout(() => {
            card.style.transition = 'all 0.6s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
});
</script>

<div class="main-container">
    <!-- Removed duplicate header and subtitle above the card -->

    <?php if (!empty($historyData)): ?>
        <div style="display: flex; flex-direction: column; align-items: center; margin-bottom: 40px;">
            <h1 class="page-title" style="margin-bottom: 0;">
                GROUP HISTORY
            </h1>
            <p class="page-subtitle" style="margin-top: 10px; font-size: 22px; font-weight: 500; color: #ffd700; letter-spacing: 2px; text-shadow: 0 2px 8px rgba(255,215,0,0.2);">Chronicles of Our Journey</p>
        </div>
        <div class="history-grid">
            <?php foreach ($historyData as $index => $entry): ?>
                <div class="history-entry">
                    <div class="history-card">
                        <div class="history-date">
                            <i class="fas fa-calendar-alt"></i>
                            <?php echo date('F j, Y \a\t g:i A', strtotime($entry['created_at'])); ?>
                        </div>
                        <p class="history-text"><?php echo nl2br(htmlspecialchars($entry['paragraph'])); ?></p>
                    </div>
                    <div class="history-images">
                        <img src="images/history_picture/767_pic3.png" alt="History Picture 3" class="full-width-image">
                        <div class="image-row">
                            <img src="images/history_picture/767_pic1.png" alt="History Picture 1">
                            <img src="images/history_picture/767_pic2.png" alt="History Picture 2">
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-scroll"></i>
            </div>
            <h2 class="empty-title">No History Yet</h2>
            <p class="empty-message">The chronicles are waiting to be written!</p>
        </div>
    <?php endif; ?>
</div>

</body>
</html>