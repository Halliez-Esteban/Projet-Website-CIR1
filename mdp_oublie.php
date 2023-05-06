<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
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
    <link rel="stylesheet" href="connexion.css">


    <script src="https://kit.fontawesome.com/60f13ba714.js" crossorigin="anonymous"></script>
</head>

<body>
<?php
    require_once("header_footer.php");
    echo fact_header();
?>

<main>
<div class="container1">
    <div class="login-container">
    <input type="radio" name="item" class="sign-in " checked><label for="item-1" class="item">Nouveau mot de passe</label>
        <div class="form">
            <div class="group">
            <form name="connexion" action="inscription.php" method="POST">
                <input required pattern="[a-zA-Z0-9.]+@[a-z0-9A-Z.]+" placeholder="Indiquer Adresse Mail" type="text" name="Mail" class="input">
                <input required placeholder="Ancien Mot de passe" type="password" name="Ex_mdp" class="input" data-type="password">
                <input required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" placeholder="Nouveau Mot de passe" type="password" name="New_mdp1" class="input" data-type="password">
                <input required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" placeholder="Confirmer Mot de passe" type="password" name="New_mdp2" class="input" data-type="password">
                <input type="Submit" class="button" name="Forgot" value="Confirmer">
            </form>
            </div>
            </div>
        </div>      
    </div>
</div>


</main>

<?php
    echo fact_footer();
?>
</body>
</html>

