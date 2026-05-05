<?php

/** 
 * @addtotheme detection_derives detection des derives
 * @section 86_pdf_sansTitre 86 pdf sans titre
 *
 * - fichier : derive_pdf_sansTitre.php
 * 
 */
include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$ID = 86;
$tout_ok = true;

$requete_derive = "SELECT Annonceurs.PublicationWeb, \n"
                 ."   Annonceurs.NomSociete, \n"
                 ."   PDF.IDSociete, \n"
                 ."   PDF.ID, \n"
                 ."   PDF.Ordre \n"
                 ."FROM " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs \n"
                 ."INNER JOIN ".$SITE_ID.".PDF ON Annonceurs.RefFiche = PDF.IDSociete \n"
                 ."WHERE ( PDF.Title='' Or PDF.Title Is Null ) AND PDF.PDFStatus = 'Deleted' \n"
                 ."ORDER BY PDF.IDSociete \n";
$r = mysql_load_balanced_query($requete_derive);

echo '<table cellspacing="1" cellpadding="3">'."\n";
if(!$r) {
    echo '<tr><th colspan="5">Requête ECHOUÉE</th></tr>'."\n";
}elseif( @mysql_num_rows($r) ) {
	echo '<tr><th colspan="5">'.mysql_num_rows($r).' Résultats</th></tr>'."\n";
	echo '<tr><th>ID Société</th><th>Société</th><th>ID PDF</th><th>Ordre</th><th>&nbsp;</th></tr>'."\n";
	while($r && $d = mysql_fetch_assoc($r)){
		echo '<tr>';
		echo '<td name="IdSoCiEtE">'.$d["IDSociete"].'</td>';
		echo '<td>'.$d["NomSociete"].'</td>';
		echo '<td>'.$d["ID"].'</td>';
		echo '<td>'.$d["Ordre"].'</td>';
		echo '<td><input type="button" value="GO" onclick="'."go_to_PDF('".$d['IDSociete']."','".$d['ID']."','".$d["Ordre"]."');".'"></td>';
		echo '</tr>'."\n";
		$tout_ok = false;
	}
}else {
	echo "<tr><th colspan='5'>Tout est OK</th></tr>\n";
}
echo "</table>\n";


include("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php");
?>
