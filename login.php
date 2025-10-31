<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header('Location: index.php');
        exit;
    } else {
        $error = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Food Sharing Platform</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<header>Food Sharing Platform - Login</header>
<main>
<h2>Login</h2>
<?php if (!empty($error)) echo "<p class='message error'>$error</p>"; ?>
<form method="post" action="login.php">
    <label>Email: <input type="email" name="email" required></label><br>
    <label>Password: <input type="password" name="password" required></label><br>
    <button type="submit">Login</button>
</form>
<p>Don't have an account? <a href="register.php">Register here</a>.</p>
</main>
<footer>&copy; <?php echo date('Y'); ?> Food Sharing Platform</footer>
</body>
</html>
