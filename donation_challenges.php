<?php
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Handle marking challenge as completed
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['complete_challenge_id'])) {
    $challenge_id = intval($_POST['complete_challenge_id']);
    // Insert or update user_challenges to mark as completed
    $stmt = $pdo->prepare('INSERT INTO user_challenges (user_id, challenge_id, completed, completed_at) VALUES (?, ?, 1, NOW()) ON DUPLICATE KEY UPDATE completed = 1, completed_at = NOW()');
    if ($stmt->execute([$user_id, $challenge_id])) {
        $success = "Challenge marked as completed.";
    } else {
        $error = "Failed to update challenge.";
    }
}

// Fetch global challenges with user completion status
$stmt = $pdo->prepare('
    SELECT dc.id, dc.title, dc.description, dc.start_date, dc.end_date, dc.reward_credits,
           IF(uc.completed IS NULL, 0, uc.completed) AS is_completed
    FROM donation_challenges dc
    LEFT JOIN user_challenges uc ON dc.id = uc.challenge_id AND uc.user_id = ?
    ORDER BY dc.created_at DESC
');
$stmt->execute([$user_id]);
$challenges = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Donation Challenges - Food Sharing Platform</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<header>
    Donation Challenges
</header>
<main>
    <?php if ($error): ?>
        <div class="message error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="message success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <?php /* Admin adding new challenges is not implemented in this version */ ?>

    <?php if (empty($challenges)): ?>
        <p>No challenges found. Participate by donating food!</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Challenge Title</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($challenges as $challenge): ?>
                <tr style="<?php echo $challenge['is_completed'] ? 'text-decoration: line-through; color: gray;' : ''; ?>">
                    <td><?php echo htmlspecialchars($challenge['title']); ?></td>
                    <td><?php echo $challenge['is_completed'] ? 'Completed' : 'Pending'; ?></td>
                    <td>
                        <?php if (!$challenge['is_completed']): ?>
                            <form method="post" style="margin:0;">
                                <input type="hidden" name="complete_challenge_id" value="<?php echo $challenge['id']; ?>">
                                <button type="submit">Mark as Completed</button>
                            </form>
                        <?php else: ?>
                            &mdash;
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    <p><a href="index.php">Back to Home</a></p>
</main>
<footer>
    &copy; <?php echo date('Y'); ?> Food Sharing Platform
</footer>
</body>
</html>
