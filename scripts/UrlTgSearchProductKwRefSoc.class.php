<?php
require_once(Application::getPathBeginning().'/scripts/AbstractUrlTgSearchProduct.class.php');
require_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/ElementKwRefSociete.class.php');

/**
 * Manage URL with key : recherche_kwref
 */
class UrlTgSearchProductKwRefSoc extends AbstractUrlTgSearchProduct {

	/**
	 * @param string $key
	 * @param array $args [optional]
	 * @param string $l [optional]
	 * @return string
	 */
	public function get($key, $args = array(), $l = ''){
		$url = false;
		if(!Validator::isValidLanguage($l)){
			$l = Application::getLanguage();
		}

		if(!empty($args['MotCleKWRefID']) && !empty($args['LabelSocieteRefId'])){
		    $url = FALSE;

    		$labelKWRefSoc = $args['MotCle'];
    		$idKWRefSoc = $args['MotCleKWRefID'].'-'.$args['LabelSocieteRefId'];

    		// Récupération de la clé KWRef / Soc pour la langue en cours.
    		$tabProdSocRef = Application::getCurrentUrlTool()->getTabProdSocRef();
    		$prodmanuf = $tabProdSocRef[Application::getSiteId()][$l];

    		$url = $this->_transform('/'.$prodmanuf.'/'.traitement_url(traitement_motcle($args['MotCle'], $l, true, false, true, false, array('-', '')), $l).'-'.$idKWRefSoc.'.html', $args);
        }

		return $url;
	}

	/**
	 * @param int $httpStatus [optional]
	 * @param string $redirectionUrl [optional]
	 * @return array
	 */
	protected function _check($httpStatus = false, $redirectionUrl = ''){
	    if(!empty($this->args['MotCleKWRefID']) && !empty($this->args['LabelSocieteRefId'])){
		    // Construction de l'URL KWRef / Soc.
		    $param = array($this->args['MotCleKWRefID'], $this->args['LabelSocieteRefId'], Application::getLanguage());
		    $elementKWRefSociete = Application::createObject('ElementKWRefSociete', $param);

		    $labelKWRefSoc = traitement_url(traitement_motcle($elementKWRefSociete->getLabelKWRefSoc(), Application::getLanguage(), true, true, true, true, array('-', '')));
		    $argMotCleTreated = traitement_url(traitement_motcle($this->args['MotCle'], Application::getLanguage(), true, true, true, true, array('-', '')));
    		if($argMotCleTreated !== $labelKWRefSoc){
        		// Récupération de la clé KWRef / Soc pour la langue en cours.
        		$tabProdSocRef = Application::getCurrentUrlTool()->getTabProdSocRef();
        		$prodmanuf = $tabProdSocRef[Application::getSiteId()][Application::getLanguage()];
        		$idKWRefSoc = $this->args['MotCleKWRefID'].'-'.$this->args['LabelSocieteRefId'];

        		$redirectionUrl = $this->_transform('/'.$prodmanuf.'/'.$labelKWRefSoc.'-'.$idKWRefSoc.'.html', $args);
    		    $httpStatus = 301;
    		}

		    if(FALSE === $elementKWRefSociete->isOnline()){
		        $redirectionUrl = '/tab/'.$argMotCleTreated.'.html';
		        $httpStatus = 410;
		    }
	    }
	    return parent::_check($httpStatus, $redirectionUrl);
	}

	/**
	 * @return string
	 */
	public function getFilePathEnd(){
		return 'Search/Product/PageSearchProduct.class.php';
	}

	/**
	 * @return array
	 */
	public function getArgs(){
		return array('1' => 'MotCle', '2' => 'MotCleKWRefID', '3' => 'LabelSocieteRefId');
	}

	/**
	 * @return instance of class
	 */
	protected function _getElementList(){
		$args = $this->args;
		require_once(Application::getPathBeginning().'/scripts/Element/ElementList/ElementListResultSet/ElementListResultSetProduct/ElementListResultSetProductGroupedByCompany.class.php');
		return Application::createObject('ElementListResultSetProductGroupedByCompany', array(LibSearch::processSearchedSentence($args['MotCle']), Application::getLanguage(), array()));
	}

	/**
	 * @return instance of class
	 */
	protected function _getViewList($elementListResultSetGroupedByCompany){
		$args = $this->args;
		require_once(Application::getPathBeginning().'/scripts/View/ViewList/ViewListResultSet/ViewListResultSetProducts/ViewListResultSetProductsGroupedByCompany.class.php');
		return new ViewListResultSetProductsGroupedByCompany(LibSearch::processSearchedSentence($args['MotCle']), Application::getLanguage(), $elementListResultSetGroupedByCompany, false, 0, ConfigProductSearchList::getNbMaxProductPerPage(), false, false);
	}
}
?>