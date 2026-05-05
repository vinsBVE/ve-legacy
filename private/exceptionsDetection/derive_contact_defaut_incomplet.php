<?php
/**
 * @addtotheme detection_derives detection des derives
 * @section 94_contact_defaut_incomplet 94 Email du contact par défaut null
 * 
 * Annonceurs table must have a default contact for online companies
 *
 * - fichier : derive_contact_defaut_incomplet.php
 *
 *.
 */
include("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");
$ID = 94;
$req_access ="
	SELECT 
		Annonceurs.PublicationWeb, 
		Annonceurs.RefFiche,
		Annonceurs.MrMme4, 
		Annonceurs.Prenom4, 
		Annonceurs.Nom4,
		Annonceurs.Email, 
		Annonceurs.Language, 
		Annonceurs.TutoieVousvoie
	FROM Annonceurs
	WHERE 
	(
		((Annonceurs.PublicationWeb)=Yes) 
		AND ((Annonceurs.Email) Is Null OR (Annonceurs.Email)='') 
		AND	((Annonceurs.StatuCom)<>'DégradéDéfinitif')
	) OR (
		((Annonceurs.PublicationWeb)=Yes) 
		AND ((Annonceurs.Nom4) Is Null)
		AND	((Annonceurs.StatuCom)<>'DégradéDéfinitif') 
		AND	((Annonceurs.TutoieVousvoie)='Formel')
	) OR (
		((Annonceurs.PublicationWeb)=Yes) 
		AND ((Annonceurs.Nom4)='') 
		AND ((Annonceurs.StatuCom)<>'DégradéDéfinitif') 
		AND ((Annonceurs.TutoieVousvoie)='Formel')
	) OR (
		((Annonceurs.PublicationWeb)=Yes) 
		AND ((Annonceurs.Nom4) Is Null) 
		AND ((Annonceurs.StatuCom)<>'DégradéDéfinitif') 
		AND ((Annonceurs.TutoieVousvoie)='Formel')
	) OR (
		((Annonceurs.PublicationWeb)=Yes) 
		AND ((Annonceurs.Nom4)='') 
		AND ((Annonceurs.StatuCom)<>'DégradéDéfinitif') 
		AND ((Annonceurs.TutoieVousvoie)='Formel')
	) OR (
		((Annonceurs.PublicationWeb)=Yes) 
		AND ((Annonceurs.Prenom4) Is Null OR (Annonceurs.Prenom4)='') 
		AND ((Annonceurs.StatuCom)<>'DégradéDéfinitif')
		AND ((Annonceurs.TutoieVousvoie)='Familier')
	)
	ORDER BY Annonceurs.RefFiche;
";
$requete_derive = "
	SELECT 
		Annonceurs.PublicationWeb, 
		Annonceurs.RefFiche,
		Annonceurs.MrMme4, 
		Annonceurs.Prenom4, 
		Annonceurs.Nom4,
		Annonceurs.Email, 
		Annonceurs.Language, 
		Annonceurs.TutoieVousvoie
	FROM Annonceurs
	WHERE 
	(
		Annonceurs.PublicationWeb = '-1'
		AND (Annonceurs.Email IS NULL OR Annonceurs.Email = '')
		AND	Annonceurs.StatuCom != 'DégradéDéfinitif'
	) OR (
		Annonceurs.PublicationWeb = '-1' 
		AND Annonceurs.Nom4 IS NULL
		AND	Annonceurs.StatuCom != 'DégradéDéfinitif' 
		AND	Annonceurs.TutoieVousvoie = 'Formel'
	) OR (
		Annonceurs.PublicationWeb = '-1'
		AND Annonceurs.Nom4 = ''
		AND Annonceurs.StatuCom != 'DégradéDéfinitif'
		AND Annonceurs.TutoieVousvoie = 'Formel'
	) OR (
		Annonceurs.PublicationWeb = '-1'
		AND Annonceurs.Nom4 IS NULL 
		AND Annonceurs.StatuCom != 'DégradéDéfinitif'
		AND Annonceurs.TutoieVousvoie = 'Formel'
	) OR (
		Annonceurs.PublicationWeb = '-1'
		AND Annonceurs.Nom4 = ''
		AND Annonceurs.StatuCom != 'DégradéDéfinitif'
		AND Annonceurs.TutoieVousvoie = 'Formel'
	) OR (
		Annonceurs.PublicationWeb = '-1' 
		AND (Annonceurs.Prenom4 IS NULL OR Annonceurs.Prenom4 = '')
		AND Annonceurs.StatuCom != 'DégradéDéfinitif'
		AND Annonceurs.TutoieVousvoie = 'Familier'
	)
	ORDER BY Annonceurs.RefFiche;
";
$res = mysql_load_balanced_query($requete_derive);
$tout_ok = true;
if(!$res) echo mysql_error();

if( mysql_num_rows($res)>0){
	$tout_ok = false;
	echo "	<tr><td align='center' colspan='8'>".mysql_num_rows($res)." Résultats</td></tr>\n";

    echo "<span style=\"font-weight:bold;\">".mysql_num_rows($res)." Résultats</span>\n<br />\n";

    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=\"1\" cellpadding=\"3\">\n";
    echo "
            <thead>
            <tr>
				<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">PublicationWeb</th>
				<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),2);return false;\">RefFiche</th>
				<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),3);return false;\">MrMme4</th>
				<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),4);return false;\">Prenom4</th>
				<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),5);return false;\">Nom4</th>
				<th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),6);return false;\">Email</th>
                <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),8);return false;\">Language</th>
                <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),9);return false;\">TutoieVousvoie</th>
                </tr>
            </thead>\n";
    echo "<tbody>";
	while($row = mysql_fetch_assoc($res)) {
		/*
	    echo "
	    <tr>
	       <td>" . join('</td><td>', $row) . "</td>
	    </tr>";
		*/
	    echo "
	    <tr>
	       <td>" . $row["PublicationWeb"] . "</td>
	       <td name='IdSoCiEtE'>" . $row["RefFiche"] . "</td>
	       <td>" . $row["MrMme4"] . "</td>
	       <td>" . $row["Prenom4"] . "</td>
	       <td>" . $row["Nom4"] . "</td>
	       <td>" . $row["Email"] . "</td>
           <td>" . $row["Language"] . "</td>
           <td>" . $row["TutoieVousvoie"] . "</td>
           </tr>";
	}
    echo "</tbody>";
}
if( $tout_ok ) {
    echo "<table cellspacing='1' cellpadding='3'>\n";
	echo "<tr><thead><th align='center' colspan='8'>Tout est OK</th></tr></thead>\n";
}
echo "</table>\n";
include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php";
?>
