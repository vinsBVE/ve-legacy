<?php
throw new Exception('LibTableVisite');
class LibTableVisite {

    function __construct() {}

	/**
	 * fonction permettant de generer le nom de la table visite en fonction de l'id societe passé en param
	 *
	 * @param int isdociete
	 *
	 * @return string nom de la table Visite
	 *
	 *
	 */
	static function getNomTableVisite($idSoc, $SITE_ID){

		if (mb_strlen($idSoc, PROJECT_CHARSET) > 4) {
			$numTableVisite= mb_substr($idSoc,-4, NULL, PROJECT_CHARSET);
		}
		else{
			$numTableVisite= sprintf("%04d", $idSoc);
		}

		$numBDVisite= mb_substr($idSoc, -1, NULL, PROJECT_CHARSET);

		$nomTable = "Visites_".$SITE_ID."_".$numBDVisite.".Visites_".$numTableVisite;
		return $nomTable;
	}
}
?>
