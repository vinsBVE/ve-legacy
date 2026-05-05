<?php
global $__GLOB__;
if(!isset($SITE_NAME)){
    $SITE_NAME=$__GLOB__->SITE_NAME();
}
include_once Application::getPathBeginning() . '/restricted/FicheSociete_TabLangues.php';
include_once Application::getPathBeginning() . '/restricted/FicheSociete_KWRef.func.php';
include_once Application::getPathBeginning() . '/scripts/SQLFunc.inc.php';

if (!function_exists("recup_categories")) {
    /**
     * Récupere la liste des catégories
     */
    function recup_categories($verrouille=true, $visibilite=false,$idcat=false){
		$conditionsTab = array();
        if($verrouille) $verrouille = ' AND Verrouille != "1"';
        if($visibilite) $visibilite = ' AND (`Cat`.`Visibilite` & '.$visibilite.' > 0)';
        if($idcat) $idcat= ' AND (`Cat`.`IDGroupe` = '.$idcat.')';
        $where = $verrouille.$visibilite.$idcat;
        $requete_cat = "SELECT * FROM Cat WHERE 1 ".$where." ORDER BY Ordre ASC";
        $resultat_cat = mysql_load_balanced_query($requete_cat);
        return $resultat_cat;
    }

    /**
     * Retourne le résultat de la requête permettant de récupérer la liste des groupes (univers pour VE)
     */
    function recup_groupe(){
        $requete_groupe_cat = "SELECT * FROM GroupeCat ORDER BY Ordre ASC";
        $resultat_groupe_cat = mysql_load_balanced_query($requete_groupe_cat);
        return $resultat_groupe_cat;
    }

    function recup_label_cat($ID_cat,$langue){
        $sql_cat = "SELECT Cat".$langue." As CatXX FROM Cat WHERE ID='$ID_cat'";
        $res_cat = mysql_load_balanced_query($sql_cat);
        $rows_cat = mysql_fetch_array($res_cat);
        $label = $rows_cat["CatXX"];
        return $label;
    }

    function recup_label_souscat($ID_cat,$langue){
        $sql_cat = "SELECT SubCat".$langue." As SubCatXX FROM SousCat WHERE ID='$ID_cat'";
        $res_cat = mysql_load_balanced_query($sql_cat);
        $rows_cat = mysql_fetch_array($res_cat);
        $label = $rows_cat["SubCatXX"];
        return $label;
    }

}

if (!function_exists("nettoyage_Facture_NbProd")) {
	/**
	 * nettoyage du champs NbProd de la tablea Facture:
	 * formats acceptés: un nombre, deux nombres séparés d'un tiret, ou d'un x, ou d'un espace
	 * tout autre caractère est impitoyablement éliminé
	 */
	function nettoyage_Facture_NbProd($txt){
		$txt = trim($txt);
		//on supprime tout sauf: les chiffres, les tiret, les x et les espace
		$txt = preg_replace("/[^0-9-x ]/", '', $txt);
		$txt = trim($txt);
		$txt = preg_replace("/[-x ]/", '-', $txt);
		$tabTmp = explode('-', $txt);
		$txt = max($tabTmp);
		if($txt=='') $txt = 0;
		return $txt;
	}
}

?>