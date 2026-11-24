<?php
define('DOCUMENT_ROOT', $_SERVER['DOCUMENT_ROOT']);

require DOCUMENT_ROOT . "/database/database.php";
require DOCUMENT_ROOT . "/function/get-id.php";
require DOCUMENT_ROOT . "/function/authors.php";
require DOCUMENT_ROOT . "/function/books.php";

$author_id = getId();

$author = getAuthors($author_id);

if (!$author) {
    http_response_code(404);
    die('Auteur introuvable');
}

$books = getBooksByAuthor($author_id);

$title = $author['name'];

$heading = $author['name'];


require DOCUMENT_ROOT . "/templates/header.php";

?>

<body>
    <header class="header">
        <div class="header__container">
            <a href="/index.php"><img src="./assets/img/open-book.svg" alt="logo livre"></a>
            <h1>
                <?= $heading ?>
            </h1>
        </div>
    </header>
    <header>
        <h1>
            <?= $author['name'] ?>
        </h1>
    </header>

    <main>
        <section>
            <p>
                <?= $author['biography'] ?>
            </p>
            <h2>Ouvrages publiés </h2>
            <ul>
                <?php foreach ($books as $book): ?>
                    <li><a href="/pages/book.php?id=<?= $book['id'] ?>">
                            <?= $book['title'] ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    </main>

<?php

    require DOCUMENT_ROOT . "/templates/footer.php";

?>

</body>

</html>