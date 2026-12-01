<?php

namespace LaManu\Controllers;
require_once DOCUMENT_ROOT . '/utils/renderView.php';


function author_ctrl()
{
    $author_id = getId();

    $author = getAuthors($author_id);

    if (!$author) {
        http_response_code(404);
        die('Auteur introuvable');
    }

    $books = getBooksByAuthor($author_id);

    $title = $author['name'];
    $heading = $author['name'];

    renderView('authors/author', compact('title', 'heading', 'author', 'books'));
}