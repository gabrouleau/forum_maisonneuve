<?php
$title = "Inscription";
include_once('header.php');
?>

<h1>Inscription</h1>
<form action="utilisateurs-db.php" method="post">
    <label for="nom">Nom:</label>
    <input type="text" name="nom" id="nom">

    <label for="nom_utilisateur">Nom d'utilisateur:</label>
    <input type="text" name="nom_utilisateur" id="nom_utilisateur">

    <label for="mot_de_passe">Mot de passe:</label>
    <input type="password" name="mot_de_passe" id="mot_de_passe">

    <label for="date_naissance">Date de naissance</label>
    <input type="date" name="date_naissance" id="date_naissance">

    <input type="submit" value="S'inscrire" class="bouton">
</form>

<?php include_once('footer.php'); ?>



