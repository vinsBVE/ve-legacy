<?php
require_once(Application::getPathBeginning().'/scripts/View/ViewOther/ViewFilter/AbstractViewFilter.class.php');
require_once(Application::getPathBeginning().'/restricted/lib/LibCountry.class.php');

class ViewFilterListOnGeographicalArea extends AbstractViewFilter {
	/**
	 * @var array
	 */
	protected $_elementList;
	/**
	 * @var int
	 */
	protected $_selectedElementId;
	/**
	 * @var string
	 */
	protected $_attributeName;
	
	/**
	 * @param string $filterId
	 * @param strong $language
	 * @param array $countryIdList
	 * @param int $selectedCountryId
	 * @param string $countryAttributeName
	 * @param string $postFormName
	 * @param string $defaultActionUrl [optional]
	 */
	public function __construct($filterId, $language, $countryIdList, $selectedCountryId, $countryAttributeName, $postFormName, $defaultActionUrl = false,$hasContinents = false){
		$this->_elementList = $countryIdList;
		$this->_selectedElementId = $selectedCountryId;
		$this->_attributeName = $countryAttributeName;
		$this->_hasContinents = $hasContinents;
		parent::__construct($filterId, Translate(971, $language), $postFormName, $defaultActionUrl);
	}
	
	/**
	 * @return string
	 */
	protected function initHtmlContent(){
		if($this->_selectedElementId !== false){
			$selectedElementId = $this->_selectedElementId;
		}
		else{
			$selectedElementId = 'false';
		}
		if($this->_defaultActionUrl !== false){
			$defaultActionUrl = $this->_defaultActionUrl;
		}
		else{
			$defaultActionUrl = 'false';
		}
		$script = '
		initGeoAreaFilter({
			filterId 	  : "'.$this->_filterId.'",
			currentValue  : '.$selectedElementId.',
			postFormName  : "'.$this->_postFormName.'",
			attributeName : "'.$this->_attributeName.'",
			defaultActionUrl : "'.$defaultActionUrl.'"
		});
		';
		$this->registerEndEval($this->_filterId.'-select-filter', $script);
		return '
		<div id="'.$this->_filterId.'" class="filter-wrapper">
			<div class="filter-label">'.$this->_label.'</div>
			'.LibCountry::getHtmlSelectCountry(array('class' => 'filter-list'), 8318, false, $this->_elementList,0,true,$this->_hasContinents).'
		</div>
		<div class="tester right">'.//LibCountry::getHtmlSelectContinentList( $this->_elementList).
		'</div>
		';
	}
	
	public function includeJS(){
		parent::includeJS();
		$this->registerScriptJquery();
		$this->registerScriptFile('/lib/jquery/plugins/jquery.formManipulator.js');
		$this->registerScriptFile('/scripts/View/ViewOther/ViewFilter/ViewFilterList/ViewFilterListOnGeographicalArea.js');
	}
	
	public function includeCSS(){
		parent::includeCSS();
		$this->registerCssFile('/scripts/View/ViewOther/ViewFilter/ViewFilterList/ViewFilterListOnGeographicalArea.tpl.css');
	}
	
	protected function getElementData(){}
}
?>