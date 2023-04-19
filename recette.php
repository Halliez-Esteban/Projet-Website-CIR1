<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nutrition</title>
    <link rel="stylesheet" href="animation.css">
    <link rel="stylesheet" href="style.css">
	<link rel="stylesheet" href="recette.css">


    <script src="https://kit.fontawesome.com/60f13ba714.js" crossorigin="anonymous"></script>
</head>
<body>
    <header>
        <a href="index.php" class="img-accueil">
            <img src="image_acc/accueil.png" alt="accueil" />
        </a>

        <a class="pages page1" href="entrainement.php">
            Entrainement
        </a>
		<?php
		//si l'utulisateur est connecter 
		//on affiche le bouton 
		?>
		<a class="pages page2" href="ajou_recette.php">
		Ajouter une recette
        </a>

		<?php
		//}
		?>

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

	
	<nav>
		<a href="#entree" class="nav_entre"> Entrées </a> <!--on définit la navigation-->
		<a href="#plats" class="nav_plat"> Plats </a>
		<a href="#dessert" class="nav_dessert"> Desserts </a>
		<a href="#collation" class="nav_collation"> Collations </a>
	</nav>
	
	<main>

		<a id="scrollUp" href="#top">
			<i class="fa-solid fa-arrow-up"></i>
		</a>	
<!-----------------------------------ENTREE---------------------------------------->

    <div id="entree"><!--on definit la catégorie de repas-->

		<div class="categorie_repas"><h1>Entrée</h1></div> <!--on affiche la catégorie de repas-->

		<section id="recette_complete"> <!--on définit où commence la recette qui est une section de la page-->
			
			<div id="pres_recette"> <!--un div qui contient la presentation de la recette-->
	    		<h2 class="titre_recette">Pancakes myrtilles cuits au four</h2> <!--titre de la recette-->
			</div>

			<img src="image_acc/nutri_pancakes_myrtilles.png" alt="image pancakes myrtilles" class="image_recette"><!--image du plat que permet de faire la recette-->

			<div id="carac_recette"> <!--on définit les caractéristiques de la recette-->

		  	  <ul class="param_recette"> <!--on crée une liste de ses paramètres, le temps à la mettre, sa difficulté et pour combien de portions-->
			    	<li> Temps de préparation : 30min</li>
			    	<li> Difficulté : Facile</li>
                	<li> Portion(s) : 4 personnes</li>
		   		</ul>
				

		    	<table id="val_nutri"> <!--on crée un tableau contenant les valeurs nutritives de la recette-->
			    	<caption class="titre_val_nutr"> Valeur Nutritive : </caption> <!--le titre du tableau-->
			    	
					<tr> <!--les titres des colonnes du tableau : les types de valeurs nutritionnelles recherchées-->
			    		<th>KCAL </th>
			    		<th>Protéines </th>
			    		<th>Matières Grasses </th>
			    	</tr>

			    	<tr> <!--les contenus des types de valeur nutritives-->
			    		<td>416</td>
			    		<td>21g</td>
			    		<td>16g</td>
			    	</tr>
		    	</table>
	    	</div>

	    	 
		   	<aside id="ingredient"> <!--les ingrédients qui seront sur le coté dans la version pc-->
		    	<h4> Ingredients </h4>	<!--le titre de la catégorie-->
		    	<div id="nb_personne"> 4 Personnes </div> <!--le nombre de portions pour lesquels on utilise ses ingrédients-->
		
		    	<ul> <!--la liste non ordonnées des différents éléments-->
			    	<li>120g de  </li>
					<li>90g de farine </li>
		    		<li>35g de  </li>
		    		<li>2,5 c.à.c. de levure chimique  </li>
			    	<li>0,25 c.à.c. de bicarbonate de soude</li>
	    			<li>0,25 c.à.c. de sel fin </li>
					<li>120g de yaourt à la grecque 0%</li>
					<li>2 c.à.s de </li>
					<li>2 oeufs</li>
					<li>150 de myrtilles surgelées</li>
					<li>30g d'amandes effilées</li>
				</ul>
		
		    </aside>
	
	
		    <section id="preparation"> <!--la section preparation, section de la page -->
		    	<h3> Preparation </h3> <!--titre de la section-->
	
		    	<ol> <!--liste ordonnées des étapes à réaliser-->
			    	<li> Mélanger la purée de citrouille, la glace, l’eau, la whey, le café instantané, les épices et le sel</li>
			    	<li>Mixer jusqu'à obtenir une consistence lisse et crémeuse </li>
					<li>Verser dans un verre, vous pouvez le garnir de chantilly </li>
		    		<li> Dégustez </li>
		    	</ol>
	
	    	</section> <!--id=preparation-->
		</section> <!--class=recette complete-->


		<section id="recette_complete"><!--on définit où commence la recette qui est une section de la page-->
			<div id="pres_recette"><!--un div qui contient la presentation de la recette-->
				<h2 class="titre_recette"> Porridge Chocolat-Cacahuète-Banane</h2> <!--titre de la recette-->
				
				<i id="symbol_muscu" class="fa-sharp fa-solid fa-dumbbell fa-2x "></i><!--icon symbolisant que la recette permet de faire de la prise de masse-->
			
			</div>
			<img src="image_acc/nutri_porridge_chocolat_banane.png" alt="image poridge Chocolat-Cacahuète-Banane" class="image_recette"> <!--image du plat que permet de faire la recette-->
		
	    	<div id="carac_recette"><!--on définit les caractéristiques de la recette-->
		    	<ul class="param_recette"> <!--on crée une liste de ses paramètres, le temps à la mettre, sa difficulté et pour combien de portions-->
			    	<li> Temps de préparation : 15min</li>
			    	<li> Difficulté : Facile</li>
                	<li> Portion(s) : 1 personne</li>
		    	</ul>
	
		    	<table id="val_nutri"><!--on crée un tableau contenant les valeurs nutritives de la recette-->
			    	<caption class="titre_val_nutr"> Valeur Nutritive : </caption><!--le titre du tableau-->
			    	<tr><!--les titres des colonnes du tableau : les types de valeurs nutritionnelles recherchées-->
			    		<th>KCAL </th>
			    		<th>Protéines </th>
			    		<th>Matières Grasses </th>
			    	</tr>
			    	<tr><!--les contenus des types de valeur nutritives-->
			    		<td>174</td>
			    		<td>3g</td>
			    		<td>3g </td>
			    	</tr>
		    	</table>
	    	</div>

	    
		    <aside id="ingredient"><!--les ingrédients qui seront sur le coté dans la version pc-->
				<h4> Ingredients </h4> <!--le nom de la catégorie-->
	    		<div id="nb_personne"> 1 Personne </div><!--le nombre de portions pour lesquels on utilise ses ingrédients-->
		
	    		<ul><!--la liste non ordonnées des différents éléments-->	    		
					<li> Pour le Porridge<ul> <!--la sous liste d'un élément particulier-->
						<li>40g de flocons </li>
						<li>20g d'Avoine instantané </li>
						<li>100ml de Boisson à base d'avoine</li>
						<li>150ml d'eau</li>
						<li>1 c.à.s. de protéine Whey</li>
						<li>1 c.à.c. de beurre de cacahuète</li>
						<li>50g de chocolat en poudre</li>
						<li>0,5 c.à.c. de vanille</li>
						<li>une pincée de sel</li>
					</ul></li><!--la sous liste d'un élément particulier-->
						<li>Pour les bananes<ul>
						<li>0.5 c.à.c. d'Huile de coco</li>
						<li>0.5 c.à.c. de sirop d'agave</li>
					</ul></li>
	    		</ul>
		
	    	</aside>
	
	
		    <section id="preparation"><!--la section preparation, section de la page -->
			    <h3> Preparation </h3><!--le titre de la section-->
		
				<ol><!--liste ordonnées des étapes à réaliser-->
			    	<li>Mettre les flocons d'Avoine, l'Avoine instantanée, La protéine, le chocolat, le beurre de cacahuète, la boisson à l'avoine, l'eau et la vanille dans une casserole</li>
		    		<li>Porter le tout à ébullition en remuant régulièrement</li>
		    		<li>Laisser mijoter le porridge jusqu'à obtenir la consistance souhaitée (environ 5-6 minutes)</li>
			    	<li>Pendant ce temps, faire chauffer l'huile de coco dans une poêle</li>
					<li>Peler la banane, la couper en deux et l'ajouter à l'huile de coco dans la poêle avec le sirop d'agave</li>
					<li>Faire caraméliser les moitiés de banane pendant 3-4 minutes dans la poêle à feu moyen</li>
					<li>Dresser le porridge chocolat-cacahuète dans un joli bol</li>
					<li>Disposer les morceaux de banane caramélisés sur le porridge et garnir à volonté avec la pâte à tartiner au chocolat et aux cacahuètes</li>
				</ol>
	
			</section>
		</section>

    </div> <!--class=entree-->
	
<!-----------------------------------PLATS---------------------------------------->


    <div id="plats"> <!--on definit la catégorie de repas-->

		<div class="categorie_repas"><h1>Plats</h1></div> <!--on affiche la catégorie de repas-->
		
		<section id="recette_complete"> <!--on définit où commence la recette qui est une section de la page-->

			<div id="pres_recette"> <!--un div qui contient la presentation de la recette-->
				<h2 class="titre_recette"> Pâtes au poulet avec pesto d'avocat </h2> <!--titre de la recette-->
			</div>
		
			<img src="image_acc/nutri_pates_pesto_poulet.png" alt="image pates pesto poulet" class="image_recette"> <!--image du plat que permet de faire la recette-->
		
	    	<div id="carac_recette"><!--on définit les caractéristiques de la recette-->

		   		<ul class="param_recette"> <!--on crée une liste de ses paramètres, le temps à la mettre, sa difficulté et pour combien de portions-->
			    	<li> Temps de préparation : 30min</li>
			    	<li> Difficulté : Facile</li>
                	<li> Portion(s) : 2 personnes</li>
		    	</ul>
	
		    	<table id="val_nutri"><!--on crée un tableau contenant les valeurs nutritives de la recette-->
			    	<caption class="titre_val_nutr"> Valeur Nutritive : </caption> <!--le titre du tableau-->
			    	<tr> <!--les titres des colonnes du tableau : les types de valeurs nutritionnelles recherchées-->
			    		<th>KCAL </th>
			    		<th>Protéines </th>
			    		<th>Matières Grasses </th>
			    	</tr>
			    	<tr> <!--les contenus des types de valeur nutritives-->
			    		<td>501 </td>
			    		<td>49g </td>
			    		<td>30g </td>
			    	</tr>
		    	</table>
	    	</div>


		    <aside id="ingredient"><!--les ingrédients qui seront sur le coté dans la version pc-->
				<h4> Ingredients </h4><!--le titre de la catégorie-->
	    		<div id="nb_personne"> 2 Personnes </div><!--le nombre de portions pour lesquels on utilise ses ingrédients-->

		    	<ul><!--la liste non ordonnées des différents éléments-->
					<li> Pour le pesto<ul> <!--la sous liste d'un élément particulier-->
						<li>un demi avocat moyen </li>
						<li>30g de feuilles de basilic </li>
						<li>15g de parmesan </li>
						<li>le jus d'un demi citron </li>
						<li>1 c.à.s de coeurs de chanvre décortiqués </li>
						<li>1 gousse d'ail hachée </li>
						<li>une pincée de sel</li>
						<li>12g de protéines Whey</li>
					</ul></li><!--la sous liste d'un élément particulier-->
						<li>Pour les Pates<ul>
						<li>150g de penne de pois chiche (ou pâtes riches en protéines)</li>
						<li>200g de brocoli coupé en petits fleurons</li>
						<li>1 blanc de poulet, coupé en morceaux</li>
						<li>1 courgette moyenne râpée</li>
						<li>1 c.à.s. d'huile d'olie</li>
					</ul></li>
				</ul>
		
		    	</aside>
	
	
		    	<div id="preparation"> <!--la section preparation, section de la page -->
			    	<h3> Preparation </h3> <!--le titre de la section-->
		
			    	<ol> <!--liste ordonnées des étapes à réaliser-->
				    	<li>Mélangez tous les ingrédients de la sauce jusqu'à avoir une consistence lisse</li>
			    		<li>Porter une casserole d'eau salée à ébullition</li>
			    		<li>Ajouter les pates et les faire cuire selon les instructions sur le paquet </li>
			    		<li>6 minutes avant le la fin de la cuissant, ajouter le brocoli</li>
						<li>Une fois les deux cuits égoutter les et remettez les dans la casserole</li>
						<li>Pendant ce temps, chauffer l'huile d'olive dans une grande poêle et ajoutez y les morceaux de poulet</li>
						<li>Retournez le poulet de temps en temps jusqu'à ce qu'ils soient dorés partout et cuits</li>
						<li>Ajouter ensuite la courgette râpée et remuer jusqu'à ce qu'elle soit ramollie, environ 2min</li>
						<li>Incorporer le pesto dans les pâtes avec le poulet et la courgette</li>
						<li>Répartir entre deux assiettes et servir</li>
			    	</ol>
	
				</div> <!--id=preparation-->
		</section> <!--class="recette complete"-->
		
		<section id="recette_complete"><!--on définit où commence la recette qui est une section de la page-->
			<div id="pres_recette"><!--un div qui contient la presentation de la recette-->
				<h2 class="titre_recette">Dumplings carotte gingembre maison</h2> <!--titre de la recette-->
				
				<i id="symbol_muscu" class="fa-sharp fa-solid fa-dumbbell fa-2x "></i><!--icon symbolisant que la recette permet de faire de la prise de masse-->
			
			</div>
			<img src="image_acc/nutri_dumpling_carotte.png" alt="image poridge Chocolat-Cacahuète-Banane" class="image_recette"> <!--image du plat que permet de faire la recette-->
		
	    	<div id="carac_recette"><!--on définit les caractéristiques de la recette-->
		    	<ul class="param_recette"> <!--on crée une liste de ses paramètres, le temps à la mettre, sa difficulté et pour combien de portions-->
			    	<li> Temps de préparation : 90min</li>
			    	<li> Difficulté : Moyenne</li>
                	<li> Portion(s) : 3 personnes</li>
		    	</ul>
	
		    	<table id="val_nutri"><!--on crée un tableau contenant les valeurs nutritives de la recette-->
			    	<caption class="titre_val_nutr"> Valeur Nutritive : </caption><!--le titre du tableau-->
			    	<tr><!--les titres des colonnes du tableau : les types de valeurs nutritionnelles recherchées-->
			    		<th>KCAL </th>
			    		<th>Protéines </th>
			    		<th>Matières Grasses </th>
			    	</tr>
			    	<tr><!--les contenus des types de valeur nutritives-->
			    		<td>474</td>
			    		<td>25g</td>
			    		<td>13g </td>
			    	</tr>
		    	</table>
	    	</div>

	    
		    <aside id="ingredient"><!--les ingrédients qui seront sur le coté dans la version pc-->
				<h4> Ingredients </h4> <!--le nom de la catégorie-->
	    		<div id="nb_personne"> 3 Personnes </div><!--le nombre de portions pour lesquels on utilise ses ingrédients-->
		
	    		<ul><!--la liste non ordonnées des différents éléments-->	    		
					<li> Pour la pâte<ul> <!--la sous liste d'un élément particulier-->
						<li>200g de farine d'épeautre</li>
						<li>100ml d'eau bouillante</li>
						<li>Un pincée de sel</li>
						<li>Une pincée de curcuma</li>
					</ul></li><!--la sous liste d'un élément particulier-->
						<li>Pour la farce<ul>
						<li>Un demi oignon</li>
						<li>3cm de gingembre</li>
						<li>100g de chou chinois</li>
						<li>250g de tofu nature</li>
						<li>450g de carotte</li>
						<li>3 échalotes</li>
						<li>1 gousses d'ail</li>
						<li>1 c.à.s. de protéine végétale</li>
						<li>1 c.à.c. d'huile de coco</li>
						<li>1 c.à.c. d'huile de sésame</li>
						<li>2 c.à.s. de vinaigre de riz</li>
						<li>2 c.à.s. de sauce soja</li>
						<li>1 c.à.c. de sirop d'agave</li>
						<li>Une pincée de poivre</li>
						<li>Une pincée de sel</li>
					</ul></li>
	    		</ul>
		
	    	</aside>
	
	
		    <section id="preparation"><!--la section preparation, section de la page -->
			    <h3> Preparation </h3><!--le titre de la section-->
		
				<ol><!--liste ordonnées des étapes à réaliser-->
			    	<li>Préparer d'abord la farce : couper les oignons, les échalotes et les carottes en petits dés, râper finement le gingembre, hacher finement le chou chinois et l'ail, et émietter le tofu nature</li>
					<li>Chauffer l'huile de coco dans une poêle</li>
					<li>Ajouter ensuite les carottes et les miettes de tofu et faire revenir pendant 3 à 4 minutes supplémentaires</li>
					<li>Ajouter enfin le chou chinois et laisser mijoter encore 2-3 minutes</li>
					<li>Ajouter la Protéine végétale, le vinaigre de riz, le sirop d'agave, la sauce soja et l'huile de sésame</li>
					<li>Assaisonner la farce avec du sel et du poivre</li>
					<li>Verser la farce dans un saladier et laisser reposer au réfrigérateur</li>
					<li>Préparer la pâte à dumplings : mettre la farine d'épeautre avec le sel dans le bol d'un robot ménager</li>
					<li>Allumer le robot ménager et ajouter lentement (en remuant constamment) l'eau bouillante à la farine</li>
					<li>Pétrir la pâte pendant 4 à 5 minutes</li>
					<li>Pour obtenir une pâte orange, on peut ajouter une pincée de curcuma à la pâte</li>
					<li>Rouler la pâte en rouleaux de 1 à 2 cm d'épaisseur, les placer sur une planche en bois et recouvrir d'un torchon humide</li>
					<li>Laisser reposer les rouleaux de pâte pendant environ 30 minutes</li>
					<li>Ensuite, étaler la pâte sur une épaisseur d'environ 1-2 mm et découper des cercles (environ 10) à l'aide d'un verre</li>
					<li>Sortir la farce du réfrigérateur, la prendre dans les mains et la presser pour que l'excédent de liquide puisse s'échapper</li>
					<li>Prendre ensuite un cercle de pâte, le placer dans la main ouverte et déposer une cuillère à café bombée de farce au centre. Le côté inférieur peut maintenant être rabattu sur la moitié supérieure</li>
					<li>Pour obtenir le motif typique des dumplings, la pâte doit être fermée sur un côté. Pour cela, former de petits plis et les presser légèrement</li>
					<li>Répéter cette opération jusqu'à ce que toute la pâte soit fermée</li>
					<li>Répéter l'opération jusqu'à ce qu'il ne reste plus de pâte</li>
					<li>Chauffer l'eau et l'huile de coco dans une poêle, puis y déposer les dumplings et couvrir</li>
					<li>Laisser mijoter les dumplings pendant 1 à 2 minutes</li>
					<li> Retirer ensuite le couvercle et poursuivre la cuisson jusqu'à ce que toute l'eau de cuisson se soit évaporée</li>
					<li>Faire revenir les dumplings dans l'huile de coco restante jusqu'à ce qu'ils soient croustillants</li>
				</ol>
	
			</section>
		</section>

		<section id="recette_complete"><!--on définit où commence la recette qui est une section de la page-->
			<div id="pres_recette"> <!--un div qui contient la presentation de la recette-->
				<h2 class="titre_recette">Nouilles au sésame et crevettes</h2>  <!--titre de la recette-->
			</div>
		
			<img src="image_acc/nutri_nouilles_sesame_crevettes.png" alt="image nouilles sesame crevettes" class="image_recette"> <!--image du plat que permet de faire la recette-->
		
			<div id="carac_recette"><!--on définit les caractéristiques de la recette-->
		    	<ul class="param_recette"> <!--on crée une liste de ses paramètres, le temps à la mettre, sa difficulté et pour combien de portions-->
			    	<li> Temps de préparation : 15min</li>
			    	<li> Difficulté : Facile</li>
                	<li> Portion(s) : 2 personnes</li>
		    	</ul>
	
		    	<table id="val_nutri"> <!--on crée un tableau contenant les valeurs nutritives de la recette-->
			    	<caption class="titre_val_nutr"> Valeur Nutritive : </caption><!--le titre du tableau-->
			    	<tr><!--les titres des colonnes du tableau : les types de valeurs nutritionnelles recherchées-->
			    		<th>KCAL</th>
			    		<th>Protéines</th>
			    		<th>Matières Grasses</th>
			    	</tr>
			    	<tr><!--les contenus des types de valeur nutritives-->
			    		<td>663</td>
			    		<td>47g</td>
			    		<td>22g</td>
			    	</tr>
		    	</table>
	    	</div>
		
			 
		    <aside id="ingredient"> <!--les ingrédients qui seront sur le coté dans la version pc-->
				<h4> Ingredients </h4> <!--le titre de la catégorie-->
	    		<div id="nb_personne"> 2 Personnes </div><!--le nombre de portions pour lesquels on utilise ses ingrédients-->
	
					<ul><li>pour La vinaigrette<ul><!--la liste non ordonnées des différents éléments-->
						<li>60g de Beurre de cacahuète</li><!--la sous liste d'un élément particulier-->
						<li>le jus d'un citron vert</li>
						<li>1 c.à.s. de sauce soja</li>
						<li>1 gousse d'ail émincé</li>
						<li>1 c.à.c. de gingembre râpé</li>
						<li>1 c.à.c. d'huile de sésame</li>
						<li>2 c.à.s. d'eau</li>
						<li>2 c.à.c.de sauce piquante</li>
					</ul></li><!--la sous liste d'un élément particulier-->
						<li>Pour la salade<ul>
						<li>150g de nouilles soba</li>
						<li>200g de crevettes surgelées et décortiquées</li>
						<li>2 carottes, râpées ou en épluchures</li>
						<li>un quart de chou rouge, émincée très finement</li>
						<li>un demi concombre en julienne</li>
						<li>2 oignons de printemps, tranchés finement</li>
						<li>1 c.à.s. graines de sésame</li>
					</ul></li>
		    	</ul>
		
			</aside>
	
	
		    <div id="preparation"><!--la section preparation, section de la page -->
		    	<h3> Preparation </h3><!--le titre de la section-->
	
		    	<ol><!--liste ordonnées des étapes à réaliser-->
				    <li>Pour la vinaigrette, mélangez le beurre de cacahuète, le jus de citron vert, la sauce soja, l'ail, le gingembre et l'huile d'olive. Jusqu'à obtenir une consistance lisse et épaisse</li>
			    	<li>Délayez avec de l'eau puis ajoutez la sauce piquante selon les préférences</li>
					<li>Faites cuire les nouilles dans une grande casserole d'eau bouillante pendant 3min, égouttez et rincez sous l'eau froide</li>
		    		<li>Ajoutez dans un bol et mélangez avec la vinaigrette</li>
					<li>Faites cuire les crevettes dans une poêle avec un peu d'eau en les retournant jusqu'à ce qu'elles soient bien cuites</li>
					<li>Egouttez et ajoutez aux nouilles</li>
					<li>Ajoutez les légumes émincés et les graines de sésame aux nouilles</li>
					<li>Mélangez le tout et servez </li>
				</ol>
	
		    </div>
		</section>
    </div> <!--class=plats-->
	<!-----------------------------------DESSERTS---------------------------------------->
	
	<div id="dessert"><!--on definit la catégorie de repas-->
	
		<div class="categorie_repas"><h1>Dessert</h1></div> <!--on affiche la catégorie de repas-->
		
		<section id="recette_complete"> <!--on définit où commence la recette qui est une section de la page-->

			<div id="pres_recette"> <!--un div qui contient la presentation de la recette-->
				<h2 class="titre_recette">Crêpes aux pêches et à la crème</h2> <!--titre de la recette-->
			</div>
		
			<img src="image_acc/nutri_crepes_peches.png" alt="image crepes pêches creme" class="image_recette"> <!--image du plat que permet de faire la recette-->
		
	    	<div id="carac_recette"><!--on définit les caractéristiques de la recette-->

		   		<ul class="param_recette"> <!--on crée une liste de ses paramètres, le temps à la mettre, sa difficulté et pour combien de portions-->
			    	<li> Temps de préparation : 30min</li>
			    	<li> Difficulté : Moyenne</li>
                	<li> Portion(s) : 4 personnes</li>
		    	</ul>
	
		    	<table id="val_nutri"><!--on crée un tableau contenant les valeurs nutritives de la recette-->
			    	<caption class="titre_val_nutr"> Valeur Nutritive : </caption> <!--le titre du tableau-->
			    	<tr> <!--les titres des colonnes du tableau : les types de valeurs nutritionnelles recherchées-->
			    		<th>KCAL </th>
			    		<th>Protéines </th>
			    		<th>Matières Grasses </th>
			    	</tr>
			    	<tr> <!--les contenus des types de valeur nutritives-->
			    		<td>202</td>
			    		<td>16g </td>
			    		<td>9g </td>
			    	</tr>
		    	</table>
	    	</div>


		    <aside id="ingredient"><!--les ingrédients qui seront sur le coté dans la version pc-->
				<h4> Ingredients </h4><!--le titre de la catégorie-->
	    		<div id="nb_personne"> 2 Personnes </div><!--le nombre de portions pour lesquels on utilise ses ingrédients-->

		    	<ul><!--la liste non ordonnées des différents éléments-->
					<li> Pour les crêpes<ul> <!--la sous liste d'un élément particulier-->
						<li>30g de Protéines Whey </li>
						<li>25g d'Avoine instantanée</li>
						<li>60g de yaourt à la grecque 0%</li>
						<li>60ml d'eau</li>
						<li>1 oeuf</li>
						<li>1 blanc d'oeuf</li>
						<li>1 c.à.s. d'huile végétale</li>
					</ul></li><!--la sous liste d'un élément particulier-->
						<li>Pour la garniture<ul>
						<li>1 pêche dénoyautée et coupée en quartiers</li>
						<li>1 c.à.s. de sirop d'érable</li>
						<li>150g de yaourt à la grecque 0%</li>
						<li>30g de pâte à tartiner à la noix de coco</li>
						<li>1 c.à.s. de protéine whey</li>
					</ul></li>
				</ul>
		
		    	</aside>
	
	
		    	<div id="preparation"> <!--la section preparation, section de la page -->
			    	<h3> Preparation </h3> <!--le titre de la section-->
		
			    	<ol> <!--liste ordonnées des étapes à réaliser-->
				    	<li>Mélanger la whey et l’avoine dans un saladier et remuer pour combiner</li>
			    		<li>Ajouter le yaourt, l’eau, l’œuf et le blanc d’œuf</li>
			    		<li>Fouetter ensemble jusqu’à obtenir une pâte lisse et fine</li>
			    		<li>Badigeonner une poêle antiadhésive moyenne avec une fine couche d’huile</li>
						<li>Verser environ 3 c.à.s. (45 ml) de pâte, en inclinant et en faisant tourner la poêle pour l’étaler en une crêpe fine et uniforme. Laisser cuire à feu moyen jusqu’à ce que le dessous soit doré, puis retourner et cuire jusqu’à ce que l’autre côté soit doré également</li>
						<li>Retirer la crêpe de la poêle et réserver</li>
						<li> Répéter le processus de cuisson avec la pâte restante (vous devez faire 4 crêpes)</li>
						<li>Garder la même poêle à frire sur le feu et rajouter une fine couche d’huile</li>
						<li>Ajouter les tranches de pêche et cuire jusqu’à ce qu’elles soient dorées partout</li>
						<li>Ajouter le sirop d’érable et remuer doucement pour enrober puis retirer du feu</li>
						<li>Mélanger le yaourt et la pâte à tartiner dans un bol</li>
						<li>Servir les crêpes avec le mélange de yaourt et les pêches sautées chaudes</li>
			    	</ol>
	
				</div> <!--id=preparation-->
		</section> <!--class="recette complete"-->

		<section id="recette_complete"><!--on définit où commence la recette qui est une section de la page-->
			<div id="pres_recette"><!--un div qui contient la presentation de la recette-->
				<h2 class="titre_recette"> Pâte à cookies cru vegan </h2> <!--titre de la recette-->
				
				<i id="symbol_muscu" class="fa-sharp fa-solid fa-dumbbell fa-2x "></i><!--icon symbolisant que la recette permet de faire de la prise de masse-->
			
			</div>
			<img src="image_acc/nutri_pates_cookies_crue.png" alt="image pates de cookies crue" class="image_recette"> <!--image du plat que permet de faire la recette-->
		
	    	<div id="carac_recette"><!--on définit les caractéristiques de la recette-->
		    	<ul class="param_recette"> <!--on crée une liste de ses paramètres, le temps à la mettre, sa difficulté et pour combien de portions-->
			    	<li> Temps de préparation : 10min</li>
			    	<li> Difficulté : Facile</li>
                	<li> Portion(s) : 5 personnes</li>
		    	</ul>
	
		    	<table id="val_nutri"><!--on crée un tableau contenant les valeurs nutritives de la recette-->
			    	<caption class="titre_val_nutr"> Valeur Nutritive : </caption><!--le titre du tableau-->
			    	<tr><!--les titres des colonnes du tableau : les types de valeurs nutritionnelles recherchées-->
			    		<th>KCAL </th>
			    		<th>Protéines </th>
			    		<th>Matières Grasses </th>
			    	</tr>
			    	<tr><!--les contenus des types de valeur nutritives-->
			    		<td>200 </td>
			    		<td>15g </td>
			    		<td>9g </td>
			    	</tr>
		    	</table>
	    	</div>

	    
		    <aside id="ingredient"><!--les ingrédients qui seront sur le coté dans la version pc-->
				<h4> Ingredients </h4> <!--le nom de la catégorie-->
	    		<div id="nb_personne"> 5 Personnes </div><!--le nombre de portions pour lesquels on utilise ses ingrédients-->
		
	    		<ul><!--la liste non ordonnées des différents éléments-->	    		
					<li>200g de pois chiches </li>
					<li>40g de farine d'arachide</li>
				    <li>40g Beurre de cacahuète </li>
		    		<li>40g de sucre roux </li>
					<li>30g de protéines végétales </li>
			    	<li>1 c.à.c. de poudre de cacao</li>
	    			<li>100g de pépites de chocolat sans sucre </li>
	    		</ul>
		
	    	</aside>
	
	
		    <section id="preparation"><!--la section preparation, section de la page -->
			    <h3> Preparation </h3><!--le titre de la section-->
		
				<ol><!--liste ordonnées des étapes à réaliser-->
			    	<li>Mixer en purée les pois chiches</li>
		    		<li>Ajouter le beurre de cacahuète, la farine d'arachide et le sucre, mélangez bien</li>
		    		<li>Séparer la pâte dans deux saladiers</li>
			    	<li>Ajouter la poudre de cacao et les protéines végétales</li>
					<li>Ajouter les pépites de chocolat</li>
				</ol>
	
			</section>
		</section>
	

	</div> <!--class=dessert-->
	
   
	<div id="collation"><!--on definit la catégorie de repas-->
		<div class="categorie_repas"><h1>Collation</h1></div><!--on affiche la catégorie de repas-->
		
		<section id="recette_complete"><!--on définit où commence la recette qui est une section de la page-->
			<div id="pres_recette"><!--un div qui contient la presentation de la recette-->
				<h2 class="titre_recette"> Latté Frappé à la Tarte à la Citrouille </h2><!--titre de la recette-->
		
				<i id="symbol_muscu" class="fa-sharp fa-solid fa-dumbbell fa-2x "></i><!--icon symbolisant que la recette permet de faire de la prise de masse-->
			</div>
		
			<img src="image_acc/nutri_latte_citrouilles.png" alt="image latté citrouille" class="image_recette"><!--image du plat que permet de faire la recette-->
	
		    <div id="carac_recette"><!--on définit les caractéristiques de la recette-->
			    <ul class="param_recette"> <!--on crée une liste de ses paramètres, le temps à la mettre, sa difficulté et pour combien de portions-->
				    <li> Temps de préparation : 5min</li>
			    	<li> Difficulté : Facile</li>
                	<li> Portion(s) : 1 personne</li>
		    	</ul>
			
		    	<table id="val_nutri"><!--on crée un tableau contenant les valeurs nutritives de la recette-->
			    	<caption class="titre_val_nutr"> Valeur Nutritive : </caption><!--le titre du tableau-->
			    	<tr><!--les titres des colonnes du tableau : les types de valeurs nutritionnelles recherchées-->
			    		<th>KCAL </th>
			    		<th>Protéines </th>
			    		<th>Matières Grasses </th>
			    	</tr>
			    	<tr><!--les contenus des types de valeur nutritives-->
			    		<td>169 </td>
			    		<td>25g </td>
			    		<td>3g </td>
			    	</tr>
		    	</table>
	    	</div>

	    	 
		    	<aside id="ingredient"><!--les ingrédients qui seront sur le coté dans la version pc-->
		    		<h4> Ingredients </h4><!--les ingrédients qui seront sur le coté dans la version pc-->
		    		<div id="nb_personne"> 1 Personne </div><!--le nombre de portions pour lesquels on utilise ses ingrédients-->
		
		    		<ul><!--la liste non ordonnées des différents éléments-->
			    		<li>100g de purée de Citrouille </li>
				    	<li>150g de glaçons </li>
		    			<li>75ml d'eau </li>
			    		<li>25g de protéines Whey </li>
				    	<li>2 càs d'épice pour le pain d'épice </li>
		    			<li>2 doses de café instantané </li>
			    		<li>une pincée de sel</li>
		    		</ul>
		
		    	</aside>
	
	
		    	<section id="preparation"><!--la section preparation, section de la page -->
			    	<h3> Preparation </h3><!--le titre de la section-->
		
			    	<ol><!--liste ordonnées des étapes à réaliser-->
				    	<li> Mélanger la purée de citrouille, la glace, l’eau, la whey, le café instantané, les épices et le sel</li>
			    		<li>Mixer jusqu'à obtenir une consistence lisse et crémeuse </li>
			    		<li>Verser dans un verre, vous pouvez le garnir de chantilly </li>
			    		<li> Dégustez </li>
			    	</ol>
	
		    	</section>
		</section>

		<section id="recette_complete"><!--on définit où commence la recette qui est une section de la page-->
			<div id="pres_recette"><!--un div qui contient la presentation de la recette-->
				<h2 class="titre_recette">Shake glacé vanille matcha</h2><!--titre de la recette-->
			</div>
		
			<img src="image_acc/nutri_vanille_matcha.png" alt="image shake vanille match" class="image_recette"><!--image du plat que permet de faire la recette-->
	
		    <div id="carac_recette"><!--on définit les caractéristiques de la recette-->
			    <ul class="param_recette"> <!--on crée une liste de ses paramètres, le temps à la mettre, sa difficulté et pour combien de portions-->
				    <li> Temps de préparation : 5min</li>
			    	<li> Difficulté : Facile</li>
                	<li> Portion(s) : 1 personne</li>
		    	</ul>
			
		    	<table id="val_nutri"><!--on crée un tableau contenant les valeurs nutritives de la recette-->
			    	<caption class="titre_val_nutr"> Valeur Nutritive : </caption><!--le titre du tableau-->
			    	<tr><!--les titres des colonnes du tableau : les types de valeurs nutritionnelles recherchées-->
			    		<th>KCAL </th>
			    		<th>Protéines </th>
			    		<th>Matières Grasses </th>
			    	</tr>
			    	<tr><!--les contenus des types de valeur nutritives-->
			    		<td>206</td>
			    		<td>25g</td>
			    		<td>4g</td>
			    	</tr>
		    	</table>
	    	</div>

	    	 
		    	<aside id="ingredient"><!--les ingrédients qui seront sur le coté dans la version pc-->
		    		<h4> Ingredients </h4><!--les ingrédients qui seront sur le coté dans la version pc-->
		    		<div id="nb_personne"> 1 Personne </div><!--le nombre de portions pour lesquels on utilise ses ingrédients-->
		
		    		<ul><!--la liste non ordonnées des différents éléments-->
			    		<li>1 c.à.c. de poudre de matcha</li>
				    	<li>60ml d'eau chaude</li>
		    			<li>60g de protéine whey</li>
			    		<li>1 c.à.c. de vanille</li>
				    	<li>100g de glaçons</li>
		    			<li>200ml d'eau</li>
		    		</ul>
		
		    	</aside>
	
	
		    	<section id="preparation"><!--la section preparation, section de la page -->
			    	<h3> Preparation </h3><!--le titre de la section-->
		
			    	<ol><!--liste ordonnées des étapes à réaliser-->
				    	<li>Mélanger la poudre de matcha et l'eau chaude</li>
			    		<li>Remuer jusqu'à ce qu'il n'y ai plus de grumeaux</li>
			    		<li>Dans un mixeur, ajouter le liquide matcha les protéines, la vanille, les glaçons et l'eau</li>
			    		<li>Mixer jusqu'à ce que le mélange soit crémeux et homogène</li>
						<li>Verser dans un verre et savourer immédiatement</li>
			    	</ol>
	
		    	</section>
		</section>


	</div> <!--class=collation-->
	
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
                    <p>Un site web créé par un groupe d'étudiants. Afin de donner des informations, des exercices ou des idées de repas dans tous les domaines de cardio, muscule ou bien-être.</p>                </div>
                <div class="social">
                    <a href="#"><img src="image_acc/facebook.png"></a>
                    <a href="#"><img src="image_acc/twitter.png"></i></a>
                    <a href="#"><img src="image_acc/instagram.png"></i></a>
                    <a href="#"><img src="image_acc/linkedin.png"></i></a>
                </div>
            
    </footer>
</html>
