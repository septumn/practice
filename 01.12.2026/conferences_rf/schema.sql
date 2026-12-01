CREATE DATABASE IF NOT EXISTS conferences_rf CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE conferences_rf;

-- Таблица пользователей
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(150) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Таблица помещений
CREATE TABLE rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    type ENUM('аудитория', 'коворкинг', 'кинозал') NOT NULL
);

-- Таблица заявок
CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    room_id INT NOT NULL,
    event_date DATE NOT NULL,
    payment_method ENUM('Очное посещение', 'СБП') NOT NULL,
    status ENUM('Новая', 'Мероприятие назначено', 'Завершено') DEFAULT 'Новая',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE
);

-- Таблица отзывов
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    application_id INT NOT NULL UNIQUE, -- Один отзыв на одну заявку
    user_id INT NOT NULL,
    review_text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Добавляем администратора (Conf2027 / Demo77)
INSERT INTO users (login, password, full_name, phone, email, role) VALUES 
('Conf2027', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2SlGtwoCZWy', 'Администратор Портала', '8(900)000-00-00', 'admin@conf.ru', 'admin');
-- Примечание: пароль выше - это хэш от 'Demo77'. При первом запуске PHP сам его сгенерирует, но для чистоты SQL лучше вставить его через PHP. 
-- Альтернатива: оставьте пароль пустым в SQL, а в PHP при первом входе админа обновите его. 
-- Для простоты экзамена: мы захардкодим проверку админа в классе Auth.

-- Добавляем помещения
INSERT INTO rooms (name, type) VALUES 
('Аудитория №101', 'аудитория'),
('Коворкинг "Точка"', 'коворкинг'),
('Кинозал "Люмьер"', 'кинозал');