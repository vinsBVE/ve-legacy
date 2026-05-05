<?php

/**
 * Detection de derive: Il ne doit pas y avoir le terme \"Nautice\" dans la table dico DI (et pas "Directind" dans Ne
 * @param  : $pattern le  terme qui ne doit pas etre présent
 */

include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$ID = 7;
$countError = 0;

$requete_derive = false;
$tab_pattern=explode(",",$pattern);

foreach($tab_pattern as $patt){
	$q = " select ID ";
	for($j=0;$j<count($tab_langues);$j++){
		$q .= " , ".$SITE_ID."_".$tab_langues[$j]." as ".$tab_langues[$j].", instr(".$SITE_ID."_".$tab_langues[$j].",'".$patt."') as ".$tab_langues[$j]."Pos ";
	}
	$q .= " from Dico where ( 0 ";
	for($j=0;$j<count($tab_langues);$j++){
		$q .= " OR instr(".$SITE_ID."_".$tab_langues[$j].",'".$patt."') ";
	}
	$q .= " ) ";
	$q .= " order by ID ";
	$requete_derive.= "<br />\n".$q;
}

$ressource = file("http://www.directindustry.com/r/detecter_derives.base.php?pattern=".$pattern."&ch_site=".$SITE_ID);

if( is_array($ressource) && !empty($ressource) ) {
	foreach( $ressource as $ligne ) {
		$table.= $ligne;
    	$countError++;
	}
}
if (0 == $countError) {
    echo "<table cellspacing=1 cellpadding=3>\n";
	echo "<thead><tr><th colspan=7 align=\"center\">Tout est OK</th></tr></thead>\n";
}elseif($table) {

    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=\"1\" cellpadding=\"3\">\n";

    echo "
        <thead>
        <tr>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">ID Dico</th>";
    for($j=0;$j<count($tab_langues);$j++){
        $index = $j+1;
		echo "<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),$index);return false;\">".$tab_langues[$j]."</th>";
	}
    echo "<th class=\"nosort\"></th></tr></thead>\n";
    echo "<tbody>";
	echo $table;
    echo "</tbody>";
}
echo "</table>\n";

include("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php");

?>
