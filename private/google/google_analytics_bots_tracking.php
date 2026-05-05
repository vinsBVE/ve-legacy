<?php
require_once(Application::getPathBeginning().'/private/google/google_analytics_bots_tracking_patterns.php');

function getBotname($bots) {
	$botname = array();
	foreach( $bots as $pattern => $bot ){
		if (preg_match('#'.$pattern.'#i', $_SERVER['HTTP_USER_AGENT']) == 1 ){
			$botname[] = preg_replace( "/\\s{1,}/i" , '-' , $bot);		//Bot Name
			break;
		}
	}
	return $botname;
}

#Input InsertBots ( 'Domain' , 'Urchin Code U-XXXXXX-XX' , 'first number in your __utma cookie' )
/**
 *
 * @param unknown_type $domain Host Name, which is a URL-encoded string.
 * @param unknown_type $gacode Account String. Appears on all requests.
 * @param unknown_type $utma This cookie is typically written to the browser upon the first visit to your site from that web browser(A domain hash)
 * @param unknown_type $bots
 * @param unknown_type $os
 * @param unknown_type $referer
 * @return void|void|void
 */
function InsertBots ( $domain , $gacode , $utma , $bots , $os , $referer = false)	{
	if(!is_array($bots)) {
		$bots = array($bots);
	}

	#S'il existe un referer le script s'arrete car les robots n'ont pas de referer.
	if( !empty( $_SERVER["HTTP_REFERER"] ) AND !$referer){
		return;
	}

	#Si le visiteur renvoi un OS connu il ne s'agit pas d'un robot. On sort de la fonction.
	if (isset($os) && !empty($os)) {
		foreach( $os as $pattern => $o ){
			if ( preg_match( '#'.$pattern.'#msi' , $_SERVER["HTTP_USER_AGENT"] ) == 1 AND !$referer){
				return;
			}
		}
	}
	#On verifie de quel bot il s'agit puis on l'insert dans GA.
	$customVar = 'Robot';
	foreach($bots as $botname) {
		if(preg_match('/HttpStatus_/i', $botname)) {
			$customVar = 'Status';
		}

		$uri = $_SERVER["REQUEST_URI"];								//Resquested URI by Crawler

		$var_utmn = rand( 1000000000,9999999999 );							//random request number
		$var_utmdt = '';//urlencode( wp_title() );							//Nom de la page visitée
		$var_server = gethostbyaddr( Application::getVisitorIp() ); 			//server url => pour le crawler Remote host, nom qualifié de la machine cliente
		$var_utmr = !empty($_SERVER["HTTP_REFERER"])?$_SERVER["HTTP_REFERER"]:'-';
		$var_utmp = $uri;													//Page vue par le visiteur
		$var_random = rand( 1000000000,2000000000 ); 						//number under 2147483647
		$var_now = time(); 													//today

		// docs for GA variables
		// http://code.google.com/apis/analytics/docs/tracking/gaTrackingTroubleshooting.html
		$urchinUrl = '';
		$urchinUrl .= 'http://www.google-analytics.com/__utm.gif?';
		$urchinUrl .= 'utmwv=1';						//Tracking code version
		$urchinUrl .= '&utmn='.$var_utmn;				//Nb au hasard(Unique ID generated for each GIF request to prevent caching of the GIF image.)
		$urchinUrl .= '&utmsr=-';						//Resolution ecran(Screen resolution)
		$urchinUrl .= '&utmsc=-';						//Qualite ecran(Screen color depth)
		$urchinUrl .= '&utmul=-';						//Langue du navigateur(Browser language)
		$urchinUrl .= '&utmje=0';						//Java enabled(Indicates if browser is Java-enabled. 1 is true.)
		$urchinUrl .= '&utmfl=-';						//Flash version
		$urchinUrl .= '&utmdt='.$var_utmdt;				//Nom de la page visitée(Page title, which is a URL-encoded string.)
		$urchinUrl .= '&utmhn='.$domain;				//Nom du site Web(Host Name, which is a URL-encoded string.)
		$urchinUrl .= '&utmr='.$var_utmr;				//pas de referer(Referral, complete URL.)
		$urchinUrl .= '&utmp='.$var_utmp;				//Page Vue par le visiteur(Page request of the current page. )
		//$urchinUrl .= '&utme=-';						//Nombre???(Objet*Action*Label) => 5(Robots*Bot Name*Pathname)
		$urchinUrl .= '&utmac='.$gacode;				//Numero de compte analytics(Account String. Appears on all requests.)
		$urchinUrl .= '&utmcc=__utma%3D'.$utma.'.'.$var_random.'.'.$var_now.'.'.$var_now.'.'.$var_now.'.1%3B%2B__utmb%3D'.$utma.'%3B%2B__utmc%3D'.$utma.'%3B%2B__utmz%3D'.$utma.'.'.$var_now.'.1.1.utmccn%3D(organic)%7Cutmcsr%3D'.$botname.'%7Cutmctr%3D'.$uri.'%7Cutmcmd%3Dorganic%3B%2B__utmv%3D'.$utma.'.'.$customVar.'%20hostname%3A%20'.$var_server.'%3B';

		// docs for utmcc(Cookie values. This request parameter sends all the cookies requested from the page.)
		// http://code.google.com/apis/analytics/docs/concepts/gaConceptsCookies.html
		// http://www.randycullom.com/chatterbox/archives/2008/10/google_analytic.html
		// __utma=<domain hash>.<unique visitor id>.<timstamp of first visit>.<timestamp of previous (most recent) visit>.<timestamp of current visit>.<visit count>

		#Injection de la page dans Google Analytics
		require_once(Application::getPathBeginning().'/private/google/curl_detached.php');
		curl_detached($urchinUrl);
		return;
	}
}

/**
 * Soumission de la recherche interne sur le site à Analytics (classique et Universal).
 *
 * @param string $domain    Host Name, which is a URL-encoded string.
 * @param string $gacode    Account String. Appears on all requests.
 * @param string $utma      This cookie is typically written to the browser upon the first visit to your site from that web browser(A domain hash).
 * @param string $searchUri Search Uri.
 * @param string $uaId      ID Universal Analytics.
 *
 * @return void
 */
function googleAnalyticsInsertSearch( $domain , $gacode , $utma , $searchUri, $uaId) {
	if (TRUE === empty($_SERVER["HTTP_REFERER"])) {
		return;
	}

    $uri = $_SERVER["REQUEST_URI"];                 					//Resquested URI by Crawler
    $customVar = '';
    $var_utmn = rand( 1000000000,9999999999 );							//random request number
    $var_server = gethostbyaddr( Application::getVisitorIp() ); 			//server url => pour le crawler Remote host, nom qualifié de la machine cliente
    $var_utmr = !empty($_SERVER["HTTP_REFERER"])?$_SERVER["HTTP_REFERER"]:'-';
    $var_utmp = urlencode($searchUri);													//Page vue par le visiteur
    $var_random = rand( 1000000000,2000000000 ); 						//number under 2147483647
    $var_now = time(); 													//today

    // docs for GA variables
    // http://code.google.com/apis/analytics/docs/tracking/gaTrackingTroubleshooting.html
    $urchinUrl = '';
    $urchinUrl .= 'http://www.google-analytics.com/__utm.gif?';
    $urchinUrl .= 'utmwv=5.4.3';						//Tracking code version
    $urchinUrl .= '&utmn='.$var_utmn;				//Nb au hasard(Unique ID generated for each GIF request to prevent caching of the GIF image.)
    $urchinUrl .= '&utmhn='.$domain;				//Nom du site Web(Host Name, which is a URL-encoded string.)
    $urchinUrl .= '&utmdt=-';				//Nom de la page visitée(Page title, which is a URL-encoded string.)
    $urchinUrl .= '&utmr='.$var_utmr;				//pas de referer(Referral, complete URL.)
    $urchinUrl .= '&utmp='.$var_utmp;				//Page Vue par le visiteur(Page request of the current page. )
    $urchinUrl .= '&utmac='.$gacode;				//Numero de compte analytics(Account String. Appears on all requests.)
    $urchinUrl .= '&utmcc=__utma%3D'.$utma.'.'.$var_random.'.'.$var_now.'.'.$var_now.'.'.$var_now.'.1%3B%2B__utmz%3D'.$utma.'.'.$var_now.'.1.1.utmcsr%3Db%7Cutmccn%3D(referral)%7Cutmcmd%3Dreferral%3B';

    require_once(Application::getPathBeginning().'/private/google/curl_detached.php');
    curl_detached($urchinUrl);

    // Universal Analytics.
    $uaUrl = 'http://www.google-analytics.com/collect';
    $uaUrl .= '?v=1';                       // version.
    $uaUrl .= '&tid='.$uaId;                // GA profile ID.
    $uaUrl .= '&cid=555';                   // Anonymous Client ID.
    $uaUrl .= '&t=pageview';                // Pageview hit type.
    $uaUrl .= '&dh='.$domain;               // Document hostname.
    $uaUrl .= '&dp='.urlencode($searchUri); // Page.
    $uaUrl .= '&dt=internal-search';               // Title.
    curl_detached($uaUrl);

    return;
}

?>
