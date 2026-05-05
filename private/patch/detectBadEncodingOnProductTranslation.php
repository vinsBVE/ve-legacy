<?php
/**
 * Created on : July 1, 2010
 * ~ BW ~
 * 
 * This is used to check bad encoding on translated product description
 * which are saved in table Produit : IDPTradTexteFr, IDPTradTexteEn, etc
 * php -q -f  /home/dirind/www/devs/private/patch/detectBadEncodingOnProductTranslation.php ne devs
 */
	if( !isset($argv[1]) && !isset($argv[2]) ){
		die("Missing Parameters!!");
	}
		
	$SITE_ID 			= $argv[1];
	$SITE_NAME 			= $argv[2];
	include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
	
	$tabLanguages = Application::getAllLanguage();
	foreach($tabLanguages as $language){
		if($language != 'En'){
			echo "LANGUAGE : ".$language."\n";
			$sql = "
					SELECT
							ID
					FROM
							Produit
					WHERE
							IDPTradTexte".$language." REGEXP '[Ã¶©¨]'
					;";
			echo $sql."\n";
			$res = mysql_load_balanced_query($sql);
			if($res){
				$totalDetected = mysql_num_rows($res);
				echo "Total detected products: ".$totalDetected."\n";
				
				$listProductID = array();
				while($row = mysql_fetch_assoc($res)){
					$listProductID[] = $row['ID'];
				}
				
				echo "Clear wrong data... \n";
				var_dump($listProductID);
				
				$sql = "
						UPDATE
								Produit
						SET
								IDPTradTexte".$language." = ''
						WHERE
								ID IN (".implode(', ', $listProductID)."); ";
				$res = mysql_load_balanced_query($sql);
				if($res){
					echo "Total cleared data: ".mysql_affected_rows()."\n";
				}
			}
		}
	}
	
?>
