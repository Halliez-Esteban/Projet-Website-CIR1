<?php
    session_start();
    unset($_SESSION['Authentifié']);
    unset($_SESSION['Mail']);
    session_destroy();
    echo "<CENTER><h2>Vous avez été déconnecté avec succès .</h2></CENTER>";
    echo "<CENTER><img src=\"image_acc/Déconnecté.jpg\" alt=\"Déconnecté\" width=50% height=100% /></CENTER>";
    header("Refresh: 3 ; index.php");
    $conn=NULL;
?>