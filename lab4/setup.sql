-- Создание базы данных site
CREATE DATABASE IF NOT EXISTS site DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE site;

SET NAMES utf8mb4;

-- Таблица новостей
CREATE TABLE IF NOT EXISTS news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Таблица контактов
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    label VARCHAR(50) NOT NULL,
    value VARCHAR(255) NOT NULL
);

-- Наполнение таблицы новостей (минимум 4 новости)
INSERT INTO news (title, content) VALUES
('Открылась новая библиотека', 'В нашем городе открылась современная библиотека с бесплатным доступом к книгам и интернету.'),
('Итоги олимпиады по программированию', 'Студенты факультета заняли призовые места на региональной олимпиаде по программированию.'),
('Расписание сессии обновлено', 'Новое расписание зимней сессии уже доступно на сайте и в деканате.'),
('Встреча выпускников факультета', 'Приглашаем всех выпускников на традиционную встречу, которая состоится в субботу.'),
('Стартовал набор в спортивные секции', 'Запись в спортивные секции университета открыта для всех желающих.');

-- Наполнение таблицы контактов (минимум 3 контакта)
INSERT INTO contacts (label, value) VALUES
('Телефон', '+7 (495) 123-45-67'),
('Email', 'info@site.local'),
('Адрес', 'г. Москва, ул. Примерная, д. 1');

