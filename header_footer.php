<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cardio</title>
    <link rel="stylesheet" href="animation.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="connexion.css">


    <script src="https://kit.fontawesome.com/60f13ba714.js" crossorigin="anonymous"></script>
</head>
<?php
function fact_header(){
    ?>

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
        <?php
            if(isset($_SESSION["authentifie"])){
                ?>
                <div id="connexion" class="connecte" href="connexion.php">
                    <i class="fa-solid fa-user"></i>
                </div>
                <div class="profl group">
                    <a href="profil.php">Profil</a>
                    <div class="group">
                        <form name="deconnexion" action="inscription.php" method="POST">
                        <input type="Submit" name="Déconnexion" class="button" value="Déconnexion">;
                        </form>
                    </div>
                </div>

                <?php
            }
            else{
                ?>
                <a id="connexion" href="connexion.php">
                <i class="fa-solid fa-user"></i>
                </a>
                <?php
            }
        ?>

    </header>

    <?php
    return;
}

function fact_footer(){
?>
    <footer>
        <div class="container">
                <div class="member">
                    <h3>Member</h3>
                    <p>
                       <a href="#">COPPIN Léa</a><br>
                       <a href="#">BARTKOWIAK Louis</a><br>
                       <a href="#">CADILHAC Alexandre</a><br>
                       <a href="#">HALILA Nada</a><br>
                       <a href="#">HALLIEZ Esteban</a><br>

                    </p>
                 </div>
                 <div class="about">
                    <h3>Extra</h3>
                    <p>
                       Remerciements : <a href="#">Aude RUISI </a> Pour ses photos gastronomiques<br>
                       
                    </p>
                </div>
        </div>
                <div class="social">
                    <a href="#"><img src="image_acc/facebook.png"></a>
                    <a href="#"><img src="image_acc/twitter.png"></i></a>
                    <a href="#"><img src="image_acc/instagram.png"></i></a>
                    <a href="#"><img src="image_acc/linkedin.png"></i></a>
                </div>
            
    </footer>
<?php
    return;
}
?>
