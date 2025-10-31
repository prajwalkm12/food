<?php
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $latitude = floatval($_POST['latitude']);
    $longitude = floatval($_POST['longitude']);
    $quantity = intval($_POST['quantity']);
    $expiry_date = $_POST['expiry_date'];

    if (empty($title) || empty($latitude) || empty($longitude) || $quantity < 1) {
        $error = "Please fill in all required fields.";
    } else {
        $stmt = $pdo->prepare('INSERT INTO food_posts (user_id, title, description, latitude, longitude, quantity, expiry_date) VALUES (?, ?, ?, ?, ?, ?, ?)');
        if ($stmt->execute([$_SESSION['user_id'], $title, $description, $latitude, $longitude, $quantity, $expiry_date])) {
            $success = "Food posted successfully.";
        } else {
            $error = "Failed to post food.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Post Food - ShareBite</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<h2>Post Extra Food</h2>
<?php if ($error): ?>
    <div class="message error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>
<?php if ($success): ?>
    <div class="message success"><?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>
<form method="post" action="post_food.php" class="post-food-form">
    <div class="form-group">
        <label for="title">Title:</label>
        <input type="text" id="title" name="title" required>
    </div>
    <div class="form-group">
        <label for="description">Description:</label>
        <textarea id="description" name="description"></textarea>
    </div>
    <div class="form-group">
        <label for="latitude">Latitude:</label>
        <input type="number" step="any" id="latitude" name="latitude" required>
    </div>
    <div class="form-group">
        <label for="longitude">Longitude:</label>
        <input type="number" step="any" id="longitude" name="longitude" required>
    </div>
    <div class="form-group">
        <label for="quantity">Quantity:</label>
        <input type="number" id="quantity" name="quantity" min="1" value="1" required>
    </div>
    <div class="form-group">
        <label for="expiry_date">Expiry Date:</label>
        <input type="date" id="expiry_date" name="expiry_date">
    </div>
    <button type="submit">Post Food</button>
</form>
<a href="index.php" class="back-link">Back to Home</a>
</body>
</html>
