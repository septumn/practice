<?php
require_once 'config.php';
require_once 'classes/User.php';
require_once 'classes/Application.php';

$userModel = new User($pdo);
$appModel = new Application($pdo);

$page = $_GET['page'] ?? 'login';

// Защита маршрутов
if ($page !== 'login' && $page !== 'register' && !$userModel->isLoggedIn()) {
    header("Location: index.php?page=login");
    exit;
}
if ($page === 'admin' && !$userModel->isAdmin()) {
    header("Location: index.php?page=dashboard");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Конференции.РФ</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header>
        <h1>Портал «Конференции.РФ»</h1>
        <?php if ($userModel->isLoggedIn()): ?>
            <nav>
                <a href="index.php?page=dashboard">Мои заявки</a>
                <a href="index.php?page=create_app">Новая заявка</a>
                <?php if ($userModel->isAdmin()): ?>
                    <a href="index.php?page=admin" style="color: red;">Панель администратора</a>
                <?php endif; ?>
                <a href="logout.php">Выйти (<?= $_SESSION['login'] ?>)</a>
            </nav>
        <?php endif; ?>
    </header>
    <main>
        <?php
        if ($page === 'login') include 'login.php';
        elseif ($page === 'register') include 'register.php';
        elseif ($page === 'dashboard') include 'dashboard.php';
        elseif ($page === 'create_app') include 'create_app.php';
        elseif ($page === 'admin') include 'admin.php';
        ?>
    </main>
    <script src="assets/script.js"></script>
</body>
</html>