<?php
require_once(Application::getPathBeginning().'/scripts/UrlTg.class.php');

/**
 * Manage URL with key :
 * 		accueil
 * 		accueil_annonces
 * 		accueil_pdf
 * 		accueil_presse
 * 		accueil_prodvideo
 * 		cat_aucune
 * 		racine_ae
 * 		racine_di
 * 		racine_ne
 */
class UrlTgIndex extends UrlTg {

	/**
	 * @param string $key
	 * @param array $args [optional]
	 * @param string $lang [optional]
	 * @return string
	 */
	public function get($key, $args = array(), $lang = ''){
	    switch($key){
			case 'accueil' :
			case 'cat_aucune' :
	            if(mb_strpos(Application::getServerValue('REQUEST_URI'), 'cache=', 0, PROJECT_CHARSET) !== FALSE
	                || mb_strpos(Application::getServerValue('REQUEST_URI'), 'utm_campaign=', 0, PROJECT_CHARSET) !== FALSE){
        	        return '/index.php';
        	    }
			    return $this->_transform('/', $args);
			case 'racine_di' :
			case 'racine_ne' :
			case 'racine_ae' :
	            if (mb_strpos(Application::getServerValue('REQUEST_URI'), 'cache=', 0, PROJECT_CHARSET) !== FALSE
	                || mb_strpos(Application::getServerValue('REQUEST_URI'), 'utm_campaign=', 0, PROJECT_CHARSET) !== FALSE){
        	        return '/index.php';
        	    }
				return $this->_transform('/', $args);

			case 'accueil_pdf' :
	            if (mb_strpos(Application::getServerValue('REQUEST_URI'), 'cache=', 0, PROJECT_CHARSET) !== FALSE
	                || mb_strpos(Application::getServerValue('REQUEST_URI'), 'utm_campaign=', 0, PROJECT_CHARSET) !== FALSE){
        	        return '/index.php';
        	    }
				return '/';

			case 'accueil_annonces':
                if(preg_match('#^https://' . make_url_site(Application::getLanguage(), 'classified') . '[/]?$#', $_SERVER['SCRIPT_URI'])) {
            	    require_once Application::getPathBeginning(). '/scripts/HTTPStatus.fun.php';
            	    HTTPStatus(301, 'https://' . make_url_site(Application::getLanguage(), 'www'), false, false);
                }
                return '/';
            case 'accueil_prodvideo' :
				return $this->_transform('/video/index.html', $args);
			default:
				return false;
		}
	}

	/**
	 * @param string $key
	 * @return string
	 */
	public function getPrefix($key){
		switch($key){
			case 'accueil_pdf' :
				return 'pdf';
			default:
				return 'www';
		}
	}

	/**
	 * @see scripts/Url#getSection()
	 * @return string
	 */
	public function getSection(){
		$ar_sections = array(
			'accueil_prodvideo' => 'VIDEOS',
			'accueil_pdf' => 'CATALOGUES',
			'accueil' => 'PRODUCTS'
		);
		if(!isset($ar_sections[$this->key])){
			return '';
		}
		return $ar_sections[$this->key];
	}

	/**
	 * @return string
	 */
	public function getFilePathEnd() {
		$pageScript = '';
		switch($this->key) {
			case 'accueil_prodvideo':
				$pageScript = 'Universe/PageListUniversesVideos.class.php';
				break;
			case 'accueil':
			default:
				$pageScript = 'Universe/PageListUniversesProducts.class.php';
		}
		return $pageScript;
	}

	/**
	 * @return string
	 */
	public function getContext(){
		$context = false;
		$ar_context = array(
            'accueil'			   => 'Accueil',
            'cat_aucune'		   => 'Accueil',
            'racine_di'			   => 'Accueil',
            'racine_ne'			   => 'Accueil',
            'racine_ae'			   => 'Accueil'
		);
		if(isset($ar_context[$this->key])){
			$context = $ar_context[$this->key];
		}
		return $context;
	}

	protected function _check($httpStatus = false, $redirectionUrl = ''){
		if(Application::isSetRequestParameter("s") and Application::getRequestParameterValue("s")!="") {
			$lang = Application::getLanguage();
            $referer = Application::getServerValue('HTTP_REFERER');
			$domain  = mb_strtolower(Application::getSiteLabel(), PROJECT_CHARSET);
			$pattern = '/' . $domain . '+\.(fr|com|de|es|it)/';
			// si la redirection vient de l'application via une pub (on vérifie que le referer correspond à une url insterne)
			// on force la langue pour la redirection.
			if(preg_match($pattern, $referer, $matches)){
			    if(in_array($matches[1], array('fr', 'it', 'de', 'es'))) {
			        $lang = ucfirst($matches[1]);
			    } elseif('com' == $matches[1]) {
			        $lang = 'En';
			    }
			}

		    $idsociete = (int)Application::getRequestParameterValue("s");
			$this->key = 'standListOtherProduct';
			$redirectionUrl = Application::getCurrentUrlTool()->getFullUrl($this->key, array('s' => $idsociete, 'origin' => 'ViewHeaderStand'), $lang);
			$httpStatus = 301;
		}
		else if(TRUE === Application::isSetRequestParameter("idprod") && '' !== Application::getRequestParameterValue("idprod")) {
                        $lang = Application::getLanguage();
                        $referer = Application::getServerValue('HTTP_REFERER');
                        $domain = mb_strtolower(Application::getSiteLabel(), PROJECT_CHARSET);
                        $pattern = '/' . $domain . '+\.(fr|com|de|es|it)/';
                        // si la redirection vient de l'application via une pub (on vérifie que le referer correspond à une url interne)
                        // on force la langue pour la redirection.
                        if (preg_match($pattern, $referer, $matches)) {
                            if (in_array($matches[1], array('fr', 'it', 'de', 'es'))) {
                                $lang = ucfirst($matches[1]);
                            } elseif ('com' == $matches[1]) {
                                $lang = 'En';
                            }
                        }

                        $idProd = Application::getRequestParameterValue('idprod');
                        $this->key = 'standListOtherProduct';
                        $redirectionUrl = Application::getCurrentUrlTool()->getFullUrl(
                                $this->key,
                                array('IDProduit' => $idProd),
                                $lang);
                        $httpStatus = 301;
		}
		list($httpStatus, $redirectionUrl) = parent::_check($httpStatus, $redirectionUrl);
		return array($httpStatus, $redirectionUrl);
	}
}
?>
