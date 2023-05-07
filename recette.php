<?php 	require_once("header_footer.php");?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nutrition</title>
    <?php
		//Exercice 1 : Question 2
		
		if (isset( $_COOKIE['User_Pref'])){ //si le cookie existe (isset)
			$style=$_COOKIE['User_Pref'];	//on récupère le theme choisi enregistré dans le cookie
		}
		else
			
			$style="style"; // valeur par défaut
		?>
    <link rel="stylesheet" href ="<?php echo $style; ?>.css"/>
    <link rel="stylesheet" href="animation.css">
    <!-- <link rel="stylesheet" href="style.css"> -->
	<link rel="stylesheet" href="recette.css">


    <script src="https://kit.fontawesome.com/60f13ba714.js" crossorigin="anonymous"></script>
</head>
<body>
    
<header id="top">
        <a href="index.php" class="img-accueil">
            <img src="image_acc/accueil.png" alt="accueil" />
        </a>

        <a class="pages page1" href="entrainement.php">
            Entrainement
        </a>

        <a class="pages page2" href="ajou_recette.php">
            Ajouter recette
        </a>

        <div class="share-button">

            <span><i class="fas fa-share-alt"></i> Share!</span>
        
            <a href="#"><img src="image_acc/facebook.png" alt="fa-facebook-f" width="20" height="20"></a>
            
            <a href="#"><img src="image_acc/twitter.png" alt="fa-twitter" width="20" height="20"></a>

            <a href="#"><img src="image_acc/instagram.png" alt="fa-instagram" width="20" height="20"></a>
    
            <a href="#"><img src="image_acc/linkedin.png" alt="fa-linkedin-in" width="20" height="20"></a>
		</div>
			<?php
            if(isset($_SESSION["authentifie"])){
                ?>
                <div id="connexion" class="connecte" href="connexion.php">
                    <i class="fa-solid fa-user"></i>
                </div>
                <div class="profl group">
                    <a href="profil.php">Profil</a>
                    <div class="group">
                        <form name="deconnexion" action="inscription.php" method="POST">
                        <input type="Submit" name="Déconnexion" class="button" value="Déconnexion">;
                        </form>
                    </div>
                </div>

                <?php
            }
            else{
                ?>
                <a id="connexion" href="connexion.php">
                <i class="fa-solid fa-user"></i>
                </a>
                <?php
            }
        ?>

    </header>
	
	<nav>
		<a href="#entree" class="nav_entre"> Entrées </a> <!--on définit la navigation-->
		<a href="#plats" class="nav_plat"> Plats </a>
		<a href="#dessert" class="nav_dessert"> Desserts </a>
		<a href="#collation" class="nav_collation"> Collations </a>
	</nav>
	
	<main>

		<a id="scrollUp" href="#top">
			<i class="fa-solid fa-arrow-up"></i>
		</a>	
<!-----------------------------------ENTREE---------------------------------------->

<?php
    if(isset($_SESSION["authentifie"])){
		echo "<a class=\"lien\" href=\"recette_utilisateur.php\">Vos Recettes</a>";
	}
	?>
	
    <div id="entree"><!--on definit la catégorie de repas-->

		<div class="categorie_repas"><h1>Entrée</h1></div> <!--on affiche la catégorie de repas-->
		<?php
		require_once("affichage_recette.php");
		affichage_recette(connexion_data_base(1,'recette_de_base',0)); //on affiche les recettes de la catégorie entrée
		$conn= NULL;
		?>
    </div> <!--class=entree-->
	
<!-----------------------------------PLATS---------------------------------------->


    <div id="plats"> <!--on definit la catégorie de repas-->
	
		<div class="categorie_repas"><h1>Plats</h1></div> <!--on affiche la catégorie de repas-->
		<?php
		affichage_recette(connexion_data_base(2,'recette_de_base',0)); //on affiche les recettes de la catégorie plat
		$conn= NULL;
        ?>
		
    </div> <!--class=plats-->
	<!-----------------------------------DESSERTS---------------------------------------->
	
	<div id="dessert"><!--on definit la catégorie de repas-->
	
		<div class="categorie_repas"><h1>Dessert</h1></div> <!--on affiche la catégorie de repas-->
		
		<?php
		affichage_recette(connexion_data_base(3,'recette_de_base',0)); //on affiche les recettes de la catégorie dessert
		$conn= NULL;
        ?>
		
	</div> <!--class=dessert-->
	
   
	<div id="collation"><!--on definit la catégorie de repas-->
		<div class="categorie_repas"><h1>Collation</h1></div><!--on affiche la catégorie de repas-->
		
		<?php
		affichage_recette(connexion_data_base(4,'recette_de_base',0)); //on affiche les recettes de la catégorie collation
        $conn= NULL;
		?>

	</div> <!--class=collation-->
	
	</main>


<?php
    echo fact_footer();
?>
</body>
</html>
