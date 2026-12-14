<?php require "config.php";
header("Content-Type: text/html; charset=utf-8");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Главная — Мой сайт</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
        nav { margin-bottom: 20px; }
        nav a { margin-right: 15px; text-decoration: none; color: #0066cc; }
        nav a:hover { text-decoration: underline; }
        .news-item { margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #ccc; }
        .news-item h3 { margin: 0 0 5px 0; color: #333; }
        .news-item p { margin: 0; color: #555; font-size: 0.95em; }
    </style>
</head>
<body>
    <nav>
        <a href="index.php">Главная</a>
        <a href="news.php">Новости</a>
        <a href="contacts.php">Контакты</a>
    </nav>

    <h1>Добро пожаловать на наш сайт!</h1>
    <p>Это главная страница статического сайта, который теперь работает с базой данных.</p>

    <h2>Последние новости</h2>
    <?php
    $stmt = $pdo->query("SELECT * FROM news ORDER BY created_at DESC LIMIT 3");
    $latestNews = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($latestNews as $item): ?>
        <div class="news-item">
            <h3><?= htmlspecialchars($item["title"]) ?></h3>
            <p><?= htmlspecialchars($item["content"]) ?></p>
        </div>
    <?php endforeach; ?>
</body>
</html>
