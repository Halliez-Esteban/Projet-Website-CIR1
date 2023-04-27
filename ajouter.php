<?php

	if(isset($_POST["Envoyer"])){
		try{
		    require("conn.php");               
			require_once("connexion.php");

			//on prend le chiffre correspondant à la bonne catégorie
			if($_POST['type']== "E")$type = 1;
			elseif($_POST['type']== "P")$type = 2;
			elseif($_POST['type']== "D")$type = 3;
			else $type = 4;

			//on prend le chiffre correspondant à la bonne difficulte
			if($_POST['diff'] == "facil") $difficulte = 1;
			elseif($_POST['diff'] == "moyen") $difficulte = 2;
			else $difficulte = 3;

			//on recupère l'identifiant de la personne actuellement connecté
			$ReqPrep = "SELECT Id FROM compte WHERE Mail = $_SESSION[Mail]";
			$req = $conn->prepare($reqPrep);//Préparer la requete
        	$req->execute();//Executer la requete
           	$id_utilisateur = $req->fetchALL(PDO::FETCH_ASSOC);//récupération du résultat 

 
			//Compléter ICI
			$req =$conn->prepare("INSERT INTO recette (type, nom, portion,minute,ingredient,preparation,difficulte,chemin_image,Id_utilisateur) VALUES (:type, :nom, :portion, :heure,:minute,:ingredient,:preparation,:difficulte, :chemin, :id_utilisateur) ");//Préparer la requete
            $req->execute(array(
                ':types'=> $type ,
                 ':nom'=> $_POST['nom'],
                 ':portion'=> $_POST['nombre'],
                 ':minute'=> $_POST['minutes'],
                 ':ingredient'=> $_POST['ingredient'],
                 ':preparation'=> $_POST['preparation'],
                 ':difficulte'=> $difficulte,
				 //':chemin'=> ,//ajout du chemin vers l'image
				 ':id_utilisateur'=> $id_utilisateur['Id'] //ajout de l'id de l'utilisateur

			));
			$conn= NULL;
			header("Location: recette.php");
		}                 
		catch(Exception $e){
			die("Erreur : " . $e->getMessage());
        }
	}
?>