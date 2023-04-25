<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nutrition</title>
    <link rel="stylesheet" href="animation.css">
    <link rel="stylesheet" href="style.css">
	<link rel="stylesheet" href="recette.css">


    <script src="https://kit.fontawesome.com/60f13ba714.js" crossorigin="anonymous"></script>
</head>
<body>
    
<?php
    require_once("header_footer.php");
    echo fact_header();
?>
<?php
		//si l'utulisateur est connecter 
		//on affiche le bouton 
		?>
		<a class="pages page2" href="ajou_recette.php">
		Ajouter une recette
        </a>

		<?php
		//}
		?>
	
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

    <div id="entree"><!--on definit la catégorie de repas-->

		<div class="categorie_repas"><h1>Entrée</h1></div> <!--on affiche la catégorie de repas-->
		<?php

		require_once("affichage_recette.php");
		affichage_recette(1,'recette_de_base'); //on affiche les recettes de la catégorie entrée
		
		?>
    </div> <!--class=entree-->
	
<!-----------------------------------PLATS---------------------------------------->


    <div id="plats"> <!--on definit la catégorie de repas-->
	
		<div class="categorie_repas"><h1>Plats</h1></div> <!--on affiche la catégorie de repas-->
		<?php
		affichage_recette(2,'recette_de_base'); //on affiche les recettes de la catégorie plat
		?>
		
    </div> <!--class=plats-->
	<!-----------------------------------DESSERTS---------------------------------------->
	
	<div id="dessert"><!--on definit la catégorie de repas-->
	
		<div class="categorie_repas"><h1>Dessert</h1></div> <!--on affiche la catégorie de repas-->
		
		<?php
		affichage_recette(3,'recette_de_base'); //on affiche les recettes de la catégorie dessert
		?>
		
	</div> <!--class=dessert-->
	
   
	<div id="collation"><!--on definit la catégorie de repas-->
		<div class="categorie_repas"><h1>Collation</h1></div><!--on affiche la catégorie de repas-->
		
		<?php
		affichage_recette(4,'recette_de_base'); //on affiche les recettes de la catégorie collation
		?>

	</div> <!--class=collation-->
	
	</main>


<?php
    echo fact_footer();
?>
</body>
</html>
