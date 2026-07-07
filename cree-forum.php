<?php
session_start();
require_once('library/check-session.php');
require_once "db/connex.php";
$title = "Créer un article";
include_once "header.php";
?>

<h1>Créer un article</h1>
<form action="forum-db.php" method="post">
    <label for="titre">Titre</label>
    <input type="text" name="titre" id="titre">

    <label for="article">Article</label>
    <textarea name="article" id="article"></textarea>

    <input type="submit" value="Créer" class="bouton">
</form>
<?php include_once('footer.php'); ?>
