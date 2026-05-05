<?php
/**
 * @addtotheme detecter_derive deteter derives
 * derive sur les fiche avec statuTech = "En créa-client" amis online
 * 
 */

$ID = 155;
$sql ="SELECT RefFiche,AssoTech FROM Annonceurs WHERE StatuTech = 'En créa-client' AND PublicationWeb = -1";
$requete_derive = $sql;
$res = mysql_load_balanced_query($sql);
$nbRes = mysql_num_rows($res);

if($nbRes == 0){    //tout va bien
    $tout_ok = true;
     ?>
     <table cellspacing=1 cellpadding=3>
    <thead><tr><th colspan=7 align=\"center\">Tout est OK</th></tr></thead>
    </table>
    <?php
}
else{   //on a des societe dans ce statut et qui sont online
	?>
	<table id="tab_result_<?php echo $ID?>">
	   <thead>
	       <tr>
	           <th class="sortcol" onclick="SortableTable.sort($('tab_result_<?php echo $ID?>'),1);return false;">ID Societe</th>
	           <th class="sortcol" onclick="SortableTable.sort($('tab_result_<?php echo $ID?>'),2);return false;">AssoTech</th>
	       </tr>
	   </thead>
	   <tbody>
	<?php
    while($rows = mysql_fetch_assoc($res)){
	   $tout_ok = false;
	   ?>
	   <tr>
	       <td onclick="OuvreAccess('','<?php echo $rows["RefFiche"] ?>')" style="cursor:pointer"><?php echo $rows["RefFiche"] ?></td>
	       <td><?php echo $rows["AssoTech"] ?></td>
	   </tr>
	   <?php
    }
    ?>
        </tbody>
    </table>
    <?php
}
include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php";
?>
