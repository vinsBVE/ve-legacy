<?php

include("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
include("/home/dirind/www/".$SITE_NAME."/scripts/cookies.fun.php");

$sujet = "Traitement Erreur demande en retard";
$corps = "Bonjour ".$assocom.",\n\n".count(explode(",",$dem))." Erreur(s) demande à traiter en urgence, décocher l'annonceur éventuellement : \n";
$corps .= "https://admin.".make_fin_url()."/private/correction_mail_demande.php?assocom=".$assocom."&dem=".$dem;
if (mb_strpos($dem, ",", 0, PROJECT_CHARSET) === FALSE) {
	$corps .= "#dem_".$dem;
}

$corps .= "\n\n--\n".date("Y-m-d H:i:s")."\n";

$header = "From:derive_erreurs_demande_15j_avertir@".make_fin_url();
$to = $assocom;
//$q = "select Email from Signature where AC='".$assocom."' ";
$q = "select email from common.SignatureVE where ID='".$assocom."' ";
$r = mysql_load_balanced_query($q);
if($r && $d=mysql_fetch_assoc($r)){
	//$to = $d["Email"];
	$to = str_replace("§?web-com?§",make_fin_url("En"),$d["email"]);
}
require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
$subject    = $sujet;
$html       = null;
$text       = $corps;
$moreheader = $header;
$format     = 'TXT';
mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);

$q = "update mailerror_demande set assocom_averti=NOW() where DemID in (".$dem.") ";
$r = mysql_load_balanced_query($q);
?>
<center>
Mail envoyé à <?=$to?>.<br>
Fermeture automatique de la fênetre dans 5 secondes.
</center>
<script language='javascript' type='text/javascript'>window.setTimeout('window.close()',5000);</script>
