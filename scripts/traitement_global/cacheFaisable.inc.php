<?php

/**
 * recupere la liste des variables de l'objet global
 *
 * @param array $ref tableau a analyser
 * @param array $tabRes : tableau dans lequel on mettra le resultat de l'analyse
 * @param int $n : niveau de recursivité
 */
function recupListeElem($ref,$tabRes,$n=0){
    if( is_object($ref) ) {
	    $ref = (array) $ref;
	}
	if( is_array($ref) ) {
	    $tmp = OnlyObj( $ref );
		$n++;
		if( count($tmp) ) {
		    foreach( $tmp as $typ => $valide ) {
				$tabRes[$typ] = $valide;
				if( count($ref[$typ]) ) {
					recupListeElem( $ref[$typ], &$tabRes, $n);
				}
			}
		}
	}
}

/**
 * trie les objets ElementXX et VisuelYYY
 * recupere la valeur de leur ResValide
 *
 * @param array $tab
 * @return array
 */
function OnlyObj($tab) {
	$TabR = array();
	foreach( $tab as $type => $val ) {
		if (mb_strpos($type, "Element", 0, PROJECT_CHARSET)!==false || mb_strpos($type, "Visuel", 0, PROJECT_CHARSET)!==false ) {
			if( is_array($val)) {
			    $arrayKeys = array_keys($val);
			    foreach($arrayKeys as $key){
			        if(is_object($val[$key])){
			            $TabR["Obj".$type."-".$val[$key]->ID] = $val[$key]->getResValide();
			        }
			    }
			}
			elseif(is_object($val)){
	            $TabR["Obj".$type."-".$val->ID] = $val->ResValide->getResValide();
			}
		}
	}
	return $TabR;
}

function isCacheFaisable(){
    global $__GLOB__;
    $listeElem = array();
	recupListeElem($__GLOB__->tabGlobals,&$listeElem);
    $cacheValide = true;
	foreach($listeElem as $obj=>$valide){
	    $cacheValide = $cacheValide && $valide;
	}
	return $cacheValide;
}

?>
