<?php
if(!isset($SITE_NAME)){
	$SITE_ID = $argv[1];
	$SITE_NAME = $argv[2];
	include_once "/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php";
}
include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/PHPExec.class.php");

//Le nom du dossier à virer
if(!isset($Name)){
	if(isset($argv[3])){
		$Name = $argv[3];
	}else{
		die('Usage:      php resetCacheFolder.php "NomDeLaClasse"');
	}
}

//On commence par vérifier que l'on execute le process en root
echo '## Vérification du user courant: ';
$processUser = posix_getpwuid(posix_geteuid());
$processUser = $processUser['name'];
echo '['.$processUser.']'."\n";
if($processUser!='root'){
	die('Ce script ne peut etre exécuté qu\'en root');
}

//On déclare le début du chemin
define('CACHE_FOLDER', '/home/dirind/www/'.$SITE_NAME.'/cache_'.$SITE_ID.'/');


echo '######################################################################################'."\n";
echo '#################         Reset du cache de l\'Element "'.$Name.'"#######'."\n";
echo '######################################################################################'."\n";

echo '## Rotation de l\'existant'."\n";
rotateClassFolder($Name);
echo '## Création du remplacant'."\n";
createClassFolder($Name);

//déclaration des fonction de rotation et de création
function generateSuffix(){
	return '.'.time().'.2rm';
}

//fonction qui fait la rotation en .2rm
function rotateClassFolder($ClassName){
	if(is_dir(CACHE_FOLDER.$ClassName)){
		
		echo '## Le dossier "'.CACHE_FOLDER.$ClassName.'" existe'."\n";
		$rotationnedSuffix = generateSuffix();
		
		$original = CACHE_FOLDER.$ClassName;
		$rotationnedFolderPath = CACHE_FOLDER.$ClassName.$rotationnedSuffix;
		$tryoutNumber = 5;
		//On génère le nom de dossier rotationné jusqu'a ce qu'on en ai un valide (dans la limite de 5 essais)
		while(file_exists($rotationnedFolderPath) and $tryoutNumber > 0){
			sleep(1);
			$rotationnedSuffix = generateSuffix();
			$rotationnedFolderPath = CACHE_FOLDER.$ClassName.$rotationnedSuffix;
			$tryoutNumber--;
		}
		
		
		if($tryoutNumber>0){
			echo '## rename("'.$original.'", "'.$rotationnedFolderPath.'")'."\n";
			rename($original, $rotationnedFolderPath);
		}
	}else{
		echo '## Le dossier "'.CACHE_FOLDER.$ClassName.'" n\'existe pas'."\n";
	}
}

//fonction qui créé un dossier en dirind:users 777
function createFolder($folderPath){
	echo '## Création du dossier "'.$folderPath.'"'."\n";
	//on créé le dossier
	mkdir($folderPath);
	
	echo '## chown(dirind)'."\n";
	//On passe le propriétaire à dirind
	chown($folderPath, 'dirind');

	echo '## chgrp(users)'."\n";
	//On passe le propriétaire à users
	chgrp($folderPath, 'users');

	echo '## chmod(777)'."\n";
	//On passe les droits en full-access
	chmod($folderPath, 0777);
}

//fonction qui créé le nouveau dossier avec ses sous rep de langues
function createClassFolder($ClassName){
	$path = CACHE_FOLDER.$ClassName;
	//On créé le dossier
	createFolder($path);
	
	//Pour chaque langue on créé le sous dossier	
	$languages = array('Fr', 'En', 'De', 'Es', 'It');
	foreach($languages as $langue){
		createFolder($path.'/'.$langue);
	}
}

?>
