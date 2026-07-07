<?php
session_start();
if($_SERVER['REQUEST_METHOD'] != 'POST'){
    header('location:cree-forum.php');
}

require_once "db/connex.php";

foreach($_POST as $key =>$value){
    $$key = mysqli_real_escape_string($connex,$value);
}

$utilisateur_id = $_SESSION['id'];

$sql = "INSERT INTO forum (titre, article, utilisateur_id) VALUES ('$titre', '$article', '$utilisateur_id')";

if(mysqli_query($connex, $sql)){
    header('location:index.php');

}else{
    echo "Erreur: ".mysqli_error($connex);
}

?>