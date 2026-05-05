<?php
/*
 * @addtotheme Facturation Gestion de la facturation
 * @section automatedMailing.cron.php
 * This script is run every day at 20:00 and automatically sends level 1, 2 and 3 relances.
 * Script arguments:
 * $SITE_ID ('di', 'ae' or 'ne')
 * $SITE_NAME ('www', 'devf' ...)
 * php -f  /home/dirind/www/devf/private/facture/automatedMailing.cron.php di devf
 */
error_reporting(E_ALL^E_NOTICE);

//cron initialisations
if( !$SITE_ID && $argv[1] ) $SITE_ID = $argv[1];
if( !$SITE_NAME && $argv[2] ) $SITE_NAME = $argv[2];
if (isset($argv[1])) {
    include("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
    echo("Inclusion cron environment\n");
}
if (!$SITE_ID && !$SITE_NAME) {
    die("This script cannot be run without SITE_ID or SITE_NAME ...\n");
}

//This script should not be processed on saturdays or sundays
if( date("D")=="Sat" || date("D")=="Sun" ) {
	die("Neither on saturdays nor on sundays!");
}

// Date courante.
$today = date('Y-m-d');

// Désactivé pour les congés d'été.
if ($today >= '2014-07-31' && $today <= '2014-08-15') {
    die("Disabled during summer holidays.");
}

// Désactivé pour les congés d'hivers.
if ($today >= '2014-12-24' && $today <= '2015-01-04') {
    die("Disabled during winter holidays.");
}

if(Application::getIsCron()) { //Under cron environment, text is saved into a log file
    // init du log
	function txtcr($text) {
	}
} else { //otherwise, text is displayed into navigator
	function txtcr($text) {
		echo($text);
	}
}
class dummyWaitSearch { public function sortir($txt) {} }

//Other includes
include_once("/home/dirind/www/".$SITE_NAME."/private/facture/select_facture.const.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/facture/Invoicing.class.php");
// avant tout on va réarchiver les mails qui auraient été oubliés.
include_once("/home/dirind/www/".$SITE_NAME."/private/facture/reArchivingSentEmails.class.php");
$invoicing = new Invoicing();
//Only level 1, 2 and 3 relances for now
$tabRelances = array("1" => $sqlRelanceNiv1,"2" => $sqlRelanceNiv2,"3" => $sqlRelanceNiv3);
$successSending = array();

foreach($tabRelances as $level => $sqlReq) {
	txtcr("------------------------------------------------------Sending level ".$level." relances.<br/>");
	//First, we get the IDs of the factures we want to send (level 1, 2 and 3 relances)
	$res = mysql_load_balanced_query($sqlReq);
	if($res===false) {
		$invoicing->sendFeedback( "MYSQL Error: ".$sqlReq." => ".mysql_error(), 'logErreur', true);
	}
	else {
		$invoicesDetails = array();
		$nbRelances = mysql_num_rows($res);
		if($nbRelances>0) {
			txtcr("Number of relances for this level: ".$nbRelances."<br/>");
			while($row = mysql_fetch_assoc($res)) {
				$invoicesDetails[$row['NumPF']] = array(
					'proposalID' => $row['NumPF'],
					'invoiceID' => $row['NdeFacture']);
			}
		}
		//Then we include the mail script after having set up the right variables

		$invoicing->sendFeedback('Envoi auto des relances '.$level, 'logNouveau', true);
		$invoicing->sendFeedback('Script: /private/facture/automatedMailing.cron.php', 'logNormal');
		$waitSearch = new dummyWaitSearch();

		//-------------------------------------------------------
		//-------------------------------------------------------
		foreach($invoicesDetails as $proposalID => $details) {
			$result = $invoicing->process($proposalID);
			if(is_array($result)) {
				$successSending[] = $result;
			}
		}
		//-------------------------------------------------------
		//-------------------------------------------------------

		txtcr($html);
	}
}

$suffix = '';
if($__GLOB__->CONTEXT() == 'DEV') {
	$suffix = '-dev';
}
$count = 1;
foreach($successSending as $invoice) {
	echo $waitSearch->sortir('<b>Etape 2/2</b>: sauvegarde des relances envoyées ('.($count++).'/'.$sendingCount.')');
}

$reArchivingControl = new reArchivingSentEmails($SITE_ID,$invoicing);
$reArchivingControl-> proceedToReArchiving();
?>
