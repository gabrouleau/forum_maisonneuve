<?php
session_start();
if($_SERVER['REQUEST_METHOD'] != 'POST'){
    header('location:index.php');
}

require_once('db/connex.php');

foreach($_POST as $key=>$value){
    $$key = mysqli_real_escape_string($connex, $value);
}

$sql = "DELETE FROM forum WHERE id='$id' AND utilisateur_id='$_SESSION[id]'";

if(mysqli_query($connex, $sql)){
    header('location:index.php');
} else {
    echo "Erreur ".mysqli_error($connex);
}

?>
