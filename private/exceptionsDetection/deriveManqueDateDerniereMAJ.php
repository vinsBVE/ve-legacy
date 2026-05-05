<?php
/**
 *
 * @addtotheme detection_derive detection des derives
 * Une fiche filiale doit avoir l'Assofamille de la fiche maison mère. Il doit forcement être différent de la RefFiche.
 *
 */

$ID = 204;
$countError = 0;
?>
<html>
        <head>
            <title>Détecter dérives - Filiale avec RefFiche = AssoFamille</title>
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
        Annonceurs.NomSociete,
        Annonceurs.PublicationWeb,
        Annonceurs.DerniereMAJContenu,
        Annonceurs.StatuTech,
        Annonceurs.NbDeProd,
        logDateAction
    FROM '  . Application::getContextBean()->getPrefixDatabaseData() . '.Annonceurs
    LEFT JOIN (
            SELECT
                max(DateAction) as logDateAction,
                logAA.IDSociete
            FROM ' . $SITE_ID . '.LogActionAnnonceur AS logAA
            WHERE TypeModif = \'Ajout\'
                AND TypeElementModifie = \'ACTION_CO\'
            GROUP BY logAA.IDSociete
        ) logAA ON logAA.IDSociete = Annonceurs.RefFiche
    WHERE
        (( Annonceurs.PublicationWeb = -1
            AND Annonceurs.DerniereMAJContenu IS Null
            ) OR (
            Annonceurs.DerniereMAJContenu IS Null
            AND Annonceurs.StatuTech = \'A mettre en ligne\'
        ))
        AND Annonceurs.NbDeProd != 0;
;';

$requete_derive = $requete;
$res = mysql_load_balanced_query($requete);

$resultArray = array();
while($result = mysql_fetch_assoc($res)){
    $requeteUpdate = '
        UPDATE '  . Application::getContextBean()->getPrefixDatabaseData() . '.Annonceurs
        SET Annonceurs.DerniereMAJContenu = "' . $result['logDateAction'] . '"
        WHERE RefFiche = ' . $result['RefFiche'] . ';';
    $resultatMaj = mysql_load_balanced_query($requeteUpdate);

    if (TRUE === $resultatMaj) {
        $countError++;
    }
    $resultArray[] = $result;
}

//affichage
if (0 === $countError) {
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
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?=$ID?>'),2);return false;">Nom Societe</th>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?=$ID?>'),2);return false;">PublicationWeb</th>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?=$ID?>'),3);return false;">StatuTech</th>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?=$ID?>'),4);return false;">Nb Produits</th>
                <th class="sortcol" onClick="SortableTable.sort($('tab_result_<?=$ID?>'),4);return false;">Date LogAction</th>
            </tr>
        </thead>
        <tbody>
<?php
    $listeId = array();
    foreach ($resultArray as $result) {
        if ($result['PublicationWeb']) {
			$wordingOublicationWeb = 'Offline';
		} else {
			$wordingOublicationWeb = 'Online';
		}
?>
            <tr id="soc_<?=$result["id"]?>">
                <td style="cursor:pointer"><?=$result['RefFiche']?></td>
                <td style="cursor:pointer"><?=$result['NomSociete']?></td>
                <td style="cursor:pointer"><?=$wordingOublicationWeb?></td>
                <td style="cursor:pointer"><?=$result['StatuTech']?></td>
                <td style="cursor:pointer"><?=$result['NbDeProd']?></td>
                <td style="cursor:pointer"><?=$result['logDateAction']?></td>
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
