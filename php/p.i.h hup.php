<?php
declare(strict_types=1);

// Database settings live in config.php, which is not committed.
// Copy config.example.php to config.php and fill it in.
$configPath = __DIR__ . '/../config.php';
if (!is_file($configPath)) {
    http_response_code(500);
    exit('Missing config.php. Copy config.example.php to config.php and fill it in.');
}
$config = require $configPath;

$conn = new mysqli($config['host'], $config['user'], $config['pass'], $config['name']);
if ($conn->connect_error) {
    error_log('Database connection failed: ' . $conn->connect_error);
    http_response_code(500);
    exit('Database connection failed.');
}
$conn->set_charset('utf8mb4');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // The form posts these names; the standard names work too.
    $username = trim((string)($_POST['username'] ?? $_POST['hamza'] ?? ''));
    $password = (string)($_POST['password'] ?? $_POST['hamzahamza'] ?? '');

    if ($username === '' || $password === '') {
        http_response_code(400);
        exit('Login failed. Invalid username or password.');
    }

    $stmt = $conn->prepare('SELECT UserID, Password FROM Users WHERE Username = ? LIMIT 1');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($row !== null && password_verify($password, (string)$row['Password'])) {
        echo 'Login successful!';
    } else {
        http_response_code(401);
        echo 'Login failed. Invalid username or password.';
    }
}

$conn->close();
