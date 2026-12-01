<?php

namespace LaManu\Controllers;

class GetId
{
    public static function getId(): int
    {
        $id = $_GET['id'] ?? '';

        if (!ctype_digit((string) $id) || (int) $id === 0) {
            http_response_code(400);
            die("Vous devez définir un paramètre id valide dans l'url");
        }

        return (int) $id;
    }
}