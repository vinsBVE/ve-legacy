<?php
require_once(Application::getPathBeginning().'/scripts/Validator/Validator.class.php');
require_once(Application::getPathBeginning().'/restricted/lib/LibUrl.class.php');
require_once(Application::getPathBeginning().'/scripts/Url.class.php');
/**
 * classe chargée de gérer les traitements spécifiques à une Url de type "traitement global"
 */
abstract class UrlTg extends Url {

    /**
     * Indique si une redirection doit être effectuée.
     * @var bool
     */
    var $HttpStatus = false;
    /**
     * Url vers laquelle rediriger
     * @var string
     */
    var $urlRedir;

	/**
	 * @param UrlTool $objUrl
	 * @param string $key [optional]
	 */
    public function __construct(&$objUrl, $key=''){
        $this->traitement = true;
        parent::__construct($objUrl, $key);
    }

    /**
     * Initialise $this->args grace à parent::initArgs().
     * Gère l'argument "page".
     * @return array
     */
    protected function initArgs(){
        $this->args = parent::initArgs();
        if( preg_match("/-_([0-9]*)\.html$/", $this->tokens[0], $tok) ){
            $nb_args = count($tok);
			if(!empty($tok[$nb_args-1])){
				$this->args['page'] = $tok[$nb_args-1];
			}
			else{
				$this->args['page'] = 1;
			}
        }
        return $this->args;
    }

    /**
     * Effectue une série de filtres / ajouts sur l'url à retourner.
     * Gestion de la page en particulier. Si on a un numéro de page > 1 on le met dans l'url.
     * @param string $url
     * @param array $ar_args
     * @return string
     * @todo uniformiser les pages 31,51,161... en numéro de page et plus en indice d'éléments.
     */
    protected function _transform($url, $ar_args){
    	if(empty($ar_args)){
    		$ar_args = $this->args;
    	}
        $urlKey = Application::getCurrentUrlTool()->getKey();

        // On vérifie si on a des infos de pagination
        // On rajoute une exception pour la pagination de la visionneuse PDF en mode Recherche.
        if(!empty($ar_args['page']) && ( $ar_args['page'] != 1 || 'pdfCatalogSearch' == $urlKey) ){
        	//$url = str_replace('.html', '-_'.$ar_args['page'].'.html', $url);

			//@todo pagination check
			$byPass=false;
        	if(isset($ar_args['bypass']) and $ar_args['bypass']==true){
				$byPass=true;
			}
			if($byPass==false){
				$nb_elem = $this->getNbElem($ar_args);
			}
			if($byPass or (!$nb_elem || $nb_elem >= $ar_args['page'])){
                $url = str_replace('.html', '-_'.$ar_args['page'].'.html', $url);
            }
            else{
                $errMsgExists = array_search('UrlTG::_transform() L\'offset de pagination demandé n\'existe pas', $this->err_msg);
                if ($errMsgExists === false) {
                	$this->err_msg[] = 'UrlTG::_transform() L\'offset de pagination demandé n\'existe pas';
                }
            }
        }
        return $url;
    }

	/**
	 * @param int $httpStatus [optional]
	 * @param string $redirectionUrl [optional]
	 * @return array
	 */
	protected function _check($httpStatus = false, $redirectionUrl = ''){
        if (ParametersValidator::isArrayKeyExist('page', $this->args)
                && ParametersValidator::isNumeric($this->args['page'])) {
            // On vérifie la pagination, si le paramètre "page" existe ici.
            $pagesCount = $this->getNbElem($this->args);
            $page = TypeCaster::toInteger($this->args['page']);

            if ($page < 1 || $page > $pagesCount) {
                // La pagination est incorrecte. On va rediriger vers la page 1.
                $args = $this->args;
                unset($args['page']);
                $redirectionUrl = $this->getFullUrl($this->key, $args);

                if ($page > $pagesCount + 20) {
                    // On redirige via une 410 pour accélérer la suppression de cette page de l'index Google (cf #15569).
                    $httpStatus = 410;
                } else {
                    // On redirige simplement via une 301.
                    $httpStatus = 301;
                }
            }
        }

        $nbMatch = 0;
        $contextBean = Application::getContextBean();
        $subDom = $contextBean->getSubDom();
        $phpSelfPath = Application::getServerValue('PHP_SELF');

        switch ($subDom) {
            case 'news' :
                $nbMatch = preg_match('/pdf/', $phpSelfPath);
                break;
            case 'pdf' :
                $nbMatch  = preg_match('/press/', $phpSelfPath);
                break;
        }

        if (0 < $nbMatch) {
            $httpStatus = 301;
            $redirectionUrl = $this->getFullUrl($this->key, $this->args);
            $this->err_msg[] = 'Redirection 301; Bad subdomain; from UrlTg->_check()';
        } else if (!$this->_checkStartUrl()) { //Check domain name.
			if (!preg_match('/((www|pdf|news|img|classified)\.)/', Application::getServerValue('HTTP_HOST'))) {
				$httpStatus = 301;
				$redirectionUrl = $this->getFullUrl($this->key, $this->args);
				$this->err_msg[] = 'Redirection 301; Bad subdomain; from UrlTg->_check()';
			} else {
				if (!empty($httpStatus)) {
					$this->err_msg[] = 'Many errors on the URL';
				}
				$httpStatus = 410;
				if (empty($redirectionUrl)) {
					//don't care about $redirectionUrl (Header Location) for a 410 redirection, but here we redirect visitor with javascript...
					$redirectionUrl = $this->getFullUrl($this->key, $this->args);
				}
				$this->err_msg[] = 'Redirection 410; Bad domain; from UrlTg->_check()';
			}
		}
		return array($httpStatus, $redirectionUrl);
	}

	/**
	 * @return bool
	 */
	protected function _checkStartUrl(){
		$isStartUrlValid = true;
		$askedStartUrl = $this->objUrl->deb_url;
		$expectedStartUrl = $this->getDebUrl($this->key, $this->args);

		if($askedStartUrl != $expectedStartUrl) {
			//the chance that the two are different is because current URL doesn't have a subdomain like (img|pdf|news|admin|www|preprod|classified)
			//this happens if the url is http://nauticexpo.xxx, http://archicexpo.xxx or http://directindustry.xxx
			$askedStartUrl = str_replace("https://", "", $askedStartUrl);
			//Suppression du slash a la fin si present
			if($askedStartUrl[mb_strlen($askedStartUrl, PROJECT_CHARSET) -1] == "/"){
				$askedStartUrl = mb_substr($askedStartUrl, 0, -1, PROJECT_CHARSET);
			}
			$parsed_domain = explode(".", $askedStartUrl);

			array_splice($parsed_domain, 0, 1, $this->getPrefix($this->key));
			$askedStartUrl = "https://".implode(".",$parsed_domain);
		}

		if(($askedStartUrl != $expectedStartUrl) && !preg_match('/((?:di|ae|ne|me|ag|ar)(?:[0-9]+)\.|(deploy\.))/', Application::getServerValue('HTTP_HOST'))){
			//start url is not valid AND not a direct call on server (di12, ae45, deploy...)
			$isStartUrlValid = false;
		}

		return $isStartUrlValid;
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

	/**
	 * @return string
	 */
	public function getScript(){
		return $this->getFilePathEnd();
	}

	/**
	 * @return string
	 */
	abstract public function getFilePathEnd();
}
?>
