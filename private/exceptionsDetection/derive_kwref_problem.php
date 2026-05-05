<?php
/**
 * Detection derive : keyword with some problems such as :
 * - Contains double spaces, both in singular and plural form
 * - begins with a space
 * - Keyword in plural form is empty while one in singular form is filled
 * - Keyword in singular form is empty while one in plural form is filled
 *
 */

include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$tout_ok = true;
$ID = 33;
$countError = 0;

$champs = "ID";
for($j=0;$j<count($tab_langues);$j++){
	$champs .= ", ".$tab_langues[$j]."Pl, ".$tab_langues[$j]."Sing ";
}

$requete_derive = "SELECT ".$champs." FROM KWRef WHERE 1 ORDER BY ID ASC";

$r_kw = mysql_load_balanced_query($requete_derive);
$kws = array();

while($r_kw && $d_kw = mysql_fetch_assoc($r_kw)) {
	$kws[] = $d_kw;
}

if( count($kws) ) {
	ob_start();
	for($i=0;$i<count($kws);$i++) {

		$write_trDoubleSpace = false;
		$write_trBeginSpace  = false;
		$write_trPluralEmpty = false;
		$write_trSingEmpty   = false;
        $write_trSingPlAsSame = false;

		$doubleSpaceContent	 = "";
		$beginSpaceContent	 = "";
		$pluralEmptyContent	 = "";
		$singEmptyContent	 = "";
        $singPlAsSame = "";

		$tdDoubleSpace = array();
		for($j=0;$j<count($tab_langues);$j++) {

			$tmp1 = $kws[$i][$tab_langues[$j]."Pl"];
			$tmp2 = $kws[$i][$tab_langues[$j]."Sing"];

			if( strstr($tmp1,"  ") || strstr($tmp2,"  ") ) {
				$tdDoubleSpace[] = $tab_langues[$j];
				$write_trDoubleSpace = true;
			}

			if( (mb_substr($tmp1, 0, 1, PROJECT_CHARSET) == " ") || (mb_substr($tmp2, 0, 1, PROJECT_CHARSET) == " ") ) {
				$tdBeginSpace[] = $tab_langues[$j];
				$write_trBeginSpace = true;
			}

			if( !$kws[$i][$tab_langues[$j]."Pl"] && $kws[$i][$tab_langues[$j]."Sing"]!='-' && $kws[$i][$tab_langues[$j]."Sing"] ) {
				$tdPluralEmpty[] = $tab_langues[$j];
				$write_trPluralEmpty = true;
			}

            if(empty($kws[$i][$tab_langues[$j]."Pl"]) && !empty($kws[$i][$tab_langues[$j]."Sing"])) {
				$tdPluralEmpty[] = $tab_langues[$j];
				$write_trPluralEmpty = true;
            }

            if(empty($kws[$i][$tab_langues[$j]."Sing"]) && !empty($kws[$i][$tab_langues[$j]."Pl"])) {
				$tdSingEmpty[] = $tab_langues[$j];
				$write_trSingEmpty = true;
            }

			if( !$kws[$i][$tab_langues[$j]."Sing"] && $kws[$i][$tab_langues[$j]."Pl"]!='-' && $kws[$i][$tab_langues[$j]."Pl"] ) {
				$tdSingEmpty[] = $tab_langues[$j];
				$write_trSingEmpty = true;
			}

			if( $kws[$i][$tab_langues[$j]."Sing"] == $kws[$i][$tab_langues[$j]."Pl"] && !empty($kws[$i][$tab_langues[$j]."Sing"])) {
				$tdSingPlAsSame[] = $tab_langues[$j];
				$write_trSingPlAsSame = true;
			}
		}

		if($write_trDoubleSpace){
			$doubleSpaceContent .= "<td style=\"text-align:center\">".implode(" , ",$tdDoubleSpace)."</td>";
		}
		else{
			$doubleSpaceContent .= "<td></td>";
		}

		if($write_trBeginSpace){
			$beginSpaceContent .= "<td style=\"text-align:center\">".implode(" , ",$tdBeginSpace)."</td>";
		}
		else{
			$beginSpaceContent .= "<td></td>";
		}

		if($write_trPluralEmpty){
			$pluralEmptyContent .= "<td style=\"text-align:center\">".implode(" , ",$tdPluralEmpty)."</td>";
		}
		else{
			$pluralEmptyContent .= "<td></td>";
		}

		if($write_trSingEmpty){
			$singEmptyContent .= "<td style=\"text-align:center\">".implode(" , ",$tdSingEmpty)."</td>";
		}
		else{
			$singEmptyContent .= "<td></td>";
		}
		if($write_trSingPlAsSame) {
			$singPlAsSame .= "<td style=\"text-align:center\">".implode(" , ",$tdSingPlAsSame)."</td>";		}
		else{
			$singPlAsSame .= "<td></td>";
		}

		if( $write_trDoubleSpace || $write_trBeginSpace || $write_trPluralEmpty || $write_trSingEmpty || $write_trSingPlAsSame){
			echo "<tr id='11_".$kws[$i]["ID"]."'><td>".$kws[$i]["ID"]."</td>";
			echo $doubleSpaceContent;
			echo $beginSpaceContent;
			echo $pluralEmptyContent;
			echo $singEmptyContent;
			echo $singPlAsSame;
			echo "<td><input type='button' onClick=go_to_kwref(".$kws[$i]["ID"].",33) value='GO'></td>";
			echo "</tr>\n";
            $countError++;
		}

    unset($tdSingPlAsSame);
    unset($tdSingEmpty);
    unset($tdPluralEmpty);
	}
	$table = ob_get_clean();
}

if (0 == $countError) {
    echo '<table cellspacing=1 cellpadding=3>'."\n";
	echo "<tr><th colspan=7>Tout est OK</th></tr>\n";
}else {
    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=\"1\" cellpadding=\"3\">\n";
    echo "
        <thead>
        	<tr>
        		<th class=\"number sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">ID</th>
				<th class=\"number sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),2);return false;\">Double Space</th>
				<th class=\"number sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),3);return false;\">Begin with Space</th>
				<th class=\"number sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),4);return false;\">Plural Keyword Empty</th>
				<th class=\"number sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),5);return false;\">Singular Keyword Empty</th>
				<th class=\"number sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),6);return false;\">Singular Plural as same</th>
				<th class=\"nosort\"></th>
			</tr>
		</thead>";
    echo "<tbody>".$table."</tbody>";
}
echo "</table>\n";

include("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php");
?>
