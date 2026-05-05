<?php
/*
 * Créé le 30 avr. 2009 par jeff
 *
 */
if (!$SITE_NAME) {
    $SITE_ID = $argv[1];
    $SITE_NAME = $argv[2];
    include_once "/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php";
}
//on supprime les enregsitrement trop vieux dans AlarmApacheResponseTooSmall, AlarmApacheStatus301OnNews,AlarmApacheStatus301OnPdf
//on ne garde que 2 mois d'historique pour eviter d'avoir des tables trop grosses
//comme les dates sont enregistrées sous forme de varchar on fait un traitement "manuel"
$tabTableToClean = array(
    "AlarmApacheResponseTooSmall",
    "AlarmApacheStatus301OnNews",
    "AlarmApacheStatus301OnPdf"
);
foreach($tabTableToClean as $nomTable){
    $sqlNettoieAlarm = "SELECT ID,DATE FROM ".$nomTable.";";
    $resNettoieAlarm = mysql_load_balanced_query($sqlNettoieAlarm);
    $cpt=0;
    $listID=array();
    while($rowsNettoieAlarm = mysql_fetch_assoc($resNettoieAlarm)){
		$date=date("Y-m-d",strtotime($rowsNettoieAlarm["DATE"]));
		$dateJour = date("Y-m-d",strtotime("-2 month"));
		if($date< $dateJour){
			$listID[]=$rowsNettoieAlarm["ID"];
			if($cpt==100){
				$sqlDelete = "DELETE FROM ".$nomTable." WHERE ID IN (".implode(',',$listID).")";
				$resDelete = mysql_load_balanced_query($sqlDelete);
				$cpt=0;
				$listID=array();
			}
		}
        $cpt++;
    }
}
?>
