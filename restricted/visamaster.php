<?php
include("/home/dirind/www/".$SITE_NAME."/scripts/Translator.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/PHPExec.class.php");

include("/home/dirind/www/".$SITE_NAME."/private/facture/InvoiceTool.class.php");
$tabArgs = array($ref,null);
$fact = $__GLOB__->createObject("InvoiceTool",$ref,$tabArgs);
$Language = $fact->get('Language');

$make_url = make_url_site($l,"IMG");

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
   "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="<?php echo $fact->Language ?>" lang="<?php echo $fact->Language ?>">
<head>
	<title><?= $SITE_LABEL ?></title>
	<meta http-equiv="content-type" content="text/html;charset=<?=PROJECT_CHARSET?>" />
	<style type="text/css">
	html {
		font-family: Arial, helvetica, sans-serif;
		text-align: center;
		text-align: center;
	}
	.error {
		width: 600px;
		margin: 0 auto;
		padding: 20px 0;
		background-color: #FF0000;
		color: #FFFFFF;
		font-weight: bold;
		font-size: 10pt;
		line-height: 150%;
	}
	.error a {
		color: #FFFFFF;
	}
	</style>
</head>
<body>
	<p>
		<img src="http://<?php echo make_url_site($fact->Language, 'img') ?>/images_<?php echo $__GLOB__->SITE_ID() ?>/2ai/visa_accueil.jpg" alt=""/><br/><br/>
	<small><?php
$Content = Translate(635, $Language);
$Content = str_replace(array('%%ref%%', '%%cur%%', '%%amo%%'), array($fact->get('NdeFacture'), $fact->get('EuroDolar'), round($fact->getMontantPaiementTotal(), 2)), $Content);
echo $Content;
?></small></p>
<p>
<?php
$failed = false;
$code = 0;
$error = '';
$message = '';

$path_bin = '/home/dirind/www/'.$__GLOB__->SITE_NAME().'/cyberplus_v600/bin/request';
$params = $fact->getCBParams();
if($params[1] == 1) {
	$message = $params[2];
}
else {
	echo '<p><small>'.Translate(638, $Language).'</small><br/>'.Translate(613, $Language).'</p>';
	//Save into PHPExec, then run command.  Send mail for errors.
	if( PHPExec::isValidAbsolutePath($path_bin) ){
		$result = PHPExec::run($path_bin.' '.$params[0]);
	}
	else{
		PHPExec::notifyValidationError();
	}
	$tableau = explode ('!', $result);
	if(count($tableau)) {
		$failed = false;
		$code = $tableau[1];
		$error = $tableau[2];
		$message = $tableau[3];
	}
	else {
		$failed = true;
	}
	if($failed || (($code == '') && ($error == ''))) {
        require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
        $to         = _SUPPORT_ . make_fin_url();
        $subject    = 'fpOK.php::erreur appel request';
        $html       = null;
        $text       = 'executable request non trouve ' . $path_bin . "\n--\n" . date('Y-m-d H:i:s');
        $moreheader = 'From:cyberplus@' . make_fin_url();
        $format     = 'TXT';
        mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
	}
	elseif($code != 0) {
        require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
        $to         = _SUPPORT_ . make_fin_url();
        $subject    = 'paiementCB.php::Erreur appel API de paiement.';
        $html       = null;
        $text       = 'message erreur : ' . $error . "\n--\n" . date('Y-m-d H:i:s');
        $moreheader = 'From:cyberplus@' . make_fin_url();
        $format     = 'TXT';
        mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
	}
}
?>
</p><br/>
<?php echo $message ?><br/><br/>
<?php echo $fact->echeancierHTML() ?>
</body>
</html>
