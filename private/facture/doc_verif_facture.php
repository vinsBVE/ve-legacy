<?php 
/**
 * @addtotheme Facturation Gestion de la facturation
 * @section doc_verif_facture.php
 * doc_verif_facture.php est la fenetre présentant les documentations de l'interfaces (principalement le code couleur des erreurs)
 */
include_once("/home/dirind/www/".Application::getSiteName()."/private/facture/select_facture.const.php");
include_once("/home/dirind/www/".Application::getSiteName()."/restricted/nifty/divArrondie.class.php");
$divArr = new divArrondie(array('divDoc'));
$divArr->setDegrade('divDoc', true);
?>
<html>
<head>
	<meta http-equiv="Content-Language" content="fr">
	<title>Documentation sur les cas de Factures en erreur</title>
    <link rel="stylesheet" type="text/css" media="all" href="/private/css/select_facture.css" />
	<?=$divArr->getHtmlHead()?>
</head>
<body id="bodyInterfaceSecondaire">
	<div id="divDoc" style="padding:10px; font-size:11px;">
		<?=$$txt?>
	</div>
</body>
</html>
