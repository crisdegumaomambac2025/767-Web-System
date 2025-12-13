<?php
$page_title = 'About Us';
include_once 'config/database.php';
$aboutUsParagraph = getAboutUs($pdo);
?>

<?php include 'inc/navbar.php'; ?>

<style>
    /* About Us Specific Styles */
    .main-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
        display: flex;
        justify-content: space-between;
        align-items: stretch;
        min-height: calc(100vh - 160px);
        gap: 20px;
    }

    .left-column {
        flex: 1;
        max-width: 60%;
    }

    .right-column {
        flex: 1;
        max-width: 35%;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .about-image {
        max-width: 100%;
        height: auto;
        border-radius: 10px;
        margin-top: 60px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
    }

    .about-card {
        padding: 20px;
        max-width: 100%;
        width: 100%;
        position: relative;
    }

    .about-title {
        font-size: 28px;
        font-weight: 700;
        color: #ffffff;
        text-align: center;
        margin-bottom: 15px;
        text-transform: uppercase;
        letter-spacing: 2px;
        text-shadow: 0 4px 15px rgba(0, 212, 255, 0.3);
    }

    .about-subtitle {
        font-size: 14px;
        color: #00d4ff;
        text-align: center;
        margin-bottom: 20px;
        font-weight: 500;
        letter-spacing: 1px;
    }

    .about-content {
        font-size: 14px;
        color: #cccccc;
        line-height: 1.7;
        text-align: justify;
        text-justify: inter-word;
        margin-bottom: 20px;
    }

    .about-content p {
        margin-bottom: 10px;
    }

    .motto-section {
        text-align: center;
        padding: 12px;
        background: linear-gradient(135deg, #1a1a1a 0%, #0f0f0f 100%);
        border-radius: 10px;
        border: 1px solid #444;
        margin-top: 20px;
    }

    .motto-title {
        font-size: 16px;
        color: #00d4ff;
        font-weight: 600;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 2px;
    }

    .motto-text {
        font-size: 14px;
        color: #ffffff;
        font-weight: 500;
        font-style: italic;
        text-shadow: 0 2px 8px rgba(0, 212, 255, 0.2);
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .main-container {
            max-width: 1000px;
            padding: 30px 20px;
        }

        .about-title {
            font-size: 32px;
        }

        .about-content {
            font-size: 15px;
        }
    }

    @media (max-width: 768px) {
        .main-container {
            flex-direction: column;
            padding: 20px 10px;
            min-height: calc(100vh - 140px);
            gap: 20px;
        }

        .left-column, .right-column {
            max-width: 100%;
            flex: none;
        }

        .about-card {
            padding: 25px 20px;
            max-width: 100%;
        }

        .about-title {
            font-size: 28px;
            letter-spacing: 2px;
        }

        .about-subtitle {
            font-size: 16px;
        }

        .about-content {
            font-size: 15px;
            line-height: 1.6;
        }

        .motto-text {
            font-size: 18px;
        }
    }

    @media (max-width: 480px) {
        .about-card {
            padding: 15px 10px;
        }

        .about-title {
            font-size: 24px;
            letter-spacing: 1px;
        }

        .about-content {
            font-size: 14px;
        }

        .motto-section {
            padding: 15px;
        }

        .motto-text {
            font-size: 16px;
        }
    }

    @media (max-width: 320px) {
        .main-container {
            padding: 10px 5px;
            gap: 10px;
        }

        .about-card {
            padding: 10px 5px;
        }

        .about-title {
            font-size: 20px;
            letter-spacing: 0.5px;
        }

        .about-subtitle {
            font-size: 14px;
        }

        .about-content {
            font-size: 13px;
            line-height: 1.5;
        }

        .motto-text {
            font-size: 14px;
        }

        .about-image {
            margin-top: 20px;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add fade-in animation to the about card
    const card = document.querySelector('.about-card');
    card.style.opacity = '0';
    card.style.transform = 'translateY(30px)';
    setTimeout(() => {
        card.style.transition = 'all 0.8s ease';
        card.style.opacity = '1';
        card.style.transform = 'translateY(0)';
    }, 200);
});
</script>

<div class="main-container">
    <div class="left-column">
        <div class="about-card">
            <h1 class="about-title">About 767 Gaming</h1>
            <p class="about-subtitle">Our Story, Our Brotherhood, Our Legacy</p>

            <div class="about-content">
                <?php echo $aboutUsParagraph; ?>
            </div>

            <div class="motto-section">
                <div class="motto-title">Group Motto</div>
                <div class="motto-text">"767 – Stay calm, play smart, win together."</div>
            </div>
        </div>
    </div>
    <div class="right-column">
        <img src="images/about_us_picture/about_us_767.png" alt="767 Gaming" class="about-image">
    </div>
</div>

</body>
</html>