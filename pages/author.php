<?php
define('DOCUMENT_ROOT', $_SERVER['DOCUMENT_ROOT']);

require DOCUMENT_ROOT . "/database/database.php";
require DOCUMENT_ROOT . "/function/get-id.php";
require DOCUMENT_ROOT . "/function/authors.php";
require DOCUMENT_ROOT . "/function/books.php";
/**
 * CE FICHIER DOIT AFFICHER UN AUTEUR ET SES LIVRES. 
 */

/**
 * On doit d'abord vérifier qu'il existe un paramètre id, sinon on affiche un message d'erreur.
 * 
 * Si le paramètre est trouvé, on va se connecter à la base de données et chercher le livre enregistrer avec cet id.
 * Si aucun livre n'est trouvé, on affiche une erreur 404
 * Sinon, on affiche le livre.
 */

/**
 * 1. On récupère le paramètre d'url id
 */
// on déclare la variable qui va récevoir l'id et on l'initialise avec rien.

$author_id = getId();

/**
 * 2. Connexion à une base données mysql avec PDO.
 * On va créer une instance de PDO en précisant la source de données, les identifiants de connexion à la base base de données et deux options (facultatives)
 * - Le mode d'erreur exception : permet de léver des exceptions lorsqu'une erreur sql est rencontrée.
 * - Le mode de récupération des données par défault (tableau associatif).
 */



/**
 * 2. On récupère l'auteur.
 */

// on utilise la méthode prepare car notre requête a pas besoin d'un paramètre envoyé par l'utilisateur.


$author = getAuthors($author_id);

if (!$author) {
    http_response_code(404);
    die('Auteur introuvable');
}

/**
 * 2. On récupère les livres de l'auteur.
 */

// on utilise la méthode prepare car notre requête a pas besoin d'un paramètre envoyé par l'utilisateur.


$books = getBooksByAuthor($author_id);


/**
 * On affiche la page
 */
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