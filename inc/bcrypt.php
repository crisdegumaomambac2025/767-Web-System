<?php
// bcrypt.php - Password hashing and verification functions

/**
 * Hash a password using bcrypt
 * @param string $password The plain text password
 * @return string The hashed password
 */
function hash_password($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

/**
 * Verify a password against a hash
 * @param string $password The plain text password
 * @param string $hash The hashed password
 * @return bool True if password matches, false otherwise
 */
function verify_password($password, $hash) {
    return password_verify($password, $hash);
}
?>