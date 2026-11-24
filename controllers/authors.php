<?php

function author_ctrl()
{
    $author_id = getId();

    $author = getAuthors($author_id);

    if (!$author) {
        http_response_code(404);
        die('Auteur introuvable');
    }

    $books = getBooksByAuthor($author_id);

    // Ajouter le template
    require_once DOCUMENT_ROOT . '/templates/authors/author.php';
}

