<?php
require_once 'config.php';

if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if($_POST && isset($_POST['title']) && isset($_POST['content'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    
    if(!empty($title) && !empty($content)) {
        $stmt = $pdo->prepare("INSERT INTO posts (title, content, user_id) VALUES (?, ?, ?)");
        $stmt->execute([$title, $content, $_SESSION['user_id']]);
        $success = "Пост добавлен!";
    } else {
        $error = "Заполните все поля";
    }
}

include 'header.php';
?>

<?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>
<?php if(isset($success)) echo "<div class='success'>$success</div>"; ?>

<form method="POST">
    <input type="text" name="title" placeholder="Заголовок" style="width: 100%; padding: 10px; margin: 10px 0;"><br>
    <textarea name="content" placeholder="Текст" style="width: 100%; height: 200px; padding: 10px;"></textarea><br>
    <button type="submit">Добавить пост</button>
</form>

