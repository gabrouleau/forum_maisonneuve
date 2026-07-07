<?php
session_start();
if($_SERVER['REQUEST_METHOD'] != 'POST'){
    header('location:connexion.php');
}

require_once('db/connex.php');

foreach($_POST as $key =>$value){
    $$key = mysqli_real_escape_string($connex, $value);

}

$sql = "UPDATE forum SET titre='$titre', article='$article'
        WHERE id='$id' AND utilisateur_id='$_SESSION[id]'";

    if(mysqli_query($connex, $sql)){
        header('location:index.php');
    }else{
        echo "Erreur".mysqli_error($connex);
    }

?>