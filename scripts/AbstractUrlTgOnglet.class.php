<?php
require_once(__DIR__ . "/traitement_global/Application.class.php");
include_once(Application::getPathBeginning().'/scripts/UrlTg.class.php');
include_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/ElementCompany.class.php');
include_once(Application::getPathBeginning().'/scripts/SingularPluralAccess.class.php');

abstract class AbstractUrlTgOnglet extends UrlTg {
	/**
	 * @var bool
	 */
	protected $_checkCompanyOnly = false;
	/**
	 * @var bool
	 */
	protected $_checkCompanyName = true;

	/**
     * @param string $key
     * @param array $args
     * @param string $l [optional]
     * @return string
     */
    public function get($key, $args = array(), $l = ''){

    	$url = false;
		$args = $this->_applyPatchOnArgs($args);
		if(empty($l)){
    		$l = Application::getLanguage();
    	}
        //We have to return the stand URL even there is no given highlighted product
        if(!isset($args['IDProduit']) && isset($args['s'])){
        	$elementCompany = Application::createObject('ElementCompany', array($args['s'], $l));
			$args['NomSociete'] = $elementCompany->getCompanyName();
			if ($elementListCompanyItem = $this->_getCompanyElementList($elementCompany)) {
				$firstId = $elementListCompanyItem->getFirstId();
				if($firstId !== false){
					$args['IDProduit'] = $firstId;
				}
			}
        }

        if(isset($args['IDProduit'])){
        	require_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/'.$this->_getElementUnitClassName().'.class.php');
			$elementUnit = Application::createObject($this->_getElementUnitClassName(), array($args['IDProduit'], $l));
			if($elementUnit->getCompanyId()){
				$args['s'] = $elementUnit->getCompanyId();
			}
			if(!isset($args['NomProduit'])){
				$args['NomProduit'] = $this->_getElementUnitTitleInCount($elementUnit, $key);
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
     * @param string $url
     * @param array $ar_args
     * @return string
     */
    protected function _transform($url, $ar_args){
    	if(empty($ar_args)){
    		$ar_args = $this->args;
    	}
        return parent::_transform($url, $ar_args);
    }

	/**
     * @return string
     */
    public function getContext(){
        return '__Soc'.$this->args['s'];
    }

	/**
	 * @param int $httpStatus [optional]
	 * @param string $redirectionUrl [optional]
	 * @return array
	 */
	protected function _check($httpStatus = FALSE, $redirectionUrl = '')
    {
		$args = $this->_applyPatchOnArgs($this->args);
		require_once(Application::getPathBeginning().'/restricted/lib/LibUrlChecker.class.php');

		if ($this->_checkCompanyOnly) {
			//For some specific key, just check the company
			$elementCompany = Application::createObject('ElementCompany', array($args['s'], Application::getLanguage()));
			$companyExists = LibUrlChecker::checkCompanyExists($elementCompany, $args, $this->err_msg);
			if($companyExists){
				$companyIsOnline = LibUrlChecker::checkCompanyIsOnline($elementCompany, $args, $this->err_msg);
				if($companyIsOnline){
					if($this->_checkCompanyName){
						$companyNameIsOk = LibUrlChecker::checkCompanyName($elementCompany, $args, $this->err_msg);
						if($companyNameIsOk){
							$httpStatus = false;
							$redirectionUrl = '';
						}
						else{
							$httpStatus = 301;
							$args['NomSociete'] = $elementCompany->getCompanyName();
							$redirectionUrl = Application::getCurrentUrlTool()->getFullUrl($this->key, $args);
						}
					}
					else{
						$httpStatus = false;
						$redirectionUrl = '';
					}
				}
				else{
					$httpStatus = 410;
					$redirectionUrl = Application::getCurrentUrlTool()->getFullUrl($this->_getHomepageKey(), array());
				}
			}
			else{
				$httpStatus = 404;
				$redirectionUrl = Application::getCurrentUrlTool()->getFullUrl($this->_getHomepageKey(), array());
			}
		}
		else{

			//For all other key, check the element and the company (element prevails on company)
			require_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/'.$this->_getElementUnitClassName().'.class.php');
			$elementUnit = Application::createObject($this->_getElementUnitClassName(), array($args['IDProduit'], Application::getLanguage()));
			$elementUnitExists = LibUrlChecker::checkElementUnitExists($elementUnit, $args, $this->err_msg);
			$elementCompany = Application::createObject('ElementCompany', array($args['s'], Application::getLanguage()));
			$companyExists = LibUrlChecker::checkCompanyExists($elementCompany, $args, $this->err_msg);
			$companyIsOnline = LibUrlChecker::checkCompanyIsOnline($elementCompany, $args, $this->err_msg);
			$companyElementList = array();
            $IDElement = $elementUnit->getCompanyId();
            if($elementCompany->getCompanyId() != $IDElement && !empty($IDElement)) {
                $httpStatus = 301;
                $args['s'] = $IDElement;
                include_once('/home/dirind/www/'.Application::getSiteName().'/scripts/HTTPStatus.fun.php');
                HTTPStatus(
                    $httpStatus,
                    $this->_buildUrl($this->key, $args, Application::getLanguage()),
                    FALSE,
                    FALSE
                );
            }
			if($companyExists && $companyIsOnline){
				if($compList = $this->_getCompanyElementList($elementCompany)) { // avoid fatal error on NULL->getDataList()
					$companyElementList = $compList->getDataList();
				}
			}
			else{
				$httpStatus = 404;
                $redirectionUrl = Application::getCurrentUrlTool()->getFullUrl($this->_getHomepageKey(), array());
			}
			if($elementUnitExists && (($args['s'] == $elementUnit->getCompanyId()) && isset($companyElementList[$args['IDProduit']]))){
				$elementUnitIsOnline = LibUrlChecker::checkElementUnitIsOnline($elementUnit, $args, $this->err_msg);
				if($elementUnitIsOnline && (($args['s'] == $elementUnit->getCompanyId()) && isset($companyElementList[$args['IDProduit']]))){
					$elementNameIsOk = LibUrlChecker::checkElementUnitName($elementUnit, $args, $this->key, $this->err_msg);
					if($elementNameIsOk){
						if($companyExists){
							if($companyIsOnline && ('pageCatalog' != $this->key && 410 != $httpStatus)){
								$companyNameIsOk = LibUrlChecker::checkCompanyName($elementCompany, $args, $this->err_msg);
								if($companyNameIsOk){
									$httpStatus = false;
									$redirectionUrl = '';
								}
								else{
									$httpStatus = 301;
									$args['NomSociete'] = $elementUnit->getCompanyName();
								}
							}
							else if(!$companyIsOnline){
								$httpStatus = 410;
								$args['s'] 		  = $elementUnit->getCompanyId();
								$args['NomSociete'] = $elementUnit->getCompanyName();
							}
						}
						else{
							$httpStatus = 404;
							$args['s'] 		  = $elementUnit->getCompanyId();
							$args['NomSociete'] = $elementUnit->getCompanyName();
						}
					}
					else{
						$httpStatus = 301;
						$args['NomProduit'] = $this->_getElementUnitTitleInCount($elementUnit, $this->key);
						$args['s'] 		  	= $elementUnit->getCompanyId();
						$elementCompany = Application::createObject('ElementCompany', array($args['s'], Application::getLanguage()));
						$args['NomSociete'] = $elementCompany->getCompanyName();
					}
				}
				else{
					$httpStatus = 410;
					if($companyExists && $companyIsOnline){
						if ($elementListCompanyItem = $this->_getCompanyElementList($elementCompany)) {
							$firstElementId = $elementListCompanyItem->getFirstId();
							$firstElement = Application::createObject($this->_getElementUnitClassName(), array($firstElementId, Application::getLanguage()));
							$args['IDProduit']  = $firstElementId;
							$args['NomProduit'] = $this->_getElementUnitTitleInCount($firstElement, $this->key);
							$args['NomSociete'] = $firstElement->getCompanyName();
						}
						else {
							$redirectionUrl = Application::getCurrentUrlTool()->getFullUrl($this->_getHomepageKey(), array());
						}
					}
				}
			}
			else{
				$httpStatus = 410;
				if($companyExists && $companyIsOnline){
					if ($elementListCompanyItem = $this->_getCompanyElementList($elementCompany)) {
						$firstElementId = $elementListCompanyItem->getFirstId();
						if($firstElementId){
						    $firstElement = Application::createObject($this->_getElementUnitClassName(), array($firstElementId, Application::getLanguage()));
						    $args['IDProduit']  = $firstElementId;
						    $args['NomProduit'] = $this->_getElementUnitTitleInCount($firstElement, $this->key);
						    $args['NomSociete'] = $firstElement->getCompanyName();
						    $args['s'] = $firstElement->getCompanyId();
						    if('pageCatalog' == $this->key){
						        $args["page"] = 1;
							    $redirectionUrl = Application::getCurrentUrlTool()->getFullUrl('standListOtherCatalog', $args);
						    }
						}
					}
					else {
						$redirectionUrl = Application::getCurrentUrlTool()->getFullUrl($this->_getHomepageKey(), array());
					}
				}
			}
			//Final check to ensure that we redirect on something that has a title (Element can exists in other languages only)
			if($httpStatus and empty($redirectionUrl)){
				if(!empty($args['NomProduit']) and !empty($args['IDProduit'])){
					$redirectionUrl = Application::getCurrentUrlTool()->getFullUrl($this->key, $args);
				}else{
					$redirectionUrl = Application::getCurrentUrlTool()->getFullUrl($this->_getHomepageKey(), array());
				}
			}
		}

		return parent::_check($httpStatus, $redirectionUrl);
    }

	/**
	 * @return string
	 */
	abstract protected function _getElementUnitClassName();

	/**
	 * @param ElementUnitXXX $elementUnit
	 * @return string
	 */
	abstract protected function _getElementUnitTitle($elementUnit);

	/**
	 * @param string $language
	 * @return string
	 */
	abstract protected function _getSpecificUrlPart();

	/**
	 * @return string
	 */
	abstract protected function _getHomepageKey();

	/**
	 * @param ElementCompany $elementCompany
	 * @return int
	 */
	abstract protected function _getCompanyElementList($elementCompany);

	/**
	 * @param string $key
	 * @param array $args
	 * @param string $l
	 * @return string
	 */
	protected function _buildUrl($key, $args, $l) {
		return $this->_transform(
            '/' .
            $this->_getSpecificUrlPart() . '/' .
            traitement_url(traitement_motcle($args['NomSociete'], $l, TRUE, TRUE, FALSE, TRUE, array('-', ''))).
            '/' .
            traitement_url(traitement_motcle($args['NomProduit'], $l, TRUE, TRUE, FALSE, TRUE, array('-', ''))).
            '-' . $args['s'] . '-' . $args['IDProduit'] . '.html', $args);
	}

	/**
	 * TEMPORARY PATCH
	 * @param array $args
	 * @return array
	 */
	protected function _applyPatchOnArgs($args){
		return $args;
	}

	protected function _getElementUnitTitleInCount($elementUnit, $urlKey) {
		return $elementUnit->getTitleByForm(SingularPluralAccess::getForm('URL', $urlKey));
	}
}
?>