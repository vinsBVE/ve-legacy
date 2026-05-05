<?php
/**
* Librairie de fonctions portant sur la table $SITE_LABEL."Donnee.Action co"
*/

function insertActionCo($titreAc, $commentaireAc, $s, $assoCom="n.c.", $valid="0"){

	global $SITE_LABEL;

	//requete Action co
	$synchroQuery = 'INSERT INTO '  . Application::getContextBean()->getPrefixDatabaseData() . '.`Action co`(
						Titre,
						Comentaires ,
						RefFiche ,
						DateActionCo ,
						IdentifCom ,
						Validation
					)
					VALUES (
					"' . addslashes($titreAc) . '",
					"' . addslashes($commentaireAc) .'",
					"' . $s . '",
					DATE_FORMAT(NOW(), "%Y-%m-%d"),
					"' . $assoCom . '",
					'.$valid.');';
	$res = mysql_load_balanced_query($synchroQuery);
	return $res;
}

?>
