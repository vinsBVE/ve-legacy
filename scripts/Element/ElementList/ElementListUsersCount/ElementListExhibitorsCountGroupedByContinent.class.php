<?php
require_once(Application::getPathBeginning().'/scripts/Element/ElementList/ElementListUsersCount/AbstractElementListUsersCount.class.php');

class ElementListExhibitorsCountGroupedByContinent extends AbstractElementListUsersCount{

	protected $siteId = '';
	protected $geoAreaByCompany = array();

	public function __construct($siteId, $language){
		$this->ID = "ElementListExhibitorsCountGroupedByContinent";
		$this->siteId = $siteId;
		$this->_language = $language;
		parent::__construct();
	}

	public function InitElementFromBDD(){
		$sqlCon = '
			SELECT
				ID,
				C_'.$this->_language.'
			FROM
				common.Country
			WHERE
				Level IN (2,3) AND ID <> 70 OR ID = 399';

		$resCon = mysql_load_balanced_query($sqlCon);
		while($row = mysql_fetch_assoc($resCon)){
			$continents[$row['ID']] = $row['C_'.$this->_language];
			$this->_dataList[$row['C_'.$this->_language]] = 0;
		}

		$sqlZone = '
			SELECT
				ID,
				CASE RefLevelSup
					WHEN 0
						THEN 8318
					WHEN 70
						THEN 391
					ELSE
						RefLevelSup
				END
				AS RefLevelSup
			FROM
				common.Country
			WHERE
				Level > 0';

		$resZone = mysql_load_balanced_query($sqlZone);
		while($row = mysql_fetch_assoc($resZone)){
			$zoneareas[$row['ID']] = $row['RefLevelSup'];
		}

		$query = '
			SELECT
				IF(Country.RefLevelSup = 0, 8318, Country.RefLevelSup) AS GeoAreas,
				COUNT(1) AS NB
			FROM
				Societe
				INNER JOIN common.Country ON Country.ID = Societe.RefPaysMM
			WHERE
				Societe.RefPaysMM IS NOT NULL
				AND Societe.RefPaysMM <> 0
				AND Country.RefLevelSup IS NOT NULL
                AND Societe.statutCom > 0
			GROUP BY
				Societe.RefPaysMM
		';

		$result = mysql_load_balanced_query($query);

		while($row = mysql_fetch_assoc($result)){
			if($row['GeoAreas'] == 8318){
				foreach($continents as $c_id => $c_name){
					$this->_dataList[$c_name] += $row['NB'];
				}
			}
			else if(in_array($row['GeoAreas'], array_keys($continents))){
				$this->_dataList[$continents[$row['GeoAreas']]] += $row['NB'];
			}
			else{
				$this->_dataList[$continents[$zoneareas[$row['GeoAreas']]]] += $row['NB'];
			}
		}
		arsort($this->_dataList);
	}

}
?>