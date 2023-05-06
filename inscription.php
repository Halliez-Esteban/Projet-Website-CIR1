<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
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
    <link rel="stylesheet" href="entrainement.css">


    <script src="https://kit.fontawesome.com/60f13ba714.js" crossorigin="anonymous"></script>
</head>
<body>
    
<?php
    require_once("header_footer.php");
    echo fact_header();
?>

    <main>
 
 <?php
 	function valider_donnees($donnees){
		$donnees = trim($donnees);
		$donnees = stripslashes($donnees);
		$donnees = htmlspecialchars($donnees);
		return($donnees);
	}

    //Inscription
    if(isset($_POST["S'inscrire"])){
        try{
            require("database.php");
            $email=$_POST["email"];
            $email = valider_donnees($email);
            $requeteSQL = "SELECT * FROM compte WHERE Mail = '$email'" ;
            $requete=$conn->prepare($requeteSQL);
            $requete->execute();
            $rows=$requete->rowCount();
            if($rows != 0)
            {
                echo "<CENTER><h2>Un compte existe déjà, veuillez vous connecter.</h2></CENTER>";
                header('Refresh: 3 ; connexion.php?email=Compte déjà existant');
            }
            else
            {
                if($_POST['mdp']==$_POST['mdp2']){
                    $nom=$_POST['nom'];
                    $nom = valider_donnees($nom);
                    $prenom = $_POST['prenom'];
                    $prenom = valider_donnees($prenom);
                    $MotDePasse=$_POST['mdp'];
                    $req=$conn->prepare("INSERT INTO compte(Id,Nom,Prenom,Mail,MDP) VALUES (?,?,?,?,?)");
                    $req->execute(array(NULL,$nom,$prenom,$email,$MotDePasse));
                    
                    header("Location:connexion.php?Inscription Réussie");
                                }
                    else{
                        echo "<CENTER><h2> Mots de passe différents . </h2></CENTER>";
                        header('Refresh: 3;connexion.php?mdp=Mots de passe différents');
                    }   
            }
            $conn=null;
        }
                      
        catch(Exception $e){
            die("Erreur : " . $e->getMessage());
        }
    }

    //Connexion
    if(isset($_POST["Connecter"])){
        try{
            require("database.php");
            $email=$_POST["Mail"];
            $email = valider_donnees($email);
            $requeteSQL = "SELECT * FROM compte WHERE Mail = '$email'" ;
            $requete=$conn->prepare($requeteSQL);
            $requete->execute();
            $rows=$requete->rowCount();
            if($rows == 0){
                echo "<CENTER><h2> Vous n'êtes pas inscrit, veuillez créer un compte</h2></CENTER>";
                header('Refresh: 3 ; connexion.php?Non Inscrit');
            }
            else{
                $Mdp=$_POST["Mdp"];
                $requeteSQL = "SELECT * FROM compte WHERE (Mail = '$email') AND (MDP='$Mdp')" ;
                $requete=$conn->prepare($requeteSQL);
                $requete->execute();
                $rows2=$requete->rowCount();
                if($rows2==1){
                    $_SESSION['authentifie']=true;
                    $_SESSION['Mail']=$email;
                    header("Location:index.php");
                }
                else{
                    echo "<CENTER><h2> Adresse Mail ou Mot De Passe Incorrect </h2></CENTER>";
                    header('Refresh: 3 ; connexion.php?Mauvais Identifiants');
                }
            }
            $conn=null;
        }
        catch(Exception $e){
            die("Erreur : " . $e->getMessage());
        }
    }
    //Mot de passe oublié
    if(isset($_POST["Forgot"])){
        try{
            require("database.php");
            $email_test=$_POST["Mail"];
            $email_test = valider_donnees($email_test);
            if($_POST["New_mdp1"] == $_POST["New_mdp2"]){
                $Ex_mdp=$_POST["Ex_mdp"];
                $requeteSQL = "SELECT * FROM compte WHERE (Mail = '$email_test') AND (MDP='$Ex_mdp')" ;
                $requete=$conn->prepare($requeteSQL);
                $requete->execute();
                $rows2=$requete->rowCount();
                if($rows2==1){
                    $requeteSQL = "UPDATE compte set MDP = ? WHERE Mail = '$email_test'" ;
                    $requete=$conn->prepare($requeteSQL);
                    $requete->execute(array($_POST["New_mdp1"]));
                    echo "<CENTER><h2> Mot de passe modifié </h2></CENTER>";
                    header('Refresh: 3 ; connexion.php?');
                }
                else{
                    echo "<CENTER><h2> Mauvais Identifiants </h2></CENTER>";
                    header('Refresh: 3 ; mdp_oublie.php');
                }
            }
            else{
            echo "<CENTER><h2> Mots de passes différents </h2></CENTER>";
            header('Refresh: 3 ; mdp_oublie.php');
            }
            $conn=null;
        }
        catch(Exception $e){
        die("Erreur : " . $e->getMessage());
        }
    }   


    //Déconnexion

    if(isset($_POST["Déconnexion"])){
        header("Location:logout.php");
    }
?>

</main>

<?php
    echo fact_footer();
?>
</body>

</html>