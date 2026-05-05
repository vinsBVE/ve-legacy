<?php
/**
 * @addtotheme detection_derives detection des derives
 * @section 104_pdf_titre_vide 104 PDF champs titre vide
 *
 * - fichier : derive_pdf_titre_vide.php
 *
 * - sql :
 *
 * SELECT PDF.IDSociete, PDF.ID,
 * CONCAT('$url_site',PDF.IDSociete, '&w=39116ICTiNo4Hs6tZmC5l2D56Z41Y1Z2l2V7pzgri52S4p3T3&_r', PDF.ID ) AS URL, PDF.Title
 * FROM $bd_access.Annonceurs
 * INNER JOIN $SITE_ID.PDF ON Annonceurs.RefFiche = PDF.IDSociete
 * WHERE PDF.Title='' OR PDF.Title IS NULL
 * ORDER BY PDF.IDSociete;
 * .
 */

include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$ID = 104;
$countError = 0;

$bd_access = $bd_access_marseille[$SITE_ID];

$requete_derive = "".
"
SELECT
    PDF.IDSociete,
    PDF.ID,
    CONCAT(
            'http://www.".strtolower($SITE_LABEL).".fr/catalog/update/company/', PDF.IDSociete,
            '/idregroup/', PDF.IDRegroup,
            '/ve_user/', '" . $VE_USER . "',
            '/s/', PDF.IDSociete,
            '/w/', " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs.PWD, 'TiNo4Hs6tZmC5l2D56Z41Y1Z2l2V7pzgri52S4p3T3'
    ) AS URL,
    " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs.PWD,
    PDF.Title,
    PDF.Langue,
    PDF.IDRegroup
FROM " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs INNER JOIN ".$SITE_ID.".PDF ON Annonceurs.RefFiche = PDF.IDSociete
WHERE (((PDF.Title)='' Or (PDF.Title) Is Null)) AND (PDF.PDFStatus = 'OK' OR Recompilation_globale='1')
ORDER BY PDF.IDSociete;
";

$res = mysql_load_balanced_query($requete_derive);


ob_start();
if ( $res && mysql_num_rows($res)>0 ) {
    while( $row = mysql_fetch_assoc($res) ) {
        echo "<tr>";
        echo "<td name='IdSoCiEtE'>".$row['IDSociete']."</td>";
        echo "<td>".$row['ID']."</td>";
        echo "<td>".$row["Langue"]."</td>";
        echo "<td>".$row["IDRegroup"]."</td>";
        echo "<td>".$row['Title']."</td>";
        echo "<td style='display:none'>".$row['Title']."</td>";
        echo "<td><a href='".$row['URL']."' target='_blank'>Modifier</a></td>";
        echo "</tr>\n";
        $countError++;
    }
}

$table = ob_get_clean();

if (0 == $countError) {
    echo "<table cellspacing=1 cellpadding=3>\n";
    echo "<tr><th>Tout est OK</th></tr>\n";
} else {
    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=\"1\" cellpadding=\"3\">\n";

    echo "<thead>\n";
    echo "<tr>\n";
    echo "<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">IDSociete</th>\n";
    echo "<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">ID PDF</th>\n";
    echo "<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">Langue</th>\n";
    echo "<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">Groupe</th>\n";
    echo "<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">Titre</th>\n";
    echo "<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">Modifier</th>\n";
    echo "</tr>\n";
    echo "</thead>\n";

    echo "<tbody>\n";
    echo $table;
    echo "</tbody>\n";
}

echo "</table>\n";

include("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php");

?>
