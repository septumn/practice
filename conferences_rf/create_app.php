<?php
$msg = '';
$rooms = $appModel->getRoomsList();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $res = $appModel->create($_SESSION['user_id'], $_POST['room_name'], $_POST['event_date'], $_POST['payment']);
    if ($res === true) {
        header("Location: index.php?page=dashboard"); exit;
    } else {
        $msg = implode("<br>", $res);
    }
}
?>
<h2>Формирование заявки</h2>
<?php if($msg) echo "<p class='error'>$msg</p>"; ?>
<form method="POST" class="form-container">
    <label>Название помещения:</label>
    <input type="text" name="room_name" list="rooms_list" required>
    <datalist id="rooms_list">
        <?php foreach($rooms as $r): ?>
            <option value="<?= htmlspecialchars($r) ?>">
        <?php endforeach; ?>
    </datalist>
    
    <label>Дата начала (ДД.ММ.ГГГГ):</label>
    <input type="date" name="event_date" placeholder="31.12.2026" required>
    
    <label>Способ оплаты:</label>
    <select name="payment" required>
        <option value="Очное посещение">При очном посещении</option>
        <option value="СБП">Переводом по системе СБП</option>
    </select>
    
    <button type="submit">Отправить</button>
</form>