<?php
/*
 * commande shell :
 * php envoiMailDiffere	'environnement'
 *						'path_to_environnement'
 *						'timestamp_debut_periode'
 *						'niveau_d_alerte'
 *
 */
ini_set('memory_limit','-1');
if(count($_SERVER["argv"]) < 5) {
	die("php envoiMailDiffere 'environnement' 'path_to_environnement' 'timestamp_debut_periode' 'niveau_d_alerte'\n");
}
$_SERVER["ENVIRONNEMENT"] = $_SERVER["argv"][1];
$_SERVER["ENVIRONNEMENT_PATH"] = $_SERVER["argv"][2];
$level = $_SERVER["argv"][3];
$lastTime = $_SERVER["argv"][4];
$SITE_NAME = $argv[5];
require_once('/home/dirind/www/www/restricted/lib/PHPExec.class.php');
$now = time();
print "env : ".$_SERVER["ENVIRONNEMENT"]."\n";
print "path : ".$_SERVER["ENVIRONNEMENT_PATH"]."\n";
$myLogger = new LogManager();
$delai = $myLogger->getDelayByLevel($level);
$repWork = $myLogger->getLogDir("delay");
$repWork = "\\";
// pour debug
//$repWork = $_SERVER["ENVIRONNEMENT_PATH"]."/tmp";
if($level != "") {
	$output = array();
	$return = 0;
	$cmd = "cd $repWork; ls -t ".$level."_".$lastTime."*";
	//Save into PHPExec, then run command.  Send mail for errors.
	if( PHPExec::isValidAbsolutePath($repWork)){
		$res = PHPExec::run($cmd, $output, $return);
	}
	else{
		PHPExec::notifyValidationError();
	}
	if(count($output) > 0) {
		foreach($output as $key => $entry) {
			print "file : ".$entry."\n";
			$tabEntry = explode("_", $entry);
			$tmpLevel = $tabEntry[0];
			$tmpTime = $tabEntry[1];
			$tmpMail = $tabEntry[2];
			/* vide le fichier de log présent */
			$tabMail = array();
			$key = 0;
			$fCSV = fopen("$repWork/$entry", "r");
			print "fCSV : $repWork/$entry\n";
			while(($ligne = fgetcsv($fCSV, 0, ";")) !== false) {
				$tabMail[$ligne[0]][$key] = $ligne[1];
				$key++;
			}
			fclose($fCSV);
			if(count($tabMail) > 0) {
				$message = "";
				$listEnvoi = array();
				$tabIndic = array();
				$i = 0;
				$envoi = "";
				$premier = 1;
				$dernier = 1;
				foreach($tabMail as $sujet => $tabMessage) {
					foreach($tabMessage as $key => $message) {
						$dernier = $key+1;
						$envoi .= "\n------------------------------------------------------------------------------\n".$message;
						$listEnvoi[$i] = $envoi;
						if(mb_strlen($envoi, PROJECT_CHARSET) > 1024*1024*1.5) {
							$envoi = "";
							$tabIndic[$i]["premier"] = $premier;
							$tabIndic[$i]["dernier"] = $dernier;
							$premier = $dernier + 1;
							$i++;
						}
					}
					$tabIndic[$i]["premier"] = $premier;
					$tabIndic[$i]["dernier"] = $dernier;
					$nbLogs = count($tabMessage);
					$nbEnvoi = count($listEnvoi);
					if($nbEnvoi > 0) {
						foreach($listEnvoi as $key => $message) {
							$sujetEnvoi = "Envoi differe ";
							if($nbEnvoi > 1) {
								$sujetEnvoi .= ($key+1)."/$nbEnvoi ";
							}
							$sujetEnvoi .= date("Y-m-d", $lastTime)." (".date("H:i", $lastTime)."-";
							$sujetEnvoi .= date("H:i", ($lastTime + ($delai * 60)))." - ";
							if($nbEnvoi > 1) {
								$sujetEnvoi .= $tabIndic[$key]["premier"]."-".$tabIndic[$key]["dernier"];
							} else {
								$sujetEnvoi .= $nbLogs;
							}
							$sujetEnvoi .= " alerte(s)) : ";
							$sujetEnvoi .= $sujet;
							
							$message = nl2br($message);
							$myLogger->_sendMail($sujetEnvoi, $message, $tmpMail);
							print "mail send to ".$tmpMail." => subject : $sujetEnvoi\n";
						}
					}
				}
			}
			unlink($myLogger->getLogDir("delay")."/".$entry);
		}
	}
}
//on supprime tous les fichiers qui ont plus de 24h
require_once('/home/dirind/www/www/restricted/libFun.inc.php');
$retour = findOldFile((24*60),$myLogger->getLogDir("normal"));
require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
mail_htmltxt(_SUPPORT_MAIL_,"Nettoyage LogManager","Nettoyage: ".implode("<br />\n",$retour),"From: nettoyage@directindustry.com", 'HTML');
?>
