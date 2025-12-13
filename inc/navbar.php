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
            overflow: visible;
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

        .nav-title {
            font-size: 28px;
            font-weight: 700;
            color: #ffffff;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-shadow: 0 2px 8px rgba(0, 212, 255, 0.3);
        }

        .nav-menu {
            display: flex;
            list-style: none;
            gap: 30px;
            align-items: center;
            flex-wrap: nowrap;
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
            white-space: nowrap;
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

        @media (max-width: 1200px) {
            .nav-menu {
                gap: 20px;
            }
            .nav-link {
                font-size: 15px;
                padding: 9px 13px;
            }
        }

        @media (max-width: 1024px) {
            .nav-menu {
                gap: 15px;
            }
            .nav-link {
                font-size: 14px;
                padding: 8px 12px;
            }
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

        .nav-item.dropdown {
            position: relative;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background: linear-gradient(135deg, #2a2a2a 0%, #1f1f1f 100%);
            min-width: 160px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.3);
            z-index: 1100;
            border-radius: 6px;
            border: 1px solid #444;
            top: 100%;
            left: 0;
        }

        .nav-item.dropdown:hover .dropdown-content {
            display: block;
        }

        .nav-item.dropdown.active .dropdown-content {
            display: block;
        }

        .dropdown-content a {
            color: #cccccc;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .dropdown-content a:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
        }

        .dropdown-content a.active {
            background: rgba(0, 212, 255, 0.1);
            color: #00d4ff;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <div class="nav-logo">
                    <img src="images/logo/official_logo.png" alt="767 Gaming Logo">
                </div>
                <div class="nav-title">767 Gaming</div>
            </div>
            
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="view_history.php" class="nav-link">
                        <i class="fas fa-book-open"></i> History
                    </a>
                </li>
                <li class="nav-item">
                    <a href="view_about_us.php" class="nav-link">
                        <i class="fas fa-info-circle"></i> About Us
                    </a>
                </li>
                <li class="nav-item">
                    <a href="contact.php" class="nav-link">
                        <i class="fas fa-envelope"></i> Contact Us
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link">
                        <i class="fas fa-info-circle"></i> More info
                    </a>
                    <div class="dropdown-content">
                        <a href="awardees.php"><i class="fas fa-crown"></i> Awardees</a>
                        <a href="view_games.php"><i class="fas fa-gamepad"></i> Games</a>
                        <a href="member_list.php"><i class="fas fa-users"></i> Members</a>
                        <a href="view_medal.php"><i class="fas fa-medal"></i> Medal</a>
                        <a href="view_matches.php"><i class="fas fa-chart-line"></i> Stats</a>
                    </div>
                </li>
                <li class="nav-item">
                    <a href="#" onclick="showLoginModal()" class="nav-link" style="border-bottom: 1px solid #cccccc; padding-bottom: 3px; font-size: 18px;">
                        Login as Member
                    </a>
                </li>
            </ul>
            
            <div class="nav-toggle">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const navToggle = document.querySelector('.nav-toggle');
            const navMenu = document.querySelector('.nav-menu');

            navToggle.addEventListener('click', function() {
                navToggle.classList.toggle('active');
                navMenu.classList.toggle('active');
            });

            // Close mobile menu when clicking on a link
            document.querySelectorAll('.nav-link').forEach(link => {
                link.addEventListener('click', () => {
                    if (!link.closest('.nav-item.dropdown')) {
                        navToggle.classList.remove('active');
                        navMenu.classList.remove('active');
                    }
                });
            });

            // Close mobile menu when clicking on dropdown links
            document.querySelectorAll('.dropdown-content a').forEach(link => {
                link.addEventListener('click', () => {
                    navToggle.classList.remove('active');
                    navMenu.classList.remove('active');
                });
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

            // Set active for dropdown links
            document.querySelectorAll('.dropdown-content a').forEach(link => {
                const href = link.getAttribute('href');
                if (href === currentPath) {
                    link.classList.add('active');
                    // Also highlight the parent dropdown nav-link
                    link.closest('.nav-item.dropdown').querySelector('.nav-link').classList.add('active');
                } else {
                    link.classList.remove('active');
                }
            });

            // Mobile dropdown toggle
            if (window.innerWidth <= 768) {
                document.querySelectorAll('.nav-item.dropdown').forEach(item => {
                    item.addEventListener('click', function(e) {
                        if (e.target.closest('.dropdown-content')) {
                            // Let the dropdown link handle navigation
                            return;
                        }
                        e.preventDefault();
                        this.classList.toggle('active');
                    });
                });

                // Close dropdown when clicking outside
                document.addEventListener('click', function(e) {
                    const dropdowns = document.querySelectorAll('.nav-item.dropdown');
                    dropdowns.forEach(item => {
                        if (!item.contains(e.target)) {
                            item.classList.remove('active');
                        }
                    });
                });
            }
        });
    </script>

    <!-- Login Modal -->
    <div id="loginModal" style="display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5);">
        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: linear-gradient(135deg, #2a2a2a 0%, #1f1f1f 100%); padding: 30px; border-radius: 10px; box-shadow: 0 4px 20px rgba(0,0,0,0.5); width: 90%; max-width: 400px;">
            <span onclick="closeLoginModal()" style="position: absolute; top: 10px; right: 15px; color: #cccccc; font-size: 24px; cursor: pointer;">&times;</span>
            <div style="text-align: center; margin-bottom: 20px;">
                <img src="images/logo/official_logo.png" alt="767 Gaming Logo" style="width: 100px; height: 100px;">
            </div>
            <h2 style="color: #ffffff; text-align: center; margin-bottom: 20px;">Login as Member</h2>
            <div id="loginError" style="color: red; text-align: center; margin-bottom: 10px;"></div>
            <form action="login_logic.php" method="post">
                <div style="margin-bottom: 15px;">
                    <label for="username" style="color: #cccccc; display: block; margin-bottom: 5px;">Username:</label>
                    <input type="text" id="username" name="username" required style="width: 100%; padding: 10px; border: 1px solid #444; border-radius: 5px; background: #333; color: #ffffff;">
                </div>
                <div style="margin-bottom: 20px;">
                    <label for="password" style="color: #cccccc; display: block; margin-bottom: 5px;">Password:</label>
                    <input type="password" id="password" name="password" required style="width: 100%; padding: 10px; border: 1px solid #444; border-radius: 5px; background: #333; color: #ffffff;">
                </div>
                <div style="margin-bottom: 20px;">
                    <label for="remember" style="color: #cccccc;">
                        <input type="checkbox" id="remember" name="remember" style="margin-right: 5px;"> Remember Me
                    </label>
                </div>
                <button type="submit" style="width: 100%; padding: 12px; background: #00d4ff; color: #000; border: none; border-radius: 5px; font-size: 16px; cursor: pointer;">Login</button>
            </form>
        </div>
    </div>

    <script>
        function showLoginModal() {
            document.getElementById('loginModal').style.display = 'block';
        }

        function closeLoginModal() {
            document.getElementById('loginModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('loginModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }

        // Pre-fill form if localStorage exists
        const rememberStored = localStorage.getItem('remember');
        if (rememberStored === 'true') {
            document.getElementById('remember').checked = true;
            const usernameStored = localStorage.getItem('username');
            const passwordStored = localStorage.getItem('password');
            if (usernameStored) {
                document.getElementById('username').value = decodeURIComponent(usernameStored);
            }
            if (passwordStored) {
                document.getElementById('password').value = decodeURIComponent(passwordStored);
            }
        }

        // Check for login errors in URL and display modal
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('error')) {
            const error = urlParams.get('error');
            let message = '';
            if (error === 'empty') {
                message = 'Please fill in all fields.';
            } else if (error === 'user_not_exist') {
                message = 'User does not exist.';
            } else if (error === 'wrong_password') {
                message = 'Wrong password.';
            } else if (error === 'invalid') {
                message = 'Invalid username or password.';
            } else if (error === 'kicked') {
                const maxSeverity = urlParams.get('max_severity');
                const reason = decodeURIComponent(urlParams.get('reason'));
                message = `WARNING: You have been kicked out from 767 group due to reaching a maximum severity level of ${maxSeverity}. Reason: ${reason}`;
            } else if (error === 'inactive') {
                message = 'Your account is inactive.';
            }
            if (message) {
                document.getElementById('loginError').innerText = message;
                showLoginModal();
            }
        }

        // Handle remember me functionality
        document.querySelector('#loginModal form').addEventListener('submit', function(e) {
            const remember = document.getElementById('remember').checked;
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            if (remember) {
                localStorage.setItem('username', encodeURIComponent(username));
                localStorage.setItem('password', encodeURIComponent(password));
                localStorage.setItem('remember', 'true');
            } else {
                localStorage.removeItem('username');
                localStorage.removeItem('password');
                localStorage.removeItem('remember');
            }
        });
    </script>