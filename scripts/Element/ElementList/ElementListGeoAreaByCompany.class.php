<?php
require_once(Application::getPathBeginning().'/scripts/Element/ElementList/AbstractElementList.class.php');

class ElementListGeoAreaByCompany extends AbstractElementList {

	public function __construct(){
		$this->ID = 'ElementListGeoAreaByCompany';
		$this->_language = 'En';
		parent::__construct();
	}

	public function InitElementFromBDD(){
		$this->_dataList = $this->_getGeoAreaByCompany();
	}

	/**
	 * @return array
	 */
	private function _getGeoAreaByCompany(){
		$geoAreaByCompany = array();
		$query = '
			SELECT
				companyId AS CompanyID,
				GROUP_CONCAT(DISTINCT AvailableGeolocByCompany.countryId SEPARATOR " ") AS GeoAreas
			FROM
				AvailableGeolocByCompany
				INNER JOIN Societe ON Societe.ID = AvailableGeolocByCompany.companyId
			WHERE
				Societe.StatutCom > 0
			GROUP BY
				companyId;
		';

		$resource = mysql_load_balanced_query($query);
		$valide = true && $resource;
		$this->ResValide = $valide;

		if(is_resource($resource)){
			while(list($companyId, $geoAreas) = mysql_fetch_row($resource)){
				if ($geoAreas != '8318')
					$geoAreaByCompany[$companyId] = explode(' ', $geoAreas);
			}
		}
		return $geoAreaByCompany;
	}

	/**
	 * @param array $companyIds
	 * @param int $visitorCountryId
	 * @return array
	 */
	public function getAuthorisedCompanyIds($companyIds, $visitorCountryId){
		$authorisedCompanyIds = array();
		include_once(Application::getPathBeginning().'/restricted/lib/LibArray.class.php');
		if(LibArray::isNotEmpty($companyIds)){
			$currentvisitorGeoAreas = $this->_getVisitorGeoAreas($visitorCountryId);
			if(LibArray::isNotEmpty($currentvisitorGeoAreas)){
				foreach($companyIds as $companyId){
					if(isset($this->_dataList[$companyId])){
						$companyGeoAreas = $this->_dataList[$companyId];
						$intersectGeoAreas = array_intersect($currentvisitorGeoAreas, $companyGeoAreas);
						if(!empty($intersectGeoAreas)){
                                                    $authorisedCompanyIds[$companyId] = $companyId;
						}
					} else {
						//Worldwide (8318)
                                            $authorisedCompanyIds[$companyId] = $companyId;
					}
				}
			}
		}
		return $authorisedCompanyIds;
	}

	/**
	 * @param int $visitorCountryId
	 * @return array
	 */
	private function _getVisitorGeoAreas($visitorCountryId){
		include_once(Application::getPathBeginning().'/scripts/UpCountry.fun.php');
		return UpCountry($visitorCountryId);
	}

	public function filterDataList($sourceDatalist, $VisitorCountryId, $sourceDataListFirstLevelCompanyKeyName=false){
		//Contruct the source datalist companies IDS
		if(!$sourceDataListFirstLevelCompanyKeyName){
			$firstLevelKeyIsCompanyID = true;
			$sourceCompaniesID = array_keys($sourceDatalist);
		}else{
			$firstLevelKeyIsCompanyID = false;
			$sourceCompaniesID = array();
			foreach($sourceDatalist as $i=>$row){
				if(isset($row[$sourceDataListFirstLevelCompanyKeyName])){
					$sourceCompaniesID[]=$row[$sourceDataListFirstLevelCompanyKeyName];
				}
			}
			$sourceCompaniesID = array_unique($sourceCompaniesID);
		}
		$filteredDataList = array();
		if(count($sourceCompaniesID)){
			$sourceCompaniesID = array_values($sourceCompaniesID);
			$sourceCompaniesID = array_combine($sourceCompaniesID, $sourceCompaniesID);
			$authorisedCompanyIds = $this->getAuthorisedCompanyIds($sourceCompaniesID, $VisitorCountryId);

			if(!$sourceDataListFirstLevelCompanyKeyName){
				foreach($authorisedCompanyIds as $idCompany){
					$filteredDataList[$idCompany] = $sourceDatalist[$idCompany];
				}
			}else{
				foreach($sourceDatalist as $i=>$row){
					$idCompany = $row[$sourceDataListFirstLevelCompanyKeyName];
					if(isset($authorisedCompanyIds[$idCompany])){
						$filteredDataList[$i]=$row;
					}
				}
			}
		}
		return $filteredDataList;

	}

	public function getCachingReturnValue(){
		return '[OK]';
	}

}
?>