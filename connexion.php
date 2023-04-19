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
<?php
    require_once("header_footer.php");
    echo fact_header();
?>

        <main>
            <div class="container1">
                <div class="login-container">
                    <input id="item-1" type="radio" name="item" class="sign-in" checked><label for="item-1" class="item">Se Connecter</label>
                    <input id="item-2" type="radio" name="item" class="sign-up"><label for="item-2" class="item">S'Inscrire</label>
                    <div class="form">
                        <div class="sign-in-htm">

                            <div class="group">
                                <input placeholder="Nom" type="text" class="input">
                                <input placeholder="Mot de passe" type="password" class="input" data-type="password">
                                <input type="submit" class="button" value="Se Connecter">
                            </div>

                            <div class="hr"></div>
                            <div class="footer">
                                <a href="#">Mot de passe oublié ?</a>
                            </div>
                
                        </div>
                        
                        <div class="sign-up-htm">
                            <div class="group">
                                <input placeholder="Nom" type="text" class="input">
                                <input placeholder="Adresse mail "  type="text" class="input">
                                <input placeholder="Mot de passe" type="password" class="input" data-type="password">
                                <input placeholder="Répéter le mot de passe" type="password" class="input" data-type="password">
                                <input type="submit" class="button" value="S'inscrire">
                            </div>
                            <div class="hr"></div><!--on fait une délimitation entre les cases à remplir et l'option "Vous avez déjà un compte?"-->
                            <div class="footer">
                                <label for="item-1">Avez vous déjà un compte??</label>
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