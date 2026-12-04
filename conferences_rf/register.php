<?php
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $res = $userModel->register($_POST);
    if ($res === true) {
        header("Location: index.php?page=login"); exit;
    } else {
        $msg = implode("<br>", $res);
    }
}
?>
<div class="form-container">
    <h2>Регистрация</h2>
    <?php if($msg) echo "<p class='error'>$msg</p>"; ?>
    <form method="POST">
        <label>Логин (латиница/цифры, мин. 6):</label><input type="text" name="login" required>
        <label>Пароль (мин. 8):</label><input type="password" name="password" required>
        <label>ФИО (Кириллица):</label><input type="text" name="full_name" required>
        <label>Телефон 8(XXX)-XXX-XX-XX:</label><input type="text" name="phone" id="phone" required>
        <label>Email:</label><input type="email" name="email" required>
        <button type="submit">Создать пользователя</button>
    </form>
    <p class="link">Уже зарегистрированы? <a href="index.php?page=login">Войти</a></p>
</div>