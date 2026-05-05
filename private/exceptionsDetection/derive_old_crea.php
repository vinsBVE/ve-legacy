<?php
/**
 * @addtotheme detection_derives detection des derives
 * @section 210_old_crea 210 En créa client depuis plus d?un an
 *
 * - fichier : derive_old_crea.php
 *
 * - commentaire :
 * StatuTech = 'En créa-client' et ConfirResCom < DATE_SUB(CURDATE(), INTERVAL 365 DAY)
 *
 * - sql :
 * SELECT
 *      Annonceurs.RefFiche,
 *      Annonceurs.AssoComFr,
 *      Annonceurs.ConfirResCom
 * FROM
 *      Annonceurs
 * WHERE
 *      ((Annonceurs.StatuTech)='En créa-client')
 *      AND (Annonceurs.ConfirResCom < DATE_SUB(CURDATE(), INTERVAL 365 DAY))
 * ORDER BY
 *      Annonceurs.AssoComFr,
 *      Annonceurs.ConfirResCom;
 *
 */

include_once('/home/dirind/www/'.$SITE_NAME.'/private/exceptionsDetection/derive.fun.php');

$requete_derive =
    'SELECT '
        . 'Annonceurs.RefFiche, '
        . 'Annonceurs.AssoComFr, '
        . 'Annonceurs.ConfirResCom, '
        . 'Annonceurs.StatuCom, '
        . 'Annonceurs.PublicationWeb '
    . 'FROM '
        . 'Annonceurs '
    . 'WHERE '
        . '((Annonceurs.StatuTech)=\'En créa-client\') '
        . 'AND (Annonceurs.ConfirResCom < DATE_SUB(CURDATE(), INTERVAL 365 DAY))'
    . 'ORDER BY '
        . 'Annonceurs.AssoComFr, '
        . 'Annonceurs.ConfirResCom;';

$ID = 210;
$tout_ok = true;

$res = mysql_load_balanced_query($requete_derive);
$countError = mysql_num_rows($res);

$tbody = '';
if ($res && $countError > 0) {
    $tout_ok = false;
    while($row = mysql_fetch_assoc($res)) {
        $tbody .= '<tr>';
        $tbody .= '<td name="IdSoCiEtE">' . $row['RefFiche'] . '</td>';
        $tbody .= '<td>' . $row['AssoComFr'] . '</td>';
        $tbody .= '<td>' . mb_substr($row['ConfirResCom'], 0, 10, PROJECT_CHARSET) . '</td>';
        $tbody .= '<td>' . $row['StatuCom'] . '</td>';
        $PublicationWeb = $row['PublicationWeb'];
        if($PublicationWeb === '0') {
            $PublicationWebAffichage = 'Offline';
        } else {
            $PublicationWebAffichage = 'Online';
        }
        $tbody .= '<td>' . $PublicationWebAffichage . '</td>';
        $tbody .= '</tr>';
    }
}
$tableau = '';
if($tout_ok) {
    $tableau .='<table cellspacing=1 cellpadding=3>';
	$tableau .= '<thead><tr><th>Tout est OK</th></tr></thead>';
} else {
    $tableau .= '<span style="font-weight:bold;">' . $countError . ' Résultats</span><br/>';
    $tableau .= '<table id="tab_result_' . $ID . '" class="sortable" cellspacing="1" cellpadding="3">';
    $tableau .= '<thead><tr>';
    $tableau .= '<th class="sortcol" onclick="SortableTable.sort($("tab_result_' . $ID . '"),1);return false;">RefFiche</th>';
    $tableau .= '<th class="sortcol" onclick="SortableTable.sort($("tab_result_' . $ID . '"),2);return false;">AssoCom</th>';
    $tableau .= '<th class="sortcol" onclick="SortableTable.sort($("tab_result_' . $ID . '"),3);return false;">Date MAJ Contact</th>';
    $tableau .= '<th class="sortcol" onclick="SortableTable.sort($("tab_result_' . $ID . '"),4);return false;">StatuCom</th>';
    $tableau .= '<th class="sortcol" onclick="SortableTable.sort($("tab_result_' . $ID . '"),5);return false;">Publication Web</th>';
    $tableau .= '</tr></thead>';
    $tableau .= '<tbody>';
    $tableau .= $tbody;
    $tableau .= '</tbody>';
}
$tableau .= '</table>';
echo $tableau;
include('/home/dirind/www/' . $SITE_NAME . '/private/exceptionsDetection/derives_footer.inc.php');
?>
