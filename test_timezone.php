<?php
require_once 'config/database.php';

// Set timezone to Asia/Hong_Kong for consistent timestamps
date_default_timezone_set('Asia/Hong_Kong');

echo "<h2>Timezone Test Results</h2>";

// Show PHP timezone setting
echo "<p><strong>PHP Timezone:</strong> " . date_default_timezone_get() . "</p>";

// Show current PHP time
echo "<p><strong>Current PHP Time (Asia/Hong_Kong):</strong> " . date('Y-m-d H:i:s') . "</p>";

// Show MySQL timezone and time
try {
    $stmt = $pdo->prepare("SELECT @@session.time_zone as mysql_timezone, NOW() as mysql_time");
    $stmt->execute();
    $result = $stmt->fetch();
    
    echo "<p><strong>MySQL Timezone:</strong> " . $result['mysql_timezone'] . "</p>";
    echo "<p><strong>MySQL Time:</strong> " . $result['mysql_time'] . "</p>";
    
    // Test message insertion (simulated)
    echo "<p><strong>Test Message Timestamp:</strong> ";
    $testStmt = $pdo->prepare("SELECT NOW() as test_timestamp");
    $testStmt->execute();
    $testResult = $testStmt->fetch();
    echo $testResult['test_timestamp'] . "</p>";
    
} catch (PDOException $e) {
    echo "<p><strong>Database Error:</strong> " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><em>All timestamps should now be consistently in Asia/Hong_Kong timezone.</em></p>";
echo "<p><em>Delete this file (test_timezone.php) after verification.</em></p>";
?>