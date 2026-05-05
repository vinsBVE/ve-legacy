<?php
require_once (Application::getPathBeginning().'/scripts/View/ViewList/AbstractViewList.class.php');
require_once (Application::getPathBeginning().'/scripts/Element/ElementUnit/ElementCompany.class.php');

abstract class AbstractViewListCompany extends AbstractViewList{

	public $_companyId;
	public $productList;

    /**
     * Helper de texte.
     *
     * @var TextCleaningHelper
     */
    protected $_textCleaningHelper;

	public function __construct($companyId, $language){
		$this->_language = $language;
		$this->_companyId = $companyId;
		$this->ID = $companyId;
		//création de l'element societe afin de récuperer l'elementListeCompanyProduct correspondant
		$company = Application::createObject("ElementCompany", array($this->_companyId, $this->_language));
		$this->productList = array();
		if($tmp = $company->getElementListCompanyProduct()) {
			$this->productList = $tmp->getDataList();
		}

        $this->_textCleaningHelper = Application::getIocComponent('TextCleaningHelper');
		parent::__construct();
	}

}
?>
