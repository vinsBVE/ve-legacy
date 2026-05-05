<?php
/*
 * Genere un fichier csv des produits contenu seulement etant dans la sous cat en parametre.
 */

// Recuperation de l'id de la sous cat en parametre.
$id = htmlentities($_GET['id']);
// Nom du fichier csv de sortie.
$filename = '/tmp/subcatProduct' . $id . '.csv';

// On ne prend que le français pour ce fichier.
$sql_kw = "
    SELECT
    p.id,
    dl.scenarioId,
    dl.content
    FROM ScenarioSubCat ssc
    INNER JOIN ( select scenarioId from ScenarioSubCat group by scenarioId HAVING COUNT(scenarioId) = 1 ) dup on ssc.scenarioId = dup.scenarioId
    INNER JOIN Produit p ON p.scenarioId = ssc.scenarioId
    INNER JOIN Scenario s ON s.id = p.scenarioId
    INNER JOIN ConceptTerm ct ON ct.id = s.ConceptTermId
    INNER JOIN Concept c ON c.id = ct.conceptId
    INNER JOIN DefinitionLight dl ON p.ID = dl.productId
            AND ((dl.numberType = 'S' AND c.displayPlural = 0) || (dl.numberType = 'P' AND c.displayPlural = 1))
            AND dl.language = 'fr'
    WHERE ssc.subCatId = " . $id . ";";

$res_kw = mysql_load_balanced_cache_query($sql_kw);

$fp = fopen($filename, 'w');
if ($res_kw) {
    while ($rows_kw = mysql_fetch_row($res_kw)) {
        fputcsv($fp, $rows_kw);
    }
}
fclose($fp);

// Changement des headers pour le téléchargement du fichier
header('Pragma: public');
header('Expires: 0');
header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
header('Cache-Control: private', false); // required for certain browsers
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="'. basename($filename) . '";');
header('Content-Transfer-Encoding: binary');
header('Content-Length: ' . filesize($filename));

readfile($filename);

exit;

?>