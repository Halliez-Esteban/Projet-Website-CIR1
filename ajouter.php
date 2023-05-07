<?php
	if(isset($_POST['submit'])) {
		
	}
	if(isset($_POST["Envoyer"])){
		$target_dir = "img_ajout/";
		$target_file = $target_dir . basename($_FILES["file"]["name"]);
		
		$uploadOk = 1;
		$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
	
		// Vérifie si le fichier est une image
		$check = getimagesize($_FILES["file"]["tmp_name"]);
		if($check === false) {
			echo "Le fichier n'est pas une image.";
			$uploadOk = 0;
		}
	
		// Vérifie si le fichier existe déjà
		if (file_exists($target_file)) {
			echo "Désolé, le fichier existe déjà.";
			$uploadOk = 0;
		}
	
		// Vérifie la taille de l'image
		if ($_FILES["file"]["size"] > 5000000) {
			echo "Désolé, le fichier est trop volumineux.";
			$uploadOk = 0;
		}
	
		// Autorise certains formats de fichiers
		if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
		&& $imageFileType != "gif" ) {
			echo "Désolé, seuls les fichiers JPG, JPEG, PNG & GIF sont autorisés.";
			$uploadOk = 0;
		}
	
		// Vérifie si $uploadOk est à 0 à cause d'une erreur
		if ($uploadOk == 0) {
			echo "Désolé, le fichier n'a pas été téléchargé.";
		// Si tout est correct, télécharge le fichier
		} else {
			if (move_uploaded_file($_FILES["file"]["tmp_name"], $target_file)) {
				echo "Le fichier ". basename( $_FILES["file"]["name"]). " a été téléchargé.";
				$chemin_image=$target_file;
			} else {
				echo "Désolé, une erreur s'est produite lors du téléchargement de votre fichier.";
			}
		}
		try{
		    require("conn.php");               
			require_once("connexion.php");

			//on recupère l'identifiant de la personne actuellement connecté //

			$email = $_SESSION['Mail'];
			$requete = $conn->prepare('SELECT * FROM `compte` WHERE `Mail` = ?');
            $requete->execute(array($email));
            $res = $requete->fetch();
            $id_utilisateur = $res['Id'];
			$nom = $res['Nom'];
			echo"<h3>$id_utilisateur avec le nom suivcant : $nom</h3>";
			//Compléter ICI
			$req = "INSERT INTO `recette` (`Categorie`, `Nom`,`Portion`,`temps_de_preparation`,`Ingredient`,`Preparation`,`difficulte`,`Id_utilisateur`, `Image`) VALUES (:type, :nom, :portion,:minute,:ingredient,:preparation,:difficulte,:Id_utilisateur,:chemin)";
			$reqPrep =$conn->prepare($req);//Préparer la requete

			$tableaux = array(':type'=> $_POST['type'],
			':nom'=> $_POST['nom'],
			':portion'=> $_POST['nombre'],
			':minute'=> $_POST['minutes'],
			':ingredient'=> $_POST['ingredient'],
			':preparation'=> $_POST['preparation'],
			':difficulte'=> $_POST['diff'],
			':Id_utilisateur' => $id_utilisateur,
			':chemin'=> $chemin_image); //Il faut que tu remplace test ici
			
          $reqPrep->execute($tableaux);
			$conn= NULL;
			header("Location: recette.php");
		}                 
		catch(Exception $e){
			die("Erreur : " . $e->getMessage());
        }
	}
?>