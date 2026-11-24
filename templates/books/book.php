<?php
define('DOCUMENT_ROOT', $_SERVER['DOCUMENT_ROOT']);

require DOCUMENT_ROOT . "/database/database.php";
require DOCUMENT_ROOT . "/function/get-id.php";
require DOCUMENT_ROOT . "/function/books.php";

$book_id = getId();

$book = getBooks($book_id);

if (!$book) {
    http_response_code(404);
    die('Livre introuvable');
}

$title = $book['title'];

$heading = $book['title'];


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
        <h1><?= $book['title'] ?></h1>
    </header>

    <main>
        <section>
            <h2><?= $book['subtitle'] ?></h2>
            <h3><a href="/pages/author.php?id=<?= $book['author_id'] ?>"><i><?= $book['name'] ?></i></a></h3>
            <p><?= $book['description'] ?></p>
            <p>Édition <?= $book['publisher'] ?> | date <?= $book['published'] ?> | p. <?= $book['pages'] ?></p>
            <a href="<?= $book['website'] ?>">site internet</a>
        </section>
    </main>

<?php

    require DOCUMENT_ROOT . "/templates/footer.php";

?>

</body>

</html>