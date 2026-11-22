<?php
define('DOCUMENT_ROOT', $_SERVER['DOCUMENT_ROOT']);
/**
 * CE FICHIER EST LA PAGE D'ACCUEIL DU SITE. ELLE DOIT AFFICHER LA LISTE DES LIVRES DISPONIBLES DANS NOTRE BIBLIOTHEQUE.
 * 
 * On devra se connecter à la base de données et récupérer une liste de livres triés par ordre alphabétique de titre. On va boucler sur la liste pour afficher chaque item de la liste.
 */

/**
 * 1. Connexion à une base données mysql avec PDO.
 * On va créer une instance de PDO en précisant la source de données, les identifiants de connexion à la base base de données et deux options (facultatives)
 * - Le mode d'erreur exception : permet de léver des exceptions lorsqu'une erreur sql est rencontrée.
 * - Le mode de récupération des données par défault (tableau associatif).
 */


require DOCUMENT_ROOT . "/database/database.php";

/**
 * 2. On récupère la liste des livres.
 */

// on utilise la méthode query car notre requête n'a pas besoin de paramètre.

$stmt = $pdo->query('SELECT * FROM `books` INNER JOIN `authors` ON `books`.`author_id` = `authors`.`id`');

//  on extrait les données de la réponse réçue.

$books = $stmt->fetchAll();


/**
 * On affiche la page
 */
$title = 'Accueil';

$heading = 'Catalogue des livres';


require DOCUMENT_ROOT . "/templates/header.php";

?>

<body>
    <header class="header">
        <div class="header__container">
            <a href="index.php"><img src="./assets/img/open-book.svg" alt="logo livre"></a>
            <h1><?= $heading ?></h1>
        </div>
    </header>
    <main>
        <?php foreach ($books as $book): ?>
            <div class="book-card">
                <h2 class="book-card__heading">
                    <?= $book['title'] ?>
                </h2>
                <!-- on crée un lien vers la page d'un auteur -->
                <div class="book-card__body">
                    <h3 class="book-card__subheading"><a href="/pages/author.php?id=<?= $book['author_id'] ?>">
                            <i>
                                <?= $book['name'] ?>
                            </i>
                        </a>
                    </h3>
                    <p class="book-card__description">
                        <?= $book['description'] ?>
                    </p>
                </div>
                <div class="book-card__footer">
                    <a href="/pages/book.php?id=<?= $book['id'] ?>">En savoir plus</a>
                    <form id="form-<?= $book['id'] ?>" action="/pages/delete-book.php" method="post">
                        <input type="hidden" name="id" value="<?= $book['id'] ?>">
                        <button>Supprimer</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </main>
    
<?php

    require DOCUMENT_ROOT . "/templates/footer.php";

?>
    <script src="assets/js/script.js"></script>
</body>

</html>