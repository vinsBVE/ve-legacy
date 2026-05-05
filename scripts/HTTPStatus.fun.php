<?php
if(!function_exists('HTTPStatus')){
    // Dépendances.
    include_once(Application::getPathBeginning().'/scripts/cookies.fun.php');
    include_once(Application::getPathBeginning().'/private/GestionLog.class.php');
    include_once(Application::getPathBeginning().'/scripts/UrlTool.class.php');

    /**
     * Envoie une réponse http avec le status défini avec une éventuelle redirection.
     * Note 1: un appel à cette fonction implique l'arret du script en cours (sauf en cas de redirection en boucle)
     * Note 2: l'appel à cette fonction ne peut marcher que si l'output vers le browser n'a pas encore débuté
     * Note 3: bien qu'on essaye de "completer" l'url si elle n'est pas entière,
     * 		   on devrait _TOUJOURS_ envoyer une url correctement construite à cette fonction
     * 		   (i.e. http://zone.portail.ext/path/to/ressource.ext et pas /path/to/ressource.ext)
     * @param int $num Status http
     * @param string $url Url de redirection
     */
    function HTTPStatus($num, $url = false, $customLogParam=false, $generateObject = true) {
    	// Ensure we didn't already sent a higher (worse) httpStatus
    	$alreadySentHttpStatus = Application::getHttpStatus();
    	if(!$alreadySentHttpStatus or $alreadySentHttpStatus<$num){

	        // On commence par vérifier et "completer" l'url s'il y en a besoin
	        // (voir les remarques sur la "completion" dans les commentaires de la fonction...
	        checkAndCompleteUrl($url);
	        // On ne fait le traitement que si ce n'est pas une redirection en boucle
	        if (!isSelfRedirect($url, $num)) {
	            $http = getArHttpStatus();

	            // Controler le cas spécifique de la nécessité de créer un objet
	            // corrige le bug des comm comm_press et index.html
	            if($generateObject) {
    		        //Google Analytics Bad Http Status Tracking
    	    	    if (mb_substr($num, 0, 1, PROJECT_CHARSET) > 2) { #sharepoint issue 5681
    	    	        $page = Application::getPage();
    	    	    }
	            }
            if(!headers_sent()) {
	    	      header($http[$num]);
            }

	    	    //Save the httpStatus
	    	    Application::setHttpStatus($num);
	            switch ($num) {
	                case '403':
	                case '404':
	                case '410':
			        case '500':
						// Construire l'url de la page de redirection
						$debUrl = "https://www.";
                    	if(Application::getSiteName() != "www") {
                    		$debUrl = "https://" . Application::getSiteName() . ".www.";
                    	}
                    	// Donner le numéro code d'erreur http et l'url vers laquel la page devra rediriger,
	                   	// en paramêtre POST de la page d'erreur
	                   	// Définir l'url de la page d'erreur
                   	    $urlRedirect = $debUrl . make_fin_url(Application::getLanguage()) . '/PageError.html';

                        // Contrôle pour éviter une forkbomb de process apache / un suicide par DDOS local.
                        if(TRUE === Application::isSetRequestParameter('isHttpStatusFunCurlCall')) {
                            require_once(LEGACY_PATH . 'scripts/mail_multipart.fun.php');
                            $to      = 'dev-error-prod@virtual-expo.com';
                            $subject = "[".Application::getSiteId()."] HTTPStatus.fun.php : La page d'erreur tente un appel curl vers elle-même";
                            $html    = null;
                            $text    = __FILE__ . ':' . __LINE__." \r\n".var_export($_SERVER, TRUE);
                            $moreheader = NULL;
                            $format     = 'TXT';
                            mail_htmltxt($to, $subject, NULL, $text, NULL, 'TXT');
			    die;
                        }

                   	    // Définir le tableau des paramêtres POST
                   	    $fields = array(
                            'num' => urlencode($num),
                            'url' => urlencode($url),
                            'isHttpStatusFunCurlCall' => 1
                        );

                        $fields_string = "";
                        // Mettre sous forme d'url les paramêtre définis precedement
                        foreach($fields as $key=>$value) {
                            $fields_string .= $key.'='.$value.'&';
                        }
                        $fields_string = rtrim($fields_string, '&');
	            		// Définir le status de la page à renvoyer
	            		$urlTool = new UrlTool();
	            	    $status = $urlTool->getStatusLibelle($num);
                        if(!headers_sent()) {
            				header('Status: '. $status,true);
                        }
						// Initialiser l'aspiration de la page d'erreur
                        $curl_req = curl_init($urlRedirect);
                        // Définir l'option de recupération du code retourné
                        curl_setopt($curl_req, CURLOPT_RETURNTRANSFER, true);
                        // Définir la méthode POST et le nombre d'arguments à passer
                        curl_setopt($curl_req,CURLOPT_POST,count($fields));
                        // Définir les parametres...
                        curl_setopt($curl_req,CURLOPT_POSTFIELDS,$fields_string);
                        // Executer l'aspiration
                        $body = curl_exec($curl_req);
                        // Afficher le contenu de la page aspirée
                        print $body;
                        // Fermer la connexion
                        curl_close($curl_req);
	                    die();
	                    break;
	                case '302':
	                    if(empty($url)){
	                        $url = 'https://'.Application::getSiteName().'.'.make_fin_url(Application::getLanguage()).'/';
                          if(!headers_sent()) {
	                          header('Location: '.$url);
                          }
	                        die();
	                    }
	                    break;
	                default :
	                    if($url){
                          if(!headers_sent()) {
	                          header('Location: '.$url);
	                          header('Connection: close');
                          }
	                        die();
	                    }
	            }
	        }
    	}
	    return false;
    }

    /**
     * Vérifie si on n'est pas en train de générer une redirection sur une url identique et logue les erreurs détectées.
     * Appellé depuis HTTPStatus() (pas vraiment prévu pour être fait appellé ailleurs...)
     * @param string $url L'url de redirection qui a été générée.
     * @return boolean Est-ce qu'on redirige en boucle ?
     */
    function isSelfRedirect($url, $num) {
        if (!empty($url)) {
            // On débarasse l'url de redirection des éventuelles ancres et variable get
            preg_match('/[^#?]*/', $url, $result);
            $detectedUrl = $result[0];
            // On vérifie que l'url "nettoyée" n'est pas la même que celle demandée et qu'il ne s'agit pas de la page de garde avec une requête get
            $homePageRegexp = '/^http:\/\/[^.]*\.(?:[^.]*\.)?(?:archiexpo|nauticexpo|directindustry|medicalexpo|agriexpo|aeroexpo)\.[^.]*\/$/';
            $legitimateHomeRedirect = false;
            if(preg_match($homePageRegexp, $url) and preg_match('/&/', Application::getServerValue('QUERY_STRING'))){
            	$legitimateHomeRedirect = true;
            }
            if(!$legitimateHomeRedirect and $detectedUrl == Application::getServerValue('SCRIPT_URI')){
                // Si on a généré une redirection en boucle on fait une alerte avec LogManager.
                $warningMessage = date("Y-m-d H:i:s") . " => HTTPStatus(): redirection en boucle\n";
                $warningMessage .= "Url: " . $url . "\n";
                $warningMessage .= "La redirection (" . $num . ") a été annulée\n";
                $warningMessage .= "dump de variables pour le debug si besoin\n";
                $warningMessage .= "\$_SERVER => " . var_export($_SERVER, true) . "\n";
                $warningMessage .= "\$_COOKIE => " . var_export($_COOKIE, true) . "\n";
                $warningMessage .= "\$_POST => " . var_export($_POST, true) . "\n";
                $warningMessage .= "\$_GET => " . var_export($_GET, true) . "\n";
                $warningMessage .= "\$_ENV => " . var_export($_ENV, true) . "\n";
                $warningMessage .= "---------------------------------------------------------\n\n";
                $objLog = new GestionLog();
    			$logFile = $objLog->generateFileFullPath('suivi_redirection/'.Application::getSiteId().'_redirectionEnBoucle_' . date('Ymd') . '.log',"Weekly");
                $logManager = new LogManager();
                $logManager->setLogMsgBrut(true);
                $logManager->log($warningMessage, 'SELF_REDIRECT', $logFile, FALSE);
                return true;
            }
        }
        // Si on est arrivé jusqu'ici, ce n'est pas une redirection en boucle...
        return false;
    }

    /**
     * Vérifie et "complète" une url si celle-ci ne contient pas tous les éléments necessaires.
     * Attention: c'est une méthode de "rattrapage par défaut".
     * Toutes les urls passées à HTTPStatus devrait normalement être complète.
     * On cache donc la misère en rajoutant par défaut un http s'il manque et un nom de site par défaut (www.<portail>.<extensionLangue>) si aucun n'a été détecté.
     * @param string $url L'url à vérifier (et à completer)
     */
    function checkAndCompleteUrl(&$url) {
        if(!empty($url)) {
            //complement éventuel à rajouter à l'url (initialisation)
            $urlStartComplement = '';
            //Avec cette regexp on va vérifier si l'url semble correctement construite (url VE, complete ou pas).
            //Les url complète qui ne sont pas VE (pas de siteLabel trouvé) ne passe passent pas ce filtre.
            $siteLabelUrl = mb_strtolower(Application::getSiteLabel(), PROJECT_CHARSET);
            $currentLanguage = Application::getLanguage();
            $isUrlCompleteRegexp = '|^(https://)?(?:[^.]*\.(?:[^.]*\.)?('.$siteLabelUrl.')\.[^./]*)?/.*|';
            if(preg_match($isUrlCompleteRegexp, $url, $pregResult)){
                //si l'url ne contient pas de https, on l'ajoute.
                if(empty($pregResult[1])) {
                    $urlStartComplement .= 'https://';
                }
                //si l'url ne contient pas non plus de nom de site on l'ajoute.
                if(empty($pregResult[2])){
                	//@todo
					if(Application::isSetServerVariable('HTTP_HOST')){
                		$urlStartComplement .= Application::getServerValue('HTTP_HOST');
                	}
					else{
						$urlStartComplement .= Application::getSiteName().'.'.make_fin_url($currentLanguage);
					}
                }
            }
            //On rajoute le complement éventuel à l'url
            $url = $urlStartComplement . $url;
        }
    }

    /**
     * Retourne un tableau de headers HTTP 1.1 indexé par status HTTP
     * @return array (int Status => string header HTTP/1.1)
     */
    function getArHttpStatus() {
        $http = array (
	        100 => "HTTP/1.1 100 Continue",
	        101 => "HTTP/1.1 101 Switching Protocols",
	        200 => "HTTP/1.1 200 OK",
	        201 => "HTTP/1.1 201 Created",
	        202 => "HTTP/1.1 202 Accepted",
	        203 => "HTTP/1.1 203 Non-Authoritative Information",
	        204 => "HTTP/1.1 204 No Content",
	        205 => "HTTP/1.1 205 Reset Content",
	        206 => "HTTP/1.1 206 Partial Content",
	        300 => "HTTP/1.1 300 Multiple Choices",
	        301 => "HTTP/1.1 301 Moved Permanently",
	        302 => "HTTP/1.1 302 Found",
	        303 => "HTTP/1.1 303 See Other",
	        304 => "HTTP/1.1 304 Not Modified",
	        305 => "HTTP/1.1 305 Use Proxy",
	        307 => "HTTP/1.1 307 Temporary Redirect",
	        400 => "HTTP/1.1 400 Bad Request",
	        401 => "HTTP/1.1 401 Unauthorized",
	        402 => "HTTP/1.1 402 Payment Required",
	        403 => "HTTP/1.1 403 Forbidden",
	        404 => "HTTP/1.1 404 Not Found",
	        405 => "HTTP/1.1 405 Method Not Allowed",
	        406 => "HTTP/1.1 406 Not Acceptable",
	        407 => "HTTP/1.1 407 Proxy Authentication Required",
	        408 => "HTTP/1.1 408 Request Time-out",
	        409 => "HTTP/1.1 409 Conflict",
	        410 => "HTTP/1.1 410 Gone",
	        411 => "HTTP/1.1 411 Length Required",
	        412 => "HTTP/1.1 412 Precondition Failed",
	        413 => "HTTP/1.1 413 Request Entity Too Large",
	        414 => "HTTP/1.1 414 Request-URI Too Large",
	        415 => "HTTP/1.1 415 Unsupported Media Type",
	        416 => "HTTP/1.1 416 Requested range not satisfiable",
	        417 => "HTTP/1.1 417 Expectation Failed",
	        500 => "HTTP/1.1 500 Internal Server Error",
	        501 => "HTTP/1.1 501 Not Implemented",
	        502 => "HTTP/1.1 502 Bad Gateway",
	        503 => "HTTP/1.1 503 Service Unavailable",
	        504 => "HTTP/1.1 504 Gateway Time-out"
        );
        return $http;
    }
}
?>
