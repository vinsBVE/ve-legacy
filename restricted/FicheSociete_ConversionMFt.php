<?

/** 
* @theme conversion des metres en ft
*
* @param $val_metre = valeur en metres
* @param $_TEST = 1 si on est en version test 0 sinon
* @param $tab_data = tableau des données utiles a la fonction en version test (tab_data["val_metre"] = $val_metre)
* @return $ft = valeur en ft
* 
* les ft : 
* pas de virgules dans l'affichage des ft. 1 ft est composé de 12 inches 
* 
* on multiplie m*3.281*12 => on a le nombre de in
* => on prend le modulo 12 pour avoir le nombre de in
* => le reste / 12  => le nombre de ft
*
* Exemple 3m => 3*3.281*12 = 118.116 => 118
* 118 % 12 = 10 in
* 118 - 10 / 12  = 108 / 12 = 9 ft
=> 3m = 9' 10"
*
*/
function convert_mft($val_metre,$_TEST=0,$tab_data=array()){
	
	//on est en version test... on prend les données dans le tableau de données
	if($_TEST == 1){
		$val_metre = $tab_data["val_metre"];
	}
	
	$nb_inches = $val_metre * 3281;
	$nb_inches = $nb_inches / 1000;
	$nb_inches = $nb_inches * 12;
	$nb_inches = round($nb_inches);
	
	$inches = $nb_inches % 12;
	
	
	$ft = ($nb_inches - $inches) / 12;
	$val_ft = $ft."' ".$inches."\"";
	
	return $val_ft;
}

/** 
* Conversion des ft en metre
*
* @param $val_ft nombre de pieds
* @param $val_inc nombre de pouces
* @param $_TEST = 1 si en version test
* @param $tab_data = tableau des données en version test
*
* @param $val_m = valeur en metres
*/
function convert_ftm($val_ft, $val_inc,$_TEST=0,$tab_data=array()){
	
	if($_TEST){
		$val_ft = $tab_data["val_ft"];
		$val_inc = $tab_data["val_inc"];
	}
	
	$nb_inc = $val_ft * 12 + $val_inc;
	$val_m = ($nb_inc * 1000) / (3281 * 12);
	
	$val_m = round($val_m,2);
	
	return $val_m;
}
