<?php

/**
* @theme Fiche Societe
* @theme : listing des categories - souscat pour les produits d'une societe
*
* @param : $s = ID de la société
* @param : langue de la liste : $langue
* recherche les catégories dans lesquelles sont tous les produits de la societe $s
*
*/

include("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_Requete.php");

require_once VE_COMMONS_CONFIG_PATH . "/enums/ContentNumberTypeEnum.class.php";
?>
<LINK rel="stylesheet" href="FicheSociete_Style.css" type="text/css">
<CENTER>
<H3>Liste des catégories pour les produits de la fiche <?=$s?></H3>
<?php
//recupere la liste des produits de $s

$numberType = ContentNumberTypeEnum::SINGULAR;

$request="
    SELECT DefinitionLight.content, Produit.scenarioId
    FROM Produit
    INNER JOIN DefinitionLight ON DefinitionLight.scenarioId = Produit.scenarioId
        AND DefinitionLight.language = '".$langue."'
        AND DefinitionLight.numberType IN('".$numberType."')
    WHERE RefSociete = ".$s."
    UNION
    SELECT DefinitionLight.content, ModifProduitStand.scenarioId
    FROM ModifProduitStand
    INNER JOIN DefinitionLight ON DefinitionLight.scenarioId = ModifProduitStand.scenarioId
        AND DefinitionLight.language = '".$langue."'
        AND DefinitionLight.numberType IN('".$numberType."')
    WHERE RefSociete =".$s;

$resultDefinition = mysql_load_balanced_cache_query($request);

while ($rows_liste = mysql_fetch_assoc($resultDefinition)) {

    $libellekw = $rows_liste["content"];

    $scenarioId = $rows_liste['scenarioId'];

    $request = "
        select LienCatSousCat.RefSousCat , LienCatSousCat.RefCat
        from Produit
        INNER JOIN ScenarioSubCat ON ScenarioSubCat.scenarioId = Produit.scenarioId
        INNER JOIN LienCatSousCat ON LienCatSousCat.RefSousCat = ScenarioSubCat.subCatId
        WHERE Produit.scenarioId = ".$scenarioId;
    $resultLienSousCat = mysql_load_balanced_cache_query($request);
    $cat_sel = array();
	$souscat_sel = array();
	$tab_asso = array();

    while ($rows_sousCat = mysql_fetch_assoc($resultLienSousCat)) {
        $cat_sel[] = $rows_sousCat["RefCat"];
		$souscat_sel[] = $rows_sousCat["RefSousCat"];

    }
    ?>

	<CENTER>
	<TABLE width="600">
	<TR>
	<TD colspan="2" align="center">
	- <?=$libellekw?>
	</TD>
	</TR>
	<?php
	$supprimer = false;
	include("FicheSociete_RegroupeSousCat.php");
	?>
	</TABLE>
	<BR>
	<BR>
	<?php

}
?>
