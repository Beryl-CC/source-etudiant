<?php

function getAuthors(int $author_id) : array|false {
    $pdo = require __DIR__ . '/../database/database.php';

    $stmt = $pdo->prepare('SELECT * FROM `authors` WHERE `id` = ?');
    
    $stmt->execute([$author_id]);

    return $stmt->fetch();
}