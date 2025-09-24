<?php
require_once 'config.php';

if(isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

if($_POST && isset($_POST['username']) && isset($_POST['password'])) {
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->execute([$username, $password]);
        $success = "Регистрация успешна!";
    } catch(PDOException $e) {
        $error = "Ошибка: такой пользователь уже существует";
    }
}

include 'header.php';
?>

<?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>
<?php if(isset($success)) echo "<div class='success'>$success</div>"; ?>

<form method="POST" style="max-width: 300px;">
    <input type="text" name="username" placeholder="Логин" required><br><br>
    <input type="password" name="password" placeholder="Пароль" required><br><br>
    <button type="submit">Зарегистрироваться</button>
</form>
