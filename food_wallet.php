<?php
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch current credits
$stmt = $pdo->prepare('SELECT credits FROM food_wallet WHERE user_id = ?');
$stmt->execute([$user_id]);
$wallet = $stmt->fetch();

if (!$wallet) {
    // Initialize wallet if not exists
    $stmt = $pdo->prepare('INSERT INTO food_wallet (user_id, credits) VALUES (?, 0)');
    $stmt->execute([$user_id]);
    $credits = 0;
} else {
    $credits = $wallet['credits'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Karma Credit - Food Sharing Platform</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .badge {
            display: inline-block;
            padding: 5px 10px;
            margin: 5px;
            border-radius: 5px;
            color: white;
            font-weight: bold;
        }
        .bronze { background-color: #cd7f32; }
        .silver { background-color: #c0c0c0; }
        .gold { background-color: #ffd700; }
        .platinum { background-color: #e5e4e2; color: black; }
    </style>
</head>
<body>
<header>
    Karma Credit
</header>
<main>
    <p>Credits: <?php echo $credits; ?></p>
    <p>Earn credits by donating food and participate in donation challenges.</p>

    <?php
    // Determine tier based on credits
    if ($credits >= 1000) {
        $tier = 'Platinum';
        $badge_class = 'platinum';
    } elseif ($credits >= 500) {
        $tier = 'Gold';
        $badge_class = 'gold';
    } elseif ($credits >= 200) {
        $tier = 'Silver';
        $badge_class = 'silver';
    } else {
        $tier = 'Bronze';
        $badge_class = 'bronze';
    }
    ?>

    <p>Your Tier: <span class="badge <?php echo $badge_class; ?>"><?php echo $tier; ?></span></p>

    <p><a href="index.php">Back to Home</a></p>
</main>
<footer>
    &copy; <?php echo date('Y'); ?> Food Sharing Platform
</footer>
</body>
</html>
