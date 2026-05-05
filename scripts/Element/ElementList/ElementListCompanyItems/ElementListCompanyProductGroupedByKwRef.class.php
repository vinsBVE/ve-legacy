<?php
require_once Application::getPathBeginning() . '/scripts/Element/ElementList/ElementListCompanyItems/AbstractElementListCompanyProductGroupedBy.class.php';
require_once VE_COMMONS_CONFIG_PATH . 'enums/ContentNumberTypeEnum.class.php';
include_once Application::getPathBeginning() . '/const/SEO.const.php';

class ElementListCompanyProductGroupedByKwRef extends AbstractElementListCompanyProductGroupedBy {
	/**
	 * @var bool
	 */
	protected $_exception;

	public function __construct($companyId, $language, $exception = FALSE) {
		$this->_exception = $exception;
		parent::__construct($companyId, $language);
	}

	public function InitElementFromBDD() {
		parent::InitElementFromBDD();
		$data = array();
		if (is_array($this->idProdList) && count($this->idProdList) > 0) {
			$query = '
                            SELECT
                                p.ID                                               as _productId,
                                DLt_p.content                                      as _title,
                                DLt_s.content                                      as _singularKeyword,
                                KWF.ID                                             as _idKwRef,
                                REPLACE(KWF.' . $this->_language . 'Sing, "§", "") as _nomKwRef,
                                KWF.NivRef' . $this->_language . '                 as _nivRefXx
                            FROM Produit p
                            INNER JOIN Scenario Sno ON Sno.id = p.scenarioId
                            INNER JOIN ScenarioKwRef SKWF ON SKWF.scenarioId = Sno.id
                            INNER JOIN KWRef KWF ON KWF.ID = SKWF.kwRefId
                            INNER JOIN DefinitionLight DLt_s ON Sno.id = DLt_s.scenarioId AND DLt_s.language = "' . $this->_language . '" AND DLt_s.numberType = "' . ContentNumberTypeEnum::SINGULAR . '"
                            INNER JOIN DefinitionLight DLt_p ON Sno.id = DLt_p.scenarioId AND DLt_p.language = "' . $this->_language . '" AND DLt_p.numberType = "' . ContentNumberTypeEnum::PLURAL . '"
                            WHERE
                                    p.RefSociete = '.$this->_companyId . ' AND
                                    KWF.' . $this->_language . 'Sing IS NOT NULL AND
                                    KWF.' . $this->_language . 'Sing != "-" AND
                                    KWF.' . $this->_language . 'Sing != "" ';

			$res = mysql_load_balanced_cache_query($query);
			$valide = true && $res;
			$this->ResValide = $valide;

			while ($lig = mysql_fetch_assoc($res)) {
				if (self::isValidData($lig)) {
					//infos sur le kwref
					if (!isset($data[$lig['_idKwRef']])) {
						$data[$lig['_idKwRef']]['_idKwRef'] = $lig['_idKwRef'];
						$data[$lig['_idKwRef']]['_nomKwRef'] = $lig['_nomKwRef'];
						$data[$lig['_idKwRef']]['KWRefNull'] = ($lig['_nivRefXx']=='1' ? true : false);
					}
					//accumulation des produits
					if (!isset($data[$lig['_idKwRef']]['productList'])) {
                        $data[$lig['_idKwRef']]['productList'] = array();
                    }
					if (!isset($data[$lig['_idKwRef']]['productList'][$lig['_productId']])) {
                        $data[$lig['_idKwRef']]['productList'][$lig['_productId']] = array();
                    }
					$data[$lig['_idKwRef']]['productList'][$lig['_productId']]['_productId'] = $lig['_productId'];
					$data[$lig['_idKwRef']]['productList'][$lig['_productId']]['_title'] = $lig['_title'];
					$data[$lig['_idKwRef']]['productList'][$lig['_productId']]['_singularKeyword'] = $lig['_singularKeyword'];
				}
			}
		}
		$weightedId = array();
		//pondération des kwref
		foreach ($data as $id => $dt) {
			$weightedId[$id] = count($dt['productList']);
		}
		arsort($weightedId);
		//stockage des données de l'element dans son _dataList
		$this->_dataList = array();
		foreach ($weightedId as $id => $unusedWeigth) {
			$this->_dataList[$id] = $data[$id];
		}
		// no Exception thrown if there is no kwref in order to show the company
	}

	/**
	 * Gets an array of the first $requestedNumber keyword element as link with it's url
	 * having a condition the data element 'PositionGoogleG' > $threshold
	 * and sorts the array on data element 'NbResultatsGoogle' descending
	 * Returns an array with at most two keyword link elements (if any) or empty array if none element matched
	 * @param int $requestedNumber
	 * @param int $threshold
	 * @return array
	 */
	public function getBestGooglePosition ($requestedNumber = 2, $threshold = GOOGLE_POSITION_THRESHOLD) {
		$dataSort = array();
		$return = array();

		// import the elements of _dataList having 'PositionGoogleG' > $threshold
		// where the values of 'NbResultatsGoogle' be the keys and values of $key be the values
		foreach ($this->_dataList as $key => $values) {
			if ($values['PositionGoogleG']>$threshold) {
				$dataSort[$values['NbResultatsGoogle']] = $key;
			}
		}

		// sort $dataSort based on keys in reversed order
		krsort($dataSort);
		$dataSort = array_values($dataSort);

		// array that to be returned
		for ($i = 0, $imax = min($requestedNumber, count($dataSort)); $i < $imax; $i++) {
			$return[] = array('link'=>$this->_dataList[$dataSort[$i]]['_nomKwRef'],'url'=>$this->_dataList[$dataSort[$i]]['Url']);
		}

		return $return;
	}

	/**
	 * Returns an array of shuffled company keywords
	 * @param int $limit number of keyword limit to retun. if limit is not set, it will return all the keywords.
	 * @return array
	 */
	public function shuffleKeywords ($limit = 0) {
		$keywords = $this->_dataList;
		shuffle($keywords);

		$ii=0;
		$return = array();
		foreach ($keywords as $keywordInfo) {
			$return[] = array('keyword' => $keywordInfo['_nomKwRef'], '_kwrefId'=>$keywordInfo['_idKwRef']);
			$ii++;
			if ($limit!=0 && $ii >= $limit) {
                break;
            }
		}

		return $return;
	}
}
?>
