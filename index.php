<?php
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$username = $_SESSION['username'];

$weatherAlertMessage = ""; // Define the variable to avoid undefined variable warning

?>

<!DOCTYPE html>
<html>
<head>
    <title>Home - ShareBite</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<header>ShareBite</header>
<nav>
    <ul>
        <li><a href="post_food.php">Post Food</a></li>
        <li><a href="nearby_food.php">Find Nearby Food</a></li>
        <li><a href="food_wallet.php">Food Wallet</a></li>
        <li><a href="notifications.php">Notifications</a></li>
        <li><a href="collab_category.php">Collab Category</a></li>
        <li><a href="chatbot.php">AI Chatbot</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>
<main>
<h1>Welcome, <?php echo htmlspecialchars($username); ?>!</h1>
<div class="weather-alert-message">
    <?php echo htmlspecialchars($weatherAlertMessage); ?>
</div>
</main>
<footer>&copy; <?php echo date('Y'); ?> Food Sharing Platform</footer>
</body>
</html>
