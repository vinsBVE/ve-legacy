<?php
/*
 * Created on 30 oct. 08
 *
 * Script appelé en Ajax par ExhibitionList.php
 * Modifie les participation des annonceurs aux salons
 */

// On force le typage du paramètre GET `s` afin de se prémunir d'éventuelles tentatives d'injection SQL.
$s = (int)$s;

$hall= $h;
$stand= $st;
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/restricted/restricted_auth.fun.php");
if( !has_right($s,$w,9999) ) {
	die( '0' );
}
$profil = isVeUser($w, true); // retourne INTERNE ou CLIENT
switch( $action ){
	case 'insert':
	case 'update':
		if($hall && $stand) logAction($s, $profil, 'SALON', $salon, 'MODIFICATION', 'Mise à jour (Hall '.$hall.' - stand '.$stand.')');
	    else logAction($s, $profil, 'SALON', $salon, 'AJOUT', 'Participation au salon');
		$query= "INSERT INTO SalonParticipation (idSalon, refSociete, hall, stand) VALUES (".$salon.",".$s.",'".$hall."', '".$stand."') ON DUPLICATE KEY UPDATE hall='".$hall."', stand='".$stand."'";
		break;
	case 'delete':
	    logAction($s, $profil, 'SALON', $salon, 'SUPPRESSION', 'Suppression de participation au salon');
		$query= "DELETE FROM SalonParticipation WHERE idSalon=".$salon." AND refSociete=".$s;
		break;
	case 'confirm':
		logAction($s, $profil, 'SALON', $salon, 'MODIFICATION', 'Mise à jour (Hall '.$hall.' - stand '.$stand.')');
		$query= "UPDATE SalonParticipation SET confirmOK='".$confirmOK."',hall='".$hall."',stand='".$stand."' WHERE idSalon=".$salon." AND refSociete=".$s;
		break;
}
$res= mysql_load_balanced_query( $query );
if( !$res ) {
	die( '0' );
}
die( '1' );
?>
