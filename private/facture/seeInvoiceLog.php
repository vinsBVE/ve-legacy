<?php
/**
 * Fichier destiné à fournir une interface pour consulter les différents log
 * existants sur l'interface de gestion des factures.
 *
 */
include_once("/home/dirind/www/".Application::getSiteName()."/private/facture/InvoiceTool.class.php");
define("PAGE_TITLE", "Log interface facturation - ".Application::getSiteName());
$objFact = new InvoiceTool();
// Récupération des dates pour lesquelles il y a des logs.
$tab_date = $objFact->getLogDateAvailable();
// Récupération du contenu des log
$checkedAction = Application::isSetRequestParameter('action') ? 'checked="checked"' : '';
$checkedMailFact = Application::isSetRequestParameter('mail_facture') ? 'checked="checked"' : '';
$date = Application::getRequestParameterValue('date', '');
if (mb_strlen($date, PROJECT_CHARSET)) {
	$arDate = explode('-', $date);
    $typ = (int)Application::isSetRequestParameter('action');
    $typ .= (int)Application::isSetRequestParameter('mail_facture');
}
else{
    // on a pas de date selectionnée premier chargement
    // valeur par defaut
    $checkedAction = 'checked="checked"';
    $arDate = current($tab_date);
    $typ = "10";
}
$out = $objFact->getLogByDate($arDate[0],$arDate[1],$arDate[2],$typ);
echo '<?xml version="1.0" encoding="' . PROJECT_CHARSET . '"?>'."\n";
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//FR" "DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="fr" lang="fr">
<head>
	<title><?php echo PAGE_TITLE;?></title>
	<meta http-equiv="Content-type" content="text/html; charset=<?=PROJECT_CHARSET?>" />
	<meta http-equiv="content-language" content="fr" />
	<meta http-equiv="Content-Style-Type" content="text/css" />
	<link rel="stylesheet" type="text/css" media="all" href="/private/css/select_facture.css" />
</head>
<body>
	<form id="form" method="post" action="seeInvoiceLog.php">
		<div id="content">
            <div class="divInterfaceLog">
				<table style="width:100%">
					<tr>
						<td style="text-align:left;">
                    		Date pour lesquelles un log existe :
                    		<select id="date" name="date">
<?php
foreach($tab_date as $ind=>$arDate){
	$lib_date = $arDate['d']." / ".$arDate['m']." / ".$arDate['Y'];
	$selected = ($date==$ind) ? 'selected="selected"' : '';
	echo '
								<option '.$selected.' value="'.$ind.'">'.$lib_date.'</option>';
}
?>
                    		</select>
                    		<input 	type="button" onclick="javascript:document.getElementById('form').submit();" value="Voir les logs de cette journée" />
                		</td>
                		<td style="text-align:right;">
                    		<div style="background:#FFFFFF; width:80px; height:25px; padding:5px; border:2px groove #222288">
								<a href="https://admin.directindustry.fr/private/facture/seeInvoiceLog.php" title="DI"><img src="http://img.directindustry.fr/images_di/2ai/roul-anime-b.gif" width="20" height="20" alt="di" border="0" /></a>
								<a href="https://admin.nauticexpo.fr/private/facture/seeInvoiceLog.php" title="NE"><img src="http://img.nauticexpo.fr/images_ne/2ai/roul-anime-b.gif" width="25" height="24"  alt="ne"  border="0" /></a>
								<a href="https://admin.medicalexpo.fr/private/facture/seeInvoiceLog.php" title="ME"><img src="http://img.medicalexpo.fr/images_me/2ai/roul-anime-b.gif" width="25" height="24"  alt="me"  border="0" /></a>
								<a href="https://admin.archiexpo.fr/private/facture/seeInvoiceLog.php" title="AE"><img src="http://img.archiexpo.fr/images_ae/2ai/roul-anime-b.gif" width="25" height="24"   alt="ae" border="0" /></a>
                    		</div>
                		</td>
                	</tr>
				</table>
			</div>
            <div style="text-align:left;" >
                <?=$out?>
            </div>
		</div><!--id content-->
	</form>
</body>
</html>
