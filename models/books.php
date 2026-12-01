<?php

namespace LaManu\Models;
use LaManu\DataBase\DataBase;

class Books{

    
    public static function getAll(): array
    {
        $pdo = DataBase::connexionPdo();
    
        $stmt = $pdo->query('
            SELECT `books`.*, `authors`.`name`
            FROM `books`
            INNER JOIN `authors` ON `books`.`author_id` = `authors`.`id`
            ORDER BY `books`.`title` ASC
        ');
    
        return $stmt->fetchAll();
    }
    
    public static function getBooks(int $book_id): array|false
    {
        $pdo = DataBase::connexionPdo();
    
        $stmt = $pdo->prepare('
            SELECT `books`.*, `authors`.`name`
            FROM `books`
            INNER JOIN `authors` ON `books`.`author_id` = `authors`.`id`
            WHERE `books`.`id` = ?
        ');
        $stmt->execute([$book_id]);
    
        return $stmt->fetch();
    }
    
    public static function getBooksByAuthor(int $author_id): array
    {
        $pdo = DataBase::connexionPdo();
    
        $stmt = $pdo->prepare('SELECT * FROM `books` WHERE `author_id` = ? ORDER BY `title` ASC');
        $stmt->execute([$author_id]);
    
        return $stmt->fetchAll();
    }
    
    public static function deleteBook(int $book_id): bool
    {
        $pdo = DataBase::connexionPdo();
    
        $stmt = $pdo->prepare('DELETE FROM `books` WHERE `id` = ?');
    
        return $stmt->execute([$book_id]);
    }
}
