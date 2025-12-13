<?php
/**
 * Logout script
 * Clears user session and redirects to login page
 */

include '../config/session.php';

// Clear the user session
clearUserSession();

// Redirect to login page
header('Location: ../index.php');
exit;
?>