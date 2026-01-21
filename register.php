<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: register.html");
    exit;
}

$username = trim($_POST['username']);
$email    = trim($_POST['email']);
$password = $_POST['password'];

if (strlen($password) < 6) {
    die("Password must be at least 6 characters");
}

/* Check if user already exists */
$check = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
$check->execute([$username, $email]);

if ($check->rowCount() > 0) {
    die("User already exists");
}

/* Hash password */
$hash = password_hash($password, PASSWORD_DEFAULT);

/* Insert user */
$stmt = $pdo->prepare(
    "INSERT INTO users (username, email, password_hash)
     VALUES (?, ?, ?)"
);

$stmt->execute([$username, $email, $hash]);

echo "Registration successful. <a href='login.html'>Login</a>";
