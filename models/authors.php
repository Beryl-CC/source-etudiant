<?php

namespace LaManu\Models;

class Authors
{
    public static function getAuthors(int $author_id): array|false
    {
        global $pdo;
    
        $stmt = $pdo->prepare('SELECT * FROM `authors` WHERE `id` = ?');
        $stmt->execute([$author_id]);
    
        return $stmt->fetch();
    }
 

}