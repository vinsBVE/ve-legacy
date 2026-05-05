<?php
if(FALSE === isset($SITE_NAME)){
	$SITE_ID = $argv[1];
	$SITE_NAME = $argv[2];
	require_once "/home/dirind/www/www/scripts/CronEnvironnement.php";
}

require_once Application::getPathBeginning() . '/scripts/header_global.inc.php';
require_once Application::getPathBeginning() . '/private/GenererRecapCommerciaux.class.php';

echo "Exporting data in progress...\n";
$recap = new GenererRecapCommerciaux();
$recap->GenererTableauRecapCommerciaux();

if($recap->getErrorMessage()){
	echo "Some errors in mysql occur, some data might not be exported successfully\n";
	echo "Mysql errors have been sent to technical-debug@directindustry.com\n";
	mail_htmltxt("technical-debug@directindustry.com", "Exporting Data Mysql Errors", "Mysql errors:\n".$recap->getErrorMessage(), "From:GenererRecapCommerciaux-Error@".make_fin_url()."\r\n");
}
else{
	echo "Data exporting done successfully!\n";
}
unset($recap);
?>