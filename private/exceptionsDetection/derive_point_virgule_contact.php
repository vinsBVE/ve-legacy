<?php

/**
 * @theme: detection de derive: 62 et 63)	Le commercial de la fiche est entièrement fermé
 *
 */

include("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$ID = isset($type)&&!empty($type)?63:62;
$tout_ok = true;

if( $type ) {
	$requete_derive = "
	SELECT ".$type."Contact.EmailResponsable as Mail, ".$type."Contact.RefSociete as ID
	FROM ".$type."Contact
	WHERE ".$type."Contact.EmailResponsable Like '%;%' ";
	$res = mysql_load_balanced_query($requete_derive);
}else {
	$requete_derive = "
	SELECT Annonceurs.RefFiche as ID, Annonceurs.Email as Mail
	FROM Annonceurs
	WHERE Annonceurs.Email Like '%,%' ";
	$res = mysql_load_balanced_query($requete_derive);
}


if($res && mysql_num_rows($res)>0){
    $tout_ok = false;
    echo "<span style=\"font-weight:bold;\">".mysql_num_rows($res)." Résultats</span>\n<br />\n";

    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=\"1\" cellpadding=\"3\">\n";
    echo "<thead><tr>
					<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">IDSociete</th>
					<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),2);return false;\">Contact ".$type."</th>
        			<th class=\"nosort\">&nbsp;</th>
				</tr>\n";

    echo "<tbody>";
	while($row = mysql_fetch_assoc($res)){
		echo "<tr>\n";
		echo "<td align='center' name='IdSoCiEtE'>".$row['ID']."</td>\n";
		echo "<td style='padding-left: 18px;'>".$row['Mail']."</td>\n";
		echo "<td><a href=\"https://".make_url_site($l,'admin')."/r/ContactList.php?s=".$row['ID']."&w=".$w2ai."&droit=on\" target=\"_blank\">Aller à ContactList</a></td>\n";
		echo "</tr>\n";
	}
    echo "</tbody>";
}

if( $tout_ok ) {

    echo "<table cellspacing='1' cellpadding='3'>\n";
    echo "<tr><th align='center' colspan='2'>Tout est OK</td></tr>\n";

}
echo "</table>\n";


include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php";
?>
