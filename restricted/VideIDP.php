<?

/**
 * 
 * @theme Vide l'idp texte dui produit sélectionnée dans la langue choisie
 * 
 * @param $idprod = id du produit a modifier
 * @param $lg = langue choisie
 * 
 */

include_once("../scripts/header_global.inc.php");
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/scripts/load_balancer.php");


$array_ext = array("");
$info_type="";
foreach ($array_ext as $extension){

	$sql = "UPDATE Produit".$extension." SET ID = ID ";
	
	foreach ($_POST as $key => $val){
		
		if(preg_match("/(.*)_(.*)/",$key,$token) && $val){
			$type = $token[1];
			$lg_modif = $token[2];
			
			if($type == "txt" || $type == "vider_txt"){
				$sql .= " , IDPTexte".$lg_modif." = '' ";
			}
			else 
				$sql .= " , IDPLien".$lg_modif." = '' ";
		}
		
	}
	
	$sql .= " WHERE RefSociete = '".$s."' ";
	$aff_sql.=$sql."\n";
	$res = mysql_load_balanced_cache_query($sql);
}

if($res)
	echo "1";
else 	
	echo "0";

?>
