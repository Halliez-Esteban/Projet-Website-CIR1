<?php 	require_once("header_footer.php");?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vos Recettes</title>
    <?php
		
		if (isset( $_COOKIE['User_Pref'])){ //si le cookie existe (isset)
			$style=$_COOKIE['User_Pref'];	//on récupère le theme choisi enregistré dans le cookie
		}
		else
			
            $style="theme_sombre"; // valeur par défaut
		?>
    <link rel="stylesheet" href ="<?php echo $style; ?>.css"/>
    <link rel="stylesheet" href="animation.css">
    <link rel="stylesheet" href="style.css">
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
                
                <div class="cadre_profil">
                    <a href="profil.php">Profil</a>
                    <div class="group">
                        <form name="deconnexion" action="inscription.php" method="POST">
                        <input type="Submit" name="Déconnexion" class="button" value="Déconnexion">
                        </form>
                    </div>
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

        <?php

        echo "<a class=\"lien\" href=\"recette.php\">Les Recettes de Nos Redacteurs</a>";




        require_once("conn.php");
        require_once("affichage_recette.php");
        
        //on recupère l'id de l'utilisateur actuellement connecté
        $email = $_SESSION['Mail'];
		$requete = $conn->prepare('SELECT * FROM `compte` WHERE `Mail` = ?');
        $requete->execute(array($email));
        $res = $requete->fetch();
        $id_utilisateur = $res['Id'];

        


        if(connexion_data_base(1, 'recette', $id_utilisateur)){
            echo" <div id=\"entree\">  <div class=\"categorie_repas\"><h1>Entrée</h1></div> ";
            affichage_recette(connexion_data_base(1,'recette',$id_utilisateur)); //on affiche les recettes de la catégorie entrée
            $conn= NULL;
            echo "</div>";
        }

        if(connexion_data_base(2, 'recette', $id_utilisateur)){
            echo "<div id=\"plats\"> 	<div class=\"categorie_repas\"><h1>Plats</h1></div>"; 
		
		    affichage_recette(connexion_data_base(2,'recette',$id_utilisateur)); //on affiche les recettes de la catégorie plat
		    $conn= NULL;
            echo "</div>";
        }

        if(connexion_data_base(3, 'recette', $id_utilisateur)){
            echo "<div id=\"dessert\">   <div class=\"categorie_repas\"><h1>Dessert</h1></div>";
                        
            affichage_recette(connexion_data_base(3,'recette',$id_utilisateur)); //on affiche les recettes de la catégorie dessert
            $conn= NULL;
                       
            echo "</div>";
        }

        if(connexion_data_base(4, 'recette', $id_utilisateur)){
            echo "<div id=\"collation\">   <div class=\"categorie_repas\"><h1>Collation</h1></div>";
        
            affichage_recette(connexion_data_base(4,'recette',$id_utilisateur)); //on affiche les recettes de la catégorie collation
            $conn= NULL;
            
            echo "</div>";
        }
        


        ?>

</main>

    
<?php
    echo fact_footer();
?>
</body>
</html>