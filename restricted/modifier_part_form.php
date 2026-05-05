<?php

if(	!Application::isSetRequestParameter('todo') || (!Application::isSetRequestParameter('idpart') && !Application::isSetRequestParameter('idcom')) ){
	header('Location: https://'.make_url_site(Application::getLanguage()).'/');
	die('');
}

$l = Application::getLanguage();
if(Application::isSetRequestParameter('lg') && Application::getRequestParameterValue('lg') != ''){
	$l = Application::getRequestParameterValue('lg');
}

if($co){
	$c = $co;
}

$todo = Application::getRequestParameterValue('todo');

if($todo == 'supprimer') {
	die('');
}

function AfficheListePays($IDCountry, $Pays, $Level, $selected_country=''){
	$Indent = '';
    if($Level < 5){
    	for($i=3-$Level;$i > 0;$i--){
    		$Indent .= '&nbsp;&nbsp;';
    	}

    	if ($Level > 0){
    		$Indent .= '-&nbsp;';
    	}
    	else{
    		$Indent .= '&nbsp;&nbsp;';
    	}

    	echo '<option value="'.$IDCountry.'"';
		if($selected_country == $IDCountry){
			echo ' selected ';
		}
		echo ">".$Indent.$Pays."</option>\n";
    }
    if($Level > 0){
		$q = '
				SELECT DISTINCT
						ID,
						C_'.Application::getLanguage().',
						Level
				FROM
						common.Country
				WHERE
						RefLevelSup = "'.$IDCountry.'" ';

		$r= mysql_load_balanced_query($q);
		while(list($IDCountry,$Pays,$Level) = mysql_fetch_array($r)){
			AfficheListePays($IDCountry, $Pays, $Level, $selected_country);
		}
    }
}

if( $todo == "enregistrer" ){
	echo "<!--";
	reset($_POST);
	while( list($k,$v) = each($_POST) ){
		if( ($k != "part_cat") && (mb_strpos($k, "part", 0, PROJECT_CHARSET) === 0) ) {
			if( $v == "" ) $_POST[$k] = "NULL";
			else $_POST["$k"] = "'".mysql_real_escape_string($v)."'";


			if( strstr($k,"_clic_") && $_POST["$k"]=="NULL" ) $_POST["$k"] = '0';
		}
	}

	echo "-->";
}

?>
<html>
<head>
<title><?= $SITE_LABEL ?>::Gestion des partenaires</title>
<meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>">

<script language='javascript'>
function apercu(lg){
	win = window.open('','apercu_win','status=1, scrollbars=0, resizable=1, width=500, height=200, left=0, top=0');
	document.modifier_part_form.todo.value = lg;
	document.modifier_part_form.target = 'apercu_win';
	document.modifier_part_form.action = '/private/apercu_part.php';
	document.modifier_part_form.submit();
	win.focus();
}

function enregistrer(){
	if( document.modifier_part_form.part_nom.value == "" ){
		alert('Veuillez saisir le nom du partenaire');
		document.modifier_part_form.part_nom.focus();
		return false;
	}
	if ( document.modifier_part_form.part_ref_fiche.value == ""){
		alert('Veuillez saisir la ref fiche du partenaire');
		document.modifier_part_form.part_ref_fiche.focus();
		return false;
	}
	if ( document.modifier_part_form.part_zg.selectedIndex == -1 ){
		alert('Veuillez sélectionner une zone géo');
		document.modifier_part_form.part_zg.focus();
		return false;
	}
	if ( document.modifier_part_form.part_cat_id.selectedIndex == -1 ){
		alert('Veuillez sélectionner au moins une catégorie');
		document.modifier_part_form.part_cat_id.focus();
		return false;
	}
	if ( document.modifier_part_form.part_priorite.value == ""){
		alert('Veuillez saisir une priorité pour ce partenaire');
		document.modifier_part_form.part_priorite.focus();
		return false;
	}
	document.modifier_part_form.todo.value = "enregistrer";
	document.modifier_part_form.target = '_self';
	document.modifier_part_form.action = '/restricted/modifier_part_form.php';
	document.modifier_part_form.submit();
}

function supprimer(){
	if( confirm("Supprimer définitivement ce partenaire ?") ) {
		document.modifier_part_form.todo.value = "supprimer";
		document.modifier_part_form.target = '_self';
		document.modifier_part_form.action = '/restricted/modifier_part_form.php';
		document.modifier_part_form.submit();
	}
}

function tester_url(lurle){
	if( lurle.indexOf('http')!=0 )
		lurle = 'http://' + lurle;

	win = window.open(lurle,'test_url','');
	win.focus();
}

function modif_image_part()
{
	url = "FicheSociete_ModifImageProduit.php?type_image=part&prod=W<?=$idpart?>";
	window.open(url,"images_part");
}

function reload_image(num_img)
{
	var oImg = document.getElementById("img_"+num_img);
	if( oImg ){
		var now = new Date();
		oImg.src = oImg.src+"?"+now.getTime();
	}
}

function ajoute_image(nb,photo)
{
	var url = "FicheSociete_NouvelleImage.php?type_image="+photo+"&prod="+nb+"&droit=on";

	var popup_image = window.open(url,'selectphoto_'+nb,"width=400,height=300,top=0,left=0");
	popup_image.focus();
}

</script>
</head>
<body bgcolor="#FFFFFF" marginwidth="0" marginheight="0" leftmargin="0" topmargin="0">
<?php
include("/home/dirind/www/".$SITE_NAME."/private/private_nav.inc.php");
?>
<center>
<br>
<form name="modifier_part_form" method="post" action="/restricted/modifier_part_form.php">
<input type="hidden" name="todo" value="">
<input type="hidden" name="idpart" value="<?= $idpart ?>">
<input type="hidden" name="type" value="<?= $type ?>">
<input type="hidden" name="catPartID" value="<?= $catPartID ?>">
<input type="hidden" name="lg" value="<?= $lg ?>">
<input type="hidden" name="co" value="<?= $co ?>">
<input type="hidden" name="admin" value="<?= $admin ?>">
<input type="hidden" name="AssoComFr" value="<?= $AssoComFr ?>">
<table border="0" cellpadding="2" cellspacing="1" style="border-collapse: collapse" bordercolor="#C0C0C0" bgcolor="#C0C0C0">
<TR>
	<TD rowspan="5" bgcolor="#F7F7F7" align="center">
	<?php if( file_exists("/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/parution/parution-p/W".$idpart.".gif") ) {
		$src_img = "/images_".$SITE_ID."/parution/parution-p/W".$idpart.".gif?r=".rand(0,10000);
	?>
	<img id="img_W<?=$idpart?>" style="cursor:pointer" onClick="modif_image_part()" src="<?=$src_img?>" alt="" border="0"><br><font face="Arial" size="1" color="#0000FF" style="cursor:pointer" onclick="ajoute_image('W<?= $idpart ?>','part')">[Changer le logo]</font>
	<?php } else {?>
	<font face="Arial,helvetica,sans-serif" size="2" color="#000000">Image<br>non<br>transférée</font><br><font face="Arial" size="1" color="#0000FF" style="cursor:pointer" onclick="ajoute_image('W<?= $idpart ?>','part')">[Changer le logo]</font>
	<?php } ?>
	<br><br><font face="Arial,helvetica,sans-serif" size="2" color="#000000">W<?=$idpart?></font><!--<br><input type="button" name="transferer_btn" value="Transférer" style="font-size:10px" onClick="transferer_image();">-->
	</TD>
	<TD bgcolor="#F7F7F7" align="right"><font face="Arial,helvetica,sans-serif" size="2" color="#000000">Partenaire</font></TD>
	<TD bgcolor="#F7F7F7">
	<input type='text' size='30' name='part_nom' value="<?=htmlentities($d["Societe"], ENT_COMPAT, PROJECT_CHARSET)?>" style='font-size:10px'>
	</TD>
</TR>
<TR>
	<TD bgcolor="#F7F7F7" align="right"><font face="Arial,helvetica,sans-serif" size="2" color="#000000">Ref Fiche</font></TD>
	<TD bgcolor="#F7F7F7">
	<input type='text' size='10' name='part_ref_fiche' value="<?=$d["RefFiche"]?>" style='font-size:10px'>
	</TD>
</TR>
<TR>
	<TD bgcolor="#F7F7F7" align="right"><font face="Arial,helvetica,sans-serif" size="2" color="#000000">Zone geo</font></TD>
	<TD bgcolor="#F7F7F7">
	<select name="part_zg" style='font-size:10px'>
	<option value="8318" selected><?=mb_strtoupper(getCountryName(8318,$l), PROJECT_CHARSET)?></option>
	<?php
		AfficheListePays(8318,"",5,$d["ZoneGeo"]);
	?>
	</select>
	</TD>
</TR>
<TR>
	<TD bgcolor="#F7F7F7" align="right"><font face="Arial,helvetica,sans-serif" size="2" color="#000000">Priorité</font></TD>
	<TD bgcolor="#F7F7F7">
	<input type='text' size='3' name='part_priorite' value="<?=($d["Priorite"]=="")?"50":$d["Priorite"]?>" style='font-size:10px'>
	</TD>
</TR>
<TR>
	<TD bgcolor="<?=($d["Online"] == -1)?"#33DD33":"#FF0000"?>" align="center" id="status_td">
	<select name="part_onoff" style='font-size:10px;font-weight:bold;' onChange="if(this.selectedIndex==0) document.all.status_td.style.backgroundColor='#33DD33'; else document.all.status_td.style.backgroundColor='#FF0000'; ">
	<option value='-1' <?=($d["Online"] == -1)?"selected":""?> style="color:#44CC44">online</option>
	<option value='0' <?=($d["Online"] == 0)?"selected":""?>  style="color:#FF0000">offline</option>
	</select>
	</TD>
	<TD bgcolor="#F7F7F7" align="right"><font face="Arial,helvetica,sans-serif" size="2" color="#000000">Date salon</font></TD>
	<TD bgcolor="#F7F7F7">
	<input type='text' size='10' name='part_datesalon' value="<?=$d["DateSalonStr"]?>" style='font-size:10px'><font face="Arial,helvetica,sans-serif" size="1" color="#000000">&nbsp;(<b>AAAA-MM-JJ</b> ou rien si pas un salon)</font>
	</TD>
</TR>
<TR>
	<TD rowspan=3 bgcolor="<?=($d["AdOk"] == 1)?"#33DD33":"#FF0000"?>" align="center" id="adok_td"><font face="Arial,helvetica,sans-serif" size="2" color="#000000"><b>Presse<br>papier<br>(AdOk)</b><br><br></font>
	<select name="AdOk" style='font-size:10px;font-weight:bold;' onChange="if(this.selectedIndex==0) document.all.adok_td.style.backgroundColor='#33DD33'; else document.all.adok_td.style.backgroundColor='#FF0000'; ">
	<option value='1' <?=($d["AdOk"] == 1)?"selected":""?> style="color:#44CC44">Oui</option>
	<option value='0' <?=($d["AdOk"] == 0)?"selected":""?>  style="color:#FF0000">Non</option>
	</select>
	</TD>
	<TD bgcolor="#F7F7F7" align="right"><font face="Arial,helvetica,sans-serif" size="2" color="#000000">Tirage</font></TD>
	<TD bgcolor="#F7F7F7">
	<input type='text' size='10' name='Tirage' value="<?=$d["Tirage"]?>" style='font-size:10px'>
	</TD>
</TR>
<TR>
	<TD bgcolor="#F7F7F7" align="right"><font face="Arial,helvetica,sans-serif" size="2" color="#000000">Prix</font></TD>
	<TD bgcolor="#F7F7F7"><table width='100%'>
		<tr>
			<td><font face="Arial,helvetica,sans-serif" size="1" color="#000000">Proposé en Euro</font><br><input type='text' size='10' name='PrixProposeEuro' value="<?=$d["PrixProposeEuro"]?>" style='font-size:10px'></td>
			<td><font face="Arial,helvetica,sans-serif" size="1" color="#000000">Officiel en Euro</font><br><input type='text' size='10' name='PrixOfficielEuro' value="<?=$d["PrixOfficielEuro"]?>" style='font-size:10px'></td>
		</tr>
		<tr>
			<td><font face="Arial,helvetica,sans-serif" size="1" color="#000000">Proposé en Dollar</font><br><input type='text' size='10' name='PrixProposeDollar' value="<?=$d["PrixProposeDollar"]?>" style='font-size:10px'></td>
			<td><font face="Arial,helvetica,sans-serif" size="1" color="#000000">Officiel en Dollar</font><br><input type='text' size='10' name='PrixOfficielDollar' value="<?=$d["PrixOfficielDollar"]?>" style='font-size:10px'></td>
		</tr>
	</table>
	</TD>
<TR>
	<TD bgcolor="#F7F7F7" align="right"><font face="Arial,helvetica,sans-serif" size="2" color="#000000">Parutions</font></TD>
	<TD><textarea style='font-size:10px;font-family:arial' cols=40 rows=8 name="Parutions"><?=htmlentities($d["Parutions"], ENT_COMPAT, PROJECT_CHARSET)?></textarea></TD>
</TR>
</TR>
</TABLE>

<br>
<input type="button" name="enregistrer_btn" value="Enregistrer tous les changements" onClick="enregistrer();">
<br>
<br>
<?php
$langues = array("Fr","En","Es","De","It");
for($i=0;$i<count($langues);$i++){
	$langue = $langues[$i];
?>

<input type="hidden" name="part_clic_<?=$langue?>" value="<?=$d["NbClick-$langue"]?>">
<input type="hidden" name="part_debut_<?=$langue?>" value="<?=$d["DateDeb-$langue"]?>">
<input type="hidden" name="part_fin_<?=$langue?>" value="<?=$d["DateFin-$langue"]?>">

<table border="0" cellpadding="2" cellspacing="1" style="border-collapse: collapse" bordercolor="#C0C0C0" bgcolor="#C0C0C0">
<TR>
<TD rowspan="5" align="center" valign="middle">
<img src="/images_<?= $SITE_ID ?>/2ai/flag-<?=$langue?>.gif" alt="<?=$langue?>" border="0">
</TD>
</TR>
<TR>
	<TD align="right" bgcolor="#F7F7F7"><font face="Arial,helvetica,sans-serif" size="2" color="#000000">Titre</font></TD>
	<TD colspan="2" bgcolor="#F7F7F7"><input type='text' size='60' name='part_titre_<?=$langue?>' value="<?=htmlentities($d["Titre-$langue"], ENT_COMPAT, PROJECT_CHARSET)?>" style='font-size:10px'></TD>
</TR>
<TR>
	<TD align="right" bgcolor="#F7F7F7"><font face="Arial,helvetica,sans-serif" size="2" color="#000000">Lien</font></TD>
	<TD colspan="2" bgcolor="#F7F7F7"><input type='text' size='60' name='part_lien_<?=$langue?>' value="<?=$d["Lien-$langue"]?>" style='font-size:10px'><a href="javascript:tester_url(document.modifier_part_form.part_lien_<?=$langue?>.value);"><img src="/images_<?= $SITE_ID ?>/2ai/loupe.gif" alt="Tester url" border="0"></a></TD>
</TR>
<TR>
	<TD align="right" bgcolor="#F7F7F7"><font face="Arial,helvetica,sans-serif" size="2" color="#000000">Texte</font></TD>
	<TD colspan="2" bgcolor="#F7F7F7"><textarea name="part_texte_<?=$langue?>" cols="50" rows="5" style='font-size:12px'><?=$d["Texte-$langue"]?></textarea></TD>
</TR>
<TR>
	<TD align="right" bgcolor="#F7F7F7"><font face="Arial,helvetica,sans-serif" size="2" color="#000000">Lien 2</font></TD>
	<TD bgcolor="#F7F7F7">
	<?php
		if( trim($d["Lib-Lien2-$langue"]) != "" && $d["Lib-Lien2-$langue"] != "524" && $d["Lib-Lien2-$langue"] != "274"  ) {
			$libelle_libre = $d["Lib-Lien2-$langue"];
		}
		else $libelle_libre = "";
	?>
	<select name="part_lib_lien_2_<?=$langue?>" style='font-size:10px' onChange="if(this.selectedIndex==3) {texte_libre = prompt('Merci de saisir le label pour le lien 2...',this.options[this.selectedIndex].text); if( texte_libre!=null) {this.options[this.selectedIndex].text=texte_libre;this.options[this.selectedIndex].value=texte_libre;}} ">
	<option value='' <?=($libelle_libre=="")?"selected":""?>></option>
	<option value='524' <?=($d["Lib-Lien2-$langue"] == "524")?"selected":""?>><?=Translate(524,$langue)?></option>
	<option value='274' <?=($d["Lib-Lien2-$langue"] == "274")?"selected":""?>><?=Translate(274,$langue)?></option>
	<option value="<?=($libelle_libre!="")?"$libelle_libre":"libre"?>" <?=($libelle_libre!="")?"selected":""?>><?=($libelle_libre!="")?"$libelle_libre":"&lt;&lt;Texte libre&gt;&gt;"?></option>
	</select>
	</TD>
	<TD bgcolor="#F7F7F7"><input type='text' size='40' name='part_lien_2_<?=$langue?>' value="<?=$d["Lien2-$langue"]?>" style='font-size:10px'><a href="javascript:tester_url(document.modifier_part_form.part_lien_2_<?=$langue?>.value);"><img src="/images_<?= $SITE_ID ?>/2ai/loupe.gif" alt="Tester url" border="0"></a></TD>
</TR>
<TR>
<TD bgcolor="#FFFFFF"><a href="javascript:apercu('<?=$langue?>');"><img src="/images_<?= $SITE_ID ?>/2ai/loupe.gif" alt="Apercu" border="0"></a></TD>
	<TD align="center" colspan="3"><font face="Arial,helvetica,sans-serif" size="2" color="#000000">
<?php
	if( $d["NbClick-$langue"] > 0 )
		echo $d["NbClick-$langue"] . " hits entre le " .  $d["Premier$langue"] . " et le " . $d["Dernier$langue"] ;
	else
		echo "Aucun hit";
?>
</font>
</TD>
</TR>
</TABLE>
<br>
<?php } ?>
<br>
<input type="button" name="supprimer_btn" value="Supprimer ce partenaire" onClick="supprimer();">
<br>
<br>
</form>
</center>
</body>
</html>
