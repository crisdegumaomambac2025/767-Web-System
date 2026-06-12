<?php
include '../config/session.php';

// Require login and Co-Founder privilege for this page
requirePrivilege('Co-Founder', '../index.php');

$page_title = 'Home';
include 'inc/navbar.php';
?>

<style>
.card-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
    margin-top: 40px;
}

.card {
    background: linear-gradient(135deg, #2a2a2a 0%, #1f1f1f 100%);
    border: 1px solid #444;
    border-radius: 10px;
    padding: 30px;
    text-align: center;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
    display: flex;
    flex-direction: column;
    min-height: 220px;
}

.card a {
    margin-top: auto;
}

@media (max-width: 768px) {
    .card-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    .card {
        padding: 15px;
        min-height: 160px;
    }
    .card i {
        font-size: 36px !important;
    }
    .card h3 {
        font-size: 18px !important;
    }
    .card p {
        font-size: 14px !important;
    }
    .card a {
        padding: 8px 16px !important;
        font-size: 12px !important;
        white-space: nowrap;
    }
}
</style>

<div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    <div style="text-align: center; margin-bottom: 40px;">
        <h1 style="font-size: 48px; font-weight: 700; color: #00d4ff; text-shadow: 0 2px 8px rgba(0, 212, 255, 0.3); margin-bottom: 20px;">
            Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!
        </h1>
        <p style="font-size: 18px; color: #cccccc; max-width: 600px; margin: 0 auto;">
            This is your member dashboard. Explore the features available to you as a valued member of 767 Gaming.
        </p>
    </div>

    <?php
    // Display success/error messages
    if (isset($_SESSION['success'])) {
        echo '<div style="max-width: 600px; margin: 0 auto 20px; padding: 15px; background: rgba(108, 207, 127, 0.1); border: 1px solid #6bcf7f; border-radius: 5px; color: #6bcf7f; text-align: center;">' . htmlspecialchars($_SESSION['success']) . '</div>';
        unset($_SESSION['success']);
    }
    if (isset($_SESSION['error'])) {
        echo '<div style="max-width: 600px; margin: 0 auto 20px; padding: 15px; background: rgba(255, 107, 107, 0.1); border: 1px solid #ff6b6b; border-radius: 5px; color: #ff6b6b; text-align: center;">' . htmlspecialchars($_SESSION['error']) . '</div>';
        unset($_SESSION['error']);
    }
    ?>

    <div class="card-grid">
        <div class="card">
            <i class="fas fa-crown" style="font-size: 48px; color: #ffd700; margin-bottom: 20px;"></i>
            <h3 style="font-size: 24px; font-weight: 600; margin-bottom: 15px;">Awardees</h3>
            <p style="color: #cccccc; margin-bottom: 20px;">View awarded members and their achievements.</p>
            <a href="awardees.php" style="display: inline-block; padding: 10px 20px; background: #ffd700; color: #000; text-decoration: none; border-radius: 5px; font-weight: 500;">View Awardees</a>
        </div>

        <div class="card">
            <i class="fas fa-users" style="font-size: 48px; color: #00d4ff; margin-bottom: 20px;"></i>
            <h3 style="font-size: 24px; font-weight: 600; margin-bottom: 15px;">Members</h3>
            <p style="color: #cccccc; margin-bottom: 20px;">View member information.</p>
            <a href="member_list.php" style="display: inline-block; padding: 10px 20px; background: #00d4ff; color: #000; text-decoration: none; border-radius: 5px; font-weight: 500;">View Members</a>
        </div>

        <div class="card">
            <i class="fas fa-exclamation-triangle" style="font-size: 48px; color: #ff6b6b; margin-bottom: 20px;"></i>
            <h3 style="font-size: 24px; font-weight: 600; margin-bottom: 15px;">Warnings</h3>
            <p style="color: #cccccc; margin-bottom: 20px;">View member warnings and disciplinary actions.</p>
            <a href="view_warnings.php" style="display: inline-block; padding: 10px 20px; background: #ff6b6b; color: #fff; text-decoration: none; border-radius: 5px; font-weight: 500;">View Warnings</a>
        </div>

        <div class="card">
            <i class="fas fa-medal" style="font-size: 48px; color: #ffd93d; margin-bottom: 20px;"></i>
            <h3 style="font-size: 24px; font-weight: 600; margin-bottom: 15px;">Medals</h3>
            <p style="color: #cccccc; margin-bottom: 20px;">View your achievements and medals.</p>
            <a href="view_medal.php" style="display: inline-block; padding: 10px 20px; background: #ffd93d; color: #000; text-decoration: none; border-radius: 5px; font-weight: 500;">View Medals</a>
        </div>

        <div class="card">
            <i class="fas fa-chart-line" style="font-size: 48px; color: #6bcf7f; margin-bottom: 20px;"></i>
            <h3 style="font-size: 24px; font-weight: 600; margin-bottom: 15px;">Stats</h3>
            <p style="color: #cccccc; margin-bottom: 20px;">Check your 767 gaming statistics.</p>
            <a href="view_matches.php" style="display: inline-block; padding: 10px 20px; background: #6bcf7f; color: #000; text-decoration: none; border-radius: 5px; font-weight: 500;">View Stats</a>
        </div>

        <div class="card">
            <i class="fas fa-calendar-alt" style="font-size: 48px; color: #c792ea; margin-bottom: 20px;"></i>
            <h3 style="font-size: 24px; font-weight: 600; margin-bottom: 15px;">Events</h3>
            <p style="color: #cccccc; margin-bottom: 20px;">View the calendar of events and add event images.</p>
            <a href="calendar.php" style="display: inline-block; padding: 10px 20px; background: #c792ea; color: #000; text-decoration: none; border-radius: 5px; font-weight: 500;">View Calendar</a>
        </div>
    </div>

</div>
