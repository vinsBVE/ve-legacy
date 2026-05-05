<?php

	/**
	 * utilisation de la classe TestRequete
	 */
	include("class/TestRequete.class.php");
	
	//instance de classe TestSimple
	$test = new TestRequete();

	//variable de resultats
	$results = "";

	//Titre 
	$titre = "Test de verification si un requête est executable";
	
	//Titre de la page
	$titrePage = "Test d'une chaine de requete";

	//Recuperation de la variable venant de la formulaire
	$postContexte = $_POST["id_contexte"];
	$postRequete = $_POST["li_requete"];

	//resultats : résultats venant de la classe; c'est une tableau des resultats
	$resultats = $test->testerChaineRequete($postRequete, $postContexte);

	//results : résultats à afficher dans la page HTML
	$results .= "<tr><td> Requête exécuté dans un environnement " . $postContexte . "<br />";
	$results .= $postRequete . "<br /><br /><b>Résultats : </b></td></tr>";

	for ($i = 0; $i < count($resultats);$i++) {
		$results .= "<tr><td>".$resultats[$i]."</td></tr>";
	}
?>

<!-- Debut du code HTML -->
<html>
<title><?php echo $titrePage;?></title>
<head></head>
<body>
<center><h3><?php echo $titre;?></h3></center>
<table width="80%" border="1" bordercolor="black" align="center" cellpadding="0" cellspacing="0">

<!-- Affichage des resultats -->
<?php echo $results;?>
<!-- fin affichage -->

</table>
</body>
</html>
<!-- Fin HTML -->
