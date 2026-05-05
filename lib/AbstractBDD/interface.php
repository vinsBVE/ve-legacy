<?php
	
	//recupeartion des entetes
	include "entete.php";
	
	//ini_set("allow_call_time_pass_reference", "1");
	//Instances de fichier log
	$test = new TestRequete();
	$log = new FichierLog();
	$arrLog = new FichierLog();
	
	//Recuperation de la variable venant de la formulaire
	$postContexte = $_POST["id_contexte"];
	$postRequete = $_POST["li_requete"];
	$postLogResult = $_POST["logResult"];
	$postCroise = $_POST["croise"];
	$postParcoursServeurs = $_POST["parcoursServeurs"];
	$postFlush = $_POST["flush"];
	
	//Affectation des valeurs
	if ($postLogResult == "") $postLogResult = 0;
	if ($postCroise == "") $postCroise = 0;
	if ($postParcoursServeurs == "") $postParcoursServeurs = 0;
	if ($postFlush == "") $postFlush = 0;

	
	$logPourTest = new FichierLog();
	$logPourTest->setLiNomFichierLog("popFactory.log");
	$test->setLog($logPourTest);
	if ($postContexte != "" && $postRequete != "") {
		$resultats = $test->testerChaineRequete($postRequete, $postContexte, $postCroise, $postParcoursServeurs, $postFlush, true, DB_USER, USER_PWD);
		$rs = $test->getResults();
	}

	
	//Prendre l'heure et la date du jour
	$dt = getdate();
	$dt = sprintf("%02d/%02d/%04d",$dt["mday"],$dt["mon"],$dt["year"]);
	$hr = sprintf("%02d:%02d:%02d",$dt["hours"],$dt["minutes"],$dt["seconds"]);

	//prendre les données de la la formulaire
	if ($_POST["dt_erreur"] == "") $dt_recherche = $dt;
	else $dt_recherche = $_POST["dt_erreur"];
	
	//Tableau d'objet pour mettre les résultats de recherche
	$tabObject = array();

	//prendre le nom du fichier log
	$nomFichierLog = $log->getLiNomFichierLog();
	
	/*Type de recherche : 1 : verification; 2: log; 3: tous
	 afficheValid: 1 : si true => afficher tous les requetes(valid ou non) et 2 :false seule les requetes invalides affiche
	 Recherche dans le fichier log
	*/
	$typeRecherche = "verification";
	$afficheValid = true;
	$tabObjet = $log->chercherDansFichierLog($nomFichierLog,$dt_recherche, $typeRecherche, $afficheValid);
	
	//Recuperations des résultats
	$resultats = "";
	if (count($tabObjet) > 0) {

		//entete de table
		$resultats .= "<table width=\"100%\" bordercolor=\"#ffffff\" cellspacing=\"0\" cellpadding=\"0\" border=\"1\">";
		$resultats .= "<tr height=\"30\">";
		$resultats .= "<td bgcolor=" . $SITE_FGCOLOR . " nowrap width=\"10%\"><font color=" . $SITE_FONTCOLOR . ">Date</font></td>";
		$resultats .= "<td bgcolor=" . $SITE_FGCOLOR . " nowrap width=\"20%\"><font color=" . $SITE_FONTCOLOR . ">Erreur</font></td>";
		$resultats .= "<td bgcolor=" . $SITE_FGCOLOR . " nowrap width=\"10%\"><font color=" . $SITE_FONTCOLOR . ">Type Accés</font></td>";
		$resultats .= "<td bgcolor=" . $SITE_FGCOLOR . " nowrap width=\"50%\"><font color=" . $SITE_FONTCOLOR . ">Requête</font></td>";
		$resultats .= "<td bgcolor=" . $SITE_FGCOLOR . " nowrap width=\"10%\"><font color=" . $SITE_FONTCOLOR . ">Script</font></td>";
		$resultats .= "</tr>";

		 for ($i=0; $i < count($tabObjet); $i++) {
	
		    //Tableaux d'objets
		    $arrLog = $tabObjet[$i];
		    
			//affectation des resultats
		    $resultats .= "<tr><td>&nbsp;<font color=" . $SITE_FONTCOLOR . ">".$arrLog->getDtExecRequete()."<br>&nbsp;".$arrLog->getHrExecRequete();
			$resultats .=  "</font></td><td>&nbsp;<font color=" . $SITE_FONTCOLOR . ">".$arrLog->getLiTypeErreur();
		    $resultats .=  "</font></td><td>&nbsp;<font color=" . $SITE_FONTCOLOR . ">".$arrLog->getLiTypeAcces();
		    $resultats .=  "</font></td><td>&nbsp;<font color=" . $SITE_FONTCOLOR . ">".$arrLog->getLiRequete();
		    $resultats .=  "</font></td><td>&nbsp;<font color=" . $SITE_FONTCOLOR . ">".$arrLog->getLiScript()."</font></td></tr>";
		 }

		 //fin de table
		 $resultats .= "</table>";
	}
	else {
		$resultats = "<div align=\"center\"><font color=" . $SITE_FONTCOLOR . " size=\"+1\">";
		$resultats .= "<b>Pas de résultats.</b></font></div>";
	}
 ?>
    
<!-- CODE HTML -->
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<HTML><HEAD>

<TITLE>Interface de visualisation de LOG</TITLE></HEAD>
 <BODY bgcolor="<?php echo $SITE_BGCOLOR;?>">
 <FORM METHOD="POST" ACTION="Interface.php" name="frmInterface">
	
	<!-- titre -->
	<div align="center">
	<font color="white" size="+2"><i><b>Log d'erreurs requêtes MYSQL</b></i></font></div>
	<br /><br />
  
	<!--Date de recherche -->
    <div align="center">
	<table border="1" width="40%" height="50" cellspacing="0" cellpadding="0" bordercolor="<?php echo $SITE_FONTCOLOR;?>"
	bgcolor="<?php echo $SITE_FGCOLOR;?>">
		<tr valign="middle">
			<td><font color="<?php echo $SITE_FONTCOLOR;?>">Date : </font>
			<input type="text" name="dt_erreur" id="dt_erreur" value="<?php echo $dt_recherche; ?>" size="30" maxlength="10" />
			&nbsp;<input type="submit" name="valider" value="&nbsp;GO&nbsp;"></td>
		</tr>
	</table>
	</div>
 	<br /><br />
  
  <!-- Affichage des resultats PHP -->
  <?php
 	 
	 // Affichage des resultats
	 echo $resultats;

	 //Affichage du pied de page
  	 include "pied.php";
?>
