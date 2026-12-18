<?php
declare(strict_types=1);

// Change the password here if MySQL root has a password.
$databaseHost = 'localhost';
$databasePort = '3306';
$databaseName = 'school_library_db';
$databaseUser = 'root';
$databasePassword = 'mwiga';

try {
    $dsn = "mysql:host={$databaseHost};port={$databasePort};dbname={$databaseName};charset=utf8mb4";
    $pdo = new PDO($dsn, $databaseUser, $databasePassword, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $exception) {
    http_response_code(500);
    echo '<h2>Database connection error</h2>';
    echo '<p>The system could not connect to MySQL. Check config/database.php and make sure the database has been imported.</p>';
    echo '<p>Technical detail: ' . htmlspecialchars($exception->getMessage(), ENT_QUOTES, 'UTF-8') . '</p>';
    exit;
}
