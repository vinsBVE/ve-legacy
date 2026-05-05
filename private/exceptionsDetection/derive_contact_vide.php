<?php
/** 
 * @addtotheme detection_derives detection des derives
 * @section 1_contact_vide 1 L'email ou le nom du contact principal est vide
 *
 * - fichier : derive_contact_vide.php
 * 
 */

include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/statutcom.inc.php");

$ID = 1;
$tout_ok = true;

$requete_derive = "
	Select Societe.ID, Societe.StatutCom, Contact.Email, Contact.Nom, AssoContactPays.RefPays, if(isnull(Contact.ID),'1','0') as SocieteSansContact 
	From Societe 
	left join Contact on Contact.RefSociete = Societe.ID 
	left join AssoContactPays on AssoContactPays.RefContact = Contact.ID 
	where Societe.StatutCom > 0 
	order by Societe.ID asc, Contact.ID asc
";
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

reset($contacts["Principal"]);

ob_start();
for($i=0;$i<count($contacts["Principal"]);$i++){
	if( $contacts["Principal"][$i]["SocieteSansContact"] ) {
		echo "<tr><td name='IdSoCiEtE'>".$contacts["Principal"][$i]["ID"]."</td><td>".$StatutCom2Txt[$contacts["Principal"][$i]["StatutCom"]]."</td><td colspan=2>&lt;Pas de contact&gt;</td><td><input type='button' onClick='go_to_contact(".$contacts["Principal"][$i]["ID"].")' value='GO'></td></tr>\n";
		$tout_ok = false;
	}
	else if( !check_email($contacts["Principal"][$i]["Email"]) ) {
		echo "<tr><td>".$contacts["Principal"][$i]["ID"]."</td><td>".$StatutCom2Txt[$contacts["Principal"][$i]["StatutCom"]]."</td><td>".$contacts["Principal"][$i]["Email"]."</td><td>".$contacts["Principal"][$i]["Nom"]."</td><td><input type='button' onClick='go_to_contact(".$contacts["Principal"][$i]["ID"].")' value='GO'></td></tr>\n";
		$tout_ok = false;
	}
	else if( !$contacts["Principal"][$i]["Nom"] ) {
		echo "<tr><td>".$contacts["Principal"][$i]["ID"]."</td><td>".$StatutCom2Txt[$contacts["Principal"][$i]["StatutCom"]]."</td><td>".$contacts["Principal"][$i]["Email"]."</td><td>".$contacts["Principal"][$i]["Nom"]."</td><td><input type='button' onClick='go_to_contact(".$contacts["Principal"][$i]["ID"].")' value='GO'></td></tr>\n";
		$tout_ok = false;
	}
}
$table = ob_get_clean();


if($tout_ok) {
    echo "<table cellspacing=1 cellpadding=3>\n";
	echo "<thead><tr><th colspan='5' align='center'> Tout est OK </th></tr></thead>\n";
}else {
    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=\"1\" cellpadding=\"3\">\n";
    echo "
        <thead>
        <tr>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">Societe</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),2);return false;\">StatutCom</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),3);return false;\">Email</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),4);return false;\">Nom</th>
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
