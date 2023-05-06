<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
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

        <div class="sujets">

            <div class="blocks bloc_muscu">
                <h1>Entrainements</h1>
                <ul>
                    <li><a href="muscu.php">Page musculation <i class="fa-sharp fa-solid fa-right-long"></i></a></li>
                    <li><a href="fitness.php">Page fitness <i class="fa-sharp fa-solid fa-right-long"></i></a></li>
                    <li><a href="cardio.php">Page cardio <i class="fa-sharp fa-solid fa-right-long"></i></a></li>
                </ul>
                <img src="image_acc/img_haltere1.jpg">
            </div>

            <div class="blocks bloc_nutri">
                <h1>Nutrition</h1>
                <ul>
                    <li><a href="recette.php #entree">Entrées <i class="fa-sharp fa-solid fa-right-long"></i></a></li>
                    <li><a href="recette.php #plats">Plats <i class="fa-sharp fa-solid fa-right-long"></i></a></li>
                    <li><a href="recette.php #dessert">Desserts<i class="fa-sharp fa-solid fa-right-long"></i></a></li>
                    <li><a href="recette.php #collation">Collation<i class="fa-sharp fa-solid fa-right-long"></i></a></li>
                </ul>
                <img src="image_acc/nutri_tartines.jpg">
            </div>

        </div>

        <div id="presentation">
            <div class="pres pres_muscu">
                <img class="image" src="image_acc/img_muscu.jpg">
                        <h1>Entrainements</h1>
                        <p> <br>Que votre objectif soit la musculation, le cardio ou bien le fitness
                            vous trouverez de quoi alimenter vos programmes d'entrainements ainsi que des conseils.
                        <br> C'est pour cela que les entrainements sont découpés en plusieurs catégories. </p>

                    <a href="entrainement.php">Accéder à la page</a>
            </div>
            <div class="pres pres_nutri">
                        <h1>Nutrition</h1>
                        <p> <br>La nutrition est une partie essentielle dans la condition physique.
                            En plus des entrainements, avoir une nutrition adaptée à ses objectifs permettra de progesser plus rapidement.
                            <br>
                            Cette partie nutrition vous propose des plats équilibrés adaptés à votre objectif, qu'il soit la prise de masse, la sèche ou plus simplement manger sainement.
                        </p>

                    <a href="recette.php">Accéder à la page</a>
                <img class="image" src="image_acc/nutri_pancakes.jpg">
            </div>
        </div>
    </main>

<?php
    echo fact_footer();
?>
</body>
</html>