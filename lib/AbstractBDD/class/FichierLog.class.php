<?php

/**
 * Cette classe regroupe l'ensemble des methodes permettant de manipuler
 * le fichier log
 */

require_once Application::getPathBeginning() . '/lib/AbstractBDD/parametres.php';
require_once Application::getPathBeginning() . '/lib/AbstractBDD/class/Fichier.class.php';

class FichierLog {

    //Requêtes errônés
	var $liRequete;

	//Type d'erreur
	var $liTypeErreur;

	//date d'execution
	var $dtExecRequete;

	//heure execution
	var $hrExecRequete;

	//Nom du fichier correspondant à l'erreur
	var $liScript;

	//Type d'accés
	var $liTypeAcces;

	//Chemin d'accées au fichier log
	var $liCheminAcces = "";

	//Nom du fichier log
	var $liNomFichierLog = "popFactory.log";

	//contexte d'ewxecution de la requete
	var $liContexte;

	//constructeur
	function FichierLog() {}

	//Les méthodes set
	function setLiRequete($li_requete) {
		$this->liRequete = $li_requete;
	}

	function setLiTypeErreur($li_type_erreur) {
		$this->liTypeErreur = $li_type_erreur;
	}
	function setDtExecRequete($dt_exec_requete)	{
		$this->dtExecRequete = $dt_exec_requete;
	}

	function setHrExecRequete($hr_exec_requete)	{
		$this->hrExecRequete = $hr_exec_requete;
	}
	function setLiScript($li_script) {
		$this->liScript = $li_script;
	}
	function setLiTypeAcces($li_type_acces)	{
		$this->liTypeAcces = $li_type_acces;
	}
	function setLiCheminAcces($li_chemin_acces)	{
		$this->liCheminAcces = $li_chemin_acces;
	}

	function setLiNomFichierLog($fichier) {
		$this->liNomFichierLog = $fichier;
	}

	/*
	 * modifie le parametre LiContexte
	 *
	 * @param string $contexte
	 */
	function setLiContexte($contexte){
	    $this->liContexte = $contexte;
	}

	/**
	 * accesseur à LiContexte
	 *
	 * @return contexte
	 */
	function getLiContexte(){
	    return $this->liContexte;
	}

	//Les méthodes get
	function getLiRequete()	{
		return $this->liRequete;
	}

	function getLiTypeErreur() {
		return $this->liTypeErreur;
	}

	function getDtExecRequete()	{
		return $this->dtExecRequete;
	}

	function getHrExecRequete()	{
		return $this->hrExecRequete;
	}

	function getLiScript() {
		return $this->liScript;
	}

	function getLiTypeAcces() {
		return $this->liTypeAcces;
	}

	function getLiCheminAcces() {
		return $this->liCheminAcces;
	}

	function getLiNomFichierLog() {
		return $this->liNomFichierLog;
	}


	/**
	  * Méthodes pour écrire dans un fichier log
	  * @param fichier c'est le nom du fichier log
	  * @param typeErreur: c'est le type de l'erreur
	  * @param dtErreur: c'est la date d'erreur
	  * @param hrErreur: heure de l'erreur
	  * @param typeAcces: type d'accés(Lecture ou Ecriture) selon la requete
	  * @param requete: c'est la requete erronée
	  * @param nomScript: c'est la nom du fichier ou script qui produit l'erreur
	  * Description : avant de faire écrire dans un fichier, il faut chercher une ligne pour une date et une heure
	  * Si cette ligne existe déjà, on modifie tous simplement , sinon on ajoute
	  */
	function ecrireFichierLog($fichier, $typeErreur, $dtErreur, $hrErreur, $typeAcces=" ", $requete, $nomScript, $postLogResult=0, $postCroise=0, $postParcoursServeurs=0, $postFlush=0, $etat="Invalide",$modeAcces="0", $priorite, $typeRes="erreur", $contexte) {

		$monLogger = new LogManager();
		$monLogger->setLogMsgBrut(true);

		$this->liRequete = $requete;
		$this->liTypeErreur = $typeErreur;
		$this->dtExecRequete = $dtErreur;
		$this->hrExecRequete = $hrErreur;
		$this->liScript = $nomScript;
		$this->liTypeAcces = $typeAcces;
		$this->liContexte = $contexte;


		//le Niveau de la log : on fixera par WARNING
		$le_niveau_de_log	= "WARNING";
		$nbTentative = 0;

		//on ouvre le fichier et on prendra le nombre de tentative
		//On prend ici le nombre des tentatives max de l'envoi mail
		$fichier = new Fichier();
		//$nomFichier = $this->getLiCheminAcces() .$fichier;

		//lire les contenus du fichier de parametres
		$tentative = "";

		//
		if ($this->dtExecRequete != "" && $this->hrExecRequete != "" && $this->liTypeErreur != "" && $this->liRequete != "") {
		    $message = $this->dtExecRequete . "&&&" .$this->hrExecRequete . "&&&" .$this->liTypeErreur . "&&&" .$this->liTypeAcces."&&&" . $this->liRequete."&&&".$this->liScript ."&&&" .$postLogResult."&&&".$postCroise ."&&&" .$postParcoursServeurs ."&&&".$postFlush."&&&".$etat ."&&&".$nbTentative ."&&&".$modeAcces ."&&&".$priorite ."&&&".$typeRes ."&&&".$this->liContexte;
		}
		else{
			$message = "";
		}

		$message = preg_replace("/[\n\r]+/"," ",$message);

		$i = 0;
		//lire les contenus du fichier de parametres
		$tabConf = $fichier->lireFichier("admin.conf", "/home/dirind/www/".Application::getSiteName()."/lib/AbstractBDD/");
		for ($j = 0; $j < count($tabConf)-1; $j++) {
			$arrConf = explode("=",$tabConf[$j]);
			if (trim($arrConf[0]) == "nbtentative") $nbTentativeMax = trim($arrConf[1]);
			else if (trim($arrConf[0]) == "delai") $nbDelaiEnvoiMax = trim($arrConf[1]);
		}

		//On prend le fichier
		$nomFichier = $this->getLiCheminAcces().$this->getLiNomFichierLog();

		//on logue si le message n'est pas vide et que l'url demandée n'est pas en diXX
		if ($message != "" && !preg_match("/http:\/\/".Application::getSiteId()."[0-9]{1,2}/",$this->liScript)){
		    $monLogger->log($message."\n", $le_niveau_de_log, $nomFichier);
		}
	}

	/**
	 * Chercher le nombre des tentatives
	 */
	function chercherTentative($message, $nomFichier) {

		$nbTentative = 0;
		$lines = file ($nomFichier);
		foreach ($lines as $line_num => $line) {
			if (trim($line) == trim($message)) {
				$nbTentative++;
			}
		}

		return $nbTentative;
	}


	/**
	 * Fonction pour ecrire dans un fichier texte
	*/
	function ecrireLog($nomFichier,$message) {

		//recuperer les nom total du fichier
		$fichier = $nomFichier;

		if (!$handle = fopen($fichier, "a")) {
		    echo "Impossible d'ouvrir le fichier " .$fichier . "<br />";
			exit;
		}

		// Ecrivons quelque chose dans notre fichier.
		if (fwrite($handle, $message."\n") === FALSE) {
		    echo "Impossible d'écrire dans le fichier ($fichier)";
			exit;
		}

		//on ferme le fichier
		fclose($handle);
	}


	/**
	  * Fonction permettant de lire les contenus du fichier log
	  * @param file : le nom du fichier à lire
	  */
	function lireFichierLog($file) {

		//nom du fichier
		$nomFichier = $this->getLiCheminAcces() . $file;

		//Test si cette fichier peut être lire
		if (is_readable($nomFichier)) {
			if (!$handle = fopen($nomFichier, "r")) {
					echo "Impossible d'ouvrir le fichier " .$nomFichier . "<br />";
					exit;
			}

			//Lecture des contenus de fichier
			while (!feof ($handle)) {
				$buffer = fgets($handle, 4096);
				echo $buffer;
			}

			//Fermer ce fichier
			fclose ($handle);
		}
	}

	/**
	  * Méthode pour la recherche en fonction d'un date précise dans un fichier log
	  * @param file : nom du fichier log
	  * @param dt_recherche : c'est la date de recherche
	  * @typeRecherche : c'est le type de recherche
	  * @afficheValid : afficher ou non les requetes valides
	  */
	function chercherDansFichierLog($file, $dtRecherche, $typeRecherche, $afficheValid=false) {

		//On ouvre ici le fichier
		$nomFichier = $this->getLiCheminAcces() . $file;
		//$nomFichier = $file;
		//on prend chaque ligne de cette fichier
		if (file_exists($nomFichier)) {
			$lines = file($nomFichier);
			$nbLigne = count($lines);
		}

		$typeRecherche = trim($typeRecherche);
		$typeRecherche = mb_strtolower($typeRecherche, PROJECT_CHARSET);

	    //Type verification, affiché les requetes valides,
		if ($typeRecherche == "verification" && $afficheValid) {
		    $liRecherche = "executable,invalide";
		}
		//Type verification, non affiché les requetes valides,
		else if ($typeRecherche == "verification" && !$afficheValid) {
			$liRecherche = "invalide";
		}
		//Recherhe tous simplement des erreurs logs
		else if ($typeRecherche == "log") {
			$liRecherche = "invalide";
		}
		//afficher tous les resultats
		else {
			$liRecherche = "executable,invalide";
		}

		//On cherche en fonction de la date
		$j = -1;
		for ($i = 0; $i < $nbLigne ; $i++) {

			//On cherche la date dt dans cette ligne
			$tbLigne = explode("&&&",$lines[$i]);

			//on trouve la ligne correspondant à cette date
			if (trim($tbLigne[0]) == trim($dtRecherche)) {
				//On trouve ici la ligne correspondant au date de recherche
				//On doit verifier si cette une verification

				$typeErreur = trim($tbLigne[10]);
				$typeErreur = mb_strtolower($typeErreur, PROJECT_CHARSET);

				$etat = trim($tbLigne[10]);
				$etat = mb_strtolower($etat, PROJECT_CHARSET);

				if (preg_match("/".$etat."/i", $liRecherche)) {
					//echo "ligne [ ".$i ."] = ".$lines[$i] ."<br />";
					$arrRecherche = explode(",",$liRecherche);

					for ($k = 0; $k < count($arrRecherche); $k++) {
						if ($etat == $arrRecherche[$k]) {
							$logFile = new FichierLog();
							//echo "$k";
							$logFile->setDtExecRequete($tbLigne[0]);
							$logFile->setHrExecRequete($tbLigne[1]);
							$logFile->setLiTypeErreur($tbLigne[2]);
							$logFile->setLiTypeAcces($tbLigne[3]);
							$logFile->setLiRequete($tbLigne[4]);
							$logFile->setLiScript($tbLigne[5]);
							$logFile->setLiContexte($tbLigne[15]);
							$tabObjetLog[$i] = $logFile;
						}
						else continue;
					}
				}

			}
		}

		return $tabObjetLog;
	}

	/**
		* fonction permettant de supprimer une ligne de fichier dans un fichier :log
		* Principe: on devra copier les contenus de cette fichier dans un autre fichier
		* tant que la condition n'est pas verifiée, on copie, par contre si verifié, on supprimera cette ligne
		* quand on a fini, on devra copier le contenu de cette fichier dans le fichier originale,
		* puis de supprimer cette fichier temporaire
	  */
	  function deleteLigne($file, $dt_recherche, $index) {

		$nomFichier = $this->getLiCheminAcces() . $file;
		//on prend chaque ligne de cette fichier
		if (file_exists($nomFichier)) {
			$lines = file($nomFichier);
			$nbLigne = count($lines);
		}

		$j = -1;
		for ($i = 0; $i < $nbLigne ; $i++) {

			//On cherche la date dt dans cette ligne
			$tbLigne = explode("&&&",$lines[$i]);
			if (trim($tbLigne[0]) == trim($dt_recherche)) {
				$j++;
				if ($j != $index) {

					//On copie les lignes correspondant mais supprime autres lignes
					$ligne .= $lines[$i];
				}
			}
	    	else{
   			    $ligne .= $lines[$i];
			}
		}

		//on ouvre le fichier popfactory
		if (!$handles = fopen($nomFichier, "w")) {
			echo "Impossible d'ouvrir le fichier " .$nomFichier . "<br />";
			exit;
		}

		if (fwrite($handles, $ligne) === FALSE) {
			echo "Impossible d'écrire dans le fichier ($fichier)";
			exit;
		}

		fclose($handles);
	}

	  /**
	  * Méthode qui permet de concaténer tous les fichiers passes en arguments.
	  * Le premier fichier est le fichier de destination.
	  * Tous les suivants seront recopies dans le premier.
	  * Le nombre de parametres est libre (au moins deux)
	  * @param dest : le fichier destination
	  * @param origines : un ou plusieurs fichier à concaténer à la destination dest.
	  */
	  function concatf($dest , $origines) {
			$dossier = dirname($dest);
			if ($dossier == ""){
				$dossier = "./";
			}
			if (!is_writable($dossier)) {
				return 0;
			}
			// pas de verification que le fichier existe...
			copy($origines, $dest);
			// attention, ne pas utiliser http:// et ftp avec le premier fichier.
			$total = filesize($origines);
			$fp = fopen($dest, "w+");
			for($i=1; $i< func_num_args(); $i++) {
				$file = func_get_arg($i);
				if (preg_match("/^http:\/\//", $file) || preg_match("/^http:\/\//i", $file)
						|| (is_file($file) && is_readable($file))){
					$fichier = file($file);
					$total += fwrite($fp, implode("", $fichier));
				}
			}
			return $total;
		}



		/**
			Fonction qui retourne une ligne definit par un index
		*/
		 function prendreRequeteIndex($file, $dt_recherche, $index) {

		//Nom du fichier
		$nomFichier = $this->getLiCheminAcces() . $file;
		$tabObjetLog = array();

		//Compteur de ligne de fichier correspondant au recherche
		$i = 0;

		//Est ce que les contenus du fichier peut être lire
		if (!$handle = fopen($nomFichier, "r")) {
					echo "Impossible d'ouvrir le fichier " .$nomFichier . "<br />";
					exit;
		}

		//Lecture des contenus de fichier
		while (!feof ($handle)) {

				//Comparaison des dates de recherches pour chaque ligne de fichier
				$buffer = fgets($handle, 4096);

				$message = $buffer;
				//on sépare chaque ligne par &&&
				$arrLog = explode("&&&",$buffer);
				if ($arrLog[0] == $dt_recherche) {
					if ($i == $index) {
						//$ligne = $arrLog[4];//dans le tableau de fichier
						$ligne = $buffer;
					}
					$i++;
				}
		    }//fin while

		//Fermer ce fichier
		fclose ($handle);

		//$ligne : cette variable représente la requete
		return $ligne;
	}


	/**
	  * fonction pour envoyer des mails en utilisant le logManager
	  */
	function envoyerMail() {

		//Envoie des mails
		$path_to_environnement = "/home/dirind/www/".Application::getSiteName()."/lib/LogManager";
		$environnement = $_SERVER["PATH"]. ";".$path_to_environnement;
		$niveau_d_alerte = "WARNING";

		$timestamp_debut_periode = 1;

		$command = "php ".$path_to_environnement."/envoiMailDiffere.php " . $environnement . " ". $path_to_environnement . " " . $timestamp_debut_periode . " ".$niveau_d_alerte;

		//Execution de command d'envoi de mail
		//exec($command);
	}


}
?>
