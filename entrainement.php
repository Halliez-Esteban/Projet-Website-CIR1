<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrainements</title>
    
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
    <!-- <link rel="stylesheet" href="style2.css"> -->
    <link rel="stylesheet" href="entrainement.css">
    <link rel="stylesheet" href="style.css">


    <script src="https://kit.fontawesome.com/60f13ba714.js" crossorigin="anonymous"></script>
</head>
<body>
    
<?php
    require_once("header_footer.php");
    echo fact_header();
?>

    <main>
        <div id="sections">
            
            <a class ="sport" href="muscu.php">
                <div class="titre"><h1>Musculation</h1></div>
                <div class="présentation">
                    <p>La partie muscultion est découpé par groupes musculaires. Nous présentons quelques exercices importants pour chaque muscle ou groupe musculaire.
                        <br> C'est ensuite à vous de décider comment vous organisez vos séances, quelques conseils sont donnés à la fin de cette page.</p>
                </div>
            </a>

            <a class="sport" href="fitness.php">
                <div class="titre"><h1>Fitness</h1></div>
                <div class="présentation">
                    <p>Sur cette page vous trouverez des exercices de remise en forme, d'entretient musculaire et de souplesse articulaire.</p>
                </div>
            </a>
            
            <a class="sport" href="cardio.php">
                <div class="titre"><h1>Cardio</h1></div>
                <div class="présentation">
                    <p>La première partie est un condensé d'exercices réalisables depuis chez vous.</p>
                    <p>La seconde partie, est une liste de différents exercices réalisable à l'aide de matieriel disponible généralement en salle de sport.
                        <br>Pour réaliser vos séances en salle de sport il peut aussi être interresant d'ajouter des exercies de la première partie.
                    </p>
                </div>
            </a>
            
        </div>

    </main>

<?php
    echo fact_footer();
?>
</body>

</html>