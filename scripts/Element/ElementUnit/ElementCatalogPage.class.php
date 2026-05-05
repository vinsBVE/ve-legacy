<?php
include_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/AbstractElementUnit.class.php');
include_once(Application::getPathBeginning().'/scripts/HabilleTexteRevival.class.php');
include_once(Application::getPathBeginning().'/restricted/lib/LibString.class.php');
require_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/ElementCompany.class.php');

class ElementCatalogPage extends AbstractElementUnit {

	public $_companyId;
	public $_catalogId;
	public $_pageId;

	public $_rawText;

	function __construct($catalogId, $language, $additionalData){
		$this->_catalogId 	= $catalogId;
		$this->_companyId 	= $additionalData['_companyId'];
		$this->_pageId 		= $additionalData['_pageId'];
        $this->_language	= $language;
		$this->ID 			= $this->_catalogId.'_'.$this->_pageId;
		parent::__construct();
	}

	protected function _checkArgumentsIntegrity(){
		return (parent::_checkArgumentsIntegrity() && Validator::isValidID($this->_catalogId));
	}

	/**
	 * @theme Recuperation des infos PDF dans la base de données
	 *
	 */
	function InitElementFromBDD(){
		$company = Application::createObject("ElementCompany", array($this->_companyId, $this->_language));
		$this->ResValide &= $company->getResValide();
		$this->_companyName = $company->getCompanyName();

		$textFile = Application::getPathBeginning().'/pdf/repository_'.Application::getSiteId()."/".$this->_companyId."/".$this->_catalogId."_".$this->_pageId.".txt";
		$this->_rawText = '';
		$this->_wordRefList = '';
		if(file_exists($textFile)){
			$tmp = file_get_contents($textFile);
			$tmp = LibString::reallyStripTags($tmp, '<font>');
			$tmp = LibString::veHtmlToValidHtml($tmp);
			$tmp = str_replace(chr(12), '', $tmp); //importé de pdf_page
			$this->_rawText = $tmp;

			$obj_TXT = new HabilleTexteRevival($this->_language);
			$tab_return = $obj_TXT->ajoute_liens_KWREF_V2($tmp, 'Pdf', $this->_companyId);
			$this->_wordRefList = $tab_return["habillage"];
		}
	}

	function GetResume($pdf_keyword="", $details_max_char = 500){
		return LibString::getResume($this->_rawText, $pdf_keyword, $details_max_char);
	}

	protected function getSingular() {
		return false;
	}

	protected function getPlural() {
		return false;
	}

	public function getCachingReturnValue(){
		return array('ElementCatalog' => array(array('catalogId' => $this->_catalogId, 'language' => $this->_language)));
	}

}
?>
