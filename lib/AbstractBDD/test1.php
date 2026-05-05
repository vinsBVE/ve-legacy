<?php

	/**
	 * utilisation de la classe TestRequete
	 */
	include("class/TestRequete.class.php");
	require("Parametres.php");

	/**
	 * Listes des requetes à executer
	 */
	$requete1 = "SELECT T1.ID FROM Table1 AS T1 INNER JOIN Table2 AS T2 ON T1.ID = T2.ID WHERE T1.STATUS = 'OK'";
	$requete2 = "UPDATE Table1 AS T1 INNER JOIN Table2 AS T2 ON T1.ID = T2.ID SET T1.Status = 'A Traiter' WHERE T2.Test = 1;";
	$requete3 = "UPDATE Table1 as T1 SET T1.Text = 'Test' WHERE T1.Date > '2007-04-25';";
	$requete4 = "UPDATE Table2 SET Table2.Status = 'OK' WHERE Table2.ID = '1234';";

	//Listes des contextes existants
	$contexte1 = "WWW";
	$contexte2 = "ADMIN";
	$contexte3 = "DEV";
	
	//Ordres à afficher
	$arrOrdre = array("Prémier", "Second", "Troisième", "Quatrième");
	
	//Tableaux des resultats pour chaque cas
	$resultats = array();

	//Tableaux des requêtes à executer
	$arrRequete = array($requete1, $requete2, $requete3, $requete4);

	//Tableaux des contextes d'execution de cette requete
	$arrContexte = array($contexte1, $contexte2, $contexte3);
	
	//instance de classe TestSimple
	$test = new TestRequete();

	//resultats à afficher dans la page HTML
	$results = "";

	//Titre 
	$titre = "Test de verification si un requête est executable";
	
	//Remplissage du tableau des résultats
	for ($i = 0; $i < count($arrRequete); $i++) {
		for ($j = 0; $j < count($arrContexte); $j++) {
			$resultats[$i][$j] = $test->testerChaineRequete($arrRequete[$i], $arrContexte[$j]);
			$results .= "<tr><td>" . $arrOrdre[$i] . " Requête exécuté dans un environnement " . $arrContexte[$j] . "<br />";
			$results .= $arrRequete[$i] . "<br /><br /><b>Résultats : </b>" . $resultats[$i][$j][0] . "</td></tr>";
		}
	}
?>

<!-- debut HTML -->
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="fr" lang="fr">
<title>Test d'une chaine de requete</title>
<head></head>
<body>
<center><h3><?php echo $titre;?></h3></center>

<table width="80%" border="1" bordercolor="black" align="center" cellpadding="0" cellspacing="0">

<!-- Affichage des resultats -->
<?php echo $results; ?>

<!-- fin affichage -->
</table>
</body>
</html>

<!-- fin HTML -->
