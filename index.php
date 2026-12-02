<?php

require 'vendor/autoload.php';
use Library\Controllers\Author;
use Library\Controllers\Book;

define('DOCUMENT_ROOT', $_SERVER['DOCUMENT_ROOT']);

$authorModel = new Author();
$bookModel = new Book();

$page = $_GET['page'] ?? '';

match ($page) {
    '', 'home' => $bookModel->list_ctrl(),
    'book'     => $bookModel->book_ctrl(),
    'author'   => $authorModel->author_ctrl(),
    'delete'   => $bookModel->delete_ctrl(),
    default    => $bookModel->list_ctrl()
};