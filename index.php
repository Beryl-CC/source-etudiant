<?php
define('DOCUMENT_ROOT', $_SERVER['DOCUMENT_ROOT']);

use LaManu\Controllers\Author;
use LaManu\Controllers\Book;

use LaManu\Models\Authors;
use LaManu\Models\Books;

$authorsModel = new Authors();
$booksModel = new Books();

$page = $_GET['page'] ?? '';

match ($page) {
    '', 'home' => $this->booksModel->list_ctrl(),
    'book'     => $this->booksModel->book_ctrl(),
    'author'   => $this->authorsModel->author_ctrl(),
    'delete'   => $this->booksModel->delete_ctrl(),
    default    => $this->booksModel->list_ctrl()
};