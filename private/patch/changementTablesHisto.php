<?php
/*
 * Créé le 27 avr. 2009 par jeff Un script qui mouline les tables HistoXXXXXX et
 * fait des  modifications de structure.
 */
if (!$SITE_ID && !$SITE_NAME && $argv[1] && $argv[2]) {
	$SITE_ID = $argv[1];
	$SITE_NAME = $argv[2];
	include "/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php";
	include "/home/dirind/www/".$SITE_NAME."/scripts/time_func.php";
}
if(isset($argv[3])){
	$reprise=true;
	$datereprise=$argv[3];
}
else{
	$reprise=false;
}
$cpt=0;
for( $i=2004; $i<2010;$i++ ){
	for($j=1;$j<13;$j++){
		if($reprise && $i.sprintf( '%02d', $j )>$datereprise){
			$table= 'Histo'.$i.sprintf( '%02d', $j );
			$query=" 	ALTER TABLE ".$table."
						CHANGE `Langue` `Langue` ENUM('Fr','En','It','Es','De') NOT NULL,
						CHANGE `Localisation` `Localisation` SMALLINT NOT NULL ";
	
			$r=mysql_load_balanced_query($query);
			if(!$r){
				echo($cpt." - Echec de cette requète :".$query."\n".mysql_error()."\n");
			}
			else{
				$query2="	OPTIMIZE TABLE ".$table.";";
				$r2=mysql_load_balanced_query($query2);
				if(!$r2){
					echo($cpt." - Echec de cette requète :".$query2."\n".mysql_error()."\n");
				}
				else{
					$t2=microtime_float()-$t1;
					echo($cpt." - Réussite de la requète sur la table ".$table." en ".$t2."s\n");
				}
			}
			$cpt++;
		}
	}
}
?>
