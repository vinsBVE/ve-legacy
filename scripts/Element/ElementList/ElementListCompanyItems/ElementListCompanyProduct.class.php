<?php
require_once(Application::getPathBeginning().'/scripts/Element/ElementList/ElementListCompanyItems/AbstractElementListCompanyItems.class.php');

/**
 * @deprecated since version Refonte recherche VENG, mais encore utilisé !!!!! FF
 */
class ElementListCompanyProduct extends AbstractElementListCompanyItems {

	/**
	 * @var array
	 */
	protected $_limitedProductIdList = array();

	public function InitElementFromBDD()
    {
        $tmpTableSingular = 'defLgt' . $this->_language . ContentNumberTypeEnum::SINGULAR;
        $tmpTablePlural   = 'defLgt' . $this->_language . ContentNumberTypeEnum::PLURAL;

		$query = '
			SELECT
                P.ID                      as _id,
                ' . $tmpTableSingular . '.content as _singularKeyword,
                ' . $tmpTablePlural   . '.content as _title
			FROM
				Produit P
            INNER JOIN DefinitionLight AS ' . $tmpTableSingular .'
                ON ' . $tmpTableSingular . '.scenarioId = P.scenarioId AND ' . $tmpTableSingular . '.language = "' . $this->_language . '" AND ' . $tmpTableSingular . '.numberType = "' . ContentNumberTypeEnum::SINGULAR . '"
            INNER JOIN DefinitionLight AS ' . $tmpTablePlural . '
                ON ' . $tmpTablePlural . '.scenarioId = P.scenarioId AND ' . $tmpTablePlural . '.language = "' . $this->_language . '" AND ' . $tmpTablePlural . '.numberType = "' . ContentNumberTypeEnum::PLURAL . '"
            WHERE P.RefSociete = '.$this->_companyId.'
				AND P.VisibleEnLigne != "0"
			ORDER BY P.Ordre;';

		$res = mysql_load_balanced_cache_query($query);
		$valide = true && $res;
		$this->ResValide = $valide;

		while($lig=mysql_fetch_assoc($res)){
			if(self::isValidData($lig)){
				$this->_dataList[$lig['_id']] = $lig;
			}
		}
	}

	/**
	 * @param array $lig
	 * @return bool
	 */
	private static function isValidData($lig){
		return 		(!empty($lig['_singularKeyword']) 	&& ($lig['_singularKeyword'] != '-'))
				|| 	(!empty($lig['_title']) 			&& ($lig['_title'] != '-'));
	}
}
?>