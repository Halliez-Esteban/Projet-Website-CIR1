<?php

	if(isset($_POST["Envoyer"])){
		try{
		    require("conn.php");               
			        
			//Compléter ICI
			$req =$conn->prepare("INSERT INTO recette (type, nom, portion,heure,minute,ingredient,preparation,difficulte) VALUES (:type, :nom, :portion, :heure,:minute,:ingredient,:preparation,:difficulte) ");//Préparer la requete
            $req->execute(array(
                ':types'=> $_POST['type'],
                 ':nom'=> $_POST['nom'],
                 ':portion'=> $_POST['nombre'],
                 ':heure'=> $_POST['heures'],
                 ':minute'=> $_POST['minutes'],
                 ':ingredient'=> $_POST['ingredient'],
                 ':preparation'=> $_POST['preparation'],
                 ':difficulte'=> $_POST['diff'],

			));
			$conn= NULL;
			header("Location: recette.php");
		}                 
		catch(Exception $e){
			die("Erreur : " . $e->getMessage());
        }
	}
?>