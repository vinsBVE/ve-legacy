<?php
/**
 * @addtotheme detection_derives detection des derives
 * @section 20_lien_catsouscat 20 La liaison catégorie<->sous-catégorie n'est pas ok
 *
 * - fichier : derive_lien_catsouscat
 *
 * - commentaire :
 *
 * prend que les liaisons qui existent et on vérifie quelle sont correctes.
 * En informer Christophe et Corentin.
 *
 * Sur DI , ID_separateur = 258.
 * Sur NE , ID_separateur = 481.
 * Sur AE , ID_separateur = 258.
 *
 * Pourquoi 258 dans la requete SQL.
 *
 * Quelles sont les différences avec la requete access :
 * Access ne ressort que les SousCat
 * SQL sort les SousCat ET les Cat avec des liaisons non OK (manque la Cat ou la SousCat dans LienCatSousCat) :
 * liaison avec une Cat ou une SousCat inexistante
 *
 * Comment sont gérés les séparateurs, pourquoi ca me sort une erreur ?
 * voir ci dessus
 *
 * - sql :
 * .
 * @todo verifier qu'il sagit bien de la bonne requète a mettre a jour et la mettre en place
 */

include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

if($SITE_ID=="di"){
$ID_Separateur="258";
}
elseif($SITE_ID=="ne"){
$ID_Separateur="481";
}
elseif($SITE_ID=="ae"){
$ID_Separateur="258";
}
elseif($SITE_ID=="me"){
$ID_Separateur="635";
}

$ID = 20;
$tout_ok = true;
$countError = 0;

$requete_derive = "SELECT
						LienCatSousCat.LinkID,
                 		LienCatSousCat.RefCat,
                 		LienCatSousCat.RefSousCat,
                 		isnull(Cat.ID) as PasCat,
                 		isnull(SousCat.ID) as PasSousCat,
                 		Cat.CatFr,
                 		SousCat.SubCatFr
                 FROM
                 		LienCatSousCat
                 		LEFT JOIN SousCat on LienCatSousCat.RefSousCat = SousCat.ID
                 		LEFT JOIN Cat on LienCatSousCat.RefCat = Cat.ID
                 WHERE
                 		LienCatSousCat.RefSousCat != '".$ID_Separateur."' ";

$r = mysql_load_balanced_query($requete_derive);

$catsouscat = array();
while($r && $d = mysql_fetch_assoc($r)){
	$catsouscat[$d["RefCat"].$d["RefSousCat"]][] = $d;
}

ob_start();
reset($catsouscat);
while( list($k,$ds) = each($catsouscat) ){
	if ( count($ds)>1 ) {
        $countError++;
		$d = $ds[0];
		$paramJS = false;
		$idJS = false;
		echo "<tr><td>";
		for($i=0;$i<count($ds);$i++) {
			echo $ds[$i]["LinkID"]."<br>";
			$idJS.= ($idJS?"_":"").$ds[$i]["LinkID"];
		}
		echo "</td>";
		if( $d["PasCat"] ) {
			echo "<td colspan=2 align=center>La cat ID=".$d["RefCat"]." n'existe pas !!!</td>";
			$paramJS = "cat";
		}else {
			echo "<td>".$d["RefCat"]."</td><td>".$d["CatFr"]."</td>";
		}

		if( $d["PasSousCat"] ) {
			echo "<td colspan=2 align=center>La sous-cat ID=".$d["RefSousCat"] ." n'existe pas !!!</td>";
			$paramJS = "souscat";
		}else {
			echo "<td>".$d["RefSousCat"]."</td><td>".$d["SubCatFr"]."</td>";
		}

		echo "<td><input type='button' value='GO' onclick='".'RepareLienSsCat("'.$idJS.'","'.$paramJS.'");'."'></td></tr>\n";
		$tout_ok = false;
	}
	elseif( ($ds[0]["PasCat"]) || ($ds[0]["PasSousCat"]) ) {
        $countError++;
		$d = $ds[0];
		echo "<tr><td>".$d["LinkID"]."</td>";
		if( $d["PasCat"] ) {
			echo "<td colspan=2 align=center>La cat ID=".$d["RefCat"]." n'existe pas !!!</td>";
			$paramJS = "cat";
		}else {
			echo "<td>".$d["RefCat"]."</td><td>".$d["CatFr"]."</td>";
		}

		if( $d["PasSousCat"] ) {
			echo "<td colspan=2 align=center>La sous-cat ID=".$d["RefSousCat"] ." n'existe pas !!!</td>";
			$paramJS = "souscat";
		}else {
			echo "<td>".$d["RefSousCat"]."</td><td>".$d["SubCatFr"]."</td>";
		}

		echo "<td><input type='button' value='GO' onclick='".'RepareLienSsCat("'.$d["LinkID"].'","'.$paramJS.'");'."'></td></tr>\n";
		$tout_ok = false;
	}
}
$table = ob_get_clean();

if( $tout_ok ) {
    $countError = 0;
    echo "<table cellspacing=1 cellpadding=3>\n";
    echo "<tr><th colspan=6>Tout est OK</th></tr>\n";

}else {

    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=\"1\" cellpadding=\"3\">\n";
    echo "
        <thead>
        <tr>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">ID</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),2);return false;\">CatID</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),3);return false;\">Cat</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),4);return false;\">SousCatID</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),5);return false;\">SousCat</th>
        <th class=\"nosort\"></th>
        </tr>
        </thead>\n";
    echo "<tbody>";
    echo $table;
    echo "</tbody>";

}
echo "</table>\n";


include("/home/dirind/www/" . $SITE_NAME . "/private/exceptionsDetection/derives_footer.inc.php");
?>
