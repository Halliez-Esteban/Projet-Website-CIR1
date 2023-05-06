<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fitness</title>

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
    <link rel="stylesheet" href="animation.css">
    <!-- <link rel="stylesheet" href="style.css"> -->

    <script src="https://kit.fontawesome.com/60f13ba714.js" crossorigin="anonymous"></script>
</head>
<body>
    
<?php
    require_once("header_footer.php");
    echo fact_header();
?>

<main>
        <a id="scrollUp" href="#top">
            <i class="fa-solid fa-arrow-up"></i>
        </a>

    <h1 class="catégorie">Fitness</h1>

    <div class="contenu">

        <p class="article">
            Le terme fitness est anglo-saxon et signifie être en forme ou en bonne santé.<br>
            Souvent associé à la musculation, le fitness n'a pourtant rien à voir. Pas question de soulever des poids lourds ici. L'objectif est essentiellement de vous maintenir en bonne forme physique en mêlant activités sportives, bonne hygiène de vie et nutrition adaptée. C'est un mode de vie global basé sur le bien-être.
            le fitness est un sport doux dont le but est de renforcer l'ensemble du corps avec un stress physique réduit.
            En salle, la pratique est rendue très facile avec des coachs à l'écoute qui sauront vous proposer un programme et des séances de groupe adaptés selon votre niveau<br>
        </p><br>
        

        <div class="video">
            <P>
                <br><strong>Voici donc un concentré d'exercices:</strong>
            </p>
            <iframe src="https://www.youtube.com/embed/rI_6l992GrA?rel=0&modestbranding=1&autohide=1&showinfo=0&controls=0&autoplay=1"  frameborder="0" allowfullscreen></iframe>
        </div>

    </div>

</main>
<?php
    echo fact_footer();
?>
</body>
</html>
