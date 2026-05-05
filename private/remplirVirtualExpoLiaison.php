<?php
/**
*	Script de remplissage de la table VirtualExpoLiaison
*	(console/http)
*
NOTES:

1)appel console:
php -d max_execution_time=0 -q -f /home/dirind/www/www/private/remplirVirtualExpoLiaison.php di www limitMem=512M

2)structure de la table
DROP TABLE IF EXISTS `VirtualExpoLiaison`;
CREATE TABLE `VirtualExpoLiaison` (
  `DI` int(10) NOT NULL default '0',
  `DIOk` tinyint(4) default '0',
  `NE` int(10) NOT NULL default '0',
  `NEOK` tinyint(4) default '0',
  `AE` int(10) NOT NULL default '0',
  `AEOK` tinyint(4) default '0',
  `AssoCom` varchar(255) default NULL,
  `SiteResp` varchar(255) default NULL,
  `ValResp` date default NULL,
  PRIMARY KEY  (`DI`,`NE`,`AE`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;


*/


////////////////////////////////////////////////////////////////////////////////////////////////
//détection environnemment de lancement
if( !isset($SITE_ID) && $argv[1] ) $SITE_ID = $argv[1];
if( !isset($SITE_NAME) && $argv[2] ) $SITE_NAME = $argv[2];
if (isset($argv[3])) {
    $strLimitMem = str_replace('limitMem=', '', $argv[3]);
    ini_set("memory_limit", $strLimitMem);
} else {
    die("Aucune limite mémoire spécifié...");
}
if( !$SITE_ID && !$SITE_NAME ) die("Aucun site spécifié ...");
if(isset($argv[1]) ) {
	$out = 'outConsole';
	include "/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php";
}
else{
	$out = 'outHtml';
}


//inclusions
include_once Application::getPathBeginning() . "/private/mail2db.inc.php";
include_once Application::getPathBeginning() . "/private/remplirVirtualExpoLiaison.inc.php";
include_once Application::getPathBeginning() . "/restricted/waitSearch.class.php";

$waitSearch = new waitSearch("Remplissage de la table VirtualExpoLiaison pour les sites... Veuillez patienter");
////////////////////////////////////////////////////////////////////////////////////////////////


////////////////////////////////////////////////////////////////////////////////////////////////
//algo de tri:
$tabPortails = array('di', 'ne', 'ae', 'me', 'ag', 'ar');

//récupération de toutes les url de sites par portail
foreach($tabPortails as $portail){
	//récupération
	$tab = getSitesWeb($portail);
	${"tab".ucfirst($portail)} = $tab;
}


//fusion de toutes les url de sites possible entre les 3 portails
$tabUrlCommunes = array_unique(array_merge(array_keys($tabDi),array_keys($tabNe),array_keys($tabAe),array_keys($tabMe),array_keys($tabAg),array_keys($tabAr)));

//tri les éléments commun à au moins deux portails
$resultat = array();
foreach($tabUrlCommunes as $urlSite){

	if(		(isset($tabDi[$urlSite]) && isset($tabNe[$urlSite]))
		|| 	(isset($tabDi[$urlSite]) && isset($tabAe[$urlSite]))
		|| 	(isset($tabDi[$urlSite]) && isset($tabMe[$urlSite]))
		|| 	(isset($tabDi[$urlSite]) && isset($tabAg[$urlSite]))
		|| 	(isset($tabDi[$urlSite]) && isset($tabAr[$urlSite]))
		|| 	(isset($tabNe[$urlSite]) && isset($tabAe[$urlSite]))
		|| 	(isset($tabNe[$urlSite]) && isset($tabMe[$urlSite]))
		|| 	(isset($tabNe[$urlSite]) && isset($tabAg[$urlSite]))
		|| 	(isset($tabNe[$urlSite]) && isset($tabAr[$urlSite]))
		|| 	(isset($tabAe[$urlSite]) && isset($tabMe[$urlSite]))
		|| 	(isset($tabAe[$urlSite]) && isset($tabAg[$urlSite]))
		|| 	(isset($tabAe[$urlSite]) && isset($tabAr[$urlSite]))
		|| 	(isset($tabMe[$urlSite]) && isset($tabAg[$urlSite]))
		|| 	(isset($tabMe[$urlSite]) && isset($tabAr[$urlSite]))
		|| 	(isset($tabAg[$urlSite]) && isset($tabAr[$urlSite]))
	){
		$resultat[$urlSite]['di'] = ($tabDi[$urlSite] ? $tabDi[$urlSite] : array());
		$resultat[$urlSite]['ne'] = ($tabNe[$urlSite] ? $tabNe[$urlSite] : array());
		$resultat[$urlSite]['ae'] = ($tabAe[$urlSite] ? $tabAe[$urlSite] : array());
		$resultat[$urlSite]['me'] = ($tabMe[$urlSite] ? $tabMe[$urlSite] : array());
		$resultat[$urlSite]['ag'] = ($tabAg[$urlSite] ? $tabAg[$urlSite] : array());
		$resultat[$urlSite]['ar'] = ($tabAr[$urlSite] ? $tabAr[$urlSite] : array());
	}
}
////////////////////////////////////////////////////////////////////////////////////////////////

////////////////////////////////////////////////////////////////////////////////////////////////
//requetes et sorties

//sortie initiale
$outHtml = '
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=' . PROJECT_CHARSET . '" />
	<title>remplirVirtualExpoLiaison</title>
	<link href="/restricted/FicheSociete_Style.css" rel="stylesheet" type="text/css"/>
	'.$waitSearch->getHtmlHead().'
</head>
<body class="text_10">
	'.$waitSearch->getHtmlBody(true, fixed).'
	<h3 align="center">Remplissage de la table VirtualExpoLiaison</h3>
';
$outConsole = 'remplirVirtualExpoLiaison'."\n";
echo $$out; flush();

//pour chaque url de sites commune à au moins deux des trois portails, effectue la requete
$outHtml = '
	<br><br><b>Calcul des site en commun sur tous les portails</b><br>
	'.$waitSearch->sortir('Calcul des site en commun...');
;
$outConsole = "\n".'Calcul des site en commun sur tous les trois portails';
echo $$out; flush();
$enregistrementsFrais = array();
$enregistrementsFraisOk = array();
foreach($resultat as $urlSite=>$tabPortail){
	$pc = produitCartesien(array('di'=>$tabPortail['di'],'ne'=>$tabPortail['ne'],'ae'=>$tabPortail['ae'],'me'=>$tabPortail['me'],'ag'=>$tabPortail['ag'],'ar'=>$tabPortail['ar']));
	//requetes et sorties requetes
	$divPlus = '';
	foreach($pc as $combi){
		$combi['di']   = ($combi['di']!='' ? $combi['di'] : 0);
		$combiOk['di'] = ($combi['di']==0 ? 0 : -1);
		$combi['ne']   = ($combi['ne']!='' ? $combi['ne'] : 0);
		$combiOk['ne'] = ($combi['ne']==0 ? 0 : -1);
		$combi['ae']   = ($combi['ae']!='' ? $combi['ae'] : 0);
		$combiOk['ae'] = ($combi['ae']==0 ? 0 : -1);
		$combi['me']   = ($combi['me']!='' ? $combi['me'] : 0);
		$combiOk['me'] = ($combi['me']==0 ? 0 : -1);
		$combi['ag']   = ($combi['ag']!='' ? $combi['ag'] : 0);
		$combiOk['ag'] = ($combi['ag']==0 ? 0 : -1);
		$combi['ar']   = ($combi['ar']!='' ? $combi['ar'] : 0);
		$combiOk['ar'] = ($combi['ar']==0 ? 0 : -1);
		$divPlus.= $combi['di']."-".$combi['ne']."-".$combi['ae']."-".$combi['me']."-".$combi['ag']."-".$combi['ar']."&#10";
		$enregistrementsFrais[] = $combi;
		$enregistrementsFraisOk[] = $combiOk;
	}
	//ici, dans chaque case de $pc, on à un tableau contenant les 3 assoFamille permettant de faire la requete
	//sortie de l'url du site
	$outHtml='
		<br><div style="float:left; width:30%;" title="'.$divPlus.'">'.$urlSite.'</div>';
	$outHtml.=((count($tabPortail['di'])>0)?(count($tabPortail['di']).' sur DI ('.implode(', ',$tabPortail['di']).')&nbsp;'):(''));
	$outHtml.=((count($tabPortail['ne'])>0)?(count($tabPortail['ne']).' sur NE ('.implode(', ',$tabPortail['ne']).')&nbsp;'):(''));
	$outHtml.=((count($tabPortail['ae'])>0)?(count($tabPortail['ae']).' sur AE ('.implode(', ',$tabPortail['ae']).')&nbsp;'):(''));
	$outHtml.=((count($tabPortail['me'])>0)?(count($tabPortail['me']).' sur ME ('.implode(', ',$tabPortail['me']).')&nbsp;'):(''));
	$outHtml.=((count($tabPortail['ag'])>0)?(count($tabPortail['ag']).' sur AG ('.implode(', ',$tabPortail['ag']).')&nbsp;'):(''));
	$outHtml.=((count($tabPortail['ar'])>0)?(count($tabPortail['ar']).' sur AR ('.implode(', ',$tabPortail['ar']).')&nbsp;'):(''));
	$outConsole="\n\n".$urlSite;
	echo $$out; flush();

}


$outHtml = '
	<div style="clear:both;">&nbsp;</div>';
$outConsole = "\n".$sql;
echo $$out; flush();

$outHtml = '
	<br><br><b>Comparaison avec les données de la table VirtualExpoLiaison</b><br>
	'.$waitSearch->sortir('Comparaison avec les données de la base...');
$outConsole = "\n".'comparaison avec les données de la table VirtualExpoLiaison';
echo $$out; flush();
//à partir d'ici on travaille sur DI
$portail = 'di';
selection_site($portail, $SITE_NAME);
Application::getQueryTest()->setTabHosts($portail);
Application::getQueryTest()->setParamConnexion($portail,Application::getQueryTest()->pwdBdd);

//récupération de la table de référence (celle de DI)
$enregistrementsEnBase = array();
$sql = 'SELECT DI, NE, AE, ME, AG, AR, DIOk, NEOK, AEOK, MEOK, AGOK, AROK, AssoCom, SiteResp, ValResp FROM `common`.`VirtualExpoLiaison` WHERE entreeManuelle != 0';
$res = mysql_load_balanced_query($sql);
while($lig = mysql_fetch_assoc($res)){
    $enregistrementsEnBase[] = array('di'=>$lig['DI'], 'ne'=>$lig['NE'], 'ae'=>$lig['AE'], 'me'=>$lig['ME'], 'ag'=>$lig['AG'], 'ar'=>$lig['AR']);
}

//affichage du nombre de résultats base vs php
$nbFrais = count($enregistrementsFrais);
$nbEnBase = mysql_num_rows($res);
$outHtml = '
	<br>Nombre d\'enregistrements en base: '.$nbEnBase.'<br>Nombre de lignes du tableau: '.$nbFrais.'<br>';
$outConsole = "\n".'Nombre d\'enregistrements en base: '.$nbEnBase.'<br>Nombre de lignes du tableau: '.$nbFrais;
echo $$out; flush();

$outHtml='
	<br><br><b>Requetes:</b><br>
	'.$waitSearch->sortir('Requetes:...');
$outConsole="\nRequetes:\n";
echo $$out; flush();

/////////////
//requetes
/////////////
$requetes = array();

//insertions
$outHtml='
	'.$waitSearch->sortir('Requetes: insertions...');
$outConsole='';
echo $$out; flush();
$sqlDelete = 'DELETE FROM common.VirtualExpoLiaison where entreeManuelle = 0;';
mysql_load_balanced_query($sqlDelete);
foreach($enregistrementsFrais as $idx => $frais){
if(!in_array($frais, $enregistrementsEnBase)){
    $fraisOk = $enregistrementsFraisOk[$idx];
    $sql = 'REPLACE INTO `common`.`VirtualExpoLiaison` (`DI` ,`DIOk` ,`NE` ,`NEOK` ,`AE` ,`AEOK`, `ME` ,`MEOK`,`AG` ,`AGOK`, `AR` ,`AROK`, `entreeManuelle` ) '
.  'VALUES ('.$frais['di'].', '.$fraisOk['di'].', '.$frais['ne'].', '.$fraisOk['ne'].', '.$frais['ae'].', '.$fraisOk['ae'].', '.$frais['me'].', '.$fraisOk['me'].', '.$frais['ag'].', '.$fraisOk['ag'].', '.$frais['ar'].', '.$fraisOk['ar'].', 0);';
    mysql_load_balanced_query($sql);
    $outHtml = '
            <br><span style="color:green">'.$sql.'</span>';
    $outConsole = "\n ".$SITE_ID." ".$sql;
    echo $$out; flush();
}
}

//retablissement site
$mem = strtolower($SITE_ID);
selection_site($mem, $SITE_NAME);
Application::getQueryTest()->setTabHosts($mem);
Application::getQueryTest()->setParamConnexion($mem,Application::getQueryTest()->pwdBdd);

//sortie finale
$outHtml='
	'.$waitSearch->cacher().'
	</body>
</html>
';
$outConsole='';
echo $$out;
////////////////////////////////////////////////////////////////////////////////////////////////



?>
