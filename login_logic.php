<?php
session_start();
include 'config/database.php';
include 'config/session.php';
include 'inc/bcrypt.php';

function buildRedirect($referer, $params) {
    $separator = strpos($referer, '?') !== false ? '&' : '?';
    return $referer . $separator . $params;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        header('Location: ' . buildRedirect($_SERVER['HTTP_REFERER'], 'error=empty'));
        exit;
    }

    // Query user - allow all users regardless of status
    $stmt = $pdo->prepare("SELECT u.id, u.password, u.name, r.rank_name as rank, rr.rank_name as role, u.status FROM users u INNER JOIN ranks r ON u.rank_id = r.id INNER JOIN ranks rr ON u.role_id = rr.id WHERE u.username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if (!$user) {
        header('Location: ' . buildRedirect($_SERVER['HTTP_REFERER'], 'error=user_not_exist'));
        exit;
    }

    if ($user['status'] != 'Active') {
        if ($user['status'] == 'Kicked') {
            // Clear any existing session for role-based access control
            clearUserSession();
            
            // Fetch maximum severity and the reason for the highest severity warning
            $stmt2 = $pdo->prepare("SELECT MAX(CAST(severity AS UNSIGNED)) as max_severity FROM warnings WHERE user_id = ?");
            $stmt2->execute([$user['id']]);
            $total = $stmt2->fetch();
            $max_severity = $total ? $total['max_severity'] : 0;

            $stmt3 = $pdo->prepare("SELECT reason FROM warnings WHERE user_id = ? AND severity = ? ORDER BY created_at DESC LIMIT 1");
            $stmt3->execute([$user['id'], $max_severity]);
            $warning = $stmt3->fetch();
            $reason = $warning ? $warning['reason'] : 'No specific reason provided';
            $reason = str_replace('?', ' ', $reason); // Clean the reason to avoid URL-like artifacts

            header('Location: ' . buildRedirect($_SERVER['HTTP_REFERER'], 'error=kicked&max_severity=' . $max_severity . '&reason=' . urlencode($reason)));
            exit;
        } else {
            header('Location: ' . buildRedirect($_SERVER['HTTP_REFERER'], 'error=inactive'));
            exit;
        }
    }

    if (!verify_password($password, $user['password'])) {
        header('Location: ' . buildRedirect($_SERVER['HTTP_REFERER'], 'error=wrong_password'));
        exit;
    }

    // Successful login - set session data using RBAC function
    setUserSession($user);

    // Handle Remember Me
    if (isset($_POST['remember'])) {
        setcookie('username', $username, time() + 3600 * 24 * 30, '/'); // 30 days
        setcookie('password', $password, time() + 3600 * 24 * 30, '/'); // 30 days
    }

    // Redirect based on role
    $role = $user['role'];
    switch ($role) {
        case 'Founder':
            header('Location: founder/home.php');
            break;
        case 'Co-Founder':
            header('Location: co-founder/home.php');
            break;
        case 'Leader':
            header('Location: leader/home.php');
            break;
        case 'OG':
        default:
            header('Location: og/home.php');
            break;
    }
    exit;
}
?>