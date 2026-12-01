<?php
define('DOCUMENT_ROOT', $_SERVER['DOCUMENT_ROOT']);


use LaManu\Controllers\Author;
use LaManu\Controllers\Book;

require_once DOCUMENT_ROOT . '/src/utils/renderView.php';

$page = $_GET['page'] ?? '';

match ($page) {
    '', 'home' => Book::list_ctrl(),
    'book'     => Book::book_ctrl(),
    'author'   => Author::author_ctrl(),
    'delete'   => Book::delete_ctrl(),
    default    => Book::list_ctrl()
};