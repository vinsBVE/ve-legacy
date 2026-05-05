<?php
/**
 * Insertion de la sous-cat à supprimer dans la table SubCatDeleted.
 *
 * @param type $subCatId
 *
  */
function saveSubCat($subCatId) {
    $return = TRUE;
    $sql = "INSERT INTO SubCatDeleted (subCatId) VALUES ('$subCatId')";
    $res = mysql_load_balanced_query($sql);
    $return = $res && $return;

    foreach (Application::getAllLanguage() as $lg) {
        $sql = "INSERT INTO SubCatDeletedLabel (subCatId, language, contentSing, contentPlur) "
                . "SELECT Id, '". $lg ."', SubCat".$lg."Sing, SubCat". $lg ." FROM SousCat WHERE  Id='$subCatId'";
        $res = mysql_load_balanced_query($sql);
        $return = $res && $return;
    }

    $sql = "INSERT into SubCatDeletedConceptTermFeatureValue (subCatId, conceptTermId, featureValueId) "
        . "select sousCat.ID, subCatFilter.conceptTermId, subCatFilterFeatureValue.featureValueId
            from SousCat sousCat
            inner join SubCatFilter subCatFilter on subCatFilter.subCatId = sousCat.id and subCatFilter.subsetType = '1'
            left join SubCatFilterItem subCatFilterItem on subCatFilterItem.subCatFilterId = subCatFilter.id and subCatFilterItem.itemType = 'F'
            left join SubCatFilterFeatureValue subCatFilterFeatureValue on subCatFilterFeatureValue.subCatFilterItemId = subCatFilterItem.id
            where sousCat.ID ='$subCatId'";
    $res = mysql_load_balanced_query($sql);
    $return = $res && $return;

    return $return;
}

/**
 * Fonction de suppression des dépendences de la sous-cat.
 *
 * @param integer $subCatId
 */
function deleteDependencies($subCatId) {

    $res = true;

    /** DS_DealerSubcategory **/
    $sql_delete = "DELETE FROM DS_DealerSubcategory WHERE subcategoryId='$subCatId'";
    $res = $res && mysql_load_balanced_query($sql_delete);

    $sql_delete = "UPDATE DS_UsedProduct set subcategoryId = NULL WHERE subcategoryId='$subCatId'";
    $res = $res && mysql_load_balanced_query($sql_delete);

    /** ScenarioSubCat **/
    $sql_delete = "DELETE FROM ScenarioSubCat WHERE subCatId='$subCatId'";
    $res = $res && mysql_load_balanced_query($sql_delete);

    /** SubCatFilterFeatureValue **/
    $sql_delete = "DELETE v FROM SubCatFilterFeatureValue v
                    INNER JOIN SubCatFilterItem item on item.id = v.subCatFilterItemId
                    INNER JOIN SubCatFilter s on item.subCatFilterId = s.id
                    WHERE s.subCatId = '$subCatId'";
    $res = $res && mysql_load_balanced_query($sql_delete);

    /** SubCatFilterItem **/
    $sql_delete = "DELETE item from  SubCatFilterItem item
                    inner join SubCatFilter s on item.subCatFilterId = s.id
                    where s.subCatId = '$subCatId'";
    $res = $res && mysql_load_balanced_query($sql_delete);

    /** SubCatFilter **/
    $sql_delete = "DELETE FROM SubCatFilter where subCatId ='$subCatId'";
    $res = $res && mysql_load_balanced_query($sql_delete);

    /** SousCat **/
    $sql_delete = "DELETE FROM SousCat WHERE ID='$subCatId'";
    $res = $res && mysql_load_balanced_query($sql_delete);

    $sql_update = "UPDATE SEO_SubCatKwRefLink SET subCatDeleted = 1 WHERE subCatId ='$subCatId'";
    $res = $res && mysql_load_balanced_query($sql_update);

    return $res;
}

//si on spécifie une cat => delete juste le lien avec cette cat sinon efface sous cat et  tous les liens avec cette sous cat
if($cat) {
	$nb_souscat = count($souscat);
	for($i=0;$i<$nb_souscat;$i++){
		$sql_delete_lien = "DELETE FROM LienCatSousCat WHERE LinkID = '".$id_lien[$i]."'";
		$res_delete_lien = mysql_load_balanced_query($sql_delete_lien);
		echo $sql_delete_lien."<br>";
		//regarde si il reste des liens entre cette sous cat et au moins une cat: si oui on kla garde sinon on delete la souscat
		$sql_nb = "SELECT count(RefSousCat) as nb FROM LienCatSousCat WHERE RefSousCat='$souscat[$i]'";
		echo $sql_nb."<br>";
		$res_nb = mysql_load_balanced_query($sql_nb);
		$rows_liens = mysql_fetch_array($res_nb);
		$nb_liens = $rows_liens["nb"];
		if($nb_liens == 0){
                        // Début de la suppression de la sous-cat et de son insertion dans la table SubCatDeleted.
                        mysql_query("START TRANSACTION");
                        $res = saveSubCat($souscat[$i]);

                        $res = $res && deleteDependencies($souscat[$i]);

                        if($res) {
                            mysql_query("COMMIT");
                        }
                        else {
                            mysql_query("ROLLBACK");
                        }

			echo $sql_delete."<br>";
			$sql_delete_linkSubCatKW = "DELETE FROM ScenarioSubCat WHERE ScenarioSubCat.subCatId = '$souscat[$i]';";
			$res_delete_linkSubCatKW = mysql_load_balanced_query($sql_delete_linkSubCatKW);
			echo $sql_delete_linkSubCatKW."<br>";
			exec("rm -f ".Application::getPathBeginning()."/cache_".Application::getSiteId()."/ElementSubCategoryProducts/De/e/d/ElementSubCategory_".$souscat[$i]."_De.inc.php");
			exec("rm -f ".Application::getPathBeginning()."/cache_".Application::getSiteId()."/ElementSubCategoryProducts/En/n/e/ElementSubCategory_".$souscat[$i]."_En.inc.php");
			exec("rm -f ".Application::getPathBeginning()."/cache_".Application::getSiteId()."/ElementSubCategoryProducts/Es/s/e/ElementSubCategory_".$souscat[$i]."_Es.inc.php");
			exec("rm -f ".Application::getPathBeginning()."/cache_".Application::getSiteId()."/ElementSubCategoryProducts/Fr/r/f/ElementSubCategory_".$souscat[$i]."_Fr.inc.php");
			exec("rm -f ".Application::getPathBeginning()."/cache_".Application::getSiteId()."/ElementSubCategoryProducts/It/t/i/ElementSubCategory_".$souscat[$i]."_It.inc.php");
		}
	}
}
else if($souscat) {
	$nb_souscat = count($souscat);
	for($i=0;$i<$nb_souscat;$i++){
                saveSubCat($souscat[$i]);
		$sql_delete = "DELETE FROM SousCat WHERE ID='$souscat[$i]'";
		$res_delete = mysql_load_balanced_query($sql_delete);
		echo $sql_delete."<br>";
		$sql_delete_lien = "DELETE FROM LienCatSousCat WHERE RefSousCat='$souscat[$i]'";
		$sql_delete_lien = mysql_load_balanced_query($sql_delete_lien);
		echo $sql_delete_lien."<br>";
		$sql_delete_linkSubCatKW = "DELETE FROM ScenarioSubCat WHERE ScenarioSubCat.subCatId = '$souscat[$i]';";
		$res_delete_linkSubCatKW = mysql_load_balanced_query($sql_delete_linkSubCatKW);
		echo $sql_delete_linkSubCatKW."<br>";
		exec("rm -f ".Application::getPathBeginning()."/cache_".Application::getSiteId()."/ElementSubCategoryProducts/De/e/d/ElementSubCategory_".$souscat[$i]."_De.inc.php");
		exec("rm -f ".Application::getPathBeginning()."/cache_".Application::getSiteId()."/ElementSubCategoryProducts/En/n/e/ElementSubCategory_".$souscat[$i]."_En.inc.php");
		exec("rm -f ".Application::getPathBeginning()."/cache_".Application::getSiteId()."/ElementSubCategoryProducts/Es/s/e/ElementSubCategory_".$souscat[$i]."_Es.inc.php");
		exec("rm -f ".Application::getPathBeginning()."/cache_".Application::getSiteId()."/ElementSubCategoryProducts/Fr/r/f/ElementSubCategory_".$souscat[$i]."_Fr.inc.php");
		exec("rm -f ".Application::getPathBeginning()."/cache_".Application::getSiteId()."/ElementSubCategoryProducts/It/t/i/ElementSubCategory_".$souscat[$i]."_It.inc.php");
	}
}
?>
<script language="javascript">
if(window.opener){
	window.opener.location.reload();
}
if(window.opener.window.opener){
	window.opener.window.opener.location.reload();
}
window.close();
</script>
