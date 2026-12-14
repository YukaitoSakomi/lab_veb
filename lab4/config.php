<?php
$pdo = new PDO(
    "mysql:host=localhost;dbname=site;charset=utf8mb4",
    "root",
    "root",
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
$pdo->exec("SET NAMES utf8mb4");
