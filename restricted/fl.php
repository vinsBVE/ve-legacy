<?php
include("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");

$simu = false;

if( $SITE_ID=="di" ){
	if($_GET["se"]) $se = $_GET["se"];
	else if($_COOKIE["se"]) $se = $_COOKIE["se"];
	if($se) $se = explode(",",$se); else $se = array();
}

if($_GET["cy"]) $cy = $_GET["cy"];
else if($_COOKIE["cy"]) $cy = $_COOKIE["cy"];
if($cy) $cy = explode(",",$cy); else $cy = array();

if($_GET["ct"]) $ct = $_GET["ct"];
else if($_COOKIE["ct"]) $ct = $_COOKIE["ct"];
if($ct) $ct = explode(",",$ct); else $ct = array();

if( $s=="simu" && $w ) {
	if( !has_right($s,$w) ) {
		$simu = false;
	}
	else {
		$simu = true;
	}
}

include("/home/dirind/www/".$SITE_NAME."/scripts/See.inc.php");
include("/home/dirind/www/".$SITE_NAME."/scripts/utils.fun.php");

//$pays = getCountryName($c,$l);

if ($IDV){
	$query = "Select MrMme, Nom, Prenom, Societe,adresse1, adresse2, adresse3, CP, Ville, Pays, Telephone, Fax, Email,Service, Fonction, Effectif, Activite,WebSociete FROM Visiteur Where ID = '".$IDV."' ";
	echo "<!-- ".$query . "-->\n";
	$result = mysql_load_balanced_query($query);
	if ($result && mysql_num_rows($result) > 0)
		list($civilite,$nom,$prenom,$societe,$adresse1,$adresse2,$adresse3,$codepostal,$ville,$pays,$telephone,$fax,$email,$service,$fonction,$nbsalaries,$secteur,$websociete) = mysql_fetch_row($result);

	trace($IDV, "fl");
}

$nb_email_max = -1;

if( $simu ) {
	echo "<!-- SIMULATION -->\n";
}

php?>
<html>
<head>
<title><?= $SITE_LABEL ?> ---> <?php echo Translate(506); php?></title>
<meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>">


<link href="/restricted/FicheSociete_Style.css" rel="stylesheet" type="text/css">
<script language="javascript" type='text/javascript' src="/scripts/win_utils.js"></script>
<script language="javascript" type='text/javascript' src="/scripts/form.js"></script>
<script language="javascript" type='text/javascript'>

function checkall(name,state){
	for (i = 0; i < document.selection_form.elements.length; i++){
		if ((document.selection_form.elements[i].type == "checkbox") &&
			(document.selection_form.elements[i].name.indexOf(name) == 0)) {
				document.selection_form.elements[i].checked = state;
		}
	}
}

function DIHelp(IDDico)
{
	WinHelp=window.open("/restricted/help.php?Text=" + IDDico,"DIHelp","toolbar=no,scrollbars=yes,location=no,directories=no,status=no,menubar=no,resizable=yes,width=540,height=500,top=15,left=120");
	WinHelp.focus();
}

function MAJDevise()
{
<? if( !$simu ) { ?>
	v = document.Abonnement.Paiement.options[document.Abonnement.Paiement.selectedIndex].value;

	if ( v == "dol")
	{
		document.Abonnement.Total.value = document.selection_form.total_usd.value + ' $';
	}
	else
	{
		document.Abonnement.Total.value = document.selection_form.total_euros.value + " ";
	}
<? } ?>
}

function apostrophe(texte)
{
	var resultat = texte;
	var i = resultat.indexOf("'");
	while (i > -1)
	{
		resultat = resultat.substring(0,i) + "&#39;" + resultat.substring(i+1,resultat.length);
		i = resultat.indexOf("'");
	}
	return resultat;
}

var dejaenvoi = 0;

function ValideForm()
{
	if (dejaenvoi > 0)
	{
		alert("<?php echo Translate(87); php?>");
		return false;
	}

	if (document.Abonnement.nom.value == "")
	{
		alert("<?php echo Translate(91); php?>");
		document.Abonnement.nom.focus();
		return false;
	}
	if (document.Abonnement.prenom.value == "")
	{
		alert("<?php echo Translate(92); php?>");
		document.Abonnement.prenom.focus();
		return false;
	}
	if (document.Abonnement.societe.value == "")
	{
		alert("<?php echo Translate(93); php?>");
		document.Abonnement.societe.focus();
		return false;
	}
	if (document.Abonnement.adresse1.value == "")
	{
		alert("<?php echo Translate(94); php?>");
		document.Abonnement.adresse1.focus();
		return false;
	}
	if (document.Abonnement.codepostal.value == "")
	{
		alert("<?php echo Translate(95); php?>");
		document.Abonnement.codepostal.focus();
		return false;
	}
	if (document.Abonnement.ville.value == "")
	{
		alert("<?php echo Translate(96); php?>");
		document.Abonnement.ville.focus();
		return false;
	}
	if (document.Abonnement.telephone.value == "")
	{
		alert("<?php echo Translate(97); php?>");
		document.Abonnement.telephone.focus();
		return false;
	}
	if (document.Abonnement.fax.value == "")
	{
		alert("<?php echo Translate(98); php?>");
		document.Abonnement.fax.focus();
		return false;
	}
	if (document.Abonnement.email.value == "")
	{
		alert("<?php echo Translate(99); php?>");
		document.Abonnement.email.focus();
		return false;
	}

	if (Trim(document.Abonnement.email.value) == "")
	{
		alert(" <?php echo Translate(99); php?>");
		document.Abonnement.email.focus();
		return false;
	}

	if( !check_email(document.Abonnement.email.value) ){
		alert("<?php echo Translate(100); php?>");
		document.Abonnement.email.select();
		document.Abonnement.email.focus();
		return false;
	}

	if (document.Abonnement.pays.value == -1)
	{
		alert("<?php echo Translate(101); php?>");
		document.Abonnement.pays.focus();
		return false;
	}
	dejaenvoi++;
}

function EnregistreInfo (champ, valeur)
{
    pathname = '/';
	myDomain = location.hostname;
	if( myDomain )
		myDomain = "." + myDomain.replace(/(www|di.|ne.|admin)\./,"");
	var largeExpDate = new Date();
	largeExpDate.setTime(largeExpDate.getTime() + (60 * 24 * 3600 * 1000));
	SetCookie(champ,valeur,largeExpDate,pathname,myDomain);
}
function SetCookie (name, value)
{
      var argv = SetCookie.arguments;
      var argc = SetCookie.arguments.length;
      var expires = (argc > 2) ? argv[2] : null;
      var path = (argc > 3) ? argv[3] : null;
      var domain = (argc > 4) ? argv[4] : null;
      var secure = (argc > 5) ? argv[5] : false;
      document.cookie = name + "=" + escape (value) + ((expires == null) ? "": ("; expires=" + expires.toGMTString())) + ((path == null) ? "" : (";path=" + path)) + ((domain == null) ? "" : ("; domain=" + domain)) + ((secure == true) ? "; secure" : "");
}

function ChangeLanguage(lang)
{
	EnregistreInfo("l",lang);
	window.document.location.reload();
}

function find_email(nb){

	<? if( !$simu ) { ?>

		if( nb == -1 ) {
			document.selection_form.ZoneGeo.value = "8318";
			nb = 0;
		}
		else {
			var destList = document.selection_form.ZoneGeoSelected;
			document.selection_form.ZoneGeo.value = "";
			for(var i = 0; i < destList.length; i++) {
				if(i>0) document.selection_form.ZoneGeo.value += ",";
				document.selection_form.ZoneGeo.value += destList.options[i].value;
			}
			document.selection_form.ZoneGeoAll.selectedIndex = -1;
			document.selection_form.ZoneGeoSelected.selectedIndex = -1;
		}

		if( document.selection_form.ZoneGeo.value == "") {
			alert("<?=Translate(538)?>");
			document.selection_form.ZoneGeoSelected.focus();
			return false;
		}

	<? } else { ?>
		if( document.selection_form.taille_fichier_simu.value < 1000 ) {
			alert("<?=Translate(548)?>");
			return;
		}

		nb = document.selection_form.taille_fichier_simu.value;
	<? }?>

	find_email_win = window.open('','find_email_win','toolbars=0, resizable=1, scrollbars=0,'+centered_param(150,50));
	document.selection_form.target = 'find_email_win';
	document.selection_form.NBMail.value = nb;
	document.selection_form.action = 'fl_find_email.php';
	document.selection_form.submit();
	find_email_win.focus();
}

function set_nb_email(nb,Te,Td,CUe,CUd,zg,q,url_params){

//	if(document.selection_form.nb_email_max_txt.value == 'XXX' )
//		document.selection_form.nb_email_max_txt.value = nb;

	document.selection_form.nb_email.value = nb;
	if( url_params )document.getElementById('url_rappel').innerText = 'http://<?= $_SERVER['HTTP_HOST'].$_SERVER['SCRIPT_URL'] ?>?'+url_params;
	else document.getElementById('url_rappel').innerText = '';

	if( document.selection_form.nb_email.value < 1000 ) {
		document.selection_form.nb_euros.value = "-";
		document.selection_form.nb_usd.value = "-";
		document.selection_form.total_euros.value = "-";
		document.selection_form.total_usd.value = "-";
		document.selection_form.coef_euros.value = "-";
		document.selection_form.coef_usd.value = "-";

		<? if( !$simu ) { ?>
		document.Abonnement.ZoneGeo.value = "-";
		document.Abonnement.RequeteSelection.value = "-";
		document.Abonnement.NBEmailSelection.value = "-";
		<? } ?>

		document.Abonnement.URLRappel.value = "http://<?= $_SERVER['HTTP_HOST'].$_SERVER['SCRIPT_URL'] ?>?"+url_params;
		alert("<?=Translate(548)?>");
		return;
	}
	<? if( !$simu ) { ?>
	document.Abonnement.URLRappel.value = "http://<?= $_SERVER['HTTP_HOST'].$_SERVER['SCRIPT_URL'] ?>?"+url_params;
	<? } ?>
	document.selection_form.nb_euros.value = nb;
	document.selection_form.nb_usd.value = nb;
	document.selection_form.total_euros.value = Te;
	document.selection_form.total_usd.value = Td;
	document.selection_form.coef_euros.value = CUe;
	document.selection_form.coef_usd.value = CUd;
	<? if( !$simu ) { ?>
	document.Abonnement.ZoneGeo.value = zg;
	document.Abonnement.RequeteSelection.value = q;
	document.Abonnement.NBEmailSelection.value = nb;
	<? } ?>

	MAJDevise();
}
</script>
</head>
<body bgcolor="<?= ($simu)?"#808080":$SITE_BGCOLOR ?>" link="#FFFFFF" vlink="#FFFFFF" alink="#FFFFFF">
<center>

<table border="0" cellspacing="0" cellpadding="15">

<tr><td width="150">
<table cellspacing="0" cellpadding="0">
<tr><td><a href="/" target="_blank"><img src="/images_<?= $SITE_ID ?>/2ai/roul-anime.gif" border="0" alt="<?= $SITE_LABEL ?>"><img src="/images_<?= $SITE_ID ?>/2ai/logo-di.gif" border="0" alt="<?= $SITE_LABEL ?>"></a></td></tr>
<tr><td><a href="/" target="_blank"><img src="/images_<?= $SITE_ID ?>/2ai/tgin-s-<?php echo $l;php?>.gif" border="0" alt="<?= $SITE_LABEL ?>"></a></td></tr>
<tr><td><?= SeeThisIn($l,"","","fl"); ?></td></tr>
</table>
</td>

<td width="450" align="center"><font color="#FFFFFF"><big><big><strong><?php echo Translate(506); php?></strong></big></big></font>
    <br><font color="#FFFFFF"><small><a href="/<?=$SITE_ID?>.php?f=1&stat=1" target="_blank"><marquee style="cursor:hand"><?php echo Translate(438); php?></marquee></a></small></font></td>
</table>
<br><br>

<form name="selection_form" method="post">

<? if( !$simu ) { ?>

<table border="0" cellpadding="4" cellspacing="0" style="border-collapse: collapse" bordercolor="#FFFFFF" width="550">
	<tr><td width="100%"><font size="2" color="#FFFFFF">
		<?= Translate(507) ?>
	</font></td></tr>
</table>
<br>
<br>
<br>

<? } else { ?>

<table border="0" cellpadding="4" cellspacing="0" style="border-collapse: collapse" bordercolor="#FFFFFF" width="550">
    <tr align="center">
      <td width="100%">
      <font size="2" color="#FFFFFF"><?= Translate(509) ?></font>
	  </td>
    </tr>
</table>

<table border="1" cellpadding="4" cellspacing="0" style="border-collapse: collapse" bordercolor="#FFFFFF" width="550" height="149" align="center">
    <tr align="center">
      <td width="222" height="16">
      <b><font size="2" color="#FFFFFF"><?= Translate(510)?></font></b></td>
      <td width="148" height="16">
      <b><font size="2" color="#FFFFFF"><?= Translate(511)?></font></b></td>
      <td width="152" height="16">
      <b><font size="2" color="#FFFFFF"><?= Translate(512)?></font></b></td>
    </tr>
<?
// Grille de tarifs
include("/home/dirind/www/".$SITE_NAME."/private/GrilleTarifLocation.inc.php");

foreach ($Tarif as $value) {
	$NBMax = $value[0];
	$PrixUniteEuro = number_format($value[1], 2, '.', ' ');
	$PrixUniteDollar = number_format($CombienDeDollarsPourUnEuro * $PrixUniteEuro, 2, '.', ' ');
	$Palier = $value[2];
?>
    <tr align="center">
      <td width="222" height="16">
      <font size="2" color="#FFFFFF"><?= $Palier?></font></td>
      <td width="148" height="16">
      <font size="2" color="#FFFFFF"><?= $PrixUniteDollar?> USD / <?= Translate(513)?></font></td>
      <td width="152" height="16">
      <font size="2" color="#FFFFFF"><?= $PrixUniteEuro?> &#128; / <?= Translate(513)?></font></td>
    </tr>
<?
} // Fin de foreach $Tarif
?>
  </table>

<i><font size="2" color="#FFFFFF"><?= Translate(514)?></font></i>

<br><br><br><br>

<? } // fin du else de if( $simu) ?>

<input type="hidden" name="l" value="<?= $l?>">
<input type="hidden" name="NBMail" value="0">
<input type="hidden" name="ZoneGeo" value="">
<? if( !$simu ) { ?>

<p><strong><font color="#FFFFFF"><?php echo Translate(515); php?></font></strong></p>

<table border="1" cellpadding="4" cellspacing="0" style="border-collapse: collapse" bordercolor="#FFFFFF" width="550">
<tr><td width="100%" bgcolor="<?= $SITE_FGCOLOR ?>" align="center">
<b><font color="#FFFFFF" size="2"><?= Translate(516) ?></font></b></td>
</tr>

<tr align="center"><td width="100%" valign="top" align="center">
<?
	include("/home/dirind/www/".$SITE_NAME."/restricted/CountrySelect.fun.php");
	echo CountrySelect($cy,$l,true,"selection_form",8);
?>
</td>
</tr>
</table>

<br>

<input type="hidden" name="LgVis[]" value="ALL">
<!--
<table border="1" cellpadding="3" cellspacing="0" style="border-collapse: collapse" bordercolor="#FFFFFF" width="550">
    <tr><td width="100%" bgcolor="<?= $SITE_FGCOLOR ?>" align="center">
	  <b><font size="2" color="#FFFFFF" ><?= Translate(517)?></font></b>
	</td></tr>
    <tr>
      <td width="100%" align="center">
		<font color="#FFFFFF" size="2">&nbsp;&nbsp;&nbsp;
		<input type="checkbox" name="LgVis[]" value="En" checked><?= Translate(489)?>&nbsp;&nbsp;&nbsp;
		<input type="checkbox" name="LgVis[]" value="De" checked><?= Translate(490)?>&nbsp;&nbsp;&nbsp;
	    <input type="checkbox" name="LgVis[]" value="Fr" checked><?= Translate(488)?>&nbsp;&nbsp;&nbsp;
	    <input type="checkbox" name="LgVis[]" value="Es" checked><?= Translate(491)?>&nbsp;&nbsp;&nbsp;
	    <input type="checkbox" name="LgVis[]" value="It" checked><?= Translate(492)?>
	  	</font>
	  </td>
    </tr>
</table>

<br>
-->

<?if($SITE_ID=="di"){?>

<table border="1" cellpadding="3" cellspacing="0" style="border-collapse: collapse" bordercolor="#FFFFFF" width="550">
    <tr>
      <td width="100%" bgcolor="<?= $SITE_FGCOLOR ?>" align="center">
      <b><font color="#FFFFFF" size="2"><?= Translate(119)?></font></b></td>
    </tr>
    <tr>
      <td width="100%">
      <table border="0" cellpadding="4" cellspacing="0" style="border-collapse: collapse" bordercolor="#111111" width="100%" align="left">
        <tr>
          <td width="25%" align="left"><font color="#FFFFFF" size="2">
          <input type="checkbox" name="Service[]" value="321" <?=(in_array("321",$se))?("checked"):("")?>><?= Translate(321) ?></font></td>
          <td width="25%" align="left"><font color="#FFFFFF" size="2">
          <input type="checkbox" name="Service[]" value="322" <?=(in_array("322",$se))?("checked"):("")?>><?= Translate(322)?></font></td>
          <td width="25%" align="left"><font color="#FFFFFF" size="2">
          <input type="checkbox" name="Service[]" value="323" <?=(in_array("323",$se))?("checked"):("")?>><?= Translate(323)?></font></td>
          <td width="25%" align="left"><font color="#FFFFFF" size="2">
          <input type="checkbox" name="Service[]" value="324" <?=(in_array("324",$se))?("checked"):("")?>><?= Translate(324)?></font></td>
        </tr>
        <tr>
          <td width="25%" align="left"><font color="#FFFFFF" size="2">
          <input type="checkbox" name="Service[]" value="327" <?=(in_array("327",$se))?("checked"):("")?>><?= Translate(327)?></font></td>
          <td width="25%" align="left"><font color="#FFFFFF" size="2">
          <input type="checkbox" name="Service[]" value="328" <?=(in_array("328",$se))?("checked"):("")?>><?= Translate(328)?></font></td>
          <td width="25%" align="left"><font color="#FFFFFF" size="2">
          <input type="checkbox" name="Service[]" value="329" <?=(in_array("329",$se))?("checked"):("")?>><?= Translate(329)?></font></td>
          <td width="25%" align="left"><font color="#FFFFFF" size="2">
          <input type="checkbox" name="Service[]" value="330" <?=(in_array("330",$se))?("checked"):("")?>><?= Translate(330)?></font></td>
        </tr>
      </table>
      </td>
    </tr>
	<tr>
		<td align="center"><font color="#FFFFFF" size="1">[ <a href='javascript:checkall("Service",true)'><?=/*Tout cocher*/Translate(587)?></a> | <a href='javascript:checkall("Service",false)'><?=/*Tout décocher*/Translate(588)?></a> ]</font></td>
	</tr>
</table>
<br>
<?}else{ // if SITE_ID=="ne" donc?>
<input type="hidden" name="Service[]" value="ALL">
<?}?>

<input type="hidden" name="Fonction[]" value="ALL">
<!--
<table border="1" cellpadding="3" cellspacing="0" style="border-collapse: collapse" bordercolor="#FFFFFF" width="550">
    <tr>
      <td width="100%" bgcolor="<?= $SITE_FGCOLOR ?>" align="center">
      <b><font color="#FFFFFF" size="2"><?= Translate(121)?></font></b></td>
    </tr>
    <tr>
      <td width="100%">
	    <table border="0" cellpadding="4" cellspacing="0" style="border-collapse: collapse" bordercolor="#111111" width="100%" align="left">
	    <tr>
	      <td width="100%" align="center">
		  <font color="#FFFFFF" size="2">&nbsp;
			<input type="checkbox" name="Salarie[]" value="1 - 19" checked>1-19&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
			<input type="checkbox" name="Salarie[]" value="20 - 49" checked>20-49&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
			<input type="checkbox" name="Salarie[]" value="50 - 99" checked>50-99&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
			<input type="checkbox" name="Salarie[]" value="100 - 199" checked>100-199&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
			<input type="checkbox" name="Salarie[]" value="200 - 499" checked>200-499&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
			<input type="checkbox" name="Salarie[]" value="500 -> +" checked>500-&gt;+</font></td>
	    </tr>


		</table>
	  </td>
	</tr>
</table>
<br>
-->

<input type="hidden" name="Salarie[]" value="ALL">

<input type="hidden" name="Secteur[]" value="ALL">

<table border="1" cellpadding="3" cellspacing="0" style="border-collapse: collapse" bordercolor="#FFFFFF" width="550">
    <tr><td width="100%" bgcolor="<?= $SITE_FGCOLOR ?>" align="center">
	  <b><font size="2" color="#FFFFFF" ><?= Translate(424)?></font></b>
	</td></tr>
    <tr align='center'>
      <td width="100%" align="center">
<?php
	$q = "Select ID, Cat".$l." from Cat Where Verrouille = '0' Order by Ordre";
	$r = mysql_load_balanced_query($q,"sql");
	if ($r && mysql_num_rows($r) > 0){
		echo "<table cellspacing='0' cellpadding='0'><tr height='10'><td colspan='2'></td></tr>\n";
		while($d = mysql_fetch_row($r)){
			if (mb_strpos("xx".$d[0], "-", 0, PROJECT_CHARSET)){
				// Saut de groupe
				echo "<tr height='15'><td colspan='2'></td></tr>\n";
			}
			else{
				echo "<tr><td><input type='checkbox' name='CatVis[]' value='".$d[0]."' ". ((in_array($d[0],$ct))?("checked"):(""))."></td><td><font color='#FFFFFF' size='2'>&nbsp;-&nbsp;".$d[1]."</font></td></tr>\n";
			}
		}
		echo "</table>\n";
	}
?>
		</font>
	  </td>
    </tr>
	<tr>
		<td align="center"><font color="#FFFFFF" size="1">[ <a href='javascript:checkall("CatVis",true)'><?=/*Tout cocher*/Translate(587)?></a> | <a href='javascript:checkall("CatVis",false)'><?=/*Tout décocher*/Translate(588)?></a> ]</font></td>
	</tr>
</table>

<? } else {// fin if( !$simu )

	$LocationVisiteurMAJ = "";
	$q = "select DATE_FORMAT(MAJ,'%Y-%m-%d %H:%i:%s') from LocationVisiteur limit 1";
	$r = mysql_load_balanced_query($q);
	if($r) list($LocationVisiteurMAJ)=mysql_fetch_row($r);
?>
	<font size="3" color="#FFFFFF" ><b>Taille du fichier pour simulation :</b> </font><input style="font-weight:bold; text-align:right" type='text' size="5" name='taille_fichier_simu' value='1000'><br>
	<?if($LocationVisiteurMAJ){?>
		<font color='#FFFFFF' size=2><i>Date de dernière MAJ de la LocationVisiteur : <?= $LocationVisiteurMAJ ?></i></font><br><?}?>
	<? } ?>
<br>
<table border="1" cellpadding="4" cellspacing="0" style="border-collapse: collapse" bordercolor="#FFFFFF" width="550" align='center'>
<tr><td align="center">
<input style="font-size:16px;font-weight:bold" type="button" name="btn_calc_email" value="<?= $simu?"Simuler le calcul du prix de la location":Translate(518) ?>" onClick="find_email(0);"><br><br>
<font color="#FFFFFF" size="2"><input type="text" size="6" name="nb_email" value="0" onFocus="this.blur()" style="font-size:x-small; color:#FFFFFF; background-color:<?= ($simu)?"#808080":$SITE_BGCOLOR ?>; font-weight:bold; text-align:right; border:medium none"><b>&nbsp;</b><?=Translate(519)?></font>
<br><br>

<table>
<tr>
	<td rowspan='2' valign='center'><font color="#FFFFFF" size="2"><b><?= Translate(521)?></b></font></td>
	<td><input type="text" size="4" name="nb_euros" value="0" onFocus="this.blur()" style="font-size:x-small; color:#FFFFFF; background-color:<?= ($simu)?"#808080":$SITE_BGCOLOR ?>; font-weight:normal; text-align:right; border:medium none"><font color="#FFFFFF" size="2">&nbsp;<?= Translate(552)?> x </font></td>
	<td><input type="text" size="2" name="coef_euros" value="0" onFocus="this.blur()" style="font-size:x-small; color:#FFFFFF; background-color:<?= ($simu)?"#808080":$SITE_BGCOLOR ?>; font-weight:normal; text-align:right; border:medium none"><font color="#FFFFFF" size="2">&nbsp;&#128;</font></td>
	<td><font color="#FFFFFF" size="2"> =<input type="text" size="4" name="total_euros" value="0" onFocus="this.blur()" style="font-size:x-small; color:#FFFFFF; background-color:<?= ($simu)?"#808080":$SITE_BGCOLOR ?>; font-weight:bold; text-align:right; border:medium none"><b>&nbsp;&#128;</b></font></td>
</tr>
<tr>
	<td><input type="text" size="4" name="nb_usd" value="0" onFocus="this.blur()" style="font-size:x-small; color:#FFFFFF; background-color:<?= ($simu)?"#808080":$SITE_BGCOLOR ?>; font-weight:normal; text-align:right; border:medium none"><font color="#FFFFFF" size="2">&nbsp;<?= Translate(552)?> x </font></td>
	<td><input type="text" size="2" name="coef_usd" value="0" onFocus="this.blur()" style="font-size:x-small; color:#FFFFFF; background-color:<?= ($simu)?"#808080":$SITE_BGCOLOR ?>; font-weight:normal; text-align:right; border:medium none"><font color="#FFFFFF" size="2">&nbsp;USD</font></td>
	<td><font color="#FFFFFF" size="2"> =<input type="text" size="4" name="total_usd" value="0" onFocus="this.blur()" style="font-size:x-small; color:#FFFFFF; background-color:<?= ($simu)?"#808080":$SITE_BGCOLOR ?>; font-weight:bold; text-align:right; border:medium none"><b>&nbsp;USD</b></font></td>
</tr>
</table>
</td></tr>
<tr><td>
<font color="#FFFFFF" size="2"><?= Translate(595) ?></font><br>
<textarea style='width:100%' id='url_rappel' style='font-size:12px'></textarea>
</td></tr>
</table>
<br>

</form>

<? if( !$simu ) { ?>

<br><br>

<p><strong><font color="#FFFFFF"><?php echo Translate(522); php?></font></strong></p>

<form action="/restricted/flOK.php?<?php print("l=$l&c=$c");php?>" method="POST" name="Abonnement" onSubmit="return ValideForm()">
<input type="hidden" name="DateDemande" value="<?= date("D M j G:i:s T Y");  ?>">
<input type="hidden" name="RequeteSelection" value="">
<input type="hidden" name="ZoneGeo" value="">
<input type="hidden" name="NBEmailMax" value="<?= $nb_email_max?>">
<input type="hidden" name="NBEmailSelection" value="">
<input type="hidden" name="URLRappel" value="">
<table border="0" cellspacing="1" cellpadding="5" width="491"
  bgcolor="#FFFFFF">
    <tr>
      <td width="574" align="right" bgcolor="<?= $SITE_FGCOLOR ?>" valign="middle" colspan="2" height="16"><p
      align="left">&nbsp;</p></td>
    </tr>
    <tr>
      <td width="206" align="right" bgcolor="<?= $SITE_BGCOLOR ?>" valign="middle" height="26"></td>
      <td width="382" bgcolor="<?= $SITE_BGCOLOR ?>" valign="middle" height="26"><select size=1 name="civilite">
      <option <?php if ($civilite == "256") print " selected "; php?> value="256"><?php echo Translate(256); php?></option>
      <option <?php if (($civilite == "320") || (!$civilite) ) print " selected "; php?> value="320"><?php echo Translate(320); php?></option>
      </select></td>

    </tr>
    <tr>
      <td width="206" align="right" bgcolor="<?= $SITE_BGCOLOR ?>" valign="middle" height="25">
      <font color="#FFFFFF" ><em><small>* <?php echo Translate(109); php?></small></em></font></td>
      <td width="382" bgcolor="<?= $SITE_BGCOLOR ?>" valign="middle" height="25"><font color="#FFFFFF">
      <input name="nom" type="text" size="28" value="<?php echo $nom; php?>"></font></td>
    </tr>
    <tr>
      <td width="206" align="right" bgcolor="<?= $SITE_BGCOLOR ?>" valign="middle" height="25"><font
      color="#FFFFFF" ><em><small>* <?php echo Translate(110); php?></small></em></font></td>
      <td width="382" bgcolor="<?= $SITE_BGCOLOR ?>" valign="middle" height="25"><font color="#FFFFFF">
      <input type="text" name="prenom" size="28"  value="<?php echo $prenom; php?>"></font></td>
    </tr>
    <tr>
      <td width="206" align="right" bgcolor="<?= $SITE_BGCOLOR ?>" valign="middle" height="25"><font
      color="#FFFFFF" ><em><small>* <?php echo Translate(111); php?></small></em></font></td>
      <td width="382" bgcolor="<?= $SITE_BGCOLOR ?>" valign="middle" height="25"><font color="#FFFFFF">
      <input type="text" name="societe" size="28" value="<?php echo $societe; php?>"></font></td>
    </tr>
	<tr>
      <td width="206" align="right" bgcolor="<?= $SITE_BGCOLOR ?>" valign="middle" height="25"><font
      color="#FFFFFF" ><em><small> <?php echo Translate(291); php?></small></em></font></td>
      <td width="382" bgcolor="<?= $SITE_BGCOLOR ?>" valign="middle" height="25"><font color="#FFFFFF">
      <input type="text" name="websociete" size="28" value="<?php echo $websociete; php?>"></font></td>
    </tr>
    <tr>
      <td width="206" align="right" bgcolor="<?= $SITE_BGCOLOR ?>" valign="middle" height="25"><font
      color="#FFFFFF" ><em><small>* <?php echo Translate(112); php?></small></em></font></td>
      <td width="382" bgcolor="<?= $SITE_BGCOLOR ?>" valign="middle" height="25"><font color="#FFFFFF">
      <input type="text" name="adresse1" size="28"  value="<?php echo $adresse1; php?>"></font></td>
    </tr>
    <tr>
      <td width="206" align="right" bgcolor="<?= $SITE_BGCOLOR ?>" valign="middle" height="25"><font
      color="#FFFFFF" ><em><small><?php echo Translate(113); php?></small></em></font></td>
      <td width="382" bgcolor="<?= $SITE_BGCOLOR ?>" valign="middle" height="25"><font color="#FFFFFF">
      <input type="text" name="adresse2" size="28"  value="<?php echo $adresse2; php?>"></font></td>
    </tr>
    <tr>
      <td width="206" align="right" bgcolor="<?= $SITE_BGCOLOR ?>" valign="middle" height="25"><font
      color="#FFFFFF" ><em><small><?php echo Translate(61); php?></small></em></font></td>
     <td width="382" bgcolor="<?= $SITE_BGCOLOR ?>" valign="middle" height="25"><font color="#FFFFFF">
     <input type="text" name="adresse3" size="28" value="<?php echo $adresse3; php?>"></font></td>
    </tr>
    <tr>
      <td width="206" align="right" bgcolor="<?= $SITE_BGCOLOR ?>" valign="middle" height="25"><font
      color="#FFFFFF" ><em><small>* <?php echo Translate(114); php?></small></em></font></td>
      <td width="382" bgcolor="<?= $SITE_BGCOLOR ?>" valign="middle" height="25"><font color="#FFFFFF">
      <input type="text" name="codepostal" size="28" value="<?php echo $codepostal; php?>"></font></td>
    </tr>
    <tr>
      <td width="206" align="right" bgcolor="<?= $SITE_BGCOLOR ?>" valign="middle" height="25"><font
      color="#FFFFFF" ><em><small>* <?php echo Translate(115); php?></small></em></font></td>
      <td width="382" bgcolor="<?= $SITE_BGCOLOR ?>" valign="middle" height="25"><font color="#FFFFFF">
      <input type="text" name="ville" size="28"  value="<?php echo $ville; php?>"></font></td>
    </tr>
    <tr>
      <td width="206" align="right" bgcolor="<?= $SITE_BGCOLOR ?>" valign="middle" height="25"><p
      align="right"><font color="#FFFFFF" ><em><small>* <?php echo Translate(6); php?></small></em></font></td>
      <td width="382" bgcolor="<?= $SITE_BGCOLOR ?>" valign="middle" height="25"><font color="#FFFFFF">
	      <select name="pays" size="1" style="font-size: x-small; ">
	      <option value="-1">....</option>
			<?php
			$queryPays = "select ID, C_".$l." as Nom from common.Country where Level = 0 Order by Nom";
			$resultPays = mysql_query($queryPays);
			while(list($IDPays,$Pays) = mysql_fetch_row($resultPays))
			{
				print("\t\t<option value=\"".$IDPays."\"");
				if($c == $IDPays) print(" selected");
				print(">$Pays&nbsp;</option>\n");
			}
			php?>
	      </select>
      </font></td>
    </tr>
    <tr>
      <td width="206" align="right" bgcolor="<?= $SITE_BGCOLOR ?>" valign="middle" height="25"><p
      align="right"><font color="#FFFFFF" ><em><small>* <?php echo Translate(160); php?></small></em></font></td>
      <td width="382" bgcolor="<?= $SITE_BGCOLOR ?>" valign="middle" height="25"><font color="#FFFFFF">
      <input type="text" name="telephone" size="28" value="<?php echo $telephone; php?>"></font></td>
    </tr>
    <tr>
      <td width="206" align="right" bgcolor="<?= $SITE_BGCOLOR ?>" valign="middle" height="25"><font
      color="#FFFFFF" ><em><small>* <?php echo Translate(117); php?></small></em></font></td>
      <td width="382" bgcolor="<?= $SITE_BGCOLOR ?>" valign="middle" height="25"><font color="#FFFFFF">
      <input type="text" name="fax" size="28" value="<?php echo $fax; php?>"></font></td>
    </tr>
    <tr>
      <td width="206" align="right" bgcolor="<?= $SITE_BGCOLOR ?>" valign="middle" height="25"><font
      color="#FFFFFF" ><em><small>* <?php echo Translate(118); php?></small></em></font></td>
      <td width="382" bgcolor="<?= $SITE_BGCOLOR ?>" valign="middle" height="25"><font color="#FFFFFF">
      <input type="text" name="email" size="28" value="<?php echo $email; php?>"></font></td>
    </tr>

	<input type="hidden" name="service" value="<?=$service?>">
	<input type="hidden" name="fonction" value="<?=$fonction?>">
	<input type="hidden" name="nbsalaries" value="<?=$nbsalaries?>">
	<input type="hidden" name="secteur" value="<?=$secteur?>">

    <tr>
      <td width="206" align="right" bgcolor="<?= $SITE_BGCOLOR ?>" valign="middle" height="34"><font
      color="#FFFFFF" ><em><small><?php echo Translate(263); php?></small></em></font></td>
      <td width="382" bgcolor="<?= $SITE_BGCOLOR ?>" valign="middle" height="34"><p align="left"><select
      name="Paiement" size="1" onChange="MAJDevise()">
        <option selected value="dol">$</option>
        <option value="euro">&#128;</option>
      </select><font color="#FFFFFF" ><small><strong>
      &nbsp;&nbsp; <?php echo Translate(521); php?>&nbsp;<input type="text" Value="0 $" name="Total" size="8" onFocus="document.Abonnement.Total.blur()"
      style="font-size: x-small; color: #FFFFFF; background-color: <?= $SITE_BGCOLOR ?>; font-weight: strong; text-align: center; border: medium none"></strong></small></font></td>
    </tr>
    <tr>
      <td width="574" align="right" colspan="2" bgcolor="<?= $SITE_FGCOLOR ?>"><p align="left"><font
      color="#FFFFFF" ><?php echo Translate(283); php?>
      <input type="text" name="tva" size="25" style="font-size: 7pt"></small></small></font></td>
    </tr>
    <tr>
      <td width="206" align="right" bgcolor="<?= $SITE_BGCOLOR ?>" valign="middle" height="100"><p
      align="center"><font color="#FFFFFF" ><em><?php echo Translate(284); php?></em></font></td>
      <td width="382" bgcolor="<?= $SITE_BGCOLOR ?>" valign="middle" height="100"><p align="left"><textarea
      rows="4" name="Remarque" cols="35"></textarea></td>
    </tr>
  </table>

<table border="0" cellspacing="1" cellpadding="5" width="477">
    <tr><td width="574" align="center" height="20">
	<input type="hidden" name="IDV" value="<?php echo $IDV;php?>">
    <input type="hidden" name="l" value="<?php echo $l;php?>">
    <input type="hidden" name="c" value="<?php echo $c;php?>">
    	<font color='#FFFFFF' size='2' ><br><?= Translate(576) ?></font>
</td></tr>
    <tr>
      <td width="574" align="right"><p align="center"><input type="submit" value="<?php echo Translate(175); php?>"
      name="boutonEnvoyer" ></td>
    </tr>
  </table>
</form>

<? } // fin if( $!simu) ?>

<?php echo Translate(376);php?>

</center>
</blockquote>
<?if( $cy ) { ?>
<script language='javascript' type='text/javascript'>find_email(0)</script>
<?}?>
</body>
</html>
