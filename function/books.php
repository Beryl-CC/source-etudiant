<?php

function getBooks(int $book_id) : array|false {
    $pdo = require __DIR__ . '/../database/database.php';

    $stmt = $pdo->prepare('SELECT * FROM `books` INNER JOIN `authors` ON `books`.`author_id` = `authors`.`id` WHERE `books`.`id` = ?');
    
    $stmt->execute([$book_id]);

    return $stmt->fetch();
}

function getBooksByAuthor(int $author_id) : array {
    $pdo = require __DIR__ . '/../database/database.php';

    $stmt = $pdo->prepare('SELECT * FROM `books` WHERE `books`.`author_id` = ?');
    
    $stmt->execute([$author_id]);

    return $stmt->fetchAll();
}