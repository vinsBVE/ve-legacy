<?php
/*
 * Créé le 23 avr. 2009 par jeff
 * Un script qui mouline les tables de visites et balances des requètes de
 * modifications de structure.
 */
if (!$SITE_ID && !$SITE_NAME && $argv[1] && $argv[2] && $argv[3]) {
	$SITE_ID = $argv[1];
	$SITE_NAME = $argv[2];
	$modif=$argv[3];
	include "/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php";
	include "/home/dirind/www/".$SITE_NAME."/scripts/time_func.php";
}
if(isset($argv[4])){
	$depart=$argv[4];
}
else{
	$depart=0;
}
$cpt=$depart;
for( $i=$depart; $i<10000;$i++ ){
	$cpt++;
	$DB= 'Visites_' . $SITE_ID . '_' . mb_substr($i, -1, NULL, PROJECT_CHARSET);
	$table= 'Visites_'.sprintf( '%04d', $i );
	if($modif=="alter1"){
		$t1=microtime_float();
		$query="ALTER TABLE ".$DB.".".$table." DROP `ID`;";
		$r=mysql_load_balanced_query($query);
		if(!$r){
			echo($cpt." - Echec de cette requète :".$query."\n".mysql_error()."\n");
		}
		$query="ALTER TABLE ".$DB.".".$table." ADD `ID` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY FIRST;";
		$r=mysql_load_balanced_query($query);
		if(!$r){
			echo($cpt." - Echec de cette requète :".$query."\n".mysql_error()."\n");
		}
		$query=" 	ALTER TABLE ".$DB.".".$table."
					CHANGE `Visiteur` `Visiteur` INT( 11 ) UNSIGNED NOT NULL DEFAULT '0',
					CHANGE `TypeVisite` `TypeVisite` ENUM('Press','Pdf','Prod','Salon') NOT NULL,
					CHANGE `Societe` `Societe` INT( 11 ) UNSIGNED NOT NULL DEFAULT '0' ,
					CHANGE `Langue` `Langue` ENUM('Fr','En','It','Es','De') NOT NULL,
					CHANGE `LienSortie` `LienSortie` VARCHAR(5000) NOT NULL DEFAULT '',
					CHANGE `VideoVue` `VideoVue` VARCHAR(5000) NOT NULL DEFAULT '';";
		$r=mysql_load_balanced_query($query);
		if(!$r){
			echo($cpt." - Echec de cette requète :".$query."\n".mysql_error()."\n");
		}
		else{
			$query2="	OPTIMIZE TABLE ".$DB.".".$table.";";
			$r2=mysql_load_balanced_query($query2);
			if(!$r2){
				echo($cpt." - Echec de cette requète :".$query2."\n".mysql_error()."\n");
			}
			else{
				$t2=microtime_float()-$t1;
				echo($cpt." - Réussite de la requète sur la table ".$DB.".".$table." en ".$t2."s\n");
			}
		}
	}
	else if($modif=="corrigeLangue"){
		$query="	UPDATE ".$DB.".".$table." SET Langue='En' WHERE Langue='';";
		$r=mysql_load_balanced_query($query);
		if(!$r){
			echo($cpt." - Echec de cette requète :".$query."\n");
		}
		else{
			echo($cpt." - Réussite de la requète sur la table ".$DB.".".$table."\n");
		}
	}
}
?>
