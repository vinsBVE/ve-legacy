<?php
/**
 * @addtotheme Url Traitement des url
 * classe générique chargée de fournir une interface et des traitements
 * élémentaires au classes héritantes qui seront chargées de fournir des traitements
 * spécifiques à chaque type d'adresse en surchargeant les méthodes abstraites.
 */
abstract class Url {

    /**
     * Pour la compatibilité avec objets élements / visuel et Globalvar
     * Prend pour valeur get_class($this) dans le constructeur
     * @var string
     */
    var $ID;
    /**
     * Référence sur l'objet url pour laquelle va travailler la classe.
     * @var &Url
     */
    var $objUrl;
    /**
     * Est ce que l'url est soumise à un traitement, ou servie "direct".
     * @var bool
     */
    var $traitement;
    /**
     * Tableau des paramètres initialisés.
     * @var array
     */
    var $args;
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

    static $ipExterne = null;
    /**
     * messages expliquant la redirection
     * @var array
     */
    protected $err_msg = array();

	/**
	 * @param UrlTool $objUrl
	 * @param string $key [optional]
	 */
	public function __construct(&$objUrl, $key = ''){
		$this->objUrl = &$objUrl;
		if(empty($key)){
			$this->key = $this->objUrl->getKey();
		}
		else{
			$this->key = $key;
		}
		$this->tokens = $this->objUrl->getTokens();
		$this->ID = get_class($this);
	}

	/**
	 * Initialisation
	 * @param bool $verif active/désactive la vérification de l'url
	 */
	public function init($verif = true){
		//Initialisation des paramètres
		$this->initArgs();
		if($verif){
			//Vérification propre au type d'url et redirection
			$this->checkRequestUri();
		}
	}

    /**
     * Effectue une série de verifications propre à chaque type d'url par l'intermediaire de $this->_check() surchargée dans les classes héritantes.
     * Si tout les params sont cohérents, on compare l'url générée et celle demandée, si elles diffèrent redirection.
     */
    protected function checkRequestUri(){
		list($this->HttpStatus, $this->urlRedir) = $this->_check();

        if(TRUE === ParametersValidator::isNotEmpty($this->HttpStatus)){
			$this->objUrl->logRedirect($this->HttpStatus, $this->urlRedir, $this->err_msg);
		}

        $requestedUrl = mb_strtolower($this->objUrl->getRequestUrl(), PROJECT_CHARSET);
        $generatedUrl = mb_strtolower($this->get($this->key, $this->args), PROJECT_CHARSET);

        $pos = false;
		$resMatch = preg_match('/(\.html|\.xml|\.php)/', $generatedUrl, $tok, PREG_OFFSET_CAPTURE);
		if(isset($tok[0][1])){
        	$pos = $tok[0][1];
		}

		$numCode = false;
		$newFullUrl = '';

        //Est ce que l'url demandée pointe vers un serveur précis ?
        if(preg_match('/((di|ae|ne|me)([0-9]+)\.)/', $_SERVER['HTTP_HOST'], $tok)){
            // Si l'ip n'est pas de chez nous ou de chez DI on change le prefixe
            if($this->ipExterne()){
                $newFullUrl = preg_replace('/((di|ae|ne|me)([0-9]+)\.)/', $this->getPrefix($this->objUrl->getKey()).'.', $this->getFullUrl($this->key, $this->args));
                $numCode = 403;
            }
        }

        //Si j'ai réussi à générer une url et quelle n'est pas identique, je redirige.
        //Si il y a un pb avec l'accès au environnement de dev aussi.
        if((!empty($generatedUrl) && ($requestedUrl != mb_substr($generatedUrl, 0, $pos+5, PROJECT_CHARSET))) || !empty($newFullUrl)){
            if(!isset($numCode) || !$numCode){
                $numCode = 301;
            }
            //l'url est mal formée... on redirige avec la bonne url
			if(empty($newFullUrl)){
				$newFullUrl = $this->getFullUrl($this->key, $this->args);
			}

            $this->objUrl->logRedirect($numCode, $newFullUrl, array('requestedUrl='.$requestedUrl.' replaced by'.$newFullUrl));
        }

        // On n'a pas réussi à trouver un équivalent à l'URL demandée, donc s'il y a un status d'erreur, on l'envoie.
		if(!empty($this->HttpStatus)){
			$this->objUrl->logRedirect($this->HttpStatus, $this->urlRedir, $this->err_msg);
			$this->HttpStatus = false;
			$this->urlRedir = '';
		}

    }

	/**
	 * @param int $httpStatus [optional]
	 * @param string $redirectionUrl [optional]
	 * @return array
	 */
	abstract protected function _check($httpStatus = false, $redirectionUrl = '');

	/**
     * Return true if the IP (from $_SERVER['REMOTE_ADDR']) is "extern", else false
     */
    public static function ipExterne(){
        if( null === self::$ipExterne ) {
            self::$ipExterne = true;
    		$tabAddresseIp = array();
    		$tabDynDns = array();
            include('traitement_global/restrictionIp.inc.php');
            if(Application::isSetServerVariable('REMOTE_ADDR')){
            	//check IP
                foreach($tabAddresseIp as $ipAddr){
                    self::$ipExterne = self::$ipExterne && !preg_match('/'.$ipAddr.'/', Application::getVisitorIp());
                }
                //check dyndns
                if(count($tabDynDns) > 0) {
    				foreach($tabDynDns as $dyndns){
    					$adresseIp = gethostbyname($dyndns);
    					self::$ipExterne = self::$ipExterne && !preg_match('/'.$adresseIp.'/', Application::getVisitorIp());
    				}
    			}
            }
        }
        return self::$ipExterne;
    }

    /**
     * retourne l'url entière avec http:// .....
     * @return string
     */
    function getFullUrl($key='', $args='', $l=''){
        if(empty($key)){
        	$key = $this->key;
        }
        if(empty($args)){
        	$args = $this->args;
		}
        return $this->getDebUrl($key, $args, $l).$this->get($key, $args,$l);
    }

    /**
     * retourne le debut l'url ex :  http://devd.nauticexpo.fr
     * @param string $key
     * @return string
     */
    function getDebUrl($key, $args, $l = ''){
        if(empty($l)){
            $l = Application::getLanguage();
        }

        $localeParameter = "";
        $languageToLower = strtolower($l);
        $contextBean = Application::getContextBean();
        $exceptedTlds = array(TldEnum::COM, TldEnum::ONLINE);

        // Si la langue courante n'est pas de l'anglais (langue par défaut) et qu'on est sur un tld générique (.com ou .online).
        // Alors, on ajoute de la locale de l'url.
        if (LanguageEnum::getDefault() !== $languageToLower && TRUE == in_array($contextBean->getTld(), $exceptedTlds)) {
            $localeParameter = "/" . $languageToLower;
        }

        return 'https://'.make_url_site($l, $this->getPrefix($key)) . $localeParameter;
    }

    /**
     * Retourne le prefix de l'url (www, pdf, news, img...)
     * @param string $key
     * @return string
     */
    public function getPrefix($key){
        return 'www';
    }

    /**
     * initialise $this->args.
     * @return array
     */
    protected function initArgs(){
        $ar_args = $this->getArgs();
        $this->args = array();
        if(is_array($ar_args)){
            foreach ($ar_args as $indice => $nom_arg){
                // Prévient des notice lors des erreurs 404.
                if (TRUE === isset($this->tokens[$indice])) {
                    // Suppression des " pour éviter les XSS sur la page de résultat de recherche par exemple.
                    $this->args[$nom_arg] = str_replace('"', '', $this->tokens[$indice]);
                }
            }
        }

        $this->args = $this->traiteArgs($this->args);
        return $this->args;
    }

    /**
     * traiter le params pour qu'il soit utilisable
     * @param array &$args
     * @return array
     */
    public function traiteArgs(&$args){
        return $args;
    }

    /**
     * Get an URL depending from given parameters
     * @param string $key
     * @param array $args
     * @param string $l [optional]
     */
    abstract public function get($key, $args = array(), $l = '');

    /**
     * @deprecated
     * @see private/TraitementGlobal.php
     * retourne le chemin du script traitant l'url
     * par ex: '/scripts/Categorie.php'
     * @return string
     */
    public function getScript(){}

    /**
     * retourne le contexte de la page
     * @return string
     */
    public function getContext(){
        return false;
    }

    /**
     * retourne, en fonction de la cle, un tableau de nom de paramètre indexés de la même façon que dans $argv.
     * @return array
     */
    public function getArgs(){
        // on doit pouvoir se servir de strategy->getArgs avant strategy->init.
        return false;
    }

    /**
     * Modifier manuellement le contenu du tableau d'arguments.
     * Permet le contournement et la correction du bug n°2155
     * @param string $args
     * @param string $key
     */
    public function setArgs($args,$key) {
    	$this->args[$args] = $key;
    }

    /**
     * retourne le tableau des paramètres initialisés.
     * @return array
     */
    function getInitializedArgs(){
        return $this->args;
    }

    /**
     * retourne le tableau des paramètres utilisées pour logger la visite
     * @return array
     * @todo pour toutes les adresses ou seulement celles avec traitement
     */
    public function getArgs4log(){
        return false;
    }

    /**
     * Ticket #5570
     * @return string
     */
    public function getRenderFilename(){
    	return $this->key;
    }

    /**
	 * Improvment #3137
	 * returns section
	 * @return string
	 */
	public function getSection(){
		return $this->getPrefix('www');
	}

	/**
	 * @return array
	 */
	public function getErrorMessage(){
		return $this->err_msg;
	}

	/**
     * Permet par surcharge de renvoyer le nombre d'élément présent dans un listing
     * utilisé pour savoir si le systeme de pagination demande une tranche d'élément accessibles
     * @todo : redéfinir cette méthode pour tous les objets qui utilisent de la pagination (deja fait pour urltgrecherche et urltgrechercheCat)
     * @return le nombre d'élément ou false si la fonction ne gere pas de pagination
     * */
    public function getNbElem(){
        return false;
    }
}
?>
