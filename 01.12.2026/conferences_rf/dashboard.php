<?php
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['review_app_id'])) {
    $res = $appModel->addReview($_POST['review_app_id'], $_SESSION['user_id'], $_POST['review_text']);
    $msg = ($res === true) ? "Отзыв добавлен!" : implode("<br>", $res);
}

$apps = $appModel->getUserApplications($_SESSION['user_id']);
?>
<h2>Мои заявки</h2>
<?php if($msg) echo "<p class='success'>$msg</p>"; ?>

<table border="1" cellpadding="10">
    <tr><th>Помещение</th><th>Дата</th><th>Оплата</th><th>Статус</th><th>Отзыв</th></tr>
    <?php foreach ($apps as $app): ?>
    <tr>
        <td><?= htmlspecialchars($app['room_name']) ?> (<?= $app['room_type'] ?>)</td>
        <td><?= date('d.m.Y', strtotime($app['event_date'])) ?></td>
        <td><?= $app['payment_method'] ?></td>
        <td><b><?= $app['status'] ?></b></td>
        <td>
            <?php if ($app['review_text']): ?>
                <?= htmlspecialchars($app['review_text']) ?>
            <?php elseif ($app['status'] === 'Завершено'): ?>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="review_app_id" value="<?= $app['id'] ?>">
                    <input type="text" name="review_text" placeholder="Ваш отзыв..." required>
                    <button type="submit">Оставить</button>
                </form>
            <?php else: ?>
                <i>Недоступно</i>
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>