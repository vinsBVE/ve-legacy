<?php
include "/home/dirind/www/" . $SITE_NAME . "/scripts/load_balancer.php";
include "/home/dirind/www/" . $SITE_NAME . "/restricted/FicheSociete_Requete.php";
include_once "/home/dirind/www/" . $SITE_NAME . "/restricted/FicheSociete_DroitDI.php";

/**
* @addtotheme FicheSociete
* Affiche la liste des catégories dans lequel est situé le produit passé en parametre
*
* @param $droit
* @param $prod id du produit pour lequel on veut la liste des catégories dans lequel il est!!
* @param $langue
*
*/
if(!$droit){
	$ext_table = "";
}
$sql = "SELECT
            scenarioId, RefSousCat
		FROM
            ModifProduitStand
		WHERE
            ID = $prod;";
$res = mysql_load_balanced_cache_query($sql);
// Si il sagit d'une nouvelle definition ou d'un KW suggéré.
if ( mysql_num_rows($res) > 0 ) {
    $objProd = mysql_fetch_object($res);
    if (is_numeric($objProd->RefSousCat)) {
        $sql_recup = "
            SELECT
                DISTINCT SousCat.ID as idsouscat,
                Cat.ID as idcat,
                Cat" . $langue . " as cat,
                SubCat" . $langue . " as souscat
            FROM
                SousCat,
                Cat,
                LienCatSousCat
            WHERE
                LienCatSousCat.RefSousCat = " . $objProd->RefSousCat . "
                AND LienCatSousCat.RefCat = Cat.ID AND LienCatSousCat.RefSousCat = SousCat.ID";
    }

    $scenarioId = $objProd->scenarioId;
    if ($scenarioId) {
        $sql_recup = "
            SELECT
                DISTINCT SousCat.ID as idsouscat,
                Cat.ID as idcat,
                Cat" . $langue . " as cat,
                SubCat" . $langue . " as souscat
            FROM
                SousCat,
                Cat,
                LienCatSousCat,
                ScenarioSubCat
            WHERE
                ScenarioSubCat.scenarioId = " . $scenarioId . "
                AND ScenarioSubCat.subCatId = LienCatSousCat.RefSousCat
                AND LienCatSousCat.RefCat = Cat.ID
                AND LienCatSousCat.RefSousCat = SousCat.ID";
    }
}

if (empty($sql_recup)) {
    $sql_recup = "
        SELECT
            DISTINCT SousCat.ID as idsouscat,
            Cat.ID as idcat,
            Cat" . $langue . " as cat,
            SubCat" . $langue . " as souscat
        FROM
            SousCat,
            Cat,
            LienCatSousCat,
            ScenarioSubCat,
            Produit" . $ext_table . "
        WHERE
            Produit" . $ext_table . ".ID = '" . $prod . "'
            AND Produit" . $ext_table . ".scenarioId = ScenarioSubCat.scenarioId
            AND ScenarioSubCat.subCatId = LienCatSousCat.RefSousCat
            AND LienCatSousCat.RefCat = Cat.ID
            AND LienCatSousCat.RefSousCat = SousCat.ID";
}

$res_recup = mysql_load_balanced_cache_query($sql_recup);
while($rows_recup = mysql_fetch_array($res_recup)){
	$idcat[] = $rows_recup["idcat"];
	$cat[] = $rows_recup["cat"];
	$souscat[] = $rows_recup["souscat"];
	$idsouscat[] = $rows_recup["idsouscat"];
}
?>
<html>
<head>
	<title>Liste des Catégories</title>
	<link rel="stylesheet" href="FicheSociete_Style.css" type="text/css" />
</head>
<body>
	<center>
		<table>
			<tr>
				<td height="50" valign="top" align="center" colspan="2"><font size="4"><b>
			<?php
				if($contexte){
			?>
					List of categories containing this definition
			<?php
				}
				else {
			?>
					Liste des Catégories contenant cette definition
			<?php
				}
			?>
					</b>
					</font>
				</td>
			</tr>
<?php
$nb_cat = count($cat);
for($i=0;$i<$nb_cat;$i++){
	$label_cat[] = recup_label_cat($idcat[$i],$langue);
	$tab_label_souscat[] = recup_label_souscat($idsouscat[$i],$langue);
}
$nb_souscat = count($tab_label_souscat);

$tab_asso = array();
for ($i = 0; $i < $nb_souscat; $i++) {
	$tab_asso[$tab_label_souscat[$i]][] = $label_cat[$i];
}

$num_cle = 0;

$tab_keys = array_keys($tab_asso);
foreach ($tab_asso as $table_souscat){
	$nb_souscat_tab = count($table_souscat);
	for($i = 0; $i<$nb_souscat_tab;$i++){
?>
			<tr>
	<?php
		if($i==0){
	?>
				<td bgcolor="#F3F3F3" align="right"><FONT color="#808080"><?=$table_souscat[$i]?></font></td>
				<td bgcolor="#F3F3F3" align="left" rowspan="<?=$nb_souscat_tab?>">
				<?=$tab_keys[$num_cle]?>
				</td>
	<?php
		}
		else{
	?>
				<td bgcolor="#F3F3F3" align="right"><font color="#808080">
				<?=$table_souscat[$i]?>
				</font>
				</td>
	<?php
		}
	?>
			</tr>
<?php
	}
	$num_cle++;
}
?>
		</table>
	</center>
</body>
</html>
