<?php

namespace LaManu\Controllers;
use LaManu\Models\Authors;
use LaManu\Models\Books;
use LaManu\Controllers\GetId;

require_once DOCUMENT_ROOT . '/utils/renderView.php';

class Author{

    public static function author_ctrl()
    {
        $author_id = GetId::getId();

        $author = Authors::getAuthors($author_id);

        if (!$author) {
            http_response_code(404);
            die('Auteur introuvable');
        }

        $books = Books::getBooksByAuthor($author_id);

        $title = $author['name'];
        $heading = $author['name'];

        renderView('authors/author', compact('title', 'heading', 'author', 'books'));
    }

}