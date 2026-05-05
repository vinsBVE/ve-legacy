<?php

/**
 * @addtotheme detection_derives detection des derives
 * @section 47_abandon_liste 47 Liste les sociétés en abandon pour suppression des produits des ces sociétés
 *
 * - fichier : derive_abandon_liste.php
 */

include '/home/dirind/www/' . $SITE_NAME . '/restricted/restricted_auth.fun.php';
include_once '/home/dirind/www/' . $SITE_NAME . '/private/statutcom.inc.php';
include_once '/home/dirind/www/' . $SITE_NAME . '/private/exceptionsDetection/derive.fun.php';

// pour pouvoir récupérer le pwd de la sté en droit ON
include_once '/home/dirind/www/' . $SITE_NAME . '/private/adminRedirectFrame.inc.php';

$ID = 47;
$countError = 0;

$requete_derive = "
	SELECT DISTINCT(Societe.ID) as ID, Societe.Nom , Societe.StatutCom, count(Produit.ID) as NB, Societe.AssoTech as AssoTech
	FROM Societe
	INNER JOIN Produit On Societe.ID=Produit.RefSociete
	WHERE
	(
		(Societe.StatutCom='5' Or Societe.StatutCom='-5')
	)
	GROUP BY Societe.ID
	ORDER BY StatutCom, Societe.ID ASC
	";

$res = mysql_load_balanced_query($requete_derive);
$countError = mysql_num_rows($res);

$html = '';

if ($res && $countError > 0) {
    $html .=  '<span style="font-weight:bold;">' . $countError . ' Résultats</span><br />';
}

$html .=  '<table id="tab_result_' . $ID . '" class="sortable" cellspacing="1" cellpadding="3" >';

if ($res && $countError > 0) {
    $html .= '<thead>
        <tr>
            <th class="number sortcol" onclick="SortableTable.sort($(\'tab_result_' . $ID . '\'), 1); return false;" >
                IDSociété
            </th>
            <th class="sortcol" onclick="SortableTable.sort($(\'tab_result_' . $ID . '\'), 2); return false;" >
                Nom société
            </th>
            <th class="number sortcol" onclick="SortableTable.sort($(\'tab_result_' . $ID . '\'), 4) return false;" >
                Nb Produits
            </th>
        </tr>
    </thead>
    <tbody>';

    while ($row = mysql_fetch_assoc($res)) {

        $s = $row['ID'];
        $pas_echo = 1;
        $pas_suppr_soc = 0;
        include '/home/dirind/www/' . $SITE_NAME . '/restricted/FicheSociete_SuppSociete.php';

        $reqCompteRendu = "INSERT INTO `" . Application::getSiteLabel() . "Donnees`.`CR_CompteRendu`
                    (
                        `RefFiche`,
                        `Titre`,
                        `Commentaire`,
                        `ModeId`,
                        `DateCR`,
                        `User`
                    )
                    SELECT
                        " . $row['ID'] . ",
                        43,
                        'Produits supprimés le " . date("d/m/Y") . " car fiche en Abandon',
                        8,
                        '" . date("Y-m-d H:i:s") . "',
                        common.`SignatureVE`.`ID`
                    FROM
                        `common`.`SignatureVE`
                    WHERE `SignatureVE`.`loginID` = '" . $_COOKIE['USER'] . "'
                    ;";

        mysql_load_balanced_query($reqCompteRendu);

		$html .= '<tr id="tr47_' . $row['ID'] . '">'
                . '<td align="center" name="IdSoCiEtE">' . $row['ID'] . '</td>'
                . '<td>&nbsp;' . $row['Nom'] . '</td>'
                . '<td align="center">' . $row['NB'] . '</td>'
            . '</tr>';

	}

    $html .= '</tbody>';
}

if (0 === $countError) {
	$html .= '<tr><th colspan="5" align="center">Tout est OK</th></tr>';
}

    $html .= '</table>';

echo $html;

include '/home/dirind/www/' . $SITE_NAME . '/private/exceptionsDetection/derives_footer.inc.php';
?>
