<?php
define('DOCUMENT_ROOT', $_SERVER['DOCUMENT_ROOT']);

// config + helpers
require_once DOCUMENT_ROOT . '/database/database.php';
require_once DOCUMENT_ROOT . '/controllers/get-id.php';

// models
require_once DOCUMENT_ROOT . '/models/books.php';
require_once DOCUMENT_ROOT . '/models/authors.php';

// controllers
require_once DOCUMENT_ROOT . '/controllers/books.php';
require_once DOCUMENT_ROOT . '/controllers/authors.php';

$page = $_GET['page'] ?? '';

match ($page) {
    '', 'home' => list_ctrl(),
    'book'     => book_ctrl(),
    'author'   => author_ctrl(),
    'delete'   => delete_ctrl(),
    default    => list_ctrl()
};