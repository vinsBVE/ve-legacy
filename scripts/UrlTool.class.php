<?php
/**
 * @addtotheme Url
 * Classe permettant de récupérer, vérifier ou générer des Urls.
 * Le but est d'assurer l'homogénéité des Urls servies, de n'avoir qu'une url pour une même page, çàd d'éviter le "duplicate content".
 * Toutes les demandes de pages passent par cette classe pour vérification, correction, redirection.
 * Toutes les créations de liens doivent aussi passer par cette classe.
 */

include_once Application::getPathBeginning() . '/private/GestionLog.class.php';
include_once Application::getPathBeginning() . '/restricted/lib/LibVisiteur.php';
include_once Application::getPathBeginning() . '/restricted/lib/LibUrl.class.php';

class UrlTool {

    /**
     * Pour la compatibilité avec objets élements / visuel et Globalvar
     * @var string
     */
    var $ID = 'urltool';
    /**
     * url demandée $_GET['TraitementGlobalURL']
     * ex : "/cat/combinaisons-vetements-accessoires-AA.html"
     * @var string
     */
    var $url;
    /**
     * première partie de l'url demandée ex : "http://pdf.nauticexpo.fr"
     * @var string
     */
    var $deb_url;
    /**
     * clé obtenue par l'application des regexp sur l'url
     * @var string
     */
    var $key;
    /**
     * tokens obtenus par l'application des regexp sur l'url
     * @var array
     */
    var $tokens;
    /**
     * Objet de type UrlStrategy permettant d'assurer les traitements
     * spécifiques à chaque type d'url
     * @var Url
     */
    var $strategy;
    /**
     * Path du fichier de log pour les urls mal formées avec referer est externe
     * @var string
     */
    var $log_external_path;
    /**
     * Path du fichier de log pour les urls mal formées avec referer est interne
     * @var string
     */
    var $log_internal_path;
    /**
     * Est ce que je construit l'objet juste pour récupérer des infos.
     * @var bool
     */
    var $urlInfo = false;
    /**
     * Url de redirection. Valorisée dans la methode logRedirect()
     * si on est en mode de vérification d'url (getInfoFromUrl)
     * @var string
     */
    var $urlRedir;
	/**
	 * @var int
	 */
	var $HttpStatus;

    /**
     * Gestionnaire des trad i18n.
     *
     * @var LabelManager
     */
    private $_labelManager;

	/**
	 * @param bool $init [optional]
	 * @param string $url [optional]
	 * @param bool $verif [optional]
	 * @param string $langue [optional]
	 * @return
	 */
    public function __construct($init = false, $url = '', $verif =  true, $langue=''){
        $this->_labelManager = Application::getLabelManager();

		if(!empty($url)){
        	// Je construit mon obj juste pour obtenir des info sur l'url donnée en param.
            $this->urlInfo = TRUE;
        }
        //Récupération de l'url demandée.
        if(empty($url)){
            $this->url = Application::getRequestParameterValue('TraitementGlobalURL');
			// sur une adresse de la forme http://www.directindustry.com/
            if($this->url == "/index.html"){
                $this->url = "/";
            }
			Application::getNoteDebug()->Comment('$this->url : '.$this->url);
			$ts = strftime("%d%m%y");
	        if(Application::getContext() == 'DEV'){
	        	$ts .= '_DEV';
			}
	        $objLog = new GestionLog();
	    	$this->log_external_path = $objLog->generateFileFullPath('suivi_redirection/'.Application::getSiteId().'_invalid_url_'.$ts.'_ext.log', 'Weekly');
	        $this->log_internal_path = $objLog->generateFileFullPath('suivi_redirection/'.Application::getSiteId().'_invalid_url_'.$ts.'_int.log', 'Weekly');
            //Si l'appel est le résultat d'une redirection sur TraitementGlobal, on vire cette référence ici
			//(c'est le cas quand on passe par lighttpd pour le robots.txt par exemple).
			//Sinon on a un deb_url qui contient cette référence et on est redirigé plus tard en 410.
			$scriptUri = str_replace('/scripts/TraitementGlobal.php', '', Application::getServerValue('SCRIPT_URI'));
			//Récupération de la première partie de l'url.
            if($this->url != '/'){
                $this->deb_url = str_replace($this->url, '', addslashes($scriptUri));
            }
            elseif(empty($this->deb_url)){
                $this->deb_url = mb_substr($scriptUri, 0, -1, PROJECT_CHARSET);
                if(preg_match("/\/index.html$/", $scriptUri) || preg_match("/\/index.htm$/", $scriptUri)){
                    $this->key = "accueil";
                    if (mb_strpos($this->deb_url, "pdf.", 0, PROJECT_CHARSET) !== false){
                        $this->key = "accueil_pdf";
                    }
                    if (mb_strpos($this->deb_url, "virtual-expo.", 0, PROJECT_CHARSET) !== false){
                        $this->key = "accueil_ve";
                    }
                    $this->logRedirect(301, $this->getFullUrl($this->key, array()));
                }
            }
    		Application::getNoteDebug()->Comment('$this->deb_url : '.$this->deb_url);
        }
        else{
        	$decoupe_url = self::decoupeUrlForInfo($url);
            $this->url = $decoupe_url['path'];
            $this->deb_url = $decoupe_url['zone'].'.'.$decoupe_url['domaine'].'.'.$decoupe_url['extension'];
			Application::getNoteDebug()->Comment('$this->url : '.$this->url);
        }
        if($init){
            $this->init($verif, $langue);
		}
    }

    /**
     * Prend en paramètre une url et retourne un tableau avec les morceaux qui ont été reconnus
     * @param string $url
     * @return array Morceau
     *          zone 			 => sous domaine (avec éventuellement le dev aussi) (i.e. www ou devf.pdf)
     *          domaine 		 => nom de domaine (i.e. directindustry)
     *          extension 		 => extesion (i.e. com, de ...)
     *          path 			 => url complete après le nom de domaine (i.e. /, /cat/xxxx-34.html ...)
     *          hasQueryOrAnchor => est-ce que l'url a des param GET et/ou une ancre
     */
    public static function decoupeUrlForInfo($url){
        // Expression pour la reconnaissance des url. Retourne des groupes indéxés par leur nom:
        // zone, domaine, extension, path et queryOrAnchor
        $urlRegexp = "/^http:\/\/(?<zone>(?:(?:(?:dev(?:[A-Za-z]*))|(?:(?:di|ae|ne|me|ag|ar)(?:[0-9]*)))\.)?(?:(?:img|pdf|news|admin|www|preprod|classified)\.)?)(?<domaine>[^\.]*(?:industr|nautic|archi|medical|agri|aero)[^\.]*)\.(?<extension>[^\/]*)(?<path>\/[^\?#]*)(?<queryOrAnchor>[\?#][^?#]*){0,2}$/";
        // Array de retour de résultat par défaut
        $decoupeResult = array(
			'zone' 			   => '',
            'domaine' 		   => '',
            'extension' 	   => '',
            'path' 			   => '',
            'hasQueryOrAnchor' => false
		);
        // Si l'url donnée passe dans notre filtre, on renseigne les paramètres
        if(preg_match($urlRegexp, $url, $decoupe_url)){
            // je n'ai pas réussi à faire une regexp qui retienne la zone sans le point final
            // a cause de la zone pouvant être "double" en dev (devf.www.xxx...).
            // Du coup, on enlève le . ici avant de retourner le résultat.
        	$decoupeResult['zone'] 		= mb_substr($decoupe_url['zone'], 0, -1, PROJECT_CHARSET);
        	$decoupeResult['domaine'] 	= $decoupe_url['domaine'];
        	$decoupeResult['extension'] = $decoupe_url['extension'];
        	$decoupeResult['path'] 		= $decoupe_url['path'];
        	if(isset($decoupe_url['queryOrAnchor']) and $decoupe_url['queryOrAnchor'] != ''){
                $decoupeResult['hasQueryOrAnchor'] = true;
        	}
        }
        // Retour du résultat
        return $decoupeResult;
    }

 	/**
     * Définir le message à retourné dans le haeder en fonction du code d'erreur
     * passé en parametre
     * @param unknown_type $num
     */
    public static function getStatusLibelle($codeErreur) {
    	switch ($codeErreur) {
    		// L'authentification est refusée. Contrairement à l'erreur 401, aucune demande d'authentification ne sera faite
    		case 403:
    			return "403 Forbidden";
    			break;

    		// Document non trouvé
    		case 404:
    			return "404 Not Found";
    			break;

    		// La ressource est indisponible et aucune adresse de redirection n'est connue
    		default:
    			return "410 Gone";
    			break;
    	}
    }

    /**
     * Initialise l'objet pour traiter l'url en cours
     */
    function init($verif = true, $langue=''){
        // reconnaissance de l'url par le tableau d'expression régulière
        $this->tabRegExp = $this->getTabRegExp($langue);
        foreach ($this->tabRegExp as $k => $exp){
			if(preg_match("/".$exp."/",$this->url,$tok)){
                $this->tokens = $tok;
                if($k=="accueil"){
                    if (mb_strpos($this->deb_url, "pdf.", 0, PROJECT_CHARSET)!==false){
                        $this->key = "accueil_pdf";
                    }
                    else if (mb_strpos($this->deb_url, "virtual-expo.", 0, PROJECT_CHARSET)!==false){
                        $this->key = "accueil_ve";
                    }
                    else{
                        $this->key = $k;
                    }
                }
                else{
                	$this->key = $k;
                }
                break;
            }
        }
		// Création initialisation de l'objet Strategy correspondant.
		$this->setKey($this->key, $verif);

        if("sans_traitement" == $this->key) {
            if(TRUE == preg_match("/^.*(pngbehavior\.htc)$/", $_SERVER['REQUEST_URI'])) {
			    include_once('/home/dirind/www/'.Application::getSiteName().'/scripts/HTTPStatus.fun.php');
			    $urlRedir = 'https://' . Application::getServerValue('HTTP_HOST');
                HTTPStatus(404, $urlRedir, FALSE, FALSE);
            }
        }
    }

    /**
     * Verifier que les parametre "CatID" et "Cat"
     * présent dans certaines URL sont bien en majuscule.
     * En effet ont référencés ces pages avec la catégorie passé en minuscule
     * et le résultat de la page n'est pas cohérent.
     * Nous allons donc rediriger de façon permanente ces pages pour corriger
     * l'indexation...
     * Permet le contournement et la correction du bug n°2155
     *
     * @return
     */
    private function verifierCategorieMajuscule() {
    	if(count($this->getArgs()) > 0) {
	    	// Controler l'existence de l'objet strategy
	    	// Cette objet est plus bas niveau
	    	// il a la charge de la gestion des catégories
			if(is_object($this->strategy)) {
				$rediriger = false;
				// Analyser tous les éléments de catégorie
		    	foreach(array($this->getArgs()) as $tab) {
					foreach($tab as $key => $val) {
						// Controler que la categorie est en minuscule
						if((preg_match("#[a-z]#", $val)) && (preg_match("#Cat|CatID|sousCat|Lettre#", $key))) {
							// Réinitialiser la valeur de l'id catégorie
							$this->strategy->setArgs($key, mb_strtoupper($val, PROJECT_CHARSET));
							// Signaler à la redirection qu'elle doit s'effectuer
							$rediriger = true;
						}
					}
				}
				// Redirection necessaire
				if($rediriger) {
					// On renvoi un code http de type 301 redirection permanente pour
					// réajuster l'indexation des pages par google
					header("Status: 301 Moved Permanently",true,301);
					// puis on redirige vers l'url corrigée
					header('Location: ' . $this->strategy->getFullUrl());
				}
			}
    	}
    }

    /**
     * Retourne les informations sur l'url passée en paramètre sous la forme d'un tableau.
     * Pour les infos retournées, voir la définition du tableau $arReturn à la fin de cette fonction.
     * @param string $url Url complète (i.e. http://server/path) à analyser
     */
    public function getInfoFromUrl($url,$ver = true){
    	//Si pas de param, on prend l'url enregistrée dans la propriété $this->url lors du traitement dans le constructeur
        if(empty($url)){
            $url = Application::getServerValue('SCRIPT_URI');
        }
        //On spécifie qu'on est dans le cadre d'une vérification d'url si jamais ca n'a pas déjà été fait dans le constructeur.
        $this->urlInfo = true;
        //On commence par stocker les morceaux d'url en reconnaissant le patern le plus général : [domaine].[portail].[extension][/reste/de/l'url])
        //Si on ne passe pas cette regexp, ce n'est pas une url virtual expo.
        $decoupe_url = self::decoupeUrlForInfo($url);
        $this->url = $decoupe_url['path'];
        $this->deb_url = 'https://'.$decoupe_url['zone'].'.'.$decoupe_url['domaine'].'.'.$decoupe_url['extension'];
        //On charge la liste des expressions régulière permettant de reconnaitre les contextes des urls et on reconnait la clé correspondante
        $tabRegExp = $this->getTabRegExp();
        $deb_url = $this->deb_url;
        foreach($tabRegExp as $k => $exp){
            if(preg_match('/'.$exp.'/', $url, $tok)){
                $this->tokens = $tok;
                if($k == 'accueil'){
                    if (mb_strpos($deb_url, 'pdf', 0, PROJECT_CHARSET) == 7){
                        $key = 'accueil_pdf';
                    }
                    else{
                        $key = $k;
                    }
                }
                else{
                    $key = $k;
                }
                break;
            }
        }
        $this->setKey($key, $ver, true);
        //On récupère la stratégie url correspondant à cette clé (ne retourne rien si la clé est vide ou non valide).
		//Envoi également une erreur utilisateur, il faudrait peut être s'en servir ou la transformer en exception
		$strat = $this->strategy;
        //On récupère les arguments de l'url reconnus par la strategie, false si on a rien ou pas de stratégie reconnue.
        $arReturn['args'] = $this->getArgs();
        //@popmodif OCL 24.01.2008. On intègre l'info sur la pagination de l'url.
		//A passer en appel statique quand c'est possible (avec modif de déclaration de la méthode également).
        $arReturn['urlIsPaginated'] = self::isUrlPaginated($arReturn['args']);
        //Si on a bien reconnu une stategie, on intègre les infos
        if($strat instanceof Url){
            $myUrl 	  = $strat->get($key,$arReturn['args'], Application::getLanguage());
            $fullUrl  = $strat->getFullUrl($key, $arReturn['args'], Application::getLanguage());
            $args4log = $strat->getArgs4log();
            $err_msg  = $strat->getErrorMessage();
        }
        //Si on a pas de stratégie, l'url était pourrie: on met des messages d'erreur
        else{
            $key 	  = 'unknown key: no strategy found';
            $myUrl 	  = 'unknown myUrl: no strategy found';
            $fullUrl  = 'unknown FullUrl: no strategy found';
            $args4log = false;
            $err_msg  = array('unrecognised url: no strategy found');
        }
        $arReturn['key'] 		= $key;
        $arReturn['class'] 		= get_class($strat);
        $arReturn['tok'] 		= $tok;
        $arReturn['script'] 	= $this->getScript();
        $arReturn['url'] 		= $url;
        $arReturn['myUrl'] 		= $myUrl;
        $arReturn['fullUrl'] 	= $fullUrl;
        $arReturn['langue'] 	= Application::getLanguage();
        $arReturn['context'] 	= $this->getContext();
        $arReturn['args4log'] 	= $args4log;
        $arReturn['err_msg'] 	= $err_msg;
        $arReturn['HttpStatus'] = $this->HttpStatus;
        $arReturn['urlRedir'] 	= $this->urlRedir;

        return $arReturn;
    }

    /**
     * Retourne vrai si l'url comprend un élément de pagination
     * @param array $recognisedUrlArguments Le tableau des arguments url reconnu par la stategie
     * @return boolean
     */
    public static function isUrlPaginated($recognisedUrlArguments){
        $isPaginated = false;
        if(isset($recognisedUrlArguments['page'])){
            if($recognisedUrlArguments['page'] > 1){
                $isPaginated = true;
            }
        }
        return $isPaginated;
    }

    /**
     * defini la cle.
     * Puis selectionne la classe url et l'initialise.
     * @param string $cle La clé reconnue par rapport à l'url analysée.
	 * @param boolean $verif, qui permet de savoir si il faut verifier l'url ou non
	 * @param boolean $freshenStrategy Faut-il "rafraichir" la strategie Url correspondante ?
	 */
    function setKey($cle, $verif = true, $freshenStrategy = false){
        $this->key = $cle;
        if('indexphp' != $this->key) {
            $this->_setStrategy($verif, $freshenStrategy);
        }
    }

    /**
     * chargée d'initialiser un objet UrlStrategy en fonction de la clé en cours.
     * @param boolean $verif, qui permet de savoir si il faut verifier l'url ou non
	 * @param boolean $freshenStrategy Faut-il "rafraichir" la strategie Url correspondante ?
	 */
    function _setStrategy($verif = true, $freshenStrategy = false){
        if(empty($this->key)){
            $this->key = 'sans_traitement';
		}

        // On essaie de récupérer la statégie.
		$this->strategy =& $this->getStrategyByKey($this->key, $freshenStrategy);

        // Si aucune stratégie n'a été trouvé, on sort de la fonction pour éviter un segfault sur "$this->strategy->init($verif);".
		if(!is_object($this->strategy)){
            trigger_error("une cle a ete reconnue, mais l'objet strategy n'a pas pu etre instancie", E_USER_NOTICE);
            return;
        }
        $this->strategy->init($verif);
    }

    /**
     * génère une url (relative ex: "/press/equipements-de-securite-K.html")
     * @param $key cle donnant la stratégie à adopter (type d'url).
     * @param $ar_args paramètre de l'url (fournir prodMEA=>TRUE pour mettre un produit en avant)
     * @return string l'url resultat.
     */
    public function get($key, $ar_args, $l=''){
        $strat = $this->getStrategyByKey($key);
        $ar_args = $strat->traiteArgs($ar_args);
        return $strat->get($key,$ar_args,$l);
    }

    /**
     * génère une url complète avec "http://devd.news.archiexpo....." et tout ce qui faut
     * @param $key cle donnant la stratégie à adopter (type d'url).
     * @param $ar_args paramètre de l'url (fournir prodMEA=>TRUE pour mettre un produit en avant)
     * @return string l'url résultat.
     */
    public function getFullUrl($key, $args, $l='') {
        $strat = $this->getStrategyByKey($key);
        $args = $strat->traiteArgs($args);
        return $strat->getFullUrl($key, $args, $l);
    }

	/**
	 * retourne la cle en cours
	 * @return string
	 */
    function getKey() {
        return $this->key;
    }

    /**
	 * retourne les tokens de l'url en cours
	 */
    function getTokens() {
        return $this->tokens;
    }

    /**
     * retourne le chemin du script à éxécuter.
     */
    public function getScript(){
        return is_object($this->strategy) ? $this->strategy->getScript() : false;
    }

    /**
     * renvoie l'url demandée en cours de traitement.
     * @return string
     */
    public function getRequestUrl(){
        return $this->url;
    }

    /**
     * renvoie le debut de l'url demandée en cours de traitement.
     * @return string
     */
    public function getFullRequestUrl(){
        return $this->deb_url.$this->url;
    }
	/**
     * renvoie le debut de l'url (sous-domaine.domaine.tld).
     * @return string
     */
    public function getDebRequestUrl(){
        return $this->deb_url;
    }

    /**
	 * retourne le tableau des variables contenues dans l'url initialisées
	 */
    public function getArgs(){
        return is_object($this->strategy) ? $this->strategy->getInitializedArgs() : false;
    }

	/**
	 * @return string
	 */
    public function getSearchedKeyWord() {
    	$return = false;
    	$args = $this->getArgs();
		if(isset($args['MotCle'])){
			$return = $args['MotCle'];
		}
		else if(isset($args['MotClePDF'])){
			$return = $args['MotClePDF'];
		}
		return $return;
    }

    /**
	 * retourne le contexte de la page
	 */
    public function getContext(){
        return is_object($this->strategy) ? $this->strategy->getContext() : false;
    }

    /**
	 * Récupère la liste des variables à évaluer avant gestion des Headers
	 * @return array
	 */
    public function getEvalComp(){
        return array(
            "\$NoCadre=true;",
            "\$NoHeaderTag=true;",
            "\$NoPub=true;",
            "\$NoFooter=true;"
		);
    }

    /**
	 * Récupère le contenu des balises META grâce à l'objet strategy
	 */
    public function getHeaders(){
        return false;
    }

 	/**
	 * Improvment #3137
	 * @param string $key
	 * @return string/bool
	 */
    public function getSection(){
    	return is_object($this->strategy) ? $this->strategy->getSection() : false;
    }

    /**
     * Ticket #5570
     * @return string/bool
     */
    public function getRenderFilename(){
    	return is_object($this->strategy) ? $this->strategy->getRenderFilename() : false;
    }

	/**
	 * Gestion durée de vie et content type
	 */
    public function HeaderHttp() {
        switch( $this->key ) {
			case "sitemap" :
            case "sitemap_index" :
				header("Content-Type: text/xml; charset=" . PROJECT_CHARSET);
				break;
            case "xml" :
				header("Content-Type: text/xml; charset=" . PROJECT_CHARSET);
				break;
            default :
				header("Content-Type: text/html; charset=" . PROJECT_CHARSET);
				break;
        }
    }

    /**
     * Permet de faire un premier niveau de vérification,
     * redirections permanentes ou anciennes urls, afin de faire une éventuelle redirection le plus tôt possible.
     */
    protected function firstCheck(){
        $url = $this->url;
		//CAT20081117#2929
        if(preg_match("/\/pdf\/([^\/]+)\/([^\/]+)\/([^\/]+)[_-]([0-9]+)[_-]([0-9]+)(-_([0-9]*))?\.html$/", $url, $tok) && !preg_match("/\/pdf\/incatsoc\//",$url)){
			include_once('/home/dirind/www/'.Application::getSiteName().'/scripts/HTTPStatus.fun.php');
			$urlRedir = Application::getServerValue('HTTP_HOST').'/pdf/'.$tok[1].'/'.$tok[2].'/'.$tok[3].'-'.$tok[4].'.html';
			// On bypass le logRedirect pour pouvoir forcer le fait de ne pas construire l'objet Page dans ce cas qui n'est pas viable (4e param à FALSE).
            HTTPStatus(410, $urlRedir, FALSE, FALSE);
		}

        $ratesPagesUrlPattern = array("/^\/scripts\/rates(.*)\.php/",
                                      "/^\/pdf\/rates(.*)\.(php|html)/"
                                   );

        foreach ($ratesPagesUrlPattern as $pattern) {
            if (preg_match($pattern, $url, $matches)) {
                $homeUrl = $this->getFullUrl('accueil');
                HTTPStatus(410, $homeUrl, FALSE, FALSE);
                break;
            }
        }
	}

    /**
     * Permet de remplacer certaines extensions, réecriture accueil admin,
     * gestion des urls raccourcies (ex: www.directindustry.com/?s=32683 pour accéder a la fiche 32683),
     * gestion du /r/ = /restricted/
     * @todo replace_extension Cf VirtuelExpoEnvironement
     */
    public function replace_url(){
        include_once(Application::getPathBeginning().'/scripts/traitement_global/replace_url.fun.php');
        // permet de remplacer certaines extensions
        if(Application::isSetServerVariable('HTTP_HOST')){
            $new_url=replace_extension(Application::getServerValue('HTTP_HOST'));
            $new_url=str_replace(".;",".",$new_url);
            if($new_url != Application::getServerValue('HTTP_HOST') && Application::getSiteName()=="www"){
                $this->logRedirect(301,"https://".$new_url.Application::getServerValue('REQUEST_URI'));
            }
        }
        //accueil de l'admin
        //si on demande l'accueil de l'admin depuis l'exterieur on met un 403
        if((preg_match("/admin/", Application::getServerValue('HTTP_HOST')) && Application::getServerValue('REQUEST_URI') == "/") || preg_match("/\/private\//",Application::getServerValue('REQUEST_URI'))){
            include_once('/home/dirind/www/'.Application::getSiteName().'/scripts/Url.class.php');
            if(!Url::ipExterne()){
                if(preg_match("/admin/", Application::getServerValue('HTTP_HOST')) && Application::getServerValue('REQUEST_URI') == "/"){
                    $this->url = "/private/admin_index.php";
                }
                else{
                    $this->url = Application::getServerValue('SCRIPT_URL');
                }
            }
            else{
                include_once('/home/dirind/www/'.Application::getSiteName().'/scripts/HTTPStatus.fun.php');
                HTTPStatus(403);
            }
        }
        if(preg_match("/\/pdf\/soc-LAST\.html$/",Application::getServerValue('REQUEST_URI'))){
            $urlRedir = "https://".Application::getServerValue('HTTP_HOST').$this->get("accueil_pdf", array());
            return $this->logRedirect(301, $urlRedir, NULL, FALSE);
        }
        if(preg_match("/\/pdf\/index.html$/",Application::getServerValue('REQUEST_URI'))){
            $urlRedir = "https://".Application::getServerValue('HTTP_HOST').$this->get("accueil_pdf", array());
            $this->logRedirect(301, $urlRedir, NULL, FALSE);
        }
        //gestion des urls raccourcies en xxx/?yyy (ex: www.directindustry.com/?s=32683 pour acceder a la fiche 32683)
        if(preg_match("/^\/\?(.*)/",Application::getServerValue('REQUEST_URI'),$tok)){
            if (mb_strpos(Application::getServerValue('REQUEST_URI'), 'setcache', 0, PROJECT_CHARSET) === FALSE){
                $this->url = "/index.php";
            }
        }
        //gestion du /r/ = /restricted/
        if(preg_match("/\/r\/(.*)/",$this->url,$tok)){
        	$this->url = "/restricted/".$tok[1];
		}
        $this->firstCheck();
    }

    /**
     * Log les mauvaises url, puis opère la redirection grâce à HTTPStatus().
     * Si le referer est interne le fichier de log est différent que si il est externe.
     * Path des fichiers de log definie en constante en début de fichier.
     * @param int $HttpStatus
     * @param string $urlRedir [optionnal] l'adresse sur laquelle la redirection à lieu
     * @param array $err Erreurs à logger.
     * @param boolean $generateObject Définit si on doit générer l'objet de la page.
     */
    public function logRedirect($HttpStatus, $urlRedir = '',$err = null, $generateObject = TRUE){
        if($this->urlInfo){
            //si on est dans le cadre de l'execution de la methode getInfoFromUrl on redirige pas
            $this->HttpStatus = $HttpStatus;
            $this->urlRedir = $urlRedir;
            return false;
        }
		else{
	        if(preg_match("/((dev([A-Za-z]*)|preprod)\.)?((di|ae|ne|me|ag|ar)([0-9]*)\.)?([^\.]*(industr|nautic|archi|medical|agri|aero)[^\.]*)\.(.*)/", Application::getServerValue('HTTP_REFERER', ''))){
	            //referer interne
	            $log_path = $this->log_internal_path;
	        }
			else{
	            // referer externe
	            $log_path = $this->log_external_path;
	        }
	        $err_msg = '';
	        if(!empty($this->strategy->err_msg)){
	        	$err_msg = implode(' /-/ ', $this->strategy->err_msg);
	        }
	        if($err){
	        	$err_msg .= implode(' /-/ ',$err);
	        }
			if(empty($urlRedir)){
				$urlRedirlog = '"empty"';
			}
			else{
				$urlRedirlog = $urlRedir;
			}
	        $signature = Application::getServerValue('HTTP_USER_AGENT', '????');
	        $remote = Application::getVisitorIp();
	        $referer = Application::getServerValue('HTTP_REFERER', '????');
	        $log = "\t---------------------------------------------------------------\n".
	        		strftime('%Y-%m-%d %T')."\t".Application::getLanguage()."\t".$err_msg."\n(Err) ".Application::getServerValue('SCRIPT_URI')."\n".
	        		"(".$HttpStatus.") ".$urlRedirlog."\nREMOTE_ADDR : ".$remote."\tHTTP_REFERER : ".$referer."\n".
	        		"SIGNATURE : ".$signature."\n\n";

			$fp = fopen($log_path, 'a+');
			if(is_resource($fp)){
	        	fwrite($fp, $log);
	        	fclose($fp);
			}
	        include_once(Application::getPathBeginning().'/scripts/HTTPStatus.fun.php');
            $r = HTTPStatus($HttpStatus, $urlRedir, FALSE, $generateObject);
	        return $r;
		}
    }

    /**
     * Retourne le tableau des expressions régulières permettant de reconnaitre une url.
     * Attention : les RegExp sont essayées dans l'ordre et on s'en va à la PREMIERE qui marche
     * @return array
     *
     * @deprecated since version 07/2015 (Nouvelles langues)
     */
    protected function getTabRegExp($langue=''){
    	$l = empty($langue) ?  Application::getLanguage() : $langue;

        // Variables utilisées dans le fichier de conf des url (UrlTool.var.php).
        $idSite = Application::getSiteId();
        $salon = $this->getExhibitionsRef($l);
		$tabcontexte = array();
        include(Application::getPathBeginning().'/scripts/UrlTool.var.php');
        return $tabcontexte;
    }

    /**
     * Retourne le nom de la classe en charge des traitements spécifiques à un type d'url, d'après la clef obtenue pour cette url.
     * (Si on demande un même type d'url plusieur une seul instance est crée et retournée ensuite)
     * @param string $key La clé correspondant à la stratégie à instancier
     * @param boolean $freshenStrategy Faut-il "rafraichir" la strategie Url correspondante si elle existe déjà.
     * @return Url un objet Url correspondant à la clé fournie.
     */
    public function &getStrategyByKey($key, $freshenStrategy = false){

		static $instances = array(); // pas d'objet en double.
        $k2s = $this->getK2s(); // correspondance entre une clé et une classe.
        if(TRUE === isset($k2s[$key]) && FALSE === empty($k2s[$key])){

            // Si l'objet n'existe pas, on le cré
            if(!isset($instances[$k2s[$key]]) || !is_object($instances[$k2s[$key]]) || !isset($instances[$k2s[$key]]->key)){
                include_once(Application::getPathBeginning().'/scripts/'.$k2s[$key].'.class.php');
                $instances[$k2s[$key]] = new $k2s[$key]($this,$key);
            } else {
                if($freshenStrategy){
                	/*
					//Si l'objet existe déjà et qu'on a demandé un "rafraichissement" de la strategie,
	                //on rejout le constructeur de Url pour être sur qu'on a pas gardé des vielles valeurs en mémoire
					//(notament dans le cas d'appels répétés à UrlTool::getInfoFromUrl() comme dans le crawler par exemple).
	                //Note OCL 13.02.2008: j'ai adopté cette méthode plutot que la construction systématique d'un objet neuf dans ce cas la.
					//Cette dernière possibilité semblait poser de sérieux problème de mémoire (références circulaires pas nettoyée ?)
                    $instances[$k2s[$key]]->Url($this);
					*/
					$instances[$k2s[$key]]->__construct($this);
                }
            }
        } else {
            trigger_error("Pas de classe définie pour la clé : '$key'", E_USER_NOTICE);
            require_once('/home/dirind/www/www/scripts/HTTPStatus.fun.php');
            return HTTPStatus(404, "http://www." . make_fin_url(Application::getLanguage()), FALSE, FALSE);

        }
        return $instances[$k2s[$key]];
    }

    /**
     * Retourne le tableau de correspondance entre une clé et une classe UrlTgXXX.
     * @return array
     */
    public function getK2s(){
        return array(
        	"sansTG"					=> "UrlScriptSansTg",
	        "accueil"					=> "UrlTgIndex",
	        "cat_aucune"				=> "UrlTgIndex",
	        "accueil_pdf"				=> "UrlTgIndex",
	        "accueil_ve"                => "UrlSansTg",
			"racine_di" 				=> "UrlTgIndex",
			"racine_ne" 				=> "UrlTgIndex",
	        "racine_ae"					=> "UrlTgIndex",
                        "liste_soc"					=> "UrlTgListeSoc",
        	"page_error"				=> "UrlTgPageError",

			"standListOtherExhibition" 	=> "UrlTgOngletSalon",//NEW (old one was soc_salon_mea)
	        "standListOtherExhibitionOld" 	=> "UrlTgOngletSalon",//NEW (old one was soc_salon_mea)
	        "soc"						=> "UrlTgOngletProd", //OLD
	        "soc_old"					=> "UrlTgOngletProd", //OLD

			"standListOtherProduct"		=> "UrlTgOngletProd", //NEW (old one was soc_pmea)
			"standListOtherCatalog" 	=> "UrlTgOngletPdf", //NEW (old one was soc_pdf_mea)
        	"standListOtherCatalogOld" 	=> "UrlTgOngletPdf",

			"pagepart"					=> "UrlTgPagePart",
            'recherche_kwref'			=> 'UrlTgSearchProductKwRef',
            'recherche_kwrefsoc'        => 'UrlTgSearchProductKwRefSoc',

            //Others searchs
			 "pageCatalog"				=> "UrlTgPdf",	//NEW (old one was pdf_page) => utilisé dans le script pdf_search.php
	         "pageCatalogAdobePdf"		=> "UrlTgPdf",	//pdf_show => utilisé dans le script pdf_search.php

	        "sans_traitement" 			=> "UrlScriptSansTg",
	        "watch"						=> "UrlTgOther",
			"crossdomain"				=> "UrlTgOther",
			"Captcha"					=> "UrlTgOther",
            "termsIndex"                => "UrlTgAbout",

	        "PresentingProducts" 		=> "UrlTgOther",
	        "Demande" 					=> "UrlTgOther",
	        "DemandeTypeVis" 			=> "UrlTgOther",
	        "DemandeOk" 				=> "UrlTgOther",
	        "DemandeOkTel" 				=> "UrlTgOther",
	        "DemandeDossierPublication" => "UrlTgOther",
			"sniffedFormPrefilling"		=> "UrlTgOther",
	        "test_google" 				=> "UrlTgOther",
	        "sitemap" 					=> "UrlTgOther",
			"sitemap_index" 			=> "UrlTgOther",
	        "xml" 						=> "UrlTgOther",
	        "rssNews" 					=> "UrlTgOther",
	        "robots" 					=> "UrlTgOther",
	        "localisation" 				=> "UrlTgOther",
        	"ScamHelp"					=> "UrlTgOther",
        	"RequestRecap"				=> "UrlTgOther",
        	"ShowRequest"				=> "UrlTgOther",
			"CGV"						=> "UrlTgOther",
			"CGVPDF"					=> "UrlTgOther",
			"CGVHTML"					=> "UrlTgOther",

        	"getStatImg"				=> "UrlTgOther",

	        //Ces clés ne sont pas reconnu par des regexp, elles sont présentes juste pour pouvoir générer des urls
	        'download_press_main'		=> "UrlSalonSansTg",
	        'download_press_soc'		=> "UrlSalonSansTg",
	        'download_press_search'		=> "UrlSalonSansTg",
	        'download_press_release'	=> "UrlSalonSansTg",
	        'download_press_nav'		=> "UrlSalonSansTg",
	        //'indexphp'=>""#todo

	        //Ads
	        'accueil_annonces' 			=> 'UrlTgIndex',

	        //ProdVideo
	        'accueil_prodvideo' 		=> 'UrlTgIndex',

        	//Ajax call
			'ajaxConvert'						=> 'UrlTgAjax',
        	'ajaxListRecentlyAddedProducts'		=> 'UrlTgAjax',
        	'ajaxSubcategoriesListByCategoryAd'	=> 'UrlTgAjax',
        	'ajaxSearchEngine'	     			=> 'UrlTgAjax',
        	'ajaxCheckUrl'	     				=> 'UrlTgAjax',
            'ajaxGetCountersValues'				=> 'UrlTgAjax',
        	'ajaxLogVideoViewed'	     		=> 'UrlTgAjax',
			'ajaxCaptchaCode'					=> 'UrlTgAjax',
        	'ajaxLogRequest'					=> 'UrlTgAjax',
        	'ajaxProductCarousel'				=> 'UrlTgAjax',
            'ajaxUpdateSponsor'					=> 'UrlTgAjax',
            'ajaxResultTabOtherProducts'        => 'UrlTgAjax',

        	//About calls
			'aboutExhibitOnVe'					=> 'UrlTgAbout',
		    'aboutIndex'      					=> 'UrlTgAbout',
            'mySpace'		                    => 'UrlTgAbout'
        );
    }

    /**
     * return string for specified language 'salon'
     * @param string $language
     */
    public function getExhibitionsRef($language){
        // Si on demande une langue étendue, on ne renvoie rien.
        if (TRUE === LanguageEnum::isExtended($language)) {
            return '';
        }

        $siteBean = Application::getContextBean()->getSiteBean();

        // Initialisation des langues traditionnelles.
        $tab = array(
			'Fr' => $this->_labelManager->translate('fo_routing_exhibitionLabel', 'Fr', $siteBean->getId()),
			'En' => $this->_labelManager->translate('fo_routing_exhibitionLabel', 'En', $siteBean->getId()),
			'It' => $this->_labelManager->translate('fo_routing_exhibitionLabel', 'It', $siteBean->getId()),
			'Es' => $this->_labelManager->translate('fo_routing_exhibitionLabel', 'Es', $siteBean->getId()),
			'De' => $this->_labelManager->translate('fo_routing_exhibitionLabel', 'De', $siteBean->getId())
        );

    	if(isset($language)){
    		return $tab[$language];
    	}
    	return $tab;
    }
    /**
     * Retourne la correspondance pour un site_id et une langue, avec un libellé à faire figurer dans l'url pour les KWRefs.
     * (On ne transforme pas les libellé en dur par des ID dico. càd on ne change pas les url tous les 2 jours ;-) )
     * @return array
     *
     * @deprecated since #22001 07/2015 (Nouvelles langues)
     */
    public function getTabRef(){
        $tabref = array();
        $tabref['di']['Fr'] = 'fabricant-industriel';
        $tabref['di']['En'] = 'industrial-manufacturer';
        $tabref['di']['It'] = 'fabbricante-industriale';
        $tabref['di']['Es'] = 'fabricante-industrial';
        $tabref['di']['De'] = 'industrie-hersteller';
        $tabref['ne']['Fr'] = 'fabricant-bateau';
        $tabref['ne']['En'] = 'boat-manufacturer';
        $tabref['ne']['It'] = 'fabbricante-barca';
        $tabref['ne']['Es'] = 'fabricante-barco';
        $tabref['ne']['De'] = 'boot-hersteller';
        $tabref['ae']['Fr'] = 'fabricant-architecture-design';
        $tabref['ae']['En'] = 'architecture-design-manufacturer';
        $tabref['ae']['It'] = 'fabbricante-architettura-design';
        $tabref['ae']['Es'] = 'fabricante-arquitectura-design';
        $tabref['ae']['De'] = 'architektur-design-hersteller';
		$tabref["me"]["Fr"] = "fabricant-medical";
		$tabref["me"]["En"] = "medical-manufacturer";
		$tabref["me"]["It"] = "fabbricante-medico";
		$tabref["me"]["Es"] = "fabricante-medical";
		$tabref["me"]["De"] = "medizin-hersteller";
		$tabref["ag"]["Fr"] = "fabricant-agricole";
		$tabref["ag"]["En"] = "agricultural-manufacturer";
		$tabref["ag"]["It"] = "fabbricante-agricolo";
		$tabref["ag"]["Es"] = "fabricante-agricola";
		$tabref["ag"]["De"] = "landwirtschaftlich-hersteller";
		$tabref["ar"]["Fr"] = "fabricant-aeronautique";
		$tabref["ar"]["En"] = "aeronautic-manufacturer";
		$tabref["ar"]["It"] = "fabbricante-aeronautico";
		$tabref["ar"]["Es"] = "fabricante-aeronautico";
		$tabref["ar"]["De"] = "luftfahrt-hersteller";
        return $tabref;
    }

    /**
     * Retourne la correspondance pour un site_id et une langue, avec un libellé à faire figurer dans l'url pour les KWRefsSoc.
     * (On ne transforme pas les libellé en dur par des ID dico. càd on ne change pas les url tous les 2 jours ;-) )
     * @return array
     *
     * @deprecated since #22001 07/2015 (Nouvelles langues)
     */
    public function getTabProdSocRef(){
        $tabProdSocRef = array();
        $tabProdSocRef['di']['Fr'] = 'produit-fabricant';
        $tabProdSocRef['di']['En'] = 'product-manufacturer';
        $tabProdSocRef['di']['It'] = 'prodotto-fabbricante';
        $tabProdSocRef['di']['Es'] = 'producto-fabricante';
        $tabProdSocRef['di']['De'] = 'produkte-hersteller';
        $tabProdSocRef['ne']['Fr'] = 'produit-fabricant';
        $tabProdSocRef['ne']['En'] = 'product-manufacturer';
        $tabProdSocRef['ne']['It'] = 'prodotto-fabbricante';
        $tabProdSocRef['ne']['Es'] = 'producto-fabricante';
        $tabProdSocRef['ne']['De'] = 'produkte-hersteller';
        $tabProdSocRef['ae']['Fr'] = 'produit-fabricant';
        $tabProdSocRef['ae']['En'] = 'product-manufacturer';
        $tabProdSocRef['ae']['It'] = 'prodotto-fabbricante';
        $tabProdSocRef['ae']['Es'] = 'producto-fabricante';
        $tabProdSocRef['ae']['De'] = 'produkte-hersteller';
		$tabProdSocRef["me"]["Fr"] = "produit-fabricant";
		$tabProdSocRef["me"]["En"] = "product-manufacturer";
		$tabProdSocRef["me"]["It"] = "prodotto-fabbricante";
		$tabProdSocRef["me"]["Es"] = "producto-fabricante";
		$tabProdSocRef["me"]["De"] = "produkte-hersteller";
        $tabProdSocRef['ag']['Fr'] = 'produit-fabricant';
        $tabProdSocRef['ag']['En'] = 'product-manufacturer';
        $tabProdSocRef['ag']['It'] = 'prodotto-fabbricante';
        $tabProdSocRef['ag']['Es'] = 'producto-fabricante';
        $tabProdSocRef['ag']['De'] = 'produkte-hersteller';
        $tabProdSocRef['ar']['Fr'] = 'produit-fabricant';
        $tabProdSocRef['ar']['En'] = 'product-manufacturer';
        $tabProdSocRef['ar']['It'] = 'prodotto-fabbricante';
        $tabProdSocRef['ar']['Es'] = 'producto-fabricante';
        $tabProdSocRef['ar']['De'] = 'produkte-hersteller';
        return $tabProdSocRef;
    }

	/**
	 * @return string
	 */
	public function getPageClassName()
    {
		$className = basename($this->getPageClassPath(), '.class.php');
		return $className;
	}

	/**
	 * @return string
	 */
	public function getPageClassPath()
    {
		$pageClassPath = FALSE;
		if(is_object($this->strategy)){
			$pageClassPath = Application::getPathBeginning().'/scripts/Page/'.$this->strategy->getFilePathEnd();
		}
		return $pageClassPath;
	}

	/**
	 * return the current URL of the page
	 * @return string
	 */
    public function getCurrentUrl()
    {
		return $this->getFullUrl($this->getKey(), $this->getArgs(), Application::getLanguage());
    }
}
?>
