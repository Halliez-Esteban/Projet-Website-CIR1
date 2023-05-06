<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cardio</title>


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
        
<!--on a réutilisé les mêmes nom des classes pour pouvoir utiliser le meme css de page index "style.css"-->
    <h1 class="catégorie">Cardio</h1>
    <div id="presentation_cardio">

        <div class="pres_cardio">
                <h1>Burpees</h1>
                <p> <br>Les burpees sont un exercice dont certains d'entre nous se souviendront peut-être très bien du cours de gym
                            au lycée. Cet exercice difficile est si mémorable car il fait travailler tout le corps et augmente le rythme cardiaque 
                            en très peu de temps.<br>
                          Le mouvement est simple mais très stimulant pour le cœur, les poumons et les muscles.<br>
                    <br>               
                    <br> 1-Tenez-vous debout avec les pieds écartés de la largeur de vos hanches et accroupissez-vous au sol, 
                            en plaçant vos mains sur le sol devant vous.

        
                    <br><br> 2- Sautez de manière à placer vos pieds derrière vous et être en position de pompes, 
                            sur vos mains et vos orteils avec votre corps en ligne droite, bras tendus.

                    <br><br> 3-Faites une pompe, sur vos orteils ou vos genoux (ceci est facultatif et ajoute un peu d'intensité).

                    <br><br> 4- Ramenez vos pieds pour revenir sur une position accroupie, sautez et retournez à l'étape 1. 
                            Répétez 10 à 15 fois ou pendant 30 à 60 secondes.
                </p>
                <img class="image" id="cardio" src="image_acc/burpees.gif">

        </div>
        <div class="pres_cardio">
                    <h1>Mountain</h1>
                    <p> <br>Les Mountain Climbers sont un exercice avancé de haute intensité qui augmentera votre fréquence cardiaque et 
                            ajoutera de l'intensité à vos entraînements. Ce mouvement développera l'endurance des jambes et vous aidera également
                             à travailler l'agilité, ce qui en fait un excellent exercice global.<br>

                            Si vous n'avez jamais essayé ce mouvement, prenez votre temps et détendez-vous avec des répétitions lentes. 
                            Si vous ressentez une gêne ou une douleur, évitez cet exercice. Vous aurez besoin de beaucoup de force de base pour 
                            ce mouvement, ainsi que d'endurance au niveau du haut du corps (épaules et abdominaux principalement)<br>
                            
                        <br><br>1-Commencez en position de pompes sur les mains et les orteils, le dos à plat et les abdominaux contractés.
                        <br><br>2-Amenez votre genou droit vers la poitrine sans poser le pied au sol.
                        <br><br>3-Sautez et changez de pied en l'air en ramenant le pied gauche vers l'intérieur et le pied droit vers l'arrière.
                        <br><br>4-Continuez à alterner les pieds aussi vite que possible pendant 30 à 60 secondes.
                        
                    </p>
            <img class="image" id="cardio" src="image_acc/Mountain.gif" >
        </div>

            <div class="pres_cardio">
                        <h1>Squat Jumps</h1>
                        <p> <br>Les sauts de squat sont un excellent moyen d'ajouter de l'intensité à vos entraînements et d'augmenter 
                            vraiment la fréquence cardiaque.5 Ajoutez-les à la fin de votre entraînement cardio régulier pour un coup de 
                            pouce supplémentaire ou faites-les plusieurs fois pendant votre entraînement chaque fois que vous souhaitez ajouter
                             de l'intensité ou mélanger les choses.<br>

                            Il s'agit d'un exercice avancé à fort impact, alors protégez vos articulations en atterrissant avec des genoux souples. 
                            Si l'impact est trop fort, faites le mouvement sans sauter. Si vous n'avez jamais essayé ce mouvement, prenez votre 
                            temps et faites-le avec de petits sauts. Si vous ressentez une gêne ou une douleur, évitez cet exercice.<br>
                            
                            <br><br>1-Commencez avec les pieds à peu près à la distance des hanches et engagez le tronc.
                            <br><br>2- Accroupissez-vous le plus bas possible, en touchant le sol du bout des doigts si vous le pouvez. Assurez-vous d'envoyer les hanches vers l'arrière pour éviter de mettre trop de pression sur les genoux.
                            <br><br>3-Sautez le plus haut possible en balayant vos bras au-dessus de votre tête.
                            <br><br>4- Atterrissez avec les genoux souples dans votre squat et répétez pendant 30 à 60 secondes.
                        </p>
                        <img class="image" id="cardio" src="image_acc/SquatJumps.jpg" >

            </div>


            <div class="pres_cardio">
                        <h1>Jumping Jacks avec Step</h1>
                        <p> <br>Les sauts avec écart sont formidables, mais ajouter une marche est un excellent moyen d'ajouter de l'intensité et 
                            de pimenter les choses. Ce mouvement est à fort impact, alors protégez vos articulations en atterrissant avec des 
                            genoux souples.<br>


                            Vous voudrez peut-être commencer avec la marche à sa position la plus basse si vous l'essayez pour la première fois. 
                            Si vous ressentez une gêne ou une douleur, évitez cet exercice.<br>
                            
                            <br><br>1-Tenez-vous face à une marche ou une plate-forme et sautez dessus avec les deux pieds.
                            <br><br>2-Sautez vers le sol ou descendez vers le sol si sauter vous semble dangereux ou inconfortable.
                            <br><br>3-Effectuez un jumping jack au sol et, après avoir sauté les pieds ensemble, sautez en arrière sur la marche.
                            <br><br>4- Continuez en alternant un saut sur la marche et un jumping jack pendant 30 à 60 secondes.

                        </p>
                <img class="image" id="cardio" src="image_acc/Jumping_Jacks_to_a_Step.gif">
            </div>
        </div>

    </main>
    
<?php
    echo fact_footer();
?>

</body>
</html>


