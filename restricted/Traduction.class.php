<?php
/**
 * Classe de gestion des traductions via appli systran
 *
 * cree des fichiers textes pour chaque traduction a effectuer
 *
 */
include_once("/home/dirind/www/".$SITE_NAME."/restricted/lib/PHPExec.class.php");
class Traduction {

    /**
     * Répertoire de travail de base pour systran
     *
     * @var string
     * @private
     */
    var $repBase;

    /**
     * Chemin vers le répertoire de travail systran sur le serveur
     *
     * @var string
     * @private
     */
    var $remoteDir;

    /**
     * Connection ftp vers le serveur
     *
     * @var ressource
     */
    var $ftpConnection;

    /**
     * Nom du serveur ftp
     */
    var $ftpServer;

    /**
     * Utilisateur ftp
     */
    var $ftpUser;

    /**
     * Mot de passe ftp
     */
    var $ftpPassword;

    /**
     * Répertoire ou mettre les textes a traduire
     *
     * @var string
     * @private
     */
    var $repPoseName;

    /**
     * Répertoire ou récupérer les fichiers traduits
     *
     * @var string
     * @private
     */
    var $repRecupName;

    /**
     * Nom du fichier indiquant la fin du traitement à systranPilote
     *
     * @var string
     * @private
     */
    var $endProcessFileName;

    /**
     * Tableau contenant les lots de traduction
     *
     * @var array
     * @private
     */
    var $tabLot;

    /**
     * Extension des fichiers de traduction
     * @popmodif OCL 15.05.2007 On ne sait pas encore si on va traduire
     * seulement du texte ou des bouts de html (selon possibilités de systran).
     *
     * @var string
     * @private
     */
    var $tradFileExtension = '.html';

    /**
     * Nom du fichier indiquant pour quel site les traductions sont destinées.
     *
     * @var unknown_type
     */
    var $siteFileName = 'site';

    /**
     * Référence à l'objet global pour récupérer les infos quand c'est necessaire
     *
     * @var GlobalVar
     */
    var $objGlob;

    /**
     * Constructeur de la classe.
     *
     * Contstruit la classe de gestion des traductions automatique
     * et configure les nom de répertoires/fichiers.
     *
     * On génère les fichiers en local sur le serveur qui répond (dans $baseDir). Une fois les fichiers générés,
     * on les transfère en ftp sur la machine ou il y a systran ($remoteDir). Lors de la récupération, on rapatrie
     * les fichiers en ftp depuis la machine systran et on travaille de nouveau en local.
     *
     * Lors de la collecte des traductions à effectuer, on va poser des fichiers dans le répertoire
     * $toTranslateDir (par défaut "aTraduire").
     *
     * Lors de la récupération des traduction, on va chercher les fichiers dans le répertoire $translatedDir
     * (par défaut "Traduit").
     *
     * A la fin de la collecte des fichiers, on écrit un fichier $endProcessFileName ("go" par défaut) dans le
     * répertoire de travail de base de systran sur la machine où il est installé (par ftp). Ce fichier agit comme
     * un lock pour nous. Si il existe lors de l'instanciation de la classe, on stope la construction de l'objet.
     *
     * @param string $baseDir Le répertoire de base ou on va travailler sur le serveur
     * @param string $remoteDir Le chemin du répertoire sur le serveur FTP
     * @param string $systranServer L'adresse du serveur ftp systran
     * @param string $username Le nom d'utilisateur pour le serveur ftp
     * @param string $password Le mot de passe pour le serveur ftp
     * @param string $toTranslateDir Le nom du répertoire au poser les fichiers à traduire
     * @param string $translatedDir Le nom du répertoire ou se trouveront les fichiers traduits
     * @param string $endProcessFileName Le nom du fichier indiquant la fin du process à systran
     */
    function Traduction(
		$baseDir=null, // défaut dans le constructeur
		$remoteDir=null, // défaut dans le constructeur
		$systranServer=null, // défaut dans le constructeur,
		$username='virexp',
		$password='PourTousLesBes0ins...',
		$toTranslateDir='ATraduire',
		$translatedDir='Traduit',
		$endProcessFileName='go') {

        // Récupération de la référence à l'objet global
        global $__GLOB__;
        $this->objGlob =& $__GLOB__;

        // Répertoire de travail local
        if (is_null($baseDir)) {
            $baseDir = "/home/dirind/www/" . $this->objGlob->SITE_NAME() . "/systranTrad/";
        }
        $this->checkPathEndingSlash($baseDir);
        $this->repBase = $baseDir;

        // On vérifie que le répertoire de base existe et qu'on peut y écrire.
        if (!is_dir($this->getRepBase())) {
            trigger_error('Le répertoire de travail ' . $this->getRepBase() . ' n\'existe pas', E_USER_ERROR);
            return false;
        }
        if (!is_writable($this->getRepBase())) {
            trigger_error('Le répertoire de travail ' . $this->getRepBase() . ' n\'est pas ouvert en écriture', E_USER_ERROR);
            return false;
        }

        // Répertoire de travail distant
        if (is_null($remoteDir)) {
            $remoteDir = 'Traduction';
        }
		if($this->objGlob->GetVar('TEST_RUN')){
			$remoteDir = 'TraductionTest';
		}
        $this->checkPathEndingSlash($remoteDir);
        $this->remoteDir = $remoteDir;


        // Répertoires "ATraduire" et "Traduit"
        $this->repPoseName = $toTranslateDir;
        $this->repRecupName = $translatedDir;

        // Non du fichier lock sur la machine distante
        $this->endProcessFileName = $endProcessFileName;

        // Initialisation de la connection FTP
        $this->setFtpServer($systranServer);
        $this->ftpUser = $username;
        $this->ftpPassword = $password;
        $this->initRemoteConnection();

        // On vérifie qu'on peut travailler sinon on s'arrete
        if (!$this->isWorkOk()) {
            trigger_error('Le fichier lock "go" est présent dans le répertoire. Fin du process', E_USER_ERROR);
            return false;
        }

        // On cré les répertoire de dépot et de récupération s'ils ne sont pas là
        // (locaux et distants)
        if (!is_dir($this->getRepPose())) {
            @mkdir($this->getRepPose());
			if($this->objGlob->GetVar('TEST_RUN')){
				chmod($this->getRepPose(),0777);
				chown($this->getRepPose(),'dirind');
			}
        }
        if (!is_dir($this->getRepRecup())) {
            @mkdir($this->getRepRecup());
			if($this->objGlob->GetVar('TEST_RUN')){
				chmod($this->getRepPose(),0777);
				chown($this->getRepPose(),'dirind');
			}
        }

    }

    /**
     * Function qui assigne une valeur à la propriété Traduction::ftpServeur
     * calcule un serveur par défaut selon le site ou on se trouve si l'argument
     * passé est null.
     *
     * @param string $serverName
     * @private
     */
    function setFtpServer($serverName=null) {
        if (is_null($serverName)) {
        	$serverName = 'win.' . make_fin_url('En');
        }
        $this->ftpServer = $serverName;
    }

    /**
     * Fonction pour initier la connection au serveur FTP distant et vérifier les répertoires de travail
     *
     * @private
     */
    function initRemoteConnection () {
        // Connection au serveur ftp
        if (!$this->ftpConnection = ftp_connect($this->ftpServer)) {
            trigger_error('Connection au serveur FTP ' . $this->ftpServer . ' impossible', E_USER_ERROR);
            return;
        }

        // Login sur le serveur
        if (!ftp_login($this->ftpConnection, $this->ftpUser, $this->ftpPassword)) {
            trigger_error('Login impossible sur le serveur FTP ' . $this->ftpServer . ' (' . $this->ftpUser . '-' . $this->ftpPassword . ')', E_USER_ERROR);
            return;
        }

        // Connection passive
        ftp_pasv($this->ftpConnection, true);

        // Vérification de l'existance du répertoire de travail distant
        if (!@ftp_chdir($this->ftpConnection, '/' . $this->remoteDir)) {
            trigger_error('Le répertoire de travail distant ' . $this->remoteDir . 'n\'existe pas', E_USER_ERROR);
            return;
        }

        // Création des répertoire ATraduire et Traduit s'ils n'existent pas.
        @ftp_mkdir($this->ftpConnection, '/' . $this->remoteDir . $this->repPoseName);
        @ftp_mkdir($this->ftpConnection, '/' . $this->remoteDir . $this->repRecupName);
    }

    /**
     * Vérifie que le dernier caractère du string est bien un '/' pour
     * le chemin du répertoire et le rajoute si besoin.
     *
     * @param string $path Le chemin avec ou sans '/' à la fin
     * @private
     */
    function checkPathEndingSlash(&$path) {
        // On rajoute simplement un '/' si le dernier caractère du
        // string n'en est pas un.
        if ($path{mb_strlen($path, PROJECT_CHARSET)-1} != '/') {
            $path .= '/';
        }
    }

    /**
     * Retourne le lot de traduction du contexte indiqué
     *
     * @return array Lot de tradution du contexte indiqué
     */
    function getLotTraduction($contexte) {
        return $this->tabLot[$contexte];
    }

    /**
     * Ajoute un élément à traduire / traduit dans un lot
     *
     * @param string $lot Lot (contexte) ou rajouter l'element a traduire
     * @param string $id id de l'element
     * @param string $lgbase Langue source
     * @param string $lgretour Langue de la traduction
     * @param string $texte Texte a traduire
     * @param string $traduction
     * @param string $erreur
     */
    function addElement($lot, $id, $lgbase, $lgretour, $texte, $traduction=null, $erreur=null) {
    	$texte =  preg_replace('/[\s]+\(/','(',$texte);//#5895

    	$element = array (
        "lgbase" => $lgbase,
        "lgretour" => $lgretour,
        "texte" => $texte,
        "traduction" => $traduction,
        "erreur" => $erreur
        );

        $this->tabLot[$lot][$id][$lgretour] = $element;
       }

    /**
     * Cré tous les fichiers avec le texte à traduire, transfère tous les fichiers par ftp
     * écrit le fichier go à la fin du traitement.
     */
    function genereFiles() {

        // On supprime tous les fichier locaux s'il y en a dans le répertoire
        // des fichier à traduire
		if(PHPExec::isValidAbsolutePath($this->getRepPose() )){
			PHPExec::run('rm -r ' . $this->getRepPose() . '*');
		}
		else{
			PHPExec::notifyValidationError();
		}

		if($this->objGlob->GetVar('TEST_RUN')){
			echo 'rm -r ' . $this->getRepPose() . '*'."<br>\n";
		}

        // On passe en revu tous les lots de traduction et on génère
        // les fichiers à traduire
        if (count($this->tabLot) > 0) {
            foreach ($this->tabLot as $contexte => $listeTrad) {
                foreach($listeTrad as $id => $tradsForId) {
                    foreach ($tradsForId as $element) {
                        $this->genereOneFile($contexte, $id, $element);
                    }
                }
            }
        }

        // On transfere tous les fichiers par ftp et on pose le fichier de lock
        $this->uploadAllfiles();
    }

    /**
     * Supprime le fichier site s'il existe sur le ftp
     *
     */
    function clearSiteFile() {
        $siteFile = '/' . $this->remoteDir . $this->siteFileName;
        $siteFileExists = ftp_size($this->ftpConnection, $siteFile);
        if ($siteFileExists != -1) {
            ftp_delete($this->ftpConnection, $siteFile);
        }
    }

    /**
     * Pose le fichier site sur le ftp (création + upload)
     *
     */
    function putSiteFile() {
        $local = $this->getRepBase() . $this->siteFileName;
        $remote = '/' . $this->remoteDir . $this->siteFileName;

		if($this->objGlob->GetVar('TEST_RUN')){
			echo "\$local = $local <br>\n";
		}

        $fp = fopen($local, 'w');
        fwrite($fp, $this->objGlob->SITE_ID());
        fclose($fp);
        ftp_put($this->ftpConnection, $remote, $local, FTP_ASCII);
    }

    /**
     * Uploade tous les fichiers à traduire sur le serveur ftp et pose le fichier lock
     */
    function uploadAllfiles() {
        // On vérifie qu'il n'y a pas eu de timeout sur la connection ftp
        $connected = @ftp_nlist($this->ftpConnection, '.');
        if ($connected === false) {
            $this->initRemoteConnection();
        }

        // On cherche un fichier site et on le supprime s'il existe
        $this->clearSiteFile();

        // Handler pour le répertoire des fichier à traduire sur le disque local
        $dh = opendir($this->getRepPose());
        // Pour chaque dossier de traduction (ex: En_Fr) on cré le répertoire
        // correspondant sur le ftp et ou uploade tous les fichiers qu'il contient
        while ($dir = readdir($dh)) {
            // On filtre le dossier . et ..
            if ($dir != '.' OR $dir != '..') {
                // Création du répertoire sur le serveur ftp.
                @ftp_mkdir($this->ftpConnection, '/' . $this->remoteDir . $this->repPoseName . '/' . $dir);
				if($this->objGlob->GetVar('TEST_RUN')){
					/*
					ftp_site($this->ftpConnection, "CACLS C:/www/".$this->remoteDir.$this->repPoseName."/".$dir." /E /T /C /G systranslator:F");
					echo "CACLS C:/www/".$this->remoteDir.$this->repPoseName."/".$dir." /E /T /C /G systranslator:F<br>\n";
					*/
					ftp_site($this->ftpConnection, "CACLS /".$this->remoteDir.$this->repPoseName."/".$dir." /E /T /C /G systranslator:F");
					echo "CACLS C:/www/".$this->remoteDir.$this->repPoseName."/".$dir." /E /T /C /G systranslator:F<br>\n";
				}
                // Liste de fichier du répertoire local
                $fileList = opendir($this->getRepPose() . $dir);
                while ($file = readdir($fileList)) {
                    $localFile = $this->getRepPose() . $dir . '/' . $file;
                    $remoteFile = '/' . $this->remoteDir . $this->repPoseName . '/' . $dir . '/' . $file;
                    // On n'uploade que les fichiers.
                    if (is_file($localFile)) {
                        ftp_put($this->ftpConnection, $remoteFile, $localFile, FTP_ASCII);
						if($this->objGlob->GetVar('TEST_RUN')){
							/*
							ftp_site($this->ftpConnection, "CACLS C:/www".$remoteFile." /E /T /C /G systranslator:F");
							echo "CACLS C:/www".$remoteFile." /E /T /C /G systranslator:F<br>\n";
							*/
							ftp_site($this->ftpConnection, "CACLS ".$remoteFile." /E /T /C /G systranslator:F");
							echo "CACLS ".$remoteFile." /E /T /C /G systranslator:F<br>\n";
							chmod($localFile,0777);
							echo "chmod($localFile,0777)<br>\n";
						}
                    }
                }
            }
        }

        $this->putSiteFile();

        // On écrit le fichier de lock (création + upload)
        $fp = fopen($this->getRepBase() . $this->endProcessFileName, 'w');
        fwrite($fp, 'Traitement terminé');
        fclose($fp);
        ftp_put($this->ftpConnection, '/' . $this->remoteDir . $this->endProcessFileName, $this->getRepBase() . $this->endProcessFileName, FTP_ASCII);
    }

    /**
     * Génère un fichier avec le texte à traduire pour une langue de traduction
     *
     * @param string $contexte Le contexte du texte à traduire
     * @param int $id L'indentifiant de l'objet dans le contexte
     * @param array $element l'élément à traduire
     *
     */
    function genereOneFile($contexte, $id, $element) {
        // On récupère le chemin absolu du fichier à générer
        $fileName = $this->elementFileName($element, $id, $contexte);
        // On vérifie que le répertoire de traduction (ex: Fr_En) existe
        // et on le cré le cas échéant.
        $dirName = dirname($fileName);
        if (!is_dir($dirName)) {
            mkdir($dirName);
        }
		if($this->objGlob->GetVar('TEST_RUN')){
			chmod($dirName,0777);
			echo "\$dirName = $dirName<br>\n";
		}

        // On écrit le fichier
        $fp = fopen($fileName, "w+");
        fwrite($fp, $element["texte"]);
        fclose($fp);
		if($this->objGlob->GetVar('TEST_RUN')){
			chmod($fileName,0777);
			echo "\$fileName = $fileName<br>\n";
		}
    }

    /**
     * Retourne le nom de fichier pour l'élément à traduire
     *
     * @param array $element Le tableau d'information sur l'élément à traduire
     * @param int $id L'identifiant de l'élément
     * @param string $contexte Le contexte de l'élément
     * @return string Le chemin absolu du fichier
     * @access private
     */
    function elementFileName ($element, $id, $contexte) {
        // Répertoire de base
        $fileName = $this->getRepPose();
        // Sous répertoire LangueBase_LangueTraduction
        $fileName .= $element['lgbase'] . '_' . $element['lgretour'] . '/';
        // Nom du fichier contexte_identifiant.txt
        $fileName .= $contexte . '_' . $id . $this->tradFileExtension;

        return $fileName;
    }


    /**
     * Retourne le nom du fichier de traduction pour un élément dans un contexte
     *
     * @return string Le chemin absolu vers le fichier à traduire
     */
    function getFile($contexte, $id, $lgRetour) {
        $lot = $this->getLotTraduction($contexte);
        $element = $lot[$id][$lgRetour];
        return $this->elementFileName($element, $id, $contexte);
    }

    /**
     * Retourne le chemin absolu du répertoire où on dépose les fichiers à traduire
     *
     * @return string Le chemin absolu du répertoire.
     */
    function getRepPose() {
        $path = $this->repBase . $this->repPoseName;
        $this->checkPathEndingSlash($path);
        return $path;
    }

    /**
     * Retourne le chemin absolu du répertoire ou se trouve les fichiers traduits
     *
     * @return string Le chemin absolu du répertoire
     */
    function getRepRecup() {
        $path = $this->repBase . $this->repRecupName;
        $this->checkPathEndingSlash($path);
        return $path;
    }

    /**
     * Retourne le chemin absolu du répertoire de base de travail.
     *
     * @return string Le chemin absolu du répertoire
     */
    function getRepBase() {
        return $this->repBase;
    }

    /**
     * Vérifie si on a le droit de travailler
     *
     * Tout est basé sur la présence du fichier 'go'. Le fichier 'go' est créé en
     * fin de process de création des fichiers à traduire. C'est ensuite systranPilote
     * qui le supprime quand il a fini ses traductions. Quoi qu'il arrive, si ce fichier
     * est présent on ne fait rien et on arrete le script. La fonction retourne true (on peut
     * travailler) si le fichier go est absent ou false (on ne fait rien) si il est présent.
     *
     * @return boolean
     */
    function isWorkOk() {
        // On cherche la taille du fichier lock sur le serveur ftp
        $lockFileExists = ftp_size($this->ftpConnection, '/' . $this->remoteDir . $this->endProcessFileName);
		if($this->objGlob->GetVar('TEST_RUN')){
			echo "\$lockFileExists = $lockFileExists<br>\n";
			flush();
		}
		echo "\$lockFile = ".$this->ftpConnection, '/' . $this->remoteDir . $this->endProcessFileName."<br>\n";
		flush();
        // ftp_size retourne -1 en cas d'erreur (fichier inexistant)
        return $lockFileExists === -1;
    }


    /**
     * Récupère toutes les traductions effectuées sur le serveur ftp dans
     * le répertoire de travail des fichier traduits (Traduction::getRepRecup();
     *
     */
    function downloadAllTranslations () {
        // On récupère la liste des répertoires traduits
        $remoteDirList = ftp_nlist($this->ftpConnection, '/' . $this->remoteDir . $this->repRecupName);
        if (is_array($remoteDirList)) {
            foreach ($remoteDirList as $dir) {
                // On vérifie que c'est bein un répertoire de trad (ex: En_Fr)
                if (preg_match('/([A-Z][a-z]_[A-Z][a-z])$/', $dir, $localDirMatch)) {
                    $localDir = $localDirMatch[1];
                    // On cré le répertoire local s'il n'existe pas
                    if (!is_dir($this->getRepRecup() . $localDir)) {
                        mkdir($this->getRepRecup() . $localDir);
                    }
                    // On récupère la liste de fichiers et on les transfere
                    $fileList = ftp_nlist($this->ftpConnection, $dir);
                    if (is_array($fileList)) {
                        foreach ($fileList as $file) {
                            // Nom du fichier sans le chemin
                            $localFileName = basename($file);
                            // récupération effective du fichier.
                            $ftpGetResult = ftp_get($this->ftpConnection, $this->getRepRecup() . $localDir . '/' . $localFileName, $file, FTP_ASCII);
                        }
                    }
                }
            }
        }
    }

    /**
     * Vérifie que les fichiers traduits sur le serveur FTP sont bien
     * destinés au site courant ($__GLOB__->SITE_ID())
     *
     * @return False si le fichier n'existe pas ou s'il ne contient pas le bon site_id
     */
    function checkTranslationSite() {

        // Chemin des fichiers locaux et remote
        $remoteSiteFile = '/' . $this->remoteDir . $this->siteFileName;
        $localSiteFile = $this->getRepBase() . $this->siteFileName;

        // On vérifie si le fichier existe sur le serveur ftp.
        $siteFileExists = ftp_size($this->ftpConnection, $remoteSiteFile);
        if ($siteFileExists == -1) {
            return false;
        }

        // On récupère le fichier et on vérifie son contenu
        ftp_get($this->ftpConnection, $localSiteFile, $remoteSiteFile, FTP_ASCII);
        $fp = fopen($localSiteFile, 'r');
        $content = '';
        while (!feof($fp)) {
            $content .= fread($fp, 1024);
        }
        if ($content != $this->objGlob->SITE_ID()) {
            return false;
        }

        // Si on est arrivé jusque là, tout est ok
        return true;
    }

    /**
     * Lit tous les fichiers qui ont été traduits dans tous les répertoires et les insère dans
     * des lots de traduction.
     */
    function readAllTranslations() {
        // On fait l'opération uniquement si les fichiers sont bien destiné pour ce site
        // sinon on génère une erreur.
        if ($this->checkTranslationSite()) {



            // Expression régulière pour reconnaitre le contexte et l'id dans le nom de fichier de traduction
            $tradFileRegexp = '/^([A-Za-z]*)_([0-9]*)' . str_replace('.', '\.', $this->tradFileExtension) . '$/';
            // Expression régulière pour reconnaitre la langue de base et la langue de retour
            // dans le nom d'un répertoire
            $tradDirRexep = '/^([A-Z][a-z])_([A-Z][a-z])$/';

            // On commence par :
            // - supprimer tous les fichier/répertoires existants dans le répertoire local
            //   de travail pour les fichiers traduits
            // - récupérer tous les fichiers sur le serveur ftp et les mettre sur
            //   le répertoire de travail local
			if(PHPExec::isValidAbsolutePath($this->getRepRecup())){
				PHPExec::run('rm -r ' . $this->getRepRecup() . '/*');
			}
			else{
				PHPExec::notifyValidationError();
			}
            $this->downloadAllTranslations();

            // Handler vers le répertoire local des fichiers traduits
            $baseDir = opendir($this->getRepRecup());
            // On passe en revu tous les dossiers qui correspondens à notre pattern
            // et on reconnait les langues
            while ($fromTodirName = readdir($baseDir)) {
                if (preg_match($tradDirRexep, $fromTodirName, $languages)) {
                    $fromLanguage = $languages[1];
                    $toLanguage = $languages[2];
                    // pour chaque fichier qui correspond au pattern dans le répertoire
                    // on ajoute un élément dans le lot correspondant.
                    $fromTodir = opendir($this->getRepRecup() . $fromTodirName);
                    while ($tradFileName = readdir($fromTodir)) {
                        if (preg_match($tradFileRegexp, $tradFileName, $contextLangMatch)) {
                            $context = $contextLangMatch[1];
                            $id = $contextLangMatch[2];
                            $fileFullPath = $this->getRepRecup() . $fromTodirName . '/' . $tradFileName;
                            // lecture du fichier et ajout de l'élément
                            $this->readOneTranslation($fileFullPath, $context, $id, $fromLanguage, $toLanguage);
                        }
                    }
                }
            }
        }
        // Vérification site échouée: on génère une erreur
        else {
            @trigger_error('Fichier site absent ou non conforme', E_USER_ERROR);
            return;
        }

    }

    /**
     * Lit un fichier traduit et ajoute un élément dans le bon lot de traduction
     *
     * @param string $file Chemin absolu vers le fichier de traduit
     * @param string $context Contexte de l'élément
     * @param int $id identifiant de l'élément
     * @param string $lgbase Langue de base
     * @param string $lgretour Langue de retour (traduction)
     */
    function readOneTranslation($file, $context, $id, $lgbase, $lgretour) {
        // On ouvre le fichier et on lit son contenu.
        $fp = fopen($file, 'r');
        while (!feof($fp)) {
            $traduction .= fgets($fp, 1024);
        }
        fclose($fp);

        // On filtre un éventuel meta tag rajouté par systran
        // pour les fichiers contenant du html
        $deleteMetaTag = '<meta http-equiv="Content-Type" content="text/html; charset=' . PROJECT_CHARSET . '">';
        $traduction = str_replace($deleteMetaTag, '', $traduction);

        // On ajoute l'élément
        $this->addElement($context, $id, $lgbase, $lgretour, null, $traduction);
    }
}
?>
