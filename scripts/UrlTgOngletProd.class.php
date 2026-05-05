<?php
require_once(Application::getPathBeginning().'/scripts/AbstractUrlTgOnglet.class.php');
require_once Application::getPathBeginning() . '/lib/exhibitor/ExhibitorManager.php';

/**
 * Manage URL with key :
 * 		soc
 * 		soc_old
 * 		standListOtherProduct
 */
class UrlTgOngletProd extends AbstractUrlTgOnglet {

	/**
     * @param string $key
     * @param array $args
     * @param string $l [optional]
     * @return string
     */
    public function get($key, $args = array(), $l = '')
    {
    	$url = false;
		$args = $this->_applyPatchOnArgs($args);
		if(empty($l)){
    		$l = Application::getLanguage();
    	}
        //We have to return the stand URL even there is no given highlighted product
        if(!isset($args['IDProduit']) && isset($args['s'])){
            // Création de la nouvelle url veng pour le stand produit.
            if (TRUE === isset($args['origin']) && 'ViewHeaderStand' == $args['origin']) {
                if(!isset($args['NomSociete'])){
                    $elementCompany = Application::createObject('ElementCompany', array($args['s'], $l));
                    $args['NomSociete'] = $elementCompany->getCompanyName();
                }
                $url = $this->_buildUrl($key, $args, $l);
            } else {
                $exhibitorManager = new ExhibitorManager();
                $intCompanyId = (integer) $args['s'];
                $siteBean = Application::getContextBean()->getSiteBean();

                try {
                    $args['IDProduit'] = $exhibitorManager->getMainProductIdByCompanyId($siteBean, $intCompanyId, Application::getLanguage());
                } catch (FunctionalException $e) {
                    // si aucun produit actif et en ligne n'est trouvé, on ne fait rien.
                }
            }
        }

        if(isset($args['IDProduit'])){
        	require_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/'.$this->_getElementUnitClassName().'.class.php');
			$elementUnit = Application::createObject($this->_getElementUnitClassName(), array($args['IDProduit'], $l));
			if($elementUnit->getCompanyId()){
				$args['s'] = $elementUnit->getCompanyId();
			}
			if(!isset($args['NomSociete'])){
				$elementCompany = Application::createObject('ElementCompany', array($args['s'], $l));
        		$args['NomSociete'] = $elementCompany->getCompanyName();
			}
			$url = $this->_buildUrl($key, $args, $l);
        }
        if($key=='standListOtherProduct'){
	        $currentUrl = Application::getCurrentUrlTool()->getRequestUrl();
			if(preg_match('/\/video\//', $currentUrl)){
				$url .="#video";
			}
        }
		return $url;
    }

	/**
	 * @return string
	 */
	public function getFilePathEnd(){
		return '';
    }

    /**
     * @return array
     */
    public function getArgs(){
    	$args = array();
        if($this->key == 'soc'){
        	$args = array('1' => 'NomSociete', '2' => 's');
		}
		else{
			$args = array('1' => 'NomSociete', '2' => 's', '3' => 'IDProduit');
		}
        return $args;
    }

    /**
     * @return array
     */
    public function getArgs4log(){
        return array(
	        'cle_Societe_ID' => $this->args['s'],
	        'cle_Produit_ID' => $this->args['IDProduit']
        );
    }

	/**
	 * @see /scripts/Url#getSection()
	 * @return string
	 */
	public function getSection(){
		return 'PRODUCTS';
	}

	/**
	 * @return string
	 */
	protected function _getElementUnitClassName(){
		return 'ElementProduct';
	}

	/**
	 * @param ElementProduct $elementUnit
	 * @return string
	 */
	protected function _getElementUnitTitle($elementUnit){
		return $elementUnit->getSignificantKeyword();
	}

	/**
	 * @return string
	 */
	protected function _getSpecificUrlPart(){
		return 'prod';
	}

	/**
	 * @return string
	 */
	protected function _getHomepageKey(){
		return 'accueil';
	}

	/**
	 * @param ElementCompany $elementCompany
	 * @return ElementListCompanyProduct
	 */
	protected function _getCompanyElementList($elementCompany){
		return $elementCompany->getElementListCompanyProduct();
	}

	/**
	 * @param int $httpStatus [optional]
	 * @param string $redirectionUrl [optional]
	 * @return array
	 */
	protected function _check($httpStatus = false, $redirectionUrl = ''){
		if($this->key == 'soc'){
			$this->_checkCompanyOnly = true;
		}
        return parent::_check($httpStatus, $redirectionUrl);
    }

    /**
     * Construit l'url d'un produit.
     *
     * Cette méthode à été surchargée depuis le ticket #20149.
     * Ceci afin de pas entravé la construction des url des autres stratégies
     * qui hérite de la classe mère "AbstractUrlTgOnglet".
     *
     * @param string $key  Clé de routing.
     * @param array  $args Arguments dynamiques.
     * @param string $l    Langue courante.
     *
     * @return string
     */
    protected function _buildUrl($key, $args, $l)
    {
        // Création de la nouvelle url veng pour le stand produit.
        if (TRUE === isset($args['origin']) && 'ViewHeaderStand' == $args['origin']) {
            return $this->_transform('/' .
                    $this->_getSpecificUrlPart() . '/' .
                    traitement_url(traitement_motcle($args['NomSociete'], $l,
                                                     true, true, false, true,
                                                     array('-', ''))) .
                    '-' . $args['s'] . '.html', $args);
        }

        return $this->_transform(
                '/' .
                $this->_getSpecificUrlPart() . '/' .
                traitement_url(traitement_motcle($args['NomSociete'], $l, true,
                                                 true, false, true,
                                                 array('-', ''))) .
                '/product-' . $args['s'] . '-' . $args['IDProduit'] . '.html', $args);
    }
}
?>
