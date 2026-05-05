<?php
require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
$to         = _SUPPORT_MAIL_;
$subject    = 'Script Utilise';
$html       = null;
$text       = __FILE__;
$moreheader = null;
$format     = 'TXT';
mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
/** 
 * Erreurs demande non traitées depuis 15 jours
 * 
 */

include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/statutcom.inc.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/Degrade.func.php");

$ID = 32;

$requete_derive = "
	Select DemID , Demande.DateDemande , Demande.Societe , Societe.AssoCom, Societe.StatutCom, mailerror_demande.assocom_averti 
	From Societe 
	inner join mailerror_demande on Societe.ID = Demande.Societe 
	inner join Demande on mailerror_demande.DemID=Demande.ID
	Where mailerror_demande.status='1'
	and Societe.StatutCom > 0 and ".sql_degrade(false)." 
	and (( DAY(now()) - DAY(mailerror_demande.timestamp) )>=15 )
	Order by mailerror_demande.assocom_averti desc";

$societes = array();
$r_societe = mysql_load_balanced_query($requete_derive);

while($r_societe && $d_societe = mysql_fetch_assoc($r_societe)){
	if(empty($societes[$d_societe["Societe"]]["date"]) || $societes[$d_societe["Societe"]]["date"]>$d_societe["DateDemande"]){
		$societes[$d_societe["Societe"]]["date"] = $d_societe["DateDemande"];
	}
	$societes[$d_societe["Societe"]]["dem"][] = $d_societe["DemID"];
	$societes[$d_societe["Societe"]]["AssoCom"] = $d_societe["AssoCom"];
	$societes[$d_societe["Societe"]]["StatutCom"] = $d_societe["StatutCom"];
	if( $d_societe["assocom_averti"] && $d_societe["assocom_averti"]!='0000-00-00 00:00:00'){
		$societes[$d_societe["Societe"]]["assocom_averti"] = $d_societe["assocom_averti"];
	}
	/*if($d_societe["dateDemande"] && $d_societe["dateDemande"]!='0000-00-00 00:00:00'){
		if(empty($societes[$d_societe["Societe"]]["date_demande_min"]) || $societes[$d_societe["Societe"]]["date_demande_min"]>$d_societe["date_demande"]){
			$societes[$d_societe["Societe"]]["date_demande_min"] = $d_societe["date_demande"];
		}
	}*/
}


$tout_ok = true;
reset($societes);
if( count($societes) ) {
	$tout_ok = false;
    
    echo "<span style=\"font-weight:bold;\">".count($societes)." Résultats</span>\n<br />\n";
    
    echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=\"1\" cellpadding=\"3\">\n";
    echo "
        <thead>
        <tr>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">Societe</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),2);return false;\">StatutCom</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),3);return false;\">AssoCom</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),4);return false;\">NbDemande</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),5);return false;\">Deja averti ?</th>
        <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),6);return false;\">Date 1ère demande</th>
        </tr>
        </thead>\n";
    echo "<tbody>";
	while( list($idsociete, $d_societe) = each($societes)){
		echo "<tr><td name='IdSoCiEtE'>".$idsociete."</td><td>".$StatutCom2Txt[$d_societe["StatutCom"]]."</td>";
		echo "<td>".$d_societe["AssoCom"]."</td><td>".count($d_societe["dem"])."</td>";
		echo "<td><input type='button' value='Avertir AssoCom' onClick=\"correction_mail_demande_avertir_assocom('".$d_societe["AssoCom"]."','".join(",",$d_societe["dem"])."')\"></td>";
		echo "<td>".$d_societe["assocom_averti"]."</td>\n";
		echo "<td>".$d_societe["date"]."</td></tr>\n";
	}
    echo "</tbody>";
}
if( $tout_ok ) {
    echo "<table cellspacing=1 cellpadding=3>\n";
	echo "<tr><th colspan='6'>Tout est OK</th></tr>\n";
}
echo "</table>\n"; 


include("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php");
?>
