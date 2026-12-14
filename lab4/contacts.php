<?php require "config.php";
header("Content-Type: text/html; charset=utf-8");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Контакты — Мой сайт</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; }
        nav { margin-bottom: 20px; }
        nav a { margin-right: 15px; text-decoration: none; color: #0066cc; }
        nav a:hover { text-decoration: underline; }
        ul { list-style: none; padding: 0; }
        li { margin-bottom: 10px; padding: 8px; background: #f5f5f5; border-radius: 4px; }
        strong { color: #333; }
    </style>
</head>
<body>
    <nav>
        <a href="index.php">Главная</a>
        <a href="news.php">Новости</a>
        <a href="contacts.php">Контакты</a>
    </nav>

    <h1>Контакты</h1>
    <ul>
        <?php
        $stmt = $pdo->query("SELECT * FROM contacts");
        $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($contacts as $contact): ?>
            <li><strong><?= htmlspecialchars($contact["label"]) ?>:</strong> <?= htmlspecialchars($contact["value"]) ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
