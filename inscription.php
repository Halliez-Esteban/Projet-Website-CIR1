 <!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrainements</title>
    <link rel="stylesheet" href="animation.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="entrainement.css">


    <script src="https://kit.fontawesome.com/60f13ba714.js" crossorigin="anonymous"></script>
</head>
<body>
    
<?php
    require_once("header_footer.php");
    echo fact_header();
?>

    <main>
 
 <?php
    session_start();
    if(isset($_POST["S'inscrire"])){
        try{
            require("database.php");
            $email=$_POST["email"];
            $requeteSQL = "SELECT * FROM compte WHERE Mail = '$email'" ;
            $requete=$conn->prepare($requeteSQL);
            $requete->execute();
            $rows=$requete->rowCount();
            if($rows != 0)
            {
                echo "<CENTER><h2>Un compte existe déjà, veuillez vous connecter.</h2></CENTER>";
                echo "<CENTER><img src=\"image_acc/Deja_existant.jpg\" alt=\"Compte déjà \" width=50% height=100% /></CENTER>";
                header('Refresh: 3 ; connexion.php?email=Compte déjà existant');
            }
            else
            {
                if($_POST['mdp']==$_POST['mdp2']){
                    $nom=$_POST['nom'];
                    $email=$_POST['email'];
                    $MotDePasse=$_POST['mdp'];
                    $req=$conn->prepare("INSERT INTO compte(Id,Nom,Mail,MDP) VALUES (?,?,?,?)");
                    $req->execute(array(NULL,$nom,$email,$MotDePasse));
                    
                    header("Location:connexion.php?Inscription Réussie");
                                }
                    else{
                        echo "<CENTER><h2> Mots de passe différents . </h2></CENTER>";
                        echo "<CENTER><img src=\"image_acc/Mdp_diffs.jpg\" alt=\"Mots de Passe Différents\" width=50% height=70% /></CENTER>";
                        header('Refresh: 3;connexion.php?mdp=Mots de passe différents');
                    }   
            }
        }
                      
        catch(Exception $e){
            die("Erreur : " . $e->getMessage());
        }
    }
    if(isset($_POST["Connecter"])){
        try{
            require("database.php");
            $email=$_POST["Mail"];
            $requeteSQL = "SELECT * FROM compte WHERE Mail = '$email'" ;
            $requete=$conn->prepare($requeteSQL);
            $requete->execute();
            $rows=$requete->rowCount();
            if($rows = 0){
                echo "<CENTER><h2> Vous n'êtes pas inscrit, veuillez créer un compte</h2></CENTER>";
                echo "<CENTER><img src=\"image_acc/Non_inscrit.jpg\" alt=\"Non Inscrit\" width=50% height=100% /></CENTER>";
                header('Refresh: 3 ; connexion.php?Non Inscrit');
            }
            else{
                $Mdp=$_POST["Mdp"];
                $requeteSQL2 = "SELECT * FROM compte WHERE (MDP='$Mdp' AND Mail='$Mail')" ;
                $requete2=$conn->prepare($requeteSQL2);
                $requete2->execute();
                $rows2=$requete2->rowCount();
                if($rows2=1){
                    $_SESSION['Authentifié']=true;
                    $_SESSION['Mail']=$email;
                    header("Location:index.php");
                }
                else{
                    echo "<CENTER><h2> Adresse Mail ou Mot De Passe Incorrect </h2></CENTER>";
                    echo "<CENTER><img src=\"image_acc/Mauvais_identifiants.jpg\" alt=\"Mauvais Identifiants\" width=50% height=100% /></CENTER>";
                    header('Refresh: 3 ; connexion.php?Mauvais Identifiants');
                }
            }
        }
        catch(Exception $e){
            die("Erreur : " . $e->getMessage());
        }
    }
    if(isset($_POST["Déconnexion"])){
        header("Location:logout.php");
    }
?>

</main>

<?php
    echo fact_footer();
?>
</body>

</html>