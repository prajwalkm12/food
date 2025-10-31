<?php
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Mark notification as read
if (isset($_GET['mark_read'])) {
    $notif_id = intval($_GET['mark_read']);
    $stmt = $pdo->prepare('UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?');
    $stmt->execute([$notif_id, $user_id]);
}

// Fetch notifications
$stmt = $pdo->prepare('SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$user_id]);
$notifications = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Notifications - Food Sharing Platform</title>
</head>
<body>
<h2>Your Notifications</h2>
<?php if (empty($notifications)): ?>
    <p>No notifications.</p>
<?php else: ?>
    <ul>
    <?php foreach ($notifications as $notif): ?>
        <li style="<?php echo $notif['is_read'] ? 'color:gray;' : 'font-weight:bold;'; ?>">
            <?php echo htmlspecialchars($notif['message']); ?> - <small><?php echo $notif['created_at']; ?></small>
            <?php if (!$notif['is_read']): ?>
                <a href="notifications.php?mark_read=<?php echo $notif['id']; ?>">Mark as read</a>
            <?php endif; ?>
        </li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>
<p><a href="index.php">Back to Home</a></p>
</body>
</html>
