<?php

/**
 * Cette classe est utilisée pour analyser la chaîne de requete(sans avoir exécuter)
 * Elle est utilisée pour verifier si cette requete est exécutable ou non
 * , ou s'il y a des problèmes(ex : requete croisée) si on execute cette requête
 * puis on identifie si le mode d'acces est : SQLWrite ou SQLRead
 */
require_once Application::getPathBeginning() . '/lib/AbstractBDD/class/Tag.class.php';
require_once Application::getPathBeginning() . '/lib/AbstractBDD/class/AbstractBddXMLParser.class.php';
require_once Application::getPathBeginning() . '/lib/AbstractBDD/class/FichierLog.class.php';
require_once Application::getPathBeginning() . '/restricted/lib/LibString.class.php';

ini_set("max_execution_time","0");
ini_set("max_input_time","0");

class TestRequete {

  /**
  * Variable permettant de vérifier si une requête dans la liste de requêtes
  * est valide ou non
  */
   var $tabEtat;

  /**
  * Objet permettant de logguer les évenement lors de l'analyse des requetes
  */
   var $log;

  /**
   * Objet permettant de logguer les évenement lors de l'exécution de requête
   */
   var $logErreurSql;

  /**
  * variable permettant de stocker les resultats d'execution d'une requete
  */
    var $results;


  /**
  * variable permettant de stocker la liste des serveurs
  */
    var $listServer;

    /**
     * fichier de configuration xml
     */
    var $configFile;

    /**
     * est-ce qu'on logue tout ou que les erreurs
     */
    var $logAll;

    //tableau des fichiers de log
    var $arrLog;

    //chemin d'acces aux fichiers de configuration des tables
    var $baseConfigFile;

    //host des serveurs sql
    var $tabHostsSql;

    //param de connexion a la base de données
    var $userBdd;
    var $pwdBdd;

    //execute-t-on les requetes ou juste log
    var $exeQuery;

    //connexion au serveur (pour els cas ou on a besoin de garder la meme connexion pour plusieurs requetes)
    var $bddConnexion;

    var $bdd;

    var $selectedSrv;

    var $prefixeBDD;

    private $toReconnect = false;
    /**
     * infos sur le script appelant
     * pour mettre dans les logs en cas d'erreur
     */
    var $infoScript;

    /**
     * Script info that can be seen in the sql comment
     * of the show processlist query
     */
	var $sqlDebugScriptInfo;

    /**
      * Constructeur de la classe TestSimple
      * on met config.xml par defaut mais modifier si besoin
      */
    function TestRequete() {
        $this->configFile = "config.xml";
        $this->logAll = false; //par defaut on ne logue que les erreurs

        include Application::getPathBeginning() . '/lib/AbstractBDD/configServeurs.inc.php';
        $this->tabHostsSql = $tabServeurs;

        //infos sur le script
        if($_SERVER["SCRIPT_URI"]){

            //1. on recupere les param en GET
            $urlTmp = $_SERVER["REQUEST_URI"];
            $urlTraite = preg_replace("/[^\?]+\?/","",$urlTmp);

            if($urlTraite == $urlTmp){
                $this->infoScript = $_SERVER["SCRIPT_URI"];
            }
            else{
                $this->infoScript = $_SERVER["SCRIPT_URI"]."?".$urlTraite;
            }

            $this->sqlDebugScriptInfo = $this->infoScript;

            //2. on recupere les param en POST (quand on recrit l'url avec les param
            //post ecrits tels des param get on les prefixe par _P_ pour repérer qu'ils ont
            //été passés en POST
            foreach ($_POST as $nomParam => $valParam) {
                if(!preg_match("/\?/",$this->infoScript)){
                    $this->infoScript .= "?";
                }

                if (TRUE === is_array($valParam)) {
                    foreach ($valParam as $valueValParam) {
                        $this->infoScript .= "_P_" . $nomParam . "[]=" . $valueValParam;
                    }
                } else {
                    $this->infoScript .= "_P_" . $nomParam . "=" . $valParam;
                }
            }
        }
        else{
            $this->infoScript = implode(" ", $_SERVER["argv"]);
        }
    }

    /**
     * modifie la valeur de l'attribut exeQuery
     * @param boolean $execute execute-t-on les requetes oui/non ?
     */
    function setExeQuery($execute){
        $this->exeQuery = $execute;
    }

    /**
     * permet de changer les parametres de connexions
     *
     * @param string id du site sur lequel on veut se connecter
     */
    function setTabHosts($idSite){
        $this->tabHostsSql = array();
        include('/home/dirind/www/'.Application::getSiteName().'/lib/AbstractBDD/configServeurs.inc.php');
        $this->tabHostsSql = $tabServeurs;
        //on change aussi le chemin aux fichiers de config
        $this->setBaseConfigFile('/home/dirind/www/'.Application::getSiteName().'/lib/AbstractBDD/configBase_'.$idSite.'/');
    }

    /**
     * accesseur de l'attribut exeQuery
     * @return bool valeur de l'atrtribut exeQuery
     */
    function getExeQuery(){
        return $this->exeQuery;
    }

    /**
     * affectation des params de connexion a la base de données
     * @param string $usr login de connexion
     * @param string $pwd mdp de connexion
     */
    function setParamConnexion($usr,$pwd){
        $this->userBdd = $usr;
        $this->pwdBdd = $pwd;
    }

    /**
     * afectation d'une nouvelle valeur a $configFile
     * @param string $file = chemin du fichier de config
     */
    function setConfigFile($file){
        $this->configFile = $file;
    }

    /**
     * accesseur a configFile
     * @return string = chelmin du fichier de config XML
     */
    function getConfigFile(){
        return $this->configFile;
    }

	/**
     * afectation d'une nouvelle valeur a $configFile
     * @param string $chemin = chemin du repertoire contenat les fichiers de config
     */
    function setBaseConfigFile($chemin){
        $this->baseConfigFile = $chemin;
    }

    /**
     * accesseur a configFile
     * @return string = chelmin du repertoire contenant les ficheirs de configuration
     */
    function getBaseConfigFile(){
        return $this->baseConfigFile;
    }

	/**
    * Méthode permettant d'affecter une nouvelle valeur à la variable tabEtat
    * @param tableau : la nouvelle valeur
    * @return void
    */
    function setTabEtat($tableau) {
    	$this->tabEtat = $tableau;
    }

    /**
    * Méthode permettant de récuperer la veleur de la variable tabEtat
    * @return la valeur actuelle de la variable tabEtat
    */
    function getTabEtat() {
    	return $this->tabEtat;
    }

	/**
    * Cette méthode permet d'affecter une nouvelle valeur à la variable log
    * @param string nom : nom du log a  modifier
    * @param FichierLog arg : la nouvelle valeur
    * @return void
    */
    function setLog($nom,$arg) {
    	$this->arrLog[$nom] = $arg;
    }


    /**
    * Méthode qui permet de récuperer la valeur de la variable log
    *
    * @param string nom du log a retourner
    * @return FichierLog la valeur de la variable log
    */
    function getLog($nom) {
    	return $this->arrLog[$nom];
  	}

	/**
	  * méthodes pour prendres des resultats
	*/
	 function setResults($arg) {
    	$this->results = $arg;
    }

    /**
    * Méthode qui permet de récuperer la valeur de la variable log
    * @return la valeur de la variable log
    */
    function getResults() {
    	return $this->results;
  	}
	/**
	* Méthode permettant d'affecter l'attribue listServer de cette classe
	* @param list : valeur à affecter à l'attribut listServer
	*/
	function setListServer($list) {
		$this->listServer = $list;
	}

	/**
	  * Méthode qui permet de récuperer la valeur de l'attribut listServer de cette classe
	  * @return tableau contenant la liste de serveur disponible
	  */
	function getListServer() {
		return $this->listServer;
	}

	/**
	 * renvoi la valeur de logAll
	 * return boolean
	 */
	function getLogAll(){
	    return $this->logAll;
	}

	/**
	 * modifie la valeur de logAll
	 * @param boolean valLogAll
	 */
	function setLogAll($valLogAll){
	    $this->logAll = $valLogAll;
	}

	function getSelectedSrv(){
	    return $this->selectedSrv;
	}

	function getBdd(){
	    return $this->bdd;
	}

	function getBddConnexion(){
		return $this->bddConnexion;
	}

	function setToReconnect($set=false){
		$this->toReconnect = $set;
	}
	function getToReconnect(){
		$ret = $this->toReconnect;
		$this->toReconnect = false;
		return $ret;
	}
	/**
	 * on nettoie la requete fournie
	 * tout ce qui est valeur des champs ne nous interesse pas vraiment
	 *
	 * @param string
	 *
	 * @return string
	 */
	function preTraitement($chaineRequete){

		//don't modify the query if it's a SHOW TABLE query
		if(!preg_match("/^SHOW TABLE/i",$chaineRequete)){
		    $nbMax = mb_strlen($chaineRequete, PROJECT_CHARSET);
		    $ouverture = "NON";
		    $lettrePrecedente = "";
		    $chaineFinale = "";
		    for($i=0;$i<$nbMax;$i++){
		        $lettre = $chaineRequete[$i];
		        if($ouverture == "NON" && $lettre != $ouverture && $lettre != "'" && $lettre != "\""){
		            $chaineFinale .= $lettre;
		        }
		        else if(($lettre == "\"" || $lettre == "'") && $ouverture == "NON"){ //on ouvre une chaine 'xxx' ou "xxx"
		            $ouverture = $lettre;
		        }
		        else if($ouverture!="NON" && $lettre == $ouverture && $lettrePrecedente != "\\"){ //on ferme une chaine
		            $ouverture = "NON";
		        }
		        $lettrePrecedente = $lettre;
		    }
		    $findChar = array("\r\n", "\n", "\r", "\t");

		    $chaineFinale = preg_replace("/NOW\(\)/i","",$chaineFinale);
		    $chaineFinale = str_replace($findChar," ",$chaineFinale);
		    $chaineFinale = preg_replace("/\s{2,}/"," ",$chaineFinale);
		    $chaineFinale = ltrim($chaineFinale);
		}
		else{
			$chaineFinale = $chaineRequete;
		}


	    return $chaineFinale;
	}

	/**
	 * retire les données entre parenthese qui ne servent a rien
	 *
	 * @param string $chaineRequete
	 * @return string
	 */
	function traitementParentheses($chaineRequete){

	    $chaineRequete = preg_replace("/\(\s?SELECT/i","§§SELECT",$chaineRequete);
	    $chaineRequete = preg_replace("/\JOIN\s?\(/i","JOIN §§",$chaineRequete);

	    $ouverture = 0;
        $nbMax = mb_strlen($chaineRequete, PROJECT_CHARSET);
        $chaineFinale = "";
        for($i=0;$i<$nbMax;$i++){
	        $lettre = $chaineRequete[$i];
            if($ouverture == 0 && $lettre != "("){
	            $chaineFinale .= $lettre;
	        }
	        if($lettre == "("){
	            $ouverture++;
	            $chaineFinale .= " ";
	        }
	        else if($lettre == ")"){
	            if($ouverture > 0){
    	            $ouverture--;
	            }
	        }
        }

        $chaineFinale = preg_replace("/§§SELECT/","SELECT",$chaineFinale);
        $chaineFinale = preg_replace("/JOIN §§/","JOIN ",$chaineFinale);
        return $chaineFinale;
	}

	/**
	 *
	 * Analyse de la requete
	 * pour recuperer le/les serveurs concernés par la requete
	 * selon le contexte d'execution
	 *
	 * si des problemes sont rencontrés on ecrit la requete et l'erreur dans un fichier de log
	 *
	 * @param string $chaineRequetes : la chaine de requete(s) a analyser/executer
	 * @param string contexte : le contexte d'execution de la requete ADMIN OU WWW
	 * @param string $srv : serveur sur lequel on veut forcer l'envoi de la requete
	 * @param string $bdd : base de données a selectionner (cas ou on force le choix du serveur donc pas d'analyse)
	 * @param string $modeAcces : mode d'acces de la requete (cas ou on force le choix du serveur donc pas d'analyse)
	 *
     */
    function testerChaineRequete($chaineRequetes, $contexte,$srv="",$bdd="",$modeAcces="SQLREAD",$site="") {
        //la chaine est vide on n'anlyse pas
        if(!$chaineRequetes){
            return 0;
        }

        $chaineRequetes = trim($chaineRequetes);
        $priorite = 0;

        //on regarde si on nous dit ou jouer la requete
        //si on nous force un serveur pas la peine d'analyser la requete
        if($srv){
            $tabTmp = array($srv);
        }
        else{


	        $configFile = $this->getConfigFile();
			//Regarder cette requete s'il ne contient plus de ; il faut ajouter un à la fin
			if ($chaineRequetes[mb_strlen($chaineRequetes, PROJECT_CHARSET)-1] != ";"){
			    $chaineRequetes .= ";";
			}

			//Nom du fichier log
			$nomFichierLog = $this->arrLog["analyse"]->getLiNomFichierLog();

			//nom de la page
			//$arrPage = explode('/',$_SERVER['PHP_SELF']);
			//$nomPage = $arrPage[count($arrPage)-1];
			$nomPage = $_SERVER["PHP_SELF"];

	    	//j'ai pas de contexte je le calcule maintenant
			if(!$contexte){
	    		if(preg_match("/\/private\//",$nomPage) || preg_match("/\/restricted\//",$nomPage) || preg_match("/\/trad\//",$nomPage) || preg_match("/\/tests\//",$nomPage) || preg_match("/\/r\//",$nomPage)){
	    		    $contexte = "ADMIN";
	    		}
	    		else{
	    		    $contexte = "WWW";
	    		}
			}
			//Prendre la date du jour
			$dt = getdate();
			$date = sprintf("%02d/%02d/%04d",$dt["mday"],$dt["mon"],$dt["year"]);
			$heures = sprintf("%02d:%02d:%02d",$dt["hours"],$dt["minutes"],$dt["seconds"]);

			//Ordre à afficher dans la résultats
			//$ordre = array("premièr", "second", "trosième", "quatrième", "cinquième", "sixième", "septième", "huitième", "neuvième");

			//Cas d'une chaine de requete comportant plusieurs requêtes séparés par des virgules
			//on fait d'abord un traitement pour enlever tout ce qui ne nous interesse pas dans la requete
			$requeteTraitee = $this->preTraitement($chaineRequetes);
			$requeteTraitee = $this->traitementParentheses($requeteTraitee);
			$arrChaineRequete = explode(';',$requeteTraitee);

			$tabGlobalSrv = array();
			$nbRequete = 0;
			foreach($arrChaineRequete as $chaineRequete){

			    $chaineRequete = trim($chaineRequete);

			    if($chaineRequete){
				    //on recupere les tables concernées
				    $listeTables = $this->rechercherTable($chaineRequete);
			        $arrTable = explode(",",$listeTables);

    		        //mode d'accées
				    $modeAcces = $this->detecterModeAcces($chaineRequete);

					//Priorite de la table
					$prioriteTable = false;

					//on recupere les infos sur la table : serveur + priorite en une seule passe
					foreach($arrTable as $i => $laTable){

					    if($laTable != ""){
		    			    $infoTables = $this->recupereInfosConfigTable($laTable,$contexte,$modeAcces);
					    }
					    else{
					        $infoTables = array();
					    }

					    //on prend la priorité max des tables
					    if($infoTables["PRIORITE"] > $priorite){
		    				$priorite = $infoTables["PRIORITE"];
					    }

						$arrServeur[$i] = ($infoTables["SERVEUR"]) ? $infoTables["SERVEUR"] : 'SQLSite';

						//on ne prend l'info sur la base que si la table est pas prefixee
                        if(!isset($this->prefixeBDD[$laTable])){
                            $bdd = $infoTables["BDD"];
						}

						//Tableaux des serveurs
				        $tabServeurs[$i] = explode(",",$arrServeur[$i]);
				        foreach($tabServeurs[$i] as $srvTmp){
				            if($srvTmp){
		    		            $tabGlobalSrv[$i+$nbRequete][] = $srvTmp;
				            }
				        }

						if ($priorite > 1 && $priorite != "") {
							$prioriteTable = true;
							break;
						}
					}

				    $nbRequete++;

					//Type acces !Attention si plusieurs requetes dans la meme chaine on ne gardera que le dernier
	    			if (mb_strtoupper($modeAcces, PROJECT_CHARSET) == "SQLREAD") $typeAcces = "Lecture";
	    			else if (mb_strtoupper($modeAcces, PROJECT_CHARSET) == "SQLWRITE") $typeAcces = "Ecriture";
			    }
			}

			$tabTmp = $tabGlobalSrv[0];
			foreach($tabGlobalSrv as $listeSrv){
			    $tabTmp = array_intersect($tabTmp,$listeSrv);
			}
        }

        //toutes les tables etaient prefixées on prend la base principale
        if(!$bdd){
            $bdd = Application::getSiteId();
        }
        $this->bdd = $bdd;

        //si c'est une requete de suppression sur la table Produit je met dans un fichier de log
        //normalement plus de suppression non voulues donc on enleve ce log
        //if(preg_match("/DELETE/i",$chaineRequetes) && preg_match("/[\s\n\r\t]+Produit[\s\n\r\t]+/i",$chaineRequetes)){
            //$this->arrLog["annexe"]->ecrireFichierLog($this->arrLog["annexe"]->getLiNomFichierLog(), "DELETE de la table Produit", $date, $heures, $typeAcces, $chaineRequetes,  $this->infoScript, $postLogResult, $postCroise, $postParcoursServeurs, $postFlush, "Executable", $modeAcces, 0,"valid", $contexte);
        //}

		/*
		 * on va maintenant
		 * executer la requete si tout va bien
		 * loguer la requete en cas d'erreur
		 *
		 */
        $nbSrv = count($tabTmp);

        //pour le moment on met une securité
        //si aucun serveur trouvé je fais sur SQLSite
        if($nbSrv == 0){
            $tabTmp = array("SQLSite");
            $nbSrv = 1;

            if(!preg_match("/^SHOW\s(FULL\s)?TABLES/i", $chaineRequetes)){
            	//je logue quand meme le fait qu'il ait fallu que j'utilise celui par defaut
            	$this->arrLog["analyse"]->ecrireFichierLog($nomFichierLog, "UTILISATION SRV DEFAUT", $date, $heures, $typeAcces, $chaineRequetes, $this->infoScript, $postLogResult, $postCroise, $postParcoursServeurs, $postFlush, "Executable", $modeAcces, $priorite,"valid", $contexte);
            }
        }

		//on a un/des serveur(s) commun(s)
		if($nbSrv >= 1){

		    //si on est en lecture on choisi un des serveur au hasard
		    if(mb_strtoupper($modeAcces, PROJECT_CHARSET) == "SQLREAD"){
    		    $indice = rand(0,$nbSrv-1);
    		    $arrSrv = array($tabTmp[$indice]);
		    }
		    else{//on est en ecriture il faut le faire sur tous
		        $arrSrv = $tabTmp;
		    }

		    $this->selectedSrv = $arrSrv;

		    //on logue tout meme quand y a pas de probleme
		    if($this->logAll){
		        $this->arrLog["analyse"]->ecrireFichierLog($nomFichierLog, "REQUETE OK", $date, $heures, $typeAcces, $chaineRequetes,  $this->infoScript, $postLogResult, $postCroise, $postParcoursServeurs, $postFlush, "Executable", $modeAcces, $priorite,"valid", $contexte);
		    }

		    //si on demande a executer la requete
		    if($this->exeQuery){
		        $this->results = $this->executeQuery($chaineRequetes,$arrSrv,$bdd,$site);
		    }

		    $resultAnalyse = 1;
		}
		else{ //on n'avait pas de serveur en commun entre les différentes tables
		    $resultAnalyse = 0;
		    $this->arrLog["analyse"]->ecrireFichierLog($nomFichierLog, "PB CONFIG", $date, $heures, $typeAcces, $chaineRequetes,  $this->infoScript, $postLogResult, $postCroise, $postParcoursServeurs, $postFlush, "Executable", $modeAcces, $priorite,"valid", $contexte);
		}

		$this->prefixeBDD = array();
		return $resultAnalyse;
	}

	/**
	 * execute la requete sur le serveur sélectionné selon le contexte
	 * et dans la base associée*
	 *
	 * @param array $sql = la(les) requete a executer
	 * @param string $serveur = le serveur selectionné lors de l'analyse
	 * @param string $bdd = la base de données contenant les tables de la requetes
	 * @param string $site = on force la connexion a un serveur (un portail)
	 *
	 * @return le resultat de l'execution de la requete
	 */
	function executeQuery($sql,$serveur,$bdd,$site="",$keepConnexion=false){

	    if(!is_array($sql)){
	        $sql = array($sql);
	    }

	    //on prend les param du site choisi
	    if($site){
	        $this->setTabHosts($site);
	        $this->setParamConnexion($site,$this->pwdBdd);
	    }

	    $resSql = array();
	    $nbRequete = count($sql);
	    $dejaConnecte = false;
	    // get $toReconnect will reset it to false.
		$toReconnect = $this->getToReconnect();

	    if(!empty($this->bddConnexion) && !mysql_ping($this->bddConnexion)){
            	$toReconnect = true;
	    }

	    foreach($sql as $indice => $query){
	        $resSql[$indice] = false;
		    if(count($serveur) >= 1){
			    foreach($serveur as $srv){
			        //on etablie une connexion sur le serveur
			        if(!($dejaConnecte && $keepConnexion==true) || $toReconnect){
			        	if($toReconnect){
			        		// need to be closed
			        		mysql_close($this->bddConnexion);
			        	}
			            $addrSrv = $this->tabHostsSql[$srv];
			            $connexion = $this->connectToServer($addrSrv,$this->userBdd,$this->pwdBdd);
			            if(!$connexion){ //probleme de connexion on loggue
			                //date
		    	            $dt = getdate();
                			$date = sprintf("%02d/%02d/%04d",$dt["mday"],$dt["mon"],$dt["year"]);
                			$heures = sprintf("%02d:%02d:%02d",$dt["hours"],$dt["minutes"],$dt["seconds"]);

                			//script
                			$nomPage = $_SERVER["PHP_SELF"];
		    	            $this->arrLog["erreurSql"]->ecrireFichierLog($this->arrLog["erreurSql"]->getLiNomFichierLog(), "ERREUR CONNEXION: ", $date, $heures, implode(',',$serveur), $query,  $this->infoScript, 0 , 0, 0, 0, "Executable", implode(',',$serveur), 0,"erreur", $bdd);
			            }
    				    $dejaConnecte = true;
						$this->bddConnexion = $connexion;
			        }


		    	    //on selection la base de données
		    	    $selectOK = mysql_select_db($bdd,$connexion);

		    	    //on execute la requete
		    	    if($selectOK){

		    	        /*  VLR: La fonction show processlist represantant 1/3 des requete executé sur le serveur (et surtout vu qu'on en fait rien) => je commente

		    	        //on fait un show processlist
		    	        $sqlShowProcess = "SHOW PROCESSLIST";
		    	        $resShowProcess = mysql_query($sqlShowProcess,$connexion);

		    	        */
		    	        //$timeBefore = time();
		    	        //La requete
		    	        //$res = mysql_query('/* '.$this->sqlDebugScriptInfo.' */ '.$query, $connexion);
		    	        $res = mysql_query($query, $connexion);
		    	        //$timeAfter = time();

		    	        if(!$res){ //il y a uen erreur dans la requete je la logue avec le type d'erreur
							if(mysql_errno($connexion)=="1040") {
								Application::setBDDState(false);
							}
		    	            $typeErreur = mysql_error($connexion);

		    	            //date
		    	            $dt = getdate();
                			$date = sprintf("%02d/%02d/%04d",$dt["mday"],$dt["mon"],$dt["year"]);
                			$heures = sprintf("%02d:%02d:%02d",$dt["hours"],$dt["minutes"],$dt["seconds"]);

                			//script
                			$nomPage = $_SERVER["PHP_SELF"];
		    	            $this->arrLog["erreurSql"]->ecrireFichierLog($this->arrLog["erreurSql"]->getLiNomFichierLog(), "ERREUR EXECUTION: ".$typeErreur, $date, $heures, implode(',',$serveur), $query,  $this->infoScript, 0 , 0, 0, 0, "Executable", implode(',',$serveur), 0,"erreur", $bdd);
		    	        }
						else {
							Application::setBDDState(true);
						}

		    	        $resSql[$indice] = $res;
		    	    }

		    	    if(!$keepConnexion || $indice == ($nbRequete-1)){
		    	        //mysql_close($connexion);
		    	    }
			    }
		    }
	    }



	    //on remet les params par defaut (portail en cours)
	    if($site){
	        $this->setTabHosts(Application::getSiteId());
   	        $this->setParamConnexion(Application::getSiteId(),$this->pwdBdd);
	    }

	    //on renvoi le resultat de l'execution de la requete
	    return $resSql;
	}

	/**
	 * Méthode peremettant de récuperer les tables passées dans la requête
	 * ~Peremettant method to retrieve the tables placed in the request~
	 * @param chaineRequete : la requête à exécuter
	 * @return : tableau contenant le nom de chaque table passée par la requête
	 */
    function recupereTables($chaineRequete) {
        $testRequete = new TestRequete();
		$chaineRequete = $testRequete->preTraitement($chaineRequete);
		$listeTables = $testRequete->rechercherTable($chaineRequete);
		$arrTable = explode(",", $listeTables);
		foreach($arrTable as $ligne){
		    $arrRes[] = trim($ligne);
		}
		return $arrRes;
    }

	/**
	 * Function to search the tables involved in a query string
	 * This function takes as parameter the query string
	 * And returns the tables tables
	 * We have modified this class using regular expressions to search more SOPH
	 * @param chaineRequete query string
	 * @return list of tables founded in query separated by commas
	 */
    function rechercherTable($chaineRequete) {

        $chaineRequete = trim($chaineRequete);
        $chaineRequete = $this->isolerTable($chaineRequete);

        //On met dans cette variable la liste des tables
		$nomTable = "";

		//Type de requete : select, ou insert ou update
		$typeSelect = false;
		$typeInsert = false;
		$typeReplace = false;
		$typeUpdate = false;
		$typeCreate = false;
		$typeDrop = false;
		$typeDelete = false;
		$typeTruncate = false;
		$typeAlter = false;
		$typeLock = false;
		$typeOptimize = false;
		$typeShow = false;
		$typeLoad = false;
		$typeRename = false;

		//Analyser le type de requetes : select, update , insert
		if (preg_match("/SELECT/i", $chaineRequete)) {
			$typeSelect = true;
		}

		if (preg_match("/^INSERT/i", $chaineRequete)) {
			$typeInsert = true;
		}

        if (preg_match("/^REPLACE/i", $chaineRequete)) {
			$typeReplace = true;
		}

		if (preg_match("/^UPDATE/i", $chaineRequete)) {
			$typeUpdate = true;
		}

        //On ajoute trois types : create, drop et delete
		if (preg_match("/^CREATE/i", $chaineRequete) && preg_match("/TABLE/i", $chaineRequete) && !preg_match("/ TEMPORARY /",$chaineRequete)) {
			//pour être sûr que c'est n'est pas create database ou create index, on cherche aussi le mots cles TABLE
			$typeCreate = true;
		}

		if (preg_match("/^DROP/i", $chaineRequete) && preg_match("/TABLE/i", $chaineRequete)) {

			//pour être sûr que c'est n'est pas drop database ou drop index, on cherche aussi le mots cles TABLE
			$typeDrop = true;
		}

		if(preg_match("/^OPTIMIZE\s/i",$chaineRequete)){
			$typeOptimize = true;
		}

		if (preg_match("/^DELETE/i", $chaineRequete)) {
			$typeDelete = true;
		}

		if (preg_match("/^TRUNCATE/i",$chaineRequete)){
		    $typeTruncate = true;
		}

		if(preg_match("/^ALTER/i",$chaineRequete)){
		    $typeAlter = true;
		}

		if(preg_match("/^LOCK/i",$chaineRequete)){
		    $typeLock = true;
		}

		if( preg_match("/^SHOW/i",$chaineRequete) && preg_match("/(TABLES|TABLE STATUS)/i",$chaineRequete)){
			$typeShow = true;
		}

		if( preg_match("/^LOAD/i",$chaineRequete) && preg_match("/DATA/i",$chaineRequete) && preg_match("/INFILE/i",$chaineRequete)){
			$typeLoad = true;
		}

		if(preg_match("/^RENAME/i",$chaineRequete)){
			$typeRename = true;
		}

		//Analyser les requetes selon les types ~Analyze requests for different types~
		//type select
		if ($typeSelect) {
		    if (preg_match("/[\s]+UNION[\s]+/i", $chaineRequete)) {
				$arrChainesRequete = preg_split("/UNION/i", $chaineRequete);

				//on prend chaque tableaux de requete
				for ($i = 0; $i < count($arrChainesRequete); $i++) {
					if ($nomTable == "")
						$nomTable = $this->analyserRequeteSelect($arrChainesRequete[$i]);
					else
						$nomTable .= "," . $this->analyserRequeteSelect($arrChainesRequete[$i]);
				}
			}
			else {
			    $arrChainesRequete = preg_split("/ SELECT /i",$chaineRequete);

			    foreach($arrChainesRequete as $i => $morceauChaine){
			        if($i > 0){
			            $morceauChaine = "SELECT ".$morceauChaine;
			        }

			        if($nomTable == "" && preg_match("/^SELECT/i",$morceauChaine)){
    			        $nomTable = $this->analyserRequeteSelect($morceauChaine);
			        }
			        else if(preg_match("/^SELECT/i",$morceauChaine)){
			            $nomTable .= "," . $this->analyserRequeteSelect($morceauChaine);
			        }
			    }
			}
		}

		$arrRequete = preg_split("/ SELECT /i",$chaineRequete);
		$chaineRequete = $arrRequete[0];

		$nomTmp='';
		//Type Insert
		if ($typeInsert) {
			$nomTmp .= $this->analyserRequeteInsert($chaineRequete);
    		$nomTable = LibString::concatStrings($nomTable,$nomTmp,",");
		}

		//Type replace
		if($typeReplace){
		    $nomTmp = $this->analyserRequeteReplace($chaineRequete);
    		$nomTable = LibString::concatStrings($nomTable,$nomTmp,",");
		}

		//Type update
		if ($typeUpdate) {
			$nomTmp .= $this->analyserRequeteUpdate($chaineRequete);
    		$nomTable = LibString::concatStrings($nomTable,$nomTmp,",");
		}

        if ($typeCreate) {
			$nomTmp .= $this->analyseRequeteCreate($chaineRequete);
            $nomTable = LibString::concatStrings($nomTable,$nomTmp,",");
		}

		//Type drop table
		if ($typeDrop) {
		    $nomTmp .= $this->analyseRequeteDrop($chaineRequete);
    		$nomTable = LibString::concatStrings($nomTable,$nomTmp,",");
		}

		//Type delete
		if ($typeDelete) {
		    $nomTmp .= $this->analyseRequeteDelete($chaineRequete);
    		$nomTable = LibString::concatStrings($nomTable,$nomTmp,",");
		}

		if($typeTruncate){
		    $nomTmp .= $this->analyseRequeteTruncate($chaineRequete);
    		$nomTable = LibString::concatStrings($nomTable,$nomTmp,",");
		}

        if($typeAlter){
		    $nomTmp .= $this->analyseRequeteAlter($chaineRequete);
            $nomTable = LibString::concatStrings($nomTable,$nomTmp,",");
		}

		//on analyse les lock table
		if($typeLock){
		    $nomTmp .= $this->analyseRequeteLock($chaineRequete);
		    $nomTable = LibString::concatStrings($nomTable,$nomTmp,",");
		}

		//analyse les requete OPTIMIZE
		if($typeOptimize){
			$nomTmp .= $this->analyseRequeteOptimize($chaineRequete);
            $nomTable = LibString::concatStrings($nomTable,$nomTmp,",");
		}

		if($typeShow){
			$nomTmp .= $this->analyserRequeteShow($chaineRequete);
			$nomTable = LibString::concatStrings($nomTable,$nomTmp,",");
		}

		if($typeLoad){
			$nomTmp .= $this->analyserRequeteLoad($chaineRequete);
			$nomTable = LibString::concatStrings($nomTable,$nomTmp,",");
		}

		//analyze query like RENAME XXX TO YYY ....
		if($typeRename){
			$nomTmp .= $this->analyseRenameQuery($chaineRequete);
			$nomTable = LibString::concatStrings($nomTable,$nomTmp,",");
		}

		return $nomTable;
	}



	/**
	 * Fonction permettant de detecter le mode d'acces selon la chaine de requete
	 * Prend comme paramètre la chaine de requete à analyser
	 * et retourne un mode d'acces : SQL_WRITE pour écriture et SQL_READ comme lecture
	 * @param chaineRequete: chaîne de requete
	 * @return  Cette fonction retourne le mode d'accès pour cette chaîne de requete.
	 */
    function detecterModeAcces($chaineRequete) {

		$modeAcces = "";
		$motCles = "";
		$showSubStr = "";

		//prendre le 6 premier sous-chaine
		$nouveauChaine = trim($chaineRequete);

		$subStrShow = mb_strtoupper(mb_substr($nouveauChaine, 0, 4, PROJECT_CHARSET), PROJECT_CHARSET);//checking of string SHOW of SHOW TABLES query

		//motCles c'est le mots à comparer avec celles de SQL
		$motCles = mb_strtoupper(mb_substr($nouveauChaine, 0, 6, PROJECT_CHARSET), PROJECT_CHARSET);
		if (($motCles == "SELECT") || ($subStrShow == "SHOW")){
		    $modeAcces = "SQLREAD";
		}
		//cas special des lock on regarde le type de lock posé
		//si une seule table lockée en ecriture on considère que c'est SQLWRITE
		else if(preg_match("/^LOCK/i",$motCles)){
		    if(preg_match("/\sWRITE/i",$nouveauChaine)){
		        $modeAcces = "SQLWRITE";
		    }
		    else{
		        $modeAcces = "SQLREAD";
		    }
		}
		else {
		    $modeAcces = "SQLWRITE";
		}

		//retourne le mode d'accées
		return $modeAcces;
	}

	/**
	 * Fonction permettant d'ouvrir le fichier de configuration XML et de prendre la liste des serveurs
	 * Les paramètres de cet fonction sont les suivantes:
	 * @param configFile : nom du fichier de configuration XML qui contient les listes des serveurs
	 * @param table :  table à chercher
	 * @param modeAcces : mode d'accées du chaine de requete
	 * @param contexte : contexte d'execution choisis
	 * @return : cette fonction retourne la liste des serveurs séparés par des virgules, par exemple: SQL1, SQL2
	 */
    function prendreListeServeurs($table, $modeAcces, $contexte) {

        $configFile = $this->getBaseConfigFile();
	    $configFile .= trim($table).".inc.php";
	    Application::configTables($table,$configFile);

	    $modeAcces = mb_strtolower($modeAcces, PROJECT_CHARSET);
	    $contexte = mb_strtoupper($contexte, PROJECT_CHARSET);

		$arrServeur = Application::$tableIndex[$table][$modeAcces][$contexte];

		//retourne le tableau des serveurs
		return $arrServeur;
    }

	/**
	 * Function to remove quotes and separate the spaces before commas.
	 * Also, this replaces the carriage returns and new lines into spaces
	 * to have a single line query and avoid multi-line problems when
	 * processed.
	 * @param chaineRequete query string
	 * @return string corrected by treating the quotes and spaces
	 */
	function isolerTable($chaineRequete) {

		$findChar = array("\r\n", "\n", "\r");

		$chaineFinale = str_replace($findChar," ",$chaineRequete);
		$chaineFinale = str_replace("'","",$chaineFinale);
		$chaineFinale = str_replace("\"","",$chaineFinale);
		$chaineFinale = str_replace(")","",$chaineFinale);
		$chaineFinale = ltrim($chaineFinale);

		return $chaineFinale;
	}

	/**
	 * Fonction permettant de verifier la validité d'une requete
	 * @param chaineRequete : c'est la paramètre à tester
	 * @return cette fonction return true si la requête est valid, false dans le cas contraire
	 */
	function isRequeteValid($chaineRequete) {

		//verifier si cette requete contient les mots clés au début de la phrase: SELECT, UPDATE, INSERT, DROP, DELETE, CREATE
		//Conversion en majuscule
		$valid = false;
		$chaineRequete = mb_strtoupper($chaineRequete, PROJECT_CHARSET);
		if (preg_match('`^SELECT|^UPDATE|^INSERT|^DROP|^DELETE|^CREATE`i' , $chaineRequete))
			$valid = true;

		return $valid;
	}

	/**
     * fonction permettant d'isoler les tables dans unn requete
     */
    function separerFrom($chaineRequete) {

	    //Enlever le séparateurs
        $tabRequete = preg_split("/ /", $chaineRequete);
	    $chaineFinale = "";
	    for($i = 0; $i < count($tabRequete); $i++) {
		    if ($chaineFinale == "")
	            $chaineFinale .= trim($tabRequete[$i]);
		    else
			    $chaineFinale .= " " .trim($tabRequete[$i]);
	    }

	    //Separer les chaine qui contient FROM
	    $arrFrom = preg_split("/FROM/i",$chaineFinale);

		//prendre le second valeur
	    $chaine = "";
	    if (preg_match("/WHERE/i", $arrFrom[1])) {
		    $arrChaine = preg_split("/WHERE/i", $arrFrom[1]);
		    $chaine = $arrChaine[0];
	    }
	    else
		    $chaine = $arrFrom[1];

		//Return la chaine qui contient les tables
		return $chaine;
    }

    /**
     * Analyze RENAME query
     * @param string query : query to be analysed
     * @return string tables name (original and destination table name)
     */
    function analyseRenameQuery($query){
    	if(preg_match("/RENAME\sTABLE (.*) TO (.*)/",$query,$token)){
    		$originalTable = $this->traiteNomTable($token[1]);
    		$destinationTable = $this->traiteNomTable($token[2]);

    		return $originalTable.",".$destinationTable;
    	}
    }

    /**
     * analyse des requetes alter
     *
     * @param string $requete : la requete a analyser
     * @return string : les tables concernées par la requete
     */
    function analyseRequeteAlter($requete){
        if(preg_match("/ALTER\s((IGNORE\s)?)TABLE\s(.*)\s/i",$requete,$tok)){
            $tableDecoupe = preg_split("/(ADD|ALTER|CHANGE|MODIFY|DROP|DISABLE KEYS|ENABLE KEYS|RENAME|ORDER BY|CONVERT TO|DISCARD TABLESPACE|IMPORT TABLESPACE|PARTITION BY|COALESCE PARTITION|REORGANIZE PARTITION|ANALYZE PARTITION|CHECK PARTITION|REBUILD PARTITION|REPAIR PARTITION|REMOVE PARTITIONING)/i",$tok[3]);
            if($tableDecoupe){
                $nomTable = $tableDecoupe[0];
            }
            else{
                $nomTable = $tok[3];
            }

            $table = $this->traiteNomTable($nomTable);
        }

        return $table;
    }

    /**
	 * Analyse des requetes de lock sur table
	 *
	 * @param string $requete
	 * @return string
	 */
	function analyseRequeteLock($requete){
	    if(preg_match("/LOCK\sTABLE(S)?\s(.*)/i",$requete,$tok)){
	        $nomTable = $tok[2];

	        $table = $this->gereJointure($nomTable);
	    }

	    $table = implode(",",$table);

	    return $table;
	}

/**
     * Analyse des requetes de optimize sur table
     *
     * @param string $requete
     * @return string
     */
    function analyseRequeteOptimize($requete){
        if(preg_match("/OPTIMIZE\sTABLE\s(.*)/i",$requete,$tok)){
            $nomTable = $tok[1];

            $table = $this->gereJointure($nomTable);
        }

        $table = implode(",",$table);
        return $table;
    }

	/**
     * analyse des requetes truncate
     *
     * @param string $requete : la requete a analyser
     * @return string : les tables concernées par la requete
     */
    function analyseRequeteTruncate($requete){
        if(preg_match("/TRUNCATE\s((TABLE\s)?)(.*)/i",$requete,$tok)){
            $table = $this->traiteNomTable($tok[3]);
        }

        return $table;
    }

    /**
	 * SELECT [STRAIGHT_JOIN]
       [SQL_SMALL_RESULT] [SQL_BIG_RESULT] [SQL_BUFFER_RESULT]
       [SQL_CACHE | SQL_NO_CACHE] [SQL_CALC_FOUND_ROWS] [HIGH_PRIORITY]
       [DISTINCT | DISTINCTROW | ALL]
    	select_expression,...
    	[INTO {OUTFILE | DUMPFILE} 'nom_fichier' export_options]
    	[FROM table_references
      [WHERE where_definition]
      [GROUP BY {unsigned_integer | nom_de_colonne | formula} [ASC | DESC], ...
      [HAVING where_definition]
      [ORDER BY {unsigned_integer | nom_de_colonne | formula} [ASC | DESC] ,...]
      [LIMIT [offset,] lignes]
      [PROCEDURE procedure_name(argument_list)]
      [FOR UPDATE | LOCK IN SHARE MODE]]
     */
    function analyserRequeteSelect($chaineRequete) {

	    //1. on extrait table_references
	    if(preg_match("/SELECT\s((STRAIGHT_JOIN\s)?)((SQL_BIG_RESULT\s)?)((SQL_BUFFER_RESULT\s)?)(((SQL_CACHE|SQL_NO_CACHE)\s)?)((SQL_CALC_FOUND_ROWS\s)?)((HIGH_PRIORITY\s)?)(((DISTINCT|DISTINCTROW|ALL)\s)?)(.*)/i",$chaineRequete,$tok)){
	       $suite = $tok[17];
	       //2 on s'occupe de la partie a partir de select_expression
	       if(preg_match("/(.*)\sFROM\s(.*)\s?/i",$suite,$tokSuite)){
	           $tableDecoupe = preg_split("/(WHERE|GROUP BY|ORDER BY|HAVING ORDER BY|LIMIT|PROCEDURE|FOR UPDATE|LOCK IN SHARE MODE)/i",$tokSuite[2]);
	           if($tableDecoupe){
	               $tableReference = $tableDecoupe[0];
	           }
	           else{
	               $tableReference = $tokSuite[2];
	           }

    	       //3. on traite maintenant le table_references
    	       $tableOk = $this->gereJointure($tableReference);

    	       if($tableOk){
    	           $chaines = implode(",",$tableOk);
    	       }
	       }
	    }

	   //retourne la valeur de la chaine
	   return $chaines;
    }


    /**
     * analyse des jointures entre les tables
     *
     * @return array liste des tables concernées par la requete
     */
    function gereJointure($tableReference){
        $table = preg_split("/(\,|((LEFT|RIGHT|INNER)\s)?(OUTER\s)?JOIN|USING\s)/i",$tableReference);

        if(!$table){
            $table = array($tableReference);
        }

        foreach($table as $nomTable){
            $tmp = preg_split("/\sAS\s/i",$nomTable);
            $nomTable = $tmp[0];
            if(trim($nomTable) != ""){
        	    $tableOk[] = $this->traiteNomTable($nomTable);
            }
    	}

    	$tableOk = array_unique($tableOk);

        return $tableOk;
    }

    /**
     * traite un nom de table
     * enleve les AS x
     * les prefixe bdd
     *
     * ~deals with a table name
     * Removes AS x
     * The prefix bdd~
     *
     * @ Return string
     * @param string $chaine ~$string~
     * @return string le nom de la table nettoyé ~the name of the table cleaned~
     */
    function traiteNomTable($chaine){
        $chaine = trim(preg_replace("/\sAS\s(.*)/i","",$chaine));
        $chaine = trim(preg_replace("/\sON\s(.*)/i","",$chaine));

        $nbReplacement = 1;
        if(preg_match_all("/(`([^`]+)`)/",$chaine,$tok)){
            foreach($tok[2] as $cle => $replacement){
                $tmp = preg_replace("/\s/","§§§§",$replacement);
                $chaine = preg_replace("/(`(".$replacement.")`)/",$tmp,$chaine,-1,$nbReplacement);
            }
        }

        $chaineTmp = "";
        $decoupe = preg_split("/\s/",$chaine);
        $nbMorceaux = count($decoupe);

        if($nbMorceaux > 1){
            $chaineTmp = $decoupe[0];
        }
        else{
            $chaineTmp = $chaine;
        }

        $chaineTmp = preg_replace("/§§§§/"," ",$chaineTmp);
        $chaineTmp = preg_replace("/`/","",$chaineTmp);

        if(preg_match("/(.+)\.(.+)/",$chaineTmp,$tok)){
            $tableOk = $tok[2];
            $this->prefixeBDD[$tableOk] = $tok[1];
        }
        else{
            $tableOk = $chaineTmp;
        }

        return $tableOk;
    }

   /**
     * Fonction pour l'analyse de requete INSERT : la requete INSERT possède trois syntaxes:
     *
     * 1er cas : INSERT [LOW_PRIORITY | DELAYED] [IGNORE] [INTO] tbl_name [(col_name,...)] VALUES ({expr | DEFAULT},...),(...),...
       [ ON DUPLICATE KEY UPDATE col_name=expr, ... ]

     * 2eme cas : INSERT [LOW_PRIORITY | DELAYED] [IGNORE] [INTO] tbl_name SET col_name={expr | DEFAULT}, ...
       [ ON DUPLICATE KEY UPDATE col_name=expr, ... ]

     * 3eme cas : INSERT [LOW_PRIORITY | DELAYED] [IGNORE]
       [INTO] tbl_name [(col_name,...)]
       SELECT ...
     * Cette fonction permet d'analyser un requete INSERT
     * @param $chaine : c'est la chaine de requête à exécuter
     * @return cette fonction retourne les noms de la table concérnés par un requete INSERT
     */
    function analyserRequeteInsert($chaine) {

        if(preg_match("/INSERT\s(((LOW_PRIORITY|DELAYED)\s)?)((IGNORE\s)?)((INTO\s)?)(.*)(\s(VALUES|VALUE|SET|\(|SELECT))/i",$chaine,$tok)){
            $chaineFinale = $tok[8];
            $chaineFinale = $this->traiteNomTable($chaineFinale);
        }

		//retourne le nom de la table concernée par l'insert
	    return $chaineFinale;
    }

    /**
     * Checking of SHOW TABLES query syntax
     * SHOW [FULL] TABLES [{FROM}|IN] db_name]
     * 		[LIKE 'pattern'| WHERE expr]
     *
     * SHOW TABLE STATUS [{FROM | IN} db_name]
     *      [LIKE 'pattern' | WHERE expr]
     *
     * @param string $chaine query of SHOW TABLES
     * @return string $chaineFinale
     */
    function analyserRequeteShow($chaine){
    	if(preg_match("/SHOW\s(FULL\s)?(TABLES|TABLE STATUS)\s((FROM|IN)\s(.+))?(LIKE\s(.*)|WHERE\s(.*))?/i",$chaine,$tok)){
    		$whereStatement = $tok[8];
    		if(preg_match("/name\s?=\s?(.*)/i",$whereStatement,$tokWhere)){
    			$chaineFinale = $this->traiteNomTable($tokWhere[1]);
    		}
    		else{
    			$chaineFinale = "";
    		}
		}
    	return $chaineFinale;
    }
    /**
     * Analyzing a LOAD DATA query to extract table name.
     * LOAD DATA [LOW_PRIORITY | CONCURRENT] [LOCAL] INFILE 'file_name'
     * [REPLACE | IGNORE]
     * INTO TABLE tbl_name
     * [CHARACTER SET charset_name]
     * [{FIELDS | COLUMNS}
     * 		[TERMINATED BY 'string']
     * 		[[OPTIONALLY] ENCLOSED BY 'char']
     * 		[ESCAPED BY 'char']
     * ]
     * [LINES
     * 		[STARTING BY 'string']
     * 		[TERMINATED BY 'string']
     * ]
     * [IGNORE number LINES]
     * [(col_name_or_user_var,...)]
     * [SET col_name = expr,...]
     *
     * @param string $chaine query of LOAD DATA
     * @return string $chaineFinale with name of table used by query
     */
    function analyserRequeteLoad($chaine){
    	if(preg_match("/LOAD\sDATA\s((LOW_PRIORITY|CONCURRENT)\s)?(LOCAL\s)?INFILE(.+)/i",$chaine,$tok)){
    		$chaineFinale = $tok[4];
    		preg_match("/INTO\sTABLE(.+)/i",$chaineFinale,$tempChaine);
    		$temp = explode(" ",$tempChaine[1],2);
    		if (mb_strpos($temp[1], ".", 0, PROJECT_CHARSET)){
    			$temp = explode(".",$temp[1]);
			}
			if(!empty($temp[1]) ){
				$temp = explode(" ",trim($temp[1]), 2);
			}
			$chaineFinale = $temp[0];
    	}
    	return $chaineFinale;
    }

    /**
     * Analyse des requetes de type Replace
     */
    function analyserRequeteReplace($chaine) {

        if(preg_match("/REPLACE\s(((LOW_PRIORITY|DELAYED)\s)?)((INTO\s)?)([^\s\(]+)/i",$chaine,$tok)){
            $chaineFinale = $tok[6];
            $chaineFinale = $this->traiteNomTable($chaineFinale);
        }

		//retourne le nom de la table concernée par l'insert
	    return $chaineFinale;
    }

    /**
     * Requete Update: la requete update pour MySQL possède deux syntaxes possibles :
     *
	 * UPDATE [LOW_PRIORITY] [IGNORE] tbl_name [, tbl_name ...]
    	SET col_name1=expr1 [, col_name2=expr2 ...]
    	[WHERE where_definition]
     *
     * Cette fonction permet l'analyse d'une requete Update avec ou sans JOIN
     * @param chaine: c'est la chaîne de requete à tester
     * @return Cette fonction retourne la liste des tables
     */
    function analyserRequeteUpdate($chaineRequete) {

        if(preg_match("/UPDATE\s(((LOW_PRIORITY)\s)?)((IGNORE\s)?)(.+)\sSET/i",$chaineRequete,$tok)){
            $lesTables = $tok[6];
            $arrTable = $this->gereJointure($lesTables);
            $chaines = implode(",",$arrTable);
            //$chaineFinale = $tok[8];
        }
        else if(preg_match("/UPDATE\sSET\s(.*)\sFROM\s(.*)/i",$chaineRequete,$tok)){
            $tableDecoupe = preg_split("/(WHERE|GROUP BY|ORDER BY|HAVING ORDER BY|LIMIT|PROCEDURE|FOR UPDATE|LOCK IN SHARE MODE)/i",$tok[2]);
            if($tableDecoupe){
                $lesTables = $tableDecoupe[0];
            }
            else{
                $lesTables = $tok[2];
            }
            $arrTable = $this->gereJointure($lesTables);
            $chaines = implode(",",$arrTable);
        }

		//Retourne la dernier chaine qui contient les tables
	    return $chaines;
    }

	/**
		Fonction pour une analyse de requete CREATE
		La syntaxe de CREATE est :
		CREATE [TEMPORARY] TABLE [IF NOT EXISTS] tbl_name
		[(create_definition,...)]
		[table_options] [select_statement]
		ou :

		CREATE [TEMPORARY] TABLE [IF NOT EXISTS] tbl_name    [(] LIKE old_tbl_name [)];

		*/
	function analyseRequeteCreate($chaineRequete) {

		//Enlever l'espace
		$tabRequete = preg_split("/ /", $chaineRequete);
		$chaineFinale = "";
		for($i = 0; $i < count($tabRequete); $i++) {
	       if ($chaineFinale == "" && trim($tabRequete[$i]) != "")
	           $chaineFinale .= trim($tabRequete[$i]);
		   else if (trim($tabRequete[$i]) != "")
		       $chaineFinale .= " " .trim($tabRequete[$i]);
	   }
	   $chaineRequete = $chaineFinale;

		$tab = array("/CREATE TEMPORARY TABLE IF NOT EXISTS/i","/CREATE TEMPORARY TABLE/i","/CREATE TABLE IF NOT EXISTS/i","/CREATE TABLE/i");
		//Une seule table seulement peut être crée
		//Tester ici la presence de LIKE
		if (preg_match("/LIKE/i", $chaineRequete)) {
           $tabChaines = preg_split("/LIKE/i", $chaineRequete);
		   $chaine = $tabChaines[0];

			//Pour le premier tableau, on devra supprimer toutes les mots clés comme :CREATE [TEMPORARY] TABLE [IF NOT EXISTS]
			for ($i = 0; $i < count($tab); $i++) {
				$chaine = preg_replace($tab[$i],"",$chaine);
			}

			$chaine = trim($chaine);

			//On prendra ensuite le permier élement du second tableau
			$tableau = explode(" ",trim($tabChaines[1]));

			//Et le nom de la table est le premier elements
			$chaineOld = trim($tableau[0]);

			$chaineTable = $chaine .",".$chaineOld;

	   }
	   else {

		   //C'est à dire que la chaine ne contient pas de LIKE

		   $chaine = $chaineRequete;

			//Pour le premier tableau, on devra supprimer toutes les mots clés comme :CREATE [TEMPORARY] TABLE [IF NOT EXISTS]
			for ($i = 0; $i < count($tab); $i++) {
				$chaine = preg_replace($tab[$i],"",$chaine);
			}

			$chaine = trim($chaine);

			//On prendra ensuite le permier élement du second tableau
			$tableau = explode(" ",$chaine);

			//Et le nom de la table est le premier elements
			$chaineTable = trim($tableau[0]);
	   }

	   $chaineTable = preg_replace("/`/","",$chaineTable);
		//retourne la chaine finale de la table
		return $chaineTable;
	}

	/**
		Autre fonction permettant d'analyser la requete DROP

		Syntaxe génarale
		DROP [TEMPORARY] TABLE [IF EXISTS]  tbl_name [, tbl_name] ...   [RESTRICT | CASCADE]
	*/
	function analyseRequeteDrop($chaineRequete) {

		//Enlever l'espace
		$tabRequete = preg_split("/ /", $chaineRequete);
	    $chaineFinale = "";
	    for($i = 0; $i < count($tabRequete); $i++) {
	       if ($chaineFinale == "" && trim($tabRequete[$i]) != "")
	           $chaineFinale .= trim($tabRequete[$i]);
		   else if (trim($tabRequete[$i]) != "")
		       $chaineFinale .= " " .trim($tabRequete[$i]);
	   }
	   $chaineRequete = $chaineFinale;

	   //Il faut remplacer toutes les mots cleés en espace
	   $tab = array("/DROP TEMPORARY TABLE IF EXISTS/i","/DROP TEMPORARY TABLE/i","/DROP TABLE IF EXISTS/i","/DROP TABLE/i","/RESTRICT/i","/CASCADE/i");
	    $chaine = $chaineRequete;

		for ($i = 0; $i < count($tab); $i++) {
	       $chaine = preg_replace($tab[$i],"",$chaine);
	    }

		//La liste des tables c'est la chaine restante séparés par des virgules
		$chaine = trim($chaine);
		$chaine = preg_replace("/`/","",$chaine);


        $arrTable = $this->gereJointure($chaine);
        $chaine = implode(",",$arrTable);

		return $chaine;
	}

	/**
		Fonction permettant d'analyser la requete DELETE

		Syntaxe génerale :

		DELETE [LOW_PRIORITY] [QUICK] [IGNORE] FROM table_name
       [WHERE where_definition]
       [ORDER BY ...]
       [LIMIT row_count]

		Syntaxe multi-tables :

		DELETE [LOW_PRIORITY] [QUICK] [IGNORE] table_name[.*] [, table_name[.*] ...]
			FROM table-references
			[WHERE where_definition]
		ou :

		DELETE [LOW_PRIORITY] [QUICK] [IGNORE]
			FROM table_name[.*] [, table_name[.*] ...]
		USING table-references
       [WHERE where_definition]

	*/
	function analyseRequeteDelete($chaineRequete) {

		if(preg_match("/DELETE\s((LOW PRIORITY\s)?)((QUICK\s)?)((IGNORE\s)?)(.*)FROM\s(.*)/i",$chaineRequete,$tok)){
		    $suiteAnalyse = $tok[8];

		    //on decoupe par rapport a where
		    $decoupeChaine = preg_split("/WHERE/i",$suiteAnalyse);
		    $suiteAnalyse = $decoupeChaine[0];

		    $arrTable = $this->gereJointure($suiteAnalyse);
		    $nomTable = implode(",",$arrTable);

		}
		return $nomTable;

	}


	/**
		* Second partie de la classe : execution de la requete
	*/
	/**
	* Méthode permettant de tester si la requête est croisée ou non
	* @param arrServeur : tableau contenant la liste des serveurs
	* @return : vraie si la requête est croisée et non si ce n'est pas le cas
	*/
	function estCroise($arrServeur) {
		$nombre = count($arrServeur);
		$croise = false;

		$serverDispo = array();

		$tabServeur = array();
		for ($i = 0; $i < $nombre; $i++) {
			$tabServeur[$i] = explode(",", $arrServeur[$i]);
		}

		if ($nombre == 1) {
			$this->setListServer(explode(",", $arrServeur[0]));
			return false;
		}
		else {
			$a = 0;
			for ($j = 0; $j < count($tabServeur[0]); $j++) {
				$serveur = trim($tabServeur[0][$j]);
				for ($i = 1; $i < $nombre; $i++) {
					$listeServeurs = trim($arrServeur[$i]);
					if (stristr($listeServeurs, $serveur)) {
						$croise = false;
						$serverDispo[$a] = $serveur;
					}
					else {
						$croise = true;
						for ($k = 0; $k < count($serverDispo); $k++) {
							$serverDispo[$k] = "";
						}
						$this->setListServer($serverDispo);
						return $croise;
					}
				}
				$a++;
			}
		}
		$this->setListServer($serverDispo);
		return $croise;
	}
	/**
	* Méthode permettant de choisir aléatoirement le serveur où on va exécuter la requête
	* @param arrServeur : tableau contenant la liste des serveurs
	* @param user : nom d'utilisateur de la base de données
	* @param pwd : mot de passe de l'utilisateur
	* @param parcours : si cette valeur est égale à true on executera la requête
	*										sur tous les serveur disponible
	* @param croise : si cette valeur est égale à true on exécutera le requête même si elle est croisée
	* @return : tableau contenant les connexions à utliser
	*/
	function choisirServeur($arrServeur, $modeAcces, $user, $pwd, $parcours = false, $croise = false) {

		$arrConnextions = array();
		// Si requête croisée
		if ($this->estCroise($arrServeur)) {
			if ($croise) {
				for ($i = 0; $i < count($arrServeur); $i++) {
					$strServer = $arrServeur[$i];
					//On test si le serveur est disponible
					$connexion = $this->connectToServer($strServer, trim($user), trim($pwd));
					if (!$connexion) {
						$connected = false;
					}
					else {
						$arrConnextions[$i] = $connexion;
						$connected = true;
					}
				}
				// Si tous les serveurs ne repondent pas, on passe au serveur par défaut s'il en existe
				if (!$connected) {
					$arrConnextions = $this->findDefaultServer($user, $pwd);
				}
				return $arrConnextions;
			}
		}
		// Si on est en mode lecture
		if (trim($modeAcces) == "SQLREAD") {
			$serverDispo = $this->getListServer();
			$nbServer = count($serverDispo);
			$connected = false;
			$tentative = 1;
			//$this->setNbTentative(5);
			//while (!$connected && $tentative < $nbTentative) {
			while (!$connected) {
				$index = rand(0, nb - 1);
				$strServer = trim($serverDispo[$index]);
				//On test si le serveur est disponible
				$connexion = $this->connectToServer($strServer, trim($user), trim($pwd));
				if (!$connexion) {
					$connected = false;
				}
				else {
					$arrConnextions[0] = $connexion;
					$connected = true;
				}
				$tentative++;
			}
			// Si tous les serveurs ne repondent pas, on passe au serveur par défaut s'il en existe
			if (!$connected) {
				$arrConnextions = $this->findDefaultServer($user, $pwd);
			}
		}
		// Si on est en mode écriture
		else {
			$serverDispo = $this->getListServer();
			if ($parcours) {
				for ($i = 0; $i < count($serverDispo); $i++) {
					$strServer = $serverDispo[$i];
					//On test si le serveur est disponible
					$connexion = $this->connectToServer($strServer, trim($user), trim($pwd));
					if (!$connexion) {
						$connected = false;
					}
					else {
						$arrConnextions[$i] = $connexion;
						$connected = true;
					}
				}
			}
			else {
				$strServer = $serverDispo[0];
		  }

		  // Si tous les serveurs ne repondent pas, on passe au serveur par défaut s'il en existe
			if (!$connected) {
				$arrConnextions = $this->findDefaultServer($user, $pwd);
			}
		}
		return $arrConnextions;
	}
	/**
	* Methode qui permet de recuperer les serveurs par défaut
	*/
	function findDefaultServer($user, $pwd) {
		$arrConnextions = array();
		$file = new Fichier();
		$defaultServers = $file->lireFichier("", "defaultServer.txt");
		$index = 0;
		$nbDefault = count($defaultServers);
		while (($index < $nbDefault) && (!$connected)) {
			$strServer = trim($defaultServers[$index]);
			$connexion = $this->connectToServer($strServer, trim($user), trim($pwd));
			if (!$connexion) {
				$connected = false;
			}
			else {
				$arrConnextions[0] = $connexion;
				$connected = true;
			}
			$index++;
		}
		return $arrConnextions;
	}

	/**
	* Méthode permettant de récupérer la base de données
	* @param table : une table donnée
	* @return chaine de  contenant les base de données
	*/
	function recupereDataBase($table) {

	    $configFile = $this->getBaseConfigFile();
	    $configFile .= trim($table).".inc.php";
	    Application::configTables($table,$configFile);

		$listDb = Application::$tableIndex[$table]["db"];

        return $listDb;
	}

	/**
	* Méthode permettant de récupérer la base de données
	* @param table : une table donnée
	* @return chaine de  contenant les base de données
	*/
	function recuperePrioriteTable($table) {

        $configFile = $this->getBaseConfigFile();
	    $configFile .= trim($table).".inc.php";
	    Application::configTables($table,$configFile);

		$priorite = Application::$tableIndex[$table]["priorite"];

		// echo "priorite de la table : " . $listPriorite ;
	    return $priorite;
	}

	/**
	 * recupere toutes les infos sur la table en cours en une seule passe
	 *
	 * @param string = le nom de la table
	 * @param string contexte
	 * @return array les infos de la table
	 */
	function recupereInfosConfigTable($table,$contexte,$modeAccess){

	    $configFile = $this->getBaseConfigFile();
	    $configFile .= trim($table).".inc.php";

	    Application::configTables($table,$configFile);

        // On initialise les infos pour éviter les notices php, car les nouvelles tables ne sont pas dans la config.
        $res["PRIORITE"] = NULL;
        $res["SERVEUR"]  = NULL;
        $res["BDD"]      = NULL;
        if (isset(Application::$tableIndex[$table]["priorite"])) {
            $res["PRIORITE"] = Application::$tableIndex[$table]["priorite"];
        }
        if (isset(Application::$tableIndex[$table][$modeAccess][$contexte])) {
            $res["SERVEUR"] = Application::$tableIndex[$table][$modeAccess][$contexte];
        }
        if (isset(Application::$tableIndex[$table]["db"])) {
            $res["BDD"] = Application::$tableIndex[$table]["db"];
        }
		$modeAccess = mb_strtolower($modeAccess, PROJECT_CHARSET);

		return $res;
	}

	/**
	* Méthode permettant de récuperer la liste des serveurs correspondant
	* à la requête passée en paramètre
	* @param chaineRequete : la requête à exécuter
	* @param contexte : contexte d'execution choisi
	* @return : tableau contenant la liste de serveurs correspondants à la requête
	*/
	function recupereServeurs($chaineRequete, $contexte) {
		global $SITE_NAME, $SITE_ID;
		$arrServeur = array();
		//$configFile = "config.xml";
		$configFile = $this->getConfigFile();
		$testRequete = new TestRequete();

		$arrTable = $this->recupereTables($chaineRequete);
		$testRequete->setBaseConfigFile("/home/dirind/www/".$SITE_NAME."/lib/AbstractBDD/configBase_".$SITE_ID."/");

		// On récupere le mode d'accès
		$modeAcces = $testRequete->detecterModeAcces($chaineRequete);
		foreach($arrTable as $table){
			$testRequete->recupereInfosConfigTable($table, $contexte,$modeAcces);
		}

		//Nombre des tables contenu dans le tableau
		$nombreTable = count($arrTable);

		if ($nombreTable > 0 && $modeAcces != "") {
        for ($i = 0; $i < $nombreTable; $i++) {
	        $table = trim($arrTable[$i]);

	        //listes des serveurs disponible pour cette requête, séparés par des virgules
		    	$arrServeurs[$i] = $testRequete->prendreListeServeurs( $table, $modeAcces, $contexte);
	    }
	  }

		return $arrServeurs;
  }

  /**
	* Méthode qui permet de vérifier si les tables concernées
	* figurent dans les base de données disponibles
	* @param arrDb : tableau contenant la liste des serveurs disponible
	* @return Chaine de caractère contenant la liste des base de données disponibles
	*/
	function verifieDataBase($arrDb) {
		$nb = count($arrDb);
		$strResult = "";
		if ($nb > 1) {
			$arrDb0 = explode(",", $arrDb[0]);
			for($i = 0; $i < count($arrDb0); $i++) {
				$dataBase = trim($arrDb0[$i]);
				for($j = 1; $j < $nb; $j++) {
					if (stristr($arrDb[$j], $dataBase)) {
						if ($strResult == "") {
							$strResult = $dataBase;
						}
						else {
							$strResult .= "," . $dataBase;
						}
					}
				}
			}
		}
		else if ($nb == 1){
			$strResult = $arrDb[0];
		}
		return $strResult;
	}

	/**
	* Méthode pemettant de prendre la base de données à utiliser
	* parmis les bases de données disponible
	* @param strDB : chaine de caractère contenant la liste de bases disponibles
	* @param modeAcces : mode d'accès séléctionné
	* @param parcours :
	* @return tableau contenant la liste de base de données concernées
	*/
	function prendreBase($strDB, $modeAcces, $parcours = false) {
		$arrResult = "";
		$arrDb = explode(",", $strDB);
		// Si on est en mode lecture
		if (trim($modeAcces) == "SQLREAD") {
			$nbBase= count($arrDb);
			if ($nbBase > 0) {
				$index = rand(0, nb - 1);
				$arrResult[0] = $arrDb[$index];
			}
		}
		// Si on est en mode écriture
		else {
			if ($parcours) {
				for ($i = 0; $i < count($arrDb); $i++) {
					$arrResult[$i] = $arrDb[$i];
				}
			}
			else {
				$arrResult[0] = $arrDb[0];
		  }
		}
		return $arrResult;
	}

	/**
	* Méthode qui permet de connecter à un serveur
	* @param server: le serveur dans lequel on veut connecter
	* @return l'identifiant de connexion MySQL en cas de succès ou FALSE en cas d'échec
	*/
	function connectToServer($server, $user, $pwd) {
		$connexion = mysql_connect($server, $user, $pwd);
		if (!$connexion) {
			Application::setBDDState(false);
			return false;
		}
		else {
            mysql_set_charset(DB_CHARSET, $connexion);
			Application::setBDDState(true);
			return $connexion;
		}
	}


	/**
	* Méthode permettant de séléctionner une base de données qui
	* qui correspond à une connexion donnée.
	* @param $connexion : la connexion active
	* @param $db : la base de données à séléctionner
	* @return vraie si la sélection a réussie, false sinon
	*/
	function selectDataBase($connexion, $db) {
		return $db_selected = mysql_select_db($db, $connexion);
	}

	/**
	* Méthode permettant de vérifier si un serveue est disponible ou non
	* @param server : le serveur à tester
	* @param user : l'uilisateur qui va se connecter au serveur
	* @param pwd : le mot de passe de l'utilisateur
	* @return vraie si le serveur est disponible, false sinon
	*/
	function serveurDispo($server, $user, $pwd) {
		$connexion = connectToServer($server, $user, $pwd);
		if (!$connexion) {
			return false;
		}
		else {
			mysql_close($connexion);
			return true;
		}
	}

}//Fin de la classe
?>
