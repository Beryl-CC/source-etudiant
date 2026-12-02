<?php

namespace Library\Models;
use Library\DataBase\DataBase;

class Authors
{
    public static function getAuthors(int $author_id): array|false
    {
        $pdo = DataBase::connexionPdo();
    
        $stmt = $pdo->prepare('SELECT * FROM `authors` WHERE `id` = ?');
        $stmt->execute([$author_id]);
    
        return $stmt->fetch();
    }
 

}