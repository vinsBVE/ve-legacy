<?php
/**
 *
 * @addtotheme detection_derive detection des derives
 * Ajouter la requête suivante à la liste des requetes auto dans l'interface de détection de dérives.
 *
 */

$ID = 201;
$countError = 0;
?>
<html>
        <head>
            <title>Détecter dérives - Doublon PDF</title>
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
    p.PDFStatus as pdfStatus,
    p.IDSociete as idSociete,
    s.PWD,
    p.ID,
    p.Langue,
    count(p.IDSociete) AS nbPDF,
    p.Title,
    p.Pages,
    p.DateUploadPDF,
    archived
FROM
    PDF p,
    Societe s
WHERE
    p.PDFStatus = \'OK\'
AND p.IDSociete = s.ID
AND s.StatutCom > 0
GROUP BY
    p.IDSociete, p.Langue, p.Title, p.Name
HAVING nbPDF > 1;';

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
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?=$ID?>'),2);return false;">Statut</th>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?=$ID?>'),4);return false;">idPDF</th>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?=$ID?>'),5);return false;">Langue</th>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?=$ID?>'),6);return false;">Nb doublon</th>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?=$ID?>'),7);return false;">Titre</th>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?=$ID?>'),8);return false;">Nb pages</th>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?=$ID?>'),9);return false;">Date MAJ</th>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?=$ID?>'),10);return false;">Archivé</th>
            </tr>
        </thead>
        <tbody>
<?php
    $listeId = array();
    while ($lig = mysql_fetch_assoc($res)) {
        $urlPath = 'https://' . make_url_site(mb_strtolower($lig['Langue'], PROJECT_CHARSET));

?>
            <tr id="soc_<?=$lig["id"]?>">
                <td style="cursor:pointer"><a href="<?=$urlPath?>/restricted/PDFList.php?s=<?=$lig['idSociete']?>&w=<?=$lig['PWD']?>&droit=commercial" target="_blank" ><?=$lig['idSociete']?></a></td>
                <td style="cursor:pointer"><?=$lig['pdfStatus']?></td>
                <td style="cursor:pointer"><?=$lig['ID']?></td>
                <td style="cursor:pointer"><?=$lig['Langue']?></td>
                <td style="cursor:pointer"><?=$lig['nbPDF']?></td>
                <td style="cursor:pointer"><?=$lig['Title']?></td>
                <td style="cursor:pointer"><?=$lig['Pages']?></td>
                <td style="cursor:pointer"><?=$lig['DateUploadPDF']?></td>
                <td style="cursor:pointer"><?=$lig['archived']?></td>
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
