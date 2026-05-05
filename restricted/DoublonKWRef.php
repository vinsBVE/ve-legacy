<?

/**
 * Recherche de doublons avant enregistrement d'un nouveau KWRef
 * @param $tab_label = tableau des mots a chercher dans les différentes langues et au singulier et pluriel
 * @param $id_kwref = id du kwref qu'on souhaite enregistrer
 * @param $type = type d'enregsitrement voulu (nouveau ou modif)
 * 
 * @return $lg_doublon = chaine contenant les différentes langues dans lesquelles on a trouvé un doublon
 */

include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");

/**
 * @theme : recherche la présence de doublons d'un KWRef dans une langue
 * 
 * @param $lg = langue 
 * @param $mot = kwref sur lequel on fait un test pour voir s'il existe deja dans la base
 * @param $nombre = pluriel ou singulier
 * @param $id_kwref = id du kwref a enregistrer
 * @param $type = type d'enregsitrement voulu (nouveau ou modif)
 * 
 * @return bool $has_doublon = 1 si existe deja et 0 sinon
 * 
 */
function doublon_kwref($lg,$mot,$nombre,$id_kwref,$type){
	
	$sql = "SELECT ID FROM KWRef WHERE ".$lg.$nombre." LIKE '".mysql_real_escape_string($mot)."' ";
	if($type != "new" && $type != "new_liste"){ 
		//dans le cas de l'enregistrement comme nouveau on regarde dans tous les KWRef
		$sql .= " AND ID != '".$id_kwref."'";
	}
	
	$res = mysql_load_balanced_cache_query($sql);
	
	$nb_res = mysql_num_rows($res);
	
	if($nb_res > 0){
		return 1;
	}
	else 
		return 0;
}

//pour chaque élement du tableau $tab_label on lance doublon_kwref
foreach ($tab_label as $lg => $infos) {
	foreach ($infos as $nombre => $mot){
		if($mot != "-"){
			$test_doublon = doublon_kwref($lg,$mot,$nombre,$id_kwref,$type);
		}
		else 
			$test_doublon = false;
		
		if($test_doublon){
			$has_doublon .= $lg."_".$nombre."§§";
		}
	}
}

echo $has_doublon;

?>
