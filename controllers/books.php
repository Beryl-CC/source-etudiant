<?php

function list_ctrl()
{
    $books = getAll();

    $title = 'Accueil';
    $heading = 'Catalogue des livres';

    require DOCUMENT_ROOT . '/templates/books/list.php';
}

function book_ctrl()
{
    $book_id = getId();

    if ($book_id === null) {
        http_response_code(400);
        die('Vous devez définir un paramètre id valide dans l\'url');
    }

    $book = getBooks($book_id);

    if (!$book) {
        http_response_code(404);
        die('Livre introuvable');
    }

    $title = $book['title'];
    $heading = $book['title'];

    require DOCUMENT_ROOT . '/templates/books/book.php';
}

function delete_ctrl()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        die('Méthode non autorisée');
    }

    $book_id = getId($_POST);

    if ($book_id === null) {
        http_response_code(400);
        die('Vous devez renseigner un id valide');
    }

    deleteBook($book_id);

    header('Location: /');
    exit();
}