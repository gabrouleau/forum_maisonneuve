<?php
if($_SERVER['REQUEST_METHOD'] != 'POST'){
    header('location:inscription.php');
}

require_once('db/connex.php');

foreach($_POST as $key=>$value){
    $$key = mysqli_real_escape_string($connex, $value);
}

$mot_de_passe = password_hash($mot_de_passe, PASSWORD_BCRYPT, ['cost' => 10]);

$sql = "INSERT INTO utilisateur (nom, nom_utilisateur, mot_de_passe, date_naissance) VALUES ('$nom', '$nom_utilisateur', '$mot_de_passe', '$date_naissance')";

if(mysqli_query($connex, $sql)){
    header('location:connexion.php');
} else {
    echo "Erreur lors de l'inscription: " . mysqli_error($connex);
}

?>