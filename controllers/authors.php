<?php

function author_ctrl()
{
    $author_id = getId();

    if ($author_id === null) {
        http_response_code(400);
        die('Vous devez définir un paramètre id valide dans l\'url');
    }

    $author = getAuthors($author_id);

    if (!$author) {
        http_response_code(404);
        die('Auteur introuvable');
    }

    $books = getBooksByAuthor($author_id);

    $title = $author['name'];
    $heading = $author['name'];

    require DOCUMENT_ROOT . '/templates/authors/author.php';
}