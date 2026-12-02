<?php
require_once 'Database.php';

class Application extends Database {
    // Создание заявки
    public function create($user_id, $room_name, $date_str, $payment) {
        $errors = [];
        
        // Поиск помещения по введенному названию
        $stmt = $this->pdo->prepare("SELECT id FROM rooms WHERE name = ?");
        $stmt->execute([$room_name]);
        $room = $stmt->fetch();
        
        if (!$room) {
            $errors[] = "Помещение с таким названием не найдено. Введите точное название.";
        }

        // Валидация даты (формат ГГГГ-ММ-ДД из <input type="date">)
        $d = DateTime::createFromFormat('Y-m-d', $date_str);
        if (!$d || $d->format('Y-m-d') !== $date_str) {
            $errors[] = "Дата: неверный формат или дата не выбрана.";
        }

        if (!in_array($payment, ['Очное посещение', 'СБП'])) {
            $errors[] = "Выберите корректный способ оплаты.";
        }

        if (!empty($errors)) return $errors;

        $stmt = $this->pdo->prepare("INSERT INTO applications (user_id, room_id, event_date, payment_method) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user_id, $room['id'], $d->format('Y-m-d'), $payment]);
        return true;
    }

    // Получение заявок пользователя
    public function getUserApplications($user_id) {
        $stmt = $this->pdo->prepare("
            SELECT a.*, r.name as room_name, r.type as room_type, rv.review_text 
            FROM applications a 
            JOIN rooms r ON a.room_id = r.id 
            LEFT JOIN reviews rv ON a.id = rv.application_id
            WHERE a.user_id = ? 
            ORDER BY a.created_at DESC
        ");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }

    // Получение всех заявок (для админа)
    public function getAllApplications() {
        $stmt = $this->pdo->prepare("
            SELECT a.*, r.name as room_name, u.login as user_login, u.full_name 
            FROM applications a 
            JOIN rooms r ON a.room_id = r.id 
            JOIN users u ON a.user_id = u.id 
            ORDER BY a.created_at DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Смена статуса админом
    public function updateStatus($app_id, $status) {
        $allowed = ['Мероприятие назначено', 'Завершено'];
        if (!in_array($status, $allowed)) return false;
        
        $stmt = $this->pdo->prepare("UPDATE applications SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $app_id]);
    }

    // Добавление отзыва
    public function addReview($app_id, $user_id, $text) {
        if (empty(trim($text))) return ["Текст отзыва не может быть пустым."];
        
        // Проверка, что статус "Завершено" и отзыв еще не оставлен
        $stmt = $this->pdo->prepare("SELECT status FROM applications WHERE id = ? AND user_id = ?");
        $stmt->execute([$app_id, $user_id]);
        $app = $stmt->fetch();
        
        if (!$app) return ["Заявка не найдена."];
        if ($app['status'] !== 'Завершено') return ["Оставить отзыв можно только после завершения мероприятия."];

        $stmt = $this->pdo->prepare("INSERT INTO reviews (application_id, user_id, review_text) VALUES (?, ?, ?)");
        $stmt->execute([$app_id, $user_id, $text]);
        return true;
    }
    
    // Получить список помещений для подсказок
    public function getRoomsList() {
        return $this->pdo->query("SELECT name FROM rooms")->fetchAll(PDO::FETCH_COLUMN);
    }
}
?>
