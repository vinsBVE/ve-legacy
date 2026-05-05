<?php
include ("sync.inc.php");

$url_file = "/home/dirind/www/".$_GET['user']."/user".$_GET['user']."clientconn.txt";
$svnStatusRef =  file($url_file);

$user_path = trim($svnStatusRef[0]);

if (mb_strrpos($user_path, "\"", 0, PROJECT_CHARSET)){
	$user_path = mb_substr($user_path, 1, mb_strlen($user_path, PROJECT_CHARSET)-2, PROJECT_CHARSET);
}

foreach( $svnStatusRef as $l){
//	echo $l."<br>";
	if (mb_strpos($l, "*", 0, PROJECT_CHARSET) === false) continue;

	$regs = array();
	preg_match("/.*" . $user_path . "(.+)$/",$l,$regs);

	$fin = str_replace("\\","/",$regs[1]);
	$fichier = PREPROD_PATH.$fin;

	$fichier = str_replace("//","/",trim($fichier));

	if (is_dir($fichier)) continue;


	$filelist[] = $fichier;
}



include("syncfile.php");
?>