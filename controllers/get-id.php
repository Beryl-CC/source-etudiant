<?php

namespace LaManu\Controllers;

function getId() : ?int {
    $id = null; 

    if (!empty($_GET['id']) && ctype_digit($_GET['id'])) {
    $id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
    }

    if (!$id) {
    die("Vous devez définir un paramètre id valide dans l'url");
    }

    return $id;

}