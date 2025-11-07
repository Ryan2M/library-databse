<?php
// Simple migration: create the login_attempts table if it doesn't exist.
require_once __DIR__ . '/dbconnect.php';

$sql = <<<'SQL'
CREATE TABLE IF NOT EXISTS `login_attempts` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(100) DEFAULT NULL,
  `ip_address` VARCHAR(45) NOT NULL,
  `attempt_time` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `success` TINYINT(1) NOT NULL DEFAULT 0,
  `user_agent` VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `idx_username_time` (`username`, `attempt_time`),
  INDEX `idx_ip_time` (`ip_address`, `attempt_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL;

if (mysqli_query($conn, $sql)) {
    echo "login_attempts table created or already exists.<br>";
} else {
    echo "Error creating table: " . htmlspecialchars(mysqli_error($conn)) . "<br>";
}

// Show current tables to help verification
$res = mysqli_query($conn, "SHOW TABLES LIKE 'login_attempts'");
if ($res && mysqli_num_rows($res) > 0) {
    echo "Verified: table exists.";
} else {
    echo "Verification failed: table not found.";
}

mysqli_close($conn);

// Helpful CLI note when run from terminal
if (php_sapi_name() === 'cli') {
    echo PHP_EOL . "Run in browser: http://localhost/rayo/migrate_create_login_attempts.php" . PHP_EOL;
}

?>
