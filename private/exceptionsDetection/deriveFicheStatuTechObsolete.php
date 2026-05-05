<?php
/**
 * @addtotheme detection_derive detection des derives
 * La date de dernière MAJ sur une fiche "A mettre en ligne" est vieux de plus de 6 mois. On considère que la créa doit être revu avant la mise en ligne..
 */

$ID = 197;
$countError = 0;
?>
<html>
        <head>
            <title>Détecter dérives - "A mettre en ligne" obsolète</title>
            <link rel="StyleSheet" type="text/css" href="detecter_derives.css.php" />
            <link rel="StyleSheet" type="text/css" href="/private/InterfaceAdmin.css.php" />
            <script type="text/javascript" src="/scripts/win_utils.js"></script>
            <script type="text/javascript" src="/restricted/XmlHttpGen.js"></script>
			<script type="text/javascript" src="/restricted/ajax.js"></script>
            <script type="text/vbscript"   src="/restricted/vbs/virtualexpo.vbs.php"></script>
            <?php  include '/home/dirind/www/' . $SITE_NAME . '/private/exceptionsDetection/detecter_derives.js.php';  ?>
            <?php  include '/home/dirind/www/' . $SITE_NAME . '/private/exceptionsDetection/detecter_derives.fun.js.php';  ?>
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
include_once '/home/dirind/www/' . $SITE_NAME . '/private/exceptionsDetection/derive.fun.php';

$requete = '
SELECT
    Annonceurs.RefFiche,
    Annonceurs.AssoComFr,
    Annonceurs.AssoTech,
    Annonceurs.DerniereMAJContenu,
    Annonceurs.Nom4,
    Annonceurs.Email,
    Annonceurs.ConfirResCom,
    Annonceurs.DateDerTel
FROM ' . Application::getSiteId() . '.Cat
RIGHT JOIN '  . Application::getContextBean()->getPrefixDatabaseData() . '.Annonceurs ON Cat.ID = Annonceurs.CatDefSite
WHERE
    Annonceurs.DerniereMAJContenu < \'' . date('Y-m-d H:i:s', mktime(0, 0, 0, date('m')-6, date('d'), date('Y'))) . '\'
    AND Annonceurs.StatuTech = \'A mettre en ligne\'
    AND Cat.Verrouille != \'1\'
ORDER BY Annonceurs.AssoComFr,
    Annonceurs.AssoTech;';

$requete_derive = $requete;
$res = mysql_load_balanced_query($requete);
$countError = mysql_num_rows($res);

if (0 == $countError) {
?>
	<table cellspacing="1" cellpadding="3" >
        <thead>
            <tr>
                <th colspan="2">Tout est OK</th>
            </tr>
        </thead>
    </table>
<?php
} else {
?>
	<br/><b><?=$countError?> Résultats </b><br/><br/>
	<table cellspacing="1" cellpadding="3" class="sortable" id="tab_result_<?php echo $ID?>" >
        <thead>
            <tr>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?php echo $ID?>'),1);return false;">RefFiche</th>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?php echo $ID?>'),2);return false;">AssoComFr</th>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?php echo $ID?>'),3);return false;">AssoTech</th>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?php echo $ID?>'),4);return false;">Dernière MAJ</th>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?php echo $ID?>'),5);return false;">Nom</th>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?php echo $ID?>'),6);return false;">Email</th>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?php echo $ID?>'),7);return false;">Dernière MAJ contact</th>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?php echo $ID?>'),8);return false;">Dernière récup contact</th>
            </tr>
        </thead>
        <tbody>
<?php
	$listeId = array();
	while ($lig=mysql_fetch_assoc($res)) {
?>
            <tr id="soc_<?php echo $lig["id"] ?>" >
                <td><?php echo $lig['RefFiche'] ?></td>
                <td><?php echo $lig['AssoComFr'] ?></td>
                <td><?php echo $lig['AssoTech'] ?></td>
                <td><?php echo $lig['DerniereMAJContenu'] ?></td>
                <td><?php echo $lig['Nom4'] ?></td>
                <td><?php echo $lig['Email'] ?></td>
                <td><?php echo $lig['ConfirResCom'] ?></td>
                <td><?php echo $lig['DateDerTel'] ?></td>
            </tr>
<?php
    }
?>
        </tbody>
	</table>
<?php
}

include '/home/dirind/www/' . $SITE_NAME . '/private/exceptionsDetection/derives_footer.inc.php';
?>
</body>
</html>
