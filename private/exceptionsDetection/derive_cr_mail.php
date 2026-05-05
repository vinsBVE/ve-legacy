<?php

/** 
 * Detection de derive: Retour à la ligne dans les emails
 * 
 */

include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/statutcom.inc.php");

$ID = 55;
$tout_ok = true;

$requete_derive = "
SELECT 
	RefFiche, 
	Email, 
	Email5, 
	Email6,	
	InStr(Email,'\\n') AS Email1, 
	InStr(Email5,'\\n') AS Email2, 
	InStr(Email6,'\\n') AS Email3
FROM 
	Annonceurs
WHERE 
	(Email Like '% %@%' AND Email!=' ') OR 
	(Email5 Like '% %@%' AND Email5!=' ') OR 
	(Email6 Like '% %@%' AND Email6!=' ') OR
	(InStr(Email,'\\n')>0) OR 
	(InStr(Email5,'\\n')>0) OR 
	(InStr(Email6,'\\n')>0)
";
$r = mysql_load_balanced_query($requete_derive);
$numRes = mysql_num_rows($r);

if( $r && $numRes ) {
	$tout_ok = false;

    echo "<span style=\"font-weight:bold;\">".$numRes." Résultats</span>\n<br />\n";

    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=\"1\" cellpadding=\"3\">\n";
    echo "
        <thead>
        <tr>
        <th class=\"number sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">IDSociete</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),2);return false;\">Email</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),3);return false;\">Email5</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),4);return false;\">EMail6</th>
        </tr>
        </thead>\n";
    echo "<tbody>";
	while($r && $d = mysql_fetch_assoc($r)){
		echo "<tr>
				<td name='IdSoCiEtE'>".$d["RefFiche"]."</td>
				<td align='center'>".((strstr($d["Email"]," ") or $d["Email1"]>0)!==false?"<b title='".$d["Email"]."'>X</b>":"")."</td>
				<td align='center'>".((strstr($d["Email5"]," ") or $d["Email2"]>0)!==false?"<b title='".$d["Email5"]."'>X</b>":"")."</td>
				<td align='center'>".((strstr($d["Email6"]," ") or $d["Email3"]>0)!==false?"<b title='".$d["Email6"]."'>X</b>":"")."</td>
			 </tr>";
	}
    echo "</tbody>";
}

if( $tout_ok ) {
    echo "<table cellspacing=1 cellpadding=3>\n";
	echo "<thead><tr><th colspan=4>Tout est OK</td></tr></thead>\n";
}
echo "</table>\n";


include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php";
?>
