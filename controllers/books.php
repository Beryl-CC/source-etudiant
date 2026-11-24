<?php

function list_ctrl()
{
    $books = getAll();

    // Ajouter le template
    require_once DOCUMENT_ROOT . '/templates/books/list.php';
}

function book_ctrl()
{
    $book_id = getId();

    $book = getBooks($book_id);

    if (!$book) {
        http_response_code(404);
        die('Livre introuvable');
    }

    // Ajouter le template
    require_once DOCUMENT_ROOT . '/templates/books/book.php';
}


