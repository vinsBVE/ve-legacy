<?php
//ce script sert à actualiser le nombre de factures de chaque niveau de relance de l'interface facture
include_once("/home/dirind/www/".Application::getSiteName()."/private/facture/select_facture.const.php");
	  
if($action=='relances'){
	$rep = mysql_load_balanced_query($sqlRelanceNiv1);
	$niveau1 = mysql_num_rows($rep);

	$rep = mysql_load_balanced_query($sqlRelanceNiv2);
	$niveau2 = mysql_num_rows($rep);

	$rep = mysql_load_balanced_query($sqlRelanceNiv3);
	$niveau3 = mysql_num_rows($rep);

	$rep = mysql_load_balanced_query($sqlRelanceNiv4);
	$niveau4 = mysql_num_rows($rep);

	$rep = mysql_load_balanced_query($sqlRelancesApresNiveau4);
	$tousNiveaux = mysql_num_rows($rep);

	echo $niveau1.'|'.$niveau2.'|'.$niveau3.'|'.$niveau4.'|'.$tousNiveaux;
}
?>
