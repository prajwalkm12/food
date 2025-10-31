<?php
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$response = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_input = trim($_POST['user_input']);

    // Use OpenAI API for chatbot response
    $api_key = 'YOUR_OPENAI_API_KEY'; // Replace with your OpenAI API key
    $endpoint = 'https://api.openai.com/v1/chat/completions';

    $post_fields = json_encode([
        'model' => 'gpt-3.5-turbo',
        'messages' => [
            ['role' => 'system', 'content' => 'You are a helpful assistant for a food sharing platform.'],
            ['role' => 'user', 'content' => $user_input]
        ],
        'max_tokens' => 150,
        'temperature' => 0.7
    ]);

    $ch = curl_init($endpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $api_key
    ]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post_fields);

    $result = curl_exec($ch);
    if ($result === false) {
        $response = "Error contacting AI service.";
    } else {
        $data = json_decode($result, true);
        if (isset($data['choices'][0]['message']['content'])) {
            $response = trim($data['choices'][0]['message']['content']);
        } else {
            $response = "Sorry, I couldn't generate a response.";
        }
    }
    curl_close($ch);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>AI Chatbot - Food Sharing Platform</title>
</head>
<body>
<h2>AI Chatbot</h2>
<form method="post" action="chatbot.php">
    <label>Ask me anything about food sharing:</label><br>
    <input type="text" name="user_input" required style="width:300px;">
    <button type="submit">Send</button>
</form>
<?php if ($response): ?>
    <p><strong>Bot:</strong> <?php echo htmlspecialchars($response); ?></p>
<?php endif; ?>
<p><a href="index.php">Back to Home</a></p>
</body>
</html>
