<?php
if($argv[1] && $argv[2]) {
	$SITE_ID = $argv[1];
	$SITE_NAME = $argv[2];
}

include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
/*
$sql = "
SELECT *
FROM `videoProduit` v1
INNER JOIN `videoProduit` v2 ON ( v1.`idProduit` = v2.`idProduit`
AND v1.`langue` = v2.`langue`
AND v1.`typeVideo` = v2.`typeVideo` )
WHERE v1.id != v2.id
AND v1.`statut` = v2.`statut`
AND v1.`verif` = v2.`verif`
AND v1.`extVO` = v2.`extVO`
AND v1.`dureeVO` = v2.`dureeVO`
AND v1.`debitVO` = v2.`debitVO`
AND v1.`audioCodecVO` = v2.`audioCodecVO`
AND v1.`videoCodecVO` = v2.`videoCodecVO`
AND v1.`widthVO` = v2.`widthVO`
AND v1.`heightVO` = v2.`heightVO`
AND v1.`framerateVO` = v2.`framerateVO`
AND v1.`dateMAJ` = v2.`dateMAJ`
AND v1.`dateCrea` = v2.`dateCrea`
AND v1.`profilCrea` = v2.`profilCrea`";
*/

$sql = "
SELECT v1.id as ID1, v2.id as ID2, v1.`idProduit`, v1.`langue`, v1.`typeVideo`
FROM `videoProduit` v1
INNER JOIN `videoProduit` v2 ON ( v1.`idProduit` = v2.`idProduit`
AND v1.`langue` = v2.`langue`
AND v1.`typeVideo` = v2.`typeVideo` )
WHERE v1.id != v2.id
AND v1.`statut` = v2.`statut`
AND v1.`verif` = v2.`verif`
AND v1.`dateMAJ` = v2.`dateMAJ`
AND v1.`dateCrea` = v2.`dateCrea`
AND v1.`profilCrea` = v2.`profilCrea`";

$res = mysql_load_balanced_query($sql);
$tab = array();
if($res){
	echo $sql." => ".mysql_num_rows($res)." resultats \n";
	while($row = mysql_fetch_assoc($res)){
		$tab[$row['idProduit']][] = $row['ID1'];
	}
}
else{
	echo $sql." => ".mysql_error()."\n";
}

$liste_id=array();
foreach($tab as $v => $tab_id){
	for($i=1;$i<count($tab_id);$i++){
		$liste_id[] = $tab_id[$i];
	}
}

if(count($liste_id)){

$sql_delete = "delete from videoProduit WHERE id in (".implode(",",$liste_id).")";
$res = mysql_load_balanced_query($sql_delete);
if(!$res){
	echo $sql_delete." => ".mysql_error()."\n";
}
else{
	echo $sql_delete;
}

}
else{
	echo "pas de doublons :) \n";
}

?>

