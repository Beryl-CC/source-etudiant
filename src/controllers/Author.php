<?php

namespace LaManu\Controllers;
use LaManu\Models\Authors;
use LaManu\Models\Books;
use LaManu\Controllers\GetId;
use LaManu\Utils\ViewsUtil;

class Author{

    private Authors $authorsModel;

    public function __constrcut()
    {
        $this->authorsModel = new Authors();
    }

    public function author_ctrl()
    {
        $author_id = GetId::getId();

        $author = $this->authorsModel->getAuthors($author_id);

        if (!$author) {
            http_response_code(404);
            die('Auteur introuvable');
        }

        $books = Books::getBooksByAuthor($author_id);

        $title = $author['name'];
        $heading = $author['name'];

        ViewsUtil::renderView('authors/author', compact('title', 'heading', 'author', 'books'));
    }

}