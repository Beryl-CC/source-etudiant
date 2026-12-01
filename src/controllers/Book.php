<?php

namespace LaManu\Controllers;
use LaManu\Models\Books;
use LaManu\Controllers\GetId;
use LaManu\Utils\ViewsUtil;

class Book {

    private Books $booksModel;

    public function __construct()
    {
        $this->booksModel = new Books();
    }

    public function list_ctrl()
    {
        $books = $this->booksModel->getAll();

        $title = 'Accueil';
        $heading = 'Catalogue des livres';

        ViewsUtil::renderView('books/list', compact('title', 'heading', 'books'));
    }

    public function book_ctrl()
    {
        $book_id = GetId::getId();

        $book = $this->booksModel->getBooks($book_id);

        if (!$book) {
            http_response_code(404);
            die('Livre introuvable');
        }

        $title = $book['title'];
        $heading = $book['title'];

        ViewsUtil::renderView('books/book', compact('title', 'heading', 'book'));
    }

    public function delete_ctrl()
    {
        $book_id = null;

        if (!empty($_POST['id']) && ctype_digit($_POST['id'])) {
            $book_id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
        }

        if (!$book_id) {
            die("Vous devez renseigner un id valide");
        }

        $this->booksModel->deleteBook((int) $book_id);

        header('Location: /index.php');
        exit();
    }

}