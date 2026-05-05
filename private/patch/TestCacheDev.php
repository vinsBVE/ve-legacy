<?php

/**
 * scanne tous les repertoires de cache 
 * Visuel et Element et regarde si les fichiers ne contiennent pas les environnements de dev en dur
 * 
 */

if(!$SITE_ID){
	$SITE_ID = $argv[1];
	$SITE_NAME = $argv[2];
}

include_once("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_TabLangues.php");

$tabEnvironnement = array("http://deva","devb","devc","devd","http://deve","devf","devg","delphine","guillaume","ludo");

$tabRepertoires = array("Visuel");

//on se place dans /home/dirind/www/www/cache_di
$baseDir = "/home/dirind/www/".$SITE_NAME."/cache_".$SITE_ID;
$dirCache = opendir($baseDir);
while($listing = readdir($dirCache)){
	if($listing != "." && $listing != ".."){
		foreach($tabRepertoires as $repAParcourir){
			if(preg_match("/".$repAParcourir."/",$listing)){
				//on est dans un repertoire qu'on veut scanner
				echo "On est dans le repertoire: ".$listing."\n";
				foreach($tab_langues as $langue_cours){
					echo "pour langue: ".$langue_cours."\n";
					$dirAParcourir = opendir($baseDir."/".$listing."/".$langue_cours);
					while($file = readdir($dirAParcourir)){
						if($file != "." && $file != ".."){
							foreach($tabEnvironnement as $env){
								$retour = array();
								exec("grep ".$env." ".$baseDir."/".$listing."/".$langue_cours."/".$file,$retour);
								if($retour){
									echo "on a trouvé ".$env." dans ".$file."!! =>".var_dump($retour)." On le supprime !";
									exec("rm -f ".$baseDir."/".$listing."/".$langue_cours."/".$file,$retourRm);
									$nbFile++;									
								}
							}
						}
					}
				}
				
			}
		}
	}
}

require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
$to         = _SUPPORT_MAIL_;
$subject    = 'Nettoyage url dev';
$html       = null;
$text       = 'Le nettoyage est terminé.' . "\n" . 'On a supprimé : ' . $nbFile . ' fichiers de Cache qui contenaient une url en dev !!';
$moreheader = null;
$format     = 'TXT';
mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
?>
