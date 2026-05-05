<?php
/*
 * CAT20090227
 * Script appelé en Ajax par ExhibitionListAdd.php
 * Ajoute Un Salon
 */
include_once '/home/dirind/www/'.$__GLOB__->SITE_NAME().'/private/salon/libSalon.class.php';
include_once('/home/dirind/www/'.$__GLOB__->SITE_NAME().'/const/salon.const.php');

// On force le typage du paramètre GET `s` afin de se prémunir d'éventuelles tentatives d'injection SQL.
$s = (int)$s;

//identification
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/restricted/restricted_auth.fun.php");
if( !has_right($s,$w,9999) ) {
	die( '0' );
}

//action
if($action=='ajoutSalonEtPaticipation'){
	$libSalon = new libSalon();
	$data = array(	'nomSalon'=>$nomSalon,
					'onlineSalon'=>'-1',
					'zonegeoSalon'=>SALON_ZONEGEO_PAR_DEFAUT,
					'debutSalon'=>$debutSalon,
					'finSalon'=>$finSalon,
					'paysSalon'=>$paysSalon,
					'lienWebEn'=>urldecode($lienWebSalon),
					'villeSalon'=>$villeSalon);
	$idSalon = $libSalon->saveSalon($data, true, true);
	if($idSalon){
		$req = "	INSERT INTO SalonParticipation (idSalon, refSociete,hall,stand) VALUES (".$idSalon.",".$s.",'','')";
		$res = mysql_load_balanced_query( $req );
		if($res) {
			echo 1;
			$profil = isVeUser($w, true); // retourne INTERNE ou CLIENT
			$lang = isset($l) ? $l : '--';
			logAction($s, $profil, 'SALON_CREA', $idSalon, 'AJOUT', 'Création du salon '.$nomSalon, $l);
		}
		else {
			echo 'pb ajout participation ';
		}
	}
	else{
		echo 'pb ajout salon ';
	}
}
else{
	echo 'pb action ';
}
?>
