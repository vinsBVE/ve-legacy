<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>" />
<title>Document sans titre</title>
<script language="javascript">
	var eventuelPB = Array();

	function refreshCount(){
		var elt = document.getElementById("nb_aff");
		var cblist = document.getElementsByName("listfile[]");
		var nb = 0;
		for (var i= 0; i<cblist.length; i++){
			if (cblist[i].checked) nb++;
		}
		elt.innerHTML= ''+nb;
	}

	function unselect_eventuelPB(cbselect){
		for (i=0; i<eventuelPB.length; i++){
			var cb = document.getElementById(eventuelPB[i]);
			cb.checked = !cbselect.checked;
		}
		refreshCount();
	}

	function uncheck_path(cb){
		refreshCount();
		if (cb.checked) {
			return;
		}
		var cblist = document.getElementsByName("repertoire");
		var cbv = cb.value;
		for (i= 0; i<cblist.length; i++){
			value = cblist[i].value;
			if (cbv.indexOf(value) >= 0){
				cblist[i].checked = false;
			}
		}

	}

	function check_path(cb){
		var cblist = document.getElementsByName("listfile[]");
		var cbv = cb.value;
		for (i= 0; i<cblist.length; i++){
			value = cblist[i].value;
			if (value.indexOf(cbv) >= 0){
				cblist[i].checked = cb.checked;
			}
		}
		var cblist = document.getElementsByName("repertoire");
		for (i= 0; i<cblist.length; i++){
			value = cblist[i].value;
			if (value.indexOf(cbv) >= 0){
				cblist[i].checked = cb.checked;
			}
		}
		refreshCount();
	}

	function ajoute_sv(){
		var liste_r = document.leform.liste_serveur;
		var vdestinations = document.leform.destinations;
		if (liste_r.options.selectedIndex < 0) {
			alert("Veuillez selectionner un sv à inserer");
			return false;
		}
		var text = liste_r.options[liste_r.selectedIndex].text;
		var val = liste_r.options[liste_r.selectedIndex].value;
		var o=new Option(text,val);
		if(vdestinations.options.selectedIndex>=0) {
			vdestinations.options.length++;
			for (var i=vdestinations.options.length-1;i>vdestinations.options.selectedIndex;i--) {
				var p=new Option(vdestinations.options[i-1].text,vdestinations.options[i-1].value);
				vdestinations.options[i]=p;
			}
			vdestinations.options[vdestinations.options.selectedIndex]=o;
		} else {
			vdestinations.options[vdestinations.options.length]=o;
		}
		liste_r.options[liste_r.selectedIndex] = null;
		return false;
	}
	function supprime_sv(){
		var liste_r = document.leform.destinations; //document.leform.liste_serveur;
		var vdestinations = document.leform.liste_serveur; //document.leform.destinations;
		if (liste_r.options.selectedIndex < 0) {
			alert("Veuillez selectionner un sv à inserer");
			return false;
		}
		var text = liste_r.options[liste_r.selectedIndex].text;
		var val = liste_r.options[liste_r.selectedIndex].value;
		var o=new Option(text,val);
		if(vdestinations.options.selectedIndex>=0) {
			vdestinations.options.length++;
			for (var i=vdestinations.options.length-1;i>vdestinations.options.selectedIndex;i--) {
				var p=new Option(vdestinations.options[i-1].text,vdestinations.options[i-1].value);
				vdestinations.options[i]=p;
			}
			vdestinations.options[vdestinations.options.selectedIndex]=o;
		} else {
			vdestinations.options[vdestinations.options.length]=o;
		}
		liste_r.options[liste_r.selectedIndex] = null;
		return false;
	}

	function send(){
		var vdestinations = document.leform.destinations;
		for (i = 0; i<vdestinations.options.length; i++){
			document.leform.destination.value += ";"+vdestinations.options[i].value;
		}
		document.leform.submit();
		return true;
	}

</script>
</head>
<body >
<form name='leform' action='syncfileaction.php' method='post'>

<table>
<tr>
<td>
<table>
<tr bgcolor="#CCCCCC" style="font-weight:bold"><td><input type='checkbox' name='repertoire' onclick='check_path(this); return true;' value='/' checked></td><td >Fichier</td><td>Modif PREPROD</td><td>Modif <?= $destination?></td>
<?php

include("sync.inc.php");

function comparepath ($a, $b) {
	$fa = $a;
	$fb= $b;
	if (is_array($a) || is_array($b) ){
		$fa = $a["file"];
		$fb = $b["file"];
	}



    if ($fa == $fb) return 0;
	$dira = mb_substr($fa, 0, mb_strrpos($fa, "/", 0, PROJECT_CHARSET), PROJECT_CHARSET);
	$dirb = mb_substr($fb, 0, mb_strrpos($fb, "/", 0, PROJECT_CHARSET), PROJECT_CHARSET);
    if ($dira > $dirb) {
		return 1;
	} else {
		if ($dira == $dirb){
			if ($fa > $fb) return 1;
		}
	}
	return -1;
}

if (!is_array($filelist)) $filelist=array();
uasort($filelist,"comparepath");
$olddir = "";
$cpt = 0;
$eventuelPB = array();
foreach ($filelist as $file){
	$cpt++;
	$mtime_preprod = 0;
	$mtime_dest = -1;
	if (is_array($file)){
		$mtime_preprod = $file['preprod'];
		$mtime_dest = $file['dest'];
		$file = $file['file'];
	}


	$base = mb_substr($file, 0, mb_strrpos($file, "/", 0, PROJECT_CHARSET), PROJECT_CHARSET);
	$color = '';
	$text_time="";
	$fileid = "file_".$cpt;
	if ($mtime_preprod < $mtime_dest){
		$color = 'bgcolor="red"';
		$eventuelPB[] = $fileid ;
	}

	if ($mtime_preprod != 0)
		$preprod_time = date("Y-m-d H:m:i",$mtime_preprod);
	if ($mtime_dest != 0)
		$dest_time = date("Y-m-d H:m:i",$mtime_dest);

	if ($base != $olddir){
		$colord = " bgcolor='#66ff99' ";
		$olddir = $base;
		echo "<tr $colord >
		<td>
		<input type='checkbox' name='repertoire' onclick='check_path(this); return true;' value='$olddir' checked>
		</td>
		<td colspan = '3'>
			$olddir
		</td>
		</tr>";

	}
	echo "<tr $color>
	<td>
	<input type='checkbox' name='listfile[]' id='".$fileid."' onclick='uncheck_path(this); return true;' value='$file' checked>
	</td>
	<td>
		$file
	</td>
	<td>
		$preprod_time
	</td>
	<td>
		$dest_time
	</td>
	</tr>";
}

echo "<script language='javascript'> eventuelPB = Array('".join("','",$eventuelPB)."');</script>";
?>


</table>

</td></tr>
<tr bgcolor="#66ff99"><td >

<table border='0'>
<tr><td class='titre_nav'><b>Destinations : </b> </td>
<td align="right" colspan="2">
<input type="checkbox" onclick="unselect_eventuelPB(this); return true;"> Ignorer plus récent &nbsp;&nbsp;&nbsp;&nbsp;
<u>Nb affecté:</u> <font color="#FF0000" ><b><span id='nb_aff'><?=count($filelist);?></span></b></font>
</td>
</tr>
<tr><td><select name='liste_serveur' size=5  style="font-family:arial,verdana; font-size:10px; width:150px;">
<?php
$all_di = "";
$buff ="";
foreach ($SERVEURS as $k => $SV){
	if ($k != mb_strtolower($destination, PROJECT_CHARSET)) {
		$buff .= "<option value='$k'>$k</option>";
		if (preg_match("/^di/",$k)){
			if ($all_di)
				$all_di .= ";";
			$all_di .= $k;
		}
	}
}

echo "<option value='$all_di'>PROD (".str_replace(";",",",$all_di).")</option>".$buff;
?>


</select>
</td><td width="70" align="center">
<button onclick="return ajoute_sv();" class="displayButton">&raquo;</button><br>
<button onclick="return supprime_sv();" class="displayButton">&laquo;</button>
</td><td>
<input type='hidden' name='destination' value=''>
<select name='destinations' size=5 style="font-family:arial,verdana; font-size:10px; width:150px;">
<?=($destination)?"<option value='$destination'>$destination</option>":""?>
</select>
</td>
</tr>
</table>

</td></tr>
<tr><td>
<input type='button' value='Valider' onclick='return send();'>
</td></tr>
</table>
</form>
<script language="javascript">
refreshCount();
</script>
</body>
</html>
