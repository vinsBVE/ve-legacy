<?php
/**
 *
 * @addtotheme detection_derive detection des derives
 * PDF Pas impossible !
 *
 */

$ID = 164;
$countError = 0;
?>
<html>
        <head>
            <title>Détecter dérives - PDF Pas impossible</title>
            <link rel="StyleSheet" type="text/css" href="detecter_derives.css.php" />
            <link rel="StyleSheet" type="text/css" href="/private/InterfaceAdmin.css.php" />
            <script type="text/javascript" src="/scripts/win_utils.js"></script>
            <script type="text/javascript" src="/restricted/XmlHttpGen.js"></script>
			<script type="text/javascript" src="/restricted/ajax.js"></script>
            <script type="text/vbscript"   src="/restricted/vbs/virtualexpo.vbs.php"></script>
            <?php  include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/detecter_derives.js.php";  ?>
            <?php  include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/detecter_derives.fun.js.php";  ?>
            <script language="javascript" type="text/javascript">
                // <![CDATA[
            <?php   include "exceptionsDetection/detecter_derives.fun.js";     ?>
                // ]]>
            </script>
            <script language="javascript" type="text/javascript" >
                // <![CDATA[
                <?php  include "exceptionsDetection/detecter_derives.util.js"; ?>
                // ]]>
            </script>
            <style type="text/css">
                #tab_result_<?=$ID?> td {
                    background-color:#3246C8;
                }

                #tab_result_<?=$ID?> {
                    background-color:#FF9600;
                }
            </style>
        </head>
        <body>
<?php
include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");
$requete = "
SELECT Annonceurs.RefFiche as id, GROUP_CONCAT(ID SEPARATOR ', ') as idPDF, Annonceurs.ServiceImpossiblePDF, Annonceurs.NbDePDF
FROM ".$SITE_ID.".PDF
INNER JOIN Annonceurs ON PDF.IDSociete = Annonceurs.RefFiche
WHERE
(
	(		Annonceurs.ServiceImpossiblePDF Is Not Null
	And Annonceurs.ServiceImpossiblePDF Not Like '0000-00-00 00:00:00'
	And Annonceurs.ServiceImpossiblePDF Not Like ''
	)
AND Annonceurs.NbDePDF>0
)
GROUP BY Annonceurs.RefFiche, Annonceurs.ServiceImpossiblePDF, Annonceurs.NbDePDF
ORDER BY Annonceurs.RefFiche;";

$requete_derive = $requete;
$res = mysql_load_balanced_query($requete);
$countError = mysql_num_rows($res);


//affichage
if(0 == $countError){
?>
	<table cellspacing=1 cellpadding=3>
    <thead><tr><th colspan=2>Tout est OK</th></tr></thead>
    </table>
<?php
}
else{
?>
	<br><b><?=$countError?> Résultats </b><br><br>
	<table cellspacing=1 cellpadding=3 class="sortable" id="tab_result_<?php echo $ID?>">
        <thead>
            <tr>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?php echo $ID?>'),1);return false;">ID Societe</th>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?php echo $ID?>'),2);return false;">ID PDF</th>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?php echo $ID?>'),3);return false;">ServiceImpossiblePDF</th>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?php echo $ID?>'),4);return false;">NbDePDF</th>
            </tr>
        </thead>
        <tbody>
<?php
	$listeId = array();
	while($lig=mysql_fetch_assoc($res)){
		if(!in_array($lig['id'], $listeId)) {
            $listeId[] = $lig['id'];

            // On execute directement la mise à jour sur les PDF posant problème.
            $updateQuery = 'UPDATE Annonceurs SET ServiceImpossiblePDF = NULL WHERE RefFiche = ' . $lig['id'] . ';';
            $updateRes = mysql_load_balanced_query($updateQuery);
        }
?>
		  <tr id="soc_<?php echo $lig["id"] ?>">
		      <td onClick="OuvreAccess('','<?php echo $lig['id'] ?>')" style="cursor:pointer"><?php echo $lig['id'] ?></td>
		      <td onClick="OuvreAccess('','<?php echo $lig['id'] ?>')" style="cursor:pointer"><?php echo $lig['idPDF'] ?></td>
		      <td onClick="OuvreAccess('','<?php echo $lig['id'] ?>')" style="cursor:pointer"><?php echo $lig['ServiceImpossiblePDF'] ?></td>
		      <td onClick="OuvreAccess('','<?php echo $lig['id'] ?>')" style="cursor:pointer"><?php echo $lig['NbDePDF'] ?></td>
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
</body>
</html>
