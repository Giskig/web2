<?php
require_once 'config.php';

// Получаем посты из базы
$stmt = $pdo->query("SELECT posts.*, users.username 
                     FROM posts 
                     JOIN users ON posts.user_id = users.id 
                     ORDER BY posts.created_at DESC");
$posts = $stmt->fetchAll();

include 'header.php';
?>

<h1>Последние посты</h1>

<?php if(isset($_SESSION['username'])): ?>
    <p>Добро пожаловать, <?= $_SESSION['username'] ?>!</p>
<?php endif; ?>

<?php if(empty($posts)): ?>
    <p>Пока нет постов. Будьте первым!</p>
<?php else: ?>
    <?php foreach($posts as $post): ?>
        <div style="border: 1px solid #ddd; padding: 15px; margin: 10px 0;">
            <h3><?= htmlspecialchars($post['title']) ?></h3>
            <p><?= nl2br(htmlspecialchars($post['content'])) ?></p>
            <small>Автор: <?= htmlspecialchars($post['username']) ?> | 
                   Дата: <?= date('d.m.Y H:i', strtotime($post['created_at'])) ?></small>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

