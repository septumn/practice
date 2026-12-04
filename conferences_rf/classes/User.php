<?php
require_once 'Database.php';

class User extends Database {
    // Валидация и регистрация
    public function register($data) {
        $errors = [];
        
        // Валидация Логина
        if (!preg_match('/^[a-zA-Z0-9]{6,}$/', $data['login'])) {
            $errors[] = "Логин: латиница и цифры, не менее 6 символов.";
        }
        // Валидация Пароля
        if (strlen($data['password']) < 8) {
            $errors[] = "Пароль: минимум 8 символов.";
        }
        // Валидация ФИО
        if (!preg_match('/^[А-Яа-яЁё\s]+$/u', $data['full_name'])) {
            $errors[] = "ФИО: только символы кириллицы и пробелы.";
        }
        // Валидация Телефона
        if (!preg_match('/^8\(\d{3}\)-\d{3}-\d{2}-\d{2}$/', $data['phone'])) {
            $errors[] = "Телефон: формат 8(XXX)-XXX-XX-XX.";
        }
        // Валидация Email
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Email: неверный формат.";
        }

        if (!empty($errors)) return $errors;

        // Проверка на уникальность
        $stmt = $this->pdo->prepare("SELECT id FROM users WHERE login = ? OR email = ?");
        $stmt->execute([$data['login'], $data['email']]);
        if ($stmt->fetch()) {
            return ["Логин или Email уже заняты."];
        }

        // Создание пользователя
        $hash = password_hash($data['password'], PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("INSERT INTO users (login, password, full_name, phone, email) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$data['login'], $hash, $data['full_name'], $data['phone'], $data['email']]);
        
        return true;
    }

    // Авторизация
    public function login($login, $password) {
        // Специальная проверка админа по заданию
        if ($login === 'Conf2027' && $password === 'Demo77') {
            $_SESSION['user_id'] = 1; // ID админа в БД (или найти динамически)
            $_SESSION['role'] = 'admin';
            $_SESSION['login'] = $login;
            return true;
        }

        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE login = ?");
        $stmt->execute([$login]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['login'] = $user['login'];
            return true;
        }
        return false;
    }

    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    public function isAdmin() {
        return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
    }
}
?>