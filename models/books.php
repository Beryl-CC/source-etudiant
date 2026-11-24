<?php

function getAll() : array {
    global $pdo;

    $stmt = $pdo->query('SELECT * FROM `books` INNER JOIN `authors` ON `books`.`author_id` = `authors`.`id`');

    $stmt->execute();
    
    return $stmt->fetchAll();
}

function getBooks(int $book_id) : array|false {
    global $pdo;

    $stmt = $pdo->prepare('SELECT * FROM `books` INNER JOIN `authors` ON `books`.`author_id` = `authors`.`id` WHERE `books`.`id` = ?');
    
    $stmt->execute([$book_id]);

    return $stmt->fetch();
}

function getBooksByAuthor(int $author_id) : array {
    global $pdo;

    $stmt = $pdo->prepare('SELECT * FROM `books` WHERE `books`.`author_id` = ?');
    
    $stmt->execute([$author_id]);

    return $stmt->fetchAll();
}