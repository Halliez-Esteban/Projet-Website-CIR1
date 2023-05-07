<?php

function connexion_data_base($categorie, $table, $id_utilisateur){
	try{
		$servername ='localhost'; 
		$username ='root'; 
		$password ='root'; 
		$database ='projet_sem2';
		
		$conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
		$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
		
		if($id_utilisateur == 0){
       		$reqPrep= "SELECT * FROM $table WHERE Categorie= $categorie";//La requere SQL: SELECT
		}
		else{
			$reqPrep= "SELECT * FROM $table WHERE Categorie= $categorie AND Id_utilisateur = $id_utilisateur";//La requere SQL: SELECT
		}


        $req = $conn->prepare($reqPrep);//Préparer la requete
        $req->execute();//Executer la requete
    
        $resultat = $req->fetchALL(PDO::FETCH_ASSOC);//récupération du résultat 


	}       
	catch(Exception $e){
		die("Erreur : " . $e->getMessage());
    }
	return $resultat;
}


function affichage_recette($resultat){
        foreach($resultat as $index){
			
            echo "<section id=\"recette_complete\">"; //<!--on définit où commence la recette qui est une section de la page-->
			    echo "<div id=\"pres_recette\">"; //<!--un div qui contient la presentation de la recette-->
				    echo "<h2 class=\"titre_recette\">$index[Nom]</h2>"; //<!--titre de la recette-->

                    if(isset($index["prise_de_masse"]) && $index["prise_de_masse"] != 0){
				        echo "<i id=\"symbol_muscu\" class=\"fa-sharp fa-solid fa-dumbbell fa-2x \"></i>"; //<!--icon symbolisant que la recette permet de faire de la prise de masse-->
                    }
			    echo "</div>";
			    echo "<img src=\"$index[Image]\" alt=\"image $index[Nom]\" class=\"image_recette\">"; // <!--image du plat que permet de faire la recette-->
		
	    	    echo "<div id=\"carac_recette\">"; //<!--on définit les caractéristiques de la recette-->
		        	echo "<ul class=\"param_recette\">
			        	<li> Temps de préparation : $index[temps_de_preparation]min</li>";
			    	if($index['difficulte'] == 3)echo "<li> Difficulté : Difficile</li>";
					elseif($index['difficulte'] == 2)echo "<li> Difficulté : Moyen</li>";
					else echo "<li> Difficulté : Facile</li>";
                	echo"    <li> Portion(s) : $index[Portion] personne(s)</li>
		    	    </ul>"; // <!--on crée une liste de ses paramètres, le temps à la mettre, sa difficulté et pour combien de portions-->
                    if(isset($index["KCAL"]) && isset($index["Protéines"]) && isset($index["Matiere_Grasse"]) ){
		    	        echo "<table id=\"val_nutri\"><!--on crée un tableau contenant les valeurs nutritives de la recette-->
			        	    <caption class=\"titre_val_nutr\"> Valeur Nutritive : </caption><!--le titre du tableau-->
			        	    <tr><!--les titres des colonnes du tableau : les types de valeurs nutritionnelles recherchées-->
			        	    	<th>KCAL </th>
			        	    	<th>Protéines </th>
			    	        	<th>Matières Grasses </th>
			    	        </tr>
			    	        <tr><!--les contenus des types de valeur nutritives-->
			    	        	<td>$index[KCAL] </td>
			    	        	<td>$index[Protéines]g</td>
			    	        	<td>$index[Protéines]g </td>
			    	        </tr>
		    	        </table>";}
	    	    echo "</div>";

	    
		        echo "<aside id=\"ingredient\"><!--les ingrédients qui seront sur le coté dans la version pc-->
			    	<h4> Ingredients </h4> <!--le nom de la catégorie-->
	    	    	<div id=\"nb_personne\"> $index[Portion] Personne(s) </div><!--le nombre de portions pour lesquels on utilise ses ingrédients-->
                    
	    	    	<div id=\"liste_ingredient\">";
					
					$ingredient = preg_split("/\r\n|\n|\r/", $index['Ingredient']); //on va à la ligne à la fin de chaque étape
					foreach($ingredient as $etape){
						echo $etape."<br>";
					}
					echo "</div></aside>";
	
	
		        echo "<section id=\"preparation\"><!--la section preparation, section de la page -->
			        <h3> Preparation </h3><!--le titre de la section-->
		
			    	<div id=\"liste_etape\">";
					$preparation = preg_split("/\r\n|\n|\r/", $index['Preparation']); //on va à la ligne à la fin de chaque étape
					foreach($preparation as $etape){
						echo $etape."<br>";
					}
					
					echo "</div>
	
			    </section>";
                
		    echo "</section>";
        }
}
?>



