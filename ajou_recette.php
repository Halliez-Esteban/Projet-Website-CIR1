<?php 
session_start(); //Démarrer la session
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
    <main>

        <form  action="ajouter.php" method="post" id="container_ajout_recette">
            <fieldset class="formulaire_recette">
                <label>Type :</label><!-- choisie le type de recette-->
                <input type="radio" name="type" id="entree" value="E" /><label for="entree" required >Entrée</label>
                <input type="radio" name="type" id="plat" value="P"/><label for="plats" required >Plats</label>
                <input type="radio" name="type" id="dessert" value="D"/><label for="dessert" required >Dessert</label>
                <input type="radio" name="type" id="collation" value="C"/><label for="collation" required >Collation</label>

                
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
                        <option value="facile">Facile</option>
                        <option value="moyen">Moyen</option>
                        <option value="difficile">Difficile</option>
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

                
            </fieldset>

            <input type="file" name="file" class="formulaire_recette"><br>
            <input type="submit" name="submit" value="Charger l'image" class="formulaire_recette">
            
            
            <hr>
            <input type="submit" name="Envoyer" Value="Envoyer le formulaire" class="formulaire_recette"/>
        </form>
    <?php
		//on exécute que lorsqu’on appuie sur le bouton nommé « Charger »

		if(isset($_POST['submit'])) {
    		$target_dir = "img_ajout/";
    		$target_file = $target_dir . basename($_FILES["file"]["name"]);
    		$uploadOk = 1;
    		$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

			// on Vérifie que le fichier est une image
			$check = getimagesize($_FILES["file"]["tmp_name"]);
			if($check === false) {
				echo "Le fichier n'est pas une image.<br>";
				$uploadOk = 0;
			}


			// on verifie le type  du fichier
			if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "gif" ) {
				echo "Seuls les fichiers JPG, PNG et GIF sont autorisés.<br>";
				$uploadOk = 0;
			}

			//on enregister les images chargées dans un dossier"uploads"
			if ($uploadOk == 0) {
				echo "Le fichier n'a pas été uploadé.<br>";
			} 
			else {
				if (move_uploaded_file($_FILES["file"]["tmp_name"], $target_file)) {
					echo "Le fichier ". htmlspecialchars(basename( $_FILES["file"]["name"])). " a été uploadé.<br>";
				} 
				else {
					echo "Une erreur est survenue lors de l'upload du fichier.<br>";
				}
    		}

             // on affiche  toutes les images présentes dans le dossier "uploads"
            if ($dossier = opendir('img_ajout/')) {
                while (false !== ($entry = readdir($dossier))) {
                    if ($entry != "." && $entry != "..") {
                        echo "<img src='img_ajout/" . $entry . "'><br>";
                    }
                }
                closedir($dossier);
            }
		}

		



    ?>



    </main>
<?php
    echo fact_footer();
    }
?>
</body>
</html>
