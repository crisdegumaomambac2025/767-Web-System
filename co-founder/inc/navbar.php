<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? '767 Gaming - ' . $page_title : '767 Gaming'; ?></title>
    <?php include 'page_icon.html'; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <?php
    require_once '../config/database.php';
    $userId = getCurrentUserId();
    $stmt = $pdo->prepare("SELECT u.name, u.username, u.profile_picture, r.rank_name, r.rank_icon FROM users u JOIN ranks r ON u.rank_id = r.id WHERE u.id = :id");
    $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
    $stmt->execute();
    $user = $stmt->fetch();
    $rankColor = '';
    switch ($user['rank_name']) {
        case 'Founder': $rankColor = 'gold'; break;
        case 'Co-Founder': $rankColor = 'gray'; break;
        case 'Leader': $rankColor = 'blue'; break;
        case 'OG': $rankColor = 'violet'; break;
        default: $rankColor = '#ffffff';
    }
    ?>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Rajdhani', sans-serif;
            background: linear-gradient(135deg, #1a1a1a 0%, #2c2c2c 100%);
            color: #ffffff;
            min-height: 100vh;
            padding-top: 80px;
        }

        .navbar {
            background: linear-gradient(90deg, #2a2a2a 0%, #1f1f1f 100%);
            border-bottom: 2px solid #444;
            padding: 15px 0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            width: 100%;
            z-index: 1000;
        }

        .navbar::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent, #00d4ff, transparent);
            animation: slide 3s infinite;
        }

        @keyframes slide {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 15px;
            text-decoration: none;
            color: inherit;
        }

        .nav-logo {
            width: 50px;
            height: 50px;
            background: transparent;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            border: 2px solid #00d4ff;
            font-size: 24px;
            font-weight: 700;
            color: #ffffff;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .nav-logo:hover {
            border-color: #0099cc;
            box-shadow: 0 0 15px rgba(0, 212, 255, 0.3);
        }

        .nav-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .profile-pic {
            width: 40px;
            height: 40px;
            border-radius: 5px;
            object-fit: cover;
            border: 2px solid #00d4ff;
            transition: all 0.3s ease;
        }

        .profile-pic:hover {
            border-color: #0099cc;
            box-shadow: 0 0 10px rgba(0, 212, 255, 0.3);
        }

        #settings-toggle:hover {
            background: none !important;
        }

        .nav-item.dropdown {
            position: relative;
        }

        .rank-display {
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 10px;
            color: #cccccc;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 500;
            white-space: nowrap;
        }

        .nav-title {
            font-size: 22px;
            font-weight: 700;
            color: #ffffff;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-shadow: 0 2px 8px rgba(0, 212, 255, 0.3);
            text-decoration: none;
            white-space: nowrap;
        }

        .nav-menu {
            display: flex;
            list-style: none;
            gap: 30px;
            align-items: center;
        }

        .nav-item {
            position: relative;
        }

        .nav-link {
            text-decoration: none;
            color: #cccccc;
            font-size: 16px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 10px 15px;
            border-radius: 6px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #00d4ff, #0099cc);
            transition: width 0.3s ease;
        }

        .nav-link:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        .nav-link:hover::before {
            width: 100%;
        }

        .nav-link.active {
            color: #00d4ff;
            background: rgba(0, 212, 255, 0.1);
        }

        .dropdown {
            position: relative;
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: #2a2a2a;
            border: 1px solid #444;
            border-radius: 5px;
            min-width: 150px;
            display: none;
            z-index: 1001;
        }

        .dropdown-menu.active {
            display: block;
        }

        .dropdown-menu a {
            display: block;
            padding: 10px 15px;
            color: #cccccc;
            text-decoration: none;
            text-transform: none;
            font-size: 14px;
        }

        .dropdown-menu a:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
        }

        .nav-toggle {
            display: none;
            flex-direction: column;
            cursor: pointer;
            gap: 4px;
        }

        .nav-toggle span {
            width: 25px;
            height: 3px;
            background: #cccccc;
            border-radius: 3px;
            transition: all 0.3s ease;
        }

        @media (max-width: 768px) {
            .nav-menu {
                position: fixed;
                top: 70px;
                right: -100%;
                width: 100%;
                height: calc(100vh - 70px);
                background: linear-gradient(135deg, #2a2a2a 0%, #1f1f1f 100%);
                flex-direction: column;
                justify-content: flex-start;
                align-items: center;
                padding-top: 50px;
                transition: right 0.3s ease;
                z-index: 1000;
            }

            .nav-menu.active {
                right: 0;
            }

            .nav-toggle {
                display: flex;
            }

            .nav-toggle.active span:nth-child(1) {
                transform: rotate(45deg) translate(5px, 5px);
            }

            .nav-toggle.active span:nth-child(2) {
                opacity: 0;
            }

            .nav-toggle.active span:nth-child(3) {
                transform: rotate(-45deg) translate(7px, -6px);
            }

            .nav-link {
                font-size: 18px;
                padding: 15px 20px;
                width: 200px;
                text-align: center;
            }

            .dropdown-menu {
                position: static;
                display: none;
                width: 200px;
                margin-top: 10px;
            }

            .rank-display {
                display: block;
                position: static;
                transform: none;
                left: auto;
                bottom: auto;
                text-align: center;
                margin-top: 5px;
                font-size: 12px;
            }
        }

        @media (max-width: 480px) {
            .nav-title {
                font-size: 20px;
                letter-spacing: 1px;
            }

            .nav-logo {
                width: 40px;
                height: 40px;
                font-size: 20px;
            }
        }
    </style>

    <style>
        /* Modal Styles */
        .navbar-modal-overlay {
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

        .navbar-modal-container {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: linear-gradient(135deg, #2a2a2a 0%, #1f1f1f 100%);
            border: 2px solid #00d4ff;
            border-radius: 10px;
            padding: 32px 28px 24px 28px; /* Increased padding for more space */
            width: 90%;
            max-width: 400px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 0 20px 0; /* Add bottom padding for header separation */
            border-bottom: 1px solid #444;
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

        #change-password-form {
            padding: 20px;
        }

        .form-group {
            margin-bottom: 22px; /* More space between fields */
        }

        .form-group label {
            display: block;
            color: #cccccc;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 5px;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            background: #333;
            border: 1px solid #555;
            border-radius: 5px;
            color: #ffffff;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: #00d4ff;
            box-shadow: 0 0 10px rgba(0, 212, 255, 0.3);
        }

        .modal-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 30px;
        }

        .btn-cancel, .btn-submit {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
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

        @media (max-width: 480px) {
            .navbar-modal-container {
                width: 95%;
            }

            .modal-header h2 {
                font-size: 20px;
            }
        }

        /* File Input Styles */
        .file-input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .file-input-wrapper input[type="file"] {
            position: absolute;
            opacity: 0;
            width: 0.1px;
            height: 0.1px;
            overflow: hidden;
        }

        .file-input-label {
            display: inline-block;
            padding: 10px 15px;
            background: #555;
            color: #cccccc;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
            font-weight: 500;
        }

        .file-input-label:hover {
            background: #666;
            color: #ffffff;
        }

        #file-name {
            color: #cccccc;
            font-size: 14px;
            flex: 1;
        }

        /* Current Profile Picture Display */
        .profile-pic-container {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .profile-pic-display {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
            border: 2px solid #00d4ff;
            flex-shrink: 0;
        }

        /* Password Input Styles */
        .password-input-container {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #cccccc;
            font-size: 14px;
            opacity: 0.5;
            transition: color 0.3s ease, opacity 0.3s ease;
        }

        .password-toggle:hover {
            color: #ffffff;
            opacity: 1;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <a href="home.php" class="nav-logo">
                    <img src="../images/logo/official_logo.png" alt="767 Gaming Logo">
                </a>
                <a href="home.php" class="nav-title">767 Gaming</a>
            </div>
            
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="awardees.php" class="nav-link">
                        <i class="fas fa-crown"></i> Awardees
                    </a>
                </li>
                <li class="nav-item">
                    <a href="member_list.php" class="nav-link">
                        <i class="fas fa-users"></i> Members
                    </a>
                </li>
                <li class="nav-item">
                    <a href="view_warnings.php" class="nav-link">
                        <i class="fas fa-exclamation-triangle"></i> Warnings
                    </a>
                </li>
                <li class="nav-item">
                    <a href="view_medal.php" class="nav-link">
                        <i class="fas fa-medal"></i> Medal
                    </a>
                </li>
                <li class="nav-item">
                    <a href="view_matches.php" class="nav-link">
                        <i class="fas fa-chart-line"></i> Stats
                    </a>
                </li>
                <li class="nav-item">
                    <a href="calendar.php" class="nav-link">
                        <i class="fas fa-calendar-alt"></i> Events
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link" id="settings-toggle">
                        <img src="../images/profile_picture/<?php echo htmlspecialchars($user['profile_picture'] ?: 'trigger_pp.png'); ?>" alt="Profile" class="profile-pic">
                    </a>
                    <span class="rank-display"><?php echo htmlspecialchars($user['rank_name'] ?? ''); ?></span>
                    <div class="dropdown-menu" id="settings-menu">
                        <a href="#" id="profile-link">Profile</a>
                        <a href="#" id="change-password-link">Change Password</a>
                        <a href="logout.php">Logout</a>
                    </div>
                </li>
            </ul>
            
            <div class="nav-toggle">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <!-- Change Password Modal -->
    <div id="change-password-modal" class="navbar-modal-overlay">
        <div class="navbar-modal-container">
            <div class="modal-header">
                <h2>Change Password</h2>
                <button class="modal-close" id="modal-close">&times;</button>
            </div>
            <form id="change-password-form" method="POST" action="change_password.php">
                <div class="form-group">
                    <label for="current-password">Current Password</label>
                    <div class="password-input-container">
                        <input type="password" id="current-password" name="current_password" placeholder="Enter your current password" required>
                        <span class="password-toggle" data-target="current-password">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                </div>
                <div class="form-group">
                    <label for="new-password">New Password</label>
                    <div class="password-input-container">
                        <input type="password" id="new-password" name="new_password" placeholder="Enter your new password" required>
                        <span class="password-toggle" data-target="new-password">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                </div>
                <div class="form-group">
                    <label for="confirm-password">Confirm New Password</label>
                    <div class="password-input-container">
                        <input type="password" id="confirm-password" name="confirm_password" placeholder="Confirm your new password" required>
                        <span class="password-toggle" data-target="confirm-password">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-cancel" id="cancel-btn">Cancel</button>
                    <button type="submit" class="btn-submit">Change Password</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Profile Modal -->
    <div id="profile-modal" class="navbar-modal-overlay">
        <div class="navbar-modal-container">
            <div class="modal-header">
                <h2>Edit Profile</h2>
                <button class="modal-close" id="profile-modal-close">&times;</button>
            </div>
            <form id="profile-form" method="POST" action="change_profile.php" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="profile-picture">Profile Picture</label>
                    <div class="profile-pic-container">
                        <img src="../images/profile_picture/<?php echo htmlspecialchars($user['profile_picture'] ?: 'trigger_pp.png'); ?>" alt="Current Profile Picture" class="profile-pic-display">
                        <div class="file-input-wrapper">
                            <input type="file" id="profile-picture" name="profile_picture" accept="image/*">
                            <label for="profile-picture" class="file-input-label">
                                <i class="fas fa-upload"></i> Choose File
                            </label>
                            <span id="file-name">No file chosen</span>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['username'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label for="rank">Rank</label>
                    <input type="text" id="rank" name="rank" value="<?php echo htmlspecialchars($user['rank_name'] ?? ''); ?>" readonly>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-cancel" id="profile-cancel-btn">Cancel</button>
                    <button type="submit" class="btn-submit">Update Profile</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const navToggle = document.querySelector('.nav-toggle');
            const navMenu = document.querySelector('.nav-menu');
            const settingsToggle = document.getElementById('settings-toggle');
            const settingsMenu = document.getElementById('settings-menu');

            navToggle.addEventListener('click', function() {
                navToggle.classList.toggle('active');
                navMenu.classList.toggle('active');
            });

            settingsToggle.addEventListener('click', function(e) {
                e.preventDefault();
                settingsMenu.classList.toggle('active');
            });

            // Close mobile menu when clicking on a link
            document.querySelectorAll('.nav-link').forEach(link => {
                if (!link.id) { // Exclude settings toggle
                    link.addEventListener('click', () => {
                        navToggle.classList.remove('active');
                        navMenu.classList.remove('active');
                        settingsMenu.classList.remove('active');
                    });
                }
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.dropdown')) {
                    settingsMenu.classList.remove('active');
                }
            });

            // Set active class based on current page
            const currentPath = window.location.pathname.split('/').pop();
            document.querySelectorAll('.nav-link').forEach(link => {
                const href = link.getAttribute('href');
                if (href === currentPath) {
                    link.classList.add('active');
                } else {
                    link.classList.remove('active');
                }
            });

            // Modal functionality
            const changePasswordLink = document.getElementById('change-password-link');
            const modal = document.getElementById('change-password-modal');
            const modalClose = document.getElementById('modal-close');
            const cancelBtn = document.getElementById('cancel-btn');
            const form = document.getElementById('change-password-form');

            // Open modal
            changePasswordLink.addEventListener('click', function(e) {
                e.preventDefault();
                modal.style.display = 'block';
                document.body.style.overflow = 'hidden';
            });

            // Close modal functions
            function closeModal() {
                modal.style.display = 'none';
                document.body.style.overflow = 'auto';
                form.reset();
            }

            modalClose.addEventListener('click', closeModal);
            cancelBtn.addEventListener('click', closeModal);

            // Close modal when clicking outside
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    closeModal();
                }
            });

            // Form validation
            form.addEventListener('submit', function(e) {
                const newPassword = document.getElementById('new-password').value;
                const confirmPassword = document.getElementById('confirm-password').value;

                if (newPassword !== confirmPassword) {
                    e.preventDefault();
                    alert('New passwords do not match!');
                    return;
                }

                if (newPassword.length < 6) {
                    e.preventDefault();
                    alert('New password must be at least 6 characters long!');
                    return;
                }
            });

            // Password toggle functionality
            document.querySelectorAll('.password-toggle').forEach(toggle => {
                toggle.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-target');
                    const input = document.getElementById(targetId);
                    const icon = this.querySelector('i');

                    if (input.type === 'password') {
                        input.type = 'text';
                        icon.classList.remove('fa-eye');
                        icon.classList.add('fa-eye-slash');
                    } else {
                        input.type = 'password';
                        icon.classList.remove('fa-eye-slash');
                        icon.classList.add('fa-eye');
                    }
                });
            });

            // Profile modal functionality
            const profileLink = document.getElementById('profile-link');
            const profileModal = document.getElementById('profile-modal');
            const profileModalClose = document.getElementById('profile-modal-close');
            const profileCancelBtn = document.getElementById('profile-cancel-btn');
            const profileForm = document.getElementById('profile-form');
            const fileInput = document.getElementById('profile-picture');
            const fileName = document.getElementById('file-name');

            // Open profile modal
            profileLink.addEventListener('click', function(e) {
                e.preventDefault();
                profileModal.style.display = 'block';
                document.body.style.overflow = 'hidden';
            });

            // Close profile modal functions
            function closeProfileModal() {
                profileModal.style.display = 'none';
                document.body.style.overflow = 'auto';
                profileForm.reset();
                fileName.textContent = 'No file chosen';
            }

            profileModalClose.addEventListener('click', closeProfileModal);
            profileCancelBtn.addEventListener('click', closeProfileModal);

            // Close profile modal when clicking outside
            profileModal.addEventListener('click', function(e) {
                if (e.target === profileModal) {
                    closeProfileModal();
                }
            });

            // Update file name display
            fileInput.addEventListener('change', function() {
                if (fileInput.files.length > 0) {
                    fileName.textContent = fileInput.files[0].name;
                } else {
                    fileName.textContent = 'No file chosen';
                }
            });

            // Profile form validation
            profileForm.addEventListener('submit', function(e) {
                const name = document.getElementById('name').value.trim();
                const username = document.getElementById('username').value.trim();

                if (!name || !username) {
                    e.preventDefault();
                    alert('Name and username are required!');
                    return;
                }
            });
        });
    </script>

    <?php 
    // Include the floating message system
    include 'floating_message.php'; 
    ?>
</body>
</html>
