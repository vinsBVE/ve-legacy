<?php
/**
 *
 * @addtotheme detection_derive detection des derives
 * Détecte les fiches qui sont sans produits qui n'ont pas de Annonceurs.CatDefSite => elles ne pourront pas être outsourcés car elles ne seront attribuées à aucun outsourceur
 *
 */

$ID = 198;
$countError = 0;
?>
<html>
        <head>
            <title>Détecter dérives - Pas de CatDefSite</title>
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
$requete = "
    SELECT
    Annonceurs.AssoTech,
    Annonceurs.RefFiche,
    Annonceurs.SiteWeb,
    Annonceurs.StatuTech,
    Annonceurs.StatuCom,
    Annonceurs.Source
FROM
    Annonceurs
WHERE
    (
        Annonceurs.StatuTech NOT IN('A juger - Revendeurs', 'Pas à faire', 'Refus total')
        AND Annonceurs.StatuTech NOT LIKE ('A définir%')
    )
    AND (
        Annonceurs.CatDefSite = ''
        OR Annonceurs.CatDefSite IS NULL
    )
    AND Annonceurs.StatuCom <> 'Abandon'
    ORDER BY Annonceurs.AssoTech;";

$requete_derive = $requete;
$res = mysql_load_balanced_query($requete);
$countError = mysql_num_rows($res);

//affichage
if(0 == $countError){
?>
	<table cellspacing="1" cellpadding="3" >
        <thead>
            <tr>
                <th colspan=2>Tout est OK</th>
            </tr>
        </thead>
    </table>
<?php
} else {
?>
	<br/><b><?=$countError?> Résultats </b><br/><br/>
	<table cellspacing="1" cellpadding="3" class="sortable" id="tab_result_<?=$ID?>" >
        <thead>
            <tr>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?=$ID?>'),1);return false;">RefFiche</th>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?=$ID?>'),2);return false;">SiteWeb</th>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?=$ID?>'),3);return false;">StatuTech</th>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?=$ID?>'),4);return false;">StatuCom</th>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?=$ID?>'),5);return false;">Source</th>
            </tr>
        </thead>
        <tbody>
<?php
    $listeId = array();
    while ($lig = mysql_fetch_assoc($res)) {
?>
            <tr id="soc_<?=$lig["id"]?>">
                <td style="cursor:pointer"><?=$lig['RefFiche']?></td>
                <td style="cursor:pointer"><a href="<?=$lig['SiteWeb']?>" taget="_blank" ><?=$lig['SiteWeb']?></a></td>
                <td style="cursor:pointer"><?=$lig['StatuTech']?></td>
                <td style="cursor:pointer"><?=$lig['StatuCom']?></td>
                <td style="cursor:pointer"><?=$lig['Source']?></td>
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
