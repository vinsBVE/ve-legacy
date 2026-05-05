<?php
	if (! function_exists('mysql_load_balanced_query')) {

    	//param de connexion
    	$db_user = Application::getSiteId();
		$db_pwd = "DchanKche";

        //mise en place de la couche d'abstraction poru execution / analyse des requetss sql
		include_once Application::getPathBeginning() . '/lib/AbstractBDD/class/FichierLog.class.php';
		include_once Application::getPathBeginning() . '/private/GestionLog.class.php';

		$subDirLog = "AbstractBDD/";

		//fichier de log en cas d'erreur d'analyse d'une requete
		$nameFileBddAnalyse = "LogAbstractBDD_".Application::getSiteId()."_".Application::getSiteName().".".date("Ymd").".log";
		$objGestLog = new GestionLog();
		$fileLogBdd = dirname($objGestLog->generateFileFullPath($subDirLog.$nameFileBddAnalyse, 'Weekly'));

		$objFichierLog = new FichierLog();
		$objFichierLog->setLiCheminAcces($fileLogBdd."/");
		$objFichierLog->setLiNomFichierLog($nameFileBddAnalyse);

		//fichier de log annexe
		$nameFileBddAnnexe = "LogAbstractBDDAnnexe_".Application::getSiteId()."_".Application::getSiteName().".".date("Ymd").".log";
		$objGestLog = new GestionLog();
		$fileLogBddAnnexe = dirname($objGestLog->generateFileFullPath($subDirLog.$nameFileBddAnnexe, 'Weekly'));

		$objFichierLogAnnexe = new FichierLog();
		$objFichierLogAnnexe->setLiCheminAcces($fileLogBddAnnexe."/");
		$objFichierLogAnnexe->setLiNomFichierLog($nameFileBddAnnexe);

		//fichier de log pour les erreurs d'execution
		$nameFileBddError = "LogAbstractBDDErreurSql_".Application::getSiteId()."_".Application::getSiteName().".".date("Ymd").".log";
		$objGestLog = new GestionLog();
		$fileLogBddError = dirname($objGestLog->generateFileFullPath($subDirLog.$nameFileBddError, 'Weekly'));

		$objFichierLogErreur = new FichierLog();
		$objFichierLogErreur->setLiCheminAcces($fileLogBddError."/");
		$objFichierLogErreur->setLiNomFichierLog($nameFileBddError);

		//objet d'analyse et d'execution de la requete
		//affecte les données de connexion user et pwd
		Application::getQueryTest()->setParamConnexion($db_user,$db_pwd);
		//on demande a executer reellement les requetes (pas juste une analyse)
		Application::getQueryTest()->setExeQuery(true);
		//on ne logue que les erreurs
		Application::getQueryTest()->setLogAll(false);
		//utilisation de l'objet de log instancié ci-dessus pour les erreurs d'analyse
		Application::getQueryTest()->setLog("analyse",$objFichierLog);
		//utilisation de l'objet de log instancié ci-dessus pour les erreurs d'execution
		Application::getQueryTest()->setLog("erreurSql",$objFichierLogErreur);
		//utilisation de l'objet de log instancié ci-dessus pour les erreurs d'execution
		Application::getQueryTest()->setLog("annexe",$objFichierLogAnnexe);
		//chemin du repertoire contenant la configuration des différentes tables
		Application::getQueryTest()->setBaseConfigFile('/home/dirind/www/'.Application::getSiteName().'/lib/AbstractBDD/configBase_'.Application::getSiteId().'/');

		/**
		 * historiquement appelée pour executer une requete sur le serveur principal
		 * aujourd'hui c'est la couche d'abstraction qui va selectionner le serveur selon la configuration etablie
		 * @param string $query la requete a executer
		 * @param string $server_name
		 * @return mysql_result resultat de l'execution de la requete
		 */
		function mysql_load_balanced_query($query, $server_name = "", $catchException = FALSE){
			if(!$server_name || $server_name = "sql") { // Pas de serveur spécifique identifié
				$resSql = 0;
				Application::getQueryTest()->testerChaineRequete($query, Application::getDatabaseContext());
				$resSqlArr = Application::getQueryTest()->results;
				$resSql = $resSqlArr[0];

                if ($catchException && false === $resSql) {
                    throw new Exception("Failed to run query : ".$query);
                }

				return $resSql;
			}
			else {
				Application::setSqlServerName($server_name);
				$sqlServer = Application::getSqlServerName();
				if ($server_name == "50"){ // Port different selon le site sur di50 (= serveur de sauvegarde)
					$tabPorts = array("di"=>3320, "ae"=>3310, "ne"=>3330, "me"=>3340);
					$sqlServer .= ":". $tabPorts[Application::getSiteId()];
				}
				$sqlResource = mysql_connect($sqlServer, Application::getSiteId(), "DchanKche");

//                mysql_set_charset(DB_CHARSET, $sqlResource);

				$oldExe = Application::getQueryTest()->getExeQuery();
				Application::getQueryTest()->setExeQuery(false);
				Application::getQueryTest()->testerChaineRequete($query, Application::getDatabaseContext());
				$bdd = Application::getQueryTest()->getBdd();

				mysql_select_db($bdd, $sqlResource);
				$result = mysql_query($query, $sqlResource);

                if ($catchException && false === $result) {
                    throw new Exception("Failed to run query : ".$query);
                }

				Application::getQueryTest()->setExeQuery($oldExe);
				return $result;
			}
		}

		/**
		 * historiquement appelée pour executer une requete sur le serveur de cache (plutot pour les taches d'administration)
		 * aujourd'hui c'est la couche d'abstraction qui selectionne le serveur selon la requete et la configuration etablie
		 * idem mysql_load_balanced_query
		 * @param string $query la requete a executer
		 * @param string $force_master
		 * @return mysql_result resultat de l'execution de la requete
		 */
		function mysql_load_balanced_cache_query($query, $force_master = "") {
		    $resSql = mysql_load_balanced_query($query,$force_master);
		    return $resSql;
		}

		/**
		 * historiquement permettait d'executer une requete sur les 2 serveurs
		 * principal et "cache"
		 * aujourd'hui c'est la couche d'abstraction et la configuration etablie qui selectionne
		 * le ou les serveurs ou faire la requete
		 * idem mysql_load_balanced_query et mysql_load_balanced_cache_query
		 * @param string $query la requete a executer
		 * @param string $force_master
		 * @return mysql_result resultat de l'execution de la requete
		 */
		function mysql_load_balanced_ALL_query($query, $force_master = "", $catchException = FALSE) {
			$resSql = mysql_load_balanced_query($query,$force_master, $catchException);
		    return $resSql;
		}

		/**
		 * historiquement permettait d'executer une requete sur di9 serveur
		 * contenant les bdd commerciales (DirectindustryDonnees)
		 * aujourd'hui ces bases sont sur les meme serveurs que les base di
		 * du site
		 * c'est la couche d'abstraction qui selon la requete va selectionner la bonne base et le bon serveur
		 * idem mysql_load_balanced_query()
		 * @param string $query la requete a executer
		 * @param string $force_master
		 * @return mysql_result resultat de l'execution de la requete
		 */
		function mysql_load_balanced_di9_query($query,$force_master = ""){
			$resSql = mysql_load_balanced_query($query,$force_master);
		    return $resSql;
		}

		/**
		 * permet de specifier sur quel serveur on veut vraiment faire la requete sans se preoccuper de la configuration
		 * utile pour les requetes sans nom de table style SHOW TABLES
		 * @param string $query
		 * @param array $srv
		 * @param string $bdd : la base a selectionner
		 * @param string $mode : mode d'acces SQLREAD ou SQLWRITE
		 * @param string $site : le portail sur lequel se connecter (par defaut $SITE_ID)
		 * @return mysql_result resultat de la requete
		 */
		function mysql_force_balanced_query($query,$srv,$bdd,$mode,$site=""){
		    Application::getQueryTest()->testerChaineRequete($query, Application::getDatabaseContext(),$srv,$bdd,$mode,$site);
			$resSqlArr = Application::getQueryTest()->results;
			$resSql = $resSqlArr[0];
			return $resSql;
		}

		/**
		 * permet de lancer plusieurs requetes sur le meme serveur que la premiere
		 * @param array $query : les requetes a executer
		 * @return array(mysql_result) resultat des requetes
		 */
		function mysql_onlast_balanced_query($query){
		    $svgEtatExec = Application::getQueryTest()->getExeQuery();
		    //on force à non execution des requetes
		    Application::getQueryTest()->setExeQuery(false);
		    //on analyse la premiere requete
		    Application::getQueryTest()->testerChaineRequete($query[0], Application::getDatabaseContext());
		    //on recupere les serveurs sélectionné pour l'analyse
		    $listeSrv = Application::getQueryTest()->getSelectedSrv();
		    $bdd = Application::getQueryTest()->getBdd();
		    //on execute la requete en reutilisation la derniere connexion
		    $resSql = Application::getQueryTest()->executeQuery($query,$listeSrv,$bdd,false,true);
		    //on remet le exeQuery dans l'etat de depart
		    Application::getQueryTest()->setExeQuery($svgEtatExec);
		    return $resSql;
        }

    }

	if (! function_exists('mysql_load_balanced_mail_query')) {
        include_once(Application::getPathBeginning().'/scripts/db_hosts.'.Application::getSiteId().'.inc.php') ;
        function mysql_load_balanced_mail_query($query, $force_master = "") {
			global $db_mail, $db_user, $db_pwd;
            $con_mail = @mysql_connect($db_mail[0],$db_user,$db_pwd);
            $db_name_mail="postfix";
            if( !$con_mail ) {
                // oups ! log... alert ...
            }
            else {
                $select_ok = mysql_select_db($db_name_mail , $con_mail);
                if( !$select_ok ) {
                    // oups ! log... alert ...
                }
            }
            $result = mysql_query($query, $con_mail);
			return $result;
        }
	}
?>
