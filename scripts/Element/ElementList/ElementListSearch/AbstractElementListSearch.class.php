<?php
require_once(Application::getPathBeginning().'/scripts/Element/ElementList/AbstractElementList.class.php');
require_once(Application::getPathBeginning().'/restricted/lib/LibArray.class.php');
include_once(Application::getPathBeginning().'/restricted/lib/LibKeywordDictionary.class.php');

abstract class AbstractElementListSearch extends AbstractElementList {
	/**
	 * @var string
	 */
	protected $_searchedSentence = '';
	/**
	 * @var array
	 */
	protected $_searchedWords = array();
	/**
	 * @var array
	 */
	protected $_filters = array();
	/**
	 * @var string
	 */
	protected $_useFilterLength = '0';
	/**
	 * Suggested keyword
	 * @var string
	 */
	protected $_suggestedKeyword = '';
	/**
	 * Retrive suggested keyword using pspell when there is no result on normal search
	 * @var bool
	 */
	protected $_isSuggestedKeywordRetrieved = false;
	/**
	 * No result returned on searching using suggested keyword
	 * @var bool
	 */
	protected $_isNoSuggestionResult = false;
	
	/**
	 * @param string $searchedSentence
	 * @param string $language
	 */
	public function __construct($searchedSentence = ''){
		if(!empty($searchedSentence)){
			include_once(Application::getPathBeginning().'/restricted/lib/LibSearch.class.php');
			$this->_searchedSentence = LibSearch::cleanString($searchedSentence, $this->_language);
			$this->_searchedWords = LibSearch::splitSearchedSentence($this->_searchedSentence);
		}
		parent::__construct();
	}
	
	/**
	 * @return bool
	 */
	protected function _checkArgumentsIntegrity(){
		return (parent::_checkArgumentsIntegrity() && is_string($this->_searchedSentence));
	}
	
	/**
	 * @param array $resultsList
	 * @param string $companyIdFieldName
	 * @return array
	 */
	protected function _filterResultsListOnGeoArea($resultsList, $companyIdFieldName, $idCountry){
		$filteredResultsList = array();
		if(LibArray::isNotEmpty($resultsList) && !empty($companyIdFieldName)){
			require_once(Application::getPathBeginning().'/scripts/Element/ElementList/ElementListGeoAreaByCompany.class.php');
			$elementListGeoAreaByCompany = Application::createObject('ElementListGeoAreaByCompany', array());
			$this->ResValide &= $elementListGeoAreaByCompany->getResValide();
			
			$companyIds = array();
			foreach($resultsList as $data){
				$companyIds[$data[$companyIdFieldName]] = $data[$companyIdFieldName];
			}
			$authorisedCompanyIds = $elementListGeoAreaByCompany->getAuthorisedCompanyIds($companyIds, $idCountry);
			foreach($resultsList as $productId => $data){
				$companyId = $data[$companyIdFieldName];
				if(isset($authorisedCompanyIds[$companyId])){
					$filteredResultsList[$productId] = $data;
				}
			}
		}
		return $filteredResultsList;
	}
	
	/**
	 * Get suggested keyword using pspell
	 * @return string
	 */
	protected function _setSuggestedKeyword(){
		$suggestedKeyWord = LibKeywordDictionary::suggest($this->_searchedSentence, $this->_language,$this->_isSuggestedKeywordRetrieved);
		if(!empty($suggestedKeyWord)){
			$this->_suggestedKeyword = $suggestedKeyWord;
		}
	}
	
	/**
	 * @param string $initResultFunction : name of function which manages searching
	 * @param string $parameter : name of parameter needed in calling function init result
	 * @return array
	 */
	protected function _setDataListUsingSuggestedKeyword($initResultFunction, $parameter){
		$this->_setSuggestedKeyword();
		$suggestedKeyword = LibSearch::splitSearchedSentence($this->getSuggestedKeyword());
		$this->_dataList = $this->$initResultFunction($suggestedKeyword, $this->_language, $this->$parameter);
		if(empty($this->_dataList)){
			$this->_isNoSuggestionResult = true;
		}
	}
	
	/**
	 * @return string
	 */
	public function getSuggestedKeyword(){
		return $this->_suggestedKeyword;
	}
	
	/**
	 * @return bool
	 */
	public function isSuggestedKeywordRetrieved(){
		return $this->_isSuggestedKeywordRetrieved;
	}
	
	/**
	 * @return bool
	 */
	public function isNoSuggestionResult(){
		return $this->_isNoSuggestionResult;
	}
	
	/**
	 * @param string $filterName
	 * @param mixed $value
	 */
	public function setFilterValue($filterName, $value){
		$this->_filters[$filterName] = $value;
	}
	
	
	public function unsetFilterValue($filterName){
		unset($this->_filters[$filterName]);
	}
	
	/**
	 * @param string $filterName
	 * @param mixed $value
	 */
	public function setFilterMinValue($filterName, $value){
		if(!isset($this->_filters[$filterName])){
			$this->_filters[$filterName] = array('min' => false, 'max' => false);
		}
		$this->_filters[$filterName]['min'] = $value;
	}
	
	/**
	 * @param string $filterName
	 * @param mixed $value
	 */
	public function setFilterMaxValue($filterName, $value){
		if(!isset($this->_filters[$filterName])){
			$this->_filters[$filterName] = array('min' => false, 'max' => false);
		}
		$this->_filters[$filterName]['max'] = $value;
	}
	
	/**
	 * @param string $value
	 */
	public function setUseFilterLength($value){
		$this->_useFilterLength = $value;
	}
	
	/**
	 * @return string
	 */
	public function getUseFilterLength(){
		return $this->_useFilterLength;
	}
	
	/**
	 * @return array
	 */
	public function getFilters(){
		return $this->_filters;
	}
	
	public function getCachingReturnValue(){
		return '[OK]';
	}
	
}
?>