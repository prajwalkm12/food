<?php
$host = 'localhost';
$db   = 'food_sharing';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);

    $tables = ['user_challenges', 'notifications'];
    foreach ($tables as $table) {
        $stmt = $pdo->prepare("SHOW TABLES LIKE ?");
        $stmt->execute([$table]);
        $result = $stmt->fetch();
        if ($result) {
            echo "Table '$table' exists.<br>";
        } else {
            echo "Table '$table' does NOT exist.<br>";
        }
    }
} catch (PDOException $e) {
    echo "Error checking tables: " . $e->getMessage();
}
?>
