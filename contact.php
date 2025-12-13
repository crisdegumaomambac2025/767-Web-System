<?php
$page_title = 'Contact Us';
include_once 'config/database.php';
?>

<?php include 'inc/navbar.php'; ?>

<style>
    /* Contact Us Specific Styles */
    .main-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px 15px;
        display: flex;
        flex-direction: column;
        align-items: center;
        min-height: calc(100vh - 160px);
    }

    .contact-title {
        font-size: 36px;
        font-weight: 700;
        color: #ffffff;
        text-align: center;
        margin-bottom: 20px;
        text-transform: uppercase;
        letter-spacing: 2px;
        text-shadow: 0 4px 15px rgba(0, 212, 255, 0.3);
    }

    .contact-subtitle {
        font-size: 18px;
        color: #00d4ff;
        text-align: center;
        margin-bottom: 30px;
        font-weight: 500;
        letter-spacing: 1px;
    }

    .contact-content {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
        align-items: start;
        width: 100%;
    }

    .social-media-section {
        background: linear-gradient(135deg, #1a1a1a 0%, #0f0f0f 100%);
        border: 1px solid #444;
        border-radius: 10px;
        padding: 20px;
        text-align: center;
    }

    .social-title {
        font-size: 20px;
        color: #00d4ff;
        font-weight: 600;
        margin-bottom: 15px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .discord-info {
        color: #cccccc;
        font-size: 14px;
        line-height: 1.5;
        margin-bottom: 15px;
    }

    .discord-link {
        display: inline-block;
        background: #5865f2;
        color: #ffffff;
        padding: 10px 20px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 500;
        font-size: 14px;
        transition: all 0.3s ease;
        margin-top: 15px;
    }

    .discord-link:hover {
        background: #4752c4;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(88, 101, 242, 0.3);
    }

    .contact-form-section {
        background: linear-gradient(135deg, #1a1a1a 0%, #0f0f0f 100%);
        border: 1px solid #444;
        border-radius: 10px;
        padding: 20px;
    }

    .form-title {
        font-size: 20px;
        color: #00d4ff;
        font-weight: 600;
        margin-bottom: 15px;
        text-transform: uppercase;
        letter-spacing: 1px;
        text-align: center;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-label {
        display: block;
        color: #cccccc;
        font-size: 14px;
        margin-bottom: 6px;
        font-weight: 500;
    }

    .form-input,
    .form-textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #444;
        border-radius: 5px;
        background: #333;
        color: #ffffff;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .form-input:focus,
    .form-textarea:focus {
        outline: none;
        border-color: #00d4ff;
        box-shadow: 0 0 10px rgba(0, 212, 255, 0.3);
    }

    .form-textarea {
        resize: vertical;
        min-height: 100px;
    }

    .submit-btn {
        width: 100%;
        padding: 12px;
        background: #00d4ff;
        color: #000;
        border: none;
        border-radius: 5px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .submit-btn:hover {
        background: #0099cc;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0, 212, 255, 0.3);
    }

    .success-message {
        background: #4CAF50;
        color: #ffffff;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
        text-align: center;
    }

    .error-message {
        background: #f44336;
        color: #ffffff;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
        text-align: center;
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .contact-content {
            grid-template-columns: 1fr;
            gap: 20px;
        }
    }

    @media (max-width: 768px) {
        .main-container {
            padding: 15px 10px;
            min-height: calc(100vh - 140px);
        }

        .contact-title {
            font-size: 28px;
            letter-spacing: 1px;
        }

        .contact-subtitle {
            font-size: 16px;
        }

        .social-media-section,
        .contact-form-section {
            padding: 15px;
        }

        .social-title,
        .form-title {
            font-size: 18px;
        }
    }

    @media (max-width: 480px) {
        .contact-title {
            font-size: 24px;
            letter-spacing: 1px;
        }

        .social-media-section,
        .contact-form-section {
            padding: 12px;
        }
    }

    @media (max-width: 320px) {
        .main-container {
            padding: 10px 5px;
        }

        .contact-title {
            font-size: 20px;
            letter-spacing: 0.5px;
        }

        .contact-subtitle {
            font-size: 14px;
        }

        .contact-content {
            gap: 15px;
        }

        .social-media-section,
        .contact-form-section {
            padding: 10px;
        }

        .social-title,
        .form-title {
            font-size: 16px;
        }

        .discord-info {
            font-size: 13px;
        }

        .form-label {
            font-size: 13px;
        }

        .form-input,
        .form-textarea {
            padding: 8px;
            font-size: 13px;
        }

        .submit-btn {
            padding: 10px;
            font-size: 13px;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add fade-in animation to the content
    const content = document.querySelector('.contact-content');
    content.style.opacity = '0';
    content.style.transform = 'translateY(30px)';
    setTimeout(() => {
        content.style.transition = 'all 0.8s ease';
        content.style.opacity = '1';
        content.style.transform = 'translateY(0)';
    }, 200);
});
</script>

<div class="main-container">
    <h1 class="contact-title">Contact Us</h1>
    <p class="contact-subtitle">Where to Contact the 767?</p>

    <div class="contact-content">
            <!-- Social Media Section -->
            <div class="social-media-section">
                <h2 class="social-title">Join Our Discord</h2>
                <p class="discord-info">
                    Connect with the 767 Gaming community on Discord! Join our server to chat with members, 
                    get updates on matches, and be part of the brotherhood.
                </p>
                <p class="discord-info">
                    <strong>Server:</strong> 767 - Seven Six Seven<br>
                    <strong>Invite Link:</strong> <a href="https://discord.gg/ykGsYNktzX" style="color: #00d4ff;" target="_blank" rel="noopener noreferrer">https://discord.gg/ykGsYNktzX</a>
                </p>
                <a href="https://discord.gg/ykGsYNktzX" class="discord-link" target="_blank" rel="noopener noreferrer">
                    <i class="fab fa-discord"></i> Join Discord Server
                </a>
            </div>

            <!-- Contact Form Section -->
            <div class="contact-form-section">
                <h2 class="form-title">Send Us a Message</h2>

                <?php
                if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                    $discord_name_id = trim($_POST['discord_name_id'] ?? '');
                    $email = trim($_POST['email'] ?? '');
                    $statement = trim($_POST['statement'] ?? '');

                    if (empty($discord_name_id) || empty($email) || empty($statement)) {
                        echo '<div class="error-message">Please fill in all fields.</div>';
                    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        echo '<div class="error-message">Please enter a valid email address.</div>';
                    } else {
                        try {
                            $stmt = $pdo->prepare("INSERT INTO contact (discord_name_id, email, statement) VALUES (?, ?, ?)");
                            $stmt->execute([$discord_name_id, $email, $statement]);
                            echo '<div class="success-message">Thank you for your message! We\'ll get back to you soon.</div>';
                        } catch (PDOException $e) {
                            echo '<div class="error-message">An error occurred. Please try again later.</div>';
                        }
                    }
                }
                ?>

                <form method="post" action="">
                    <div class="form-group">
                        <label for="discord_name_id" class="form-label">Discord Name/ID:</label>
                        <input type="text" id="discord_name_id" name="discord_name_id" class="form-input" placeholder="e.g., YourName#1234" required>
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">Email Address:</label>
                        <input type="email" id="email" name="email" class="form-input" placeholder="your.email@example.com" required>
                    </div>

                    <div class="form-group">
                        <label for="statement" class="form-label">Message:</label>
                        <textarea id="statement" name="statement" class="form-textarea" placeholder="Tell us how we can help you..." required></textarea>
                    </div>

                    <button type="submit" class="submit-btn">Send Message</button>
                </form>
            </div>
        </div>
    </div>

</body>
</html>