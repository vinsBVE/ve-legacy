<?php
include_once Application::getPathBeginning() . "/private/statutcom.inc.php";

//fonctions utiles ////////////////////////////////////////////////////////////////////////
function getIdStatut($s){
	$req = 'SELECT StatutCom FROM Societe WHERE ID = ' . (int)$s . ';';
	$rep = mysql_load_balanced_query($req);
	$lig = mysql_fetch_assoc($rep);
	return $lig['StatutCom'];
}

function getLibelleStatut($s){
	global $StatutCom2Txt;
	return $StatutCom2Txt[getIdStatut($s)];
}

//statut Abonne ////////////////////////////////////////////////////////////////////////
/**
 * Retourne vrai ssi la société est
 * en statut Abonne
 *
 * @param int $s ID de la société
 * @return boolean vrai ssi la société est en Abonne
 */
function isAbonne($s){
	return isStatutAbonne(getIdStatut($s));
}
/**
 * Retourne vrai ssi le statut est AbonneBranding
 *
 * @param int $stt statut de la société
 * @return boolean vrai ssi le statut correspond à AbonneBranding
 */
function isStatutAbonne($stt){
	return ( ($stt=='3') || ($stt=='-3') );
}

/**
 * Retourne un morceau de SQL a mettre dans une clause where pour sélectionner les sociétés
 * en statut Abonne
 *
 * @param Boolean $bool TRUE si on veux les Abonne, FALSE si on veux les non Abonne
 * @param string $complement Complément de valeur statutCom à vérifier.
 * @return string Un bout de SQL avec une fonction IN à insérer dans une clause WHERE
 */
function sqlAbonne($bool,$complement=""){
	if ($complement!='') $complement = ', '.$complement;
	return ' Societe.StatutCom '.($bool ? '' : 'not ').'in (3,-3'.$complement.') ';
}

//statut AbonneBranding ////////////////////////////////////////////////////////////////////////
/**
 * Retourne vrai ssi la société est
 * en statut AbonneBranding
 *
 * @param int $s ID de la société
 * @return boolean vrai ssi la société est en AbonneBranding
 */
function isAbonneBranding($s){
	return isStatutAbonneBranding(getIdStatut($s));
}
/**
 * Retourne vrai ssi le statut est AbonneBranding
 *
 * @param int $stt statut de la société
 * @return boolean vrai ssi le statut correspond à AbonneBranding
 */
function isStatutAbonneBranding($stt){
	return ( ($stt=='13') || ($stt=='-13') );
}

/**
 * Retourne un morceau de SQL a mettre dans une clause where pour sélectionner les sociétés
 * en statut AbonneBranding
 *
 * @param Boolean $bool TRUE si on veux les AbonneBranding, FALSE si on veux les non AbonneBranding
 * @param string $complement Complément de valeur statutCom à vérifier.
 * @return string Un bout de SQL avec une fonction IN à insérer dans une clause WHERE
 */
function sqlAbonneBranding($bool,$complement=""){
	if ($complement!='') $complement = ', '.$complement;
	return ' Societe.StatutCom '.($bool ? '' : 'not ').'in (13,-13'.$complement.') ';
}


//statut EssaiDefinitif ////////////////////////////////////////////////////////////////////////
/**
 * Retourne vrai ssi la société est
 * en statut EssaiDefinitif
 *
 * @param int $s ID de la société
 * @return boolean vrai ssi la société est en EssaiDefinitif
 */
function isEssaiDefinitif($s){
	return isStatutEssaiDefinitif(getIdStatut($s));
}
/**
 * Retourne vrai ssi le statut est EssaiDefinitif
 *
 * @param int $stt statut
 * @return boolean vrai ssi le statut correspond à EssaiDefinitif
 */
function isStatutEssaiDefinitif($stt){
	return ( ($stt=='14') || ($stt=='-14') );
}

/**
 * Retourne un morceau de SQL a mettre dans une clause where pour sélectionner les sociétés
 * en statut EssaiDefinitif
 *
 * @param Boolean $bool TRUE si on veux les EssaiDefinitif, FALSE si on veux les non EssaiDefinitif
 * @param string $complement Complément de valeur statutCom à vérifier.
 * @return string Un bout de SQL avec une fonction IN à insérer dans une clause WHERE
 */
function sqlEssaiDefinitif($bool,$complement=""){
	if ($complement!='') $complement = ', '.$complement;
	return ' Societe.StatutCom '.($bool ? '' : 'not ').'in (14,-14'.$complement.') ';
}

function getJsPopupModifInterdite($s, $l){
//ATTENTION ! ne pas mettre de saut de ligne ni de guillemets ici: utilisation dans des onclick="" et autres
	return 'var w=window.open(\'/restricted/popup_modifInterdite.php?type=modifInterdite&l='.$l.'&s='.$s.'\', \'popup\', \'status=0, scrollbars=no, resizable=1,\'+centered_param(500,175));w.focus();';
}

function getJsPopupRestrictedAccess($s, $l){
//ATTENTION ! ne pas mettre de saut de ligne ni de guillemets ici: utilisation dans des onclick="" et autres
	return 'var w=window.open(\'/restricted/restricted_access.php?l='.$l.'&s='.$s.'\', \'popup\', \'status=0, scrollbars=no, resizable=1,\'+centered_param(920,400));w.focus();';
}

function getJsPopupNbMaxProdAtteint($l, $s, $nbDef, $idDico){
//ATTENTION ! ne pas mettre de saut de ligne ni de guillemets ici: utilisation dans des onclick="" et autres
	return 'var w=window.open(\'/restricted/popup_modifInterdite.php?type=nbMaxProdAtteint&idDico='.$idDico.'&l='.$l.'&s='.$s.'&nbDef='.$nbDef.'\', \'popup\', \'status=0, scrollbars=no, resizable=1,\'+centered_param(500,175));w.focus();';
}


?>
