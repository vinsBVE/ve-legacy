<?php

function getEtatSociete($s){
	//Quel profil a fait la premiere modif sur la societe ?
	$req = "SELECT Profil, Date, firstModifUser
			FROM ModifSocieteStand
			WHERE ID = '".$s."'
			ORDER BY Date ASC
			LIMIT 1";
	$res = mysql_load_balanced_cache_query($req);
	list($profileSocietyModif, $dateSocietyModif, $firstModifUserSoc) = mysql_fetch_array($res);
	$nbModSoc = mysql_num_rows($res);
	//Quel profil a fait la premiere modif sur la societe ?(sans compter les 5 produits vides)
	$req2 = "	SELECT Profil, Date, firstModifUser
				FROM ModifProduitStand
				WHERE RefSociete = '".$s."'
				  AND (		Profil <> 'Automatique'
						OR 	Profil IS NULL)
				  AND firstModifUser != ''
				ORDER BY Date ASC
				LIMIT 1";
	$res2 = mysql_load_balanced_cache_query($req2);
	list($profileProductModif, $dateProductModif, $firstModifUserProd) = mysql_fetch_array($res2);
	$nbModProd = mysql_num_rows($res2);
	//juste, mais reecrire
	if($nbModProd!=0){
		if($nbModSoc!=0) {
			//Modif soc et prod
			if($dateProductModif<$dateSocietyModif) {
				$ppm = $profileProductModif;
				$firstModifUser = $firstModifUserProd;
			}
			else{
				$ppm = $profileSocietyModif;
				$firstModifUser = $firstModifUserSoc;
			}
		}
		else{
			//modif prod
			$ppm = $profileProductModif;
			$firstModifUser = $firstModifUserProd;
		}
	}
	else{
		if($nbModSoc!=0) {
			//Modif soc
			$ppm = $profileSocietyModif;
			$firstModifUser = $firstModifUserSoc;

		}
		else{
			//aucune modif
			$ppm = '';
			$firstModifUser = '';
		}
	}
	//RETURN
	if ($ppm==''){
		return "0__";	//aucune modif societe, et pas de modif de profil=ON sur les prod : 0
	}
	elseif ($ppm=='ON' || $ppm=='INTERNE'){
		return '1_ON_'.$firstModifUser;
		//une modif societe (en profil=ON) ou une modif sur prod(en profil=ON): 1(pave vert)
	}
	else{
		return '2_'.$ppm.'_'.$firstModifUser;
		//S'il y a une modif effectuee avec un autre profil que ON: 2 (pave rouge)
	}
}

function getMessageAvertissement($s,$w){
	$etatSociete = getEtatSociete($s);
	$tabEtat = explode('_',$etatSociete);
	$etat = $tabEtat[0];
	$profilModificateur = $tabEtat[1];
	if($etat=='1'){
		$return = '
			<div style="background-color:green;margin:0px;padding:5px;">
				<a href="/restricted/FicheSocieteComparaison/index.php?s='.$s.'&w='.$w.'&droit=on" target="_blank" style="font-weight:bold;font-size:16;color:yellow;">
					Modifications sur la fiche initiees par VirtualExpo non encore validees ou en ligne.<br/>
					Attention le client est bloque!
				</a>
			</div>';
	}
	elseif($etat=='2'){
		$return = '
			<div style="background-color:red; margin:0px; padding:5px;">
				<a href="/restricted/FicheSocieteComparaison/index.php?s='.$s.'&w='.$w.'&droit=on" target="_blank" style="font-weight:bold;font-size:16;color:yellow;">
					Modifications initiees par un '.$profilModificateur.' non encore validees ou en ligne
				</a>
			</div>';
	}
	else $return = '';
	return $return;
}

/**
 * Retourne le Statut Commercial de la société sous forme numérique
 * @param $s : identifiant de la société
 * @return int le statut commercial de la société
 **/
function getStatutComSociete($s){
	$statut = 0 ;
	// Requete récupérant le Statut Commercial de la société en fonction de son ID
	$req = "SELECT `StatutCom`
			FROM `Societe`
			WHERE `ID`='".$s."';";
	$res = mysql_load_balanced_query($req);
	if($res){
		$row = mysql_fetch_row($res);
		$statut = $row[0];
	}
	return  $statut;

}
?>
