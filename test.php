<?php
session_start();
if(!isset($_SESSION["authentifie"])){ // si l'utilisateur n'est pas authentifié ou n'est pas admin
    header("Location:connexion.php");
}

$email = $_SESSION['Mail'];
echo $email;
?>