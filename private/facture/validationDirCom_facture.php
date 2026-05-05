<?php

//param page
ini_set("max_execution_time","0");

//inclusions
include_once("/home/dirind/www/".Application::getSiteName()."/restricted/waitSearch.class.php");
include_once("/home/dirind/www/".Application::getSiteName()."/private/Facture.class.php");
include_once("/home/dirind/www/".Application::getSiteName()."/private/facture/InvoiceTool.class.php");


//inits
$today=date("Y-m-d");
$today_full=date("Y-m-d H:i:s");
$date_today=$today." 00:00:00";
$Envoi_checked=$_REQUEST["Envoi_checked"];
$nbFA = count($Envoi_checked);
$waitSearch = new waitSearch("Validation des ".$nbFA." FA... Veuillez patienter");
// Log pour voir comment est appellé ce script (a priori : select_facture.php ou de transform_facture.php)
// et voir si on peut rajouter le retour sur la progression dès que isset($format)
$outilFacture = new InvoiceTool();
$outilFacture->sendFeedback('Validation par le directeur commercial (validationDirCom_facture.php)', 'logNouveau', true);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//FR" "DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="fr" lang="fr">

<head>    
	<title>Validation des FA par le directeur commercial</title>
    <link rel="stylesheet" type="text/css" media="all" href="/private/css/select_facture.css" />
	<?=$waitSearch->getHtmlHead("window.open('','_parent','');window.opener.document.location.reload();setTimeout(\"alert('Mise à jour effectuée');window.close();\",100); ")?>
</head>

<body >
<?
	echo $waitSearch->getHtmlBody();
	if(!$Envoi_checked){
		$outilFacture->sendFeedback( 'Aucun FA selectionné précédemment');
	}
	//S'il y a des FA à valider
	else{
		$cpt=0;
		$pb=false;
		//fait la mise à jour commerciale en base pour chacun d'eux
		foreach($Envoi_checked as $infos){
			$cpt++;
			$tab_info=explode("_",$infos);
			$num_facture=$tab_info[0];
			$numPF=$tab_info[1];
            
            $myFacture = new Facture();
            $myFacture->retrieveFacture($numPF);
            
            $myDateButoir = $myFacture->getDateButoir();
            $myCR1 = $myFacture->getConditionReglement1();
            $myCR2 = $myFacture->getConditionReglement2();
            $myCASuppReaboRem =$myFacture->getCASuppReaboRem();
            $dateDebAboTmp = strtotime($myFacture->getDateDebAbon());
			$dateFinAboTmp = strtotime($myFacture->getDateFinAbon());
            
            $diffFinAboDebAbo = round ( ($dateFinAboTmp - $dateDebAboTmp)/(60*60*24) );
			if(( $diffFinAboDebAbo < 364 ) || ( $diffFinAboDebAbo > 367 )) {
            	$outilFacture->sendFeedback( 'Problème sur le FA n°'.$numPF.': la durée d\' abonnement doit être égale à 12 mois','logErreur', true);
            	$pb = true;
            }
			
            if(empty($myDateButoir) && ( $myCR1=="-1" || $myCR2=="-1" ) ) {
            	$outilFacture->sendFeedback( 'Problème sur le FA n°'.$numPF.': pas de DateButoir définie et conditions règlement dérogatoires.','logErreur', true);
            	$pb = true;
            }
            else {
    			$req='UPDATE Facture SET ValidDirCom=\''.$date_today.'\' WHERE NumPF='.$numPF;
    			$outilFacture->sendFeedback( $req);
    			$res = mysql_load_balanced_query($req);
    			$nbAff=mysql_affected_rows();
    			if($nbAff!=1){
    				$pb = true;
    				$outilFacture->sendFeedback( 'ERREUR: '.$nbAff.' enregistrements affectés par la requète.','logErreur', true);
    			}
    			echo $waitSearch->sortir(''.$cpt.'/'.$nbFA.'');
    			flush();
            }
		}
	}
	if(!$pb){
		$outilFacture->sendFeedback( 'Script éxécuté sans erreurs','logYoupi', true);
	}
	echo $waitSearch->cacher();
?>	
</body>
</html>
