<?php
session_start();
require_once('library/check-session.php');
require_once('db/connex.php');

if(isset($_GET['id']) && $_GET['id'] != null){
    $id = mysqli_real_escape_string($connex, $_GET['id']);
    $sql = "SELECT * FROM forum WHERE id = '$id' AND utilisateur_id = '$_SESSION[id]'";
    $result = mysqli_query($connex, $sql);
    $count = mysqli_num_rows($result);
    if($count == 1){
        $article = mysqli_fetch_array($result, MYSQLI_ASSOC);
    }else{
        header('location:index.php');
    }
}else{
    header('location:index.php');
}

$title = "Modifier un article";
include_once('header.php');
?>
<h1>Modifier un article</h1>
<form action="maj-forum.php" method="post">
    <input type="hidden" name="id" value="<?= $article['id']; ?>">
    <label for="titre">Titre</label>
    <input type="text" name="titre" id="titre" value="<?= $article['titre']; ?>">
    <label for="article">Article</label>
    <textarea name="article" id="article"><?= $article['article']; ?></textarea>
    <input type="submit" value="Modifier" class="bouton">
</form>

<?php include_once('footer.php'); ?>