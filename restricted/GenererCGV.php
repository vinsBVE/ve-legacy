<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
	<head>
		<title> Générer CGV </title>
		<link rel="stylesheet" href="/scripts/global.css.php">
		<script type="text/javascript">
			function generer_form(){
				document.forms["generateCGV"].elements["generating"].value= "1";
				document.forms["generateCGV"].submit();
			}
		</script>
<?php
require_once(Application::getPathBeginning().'/restricted/GenererCGV.class.php');
include_once(Application::getPathBeginning().'/restricted/waitSearch.class.php');
include_once(Application::getPathBeginning().'/private/PinPDF.class.php');
$waitSearch = new waitSearch("Generating PDF in progress, please wait...");
$waitSearch->transparance = '80';
echo $waitSearch->getHtmlHead();
if(isset($_GET['action']) && $_GET['action']=='display'){
	$mystyle='background-color:#FFFFFF;';
}
else{
	$mystyle='background-color:'.$SITE_BGCOLOR.';';
}
?>
	</head>
	<body style="text-align:center;<?=$mystyle?>">
<?php
if(isset($_GET['action']) && $_GET['action']=='display'){
		require_once(Application::getPathBeginning().'/scripts/View/ViewOther/ViewCGV.class.php');
		$cgv = new ViewCGV($l);
		$html = $cgv->getRenderedContent();
		echo($html);
	echo('
<style type="text/css">');
	include_once(Application::getPathBeginning().'/scripts/css/cgv_print.tpl.css');
	echo('
</style>
</body>
</html>');
	die();
}
?>
		<form id="generateCGV" method="POST">
			<input type="hidden" value="" id="generating" name="generating">
			<table align="center" style="border-color:#FFFFFF;border-collapse:collapse;color:white;background-color:<?=$SITE_FGCOLOR?>" border="1">
				<tr>
					<td align="center"> Générer CGV </td>
				</tr>
				<tr>
					<td align="center"><input type="button" onclick="generer_form()" value="Générer"></td>
				</tr>
				<tr>
					<td>
<?php
if(isset($generating)){
	echo $waitSearch->getHtmlBody();
	flush();
	$genCGV = new GenererCGV();
	$genCGV->loadSet();
	echo $waitSearch->cacher();
	if($genCGV->getErrorMsg()){
	echo '
					</td>
				</tr>
				<tr>
					<td align="center">Error:</td>
				</tr>
				<tr>
					<td align="left">'.$genCGV->getErrorMsg().'</td>
				</tr>';
	}
	else{
		echo '	<tr>
					<td align="center">PDF successfully generated..</td>
				</tr>';
	}
}
?>
			</table>
		</form>
	</body>
</html>
