<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
    <link rel="stylesheet" href="animation.css">
    <link rel="stylesheet" href="style.css">

    <script src="https://kit.fontawesome.com/60f13ba714.js" crossorigin="anonymous"></script>
</head>
<body>
    <header id="top">
        <a href="index.php" class="img-accueil">
            <img src="image_acc/accueil.png" alt="accueil" />
        </a>

        <a class="pages page1" href="entrainement.php">
            Entrainement
        </a>

        <a class="pages page2" href="recette.php">
            Nutrition
        </a>

        <div class="share-button">

            <span><i class="fas fa-share-alt"></i> Share!</span>
        
            <a href="#"><img src="image_acc/facebook.png" alt="fa-facebook-f" width="20" height="20"></a>
            
            <a href="#"><img src="image_acc/twitter.png" alt="fa-twitter" width="20" height="20"></a>

            <a href="#"><img src="image_acc/instagram.png" alt="fa-instagram" width="20" height="20"></a>
    
            <a href="#"><img src="image_acc/linkedin.png" alt="fa-linkedin-in" width="20" height="20"></a>
    
        </div>
        <a id="connexion" href="connexion.php">
            <i class="fa-solid fa-user"></i>
        </a>
    </header>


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


    <footer>
        <div class="container">
                <div class="member">
                    <h3>Member</h3>
                    <p>
                       <a href="#">COPPIN Léa</a><br>
                       <a href="#">BARTKOWIAK Louis</a><br>
                       <a href="#">CADILHAC Alexandre</a><br>
                       <a href="#">HALILA Nada</a><br>

                    </p>
                 </div>
                 <div class="about">
                    <h3>Extra</h3>
                    <p>
                       Remerciements : <a href="#">Aude RUISI </a> Pour ses photos gastronomiques<br>
                       
                    </p>
                </div>
        </div>
                <div class="text">
                    <h3>Description</h3>
                    <p>Un site web créé par un groupe d'étudiants. Afin de donner des informations, des exercices ou des idées de repas dans tous les domaines de cardio, muscule ou bien-être.</p>
                </div>
                <div class="social">
                    <a href="#"><img src="image_acc/facebook.png"></a>
                    <a href="#"><img src="image_acc/twitter.png"></i></a>
                    <a href="#"><img src="image_acc/instagram.png"></i></a>
                    <a href="#"><img src="image_acc/linkedin.png"></i></a>
                </div>
            
    </footer>

</body>

</html>