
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
<header>
        <a href="index.php" class="img-accueil">
            <img src="image_acc/accueil.png" alt="accueil" />
        </a>

        <a class="pages page1" href="entrainement.php">
            Entrainement
        </a>

        <a class="pages page2" href="recette.php">
            Nutrition
        </a>


        <div class="share-button">

            <span><i class="fas fa-share-alt"></i> Share!</span>
        
            <a href="#"><img src="image_acc/facebook.png" alt="fa-facebook-f" width="20" height="20"></a>
            
            <a href="#"><img src="image_acc/twitter.png" alt="fa-twitter" width="20" height="20"></a>

            <a href="#"><img src="image_acc/instagram.png" alt="fa-instagram" width="20" height="20"></a>
    
            <a href="#"><img src="image_acc/linkedin.png" alt="fa-linkedin-in" width="20" height="20"></a>
    
        </div>
        <a id="connexion" href="connexion.php">
            <i class="fa-solid fa-user"></i>
        </a>
    </header>
    <main>

        <form  action="ajouter.php" method="post">
            <fieldset style="width:50%;">
                <label>Type :</label><!-- choisie le type de recette-->
                <input type="radio" name="type" id="entree" value="E" /><label for="entree" required >Entrée</label>
                <input type="radio" name="type" id="plat" value="P"/><label for="plats" required >Plats</label>
                <input type="radio" name="type" id="dessert" value="D"/><label for="dessert" required >Dessert</label>
                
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
                        <option value="facil">Facil</option>
                        <option value="moyen">Moyen</option>
                        <option value="difficile">difficile</option>
                    </select>

                <!-- <input type="radio" name="diff" id="facil" value="F" /><label for="facil" required >Facil</label>
                <input type="radio" name="diff" id="moyen" value="M"/><label for="moyen" required >Moyen</label>
                <input type="radio" name="diff" id="difficile" value="D"/><label for="difficile" required >Difficile</label> -->
                
                <hr>
                <label>Temps de préparation :</label><!--entrer le temp de preparation-->
                <label for="heures">Heures :</label>
                <input type="number" id="heures" name="heures" min="0" max="23" required>
                <label for="minutes">Minutes :</label>
                <input type="number" id="minutes" name="minutes" min="0" max="59" required>
                <br><br>
                
                <hr>
                <label for="Ingredients"> Ingredients:</label><!--à revoir  --> 
                <textarea name="ingredient" id="ing" rows="3" cols="33"></textarea>
                <hr>

                <label for="Preparation"> Preparation:</label><!--à revoir  -->
                <textarea name="preparation" id="prep" rows="3" cols="33"></textarea>

                
                <hr>
            </fieldset>

            <input type="file" name="file"><br>
            <input type="submit" name="submit" value="Charger l'image">
            
            
            <hr>
            <input type="submit" name="Envoyer" Value="Envoyer le formulaire"/>
        </form>
    <?php
		//on exécute que lorsqu’on appuie sur le bouton nommé « Charger »

		if(isset($_POST['submit'])) {
    		$target_dir = "imj_ajout/";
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

			//on enregistrr les images chargées dans un dossier"uploads"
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
    ?>



    </main>
	<footer>
        <div class="container">
                <div class="member">
                    <h3>Member</h3>
                    <p>
                       <a href="#">COPPIN Léa</a><br>
                       <a href="#">BARTKOWIAK Louis</a><br>
                       <a href="#">CADILHAC Alexandre</a><br>
                       <a href="#">HALILA Nada</a><br>

                    </p>
                 </div>
                 <div class="about">
                    <h3>Extra</h3>
                    <p>
						Remerciements : <a href="#">Aude RUISI </a> Pour ses photos gastronomiques<br>
                    </p>
                </div>
        </div>
                <div class="text">
                    <h3>Description</h3>
                    <p>Un site web créé par un groupe d'étudiants. Afin de donner des informations, des exercices ou des idées de repas dans tous les domaines de cardio, muscule ou bien-être.</p>                </div>
                <div class="social">
                    <a href="#"><img src="image_acc/facebook.png"></a>
                    <a href="#"><img src="image_acc/twitter.png"></i></a>
                    <a href="#"><img src="image_acc/instagram.png"></i></a>
                    <a href="#"><img src="image_acc/linkedin.png"></i></a>
                </div>
            
    </footer>
</body>
</html>
