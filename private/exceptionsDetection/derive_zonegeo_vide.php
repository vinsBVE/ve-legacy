<?php

/**
 * @theme: detection de derive: zone geo du contact secondaire est vide
 *
 */

include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/statutcom.inc.php");

$ID = 4;
$tout_ok = true;

$requete_derive =
"
SELECT
	Societe.ID,
	Societe.StatutCom,
	Contact.Email,
	Contact.Nom,
	AssoContactPays.RefPays,
	IF(ISNULL(Contact.ID), '1', '0') AS SocieteSansContact
FROM
	Societe
	LEFT JOIN Contact ON Contact.RefSociete = Societe.ID
	LEFT JOIN AssoContactPays ON AssoContactPays.RefContact = Contact.ID
WHERE
	Societe.StatutCom > 0
ORDER BY
	Societe.ID ASC,
	Contact.ID ASC";

$r_contact = mysql_load_balanced_query($requete_derive);

$contacts = array();
$contact_defaut_par_societe = array();

while($r_contact && $d_contact = mysql_fetch_assoc($r_contact)){
	if( !$d_contact["RefPays"] ) {
		// pas de ref pays
		if( $contact_defaut_par_societe[$d_contact["ID"]] ) {
			// j'ai deja un contact par defaut pour cette societe alors celui-la est un secondaire
			$contacts["Secondaire"][] = $d_contact;
		}
		else{
			// j'ai pas encore de contact par defaut, je le prends
			$contact_defaut_par_societe[$d_contact["ID"]] = true;
			$contacts["Principal"][] = $d_contact;
		}
	}
	else{
		// j'ai un ref pays, c'est donc un contact secondaire
		$contacts["Secondaire"][] = $d_contact;
	}
}

reset($contacts["Secondaire"]);

ob_start();
for( $i=0;$i<count($contacts["Secondaire"]);$i++ ) {

    if( !$contacts["Secondaire"][$i]["RefPays"] ) {

        echo "
            <tr>
                <td name='IdSoCiEtE'>".$contacts["Secondaire"][$i]["ID"]."</td>
                <td>".$StatutCom2Txt[$contacts["Secondaire"][$i]["StatutCom"]]."</td>
                <td>".$contacts["Secondaire"][$i]["Email"]."</td>
                <td><input type='button' onClick='go_to_contact(".$contacts["Secondaire"][$i]["ID"].")' value='GO'></td>
            </tr>\n";
        $tout_ok = false;

    }

}
$table = ob_get_clean();

if( $tout_ok ) {

    echo "<table cellspacing=1 cellpadding=3>";
    echo "<tr><th colspan='4' align='center'>Tout est OK</th></tr>\n";

}else {

    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=1 cellpadding=3>";
    echo "
        <thead>\n
            <tr>
                <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">
                    Societe
                </th>
                <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),2);return false;\">
                    StatutCom
                </th>
                <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),3);return false;\">
                    Email
                </th>
                <th class=\"nosort\">
                </th>
            </tr>\n
        </thead>\n";
    echo '<tbody>';
	echo "\n".$table."\n";
    echo '</tbody>';
}
echo "</table>\n";

include("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php");
?>
