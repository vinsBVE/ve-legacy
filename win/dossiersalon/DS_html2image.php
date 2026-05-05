<?php
$url2gen 	= $_GET['url2gen'];
$fileName	= $_GET['fileName'];
$SITE_ID	= $_GET['SITE_ID'];
$SITE_LABEL = $_GET['SITE_LABEL'];
$s			= $_GET["s"];
$page		= isset($_GET["pii"])?$_GET["pii"]:0;

ini_set("max_execution_time","0");
$chemin_local	= "C:\www\dossiersalon\\";
$base_dir		= $chemin_local.$SITE_ID."_".$s."\\";
$base_url		= "http://win.".$SITE_LABEL.".com/dossiersalon/";
if($url2gen!="" && ($page==0 || !is_numeric($page))) {
	$tmp = exec($chemin_local.'CutyCapt.exe --url='.$url2gen.' --out='.$base_dir.$fileName, $retval);	
}
header("Content-Type: image/gif");
header('Content-transfer-encoding: binary');
header('Content-length: '.filesize($base_dir.$fileName));
readfile($base_dir.$fileName);
?>