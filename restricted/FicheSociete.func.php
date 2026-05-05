<?php
include_once(Application::getPathBeginning()."/restricted/Degrade.func.php");
include_once(Application::getPathBeginning()."/private/statutcom.func.php");

/**
 * getDownGraded() returns html showing the company is downgraded
 * @param int $companyID
 * @param string $password
 * @param array $visitors if null => popup
 * @param string $language
 * @param int $nbVisitors
 * @return HTML
 */
function getDownGraded($companyID,$password,$visitors,$language,$nbVisitors){
	//if( applique_degrade($this->societe['StatutCom']) ){ //!Permissions::getPermission('CAN_UPDATE_BACK_OFFICE', $statut)
	$res_email = mysql_load_balanced_query('
		SELECT
			SignatureVE.email,
			SignatureVE.BOSignatureDetailHTM,
			Societe.PWD,
			Societe.AssoCom,
			Societe.StatutCom,
			Societe.Nom
		FROM
			common.SignatureVE
		INNER JOIN Societe ON Societe.AssoCom = SignatureVE.ID
		WHERE
			Societe.ID="'.$companyID.'"
	');
	$company = mysql_fetch_assoc($res_email);
	if( !$company['email'] ) {
		$email_commercial = "info@".make_fin_url("En");
	}
	else{
		$email_commercial = str_replace("§?web-com?§",make_fin_url("En"),$email_commercial);
	}
	if(abs($company['StatutCom']) == 7 || abs($company['StatutCom']) == 8){
		$html = Translate(1020,$language);
		$html = str_replace("%%nom_societe%%", htmlentities(stripslashes(rawurldecode($company['Nom'])), ENT_QUOTES, PROJECT_CHARSET), $html);
		$html = str_replace("%%email_commercial%%", $email_commercial, $html);
		$html = str_replace("%%Signature%%", $company['BOSignatureDetailHTM'], $html);
		$html = str_replace("%%s%%",$companyID, $html);
		return $html;
	}
	else{
		return showDownGraded($companyID,$password,$company['Nom'],$language,$company['AssoCom'],$visitors,$nbVisitors);
	}
}

/**
* Crée la phrase de statut du client
* @param $statut = champ StatutCom de la fiche
* @param $nb_prod_abo = NbProdAbo dans la fiche : nb de produit pour l'abonnement
* @param $date_fin_abo = date de fin d'abonnement
* @param $l = langue d'affichage de la phrase
* @param $_TEST = 1 si en version test 0 sinon
* @param $tab_data = données en version test
*
* @return string $phrase = phrase a afficher selon le statut
* Appellée par AbstractFicheSociété, MonthlyReport.fun.php
*/
function phrase_statut($statut,$nb_prod_abo,$date_fin_abo,$l,$_TEST=0,$tab_data=array()){

	global $tab_translate_statut;

	if($_TEST){
		$statut = $tab_data["statutcom"];
		$l = $tab_data["langue"];
		$nb_prod_abo = $tab_data["nbProdAbo"];
		$date_fin_abo = $tab_data["dateFinAbo"];
	}

	$phrase = Translate(694,$l);
	$trad_2 = "<br/><b>".Translate($tab_translate_statut[$statut],$l);

	if(preg_match("/§NbProd§/",$trad_2))
		$date = $date_fin_abo;
	else
		$date = "";

	if($date_fin_abo == "0000-00-00" && $nb_prod_abo == 0 && abs($statut) == 3){
	}
	else{
		$phrase .= str_replace("§NbProd§",$nb_prod_abo,$trad_2);
		$phrase .= " ".$date;

	}

	return $phrase;
}


/**
* Construit la signature du commercial
* @param $SocieteAssoCom = commercial associe a la fiche
*
* Appellée par AbstractFicheSociété et ce fichier
*/
function recup_signature($SocieteAssoCom){
	global $SITE_ID;
	// Recherche de la signature et du mail du commercial
	$qqq = "
		SELECT
			email,
			BOSignatureDetailHTM
		FROM
			common.SignatureVE
		WHERE
			ID='".$SocieteAssoCom."'
		LIMIT 1
		";
	$rrr = mysql_load_balanced_query($qqq);
	if( $rrr && mysql_num_rows($rrr)==1){
		$ddd = mysql_fetch_array($rrr, MYSQL_ASSOC);
		$signature_commercial = str_replace("§?ParaMin?§",$SITE_ID,$ddd["BOSignatureDetailHTM"]);
		$signature_commercial = str_replace("§?web-com?§",make_fin_url("En"),$signature_commercial);
		$signature_commercial = str_replace("§?web?§",make_fin_url("En"),$signature_commercial);
	}
	else{
		$qqq = "SELECT
					BOSignatureDetailHTM
				FROM
					common.SignatureVE
				WHERE
					ID='Default'
				LIMIT 1
			";
		$rrr = mysql_load_balanced_query($qqq);
		if( $rrr && mysql_num_rows($rrr)==1){
			$ddd = mysql_fetch_array($rrr, MYSQL_ASSOC);
			//$signature_commercial = $ddd["BOSignatureDetailHTM"];
			$signature_commercial = str_replace("§?ParaMin?§",$SITE_ID,$ddd["BOSignatureDetailHTM"]);
			$signature_commercial = str_replace("§?web-com?§",make_fin_url("En"),$signature_commercial);
			$signature_commercial = str_replace("§?web?§",make_fin_url("En"),$signature_commercial);
		}
	}
	return $signature_commercial;
}

function getTabLangues($l='En'){
	switch($l){
		case 'Fr' 	: return array("Fr","En","De","Es","It"); //break;
		case 'De' 	: return array("De","Fr","En","Es","It"); //break;
		case 'Es' 	: return array("Es","Fr","En","De","It"); //break;
		case 'It' 	: return array("It","Fr","En","De","Es"); //break;
		default		: return array("En","Fr","De","Es","It"); //break;
	}
}
?>
