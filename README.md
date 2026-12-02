# Catalogue de livres

Application web PHP (architecture MVC) permettant de consulter un catalogue de livres, de visualiser les fiches livres et auteurs, et de supprimer un livre. Les données sont stockées dans une base SQLite.

## Prérequis

- PHP 8.0 ou supérieur (extension PDO SQLite)
- Composer

## Installation

```bash
composer install
sqlite3 src/DataBase/database.sqlite < library.sql
php -S localhost:8000
```

L'application est ensuite accessible sur <http://localhost:8000/index.php>.

## Routes

| URL | Description |
| --- | --- |
| `/index.php` | Liste des livres |
| `/index.php?page=book&id={id}` | Fiche d'un livre |
| `/index.php?page=author&id={id}` | Fiche d'un auteur |
| `/index.php?page=delete` (POST) | Suppression d'un livre |

## Structure

```
index.php        Point d'entrée et routeur
src/
  Controllers/   Book, Author
  Models/        Books, Authors
  Utils/         GetId, ViewsUtil
  DataBase/      Connexion PDO et fichier SQLite
templates/       Vues et layout
assets/          CSS (SCSS compilé), images, JavaScript
library.sql      Schéma et jeu de données
```

## Technologies

PHP, SQLite (PDO), Composer (PSR-4, namespace `Library\`), SCSS, SweetAlert2.

## Auteur

Béryl Cuvillier--Couvreur
