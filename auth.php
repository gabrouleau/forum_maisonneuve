<?php
session_start();
if($_SERVER['REQUEST_METHOD'] != 'POST'){
    header('location:connexion.php');
}

require_once "db/connex.php";

foreach($_POST as $key =>$value){
    $$key = mysqli_real_escape_string($connex, $value);
}

$sql = "SELECT * FROM utilisateur WHERE nom_utilisateur = '$nom_utilisateur' ";
$result = mysqli_query($connex, $sql);


$count = mysqli_num_rows($result);
if($count == 1){
    $user = mysqli_fetch_array($result, MYSQLI_ASSOC);

    if(password_verify($mot_de_passe, $user['mot_de_passe'])){
        session_regenerate_id();
        $_SESSION['id'] = $user['id'];
        $_SESSION['name'] = $user['nom'];
        $_SESSION['fingerPrint'] = md5($_SERVER['HTTP_USER_AGENT'].$_SERVER['REMOTE_ADDR']);
        header('location:index.php');
    }else{
        header('location:connexion.php?msg=2');
    }
}else{
    header('location:connexion.php?msg=1');
}
?>