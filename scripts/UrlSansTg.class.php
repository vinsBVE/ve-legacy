<?php
require_once(Application::getPathBeginning().'/scripts/Url.class.php');

/**
 * Manage URL without key
 */
class UrlSansTg extends Url {

    public function __construct(&$objUrl){
        $this->traitement = false;
        parent::__construct($objUrl);
    }

    /**
     * @param string $key
     * @param array $args
     * @param string $l [optional]
     * @return bool
     */
    public function get($key, $args = array(), $l = ''){
        return false;
    }

    /**
     * retourne le chemin du script traitant l'url
     * par ex: '/scripts/Categorie.php'
     * @return string
     */
    public function getScript(){
        if($this->objUrl->key == 'accueil_ve'){
			$script = '/index_ve.html';
		}
		else{
			$script = false;
			if(isset($this->objUrl->script)){
				$script = $this->objUrl->script;
			}
		}
		return $script;
    }

	/**
	 * @param int $httpStatus [optional]
	 * @param string $redirectionUrl [optional]
	 * @return array
	 */
    protected function _check($httpStatus = false, $redirectionUrl = ''){
		$currentUrl = Application::getCurrentUrlTool()->getRequestUrl();
		if(preg_match('/RD\.php/', $currentUrl)){
			//Request URLs
			$httpStatus = 301;
			$redirectionUrl = '/restricted/RequestDetails.php';
			$params = '';
			if(preg_match('/\?(.*)/', $_SERVER['REQUEST_URI'], $match)){
				$params .= $match[1];
			}
			if($params != ''){
				$redirectionUrl .= '?'.$params;
			}
		}
		elseif(preg_match('/\/(di|ne|ae|me|ag|ar)\.php/', $currentUrl)){
			//old version included index.php
			// we need to import all needed conditions and parameters from Old Index.php and adapt them to New Design here
			if(Application::isSetRequestParameter('s')){
				$companyId = (int)Application::getRequestParameterValue('s');
				$httpStatus = 301;
				if(Application::isSetRequestParameter('p')){
					$productId = Application::getRequestParameterValue('p');
					$redirectionUrl = Application::getCurrentUrlTool()->getFullUrl('standListOtherProduct', array('s' => $companyId, 'IDProduit' => $productId), Application::getLanguage());
				}
				else{
					$redirectionUrl = Application::getCurrentUrlTool()->getFullUrl('soc', array('s' => $companyId), Application::getLanguage());
				}
			}

            // string $kw, paramètre de la recherche.
			if(Application::isSetRequestParameter('kw')){
				$httpStatus = 301;
				$kw = Application::getRequestParameterValue('kw');
				if(Application::isSetRequestParameter('scat')) {
					$subCategoryId = Application::getRequestParameterValue('scat');
					$subCategoryName = getCatSousCatName($subCategoryId, Application::getLanguage());
					$redirectionUrl = make_url_site(Application::getLanguage(), 'www').'/tab/'.traitement_url(mb_strtolower($subCategoryName, PROJECT_CHARSET)).'-'.$subCategoryId.'/'.traitement_url($kw).'.html';
			    }
				else{
					// les url de type www.directindustry.it/di.php?f=1&google-adw-it=1&l=It&refkw=61102&kw=motore+brushless passent par là.
					require_once(Application::getPathBeginning().'/scripts/Element/ElementList/ElementListSearch/ElementListSearchProduct/ElementListSearchIndexProduct.class.php');
					$kw = str_replace('-', ' ', $kw);
					$elementListSearchIndexProduct = Application::createObject('ElementListSearchIndexProduct', array($kw, Application::getLanguage()));
					$kwRefId = $elementListSearchIndexProduct->getKwRefId();
					if($kwRefId > 0){
						include_once(Application::getPathBeginning().'/scripts/traitement_global/tabref.inc.php');
						$redirectionUrl = make_url_site(Application::getLanguage()).getTabrefUrl(Application::getSiteId(), Application::getLanguage(), rawurlencode(traitement_url($kw)),$kwRefId);
					}
					if(!$redirectionUrl){
						$redirectionUrl = make_url_site(Application::getLanguage()).'/tab/'.rawurlencode(traitement_url($kw)).'.html';
					}
				}
			}

			// continue any more conditions below for ( ae|ne|di).php parameters
			if(Application::isSetRequestParameter("npc")){
				$npc = Application::getRequestParameterValue('npc');
				$l = Application::getLanguage();
				if(Application::isSetRequestParameter("lg")){
					$l = Application::getRequestParameterValue('lg');
				}
				require_once(Application::getPathBeginning().'/scripts/CatSousCat.fun.php');
				$catName = getCatSousCatName($npc,$l);
				if(!$catName){
					$catName = Translate(162,$l);
				}
				$catName = traitement_url($catName);
				$redirectionUrl ="https://".make_url_site($l,"news")."/press/".$catName."-".$_REQUEST['npc'].".html?lg=".$l;
			}
		}
		else{
            if(Application::getUrlBeginning() == 'classified'){
                // On redirige les urls du sous domaine 'classified' vers la page d'acceuil avec une 410.
                $redirectionUrl = "https://".make_url_site(Application::getLanguage(),'www');
                $httpStatus = 410;
            }
            else {
                $this->objUrl->script = false;
            }
        }

		return array($httpStatus, $redirectionUrl);
    }

    /**
     * Retourne un tableau de nom de paramètre indexés de la même façon que dans $argv
     * @return array
     */
    public function getArgs(){
    	$args = array();
		if(!empty($this->args)){
			$args = array_keys($this->args);
		}
        return $args;
    }

    /**
     * initialise $this->args.
     * @return array
     */
    function initArgs(){
        $ar_args = explode('&',$_SERVER['QUERY_STRING']);
        unset($ar_args[0]);
        foreach($ar_args as $i=>$str){
            $ar_tmp = explode('=', $str);
            $this->args[$ar_tmp[0]] = $ar_tmp[1];
        }
        return $this->args;
    }

	/**
	 * @return bool
	 */
	public function getFilePathEnd(){
		return 'PageEmptyDefault.class.php';
	}
}
?>
