<?php
/**
 * Session Management and Role-Based Access Control (RBAC)
 *
 * This file provides functions for managing user sessions and enforcing
 * role-based access control based on the defined roles:
 * - Founder
 * - Co-Founder
 * - Leader
 * - OG
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check if user is logged in
 *
 * @return bool True if user is logged in, false otherwise
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Get the current user's role
 *
 * @return string|null The user's role or null if not logged in
 */
function getCurrentUserRole() {
    return $_SESSION['user_role'] ?? null;
}

/**
 * Get the current user's ID
 *
 * @return int|null The user's ID or null if not logged in
 */
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get the current user's name
 *
 * @return string|null The user's name or null if not logged in
 */
function getCurrentUserName() {
    return $_SESSION['user_name'] ?? null;
}

/**
 * Check if current user has a specific role
 *
 * @param string $role The role to check
 * @return bool True if user has the role, false otherwise
 */
function hasRole($role) {
    $currentRole = getCurrentUserRole();
    return $currentRole === $role;
}

/**
 * Check if current user has any of the specified roles
 *
 * @param array $roles Array of roles to check
 * @return bool True if user has any of the roles, false otherwise
 */
function hasAnyRole(array $roles) {
    $currentRole = getCurrentUserRole();
    return in_array($currentRole, $roles);
}

/**
 * Check if current user has all of the specified roles
 *
 * @param array $roles Array of roles to check
 * @return bool True if user has all roles, false otherwise
 */
function hasAllRoles(array $roles) {
    $currentRole = getCurrentUserRole();
    return count($roles) === 1 && in_array($currentRole, $roles);
}

/**
 * Require user to be logged in, redirect if not
 *
 * @param string $redirectUrl URL to redirect to if not logged in (default: login page)
 */
function requireLogin($redirectUrl = 'index.php') {
    if (!isLoggedIn()) {
        header("Location: $redirectUrl");
        exit;
    }
}

/**
 * Require user to have a specific role, redirect if not
 *
 * @param string $role Required role
 * @param string $redirectUrl URL to redirect to if unauthorized (default: index.php)
 */
function requireRole($role, $redirectUrl = 'index.php') {
    requireLogin($redirectUrl);

    if (!hasRole($role)) {
        $_SESSION['error'] = "You do not have permission to access this page.";
        header("Location: $redirectUrl");
        exit;
    }
}

/**
 * Require user to have any of the specified roles, redirect if not
 *
 * @param array $roles Array of acceptable roles
 * @param string $redirectUrl URL to redirect to if unauthorized (default: index.php)
 */
function requireAnyRole(array $roles, $redirectUrl = 'index.php') {
    requireLogin($redirectUrl);

    if (!hasAnyRole($roles)) {
        $_SESSION['error'] = "You do not have permission to access this page.";
        header("Location: $redirectUrl");
        exit;
    }
}

/**
 * Validate and sanitize user input data
 *
 * @param mixed $data Data to validate
 * @param string $type Type of validation (string, int, email, etc.)
 * @return mixed Sanitized data or false if invalid
 */
function validateInput($data, $type = 'string') {
    switch ($type) {
        case 'string':
            $data = trim($data);
            $data = filter_var($data, FILTER_SANITIZE_STRING);
            return $data !== false ? $data : false;

        case 'int':
            return filter_var($data, FILTER_VALIDATE_INT);

        case 'email':
            $data = trim($data);
            return filter_var($data, FILTER_VALIDATE_EMAIL);

        case 'url':
            return filter_var($data, FILTER_VALIDATE_URL);

        default:
            return false;
    }
}

/**
 * Validate role against allowed roles
 *
 * @param string $role Role to validate
 * @return bool True if role is valid, false otherwise
 */
function validateRole($role) {
    $allowedRoles = ['Founder', 'Co-Founder', 'Leader', 'OG'];
    return in_array($role, $allowedRoles);
}

/**
 * Set user session data after successful login
 *
 * @param array $user User data from database
 */
function setUserSession($user) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['user_rank'] = $user['rank'];
    $_SESSION['login_time'] = time();
}

/**
 * Clear user session data (logout)
 */
function clearUserSession() {
    session_unset();
    session_destroy();
    session_start(); // Start a new session
}

/**
 * Check if session has expired based on timeout
 *
 * @param int $timeout Timeout in seconds (default: 3600 = 1 hour)
 * @return bool True if session expired, false otherwise
 */
function isSessionExpired($timeout = 3600) {
    $loginTime = $_SESSION['login_time'] ?? 0;
    return (time() - $loginTime) > $timeout;
}

/**
 * Regenerate session ID for security
 */
function regenerateSession() {
    session_regenerate_id(true);
}

/**
 * Get role hierarchy level (higher number = higher privilege)
 *
 * @param string $role The role to check
 * @return int Hierarchy level (0 = lowest, 3 = highest)
 */
function getRoleHierarchy($role) {
    switch ($role) {
        case 'Founder':
            return 3;
        case 'Co-Founder':
            return 2;
        case 'Leader':
            return 1;
        case 'OG':
            return 0;
        default:
            return -1;
    }
}

/**
 * Check if current user has sufficient privilege level
 *
 * @param string $requiredRole Minimum required role
 * @return bool True if user has sufficient privilege, false otherwise
 */
function hasPrivilege($requiredRole) {
    $currentRole = getCurrentUserRole();
    $currentLevel = getRoleHierarchy($currentRole);
    $requiredLevel = getRoleHierarchy($requiredRole);

    return $currentLevel >= $requiredLevel;
}

/**
 * Require user to have sufficient privilege level, redirect if not
 *
 * @param string $requiredRole Minimum required role
 * @param string $redirectUrl URL to redirect to if unauthorized
 */
function requirePrivilege($requiredRole, $redirectUrl = 'index.php') {
    requireLogin($redirectUrl);

    if (!hasPrivilege($requiredRole)) {
        $_SESSION['error'] = "You do not have permission to access this page.";
        header("Location: $redirectUrl");
        exit;
    }
}

/**
 * Sanitize and validate session data
 * Call this on pages that require session validation
 */
function validateSession() {
    if (!isLoggedIn()) {
        return false;
    }

    // Check for required session variables
    $required = ['user_id', 'user_name', 'user_role'];
    foreach ($required as $key) {
        if (!isset($_SESSION[$key]) || empty($_SESSION[$key])) {
            clearUserSession();
            return false;
        }
    }

    // Validate role
    if (!validateRole($_SESSION['user_role'])) {
        clearUserSession();
        return false;
    }

    // Check session timeout (optional)
    if (isSessionExpired()) {
        clearUserSession();
        return false;
    }

    return true;
}
?>
