<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modification</title>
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
            <?php
            if(isset($_POST["modification"])){
                try{
                require("database.php"); ?>
                <div class="container2">
                <div class="modif-container">
                    <input id="item-1" type="radio" name="item" class="nom" checked><label for="item-1" class="item">Nom</label>
                    <input id="item-2" type="radio" name="item" class="prenom"><label for="item-2" class="item">Prénom</label>
                    <input id="item-3" type="radio" name="item" class="email"><label for="item-3" class="item">E-Mail</label>
                    <div class="form">
                        <div class="nom-htm">
                            <div class="group">
                            <form name="nom" action="modifié.php" method="POST">
                                <input placeholder="Nom" type="text" name="Nom" class="input">
                                <input type="Submit" class="button" name="modifnom" value="Modifier">
                            </form>
                            </div>
                </div>
                    <div class="prenom-htm">
                    <div class="group">
                    <form name="prenom" action="modifié.php" method="POST">
                        <input placeholder="Prénom" type="text" name="Prénom" class="input">
                        <input type="Submit" class="button" name="modifprenom" value="Modifier">
                    </form>
                    </div>
                    </div>
                    <div class="email-htm">
                    <div class="group">
                    <form name="email" action="modifié.php" method="POST">
                        <input placeholder="E-mail" type="text" name="email" class="input">
                        <input type="Submit" class="button" name="modifmail" value="Modifier">
                    </form>
                    </div>
                    </div>
                </div>
                </div>
            </div>
          
            <?php
        }
                      
        catch(Exception $e){
            die("Erreur : " . $e->getMessage());
        }
    }
    else{
        header("Location:connexion.php");
    }
    ?>

        </main>

<?php
    echo fact_footer();
?>
</body>


</html>