<?php
/**
 *
 * @addtotheme detection_derive detection des derives
 * Decalage longueur mot singulier pluriel
 *
 */


$ID = 161;
$countError = 0;
?>
<html>
        <head>
            <title>Détecter dérives - Decalage longueur mot singulier pluriel</title>
            <link rel="StyleSheet" type="text/css" href="detecter_derives.css.php" />
            <link rel="StyleSheet" type="text/css" href="/private/InterfaceAdmin.css.php" />
            <script type="text/javascript" src="/scripts/win_utils.js"></script>
            <script type="text/javascript" src="/restricted/XmlHttpGen.js"></script>
			<script type="text/javascript" src="/restricted/ajax.js"></script>
            <script type="text/vbscript"   src="/restricted/vbs/virtualexpo.vbs.php"></script>
            <?  include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/detecter_derives.js.php";  ?>
            <?  include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/detecter_derives.fun.js.php";  ?>
            <script language="javascript" type="text/javascript">
                // <![CDATA[
            <?   include "exceptionsDetection/detecter_derives.fun.js";     ?>
                // ]]>
            </script>
            <script language="javascript" type="text/javascript" >
                // <![CDATA[
                <?  include "exceptionsDetection/detecter_derives.util.js"; ?>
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
SELECT ID as id, CHAR_LENGTH(DePl) as lenP, CHAR_LENGTH(DeSing) as lenS, abs(CHAR_LENGTH(DeSing)-CHAR_LENGTH(DePl)) as diff, DeSing, DePl
FROM KWRef
WHERE DePl<>'-'
  AND abs(CHAR_LENGTH(DeSing)-CHAR_LENGTH(DePl)) > 4
ORDER BY diff DESC
";
$requete_derive = $requete;
$res = mysql_load_balanced_query($requete);
$countError = mysql_num_rows($res);

//affichage
if (0 == $countError) {
	//tout est ok
	$tout_ok = true;
	?>
	<table cellspacing=1 cellpadding=3>
    <thead><tr><th colspan=2>Tout est OK</th></tr></thead>
    </table>
    <?php
} else {
	?>
	<br><b><?=$countError?> Résultats </b><br><br>
	<table cellspacing=1 cellpadding=3 class="sortable" id="tab_result_<?php echo $ID?>">
        <thead>
            <tr>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?php echo $ID?>'),1);return false;">ID KWRef</th>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?php echo $ID?>'),2);return false;">long. Sing</th>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?php echo $ID?>'),3);return false;">Singulier</th>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?php echo $ID?>'),4);return false;">long. Plur</th>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?php echo $ID?>'),5);return false;">Pluriel</th>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?php echo $ID?>'),6);return false;">Différence</th>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?php echo $ID?>'),7);return false;">Action</th>

            </tr>
        </thead>
        <tbody>
	<?php
	while($lig=mysql_fetch_assoc($res)){
		?>
		  <tr id="soc_<?php echo $lig["id"] ?>">
		      <td onClick="OuvreAccess('','<?php echo $lig['id'] ?>')" style="cursor:pointer"><?php echo $lig['id'] ?></td>
		      <td onClick="OuvreAccess('','<?php echo $lig['id'] ?>')" style="cursor:pointer"><?php echo $lig['lenS'] ?></td>
		      <td onClick="OuvreAccess('','<?php echo $lig['id'] ?>')" style="cursor:pointer"><?php echo $lig['DeSing'] ?></td>
		      <td onClick="OuvreAccess('','<?php echo $lig['id'] ?>')" style="cursor:pointer"><?php echo $lig['lenP'] ?></td>
		      <td onClick="OuvreAccess('','<?php echo $lig['id'] ?>')" style="cursor:pointer"><?php echo $lig['DePl'] ?></td>
		      <td onClick="OuvreAccess('','<?php echo $lig['id'] ?>')" style="cursor:pointer"><?php echo $lig['diff'] ?></td>
		      <td>
              	<input 	type="button"
                		value="GO"
                        onclick="go_to_kwref('<?php echo $lig['id'] ?>', false);"
                        >
              </td>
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
