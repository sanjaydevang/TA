<?php
// Basic safety: trim input and fallback defaults
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

// Simple validation
if ($name === '' || $message === '') {
    http_response_code(400);
    echo "Please provide both name and message.";
    exit;
}

// Return a simple HTML response
echo "<h2>Thanks, " . htmlspecialchars($name) . "!</h2>";
echo "<p>Your message:</p>";
echo "<pre>" . htmlspecialchars($message) . "</pre>";
