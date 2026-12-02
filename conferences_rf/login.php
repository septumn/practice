<!-- login.php -->
<?php
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($userModel->login($_POST['login'], $_POST['password'])) {
        header("Location: index.php?page=dashboard"); exit;
    } else {
        $msg = "Неверный логин или пароль.";
    }
}
?>
<div class="form-container">
    <h2>Авторизация</h2>
    <?php if($msg) echo "<p class='error'>$msg</p>"; ?>
    <form method="POST">
        <label>Логин:</label><input type="text" name="login" required>
        <label>Пароль:</label><input type="password" name="password" required>
        <button type="submit">Войти</button>
    </form>
    <p class="link">Еще не зарегистрированы? <a href="index.php?page=register">Регистрация</a></p>
</div>