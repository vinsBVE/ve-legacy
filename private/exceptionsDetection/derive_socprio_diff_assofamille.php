<?php
/**
 * @addtotheme detection_derives detection des derives
 * @section 111_socprio_diff_assofamille 111 Permet de lister les annonceurs ayant un champ Socprioritaire différent de leur maison mère
 *
 * - fichier derive_socprio_diff_assofamille
 *
 */

include '/home/dirind/www/' . $SITE_NAME . '/restricted/restricted_auth.fun.php';
include_once '/home/dirind/www/' . $SITE_NAME . '/private/statutcom.inc.php';
include_once '/home/dirind/www/' . $SITE_NAME . '/private/exceptionsDetection/derive.fun.php';

$ID = 111;
$countError = 0;

$requete_derive = 'SELECT
    A1.RefFiche AS IDFiliale,
    A1.NomSociete AS NomFiliale,
    A1.SocPrioritaire AS SocPrioFiliale,
    A1.PWD AS PWDFiliale,
    (SELECT C.AssoTech FROM ' . Application::getSiteId() . '.Cat C WHERE A1.CatDefSite = C.ID) AS AssoCatFilliale,
    A2.RefFiche AS IDMere,
    A2.NomSociete AS NomMere,
    A2.SocPrioritaire AS SocPrioMere,
    A2.PWD AS PWDMere,
    (SELECT C.AssoTech FROM ' . Application::getSiteId() . '.Cat C WHERE A2.CatDefSite = C.ID) AS AssoCatMere
FROM
    '  . Application::getContextBean()->getPrefixDatabaseData() . '.Annonceurs AS A1
    INNER JOIN '  . Application::getContextBean()->getPrefixDatabaseData() . '.Annonceurs AS A2 ON A1.AssoFamille = A2.RefFiche
WHERE
    A1.SocPrioritaire != A2.SocPrioritaire
    AND A1.StatuTech <> \'Pas à faire\'
    AND A1.StatuTech <> \'Faire + tard\'
    AND A1.StatuCom <> \'Abandon\'
    AND A2.StatuTech <> \'Pas à faire\'
    AND A2.StatuTech <> \'Faire + tard\'
    AND A2.StatuCom <> \'Abandon\'
ORDER BY
    A2.AssoTech ASC, A2.RefFiche ASC';

$res = mysql_load_balanced_query($requete_derive);

$html = '';

$countError = mysql_num_rows($res);

if ($res && $countError > 0) {
    $html = '<span style="font-weight:bold;">' . $countError . ' Résultats</span><br />'
        . '<table id="tab_result_' . $ID . '" class="sortable" cellspacing="1" cellpadding="3">'
            . '<thead>'
                . '<tr>'
                    . '<th colspan="4">Société mère</th>'
                    . '<th colspan="4">Societe Filiale</th>'
                . '</tr>'
                . '<tr>'
                    . '<th class="sortcol" onclick="SortableTable.sort($(\'tab_result_' . $ID. '\'), 1); return false;" >ID Soci&eacute;t&eacute;</th>'
                    . '<th class="sortcol" onclick="SortableTable.sort($(\'tab_result_' . $ID. '\'), 2); return false;" >Nom Soci&eacute;t&eacute;</th>'
                    . '<th class="sortcol" onclick="SortableTable.sort($(\'tab_result_' . $ID. '\'), 3); return false;" >IVPN</th>'
                    . '<th class="sortcol" onclick="SortableTable.sort($(\'tab_result_' . $ID. '\'), 4); return false;" >AssoCat M&eacute;re</th>'
                    . '<th class="sortcol" onclick="SortableTable.sort($(\'tab_result_' . $ID. '\'), 5); return false;" >ID Soci&eacute;t&eacute;</th>'
                    . '<th class="sortcol" onclick="SortableTable.sort($(\'tab_result_' . $ID. '\'), 6); return false;" >Nom Soci&eacute;t&eacute;</th>'
                    . '<th class="sortcol" onclick="SortableTable.sort($(\'tab_result_' . $ID. '\'), 7); return false;" >IVPN</th>'
                    . '<th class="sortcol" onclick="SortableTable.sort($(\'tab_result_' . $ID. '\'), 8); return false;" >AssoCat M&eacute;re</th>'
                . '</tr>'
            . '</thead>'
            . '<tbody>';

	while ($row = mysql_fetch_assoc($res)) {
		$passmagiquemere = makeW2aiSoc($row['PWDMere']);
		$passmagiquefiliale = makeW2aiSoc($row['PWDFiliale']);
		$lien_fiche_socmere = 'https://' . make_url_site($l, 'admin') . '/restricted/FicheSociete.php?s=' . $row['IDMere'] . '&w=' . $passmagiquemere;
		$lien_fiche_socfiliale = 'https://' . make_url_site($l, 'admin') . '/restricted/FicheSociete.php?s=' . $row['IDFiliale'] . '&w=' . $passmagiquefiliale;

        $html .= '<tr>'
                . '<td>&nbsp;' . $row['IDMere'] . '</td>'
                . '<td>' . $row['NomMere'] . '</td>'
                . '<td>' . $row['SocPrioMere'] . '</td>'
                . '<td>' . $row['AssoCatMere'] . '</td>'
                . '<td name="IdSoCiEtE">&nbsp;' . $row['IDFiliale'] . '</td>'
                . '<td>' . $row['NomFiliale'] . '</td>'
                . '<td>' . $row['SocPrioFiliale'] . '</td>'
                . '<td>' . $row['AssoCatFilliale'] . '</td>'
            . '</tr>';
	}

    $html .= '</tbody>';
} else {
    $html .= '<table cellspacing="1" cellpadding="3" style="text-align:center;" >'
        . '<tr>'
            . '<th colspan="10">Tout est OK</th>'
        . '</tr>';
}

$html .= '</table>';

echo $html;

include '/home/dirind/www/' . $SITE_NAME . '/private/exceptionsDetection/derives_footer.inc.php';
?>
