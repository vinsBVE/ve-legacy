<?php
/****************************************************************
* moulinette.php
* Auteur : Hervé BERAUD
* Créé le : 03/08/2011
* Information : Portage du script moulinette.sh en php
* 						  pour permettre sa portabilitÃ© sous windows
* Description : Générer un fichier csv
* Execution : php -f <chemin>/moulinette.php <repertoire> <SITE NAME>
*****************************************************************/

/****************************************************************
 * Fonction permettant d'imiter le comportement de la commande
 * "cat" sous unix like.
 * Prend en parametre le fichier à  écrire, extrait le contenu
 * des fichiers et ecrit ceci dans le fichier à  écrire
 * copie les fichiers dans un repertoire  de backup
 * comportement semblable au instruction "cat" puis "cp" de
 * l'ancienne version du script (sh)
 ****************************************************************/
function cat($fichierDeLog,$sousRep)
{
	// Créer le nouveau fichier de log
	$fpEcriture = fopen($fichierDeLog,"a+");

	// Récupérer tous les noms de fichiers de log
	// Ouvrir le repertoire
	$logs = array();
	$repLog = opendir(getcwd() . DIRECTORY_SEPARATOR . $sousRep) or die("Erreur durant l'ouverture du repertoire");
	// Lister tous les fichiers
	while($element = readdir($repLog)) {
		// Verifier qu'on ne prend pas les dossier parents et racine en compte
		if(($element != ".") && ($element != "..")) {
			// Verifier que ce ne soit pas un sous repertoire et que son nom soit bien constituÃ© de "log"
			if((is_dir(getcwd() . DIRECTORY_SEPARATOR . $sousRep . DIRECTORY_SEPARATOR . $element) == false)  &&
				 (preg_match("/log/",$element)) && ($element != "logavaya.txt")) {
				// Ouvrir le fichier en lecture
				if(!$fpLecture = fopen(getcwd() . DIRECTORY_SEPARATOR . $sousRep . DIRECTORY_SEPARATOR . $element,"r")) {
					echo "Ouverture du fichier " . $element . " impossible\n";
				}
				// Extraire le contenu de chaque ligne du fichier jusqu'à la fin
				while(!feof($fpLecture)) {
					// Lire la ligne du fichier
					$ligne = fgets($fpLecture,4096);
					// Ecrire la ligne precedement extraite dans le nouveau fichier
					fputs($fpEcriture,$ligne);
				}
				fclose($fpLecture);
				copy(getcwd() . DIRECTORY_SEPARATOR . $sousRep . DIRECTORY_SEPARATOR . $element,
						 getcwd() . DIRECTORY_SEPARATOR . "backup" . DIRECTORY_SEPARATOR . $element
				);
			}
		}
	}

	// Fermer le nouveau fichier de log après écriture
	fclose($fpEcriture);
}

/***********************************************************************************************************************
 * Immitter le comportement de l'ancien script (sh)
 * Rechercher les lignes du fichier $fichier contenant 'CMLOGGING', qui contienent elle meme ',O,' en excluant 'VICAIRE'
 * et en remplaçant les espaces par des % de manière global (dans une première passe)
 * dans la seconde passe au lieu de rechercher ',O,' on recherchera ',I,'
 * rappel :
 * 		-> grep CMLOGGING $ORIGLOG | grep ',O,' | grep -v VICAIRE | sed 's/\ /\%/g'>> $AFTERLOG
 *		-> grep CMLOGGING $ORIGLOG | grep ',I,' | grep -v VICAIRE | sed 's/\ /\%/g'>> $AFTERLOG
 ***********************************************************************************************************************/
function grepSed($fichierALire, $fichierAEcrire, $SYSTEME_OPERATEUR)
{
    $derniereLigneCorrect = "";
    $recupererLigneSuivante = FALSE;
    $logErreurMail = "";
	// Ouvrir les fichiers à manipuler
	if(!$fpEcrire = fopen($fichierAEcrire,'a+')) {
		echo "Ouverture de : " . $fichierAEcrire . " impossible...";
		return 1;
	}
	if(!$fpLire		= fopen($fichierALire,'r')) {
		echo "Ouverture de : " . $fichierALire . " impossible...";
		return 1;
	}
	// Lire l'integralitÃ© du fichier ouvert en lecture
	while(!feof($fpLire)) {
		$ligne = fgets($fpLire,1024);
		// Verifier si la ligne comporte bien l'expression "CMLOGGING" et ",I," ou ",O,"
		if(preg_match("/^.+(CMLOGGING)+.+(,O,|,I,)+.+$/",$ligne)) {
			// Exclure les lignes ou VICAIRE est prÃ©sent
			if(!preg_match('/VICAIRE/',$ligne)) {
				// Ecrire la ligne
				fputs($fpEcrire,$ligne);
			}
			$derniereLigneCorrect = $ligne;
		}
		else if(
		    preg_match("/^\*+ (contact lost with)+.*$/", $ligne) ||
		    (preg_match("/^\*+ (SysMonitor v7.0 )+\(.*\).*$/", $ligne) && TRUE == $recupererLigneSuivante) ||
		    (preg_match("/^\*+ (contact made with)+.*$/", $ligne) && TRUE == $recupererLigneSuivante) ||
		    (preg_match("/^\*+ (System)+.*(has been up and running for).*$/", $ligne) && TRUE == $recupererLigneSuivante)
		) {
		    if(empty($logErreurMail)) {
		        $logErreurMail .= $derniereLigneCorrect . "\n";
		        $recupererLigneSuivante = TRUE;
		    }
		    $logErreurMail .= $ligne . "\n";
		    if(preg_match("/^\*+ (System)+.*(has been up and running for).*$/", $ligne)) {
		        $recupererLigneSuivante = FALSE;
		        // Envoyer le mail d'avertissement
                mail(
                    $SYSTEME_OPERATEUR,
                    '[velo5avawin01] LOG AVAYA Perte de connexion IPBX',
                    $logErreurMail
                );
		    }
		}
	}
	fclose($fpLire);
	fclose($fpEcrire);
}

/**************************************************************
 * Afficher le contenu d'un fichier sur la sortie courante
 * ou stocker dans un tableau en fonction de la valeur
 * du parametre $inArray
 **************************************************************/
function lireFichier($fichier,$inArray=false)
{
	if($inArray) {
		$tabRetour = array();
	}
	if(!$fp =fopen($fichier,'r')) {
		throw new exception("Ouverture du fichier de log impossible...");
	}

	while(!feof($fp)) {
		$chaine = fgets($fp,4096);
		if(!$inArray) {
			echo $chaine;
		}
		else {
			array_push($tabRetour,$chaine);
		}
	}
	fclose($fp);
	if($inArray) {
		return $tabRetour;
	}
}

/********************************
 * Supprimer les fichiers de log
 ********************************/
function rm($sousRep)
{
	$repLog = opendir(getcwd() . DIRECTORY_SEPARATOR . $sousRep) or die("Erreur durant l'ouverture du repertoire");
	// Lister tous les fichiers
	while($element = readdir($repLog)) {
		// Verifier qu'on ne prend pas les dossier parents et racine en compte
		if(($element != ".") && ($element != "..")) {
			// Verifier que ce ne soit pas un sous repertoire et que son nom soit bien constituÃ© de "log"
			if((!is_dir(getcwd() . DIRECTORY_SEPARATOR . $sousRep . DIRECTORY_SEPARATOR . $element)) &&
				 (preg_match("/log/",$element))) {
				 unlink(getcwd() . DIRECTORY_SEPARATOR . $sousRep . DIRECTORY_SEPARATOR . $element);
			}
		}
	}
}

/**********************************
 * Debut de l'execution du script
 **********************************/
// Verifier la prÃ©sence du 1er argument
if(count($argv) < 2) {
	echo "Usage : php -f moulinette.php log";
	return 1;
}

// Initialiser les variables
$SYSTEME_OPERATEUR = "supervision-si-interne@virtual-expo.com";

$READYDATE 	= date("ymdHi");
$PATHFILE		= getcwd();
$ORIGLOG		= getcwd() . DIRECTORY_SEPARATOR . $argv[1]  . DIRECTORY_SEPARATOR . "logavaya.txt";
$AFTERLOG		= getcwd() . DIRECTORY_SEPARATOR . "preprod" . DIRECTORY_SEPARATOR . "logavayagood.txt";
$READYPHP		= getcwd() . DIRECTORY_SEPARATOR . "postprod" . DIRECTORY_SEPARATOR . "readyphp." . $READYDATE . ".csv";
$READYPHPR	= getcwd() . DIRECTORY_SEPARATOR . "postprod" . DIRECTORY_SEPARATOR . "readyphp." . $READYDATE . ".r.csv";
$MAIL				= getcwd() . DIRECTORY_SEPARATOR . "preprod" . "mailavaya";

// Supprimer l'ancien fichier de log
if(is_file($ORIGLOG)) {
	unlink($ORIGLOG);
}

// Copier les anciens logs dans le nouveau log
cat($ORIGLOG,$argv[1]);

if(is_file($AFTERLOG)) {
	echo "DELETE OLD LOG A CREATE A NEW ONE\n\n";
	echo " ";
	unlink($AFTERLOG);
}
else {
	echo "CREATING A NEW LOG FILE\n\n";
	echo " ";
}
// Manipuler les fichier de log pour en extraire certain contenu et
// les enregistrer dans un fichier de centralisation
grepSed($ORIGLOG, $AFTERLOG, $SYSTEME_OPERATEUR);
// Afficher le contenu du fichier precedement generer sur la sortie standard
lireFichier($AFTERLOG);

// Si les fichier originaux de log ne sont pas vides
if(filesize($ORIGLOG) > 0) {
	echo "then\n";
	// Stocker toutes les lignes du fichier precedement créé dans un tableau
	$tabAfterlog = lireFichier($AFTERLOG,true);

	// Ouvrir le fichier readyphp.csv pour y stocker à  chaque tour de boucle
	// ci-dessous la sortie des traitements...
	$fpPHP = fopen($READYPHP,'a+');

	// Pour chaque ligne du tableau effectuer certaines actions
	foreach($tabAfterlog as $log) {
		// Extraire la date de la chaine de caractère
		$DATE = mb_substr($log, 33, 10, PROJECT_CHARSET);
		// Extraire l'heure de la chaine de caractère
		$TIME = mb_substr($log, 43, 5, PROJECT_CHARSET);
		// Durée de l'appel
		$CALLDUR = explode(',',$log);
		if(count($CALLDUR) == 1) {
			break;
		}
		$CALLDURATIONS = intval(mb_substr($CALLDUR[1], 6, 2, PROJECT_CHARSET));
		$CALLDURATIONM = (intval(mb_substr($CALLDUR[1], 3, 2, PROJECT_CHARSET)) * 60);
		$CALLDURATIONH = (intval(mb_substr($CALLDUR[1], 0, 2, PROJECT_CHARSET)) * 3600);
		$CALLDURATION = 10;
		$CALLDURATION = $CALLDURATIONS + $CALLDURATIONM;
		$CALLDURATION += $CALLDURATIONH;
		$INTERNALNUM = $CALLDUR[3];
		$INTOUT = $CALLDUR[4];
		$DIRECTIONNUMPHASE2 = $CALLDUR[6];
		// Ecrire dans le fichier
		fputs(
			$fpPHP,
			"ville;num_1;num_2;" .
			$INTOUT . ";" .
			$DATE . ";" .
			$TIME . ";" .
			$DIRECTIONNUMPHASE2 . ";" .
			"code_destination;pays;" .
			$CALLDURATION . ";" .
			"montant;" .
			$INTERNALNUM . "\n"
		);
	}
	fclose($fpPHP);
}
else {
    mail(
    	$SYSTEME_OPERATEUR,
    	'[velo5avawin01] LOG AVAYA ARRETER',
    	'Aucun fichier logavaya'
    );
    echo "Fichier de donnees vide\n\n";
    die("Abandon du traitement...\n\n");
}
$tabExec = array();
// Executer le script d'insertion en base de donnÃ©es
echo "execution de l'insertion en base\n";
$cmd = "php ." . DIRECTORY_SEPARATOR . "insere_to_sql.php " . DIRECTORY_SEPARATOR . "postprod" . DIRECTORY_SEPARATOR . "readyphp." . $READYDATE . ".csv > tmpExecInsertToSql";
echo $cmd . "\n";
exec($cmd,$tabExec);
// Insérer les retours de l'exection precedente dans le fichier de log
$fpLog = fopen($READYPHPR,'w');
foreach($tabExec as $ligne) {
	fputs($fpLog,$ligne . "\n");
}
fclose($fpLog);
// Supprimer tous fichier du repertoire /vol/vol_shares/Informatique/logavaya/log/ dont les noms commencent par log
rm($argv[1]);
?>
