<?
if( !$SITE_ID && $argv[1] ) $SITE_ID = $argv[1];
if( !$SITE_NAME && $argv[2] ) $SITE_NAME = $argv[2];
if( !$SITE_ID && !$SITE_NAME ) die("Aucun site spécifié ...");
if(isset($argv[1]) ) {
  include "/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php";
  // pour activer les commentaires de debug
  // $NoteDebug->Affiche = true; // economise la memoire si false
  // $NoteDebug->DirectActif( true ); // affiche en context de cron // 2 pour les erreurs uniquement
}

$sql = "SELECT COUNT(ID) FROM DetecterDerives WHERE DateCrea>'".date('Y-m-d',strtotime("-1 week"))."' AND Ordre=0 AND modification!='1'";
$r = mysql_load_balanced_query($sql);
if( $r ) {
	list( $NbCreaNew ) = mysql_fetch_array($r);
}else {
	$NbCreaNew = false;
}

$sql = "SELECT COUNT(ID) FROM DetecterDerives WHERE Ordre=0 AND modification!='1'";
$r = mysql_load_balanced_query($sql);
if( $r ) {
    list( $NbCrea ) = mysql_fetch_array($r);
}else {
    $NbCrea = false;
}

$sql = "SELECT COUNT(ID) FROM DetecterDerives WHERE modification='1' AND Ordre>0 AND Etat='on' ";
$rr = mysql_load_balanced_query($sql);
if( $rr ) {
	list( $NbModif ) = mysql_fetch_array($rr);
}else {
	$NbModif = false;
}
    
$sql = "SELECT COUNT(ID) FROM DetecterDerives WHERE (modification='1' AND Ordre=0 ) OR ( Etat!='on' AND Ordre>0)";
$rr = mysql_load_balanced_query($sql);
if( $rr ) {
    list( $NbModifHs ) = mysql_fetch_array($rr);
}else {
    $NbModifHs = false;
}

if( $NbModif || $NbModifHs || $NbCrea ) {
    require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
    $to         = _SUPPORT_DI_MAIL_;
	$subject = "Trac = A5_0 : Dérives (Les nouveautées de la semaine ...)";
	$text = "";
	if( $NbCreaNew ) $text.= "\n * ".$NbCreaNew." nouvelles dérives ont été crées depuis le ".date('Y-m-d',strtotime("-1 week"))." ";
    if( $NbCrea-$NbCreaNew ) $text.= "\n * ".($NbCrea-$NbCreaNew)." nouvelles dérives sont en attente ";
	if( $NbModif ) $text.= "\n * ".$NbModif." dérives actives attendent des modifications ";
    if( $NbModifHs ) $text.= "\n * ".$NbModifHs." dérives en attente attendent des modifications ";
	$text.= "\n\n\n".'https://admin.directindustry.fr/private/exceptionsDetection/detecter_derives.news.php'."\n";
	echo $text;
	
    $html       = null;
    $text       = date('Y-m-d H:i:s') . $txt;
    $moreheader = 'From: derives.news@' . make_fin_url() . "\n" . 'Content-Description: Inform-News-Derives';
    //$other_parameter = '-f mail.error@' . make_fin_url();
    $format     = 'TXT';
    mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
}
?>
