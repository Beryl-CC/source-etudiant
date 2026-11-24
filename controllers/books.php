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
    $book_id = null;

    if (!empty($_POST['id']) && ctype_digit($_POST['id'])) {
        $book_id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
    }

    if (!$book_id) {
        die("Vous devez renseigner un id valide");
    }

    deleteBook((int) $book_id);

    header('Location: /index.php');
    exit();
}