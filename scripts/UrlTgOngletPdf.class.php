<?php
include_once(Application::getPathBeginning().'/scripts/AbstractUrlTgOnglet.class.php');
include_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/ElementCompany.class.php');
include_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/ElementCatalog.class.php');

/**
 * Manage URL with key :
 * 		standListOtherCatalog
 */
class UrlTgOngletPdf extends AbstractUrlTgOnglet {

	/**
	 * @return string
	 */
	public function getFilePathEnd(){
        return 'Stand/PageStandListOtherCatalog.class.php';
    }

    /**
     * @return array
     */
    public function getArgs(){
        // Cette fonction ne doit plus être appelée.
        return false;
    }

    public function get($key, $args = array(), $l = ''){
    	$url = false;
		$args = $this->_applyPatchOnArgs($args);
		if(empty($l)){
    		$l = Application::getLanguage();
    	}
    	if(!isset($args['NomSociete']) && isset($args['s'])){
        	$elementCompany = Application::createObject('ElementCompany', array($args['s'], $l));
			$args['NomSociete'] = $elementCompany->getCompanyName();
        }
        $url = $this->_buildUrl($key, $args, $l);
		return $url;
    }

    /**
     * @return array
     */
    public function getArgs4log(){
        $ar_args = array('cle_Societe_ID' => $this->args['s']);
        return $ar_args;
    }

	/**
	 * @return string
	 */
	protected function _getElementUnitClassName(){
		return 'ElementCatalog';
	}

	/**
	 * @param ElementCatalog $elementUnit
	 * @return string
	 */
	protected function _getElementUnitTitle($elementUnit){
		return $elementUnit->getTitle();
	}

	/**
	 * @return string
	 */
	protected function _getSpecificUrlPart(){
		return 'pdf';
	}

	/**
     * @param string $key
     * @return string
     */
    public function getPrefix($key){
        return 'pdf';
    }

	/**
	 * @return string
	 */
	protected function _getHomepageKey(){
		return 'accueil_pdf';
	}

	/**
	 * @param ElementCompany $elementCompany
	 *
	 * @deprecated since 5.0.0
	 *
	 * @return NULL
	 */
	protected function _getCompanyElementList($elementCompany){
		return null;
	}

    /**
	 * @param int $httpStatus [optional]
	 * @param string $redirectionUrl [optional]
	 * @return array
	 */
	protected function _check($httpStatus = false, $redirectionUrl = ''){
		if(($this->key != 'pageCatalog')){
			$this->_checkCompanyOnly = true;
		}
        return parent::_check($httpStatus, $redirectionUrl);
    }

	/**
	 * @param string $key
	 * @param array $args
	 * @param string $l
	 * @return string
	 */
	protected function _buildUrl($key, $args, $l){
		$url = '';
		if($this->key=='standListOtherCatalogOld'){
			$key = 'standListOtherCatalog';
			$this->key='standListOtherCatalogOld';
		}elseif($key=='standListOtherCatalog'){
		  	$url = $this->_transform('/'.$this->_getSpecificUrlPart().'/'.traitement_url(traitement_motcle($args['NomSociete'], $l)).'-'.$args['s'].'.html', $args);
		}else{
			$url = parent::_buildUrl($key, $args, $l);
		}
		return $url;
	}

	/**
	 * TEMPORARY PATCH
	 * @param array $args
	 * @return array
	 */
	protected function _applyPatchOnArgs($args){
		if(!isset($args['NomProduit'])){
			if(isset($args['TitrePDF'])){
				$args['NomProduit'] = $args['TitrePDF'];
			}
		}
		else{
			$args['TitrePDF'] = $args['NomProduit'];
		}
		return $args;
	}
}
?>
