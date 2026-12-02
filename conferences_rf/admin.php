<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['app_id'])) {
    $appModel->updateStatus($_POST['app_id'], $_POST['status']);
    header("Location: index.php?page=admin"); exit;
}

$apps = $appModel->getAllApplications();
?>
<h2>Панель администратора</h2>
<table border="1" cellpadding="10">
    <tr><th>ID</th><th>Пользователь</th><th>Помещение</th><th>Дата</th><th>Статус</th><th>Действия</th></tr>
    <?php foreach ($apps as $app): ?>
    <tr>
        <td><?= $app['id'] ?></td>
        <td><?= htmlspecialchars($app['full_name']) ?> (<?= $app['user_login'] ?>)</td>
        <td><?= htmlspecialchars($app['room_name']) ?></td>
        <td><?= date('d.m.Y', strtotime($app['event_date'])) ?></td>
        <td><b><?= $app['status'] ?></b></td>
        <td>
            <?php if ($app['status'] === 'Новая'): ?>
            <form method="POST" style="display:inline;">
                <input type="hidden" name="app_id" value="<?= $app['id'] ?>">
                <button type="submit" name="status" value="Мероприятие назначено">Назначить</button>
                <button type="submit" name="status" value="Завершено">Завершить</button>
            </form>
            <?php else: ?>
                <i>Обработано</i>
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>