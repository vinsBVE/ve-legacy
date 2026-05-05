<?php
/**
 * Fait un Select Distinct sur un champs et renvoit un tableau de ses valeurs
 * @param string $nomChamps Le nom du champs sur lequel faire le DISTINCT
 * @param string $nomTable Le nom de la table qui contien le champs
 * @param string $nomBase Le nom de la base qui contient la table
 * @return array Un tableau qui contient les valeurs uniques du champs passé en
 * paramètre
 */
function selectDistinct($nomChamps, $nomTable, $nomBase){
	if(!is_array($nomChamps)){
		$nomChamps = array($nomChamps);
	}
	$return = array();
	foreach($nomChamps as $nom){
		$req = 'SELECT DISTINCT `'.$nom.'` as valeur
				FROM `'.$nomBase.'`.`'.$nomTable.'`';
		$rep = mysql_load_balanced_query($req);
		while($lig = mysql_fetch_assoc($rep)){
			$return[$lig['valeur']] = $lig['valeur'];
		}
	}
	return $return;
}
/**
 * Génère un select en XHTML
 * @param string $id l'id du select (<select id="">)
 * @param string $name attribut name du select (<select name="">)
 * @param array $options les options du select (key=value de l'option et
 * $value=texte de l'option)
 * @param mixed $select la valeur parmis les options qui doit être sélectionnée
 * @param mixed $supplement un supplement à rajouter dans le select (ex: un
 * style ou onclick)
 * @return string le code XHTML correspondant aux paramètres
 */
function getComboBox($id, $name, $options, $select=false, $supplement=false){
	$html = '
				<select name="'.$name.'" id="'.$id.'" '.($supplement ? $supplement : '').'>';
	foreach($options as $optionValue=>$optionLabel){
		$selected = '';
		if($select===$optionValue && $select!==false ){
			$selected='selected="selected"';
		}
		$html.='
					<option value="'.$optionValue.'" '.$selected.'>'.$optionLabel.'</option>';
	}
	$html.='
				</select>
			';
	return $html;
}
/**
 * Génère un tableau d'integer de $deb à $fin
 * @param int $deb la valeur minimale
 * @param int $fin la valeur maximale
 * @return array Un tableau comportant $fin-$deb élément commençant à $deb et
 * terminant à $fin
 */
function getTabInt($deb, $fin){
	$return = array();
	for($i=$deb	; $i<=$fin; $i++){
		$return[] = $i;
	}
	return $return;
}
/**
 * Equivalent d'un mb_substr($txt, $start, $len, PROJECT_CHARSET) sans couper les mots en plein
 * milieu (on prend les mots extremes... ou pas: $bordsInclus)
 */
function substringSansCoupeDeMots($txt, $start, $len, $bordsInclus=true){
	if(is_string($txt)){
		if($bordsInclus){
			$idg = getIndexEspace($txt, $start, -1);
			$idd = getIndexEspace($txt, $start+$len-1, 1);
			return trim(mb_substr($txt, $idg, ($idd-$idg)+1, PROJECT_CHARSET));
		}
		else{
			$idg = getIndexEspace($txt, $start, 1);
			$idd = getIndexEspace($txt, $start+$len-1, -1);
			return trim(mb_substr($txt, $idg, ($idd-$idg)+1, PROJECT_CHARSET));
		}
	}
	return false;
}
/**
 * Retourne l'index du premier espace de la chaine $txt en la parcourant depuis
 * l'indice $indice dans le sens $sens ($sens=1 pour une recherche vers le début
 * de la chaine, 1 pour une recherche vers le bout de la chaine)
 */
function getIndexEspace($txt, $indice, $sens){
	$taille = mb_strlen($txt, PROJECT_CHARSET);
	//on vérifie que l'indice donnée ne soit pas plus grand que le plus grand indice de la chaine
	$indice = ($indice > $taille-1) ? $taille-1 : $indice;
	//si on cherche vers la gauche et qu'on est en début de chaine => RETOURNE 0
	if($sens==-1){
		if($indice==0) return 0;
		//elseif($indice>=($taille-1)) return ($taille-1);
	}
	//si on cherche vers la droite et qu'on est en bout de chaine => RETOURNE le plus grand indice de la chaine
	if($sens== 1 && $indice>=($taille-1)) return $taille-1;
	$nouveauIndice = ($txt[$indice]==' ') ? $indice : getIndexEspace($txt, $indice + $sens, $sens);
	return $nouveauIndice;
}
/**
 * Retourne un tableau contenant la description des différentes plages de taille
 * $taille formée par le tableau d'indice $indices ($indiceMax est le plus grand
 * indice possible+1, $limiteMin est la valeur minimum de la somme des tailles
 * des plages retournées) Bon.. en français, ça s'utilise à priori pour des
 * textes: pour prendre des portions de texte autour de certains mots. (l'idée
 * c'est que pour bien faire, cette fonction en'est pas "bijective": on peut
 * donner un tableau de 3 indices, servant à identifier 3 mots dans une phrase,
 * et se retrouver avec moins de plages! si par exemple le 2eme et 3eme mots
 * sont tres proches, il n'y aura que deux plages: il y en aura une contenant
 * l'indice du premier mot, et une deuxième contenant les deux indices suivants,
 * et cette plage sera un peu plus grande)
 */
function indicesToPlages($indices, $taille, $indiceMax, $limiteMin=0){
	$plages = array();
	$idPlage = 0;	//indice du tableau
	$dernierIdPlage = false;

	$idgPrec = false;
	$iddPrec = false;
	$taillPrec = false;

	foreach($indices as $indice){
		//détermination de l'indice gauche:
		$idgTmp = ($indice-$taille/2);
		if($idgTmp<0){
			$idg = 0;
		}
		else{
			if($idgTmp>$indiceMax){
				$idg = $indiceMax;
			}
			else{
				$idg = ceil($idgTmp);
			}
		}
		$idd = (($indice+$taille/2)>$indiceMax) ? ($indiceMax) : ceil($indice+$taille/2);

		//cas particulier, si on a tente de créer une plage située apres l'indice maximum, il n'y aura pas d'autres plages
		if($idg>=$indiceMax) return $plages;

		//si on est au premier tour OU si l'indice gauche actuel est supérieur a l'indice droit précédent: on ajoute une nouvelle plage
		if($iddPrec===false || $indice>$iddPrec){

				$plage = array();
				$plage['debut']  = (int) $idg;
				$plage['fin']    = (int) $idd;
				$plage['taille'] = (int) ($idd - $idg);

				$idgPrec   = $plage['debut'];
				$iddPrec   = $plage['fin'];
				$taillPrec = $plage['taille'];
				$plages[$idPlage] = $plage;
				$dernierIdPlage = $idPlage;
				$idPlage++;

		}
		else{
			//$plages[$idPlage-1]['debut'] //logiquement ne bouge pas
			$plages[$idPlage-1]['fin'] = (int) $idd;
			$plages[$idPlage-1]['taille'] = (int) ($idd - $plages[$idPlage-1]['debut']);
			$dernierIdPlage = $idPlage-1;
		}
	}
	$tailleTotale = 0;
	foreach($plages as $plage) $tailleTotale += $plage['taille'];
	if($limiteMin && count($plages)>0){
		if($limiteMin>$tailleTotale) $plages[$dernierIdPlage]['taille']+= ($limiteMin - $tailleTotale);
	}
	return $plages;
}
?>
