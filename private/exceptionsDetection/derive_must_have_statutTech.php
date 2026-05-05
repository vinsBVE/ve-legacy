<?php
/**
 * @addtotheme detection_derive detection of exceptions
 * Companies must have a statutTech "------"
 * MDZ-2009-06-12
 */
$ID = 171;
$countError = 0;
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
        <head>
            <title>Exception - Companies must have a statutTech "------"</title>
            <link rel="StyleSheet" type="text/css" href="detecter_derives.css.php" />
            <link rel="StyleSheet" type="text/css" href="/private/InterfaceAdmin.css.php" />
            <script type="text/javascript" src="/scripts/win_utils.js"></script>
            <script type="text/javascript" src="/restricted/XmlHttpGen.js"></script>
            <script type="text/vbscript" src="/restricted/vbs/virtualexpo.vbs.php"></script>
<?php
include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/detecter_derives.js.php";
include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/detecter_derives.fun.js.php";
?>
            <script language="javascript" type="text/javascript">
                // <![CDATA[
<?php
include "exceptionsDetection/detecter_derives.fun.js";
?>
                // ]]>
            </script>
            <script language="javascript" type="text/javascript" >
                // <![CDATA[
<?php
include "exceptionsDetection/detecter_derives.util.js";
?>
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

$requete_derive = 'SELECT Annonceurs.RefFiche, Annonceurs.StatuCom, Annonceurs.StatuTech, Annonceurs.PublicationWeb
        FROM ' . Application::getContextBean()->getPrefixDatabaseData() . '.Annonceurs
        WHERE (((Annonceurs.StatuTech) <> "------") AND ((Annonceurs.PublicationWeb)=-1));
        ';

$res = mysql_load_balanced_query($requete_derive);
$countError = mysql_num_rows($res);

if (0 == $countError) {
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
                <th class="sortcol" onclick="SortableTable.sort($('tab_result_<?php echo $ID?>'),1);return false;">IDSociete</th>
                <th class="sortcol" onclick="SortableTable.sort($('tab_result_<?php echo $ID?>'),1);return false;">StatuTech</th>
                <th class="sortcol" onclick="SortableTable.sort($('tab_result_<?php echo $ID?>'),1);return false;">StatuCom</th>
            </tr>
        </thead>
        <tbody>
	<?php
	while($rows = mysql_fetch_assoc($res)){
		?>
		  <tr id="soc_<?php echo $rows["RefFiche"] ?>">
		      <td onclick="OuvreAccess('','<?php echo $rows["RefFiche"] ?>')" style="text-align:center;"><?php echo $rows["RefFiche"] ?> &nbsp&nbsp </td>
		      <td><?php echo $rows["StatuTech"] ?></td>
		      <td><?php echo $rows["StatuCom"] ?></td>
		  </tr>
		<?php
	}
	?>
	</tbody>
	</table>
	<?php
}
$requete_derive = htmlentities($requete_derive, ENT_COMPAT, PROJECT_CHARSET);
include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php";
?>
</body>
</html>
