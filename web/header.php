<?php
$page_titles = [
    'index.php' => 'Главная',
    'register.php' => 'Регистрация',
    'login.php' => 'Вход',
    'add.php' => 'Добавить пост'
];
$current_page = basename($_SERVER['PHP_SELF']);
$page_title = $page_titles[$current_page] ?? 'Сайт';
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= $page_title ?></title>
<link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <div class="menu">
            <a href="index.php">Главная</a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="add.php">Добавить</a>
                <a href="logout.php">Выйти</a>
            <?php else: ?>
                <a href="login.php">Вход</a>
                <a href="register.php">Регистрация</a>
            <?php endif; ?>
        </div>
    </div>
    
    <?php if($page_title != 'Главная'): ?>
        <h1><?= $page_title ?></h1>
    <?php endif; ?>