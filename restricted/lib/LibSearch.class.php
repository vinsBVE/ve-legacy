<?php
include_once(Application::getPathBeginning().'/restricted/lib/LibArray.class.php');

class LibSearch {

	/**
	 * @param array $resultsByWord
	 * @return array
	 */
	public static function mergeAllResults($resultsByWord){
		$mergedResults = array();
		if(LibArray::isNotEmpty($resultsByWord)){
			foreach($resultsByWord as $results){
				$mergedResults += $results;
			}
		}
		return $mergedResults;
	}

	/**
	 * @param array $resultsByWord
	 * @return array
	 */
	public static function mergeAllProductResults($resultsByWord){
		$mergedResults = array();
		if(LibArray::isNotEmpty($resultsByWord)){
			foreach($resultsByWord as $word => $results){
				foreach($results as $idProduct => $data){

					if(!isset($mergedResults[$idProduct])){
						$mergedResults[$idProduct] = array(
							'searchDatas' => array(),
							'searchType' => $data['searchType']
						);
					}
					if(!isset($mergedResults[$idProduct]['searchDatas'][$word])){
						$mergedResults[$idProduct]['searchDatas'][$word]=array_combine($data['searchDatas'],$data['searchDatas']);
					}
				}
			}
		}
		return $mergedResults;
	}

	/**
	 * @param array $resultsByWord
	 * @return array
	 */
	public static function intersectResultsByWord($resultsByWord){
		$intersectedResultsByWord = array();
		if(LibArray::isNotEmpty($resultsByWord)){
			foreach($resultsByWord as $word => $results){
				if(!isset($intersectedResults)){
					$intersectedResults = $results;
				}
				$intersectedResults = array_intersect_key($intersectedResults, $results);
			}
			if(LibArray::isNotEmpty($intersectedResults)){
				foreach($resultsByWord as $word => $results){
					foreach($results as $id => $data){
						if(isset($intersectedResults[$id])){
							if(!isset($intersectedResultsByWord[$word])){
								$intersectedResultsByWord[$word] = array();
							}
							$intersectedResultsByWord[$word][$id] = $data;
						}
					}
				}
			}
		}
		return $intersectedResultsByWord;
	}

	/**
	 * @param string $searchedSentence
	 * @param bool $useFullSentence [optional]
	 * @param bool $useCombineWords [optional]
	 * @return array
	 */
	public static function splitSearchedSentence($searchedSentence, $useFullSentence = true, $useCombineWords = true){
		$searchedWords = array();
		if (mb_strlen($searchedSentence, PROJECT_CHARSET)){
			include_once(Application::getPathBeginning().'/restricted/lib/LibString.class.php');
			$searchedWords = LibString::splitString($searchedSentence);
			$tempList = array();
			foreach($searchedWords as $word){
				if(mb_strlen($word, PROJECT_CHARSET) > 0){
					$tempList[] = $word;
				}
			}
			$searchedWords = $tempList;
			unset($tempList);
			if($useCombineWords){
				$searchedWords = array_merge(self::combineWords($searchedWords), $searchedWords);
			}
			if($useFullSentence){
				$searchedWords = array_merge(array($searchedSentence), $searchedWords);
			}
			$searchedWords = array_unique($searchedWords);
		}
		return $searchedWords;
	}

	/**
	 * @param array $words
	 * @return array
	 */
	public static function combineWords($words){
		$combinedWords = array();
		include_once(Application::getPathBeginning().'/restricted/lib/LibArray.class.php');
		if(LibArray::isNotEmpty($words)){
			foreach($words as $i => $word){
				if(isset($words[$i+1])){
					$combinedWords[] = $words[$i].' '.$words[$i+1];
				}
			}
		}
		return $combinedWords;
	}

	/**
	 * @param string $string
	 * @param string $language
	 * @return string
	 */
	public static function cleanString($string, $language){
		if(is_string($string)){
			include_once(Application::getPathBeginning().'/scripts/traitement_motcle.inc.php');
			$string = traitement_motcle($string, $language, true, true, false);
		}
		return $string;
	}

	/**
	 * @param array $resultsList
	 * @param array $filters
	 * @return array
	 */
	public static function filterResultsListUsingGivenFilters($resultsList, $filters){
		$filteredResultsList = array();
		if(LibArray::isNotEmpty($filters)){
			if(LibArray::isNotEmpty($resultsList)){
				foreach($resultsList as $adsId => $adsData){
					$keepThisAds = true;
					foreach($filters as $filterName => $filterData){
						if(is_array($filterData)){
							//case : min <= data <= max
							if(isset($filterData['min']) && isset($filterData['max'])){
								if(($adsData[$filterName] < $filterData['min']) || ($adsData[$filterName] > $filterData['max'])){
									$keepThisAds = false;
								}
							}
							//case : data in filterArray(value1, value2, ...)
							elseif(!in_array($adsData[$filterName], $filterData)){
								$keepThisAds = false;
							}
						}
						//case : data == filterValue
						elseif(($adsData[$filterName] != $filterData)){
							$keepThisAds = false;
						}
					}
					if($keepThisAds){
						$filteredResultsList[$adsId] = $adsData;
					}
				}
			}
		}
		else{
			$filteredResultsList = $resultsList;
		}
		return $filteredResultsList;
	}

	/**
	 * @param string $searchedSentence
	 * @return string
	 */
	public static function processSearchedSentence($searchedSentence){
		if(!empty($searchedSentence)){
			$searchedSentence = str_replace('-', ' ', $searchedSentence);
		}
		return $searchedSentence;
	}


	/**
	 * @param array $productData
	 * @return int
	 */

	public static function getProductSearchSourcesCoefficient($searchDatas = false, $productSearchSourcesCoefficients=false, $coeff=false){
		$sourcesCoefficient = 0;
		//Applying the coeffs
		if(LibArray::isNotEmpty($searchDatas)){
			foreach($searchDatas as $word=>$sources){
				foreach($sources as $sourceTypeKey=>$sourceTypeValue){
					if(isset($productSearchSourcesCoefficients[$sourceTypeKey])){

						$sourcesCoefficient+= ($productSearchSourcesCoefficients[$sourceTypeKey]*$coeff);
					}
				}
			}
		}
		return $sourcesCoefficient;
	}




	/**
	 * @param array $productData
	 * @return int
	 */
	public static function getProductSearchBonusCoefficient($productData = false, $productSearchBonusCoefficients=false, $coeff=false){
		$bonusCoefficient = 0;
		//Applying the coeffs
		if(LibArray::isNotEmpty($productData)){
			foreach($productData as $word=>$bonus){
				foreach($bonus as $sourceTypeKey=>$sourceTypeValue){
					if(isset($productSearchBonusCoefficients[$sourceTypeKey])){
						$bonusCoefficient+= ($productSearchBonusCoefficients[$sourceTypeKey]*$coeff);
					}
				}
			}
		}
		return $bonusCoefficient;
	}

	/**
	 * Return the catalog list filtered on IDRegroup and language
	 * => the given language prevails on english
	 * @param array $pdfList
	 * @return array
	 */
	public static function filterPdfOnIDRegroup($pdfList, $language){
		$pdfFilteredOnIDRegroup = array();
		if(is_array($pdfList) && count($pdfList) > 0){
			$pdfByIDRegroup = array();
			foreach($pdfList as $idPdf => $data){
				$idRegroup = $data['companyID'].'_'.$data['catalogIDRegroup'];
				if(!isset($pdfByIDRegroup[$idRegroup])){
					$pdfByIDRegroup[$idRegroup] = array();
				}
				$pdfByIDRegroup[$idRegroup][$data['catalogLanguage']] = $data;
			}
			if(is_array($pdfByIDRegroup) && count($pdfByIDRegroup) > 0){
				foreach($pdfByIDRegroup as $idRegroup => $pdfByLanguage){
					if(isset($pdfByLanguage[$language])){
						$idPdf = $pdfByLanguage[$language]['catalogID'];
						$data = $pdfByLanguage[$language];
					}
					elseif(isset($pdfByLanguage['En'])){
						$idPdf = $pdfByLanguage['En']['catalogID'];
						$data = $pdfByLanguage['En'];
					}
					$pdfFilteredOnIDRegroup[$idPdf] = $data;
				}
			}
		}
		return $pdfFilteredOnIDRegroup;
	}
}
?>