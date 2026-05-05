<?php
require_once(__DIR__ . "/../../traitement_global/Application.class.php");
require_once(Application::getPathBeginning().'/scripts/Element/AbstractElement.class.php');

abstract class AbstractElementList extends AbstractElement {
	/**
	 * @var array
	 */
	protected $_dataList = array();
	protected $_dataListGeoFiltered = false;
	
	/**
	 * @return Array the raw data (from cache or database)
	 */
	public function getDataList(){
		return $this->_dataList;
	}
	
	
	/**
	 * @return Array the raw data filtered:
	 * 	1 - on geographical area
	 * 	2 - on dynamic filters
	 * 
	 * @param Int $IDCountry
	 * @param Array $dynamicFiltersArray
	 */
	final public function getDynamicFilteredDataList($IDCountry, $dynamicFiltersArray){
		if(!$this->_dataListGeoFiltered){
			$dynamicallyFilteredDataList = $this->getDataList();
			if($IDCountry){
				$dynamicallyFilteredDataList = $this->filterDataListOnGeographicalArea($IDCountry, $dynamicallyFilteredDataList);
			}
			$this->_dataListGeoFiltered = $dynamicallyFilteredDataList;
		}
	
		return $this->filterDataListOnDynamicFilters($dynamicFiltersArray, $this->_dataListGeoFiltered);
	}
	

	/**
	 * Filter the raw data according to the current visitor country and companies limitations
	 * 
	 * @param Int $IDCountry
	 * @param Array $dataList
	 */
	public function filterDataListOnGeographicalArea($IDCountry, $dataList){
		return $dataList;
	}
	
	
	/**
	 * Filter the raw data according to the dynamic filters (length, price, year,...)
	 * 
	 * @param Array $dynamicFiltersArray
	 * @param Array $dataList
	 */
	public function filterDataListOnDynamicFilters($dynamicFiltersArray, $dataList){
		return $dataList;
	}
	

	/**
	 * @return int
	 */
	public function getFirstId(){
		$return = false;
		$data = array_keys($this->getDataList());
		if(count($data)){
			$return = $data[0];
		}
		return $return;
	}

	
	/**
	 * @return int
	 */
	public function getTotalDataArrayCount(){
		return count($this->_dataList);
	}
}
?>