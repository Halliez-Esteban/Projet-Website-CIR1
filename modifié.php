<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modification effectuée</title>
    <?php
		//Exercice 1 : Question 2
		
		if (isset( $_COOKIE['User_Pref'])){ //si le cookie existe (isset)
			$style=$_COOKIE['User_Pref'];	//on récupère le theme choisi enregistré dans le cookie
		}
		else
			
			$style="style"; // valeur par défaut
		?>
    <link rel="stylesheet" href="animation.css">
    <!-- <link rel="stylesheet" href="style.css"> -->
    <link rel="stylesheet" href="entrainement.css">


    <script src="https://kit.fontawesome.com/60f13ba714.js" crossorigin="anonymous"></script>
</head>
<body>
    
<?php
    require_once("header_footer.php");
    echo fact_header();
?>

<main>
 
 <?php

    //Modifier Nom

    if(isset($_POST["modifnom"])){
        try{
            require("database.php");
            if(isset($_POST["Nom"])){
                $Nom=$_POST["Nom"];
                $mail=$_SESSION['Mail'];
                if(preg_match("/[a-zA-Zéèêàùûï]+/",$Nom)){
                    $requeteSQL="UPDATE compte SET Nom = ? WHERE Mail = '$mail'";
                    $requete=$conn->prepare($requeteSQL);
                    $requete->execute(array($Nom));
                    echo "<CENTER><h2> Nom Modifié </h2></CENTER>";
                    header('Refresh: 3 ; index.php');
                }
                else{
                    echo "<CENTER><h2> Veuillez rentrer un nom valide</h2></CENTER>";
                    header('Refresh: 3 ; index.php');
                }
            }
            else{
                echo "<CENTER><h2> Vous n'avez pas modifier vos informations. </h2></CENTER>";
                header('Refresh: 3 ; modif_info.php');
            }
            $conn=null;
        }            
        catch(Exception $e){
            die("Erreur : " . $e->getMessage());
        }
    }

    //Modifier Prénom

    else if(isset($_POST["modifprenom"])){
        try{
            require("database.php");
            if(isset($_POST["Prénom"])){
                $Prenom=$_POST["Prénom"];
                if(preg_match("/[a-zA-Zéèêàùûï]+/",$Prenom)){
                    $mail=$_SESSION['Mail'];
                    $requeteSQL="UPDATE compte SET Prenom = ? WHERE Mail = '$mail'";
                    $requete=$conn->prepare($requeteSQL);
                    $requete->execute(array($Prenom));
                    echo "<CENTER><h2> Prénom Modifié </h2></CENTER>";
                    header('Refresh: 3 ; index.php');
                }
                else{
                    echo "<CENTER><h2> Veuillez entre un nouveau prénom </h2></CENTER>";
                    header('Refresh: 3 ; modif_info.php');
                }
            }
            else{
                echo "<CENTER><h2> Vous n'avez pas modifier vos informations. </h2></CENTER>";
                header('Refresh: 3 ; modif_info.php');
            }
            $conn=null;
        }
        catch(Exception $e){
            die("Erreur : " . $e->getMessage());
        }
    }

    //Modifier Email

    else if(isset($_POST["modifmail"])){
        try{
            require("database.php");
            if(isset($_POST["email"])){
                $email=$_POST["email"];
                if(preg_match("/[a-zA-Z0-9.]+@[a-z0-9A-Z.]+/",$email)){
                    $mail=$_SESSION['Mail'];
                    $requeteSQL="UPDATE compte SET Mail = ? WHERE Mail = '$mail'";
                    $requete=$conn->prepare($requeteSQL);
                    $requete->execute(array($email));
                    $_SESSION['Mail']=$email;
                    echo "<CENTER><h2> Adresse E-mail Modifié </h2></CENTER>";
                    header('Refresh: 3 ; index.php');
                }  
            else{
                echo "<CENTER><h2> Veuillez entre une adresse email valide </h2></CENTER>";
                header('Refresh: 3 ; modif_info.php');
                }
            }
            $conn=null;
        }
        catch(Exception $e){
        die("Erreur : " . $e->getMessage());
        }
    }

    //Pas de modification
    
    else{
        echo "<CENTER><h2> Vous n'avez pas modifier vos informations. </h2></CENTER>";
        header('Refresh: 3 ; modif_info.php');
    }

    //Accès par URL

    if(!(isset($_POST["modifnom"])) && !(isset($_POST["modifprenom"])) && !(isset($_POST["modifmail"]))){
        header("Location:connexion.php");
    }
?>

</main>

<?php
    echo fact_footer();
?>

</body>

</html>