<?php
include_once '/home/dirind/www/'.$__GLOB__->SITE_NAME().'/private/salon/libSalon.class.php';
include_once('/home/dirind/www/'.$__GLOB__->SITE_NAME().'/const/salon.const.php');
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/restricted/waitSearch.class.php");

// On force le typage du paramètre GET `s` afin de se prémunir d'éventuelles tentatives d'injection SQL.
$s = (int)$s;

$waitSearch = new waitSearch();
//construction de la classe outil
$libSalon = new LibSalon();
$ListePays = '('.SALON_ZONEGEO_PAR_DEFAUT.')';
//Récupere la liste des salons a afficher
$orderBy 			= trim( str_replace( '_', ' ', $_GET['orderBy']) );
$ajoutDirect 		= $_GET['ajoutDirect'];
$showList			= $_GET['showList'];
$nomSalonRecherche 	= ($_POST['nomSalonRecherche'] ? $_POST['nomSalonRecherche'] : false);
$country 			= ($_POST['country'] ? $_POST['country'] : false);
$detailTime			= ($_POST['date'] ? $_POST['date'] : false);

if($country == 'All'){
	$country = false;
}
if($detailTime == 'All'){
	$detailTime = false;
}

$listeSalon = $libSalon->getListeOnlineSalon(false, $ListePays, $orderBy, false, $nomSalonRecherche, $country, $detailTime);
$aucunResultat = (count($listeSalon)>0) ? false : true;
//Récupère la liste des participations
$listeParticipation = $libSalon->getSalonParticipation($s);

$droit = BackOffice::getPermission();

$language = $__GLOB__->getVar('l');

$sqlCountry = "
				SELECT DISTINCT C.C_$language, C.ID
				FROM Salon S
				LEFT JOIN common.Country C ON C.ID=S.pays
				ORDER BY C.C_$language ASC
 				";
$resultCountry = mysql_load_balanced_query($sqlCountry);
while($row = mysql_fetch_assoc($resultCountry)){
	$countryList[] = $row;
}

$dateDetails = array();
$dateDetails = $libSalon->getListDate($ListePays);

//rendu html
$html = '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<head>
	<meta http-equiv="Page-Exit" content="blendTrans(Duration=0.5)" />
    <link href="/restricted/FicheSociete_Style.css" rel="stylesheet" type="text/css"/>
	<link href="/restricted/ExhibitionList.css" rel="stylesheet" type="text/css"/>
	<style type="text/css">
		/* redéfinition de style: le style par défaut est dans ExhibitionList.css */
		#listeSalonParticipationDiv {
			border:0px;
			height:450px;
			width:90%;
			margin-top:0px;
			text-align:center;
		}
		#ListeSalonParticipationTable {
			width:100%;
		}
		#listeSalonParticipationContainer {
			border:0px;
			height:415px;
			overflow-y : scroll;
			overflow-x : hidden;
		}
		#listeSalonParticipationDiv input {
			font-size:13px;
			text-align:left;
		}
		#listeSalonParticipationDiv  select {
			font-size:13px;
		}
		#listeSalonParticipationDiv  #finSalon, #listeSalonParticipationDiv #debutSalon  {
			text-align:center;
		}

		/* fin redéfinition de style */
	</style>
	<style type="text/css">
		#country{
			width:180px;
		}
		#date{
			width:140px;
		}
		#nomSalonRecherche{
			width:215px;
		}
		#ajoutDirect a{
			font-size : 15px;
		}
		#showExhibitionList{
			height : 35px;
			background-color:#FFFFFF;
		}
		#showExhibitionList td{
			text-align:center;
		}
		#showExhibitionList a{
			font-family: Verdana;
			font-size : 12px;
			text-align:center;
			color : #0000CC;
			background-color:#FFFFFF;
			text-decoration : none;
		}
	</style>
	<link href="/restricted/ExhibitionListAdd.css" rel="stylesheet" type="text/css"/>
    <script type="text/javascript" src="/restricted/ExhibitionList.js"></script>
	'.$waitSearch->getHtmlHead().'
	<script language="javascript" type="text/javascript" src="/lib/jquery/jquery.js" ></script>
	<script language="javascript" type="text/javascript" src="/lib/jquery/plugins/jquery.autocomplete.hack/jquery.autocomplete.js"></script>
	<link rel="stylesheet" type="text/css" href="/lib/jquery/plugins/jquery.autocomplete.hack/jquery.autocomplete.css" />
	<link rel="stylesheet" type="text/css" href="/lib/jquery/releases/jquery.ui/1.8.17/css/ui-lightness/jquery-ui.css" />
    <script type="text/javascript" src="/lib/jquery/releases/jquery.ui/1.8.17/jquery-ui.js"></script>
    <title>'.Translate(1600, $__GLOB__->getVar('l')).'</title>
</head>

<body style="background-color:'.$SITE_BGCOLOR.';text-align:center;">
	'.$waitSearch->getHtmlBody().'
	<form name="recherche" id="recherche" action="'.$_SERVER['PHP_SELF'].'" method="post">
        <input type="hidden" name="s" value="' . $s . '" />
        <input type="hidden" name="w" value="' . $w . '" />
        <input type="hidden" name="droit" value="' . $droit . '" />
		<div id="titre">'.Translate(1600, $__GLOB__->getVar('l')).'</div>
		<div id="rechercheDiv" style="height:60px">
			<table id="searchExhibition" cellspacing="10" cellpadding="0" style="width:100%">
				<col width="200px" />
				<col width="170px" />
				<col width="300px" />
				<tr>
					<td style="text-align:left">'.Translate(6, $__GLOB__->getVar('l')).'</td>
					<td style="text-align:left">'.Translate(8, $__GLOB__->getVar('l')).'</td>
					<td style="text-align:left">'.Translate(1601, $__GLOB__->getVar('l')).'</td>
				</tr>
				<tr>
					<td align="left">
						<select name="country" id="country" onchange="showWaitSearch(); document.getElementById(\'recherche\').submit();">
						<option value="All">'.Translate(1380, $__GLOB__->getVar('l')).'</option>';
			foreach($countryList as $value){
				if($country == $value["ID"]){
					$html.='
							<option value="'.$value["ID"].'" selected="selected">'.$value["C_$language"].'</option>';
				}
				else{
					$html.='
							<option value="'.$value["ID"].'">'.$value["C_$language"].'</option>';
				}
			}
$html.='
						</select>
					</td>
					<td align="left">
						<select name="date" id="date" onchange="showWaitSearch(); document.getElementById(\'recherche\').submit();">
							<option value="All">'.Translate(637, $__GLOB__->getVar('l')).'</option>';
			foreach($dateDetails as $value){

				if($detailTime == $value["Value"]){
					$html.='
							<option value="'.$value["Value"].'" selected="selected">'.$value["Name"].'</option>';
				}
				else{
					$html.='
							<option value="'.$value["Value"].'">'.$value["Name"].'</option>';
				}
			}
$html.='
						</select>
					</td>
					<td align="left">
						<input type="text" id="nomSalonRecherche" name="nomSalonRecherche" value="'.$nomSalonRecherche.'" />
						<input 	type="button"
								value="Ok"
								style="font-weight: bold;"
								onclick="showWaitSearch(); document.getElementById(\'recherche\').submit();"/>
					</td>
				</tr>
			</table>
		</div>';
if(($orderBy || $nomSalonRecherche || $country || $detailTime || $showList || $ajoutDirect) != false){
	$html.='
		<div id="listeSalonParticipationDiv">
			'.$libSalon->getHtmlSalonDiv($s, $w, $droit, $_GET['orderBy']).'
			<div id="listeSalonParticipationContainer">';
	if($aucunResultat || $ajoutDirect){
		foreach($countryList as $value){
			if($country == $value["ID"]){
				$countrySearch = $value["C_$language"];
			}
		}
		foreach($dateDetails as $value){
			if($detailTime == $value["Value"]){
				$dateSearch = $value["Name"];
			}
		}
		$searchResult = $countrySearch." ".$dateSearch." ".$nomSalonRecherche;
		$html.='
				<div id="zeroResultat">
					'.($ajoutDirect!='1' ? str_replace('%%recherche%%', '<br/><em>"'.$searchResult.'"</em>', Translate(1602, $__GLOB__->getVar('l'))) : '&nbsp;').'
				</div>';
		if($ajoutDirect!='1'){
		$html.='
				<div align=center>
					<table id="showExhibitionList" cellspacing="10" cellpadding="0">
						<tr>
							<td>
								<a href="/r/ExhibitionListAdd.php?s='.$s.'&amp;w='.$w.'&amp;showList=1"><b>'.Translate(1678, $__GLOB__->getVar('l')).'</b></a>
							</td>
						</tr>
					</table>
				</div>';
		}
		$html.='
				<div id="incitationAjout">'.Translate(1603, $__GLOB__->getVar('l')).' </div>
				<div id="petitFormulaireSalon">'.$libSalon->getHtmlPanneauAjoutSalon($idSalon, $s, $w, $droit).'</div>';
		if($ajoutDirect=='1'){
		$html.='
				<br />
				<div align=center>
					<table id="showExhibitionList" cellspacing="10" cellpadding="0">
						<tr>
							<td>
								<a href="/r/ExhibitionListAdd.php?s='.$s.'&amp;w='.$w.'&amp;showList=1"><b>'.Translate(1678, $__GLOB__->getVar('l')).'</b></a>
							</td>
						</tr>
					</table>
				</div>';
		}
	}
	else{
		$html.= '
				'.$libSalon->getHtmlTableSalons($listeSalon, $listeParticipation).'';
		if($showList == 1){
			$html.= '
				<div id="ajoutDirect">
					<a href="/r/ExhibitionListAdd.php?s='.$s.'&amp;w='.$w.'&amp;ajoutDirect=1">
						'.Translate(1643, $__GLOB__->getVar('l')).'
					</a>
				</div>';
		}
		if(!$showList){
		$html.= '
				<div align=center>
					<table id="showExhibitionList" cellspacing="10" cellpadding="0">
						<tr>
							<td>
								<a href="/r/ExhibitionListAdd.php?s='.$s.'&amp;w='.$w.'&amp;showList=1"><b>'.Translate(1678, $__GLOB__->getVar('l')).'</b></a>
							</td>
						</tr>
					</table>
				</div>';
		}
	}
	if(!$aucunResultat && !$ajoutDirect){
		$html.= '
				</div>
			</div>
			<button type="button"
					style="vertical-align: middle; line-height: 20px; height: 25px; font-weight: bold; margin-top:10px; width: 200px;"
					onclick="valideListeParticipationSalon(' . $s . ', \'' . $w . '\', \'' . $droit . '\'); return false;">
				<img 	src="https://'.make_url_site($__GLOB__->getVar('l'), 'img').'/images_'.$__GLOB__->SITE_ID().'/2ai/contact/ok.png"
						alt=""
						style="vertical-align: middle;"/>
				<span style="vertical-align: middle;">'.Translate(436, $__GLOB__->getVar('l')).'</span>
			</button>
			';
	}
}

$html.='
		<input type="hidden" name="s" id="s" value="'.$s.'"/>
		<input type="hidden" name="w" id="w" value="'.$w.'"/>
	</form>';

if($showList!='1' && $ajoutDirect!='1' && $orderBy == null){
	if($country == false && $detailTime == false && $nomSalonRecherche == false){
		$html.='
	<div align=center>
	<table id="showExhibitionList" cellspacing="10" cellpadding="0" style="width:90%; height:40px">
		<tr>
			<td>
				<a href="/r/ExhibitionListAdd.php?s='.$s.'&amp;w='.$w.'&amp;showList=1"><b>'.Translate(1678, $__GLOB__->getVar('l')).'</b></a>
			</td>
		</tr>
	</table>
	</div>';
	}
}
$html.='
	'.$waitSearch->cacher().'
	'.$libSalon->getFooterExhibitionListAdd("nomSalonRecherche").'
	'.$libSalon->getFooterExhibitionListAdd("nomSalon").'
</body>

</html>';
echo $html;
?>
<script>
    $(document).ready(function () {
        $('input[id$=debutSalon]').datepicker({minDate: new Date(), dateFormat: "yy-mm-dd"});
        $('input[id$=finSalon]').datepicker({minDate: new Date(), dateFormat: "yy-mm-dd"});
    });
</script>
