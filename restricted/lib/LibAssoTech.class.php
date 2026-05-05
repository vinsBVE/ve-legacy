<?php

class LibAssoTech{

	static $assoComList = false;

	/**
	 * Retourne une liste des Tecos succeptibles de s'occuper d'un société du portail.
	 * La liste est tiré de la base de données au premier appel et mise en cache
	 * dans une variable statiques. Au appels suivant, on retourne le cache.
	 *
	 * @return array Un liste d'objet AssoTech (contenant juste la propriété Name)
	 */
	static function getAssoTechList($assocom=null) {
		static $assoTechList;

		if (is_null($assoTechList)) {
			// On récupère la liste des Tecos dans la bdd
			$assoTechQuery = '
	SELECT
        sig.ID AS Name
    FROM
        common.SignatureVE AS sig
     WHERE 
         sig.IsAnActiveUser =1
     AND Profil  = "technique"
     ORDER BY Name';
			$assoTechResult = mysql_load_balanced_query($assoTechQuery);
			while ($assoTech = mysql_fetch_object($assoTechResult)) {
				$assoTechList[] = $assoTech;
			}
		}

		return $assoTechList;
	}

	/**
	 * Retourne une liste des Tecos succeptibles de s'occuper d'une Cat du portail.
	 * La liste est tiré de la base de données au premier appel et mise en cache
	 * dans une variable statiques. Au appels suivant, on retourne le cache.
	 *
	 * @return array Un liste d'objet AssoTech (contenant juste la propriété Name)
	 */
	static function getAssoTechListFromCat($assocom=null) {
		static $assoTechListFromCat;

		if (is_null($assoTechListFromCat)) {
			// On récupère la liste des Tecos dans la bdd
			$assoTechQuery = "".
			"SELECT DISTINCT AssoTech AS Name ".
			"FROM Cat ".
			"ORDER BY AssoTech;";
			$assoTechResult = mysql_load_balanced_query($assoTechQuery);
			while ($assoTech = mysql_fetch_object($assoTechResult)) {
				$assoTechList[] = $assoTech;
			}
		}

		return $assoTechList;
	}

	/**
	 * Retourne une liste des options pour le select des Tecos.
	 * Possibilté de selectionner les techos sur leur ID dans Cat pour que la liste soit a jour
	 * par rapport au techos associé sur les comm press
	 *
	 * @param string $currentTecos Le Tecos en cours (sélectionné)
	 * @param string $topEmptyChoiceLabel Label du choix vide en tête de liste (-- par défaut)
	 * @param int $indentLevel Niveau d'indentation du code html
	 */
	static function getAssoTechOptions($currentTecos=null, $topEmptyChoiceLabel='--', $indentLevel=7, $fromCat=false, $choixSupplementaire=array()) {
		$optionString = "\n".str_repeat(' ', $indentLevel*4).'<option value="">'.$topEmptyChoiceLabel.'</option>'."\n";
		foreach($choixSupplementaire as $k=>$v){
            $selected = '';
            if ($currentTecos === $k) {
                $selected = ' selected="selected"';
            }

            $optionString.= "\n" . str_repeat(' ', $indentLevel * 4)
                    . '<option value="' . $k . '" ' . $selected . '>'
                    . $v . '</option>' . "\n";
        }
		if($fromCat!==false)
			$tecosList = LibAssoTech::getAssoTechListFromCat();
		else
			$tecosList = LibAssoTech::getAssoTechList();
		$firstLine = true;

        if ($tecosList) {
            foreach ($tecosList as $tecos) {
                if(!is_null($tecos->Name)){
                    $oneOption = '<option value="' . $tecos->Name . '"';
                    if (mb_strtolower($tecos->Name, PROJECT_CHARSET) == mb_strtolower($currentTecos, PROJECT_CHARSET)) {
                        $oneOption .= ' selected="selected"';
                    }
                    $oneOption .= '>' . $tecos->Name . '</option>' . "\n";
                    // formatage de l'output
                    $optionString .=  str_repeat(' ', $indentLevel*4) . $oneOption;
                }
            }
        }
		return $optionString;
	}

	/**
	 * Retourne une liste des commerciaux présents dans SignaturesVE en tant que commercial
	 * @return array la liste des noms classé par ordre alphabétique
	 */
	static function getAssoComList() {
		$assoComList = LibAssoTech::$assoComList;
		if(!$assoComList) {
			// On récupère la liste des Tecos dans la bdd
			$q = '	SELECT ID
					FROM   common.SignatureVE
					WHERE  Profil="commercial" OR Profil="commercial fidelisateur"
					ORDER BY ID';
			$r = mysql_load_balanced_query($q);
			while ($lig=mysql_fetch_assoc($r)) $assoComList[] = $lig['ID'];
			LibAssoTech::$assoComList = $assoComList;
		}
		return $assoComList;
	}

	static function getAssoComOptions($current=false, $choixSupplementaire=array()) {

		$out = '';
		if(count($choixSupplementaire)){
			foreach($choixSupplementaire as $k=>$v){
				$sel = (mb_strtolower($k, PROJECT_CHARSET) == mb_strtolower($current, PROJECT_CHARSET)) ? 'selected="selected"' : '';
				$out.= '
				<option value="'.$k.'" '.$sel.'>'.$v.'</option>';
			}
		}
		$assoComs = LibAssoTech::getAssoComList();
		if($assoComs && count($assoComs)){
			foreach($assoComs as $assoCom){
				$sel = (mb_strtolower($assoCom, PROJECT_CHARSET) == mb_strtolower($current, PROJECT_CHARSET)) ? 'selected="selected"' : '';
				$out.= '<option value="'.$assoCom.'" '.$sel.'>'.$assoCom.'</option>' . "\n";
			}
		}
		return $out;
	}
	/**
	 * Retourne le nombre de commercial de type $type
	 * @return int nombre de commercial
	 */
	static function getNbSignatureByType($type) {
		// On récupère la liste des Tecos dans la bdd
		$q = '	SELECT count(ID) as nb
				FROM   common.SignatureVE
				WHERE  Profil="'.$type.'"';
		$r = mysql_load_balanced_query($q);
		if($r && $lig=mysql_fetch_assoc($r)) return $lig['nb'];
		return 0;
	}

}
?>
