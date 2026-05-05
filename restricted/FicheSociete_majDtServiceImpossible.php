<?php
/**
 * Actualise la table Annonceur avec les dates auxquelles on a essayé de se servir des fonction lien idp , idp texte et pdf.
 *	$typeLog sert a connaitre le type d'element a loguer
 */
if($s){
	if(isset($key)){
		switch($key){
			case 'dt_idp_lien' :
				$field = "ServiceImpossibleIDPLien";
				$typeLog = 'IDP_LIEN';
			break;
			case 'dt_idp_text' :
				$field = "ServiceImpossibleIDPTexte";
				$typeLog = 'IDP_TEXT';
			break;
			case 'dt_pdf' :
				$field = "ServiceImpossiblePDF";
				$typeLog = 'PDF';
			break;
			case 'dt_gima' :
				$field = "ServiceImpossibleGima";
				$typeLog = 'PHOTO_PROD';
			break;
			case 'dt_video' :
				$field = "ServiceImpossibleVideo";
				$typeLog = 'VIDEO_PROD';
			break;
			case 'dt_contact_us' :
				$field = "ServiceImpossibleContactUs";
				$typeLog = 'BTN_DEM_TEL';
			break;
			case 'dt_ou' :
				$field = "ServiceImpossibleOuAcheter";
				$typeLog = 'BTN_DEM_OU';
			break;
			
		}
		$val = str_replace(' ', '', $val);
		$valSql = ''; //valeur de la date formatée en sql
		if(empty ($val)) $valSql = 'NULL';
		else{
			$tmp = explode('/', $val);
			if(checkdate($tmp[1], $tmp[0], $tmp[2])){
				$valSql = date("Y-m-d H:i:s", mktime(0,0,0, $tmp[1], $tmp[0], $tmp[2]));
			}
			else{
				echo $tmp[0].' - '.$tmp[1].' - '.$tmp[2]."\n"; // Echec
			}
		}
		if(!empty ($valSql)){
			//Enregistrement
			$sql = '
				UPDATE
					' . Application::getContextBean()->getPrefixDatabaseData() . '.Annonceurs SET '.$field.' = "'.$valSql.'"
				WHERE
					RefFiche = "'.$s.'"';
			if(mysql_load_balanced_query($sql)){
				if( $typeLog != NULL ) {
					if($valSql==(date('Y-m-d').' 00:00:00')){
						logAction($s, 'INTERNE', $typeLog, $s, 'IMPOSSIBLE',  'Impossible de récupérer l\élement '.$typeLog.' pour la société '.$s);
					}
					elseif($valSql=='2020-01-01 00:00:00'){
						logAction($s, 'INTERNE', $typeLog, $s, 'IMPOSSIBLE',  'Le Client ne souhaite pas utiliser le service: '.$typeLog);
					}
				}
				echo 1; // Succès
			}
			else{
				echo "echec de la requète : " . $sql . "\n"; // Echec
				var_dump(mysql_error());
			}
		}
		exit();
	}
}
?>
