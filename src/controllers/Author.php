<?php

namespace Library\Controllers;
use Library\Models\Authors;
use Library\Models\Books;
use Library\Utils\GetId;
use Library\Utils\ViewsUtil;

class Author{

    private Authors $authorsModel;
    private Books $booksModel;


    public function __construct()
    {
        $this->authorsModel = new Authors();
        $this->booksModel = new Books();
    }

    public function author_ctrl()
    {
        $author_id = GetId::getId();

        $author = $this->authorsModel->getAuthors($author_id);

        if (!$author) {
            http_response_code(404);
            die('Auteur introuvable');
        }

        $books = $this->booksModel->getBooksByAuthor($author_id);

        $title = $author['name'];
        $heading = $author['name'];

        ViewsUtil::renderView('authors/author', compact('title', 'heading', 'author', 'books'));
    }

}