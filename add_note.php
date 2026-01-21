<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

$title = trim($_POST['title']);
$content = trim($_POST['content']);

$stmt = $pdo->prepare(
    "INSERT INTO notes (user_id, title, content) VALUES (?, ?, ?)"
);
$stmt->execute([$_SESSION['user_id'], $title, $content]);

header("Location: dashboard.php");
exit;
?>
