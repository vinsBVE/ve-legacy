<?
include("/home/dirind/www/".$SITE_NAME."/scripts/Translator.php"); 
include("/home/dirind/www/".$SITE_NAME."/scripts/Country.fun.php");

$text = '';
foreach($_POST as $key => $value) {
	if($key == "RequeteSelection")
		$value = rawurldecode($value);
	if($key == "civilite" || $key == "service" || $key == "fonction" || $key == "secteur" )
		$value = Translate($value);
	if( $key == "pays" )
		$value = getCountryName($value,$l);
	if( $key == "ZoneGeo" ) {
		$tab = explode(",",$value);
		for($i=0;$i<count($tab);$i++)
			$tab[$i] = getCountryName($tab[$i],$l);
		$value = join(",",$tab);
	}
	if( $key != "boutonEnvoyer" )
		$text .= "  $key :\t$value\n";
}

require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
$to         = 'tino@directindustry.com';
$subject    = 'Demande de location de fichier pour mailing';
$html       = null;
$moreheader = 'From:LocationFichierVisiteur@' . make_fin_url() . "\n" . 'BCC:technical@' . make_fin_url();
$format     = 'TXT';
mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
?>
<html>
<body>
<p align="center"><small><font face="Arial"><?php echo Translate(83);php?></font></small></p>
<p align="center"><br>
<br>
<a href="javascript:window.close();"><img src="/images_<?= $SITE_ID ?>/2ai/close-<?php echo $l;php?>.gif" border=0></a></p>
<p>&nbsp;<font face="Arial,Helvetica" size="1"></p>
<p align="center"></font><font color="#808080" face="Arial" size="1"><?php echo Translate(187);php?></font></p>
<p align="center">&nbsp;</p>

</body>
</html>