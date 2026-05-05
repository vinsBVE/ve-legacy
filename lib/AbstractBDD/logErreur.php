<?php
	//recuperation des entetes
	include "entete.php";	

	//Instances de fichier log
	$test = new TestRequete();
	$log = new FichierLog();
	$arrLog = new FichierLog();
	$action = $_POST["hd_type"];
	$index = $_POST["hd_index"];
	
	//Fichier log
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
	$log->setLiNomFichierLog("PopFactory.log");
	$nomFichierLog = $log->getLiNomFichierLog();
	//echo "nomFichierLog = ".$nomFichierLog;

	//cas : execution
	if ($action == "executer") {

		//prendre les données présente dans hd_index : données sélectionné dans checkbox
		$tabIndex = explode(',',$index);
		$chaineRequete = "";
		for ($i = 0; $i < count($tabIndex); $i++) {
			if ($chaineRequete == "")
				$chaineRequete = $log->prendreRequeteIndex($nomFichierLog,$dt_recherche, $index);
			else
				$chaineRequete .= ";" . $log->prendreRequeteIndex($nomFichierLog,$dt_recherche, $index);
		}
		
		$arrLog = explode("&&&", $chaineRequete);
	
		//On prend chaque element
		$dtExecRequete = $arrLog["0"];
		$hrExecRequete = $arrLog["1"];
		$liTypeErreur = $arrLog["2"];
		$liTypeAcces = $arrLog["3"];
		$liRequete = $arrLog["4"];
		$liScript = $arrLog["5"];
		$postLogResult = $arrLog["6"];
		$postCroise = $arrLog["7"];
		$postParcoursServeurs = $arrLog["8"];
		$postFlush = $arrLog["9"];
		$etat = $arrLog["10"];
		$nbTentative = $arrLog["11"]+1;
		$modeAcces = $arrLog["12"];
		$priorite = $arrLog["13"];
		$typeRes = $arrLog["14"];
		$contexte = $arrLog["15"];

		//Affectation des valeurs
		if ($postLogResult == "") $postLogResult = 0;
		if ($postCroise == "") $postCroise = 0;
		if ($postParcoursServeurs == "") $postParcoursServeurs = 0;
		if ($postFlush == "") $postFlush = 0;
		
		//Appel de la methode pour rester et excuter la requete
		$test->testerChaineRequete($liRequete, $contexte, $postLogResult, $postCroise, $postParcoursServeurs, $postFlush, true, DB_USER, USER_PWD);
	}
	
	//Si l'action est la suppression
	if ($action == "supprimer") {
		//echo "action suppr et index = " .$index;
		$log->deleteLigne($nomFichierLog, $dt_recherche, $index);
	}
	
	//Type de recherche : log -> recherche dans le fichier log d'erreur
	$typeRecherche = "tous";
	$afficheValid = true;

	//$tabObjet = $log->chercherDansFichierLog($nomFichierLog,$dt_recherche);
	$tabObjet = $log->chercherDansFichierLog($nomFichierLog,$dt_recherche, $typeRecherche, $afficheValid);
	
	//Recuperations des résultats
	$resultats = "";
	if (count($tabObjet) > 0) {

		//entete de table
		$resultats .= "<table width=\"100%\" bordercolor=\"#ffffff\" cellspacing=\"0\" cellpadding=\"0\" border=\"1\">";
		$resultats .= "<tr height=\"30\">";
		$resultats .= "<td bgcolor=" . $SITE_FGCOLOR . " nowrap width=\"1%\">&nbsp;</td>";
		$resultats .= "<td bgcolor=" . $SITE_FGCOLOR . " nowrap width=\"9%\"><font color=" . $SITE_FONTCOLOR . ">Date</font></td>";
		$resultats .= "<td bgcolor=" . $SITE_FGCOLOR . " nowrap width=\"10%\"><font color=" . $SITE_FONTCOLOR . ">Erreur</font></td>";
		$resultats .= "<td bgcolor=" . $SITE_FGCOLOR . " nowrap width=\"10%\"><font color=" . $SITE_FONTCOLOR . ">Type Accés</font></td>";
		$resultats .= "<td bgcolor=" . $SITE_FGCOLOR . " nowrap width=\"40%\"><font color=" . $SITE_FONTCOLOR . ">Requête</font></td>";
		$resultats .= "<td bgcolor=" . $SITE_FGCOLOR . " nowrap width=\"10%\"><font color=" . $SITE_FONTCOLOR . ">Script</font></td>";
		$resultats .= "<td bgcolor=" . $SITE_FGCOLOR . " nowrap width=\"10%\">&nbsp;</td>";
		$resultats .= "<td bgcolor=" . $SITE_FGCOLOR . " nowrap width=\"10%\">&nbsp;</td>";
		$resultats .= "</tr>";

		 for ($i=0; $i < count($tabObjet); $i++) {
	
		    //Tableaux d'objets
		    $arrLog = $tabObjet[$i];
		    
			//affectation des resultats
			$resultats .= "<tr><td><input type=\"checkbox\" name=\"erreur_" . $i . "\" onclick=\"javascript:affecterValeurCheck(this, document.forms[0].hd_index," . $i .")\"></td>";
		    $resultats .= "<td>&nbsp;<font color=" . $SITE_FONTCOLOR . ">".$arrLog->getDtExecRequete();
			$resultats .= "<br>&nbsp;".$arrLog->getHrExecRequete();
			$resultats .=  "</font></td><td>&nbsp;<font color=" . $SITE_FONTCOLOR . ">".$arrLog->getLiTypeErreur();
		    $resultats .=  "</font></td><td>&nbsp;<font color=" . $SITE_FONTCOLOR . ">".$arrLog->getLiTypeAcces();
		    $resultats .=  "</font></td><td>&nbsp;<font color=" . $SITE_FONTCOLOR . ">".$arrLog->getLiRequete();
		    $resultats .=  "</font></td><td>&nbsp;<font color=" . $SITE_FONTCOLOR . ">".$arrLog->getLiScript()."</font></td>";
			$resultats .= "<td width=\"10%\"><input type=\"button\" value=\"Exec\" onclick=\"javascript:affecterValeur('executer', ".$i.");\"/></td>";
		    $resultats .= "<td width=\"10%\"><input type=\"button\" value=\"Supp\" onclick=\"javascript:supprimerLigne('supprimer',".$i.");\"/></td>";
			$resultats .= "</tr>";
		 }
		 
		 //fin de table
		 $resultats .= "</table><br />";
		 $resultats .= "<table width=\"100%\" bordercolor=\"#ffffff\" cellspacing=\"0\" cellpadding=\"0\" border=\"0\">";
		 $resultats .= "<tr><td width=\"1%\">&nbsp;</td><td width=\"9%\">&nbsp;</td><td width=\"10%\"><input type=\"button\" value=\"Exec\" onclick=\"javascript:valideForm('executer');\"/></td>";
		 $resultats .= "<td width=\"10%\"><input type=\"button\" value=\"Supp\" onclick=\"javascript:valideForm('supprimer');\"/></td><td colspan=\"4\" width=\"70%\">&nbsp;</td></tr></table>";
	}
	else {
		$resultats = "<div align=\"center\"><font color=" . $SITE_FONTCOLOR . " size=\"+1\">";
		$resultats .= "<b>Pas des erreurs de requetes</b></font></div>";
	}
 ?>
    
<!-- CODE HTML -->
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<HTML><HEAD>

<!-- Feuilles de styles -->
<style type="text/css">
<?php
	include("css/global.css.php");
?>
</style>

<!-- Integration fichier Javascript -->
<script src="js/logErreur.js" type="text/javascript" ></script>

<TITLE>Interface de visualisation des erreurs des requêtes</TITLE></HEAD>
 <BODY bgcolor="<?php echo $SITE_BGCOLOR;?>">
 <FORM METHOD="POST" ACTION="logErreur.php" name="frmInterfaceLog">

	<!-- Type hidden pour la liste des id du requete à executer -->
	<input type="hidden" name="hd_logerreur" id="hd_logerreur" value="" />
	<input type="hidden" name="hd_type" id="hd_type" value="" />
	<input type="hidden" name="hd_index" id="hd_index" value="" />
	<input type="hidden" name="hd_tous" id="hd_tous" value="" />

	<!-- titre -->
	<div align="center">
	<font color="white" size="+2"><i><b>Requête non exécuté</b></i></font></div>
	<br /><br />
  
	<!--Date de recherche -->
    <div align="center">
	<table border="1" width="40%" height="50" cellspacing="0" cellpadding="0" bordercolor="<?php echo $SITE_FONTCOLOR;?>" bgcolor="<?php echo $SITE_FGCOLOR;?>">
		<tr valign="middle">
			<td><font color="<?php echo $SITE_FONTCOLOR;?>">Date : </font>
			<input type="text" name="dt_erreur" id="dt_erreur" value="<?php echo $dt_recherche; ?>" size="30" maxlength="10" />
			&nbsp;<input type="button" name="valider" name="valider" value="&nbsp;GO&nbsp;" onclick="affecterValeur('rechercher', 0);"/></td>
		</tr>
	</table>
	</div>
	<br /><br />
  
  <!-- Affichage des resultats PHP -->
  <?php
	
	//Resultats à afficher
	echo $resultats;

	//Pied de la page
 	include "pied.php";
?>
