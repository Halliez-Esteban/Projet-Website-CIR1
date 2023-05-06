<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>

    <!-- A changer !!! -->
    <?php
		//Exercice 1 : Question 2
		
		if (isset( $_COOKIE['User_Pref'])){ //si le cookie existe (isset)
			$style=$_COOKIE['User_Pref'];	//on récupère le theme choisi enregistré dans le cookie
		}
		else
			
			$style="style"; // valeur par défaut
		?>
	<link rel="stylesheet" href ="<?php echo $style; ?>.css"/>
    
    <?php
		//Exercice 1 : Question 2
		
		if (isset( $_COOKIE['conn'])){ //si le cookie existe (isset)
			$conn=$_COOKIE['conn'];	//on récupère le theme choisi enregistré dans le cookie
		}
		else
			
			$conn="connexion"; // valeur par défaut
		?>
	<link rel="stylesheet" href ="<?php echo $conn; ?>.css"/>
    <link rel="stylesheet" href="animation.css">
    <!-- <link rel="stylesheet" href="style2.css"> -->
    <!-- <link rel="stylesheet" href="connexion.css">  -->

    <script src="https://kit.fontawesome.com/60f13ba714.js" crossorigin="anonymous"></script>
</head>

<body >
<?php
    require_once("header_footer.php");
    echo fact_header();
?>

        <main>
        <?php
        if(!(isset($_SESSION['Mail'])) || !(isset($_SESSION['authentifie']))){ 
            setcookie('login_cookie', '1', time() + 3600);
        ?>
            <div class="container1">
                <div class="login-container">
                    <input id="item-1" type="radio" name="item" class="sign-in" checked><label for="item-1" class="item">Se Connecter</label>
                    <input id="item-2" type="radio" name="item" class="sign-up"><label for="item-2" class="item">S'Inscrire</label>
                    <div class="form">
                        <div class="sign-in-htm">
                            <div class="group">
                            <form name="connexion" action="inscription.php" method="POST">
                                <input placeholder="Adresse Mail" type="text" name="Mail" class="input">
                                <input placeholder="Mot de passe" type="password" name="Mdp" class="input" data-type="password">
                                <input type="Submit" class="button" name="Connecter" value="Connecter">
                            </form>
                            </div>

                            <div class="hr"></div>
                            <div class="footer">
                                <a href="mdp_oublie.php">Mot de passe oublié ?</a>
                            </div>
                
                        </div>
                        <div class="sign-up-htm">
                            <div class="group">
                            <form name="inscription" action="inscription.php" method="POST">
                                <input name="nom" required pattern="[a-zA-Zéèêàùûï]+"placeholder="Nom" type="text" class="input">
                                <input name="prenom" required pattern="[a-zA-Zéèêàùûï]+"placeholder="Prenom" type="text" class="input">
                                <input name="email" required pattern="[a-zA-Z0-9.]+@[a-z0-9A-Z.]+" placeholder="Adresse mail " type="text" class="input">
                                <input name="mdp" required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" placeholder="Mot de passe" type="password" class="input" data-type="password">
                                <input name="mdp2" required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" placeholder="Répéter le mot de passe" type="password"  class="input" data-type="password">
                                <input type="Submit" name="S'inscrire" class="button" value="S'inscrire">
                            </form>
                            <CENTER><p> Veillez à entrer un mot de passe robuste : 8+ caractères, majuscule, minuscule, chiffre ! </p></CENTER>
                            </div>
                            <div class="hr"></div><!--on fait une délimitation entre les cases à remplir et l'option "Vous avez déjà un compte?"-->
                            <div class="footer">
                                <label for="item-1">Avez vous déjà un compte ?</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php } 
        else{ ?>
        <br>
        <div class="group">
            <form name="deconnexion" action="inscription.php" method="POST">
                <input type="Submit" name="Déconnexion" class="button" value="Déconnexion">;
            </form>
        </div>
        <div class="group">
            <form name="modification" action="modif_info.php" method="POST">
                <input type="Submit" name="modification" class="button" value="Modifier mon Profil">;
            </form>
        </div>
        <?php 
        } ?>
        </main>

<?php
    echo fact_footer();
    
    if(!isset($_COOKIE['conn'])){
    ?>
    <form method="post" action="theme.php">		
        <label>Choisir votre thème préféré pour l'affichage de connexion : </label>
        <select name="Choixthemeconn">
            <option value="connexion">Sombre(par defaut)</option>
            <option value="connexion2">Pastel</option>
        </select>
        <input type="submit" name="Exo2Envoyer" Value="Envoyer"/>
    </form>
    
    <?php
    }
    elseif($_COOKIE['conn']=="connexion2"){
        echo"le theme preférer pour la connexion est Pastel";
    }
    else{
        echo"le theme preférer pour la connexion est Sombre";
    }
?>
</body>


</html>