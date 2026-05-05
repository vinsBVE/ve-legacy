<?php
include("/home/dirind/www/".$SITE_NAME."/scripts/Translator.php");
if( $_GET["l"] ) $l = $_GET["l"];
?>
<html>
<head>
<title><?= $SITE_LABEL ?>-Help</title>
<meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>">
<link href="/scripts/global.css.php" rel="stylesheet" type="text/css">
<meta NAME="ROBOTS" CONTENT="noindex,nofollow">
</head>
<body bgcolor="<?= $SITE_BGCOLOR ?>" vlink="#0000FF" alink="#0000FF">
<p align="center">
<table border="0" cellspacing="15" cellpadding="0" cellpadding="0">
<tr><td><a border="0" href="/"><img border="0" src="/images_<?= $SITE_ID ?>/2ai/roul-anime.gif"><img border="0" src="/images_<?= $SITE_ID ?>/2ai/logo-di.gif"><br><img border="0" src="/images_<?= $SITE_ID ?>/2ai/tgin-s.gif"></a></td></tr>
</table></p>
<blockquote>
<?php
$html = Translate($Text,$l);
if( $Text == "391" ) {
	include_once Application::getPathBeginning() . '/data_' . Application::getSiteId() . '/nb_abonnes.inc.php';
	if( $nb_abo ) {
		$html = str_replace("%%NbALL%%",number_format($nb_abo["ALL"],0,"","."), $html);
	}
}

echo $html;
?>
</blockquote>
<br>
<p align="center"><a href="javascript:window.close();">
 <img src="/images_<?= $SITE_ID ?>/2ai/close-f-<?php echo $l; php?>.gif" alt="<?php echo Translate(437); php?>" border="0"></a></p>

<?= Translate(376,$l); ?>

</body>
</html>
