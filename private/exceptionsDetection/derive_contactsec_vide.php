<?php

/**
 * Detection de derive: L'email ou le nom du contact secondaire est vide
 *
 */

include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/statutcom.inc.php");

$ID = 3;
$tout_ok = true;

// @popmodif OCL 11.09.2007 Suite au passage du contact de reroutage principal dans la table Annonceurs,
// j'ai modifié la requête de la dérive pour ne sélectionner que les contacts secondaires par zones. J'en
// ai profité pour supprimer un certains nombre de calculs de variables qui n'était pas utilisés (société sans
// contact, contact par défaut, etc....). J'ai laissé l'orginal ci-dessous pour mémoire suivi de la nouvelle requête
// et du nouveau traitement. J'ai gardé la structure de données pour ne rien changer à l'affichage.
/*
$requete_derive = "select Societe.ID, Societe.StatutCom, Contact.Email,Contact.Nom, AssoContactPays.RefPays, if(isnull(Contact.ID),'1','0') as SocieteSansContact from Societe left join Contact on Contact.RefSociete = Societe.ID left join AssoContactPays on AssoContactPays.RefContact = Contact.ID where Societe.StatutCom > 0 order by Societe.ID asc, Contact.ID asc";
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
*/
// Nouvelle requête est traitement (OCL 11.09.2007)
$requete_derive =
"
SELECT
    s.ID AS ID,
    s.StatutCom AS StatutCom,
    c.Email AS Email,
    c.Nom AS Nom,
    ac.RefPays AS RefPays
FROM
    Societe AS s
    JOIN Contact AS c ON s.ID = c.RefSociete
    JOIN AssoContactPays AS ac ON ac.RefContact = c.ID
WHERE
    s.StatutCom > 0
ORDER BY
    s.ID ASC,
    c.ID ASC";

$contact = array();
$contact["Secondaire"] = array();

$resultSecondaryContactByZone = mysql_load_balanced_query($requete_derive);
if ($resultSecondaryContactByZone) {
	while ($contactInfo = mysql_fetch_assoc($resultSecondaryContactByZone)) {
		$contact["Secondaire"][] = $contactInfo;
	}
}
// Fin nouvelle requête est traitement (OCL 11.09.2007)

reset($contacts["Secondaire"]);


ob_start();
for($i=0;$i<count($contacts["Secondaire"]);$i++){
	if( !check_email($contacts["Secondaire"][$i]["Email"]) ) {
		echo "<tr><td name='IdSoCiEtE'>".$contacts["Secondaire"][$i]["ID"]."</td><td>".$StatutCom2Txt[$contacts["Secondaire"][$i]["StatutCom"]]."</td><td>".$contacts["Secondaire"][$i]["Email"]."</td><td>".$contacts["Secondaire"][$i]["Nom"]."</td><td>".getCountryName($contacts["Secondaire"][$i]["RefPays"],"Fr")."</td><td><input type='button' onClick='go_to_contact(".$contacts["Secondaire"][$i]["ID"].")' value='GO'></td></tr>\n";
		$tout_ok = false;
	}else if( !$contacts["Secondaire"][$i]["Nom"] ) {
		echo "<tr><td name='IdSoCiEtE'>".$contacts["Secondaire"][$i]["ID"]."</td><td>".$StatutCom2Txt[$contacts["Secondaire"][$i]["StatutCom"]]."</td><td>".$contacts["Secondaire"][$i]["Email"]."</td><td>".$contacts["Secondaire"][$i]["Nom"]."</td><td>".getCountryName($contacts["Secondaire"][$i]["RefPays"],"Fr")."</td><td><input type='button' onClick='go_to_contact(".$contacts["Secondaire"][$i]["ID"].")' value='GO'></td></tr>\n";
		$tout_ok = false;
	}
}
$table = ob_get_clean();


if( $tout_ok ) {
    echo "<table cellspacing=1 cellpadding=3>\n";
	echo "<thead><tr><th colspan='6' align='center'>Tout est OK</th></tr></thead>\n";
}else {
    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=\"1\" cellpadding=\"3\">\n";
    echo "
        <thead>
        <tr>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">Societe</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">StatutCom</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">Email</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">Nom</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">RefPays</th>
        <th class=\"nosort\"></th>
        </tr>
        </thead>\n";
    echo "<tbody>";
	echo $table;
    echo "</tbody>";
}
echo "</table>\n";


include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php";
?>
