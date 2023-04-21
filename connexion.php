<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="animation.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="connexion.css">


    <script src="https://kit.fontawesome.com/60f13ba714.js" crossorigin="anonymous"></script>
</head>

<body>
    <header>
        <a href="index.php" class="img-accueil">
            <img src="image_acc/accueil.png" alt="accueil" >
        </a>

        <a class="pages page1" href="entrainement.php">
            Entrainement
        </a>

        <a class="pages page2" href="recette.php">
            Nutrition
        </a>


        <div class="share-button">

            <span><i class="fas fa-share-alt"></i> Share!</span>
        
            <a href="#"><img src="image_acc/facebook.png" alt="facebook" width="20" height="20"></a>
            
            <a href="#"><img src="image_acc/twitter.png" alt="twitter" width="20" height="20"></a>

            <a href="#"><img src="image_acc/instagram.png" alt="instagram" width="20" height="20"></a>
    
            <a href="#"><img src="image_acc/linkedin.png" alt="linkedin" width="20" height="20"></a>
    
        </div>

    </header>

    
        <main>
        <?php
        if(!(isset($_SESSION['Mail'])) && $_SESSION['Authentifié']=true){ ?>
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
                                <a href="#">Mot de passe oublié ?</a>
                            </div>
                
                        </div>
                        <div class="sign-up-htm">
                            <div class="group">
                            <form name="inscription" action="inscription.php" method="POST">
                                <input name="nom" required pattern="[a-zA-Zéèêàùûï]+"placeholder="Nom" type="text" class="input">
                                <input name="email" required pattern="[a-zA-Z0-9.]+@[a-z0-9A-Z.]+" placeholder="Adresse mail " type="text" class="input">
                                <input name="mdp" required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" placeholder="Mot de passe" type="password" class="input" data-type="password">
                                <input name="mdp2" required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" placeholder="Répéter le mot de passe" type="password"  class="input" data-type="password">
                                <input type="Submit" name="S'inscrire" class="button" value="S'inscrire">
                            </form>
                            <CENTER><p> Veillez à entrer un mot de passe robuste : majuscule, minuscule, chiffre ! </p></CENTER>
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
        <div class="group">
            <form name="deconnexion" action="inscription.php" method="POST">
                <input type="Submit" name="Déconnexion" class="button" value="Déconnexion">;
            </form>
        </div>
        <?php 
        } ?>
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
                        <p>Un site web créé par un groupe d'étudiants. Afin de donner des informations, des exercices ou des idées de repas dans tous les domaines de cardio, muscule ou bien-être.</p>                    </div>
                    <div class="social">
                        <a href="#"><img src="image_acc/facebook.png" alt="facebook"></a>
                        <a href="#"><img src="image_acc/twitter.png" alt="twitter"></a>
                        <a href="#"><img src="image_acc/instagram.png" alt="instagram"></a>
                        <a href="#"><img src="image_acc/linkedin.png" alt="linkedin"></a>
                    </div>
                
        </footer>
    
    </body>
    
</html>