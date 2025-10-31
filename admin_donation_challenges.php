<?php
require 'config.php';

// Simple admin check - for demo, assume user_id 1 is admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] != 1) {
    header('Location: login.php');
    exit;
}

$error = '';
$success = '';

// Handle create or update challenge
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $reward_credits = intval($_POST['reward_credits']);

    if (empty($title)) {
        $error = "Title is required.";
    } else {
        if ($id > 0) {
            // Update existing challenge
            $stmt = $pdo->prepare('UPDATE donation_challenges SET title = ?, description = ?, start_date = ?, end_date = ?, reward_credits = ? WHERE id = ?');
            if ($stmt->execute([$title, $description, $start_date, $end_date, $reward_credits, $id])) {
                $success = "Challenge updated successfully.";
            } else {
                $error = "Failed to update challenge.";
            }
        } else {
            // Create new challenge
            $stmt = $pdo->prepare('INSERT INTO donation_challenges (title, description, start_date, end_date, reward_credits) VALUES (?, ?, ?, ?, ?)');
            if ($stmt->execute([$title, $description, $start_date, $end_date, $reward_credits])) {
                $success = "Challenge created successfully.";
            } else {
                $error = "Failed to create challenge.";
            }
        }
    }
}

// Handle delete challenge
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $stmt = $pdo->prepare('DELETE FROM donation_challenges WHERE id = ?');
    if ($stmt->execute([$delete_id])) {
        $success = "Challenge deleted successfully.";
    } else {
        $error = "Failed to delete challenge.";
    }
}

// Fetch all challenges
$stmt = $pdo->query('SELECT * FROM donation_challenges ORDER BY created_at DESC');
$challenges = $stmt->fetchAll();

// If editing, fetch challenge data
$edit_challenge = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $stmt = $pdo->prepare('SELECT * FROM donation_challenges WHERE id = ?');
    $stmt->execute([$edit_id]);
    $edit_challenge = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Manage Donation Challenges</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        form { margin-bottom: 20px; }
        label { display: block; margin-top: 10px; }
        input[type="text"], input[type="date"], textarea, input[type="number"] { width: 100%; max-width: 400px; }
        table { border-collapse: collapse; width: 100%; max-width: 800px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #eee; }
        .message { padding: 10px; margin-bottom: 20px; }
        .error { background-color: #fdd; color: #900; }
        .success { background-color: #dfd; color: #090; }
    </style>
</head>
<body>
<h2>Admin - Manage Donation Challenges</h2>

<?php if ($error): ?>
    <div class="message error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>
<?php if ($success): ?>
    <div class="message success"><?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>

<form method="post" action="admin_donation_challenges.php">
    <input type="hidden" name="id" value="<?php echo $edit_challenge ? $edit_challenge['id'] : 0; ?>">
    <label>Title:
        <input type="text" name="title" required value="<?php echo $edit_challenge ? htmlspecialchars($edit_challenge['title']) : ''; ?>">
    </label>
    <label>Description:
        <textarea name="description"><?php echo $edit_challenge ? htmlspecialchars($edit_challenge['description']) : ''; ?></textarea>
    </label>
    <label>Start Date:
        <input type="date" name="start_date" value="<?php echo $edit_challenge ? $edit_challenge['start_date'] : ''; ?>">
    </label>
    <label>End Date:
        <input type="date" name="end_date" value="<?php echo $edit_challenge ? $edit_challenge['end_date'] : ''; ?>">
    </label>
    <label>Reward Credits:
        <input type="number" name="reward_credits" min="0" value="<?php echo $edit_challenge ? intval($edit_challenge['reward_credits']) : 0; ?>">
    </label>
    <button type="submit"><?php echo $edit_challenge ? 'Update Challenge' : 'Create Challenge'; ?></button>
    <?php if ($edit_challenge): ?>
        <a href="admin_donation_challenges.php">Cancel</a>
    <?php endif; ?>
</form>

<?php if (empty($challenges)): ?>
    <p>No donation challenges found.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Reward Credits</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($challenges as $challenge): ?>
            <tr>
                <td><?php echo htmlspecialchars($challenge['title']); ?></td>
                <td><?php echo htmlspecialchars($challenge['start_date']); ?></td>
                <td><?php echo htmlspecialchars($challenge['end_date']); ?></td>
                <td><?php echo intval($challenge['reward_credits']); ?></td>
                <td>
                    <a href="admin_donation_challenges.php?edit=<?php echo $challenge['id']; ?>">Edit</a> |
                    <a href="admin_donation_challenges.php?delete=<?php echo $challenge['id']; ?>" onclick="return confirm('Are you sure you want to delete this challenge?');">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<p><a href="index.php">Back to Home</a></p>
</body>
</html>
