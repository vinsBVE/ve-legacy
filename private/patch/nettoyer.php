<?php
/*
 Script de nettoyage des repertoires

 Exemple:

 -Lister tous les fichiers à supprimer
 php -q -f /home/dirind/www/devc/private/patch/nettoyer.php ne devc -vv

 -Voir combien de fichiers il y a à supprimer
 php -q -f /home/dirind/www/devc/private/patch/nettoyer.php ne devc -vv

 -Lancer le nettoyage (SUPPRESSION) et envoyer le log de suppression à toto.pipo@bingo.com
  php -q -f /home/dirind/www/devc/private/patch/nettoyer.php ne devc --deleteFiles toto.pipo@bingo.com

 -Plus d'info
 php -q -f /home/dirind/www/devc/private/patch/nettoyer.php ne devc --help
*/

ini_set("max_execution_time","0");

$usage = 'SYNTAXE: php -q -f /home/dirind/www/www/private/patch/nettoyer.php <site_id> <site_name>';
if(!$argv[1]) die("\nUtilisation en ligne de commande uniquement! (\$SITE_ID non définit)\n$usage\n\n"); 	else $SITE_ID = $argv[1];
if(!$argv[2]) die("\nUtilisation en ligne de commande uniquement! (\$SITE_NAME non définit)\n$usage\n\n");	else $SITE_NAME = $argv[2];

include_once('/home/dirind/www/'.$SITE_NAME.'/restricted/lib/LibString.class.php');
include_once('/home/dirind/www/'.$SITE_NAME.'/restricted/lib/PHPExec.class.php');
include_once('/home/dirind/www/'.$SITE_NAME.'/scripts/cookies.fun.php');
include_once('/home/dirind/www/'.$SITE_NAME.'/scripts/CronEnvironnement.php');
require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');

//initialisation tab
$toClean = 	array(
				/* type of scanned element */
				'Produit' => 		array(
															/* selection query of the elements */
										'requete' 		=> 'SELECT ID as id FROM Produit;',
										'repertoires' 	=> 	array(
																/* scanned folder path 					=> 		regExp used to read the id in he filename */
																'/home/dirind/www/'.$SITE_NAME.'/images_'.$SITE_ID.'/photo-vo'=>'/^([0-9]+)(Modification)?\.[a-zA-Z0-9]+$/',
																'/home/dirind/www/'.$SITE_NAME.'/images_'.$SITE_ID.'/photo-pp'=>'/^([0-9]+)(Modification)?\.gif$/',
																'/home/dirind/www/'.$SITE_NAME.'/images_'.$SITE_ID.'/photo-p'=>'/^([0-9]+)(Modification)?\.jpg$/',
																'/home/dirind/www/'.$SITE_NAME.'/images_'.$SITE_ID.'/photo-g'=>'/^([0-9]+)(Modification)?\.jpg$/',
																'/home/dirind/www/'.$SITE_NAME.'/images_'.$SITE_ID.'/photo-b'=>'/^([0-9]+)(Modification)?\.jpg$/',
																'/home/dirind/www/'.$SITE_NAME.'/images_'.$SITE_ID.'/photo-fo'=>'/^([0-9]+)(Modification)?\.[a-zA-Z0-9]+$/'
															),
										'lightScan'		=>	array(
																/* scanned folder path in lightScan mode    =>	regExp used to read the id in he filename in lightScan mode */
																'/home/dirind/www/'.$SITE_NAME.'/images_'.$SITE_ID.'/photo-p'=>'/^([0-9]+)(Modification)?\.jpg$/',
															)
									),
				'videoProduit'	=>	array(
										'requete' 		=>	'SELECT id FROM videoProduit;',
										'repertoires' 	=>	array(
																'/home/dirind/www/'.$SITE_NAME.'/video_'.$SITE_ID.'/video-vo'=>'/^([0-9]+)\.[a-zA-Z0-9]+$/',
																'/home/dirind/www/'.$SITE_NAME.'/video_'.$SITE_ID.'/video-flv'=>'/^([0-9]+)\.flv$/',
																'/home/dirind/www/'.$SITE_NAME.'/video_'.$SITE_ID.'/video-thb'=>'/^([0-9]+)\.jpg$/',
																'/home/dirind/www/'.$SITE_NAME.'/video_'.$SITE_ID.'/video-vo-old'=>'/^([0-9]+)\.[a-zA-Z0-9]+$/',
															),
										'lightScan'		=>	array(
																'/home/dirind/www/'.$SITE_NAME.'/video_'.$SITE_ID.'/video-vo-old'=>'/^([0-9]+)\.[a-zA-Z0-9]+$/',
															)

									)
			);


$o = new nettoyer($argv, $toClean);
$o->setExceptions('doNotDelete', array('/home/dirind/www/'.$SITE_NAME.'/images_'.$SITE_ID.'/photo-pp'));
$o->run();

/**
* Classe de nettoyage
*/
class nettoyer{

	private $SITE_ID = false;
	private $SITE_NAME = false;

	private $initTab = array();		//the data
	private $doNotDelete = array();	//the exceptions tab

	private $verbose = false;		//...
	private $veryVerbose = false;	//...
	private $suppression = false;	//carefull with that axe, eugène


	private $mail = 'technical@directindustry.com';
	private $txtMail = '';
	private $typeOfScannedFolders = 'repertoires';

	public function __construct($args, $initTab){

		if(!$args[1]) die("$SITE_ID non définit"); 		else $this->SITE_ID = $args[1];
		if(!$args[2]) die("$SITE_NAME non définit");	else $this->SITE_NAME = $args[2];
		$this->initTab = $initTab;
		$this->loadOptions($args);
		$this->txtMail.= "Script lancé le ".date("Y/m/d à H:i:s")."\nCommande exécutée ".implode(' ', $args)."\n";
	}

	private function loadOptions($args){

		$regExpOption = '/^-{1,2}[a-zA-Z0-9]+$/';
		$regExpMail = '/^.+@.+\..+$/';
		for($i=3; $i<count($args); $i++){
			if(preg_match($regExpOption, $args[$i], $m)){
				switch($m[0]){
					case '-vv' :
					case '--veryVerbose' :
						$this->veryVerbose = true;
						//break;
					case '-v' :
					case '--verbose' :
						$this->verbose 	= true;
						break;
					case '--deleteFiles' :
						$this->suppression = true;
						break;
					case '-l' :
					case '--lightScan' :
						$this->typeOfScannedFolders 	= 'lightScan';
						break;

					default :
						die($this->getHelpMsg());
						//break;
				}
			}
			elseif(preg_match($regExpMail, $args[$i], $m)){
				$this->mail = $m[0];
			}
			else{
				die('regexp non reconnue: '.var_export($m, true)."\n\n");
			}
		}

	}


	public function getHelpMsg(){
		if(count($this->initTab)==0){
			$return = '
The initTab array is not filled, this script does nothing.';
		}
		else{
			$return = '
Usage: php -q -f nettoyer.php <SITE_ID> <SITE_NAME> [OPTION] [MAIL]
Cleaning tool used to scan '.(implode(array_keys($this->initTab))).' folders.
OPTION:
  -v,  --verbose             display how many files are missplaced or not recognized by the script
  -vv, --veryVerbose         display missplaced files, or not-recognized files
       --deleteFiles         CAREFUL : DELETE files which are missplaced or not recognized by the script
       --lightScan           Scan only one folder for each element\'s type
       --help                this help screen
MAIL:
  the mail adress contacted IN CASE there was any problem concerning missplaced or odd files
';
		}
		return $return;
	}

	public function run(){

		$auMoinsUnSouci = false;
		$envoiMail = false;

		//POUR CHAQUE TYPE D'ELEMENT A VERIFIER
		foreach($this->initTab as $table=>$infos){

			//POUR CHAQUE REPERTOIRES A INSPECTER
			foreach($infos[$this->typeOfScannedFolders] as $path=>$regExp){

				$txtExept = (isset($this->doNotDelete[$path]) && $this->doNotDelete[$path]) ? '!!! EXCEPTION: pas de suprresion !!!' : '';
				echo $txtRep = "\n>>>>>>>>>>>>>> INSPECTION DU REPERTOIRE $path ".$txtExept.">>>>>>>>>>>>>>";
				$this->txtMail.=$txtRep;

				//CALCUL >>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>
				$listeOddFiles = array();
				$listeFiltredFiles = array();
				$listeBDDId = array();
				$listeFiles = scandir($path);
				$nbElementScannes = 0;
				//récupere les noms de fichiers
				foreach($listeFiles as $filename){
					if($filename!='.' && $filename!='..' && !is_dir($path.'/'.$filename)){
						$nbElementScannes++;
						if(preg_match($regExp, $filename, $matches)){
							$listeFiltredFiles[$filename] = $matches[1];
						}
						else{
							//echo "\n ANOMALIE !!!!!!!!!! $path/$filename ne matche pas l'expression réguliere $regExp !!!!!!!!!!";
							$listeOddFiles[] = $filename;
						}
					}
				}
				//récupere les id des elements en base
				$req = $infos['requete'];
				$res = mysql_load_balanced_query($req);
				while($lig=mysql_fetch_assoc($res)){
					$listeBDDId[] = $lig['id'];
				}

				//fait la différence des deux tableaux
				$fichierManquants = array_diff($listeBDDId, $listeFiltredFiles);
				$fichiersEnTrop = array_diff($listeFiltredFiles, $listeBDDId);
				echo $this->verboseFilter("\n$nbElementScannes fichiers scannés");
				//<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<< CALCUL

				//AFFICHAGE infos fichier manquants --------------------------------------------------
				sort($fichierManquants);
				$nb = count($fichierManquants);
				if($nb){
					$auMoinsUnSouci = true;
					echo $this->verboseFilter("\n$nb fichiers $table manquant sur le filer (id présent en base)");
					echo $this->verboseFilter($fichierManquants, ",\t"); //
				}

				$suppression =  $this->suppression && !isset($this->doNotDelete[$path]);

				//AFFICHAGE [ET TRAITEMENT] des fichiers en trop -------------------------------------
				//traitement
				$size=0;
				$outputCmd = '';
				foreach($fichiersEnTrop as $filename=>$id){
					$size+=filesize($path.'/'.$filename);
					if($suppression){
						//!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!
						//PHPExec::run('sudo -u dirind rm -f "'.$path.'/'.$filename.'"');
						//!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!
						$txtCmd = "\n".'PHPExec::run("'.'sudo -u dirind rm -f '.$path.'/'.$filename.'");';
						$outputCmd.=$txtCmd;
						$this->txtMail.=$txtCmd;
					}
				}
				ksort($fichiersEnTrop);
				$nb = count($fichiersEnTrop);
				if($nb){
					$auMoinsUnSouci = true;
					$envoiMail = true;
					echo $this->verboseFilter("\n$nb fichiers $table en trop sur le filer (id absent en base)");
					echo $this->verboseFilter(array_keys($fichiersEnTrop));
					echo $this->verboseFilter("\nTaille sur le filer de ces fichier : ".LibString::humanReadableFileSize($size));
					echo $this->verboseFilter("\nCommandes éxécutées: ".(mb_strlen($outputCmd, PROJECT_CHARSET) ? $outputCmd : 'aucune commande executée'));
				}


				//AFFICHAGE [ET TRAITEMENT] des fichiers bizarres -------------------------------------
				//traitement
				$size=0;
				$outputCmd = '';
				foreach($listeOddFiles as $filename){
					$size+=filesize($path.'/'.$filename);
					if($suppression){
						//!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!
						//PHPExec::run('sudo -u dirind rm -f "'.$path.'/'.$filename.'"');
						//!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!
						$txtCmd = "\n".'PHPExec::run("'.'sudo -u dirind rm -f '.$path.'/'.$filename.'");';
						$outputCmd.=$txtCmd;
						$this->txtMail.=$txtCmd;

					}
				}
				sort($listeOddFiles);
				$nb = count($listeOddFiles);
				if($nb){
					$auMoinsUnSouci = true;
					$envoiMail = true;
					echo $this->verboseFilter("\n$nb fichiers $table bizarres sur le filer (ne répondant pas à $regExp)");
					echo $this->verboseFilter($listeOddFiles);
					echo $this->verboseFilter("\nTaille sur le filer de ces fichier : ".LibString::humanReadableFileSize($size));
					echo $this->verboseFilter("\nCommandes éxécutées:".(mb_strlen($outputCmd, PROJECT_CHARSET) ? $outputCmd : 'aucune commande executée'));
				}
				echo $this->verboseFilter("\n");
			}
		}
		if($envoiMail) $this->sendMail();
		echo "\n";
	}

	public function setExceptions($k, $tab){
		switch($k){
			case 'doNotDelete' :
				if(is_array($tab) && count($tab)) foreach($tab as $v) $this->doNotDelete[$v] = true;
				break;
			default:
				break;
		}
	}

	/**
	* Send a mail with an abstract of the errors
	*/
	private function sendMail(){
		$html = str_replace("\n", "<br />\n", $this->txtMail);
		$txt = $this->txtMail;
		mail_htmltxt($this->mail, "/private/patch/nettoyer.php sur ".$this->SITE_ID." envoi un message", $html, $txt, array());
	}

	/**
	* verbose function
	*/
	private function verboseFilter($input, $implodeChar="\n"){
		if(is_array($input)){
			$tmp = "\n".implode($implodeChar, $input);
			$return = $this->veryVerbose ? $tmp : '';
			$this->txtMail.=$tmp;
		}
		else{
			$return = $this->verbose ? $input : '';
			$this->txtMail.=$input;
		}
		return $return;
	}


	public function __toString(){	return var_export($this, true);	}

}

?>
