<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>" />
<title>Document sans titre</title>

</head>
<h2>Synchroniser un serveur à partir de PREPROD</h2>
<form name='leform' action='sync_action.php' method="post">
<table>
<tr>
<td >Répertoire(s) à synchroniser: </td><td >Répertoire(s) à exclure: </td></tr>
<tr>
<td valign='top'><textarea name='include' cols="50" rows="15">.</textarea></td>
<td valign='top'><textarea name='exclude' cols="50" rows="15">.svn
logs
archives
cache_di
cache_ne
dico_di
dico_ne
images_di
images_ne
pdf
stats
load_img
cacti
dico
stats_di
stats_ne
PDFAddBotLog
maj
popdoc
stats_img
html2pdf
htm_location
java
ML_Annonceur
ftp_sync
img
el-camino
htm-location
phpMyAdmin-2.3.3
delayed_query
todo
chart-0.7
phpsysinfo
analog
phpMyAdmin.old
phpMyAdmin-2.6.0-rc1
nanoftpd-0.0.2
awstats
stats.20030930
htm-produit
</textarea></td>
</tr>

<tr>
<td colspan="2">
<table border=0>
<tr><td class='titre_nav'>Destinations :</td>
<td><select name='destination' >
<?php
include("sync.inc.php");

foreach ($SERVEURS as $k => $v){
	echo "<option value='$k'>$k</option>";
}

?>
</select>
</td>
</tr>
</table>
</td>


<tr>
<td>
<input type="submit" value="Afficher la liste des fichiers" />
</td>
</tr>
</table>

</form>
<body>
</body>
</html>
