<?php
/**
 *
 * @addtotheme Facturation
 * @section mail_facture.php
 * Script chargé de gérer l'envoi d'une facture ou d'une relance par mail, éventuellement pour test
 * Appeller depuis l'interface : /private/facture/select_facture.php
 * (Envoyer par mail Envoyer pour test	Envoyer relance Envoyer relance pour test)
 * ou après transformation [Filtrer les propositions a facturer par mail] + [Transformer le fa cochées en facture]
 * ( en bas de page figure un lien envoyer les factures pour test...)
 * En mode "test" le mail par à copiefacture@directindustry.com et bcc au developpeur.
 *
 * Les log s'affichent sur cette page qui est immediatement fermée par un "window.close();" en bas de page.
 * Un fichier de log enregistre tout les messages envoyés par jour dans /tmp_ressources/log_mail_facture/
 *
 * Pour loguer les actions à l'écran et dans un fichier log defini dans la classe InvoiceTool merci d'utiliser :
 * <strong>$outilFacture->sendFeedback()</strong> en fournissant comme param le message
 * le second param est une chaine devant comporter les 4 différentes classe css: logNouveau, logNormal, logErreur ou logYoupi
 * pour être afficher à l'écran
 *
 */

 /* testof notes
imap_ savebody pour sauvegarder le mail fraichement récupéré
mail:	relance-facture@directindustry.com
login: 	relance-facture
pass: 	rholmovaipayeur


Les différentes valeurs de TypeFacture:
- Facture				quand on envoie les factures
- TestFacture			quand on envoie les factures pour test
- RelanceGraduee		nouveau système de "ripostes graduées"

pour les options de imap_search voir la RFC 2060 Section 6.4.4. c'est beautiful

 */

ini_set("max_execution_time","0");
include_once("/home/dirind/www/".Application::getSiteName()."/scripts/cookies.fun.php");
include_once("/home/dirind/www/".Application::getSiteName()."/scripts/Translator.php");
require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
include_once("/home/dirind/www/".Application::getSiteName()."/scripts/load_balancer.php");

include_once("/home/dirind/www/".Application::getSiteName()."/private/facture/mail_facture.fun.php");
include_once("/home/dirind/www/".Application::getSiteName()."/private/statutcom.func.php");

include_once("/home/dirind/www/".Application::getSiteName()."/restricted/waitSearch.class.php");
include_once("/home/dirind/www/".Application::getSiteName()."/private/facture/InvoiceTool.class.php");
require_once('/home/dirind/www/'.Application::getSiteName().'/private/facture/Invoicing.class.php');
require_once('/home/dirind/www/'.$SITE_NAME.'/private/facture/Invoicing.class.php');

$waitSearch = new waitSearch("Envoi des mails en cours... Veuillez patienter");
$waitSearch->transparance = '80';
$outilFacture = new InvoiceTool();
$urlFact = '/home/dirind/www/'.Application::getSiteName().'/private/facture';

//initialisation script
$envois = Application::getRequestParameterValue('Envoi_checked', array());
$nbEnvois = count($envois);
echo '<?xml version="1.0" encoding="' . PROJECT_CHARSET . '"?>'."\n";

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//FR" "DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="fr" lang="fr">
<head>
  <title>Traitement des factures - <?php echo(Application::getSiteName()); ?></title>
  <meta http-equiv="Content-type" content="text/html; charset=<?=PROJECT_CHARSET?>" />
  <meta http-equiv="content-language" content="fr" />
  <meta http-equiv="Content-Style-Type" content="text/css" />
  <link rel="stylesheet" type="text/css" media="all" href="/private/css/select_facture.css" />
  <?=$waitSearch->getHtmlHead()?>
  <script type="text/javascript">
  	function fermer(){
		//on teste si la fenetre mère est "select_facure.php");
		var urlParent = window.opener.document.location.toString();
		var er = new RegExp('select_facture.php');
		if(urlParent.search(er) != '-1'){
			//si oui on recharge
			window.opener.document.location.reload();
		}
		else{
			//on teste si la fenetre grand-mère est "select_facure.php");
			urlParent = window.opener.window.opener.document.location.toString();
			if(urlParent.search(er) != '-1'){
				//si oui on recharge
				window.opener.window.opener.document.location.reload();
			}
		}
		window.close();
	}
  </script>
</head>

<body>
<?php

echo $waitSearch->getHtmlBody();flush();
$outilFacture->sendFeedback('Envoi de '.$nbEnvois.' mails', 'logNouveau', true);

// Pour pouvoir facilement tester l'envoi des mails par facture (pour lila donc en prod)
// on peut ajouter 'Test' dans le type de facture.
if(!isset($envoi_mail)) {
	$envoi_mail = false;
}
if (mb_strpos($typeFacture, 'Test', 0, PROJECT_CHARSET) !== FALSE) {
    $typeFacture = str_replace('Test', '', $typeFacture);
    $envoi_mail = "Test";
    $outilFacture->sendFeedback("\$typeFacture comporte 'test'");
}

// Tableau de couleurs pour les lignes du tableau de recap
$outilFacture->sendFeedback('Script: "mail_facture.php" - Type de facture: "'.$typeFacture.'"', 'logNormal');

//-------------------------------------------------------
//-------------------------------------------------------
$invoicing = new Invoicing($envoi_mail);
$successId = array();
foreach($envois as $id) {
	$id = explode('_', $id);
	$proposalID = $id[1];

    if($invoicing->dejaEnvoyee($proposalID, $typeFacture)){
		$outilFacture->sendFeedback('Facture numero : '.$proposalID.' deja envoyée', 'logErreur', true);
	} else {
		$result = $invoicing->process($proposalID);
	}

	if(is_array($result)) {
		$successId[] = $result;
	}

}
if (!$envoi_mail) {
	foreach ($successId as $data) {
		if ($data['level'] > 0) {
			Invoicing::$invoiceObj->sendFeedback('Archivage du mail de relance '.$data['level'].' de la facture '.$data['invoiceID'].' (NumPF '.$data['proposalID'].')', 'logNormal', true);
			Invoicing::$invoiceObj->sendFeedback('mail archivé.', 'logYoupi', true);
		}
	}
}

//-------------------------------------------------------
//-------------------------------------------------------

echo $waitSearch->cacher();
?>
<div style="margin:auto; text-align:center"><a style="color:black" href="#" onclick="fermer();">Fermer la fenêtre</a><br /><br /></div>
</body>
</html>
