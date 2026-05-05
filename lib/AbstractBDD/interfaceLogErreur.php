<?php
	
	/**
	  * Fichier permettant d'afficher le fichier log durant la teste si une requete est executable ou non
	  */
	//Fichier de la classe LOG
	require_once("/home/dirind/www/".$SITE_NAME."/lib/AbstractBDD/class/TestRequete.class.php");
	require_once("/home/dirind/www/".$SITE_NAME."/lib/AbstractBDD/class/FichierLog.class.php");
	include("/home/dirind/www/".$SITE_NAME."/lib/AbstractBDD/parametres.php");
	
	$SITE_FONTCOLOR = "#FFFFFF";
	
	//Instances de fichier log
	$test = new TestRequete();
	$log = new FichierLog();
	$arrLog = new FichierLog();
	
	//Recuperation de la variable venant de la formulaire
	$postContexte = $_POST["id_contexte"];
	$postRequete = $_POST["li_requete"];
	$action = $_POST["hd_type"];
	$index = $_POST["hd_index"];
	
	//resultats : résultats venant de la classe; c'est une tableau des resultats
	if ($postContexte != "" && $postRequete != "")
		$resultats = $test->testerChaineRequete($postRequete, $postContexte);
	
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
	$fileLog = "/home/dirind/www/logs/AbstractBDD/LogAbstractBDD_".$SITE_ID.".".date("Ymd").".log";
	$log->setLiNomFichierLog($fileLog);
	$nomFichierLog = $log->getLiNomFichierLog();
	
	$arrLog->setLiNomFichierLog($fileLog);
	//echo "nomFichierLog = ".$nomFichierLog;

	//cas : execution
	if ($action == "executer") {
		
		//$log->executerActionLog($dt_recherche, $index, $action, $nomFichierLog);
		//echo 'index = '.$index;
		//prendre les données présente dans hd_index
		$tabIndex = explode(',',$index);
		$chaineRequete = "";
		for ($i = 0; $i < count($tabIndex); $i++) {
			if ($chaineRequete == "")
				$chaineRequete = $log->prendreRequeteIndex($nomFichierLog,$dt_recherche, $index);
			else
				$chaineRequete .= ";" . $log->prendreRequeteIndex($nomFichierLog,$dt_recherche, $index);
		}
		//echo "chaineRequete = ".$chaineRequete;

		//Execution de la requete
		$contexte = "admin";

		$modeAcces = "SQLWRITE";
		$execute = new ExecuteRequete();
		$logPourExec = new FichierLog();
		$logPourExec->setLiNomFichierLog("LogError.log");
		$execute->setLog($logPourExec);
		//$execute->reExecuteQuery($chaineRequete, $contexte, $modeAcces, $user, $pwd);
	}
	
	//cas : suppression
	if ($action == "supprimer") {
		$log->deleteLigne($nomFichierLog, $dt_recherche, $index);
	}
	
	//Affichage de la résultats
	$tabObjet = $log->chercherDansFichierLog($nomFichierLog,$dt_recherche);
	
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

		foreach($tabObjet as $ligneLog){
	
		    //affectation des resultats
			$resultats .= "<tr><td><input type=\"checkbox\" name=\"erreur_" . $i . "\" onclick=\"javascript:affecterValeurCheck(this, document.forms[0].hd_index," . $i .")\"></td>";
		    $resultats .= "<td>&nbsp;<font color=" . $SITE_FONTCOLOR . ">".$ligneLog->getDtExecRequete();
			$resultats .= "<br>&nbsp;".$ligneLog->getHrExecRequete();
			$resultats .=  "</font></td><td>&nbsp;<font color=" . $SITE_FONTCOLOR . ">".$ligneLog->getLiTypeErreur();
		    $resultats .=  "</font></td><td>&nbsp;<font color=" . $SITE_FONTCOLOR . ">".$ligneLog->getLiTypeAcces();
		    $resultats .=  "</font></td><td>&nbsp;<font color=" . $SITE_FONTCOLOR . ">".$ligneLog->getLiRequete();
		    $resultats .=  "</font></td><td>&nbsp;<font color=" . $SITE_FONTCOLOR . ">".$ligneLog->getLiScript()."</font></td>";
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
<!--fin feuille style -->

<!-- Integration fichier Javascript -->
<script src="js/logErreur.js" type="text/javascript" ></script>
<!-- fin javascript -->

<TITLE>Interface de visualisation des erreurs des requêtes</TITLE></HEAD>
 <BODY bgcolor="<?php echo $SITE_BGCOLOR;?>">
 <FORM METHOD="POST" ACTION="interfaceLogErreur.php" name="frmInterfaceLog">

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
	 echo $resultats;
  ?>
  <!-- Fin -->
 </FORM></BODY></HTML>
