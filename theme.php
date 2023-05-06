<?php

	if(isset($_POST['Exo1Envoyer'])){		
		//Créer le cookie pour y enregistrer le thème choisi par l'utilisateur
		setcookie("User_Pref", $_POST['Choixtheme'], time() + (365 * 24 * 60 * 60), '/', '', false, true);
	}
	header("Location:index.php");

?>
<?php

if(isset($_POST['Exo2Envoyer'])){		
    //Créer le cookie pour y enregistrer le thème choisi par l'utilisateur
    setcookie("conn", $_POST['Choixthemeconn'], time() + (365 * 24 * 60 * 60), '/', '', false, true);
}
header("Location:index.php");

?>