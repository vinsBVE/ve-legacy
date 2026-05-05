<?php
/**
 * A very simple listener, to send a mail with error message when there is a fatal error.
 */
include_once(Application::getPathBeginning().'/scripts/HTTPStatus.fun.php');
class FatalErrorServiceUnavailableObserver implements SplObserver{
	public function update(SplSubject $errorHandler){
		// Attention résolution incident 2095 à supprimer
		// après résolution ...
		// Stack trace des erreurs 503
		$exception = $errorHandler;
		// Traçage dans un buffer de l'exportation de l'erreur
		// permet de récupérer des données lisibles
		ob_start();
		var_export($exception);
		$donnees = ob_get_clean();
		// Verifier si il s'agit d'un batch
		$client = $_SERVER['REQUEST_URI'];
		if(!isset($_SERVER['REQUEST_URI'])) {
			$client = "BATCH";
		}
        $logPath = '/home/dirind/www/logs/' . Application::getSiteId() . '/' . Application::getSiteName() . '/trace503.log';
		$fp = fopen(
			$logPath,
			'a+');
		// Vérification ouverture du fichier de log
		if(!$fp) {
			throw new Exception("Ouverture du fichier de log des erreurs 503 impossible - " . $logPath);
		}

        $httpReferer = "none";
        if (TRUE === isset($_SERVER['HTTP_REFERER'])) {
            $httpReferer = $_SERVER['HTTP_REFERER'];
        }

        $urlParams = array();
        if (TRUE === isset(${'_'.$_SERVER['REQUEST_METHOD']})) {
            $urlParams = ${'_'.$_SERVER['REQUEST_METHOD']};
        }

		// Ecriture des stacks trace dans le log
		// On récupère les traces
		// l'adresse IP client
		// L'user agent
		// Le type de client (page demandée ou si cela provient d'un batch)
		fwrite($fp,
			"===============================================================\n" .
			$donnees . "\n\n" .
			date("Y/m/d H:i") ."\n" .
			Application::getVisitorIp() . "\n\n" .
			$_SERVER['HTTP_USER_AGENT'] . "\n" .
			$_SERVER['HTTP_HOST'] . "\n" .
			"client : " . $client . "\n\n" .
            "APPEL: " .
            "------ " .
            "- Methode = " . $_SERVER['REQUEST_METHOD'].
            "- Args = " . var_export($urlParams, true).
            "OBJET GLOBAL:" .
            "-------------" .
            "- SCRIPT_URI = " .Application::getScriptUri().
            "- QUERY_STRING = " .Application::getQueryString().
			"- REFERER = " . $httpReferer .
			"===============================================================\n"
		);
		// Fermer le fichier
		fclose($fp);
		//When a fatal error occurs, we send an HTTP Status 503
		ob_clean();

        // On lance la redirection 503 si on n'est pas en mode 'BATCH'.
        if (FALSE === Application::getIsCron()) {
            HTTPStatus(503);
        }
	}
}
?>
