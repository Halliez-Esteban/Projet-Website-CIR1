<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Déconnexion</title>
    <link rel="stylesheet" href="animation.css">
    <?php
		//Exercice 1 : Question 2
		
		if (isset( $_COOKIE['User_Pref'])){ //si le cookie existe (isset)
			$style=$_COOKIE['User_Pref'];	//on récupère le theme choisi enregistré dans le cookie
		}
		else
			
			$style="style"; // valeur par défaut
		?>
    <link rel="stylesheet" href ="<?php echo $style; ?>.css"/>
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
    unset($_SESSION['authentifié']);
    unset($_SESSION['Mail']);
    session_destroy();
    echo "<CENTER><h2>Vous avez été déconnecté avec succès .</h2></CENTER>";
    header("Refresh: 3 ; index.php");
    $conn=NULL;
?>
</main>

<?php
    echo fact_footer();
?>
</body>

</html>