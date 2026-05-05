<?php
$debug=false;
$sql = "SELECT COUNT(f.UrlFormulaire), f.UrlFormulaire, f.IDSociete, GROUP_CONCAT(f.ID) AS fid_group, a.TypeFormulaire
		FROM `FormulaireClientLiaison` f, `AssoFormulaireClientType` a
		WHERE f.ID = a.RefFormulaire
		GROUP BY f.UrlFormulaire, f.IDSociete, a.TypeFormulaire HAVING COUNT(*)>1 ORDER BY COUNT(f.UrlFormulaire) DESC";
//echo $sql;
$res = mysql_load_balanced_query($sql);
while($res && $row = mysql_fetch_assoc($res)){
	//var_dump($row);

	$arrID = explode(",", $row['fid_group']);
	sort($arrID);
	$arrID = array_slice($arrID, 1);
	$sql = "DELETE FROM `AssoFormulaireClientType` WHERE RefFormulaire IN (".implode(',', $arrID).") AND TypeFormulaire='".$row['TypeFormulaire']."'";
if($debug)$sql = str_replace('DELETE','SELECT *',$sql);
	echo $sql."<br />";
	$res2 = mysql_load_balanced_query($sql);
	if($debug && $res2){
		echo "to delete:<br/>";
		while($row2=mysql_fetch_assoc($res2)){
			echo var_export($row2, true)."<br/>";
		}
	}

	/* Next, check if the duplicated url is used by other TypeFormulaire. If records returned, it means that this duplicated url is also used by other TypeFormulaire.
	 * Hence, the record in table FormulaireClientLiaison cannot be deleted.
	 */
	$sql = "SELECT * FROM `AssoFormulaireClientType` WHERE RefFormulaire IN (".implode(',', $arrID).") AND TypeFormulaire!='".$row['TypeFormulaire']."'";
	echo $sql."<br />";
	$assoRes = mysql_load_balanced_query($sql);
	if($assoRes && mysql_num_rows($assoRes) == 0){
		$sql = "DELETE FROM `FormulaireClientLiaison` WHERE ID in (".implode(',', $arrID).")";
		echo $sql,"<br/>";
if($debug)$sql = str_replace('DELETE','SELECT *',$sql);
		$res2 = mysql_load_balanced_query($sql);
		if($debug && $res2){
			echo "to delete:<br/>";
			while($row2=mysql_fetch_assoc($res2)){
				echo var_export($row2, true)."<br/>";
			}
		}
	}
	// Reset LinkAnalysed for current company
	$sql = "UPDATE Societe SET LinkAnalysed='0' WHERE ID='".$row['IDSociete']."'";
	echo $sql."<br/>";
	if(!$debug){
		mysql_load_balanced_query($sql);
	}
	//var_dump($arrID);
	echo "<br /><br />==============================================================================================<br /><br />";
}
echo "done<br/>";
?>