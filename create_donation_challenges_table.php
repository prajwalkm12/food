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

$sql = <<<SQL
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS donation_challenges;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE donation_challenges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    start_date DATE,
    end_date DATE,
    reward_credits INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
SQL;

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    $pdo->exec($sql);
    echo "Table donation_challenges created successfully.";
} catch (PDOException $e) {
    echo "Error creating donation_challenges table: " . $e->getMessage();
}
?>
