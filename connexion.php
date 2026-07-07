<?php
$msg = null;
if(isset($_GET['msg']) && $_GET['msg'] == 1){
    $msg = "Mauvais nom d'utilisateur !";
}elseif(isset($_GET['msg']) && $_GET['msg'] == 2){
    $msg = "Mauvais mot de passe !";
}

$title = "Connexion";
include_once "header.php";
?>

<h1>Connexion</h1>
<form action="auth.php" method="post">
    <?= $msg; ?>
    <label for="nom_utilisateur">Nom d'utilisateur</label>
    <input type="text" name="nom_utilisateur" id="nom_utilisateur">

    <label for="mot_de_passe">Mot de passe</label>
    <input type="password" name="mot_de_passe" id="mot_de_passe">
    
    <input type="submit" value="Connexion" class="bouton">

</form>

<?php include_once ("footer.php"); ?>

