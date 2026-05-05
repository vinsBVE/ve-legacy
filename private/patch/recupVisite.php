<?php
/*
 * Created on 23 déc. 2008
 * @author Vincent LEMELTIER
 */

if( !$SITE_ID && !$SITE_NAME && !$id_soc && $argv[1] && $argv[2] && $argv[3] ) {
  	$SITE_ID = $argv[1];
	$SITE_NAME = $argv[2];
	$id_soc = $argv[3];
	include "/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php";
}

if(!Validator::isValidID($id_soc)){
	die('IDSociete Invalide');
}else{
	//On log l'idSoc pour avoir une idée de l'utilisation de ce script
	file_put_contents("/home/dirind/www/".$SITE_NAME."/private/patch/recupVisite.log", date('d-m-Y H:i').' - Réinjection des visites de la Societe #'.$id_soc."\n", FILE_APPEND);
}

function getNomTableVisiteX($idSoc, $SITE_ID){

	if (mb_strlen($idSoc, PROJECT_CHARSET) > 4) {
		$numTableVisite = mb_substr($idSoc, -4, NULL, PROJECT_CHARSET);
	} else {
		$numTableVisite= sprintf("%04d", $idSoc);
	}

	return $numTableVisite;
}


$table4 = getNomTableVisiteX($id_soc, $SITE_ID);
$table2 = mb_substr($table4, 2, NULL, PROJECT_CHARSET);
$table1 = mb_substr($table4, 3, NULL, PROJECT_CHARSET);
$sql = '
	INSERT IGNORE INTO Visites_'.$SITE_ID.'_'.$table1.'.Visites_'.$table4.'
			SELECT *
			FROM '.$SITE_ID.'.Visite_'.$table2.' WHERE Societe = "'.$id_soc.'"';
echo '<pre>'."\n";
echo $sql."\n";
echo '</pre>'."\n";
$res = mysql_load_balanced_query($sql);
if($res){
	echo 'OK';
}else{
	echo 'Erreur';
}
?>
