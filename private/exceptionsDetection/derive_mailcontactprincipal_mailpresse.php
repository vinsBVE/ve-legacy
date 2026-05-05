<?php
$DEF_MAILPRESSE = "mailpresse";
$DEF_MAILREROUTAGE = "mailreroutage";
$DEF_MAILTECH = "mailtech";


// fiche to reset, AJAX [MDZ 2009-05-21]
if($RefsFiche){
	$RefsFicheArr = explode(",",$RefsFiche);

	if($toUpdate==$DEF_MAILPRESSE) {
		foreach( $RefsFicheArr as $RefFiche ){
			$requete_update = "UPDATE Annonceurs
						    SET Annonceurs.ContactPresseMrMme = '',
								Annonceurs.ContactPressePrenom = '',
								Annonceurs.ContactPresseNom = '',
								Annonceurs.ContactPresseEmail = '',
								Annonceurs.ContactPresseMAJ = '',
								Annonceurs.ContactPresseTelephone = '',
								Annonceurs.ContactPresseLanguage = ''
						    WHERE Annonceurs.RefFiche = '$RefFiche';";
			mysql_load_balanced_query($requete_update);
		}
	}
	else
	if($toUpdate==$DEF_MAILREROUTAGE) {
		foreach( $RefsFicheArr as $RefFiche ){
			$requete_update = "UPDATE Annonceurs
								SET Annonceurs.ContactPrincipalReroutMrMme = '',
									Annonceurs.ContactPrincipalReroutPrenom = '',
									Annonceurs.ContactPrincipalReroutNom = '',
									Annonceurs.ContactPrincipalReroutEmail = '',
									Annonceurs.ContactPrincipalReroutMAJ = '',
									Annonceurs.ContactPrincipalReroutLanguage = ''
								WHERE Annonceurs.RefFiche = '$RefFiche';";
			mysql_load_balanced_query($requete_update);
		}
	}
	else
	if($toUpdate==$DEF_MAILTECH) {
		foreach( $RefsFicheArr as $RefFiche ){
			$requete_update = "UPDATE Annonceurs
								SET Annonceurs.ContactTechniqueMrMme = '',
									Annonceurs.ContactTechniquePrenom = '',
									Annonceurs.ContactTechniqueNom = '',
									Annonceurs.ContactTechniqueEmail = '',
									Annonceurs.ContactTechniqueMAJ = ''
								WHERE Annonceurs.RefFiche = '$RefFiche';";
			mysql_load_balanced_query($requete_update);
		}
	}
	die();
}
/**
 * @addtotheme detection_derives detection des derives
 * @section 117_derive_mailcontactprincipal_mailpresse 117 L'email du contact principal est le même que celui du contact presse.
 *
 * - fichier : derive_mailcontactprincipal_mailpresse.php
 */

include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$ID = 117;
$countError = 0;

$requete_derive = "
    SELECT
		RefFiche,
		Email,
		ContactTechniqueEmail,
		ContactPrincipalReroutEmail,
		ContactPresseEmail
    FROM
		Annonceurs
    WHERE
		Email IN (ContactPresseEmail, ContactPrincipalReroutEmail, ContactTechniqueEmail)";
$r = mysql_load_balanced_query($requete_derive);
$nb = mysql_num_rows($r);

if ($r && $nb > 0) {
	$data = array();
	while($r && $d = mysql_fetch_assoc($r)) {
		$Email						 = mb_strtolower(trim($d['Email']), PROJECT_CHARSET);
		$ContactPresseEmail 		 = mb_strtolower(trim($d['ContactPresseEmail']), PROJECT_CHARSET);
		$ContactPrincipalReroutEmail = mb_strtolower(trim($d['ContactPrincipalReroutEmail']), PROJECT_CHARSET);
		$ContactTechniqueEmail 		 = mb_strtolower(trim($d['ContactTechniqueEmail']), PROJECT_CHARSET);
		if($Email==$ContactPresseEmail) {
			$data[$DEF_MAILPRESSE]['data'][] = $d;
			$data[$DEF_MAILPRESSE]['ids'][] = $d["RefFiche"];
		}
		if($Email==$ContactPrincipalReroutEmail) {
			$data[$DEF_MAILREROUTAGE]['data'][] = $d;
			$data[$DEF_MAILREROUTAGE]['ids'][] = $d["RefFiche"];
		}
		if($Email==$ContactTechniqueEmail) {
			$data[$DEF_MAILTECH]['data'][] = $d;
			$data[$DEF_MAILTECH]['ids'][] = $d["RefFiche"];
		}
	}

	$countError = count($data[$DEF_MAILPRESSE]['data'])+count($data[$DEF_MAILREROUTAGE]['data'])+count($data[$DEF_MAILTECH]['data']);
	echo '
	<span style="font-weight:bold;">'.$countError.' Résultats</span><br />
	<table id="tab_result_'.$ID.'" class="sortable" cellspacing="1" cellpadding="3">
		<tr>
			<th class="sortcol">&nbsp;</th>
			<th class="sortcol">ID</th>
			<th class="sortcol">Email</th>
			<th class="sortcol">&nbsp;</th>
		</tr>';
	foreach($data as $emailType=>$info) {
		$emailData = $info['data'];
		$emailIDs = $info['ids'];

		foreach($emailData as $nn=>$datum){
			$RefsFiche = implode(",",$emailIDs);

			echo "<tr>";
			if($nn==0) {
				echo "<td rowspan='".count($emailIDs)."'>";
				echo $emailType;
 				echo "</td>";
			}
			echo "<td name='IdSoCiEtE'>".$datum["RefFiche"]."</td><td>".$datum["Email"]."</td>";
			if($nn==0) {
				echo "<td rowspan='".count($emailIDs)."'>";
				echo '<input type="button" value="VIDER TOUS" onclick="go_to_mailcontactprincipal(\''.$emailType.'\','.$ID.',\''.$RefsFiche.'\');" />';
				echo "</td>";
			}
			echo "</tr>\n";
		}
	}
	echo "</table>\n";
}
if (0 == $countError) {
    echo "<table cellspacing=1 cellpadding=3>\n";
    echo "<tr><th colspan=\"2\">Tout est OK</th></tr>\n";
	echo "</table>\n";

}

include("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php");
?>
