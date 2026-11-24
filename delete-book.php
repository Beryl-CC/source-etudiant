<?php

define('DOCUMENT_ROOT', $_SERVER['DOCUMENT_ROOT']);

require DOCUMENT_ROOT . "/database/database.php";

$book_id = null;

if (!empty($_POST['id']) && ctype_digit($_POST['id'])) {
    $book_id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
}


if (!$book_id) {
    die("Vous devez définir renseigner un id valide");
}

$stmt = $pdo->prepare('DELETE FROM `books` WHERE `id` = ?');


$stmt->execute([$book_id]);

header('Location: /index.php');
exit();
