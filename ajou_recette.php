<?php 
    require_once("header_footer.php");
	if(!isset($_SESSION["authentifie"])){ // si l'utilisateur n'est pas authentifié ou n'est pas admin
				// => redirection vers la page d'authentification TP5.php
		header("Location:connexion.php");
	}
	else{
?>
<!DOCTYPE html>
<html lang="en">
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
<?php
    echo fact_header();
?>
    <main>

        <form  action="ajouter.php" method="post" enctype="multipart/form-data" id="container_ajout_recette">
            <fieldset class="formulaire_recette">
                <label>Type :</label><!-- choisie le type de recette-->
                <input type="radio" name="type" id="entree" value="1" /><label for="entree" required >Entrée</label>
                <input type="radio" name="type" id="plat" value="2"/><label for="plats" required >Plats</label>
                <input type="radio" name="type" id="dessert" value="3"/><label for="dessert" required >Dessert</label>
                <input type="radio" name="type" id="collation" value="4"/><label for="collation" required >Collation</label>

                
                <hr>
                <label for="nom"> Nom:</label><!--ecrire le nom du recette -->
                <input type="text" id="nom" name="nom"  required>

                <hr>
                <label for="nombre">portion(s) par personnes :</label><!--ecrire le nb de portion(s) par personnes-->
                <input type="number" name="nombre" id="nombre" required />
                
                <hr>
                <label>Difficulté :</label> <!-- selectionner la difficulté  le type de recette-->
                <select name="diff" id="diff" required >
                        <option value="">--Merci de choisir la difficulté--</option>
                        <option value="1">Facile</option>
                        <option value="2">Moyen</option>
                        <option value="3">difficile</option>
                    </select>

                
                <hr>
                <label>Temps de préparation :</label><!--entrer le temp de preparation en min-->
                <label for="minutes">Minutes :</label>
                <input type="number" id="minutes" name="minutes" min="0" required>
                <br><br>
                
                <hr>
                <label for="Ingredients"> Ingredients:</label><!--à revoir  --> 
                <br>
                <textarea name="ingredient" id="ing" rows="3" cols="33" class="recette_text"></textarea>
                <hr>

                <label for="Preparation"> Preparation:</label><!--à revoir  -->
                <br>
                <textarea name="preparation" id="prep" rows="3" cols="33" class="recette_text"></textarea>

                
                <hr>
                <label for="file" class="formulaire_recette">Sélectionnez une image à télécharger :</label>
                <input type="file" name="file" id="file" class="formulaire_recette"required><br>
            </fieldset>

  
            
            
            <hr>
            <input type="submit" name="Envoyer" Value="Envoyer le formulaire" class="formulaire_recette"/>
        </form>
    



    </main>
<?php
    echo fact_footer();
    }
?>
</body>
</html>
