<?php
// Database configuration — update credentials to match your environment
define('DB_HOST',    '127.0.0.1');
define('DB_NAME',    'appointment_system');
define('DB_USER',    'root');
define('DB_PASS',    'mysqlkhaled900');
define('DB_CHARSET', 'utf8mb4');

try {
    $pdo = new PDO(
        sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET),
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    // Show a friendly message; never expose raw DB errors in production
    die('<div style="font-family:sans-serif;padding:40px;color:#e53e3e;">
            <h2>Database Connection Failed</h2>
            <p>Could not connect to the database. Please check your configuration in <code>includes/db.php</code>.</p>
            <p><small>' . htmlspecialchars($e->getMessage()) . '</small></p>
         </div>');
}
