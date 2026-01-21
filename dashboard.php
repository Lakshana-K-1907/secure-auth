<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

$stmt = $pdo->prepare("SELECT title, content, created_at FROM notes WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$notes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>Dashboard</h2>

<form method="POST" action="add_note.php">
    <input type="text" name="title" placeholder="Title" required>
    <textarea name="content" placeholder="Note" required></textarea>
    <button type="submit">Add Note</button>
</form>

<hr>

<?php foreach ($notes as $n): ?>
    <div>
        <h4><?= htmlspecialchars($n['title']) ?></h4>
        <p><?= htmlspecialchars($n['content']) ?></p>
        <small><?= $n['created_at'] ?></small>
    </div>
<?php endforeach; ?>

<a href="logout.php">Logout</a>

</body>
</html>
