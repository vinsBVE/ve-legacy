<?php
/**
 * Interface de gestion des liens cassé des étiquettes
 */
require_once('/home/dirind/www/'.$SITE_NAME.'/private/find_broken_links.inc.php');
include_once('/home/dirind/www/'.$SITE_NAME.'/restricted/restricted_auth.fun.php');
include_once('/home/dirind/www/'.$SITE_NAME.'/restricted/helpZone/helpZoneAffichage.class.php');

//==============================================================================================================================
/* Données pour les liens des étiquettes */
//==============================================================================================================================
$etiquetteTitle = 'Liens Etiquettes';
$etiquetteFields[] = 'Ref';
$etiquetteFields[] = 'Url du lien';
$etiquetteFields[] = 'Type';
$etiquetteFields[] = 'Texte du lien (seuelement pour link)';

$etiquetteSql = 'SELECT * FROM EtiquetteBrokenLinks WHERE 1 ORDER BY ID';
$etiquetteResult = mysql_load_balanced_query($etiquetteSql);

$etiquetteData = array();
while ($rowResult = mysql_fetch_object($etiquetteResult)) {
	$rowData = array();
	$cellData = array();
	// Liste des urls en erreur (pour pouvoir blacklister);
	$errorUrls = array();
	$rowId = 'etiquete_' . $rowResult->ID;
	$rowData['id'] = $rowId;
	if ($rowResult->LienWeb > 30) {
		$rowData['class'] = 'lotsOfWebError';
	}
	$Url = rawurldecode($rowResult->Url);
	// si l'url est trop longue on la reduit pour l'affichage
	if (mb_strlen($Url, PROJECT_CHARSET) > 45) $Url = mb_substr($rowResult->Url, 0, 20, PROJECT_CHARSET) . '[...]' . mb_substr($rowResult->Url, -15, NULL, PROJECT_CHARSET);

	$cellData[] = array('content' => '<a href="/restricted/detailComment.php?id='.$rowResult->Ref.'&type='.$rowResult->RefType.'&idBrokenLink='.$rowResult->ID.'#BrokenLink" onclick="window.open(this.href, \'Etiquette\', centered_param(1000,600)+\',status=no,scrollbars=yes,menubar=no\'); return false;">'.$rowResult->RefType.' '.$rowResult->Ref.'</a>');
	$cellData[] = array('content' => '<a href="'.$rowResult->Url.'" target="_blank">'.$Url.'</a>');
	$Type = $rowResult->LinkType;
	if(strcmp($rowResult->Reason, 'File Size Error') === 0) {
		$Type .= ' (File Size Error)';
	}
	$cellData[] = array('content' => $Type);
	$cellData[] = array('content' => $rowResult->LinkText);
	$rowData['cells'] = $cellData;
	$etiquetteData[] = $rowData;
}
mysql_free_result($etiquetteResult);
/* FIN: Données pour les liens étiquettes */
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="fr" lang="fr">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>" />
<title>Détection des liens cassés dans les étiquettes</title>
<link href="/private/find_broken_links.css.php" rel="stylesheet" type="text/css" />
<style type="text/css">
.brokenLinksResult {
	margin-bottom: 20px;
}

.brokenLinksResult td {
	padding: 10px;
}
</style>
</head>
<body>
<?php
$__GLOB__->NoteDebug->Calque();
$__GLOB__->NoteDebug->Wiki('interface_liens_casses_etiquette', 2);
?>
<h1 style="padding-bottom: 5px;">Détection des liens cassés <span>Etiquettes</span>
</h1>
<div style="margin-top: 10px;">
</div>
<?php
$etiquetteSection = new BrokenLinksSection($etiquetteTitle, $etiquetteFields, $etiquetteData);
echo $etiquetteSection->render();
?>
</body>
</html>
