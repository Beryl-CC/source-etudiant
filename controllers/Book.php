<?php

namespace LaManu\Controllers;
use LaManu\Models\Books;
use LaManu\Controllers\GetId;
require_once DOCUMENT_ROOT . '/utils/renderView.php';

class Book {

    public static function list_ctrl()
    {
        $books = Books::getAll();

        $title = 'Accueil';
        $heading = 'Catalogue des livres';

        renderView('books/list', compact('title', 'heading', 'books'));
    }

    public static function book_ctrl()
    {
        $book_id = GetId::getId();

        $book = Books::getBooks($book_id);

        if (!$book) {
            http_response_code(404);
            die('Livre introuvable');
        }

        $title = $book['title'];
        $heading = $book['title'];

        renderView('books/book', compact('title', 'heading', 'book'));
    }

    public static function delete_ctrl()
    {
        $book_id = null;

        if (!empty($_POST['id']) && ctype_digit($_POST['id'])) {
            $book_id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
        }

        if (!$book_id) {
            die("Vous devez renseigner un id valide");
        }

        Books::deleteBook((int) $book_id);

        header('Location: /index.php');
        exit();
    }

}