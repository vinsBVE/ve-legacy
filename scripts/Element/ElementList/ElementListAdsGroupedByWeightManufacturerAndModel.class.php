<?php
require_once(__DIR__ . "/../../traitement_global/Application.class.php");
require_once(Application::getPathBeginning().'/scripts/Element/ElementList/AbstractElementListAdsGroupedByWeight.class.php');

/**
 *	Improvement of Classified Ads Referencing - Cache and DataList Management (refers to Development #2171)
 *
 *	Objective: to use only the datalist in the cache data file when the page is loaded
 *	NO cache file refreshing/recreating on web
 *	The datalist in the cache data is refreshed by a cron job:
 *	/private/cronTasks/consolidateElementListAdsGroupedByWeightManufacturerAndModel.cron.php
 *
 *	@KCG
 */
class ElementListAdsGroupedByWeightManufacturerAndModel extends AbstractElementListAdsGroupedByWeight {
	
	public function InitElementFromBDD(){
		// if cache data of the datalist array declaration exists, includes and uses it as the element list
		$fileName = Application::getPathBeginning().'/data_'.Application::getSiteId().'/ElementListAdsGroupedByWeightManufacturerAndModel/ElementListAdsGroupedByWeightManufacturerAndModel.inc.php';
		if(file_exists($fileName)){
			require($fileName);
			$this->_dataList = $datalist;
		}
		else{
			// to avoid undefined key datalist
			$this->_dataList = array (
					'manufacturer' 	=> array(),
					'model'			=> array()
			);
		}
	}
	
	public function getCachingReturnValue(){
		return '[OK]';
	}
	
}
?>