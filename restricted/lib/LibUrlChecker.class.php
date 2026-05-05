<?php
/**
 * @see Url::_check()
 */
class LibUrlChecker {

	/**
	 * @param ElementUnitXXX $elementUnit
	 * @param array $urlArgs
	 * @param array $errMsg [optional]
	 * @return bool
	 */
	public static function checkElementUnitExists($elementUnit, $urlArgs, &$errMsg = array()){
		$elementIsOk = false;
		switch(get_class($elementUnit)){
			case 'ElementProduct' :
				$elementIsOk = self::checkProductExists($elementUnit, $urlArgs, $errMsg);
				break;
			case 'ElementCatalog' :
				$elementIsOk = self::checkCatalogExists($elementUnit, $urlArgs, $errMsg);
				break;
			case 'ElementExhibitionParticipation' :
				$elementIsOk = self::checkExhibitionExists($elementUnit, $urlArgs, $errMsg);
				break;
		}
		return $elementIsOk;
	}

	/**
	 * @param ElementUnitXXX $elementUnit
	 * @param array $urlArgs
	 * @param array $errMsg [optional]
	 * @return bool
	 */
	public static function checkElementUnitIsOnline($elementUnit, $urlArgs, &$errMsg = array()){
		$elementIsOk = false;
		switch(get_class($elementUnit)){
			case 'ElementProduct' :
				$elementIsOk = self::checkProductIsOnline($elementUnit, $urlArgs, $errMsg);
				break;
			case 'ElementCatalog' :
				$elementIsOk = self::checkCatalogIsOnline($elementUnit, $urlArgs, $errMsg);
				break;
			case 'ElementExhibitionParticipation' :
				$elementIsOk = self::checkExhibitionIsOnline($elementUnit, $urlArgs, $errMsg);
				break;
		}
		return $elementIsOk;
	}

	/**
	 * @param ElementUnitXXX $elementUnit
	 * @param array $urlArgs
	 * @param array $errMsg [optional]
	 * @return bool
	 */
	public static function checkElementUnitName($elementUnit, $urlArgs, $key, &$errMsg = array()){
		$elementNameIsOk = false;
		switch(get_class($elementUnit)){
			case 'ElementProduct' :
				$elementNameIsOk = self::checkProductName($elementUnit, $urlArgs, $key, $errMsg);
				break;
			case 'ElementCatalog' :
				$elementNameIsOk = self::checkCatalogName($elementUnit, $urlArgs, $key, $errMsg);
				break;
			case 'ElementExhibitionParticipation' :
				$elementNameIsOk = self::checkExhibitionName($elementUnit, $urlArgs, $key, $errMsg);
				break;
		}
		return $elementNameIsOk;
	}

	/**
	 * @param ElementCompany $elementCompany
	 * @param array $urlArgs
	 * @param array $errMsg [optional]
	 * @return bool
	 */
	public static function checkCompanyExists($elementCompany, $urlArgs, &$errMsg = array()){
		$companyIsOk = true;
		if(isset($urlArgs['s']) && ($elementCompany instanceof ElementCompany) && ($urlArgs['s'] == $elementCompany->getCompanyId())){
			if(!$elementCompany->isElementExistsInDB()){
				$companyIsOk = false;
				$errMsg[] = 'LibUrlChecker::checkCompanyExists() => Company does not exists';
			}
		}
		else{
			$companyIsOk = false;
			$errMsg[] = 'LibUrlChecker::checkCompanyExists() => Wrong arguments';
		}
		return $companyIsOk;
	}

	/**
	 * @param ElementCompany $elementCompany
	 * @param array $urlArgs
	 * @param array $errMsg [optional]
	 * @return bool
	 */
	public static function checkCompanyIsOnline($elementCompany, $urlArgs, &$errMsg = array()){
		$companyIsOk = true;
		if(isset($urlArgs['s']) && ($elementCompany instanceof ElementCompany) && ($urlArgs['s'] == $elementCompany->getCompanyId())){
				//Check company statutCom
				require_once(Application::getPathBeginning().'/scripts/Permissions/Permissions.class.php');
				if(!Permissions::isOnLine($elementCompany->getStatutCom())){
					$companyIsOk = false;
					$errMsg[] = 'LibUrlChecker::checkCompanyIsOnline() => Company is offline';
				}
		}
		else{
			$companyIsOk = false;
			$errMsg[] = 'LibUrlChecker::checkCompanyIsOnline() => Wrong arguments';
		}
		return $companyIsOk;
	}

	/**
	 * @param ElementCompany $elementCompany
	 * @param array $urlArgs
	 * @param array $errMsg [optional]
	 * @return bool
	 */
	public static function checkCompanyName($elementCompany, $urlArgs, &$errMsg = array()){
		$companyNameIsOk = true;
		if(isset($urlArgs['NomSociete']) && ($elementCompany instanceof ElementCompany)){
			//Check company name
			if(traitement_url($urlArgs['NomSociete']) != traitement_url($elementCompany->getCompanyName())){
				$companyNameIsOk = false;
				$errMsg[] = 'LibUrlChecker::checkCompanyName() => Wrong company name';
			}
		}
		else{
			$companyNameIsOk = false;
			$errMsg[] = 'LibUrlChecker::checkCompanyName() => Wrong arguments';
		}
		return $companyNameIsOk;
	}

	/**
	 * @param ElementProduct $elementProduct
	 * @param array $urlArgs
	 * @param array $errMsg [optional]
	 * @return bool
	 */
	public static function checkProductExists($elementProduct, $urlArgs, &$errMsg = array()){
		$productIsOk = true;
		if(isset($urlArgs['IDProduit']) && ($elementProduct instanceof ElementProduct) && ($urlArgs['IDProduit'] == $elementProduct->getId())){
			if(!$elementProduct->isElementExistsInDB()){
				$productIsOk = false;
				$errMsg[] = 'LibUrlChecker::checkProductExists() => Product does not exists';
			}
		}
		else{
			$productIsOk = false;
			$errMsg[] = 'LibUrlChecker::checkProductExists() => Wrong arguments';
		}
		return $productIsOk;
	}

	/**
	 * @param ElementProduct $elementProduct
	 * @param array $urlArgs
	 * @param array $errMsg [optional]
	 * @return bool
	 */
	public static function checkProductIsOnline($elementProduct, $urlArgs, &$errMsg = array()){
		$productIsOk = true;
		if(isset($urlArgs['IDProduit']) && ($elementProduct instanceof ElementProduct) && ($urlArgs['IDProduit'] == $elementProduct->getId())){
			if(!$elementProduct->isOnline() || !$elementProduct->isParentElementAreOnline()){
				$productIsOk = false;
				$errMsg[] = 'LibUrlChecker::checkCompanyIsOnline() => Product is offline';
			}
		}
		else{
			$productIsOk = false;
			$errMsg[] = 'LibUrlChecker::checkProductIsOnline() => Wrong arguments';
		}
		return $productIsOk;
	}

	/**
	 * @param ElementProduct $elementProduct
	 * @param array $urlArgs
	 * @param array $errMsg [optional]
	 * @return bool
	 */
	public static function checkProductName($elementProduct, $urlArgs, $key, &$errMsg = array()){
		$productNameIsOk = true;
		if(isset($urlArgs['NomProduit']) && ($elementProduct instanceof ElementProduct)){
			//Check product name
			include_once (Application::getPathBeginning().'/scripts/SingularPluralAccess.class.php');
			$title = $elementProduct->getTitleByForm(SingularPluralAccess::getForm('URL', $key));
            if(
                traitement_url(traitement_motcle($urlArgs['NomProduit'], Application::getLanguage(),true, true, false, true, array('-', '')))
                !=
                traitement_url(traitement_motcle($title, Application::getLanguage(),true, true, false, true, array('-', '')))){
				$productNameIsOk = false;
				$errMsg[] = 'LibUrlChecker::checkProductName() => Wrong product name';
			}
		}
		else{
			$productNameIsOk = false;
			$errMsg[] = 'LibUrlChecker::checkProductName() => Wrong arguments';
		}
		return $productNameIsOk;
	}

	/**
	 * @param ElementCatalog $elementCatalog
	 * @param array $urlArgs
	 * @param array $errMsg [optional]
	 * @return bool
	 */
	public static function checkCatalogExists($elementCatalog, $urlArgs, &$errMsg = array()){
		$catalogIsOk = true;
		if(isset($urlArgs['IDProduit']) && ($elementCatalog instanceof ElementCatalog) && ($urlArgs['IDProduit'] == $elementCatalog->getId())){
			if(!$elementCatalog->isElementExistsInDB()){
				$catalogIsOk = false;
				$errMsg[] = 'LibUrlChecker::checkCatalogExists() => Catalog does not exists';
			}
		}
		else{
			$catalogIsOk = false;
			$errMsg[] = 'LibUrlChecker::checkCatalogExists() => Wrong arguments';
		}
		return $catalogIsOk;
	}

	/**
	 * @param ElementCatalog $elementCatalog
	 * @param array $urlArgs
	 * @param array $errMsg [optional]
	 * @return bool
	 */
	public static function checkCatalogIsOnline($elementCatalog, $urlArgs, &$errMsg = array()){
		$catalogIsOk = true;
		if(isset($urlArgs['IDProduit']) && ($elementCatalog instanceof ElementCatalog) && ($urlArgs['IDProduit'] == $elementCatalog->getId())){
			if(!$elementCatalog->isOnline()){
				$catalogIsOk = false;
				$errMsg[] = 'LibUrlChecker::checkCatalogIsOnline() => Catalog is offline';
			}
		}
		else{
			$catalogIsOk = false;
			$errMsg[] = 'LibUrlChecker::checkCatalogIsOnline() => Wrong arguments';
		}
		return $catalogIsOk;
	}

	/**
	 * @param ElementCatalog $elementCatalog
	 * @param array $urlArgs
	 * @param array $errMsg [optional]
	 * @return bool
	 */
	public static function checkCatalogName($elementCatalog, $urlArgs, $key, &$errMsg = array()){
		$catalogNameIsOk = true;
		if(isset($urlArgs['TitrePDF']) && ($elementCatalog instanceof ElementCatalog)){
			//Check catalog title
			include_once (Application::getPathBeginning().'/scripts/SingularPluralAccess.class.php');
			$title = $elementCatalog->getTitleByForm(SingularPluralAccess::getForm('URL', $key));
			if(traitement_url($urlArgs['TitrePDF']) != traitement_url($title)){
				$catalogNameIsOk = false;
				$errMsg[] = 'LibUrlChecker::checkCatalogName() => Wrong catalog title';
			}
		}
		else{
			$catalogNameIsOk = false;
			$errMsg[] = 'LibUrlChecker::checkCatalogName() => Wrong arguments';
		}
		return $catalogNameIsOk;
	}

	/**
	 * @param ElementExhibition $elementExhibition
	 * @param array $urlArgs
	 * @param array $errMsg [optional]
	 * @return bool
	 */
	public static function checkExhibitionExists($elementExhibition, $urlArgs, &$errMsg = array()){
		$exhibitionIsOk = true;
		if(isset($urlArgs['IDProduit']) && ($elementExhibition instanceof ElementExhibitionParticipation) && ($urlArgs['IDProduit'] == $elementExhibition->getId())){
			if(!$elementExhibition->isElementExistsInDB()){
				$exhibitionIsOk = false;
				$errMsg[] = 'LibUrlChecker::checkExhibitionExists() => Exhibition does not exists';
			}
		}
		else{
			$exhibitionIsOk = false;
			$errMsg[] = 'LibUrlChecker::checkExhibitionExists() => Wrong arguments';
		}
		return $exhibitionIsOk;
	}

	/**
	 * @param ElementExhibition $elementExhibition
	 * @param array $urlArgs
	 * @param array $errMsg [optional]
	 * @return bool
	 */
	public static function checkExhibitionIsOnline($elementExhibition, $urlArgs, &$errMsg = array()){
		$exhibitionIsOk = true;
		if(isset($urlArgs['IDProduit']) && ($elementExhibition instanceof ElementExhibitionParticipation) && ($urlArgs['IDProduit'] == $elementExhibition->getId())){
			if(!$elementExhibition->isOnline()){
				$exhibitionIsOk = false;
				$errMsg[] = 'LibUrlChecker::checkExhibitionIsOnline() => Exhibition is offline';
			}
		}
		else{
			$exhibitionIsOk = false;
			$errMsg[] = 'LibUrlChecker::checkExhibitionIsOnline() => Wrong arguments';
		}
		return $exhibitionIsOk;
	}

	/**
	 * @param ElementExhibition $elementExhibition
	 * @param array $urlArgs
	 * @param array $errMsg [optional]
	 * @return bool
	 */
	public static function checkExhibitionName($elementExhibition, $urlArgs, $key, &$errMsg = array()){
		$exhibitionNameIsOk = true;
		if(isset($urlArgs['NomSalon']) && ($elementExhibition instanceof ElementExhibitionParticipation)){
			//Check exhibition name
			include_once (Application::getPathBeginning().'/scripts/SingularPluralAccess.class.php');
			$title = $elementExhibition->getTitleByForm(SingularPluralAccess::getForm('URL', $key));
			if(traitement_url($urlArgs['NomSalon']) != traitement_url($title)){
				$exhibitionNameIsOk = false;
				$errMsg[] = 'LibUrlChecker::checkExhibitionName() => Wrong exhibition title';
			}
		}
		else{
			$exhibitionNameIsOk = false;
			$errMsg[] = 'LibUrlChecker::checkExhibitionName() => Wrong arguments';
		}
		return $exhibitionNameIsOk;
	}

	/**
	 * @param ElementAds $elementAds
	 * @param array $urlArgs
	 * @param array $errMsg [optional]
	 * @return bool
	 */
	public static function checkAdsExists($elementAds, $urlArgs, &$errMsg = array()){
		$adsIsOk = true;
		if(isset($urlArgs['id']) && ($elementAds instanceof ElementAds) && ($urlArgs['id'] == $elementAds->getId())){
			if(!$elementAds->isElementExistsInDB()){
				$adsIsOk = false;
				$errMsg[] = 'LibUrlChecker::checkAdsExists() => Ads does not exists';
			}
		}
		else{
			$adsIsOk = false;
			$errMsg[] = 'LibUrlChecker::checkAdsExists() => Wrong arguments';
		}
		return $adsIsOk;
	}

	/**
	 * @param ElementAds $elementAds
	 * @param array $urlArgs
	 * @param array $errMsg [optional]
	 * @return bool
	 */
	public static function checkAdsIsOnline($elementAds, $urlArgs, &$errMsg = array()){
		$adsIsOk = true;
		if(isset($urlArgs['id']) && ($elementAds instanceof ElementAds) && ($urlArgs['id'] == $elementAds->getId())){
			if(!$elementAds->isOnline()){
				$adsIsOk = false;
				$errMsg[] = 'LibUrlChecker::checkAdsIsOnline() => Ads is offline';
			}
		}
		else{
			$adsIsOk = false;
			$errMsg[] = 'LibUrlChecker::checkAdsIsOnline() => Wrong arguments';
		}
		return $adsIsOk;
	}

	/**
	 * @param ElementAds $elementAds
	 * @param array $urlArgs
	 * @param array $errMsg [optional]
	 * @return bool
	 */
	public static function checkAdsName($elementAds, $urlArgs, &$errMsg = array()){
		$adsNameIsOk = true;
		if(isset($urlArgs['NomAnnonce']) && ($elementAds instanceof ElementAds)){
			//Check catalog title
			if(traitement_url($urlArgs['NomAnnonce']) != traitement_url($elementAds->getTitle())){
				$adsNameIsOk = false;
				$errMsg[] = 'LibUrlChecker::checkAdsName() => Wrong ads title';
			}
		}
		else{
			$adsNameIsOk = false;
			$errMsg[] = 'LibUrlChecker::checkAdsName() => Wrong arguments';
		}
		return $adsNameIsOk;
	}

	/**
	 * @param ElementCategoryXXX $elementCategory
	 * @param array $urlArgs
	 * @param array $errMsg [optional]
	 * @return bool
	 */
	public static function checkCategoryExists($elementCategory, $urlArgs, &$errMsg = array()){
		$categoryIsOk = true;
		if((isset($urlArgs['catId']) || isset($urlArgs['CatID'])) && is_subclass_of($elementCategory, 'AbstractElementCategory')){
			if(!$elementCategory->isElementExistsInDB()){
				$categoryIsOk = false;
				$errMsg[] = 'LibUrlChecker::checkCategoryExists() => Category does not exists';
			}
		}
		else{
			$categoryIsOk = false;
			$errMsg[] = 'LibUrlChecker::checkCategoryExists() => Wrong arguments';
		}
		return $categoryIsOk;
	}

	/**
	 * @param ElementCategoryXXX $elementCategory
	 * @param array $urlArgs
	 * @param array $errMsg [optional]
	 * @return bool
	 */
	public static function checkCategoryIsOnline($elementCategory, $urlArgs, &$errMsg = array()){
		$categoryIsOk = true;
		if((isset($urlArgs['catId']) || isset($urlArgs['CatID'])) && is_subclass_of($elementCategory, 'AbstractElementCategory')){
			if(!$elementCategory->isOnline()){
				$categoryIsOk = false;
				$errMsg[] = 'LibUrlChecker::checkCategoryIsOnline() => Category is offline';
			}
		}
		else{
			$categoryIsOk = false;
			$errMsg[] = 'LibUrlChecker::checkCategoryIsOnline() => Wrong arguments';
		}
		return $categoryIsOk;
	}


	/**
	 * @param ElementCategoryXXX $elementCategory
	 * @param array $urlArgs
	 * @param array $errMsg [optional]
	 * @return bool
	 */
	public static function checkCategoryName($elementCategory, $urlArgs, &$errMsg = array()){
		$categoryNameIsOk = true;
		if(isset($urlArgs['Title']) && is_subclass_of($elementCategory, 'AbstractElementCategory')){
			//Check category name
			if(traitement_url($urlArgs['Title']) != traitement_url($elementCategory->getTitle())){
				$categoryNameIsOk = false;
				$errMsg[] = 'LibUrlChecker::checkCategoryName() => Wrong category name';
			}
		}
		else{
			$categoryNameIsOk = false;
			$errMsg[] = 'LibUrlChecker::checkCategoryName() => Wrong arguments';
		}
		return $categoryNameIsOk;
	}

	/**
	 * @param ElementSubCategoryXXX $elementSubCategory
	 * @param array $urlArgs
	 * @param array $errMsg [optional]
	 * @return bool
	 */
	public static function checkSubCategoryExists($elementSubCategory, $urlArgs, &$errMsg = array()){
		$subCategoryIsOk = true;
		if((isset($urlArgs['subcatId']) || isset($urlArgs['Cat']) || isset($urlArgs['FiltreSousCat'])) && is_subclass_of($elementSubCategory, 'AbstractElementSubCategory')){
			if(!$elementSubCategory->isElementExistsInDB()){
				$subCategoryIsOk = false;
				$errMsg[] = 'LibUrlChecker::checkSubCategoryExists() => Sub-category does not exists';
			}
		}
		else{
			$subCategoryIsOk = false;
			$errMsg[] = 'LibUrlChecker::checkSubCategoryExists() => Wrong arguments';
		}
		return $subCategoryIsOk;
	}

	/**
	 * @param ElementSubCategoryXXX $elementSubCategory
	 * @param array $urlArgs
	 * @param array $errMsg [optional]
	 * @return bool
	 */
	public static function checkSubCategoryIsOnline($elementSubCategory, $urlArgs, &$errMsg = array()){
		$subCategoryIsOk = true;
		if((isset($urlArgs['subcatId']) || isset($urlArgs['Cat']) || isset($urlArgs['FiltreSousCat'])) && is_subclass_of($elementSubCategory, 'AbstractElementSubCategory')){
			if(!$elementSubCategory->isOnline()){
				$subCategoryIsOk = false;
				$errMsg[] = 'LibUrlChecker::checkSubCategoryIsOnline() => Sub-category is offline';
			}
		}
		else{
			$subCategoryIsOk = false;
			$errMsg[] = 'LibUrlChecker::checkSubCategoryIsOnline() => Wrong arguments';
		}
		return $subCategoryIsOk;
	}

	/**
	 * @param ElementSubCategoryXXX $elementSubCategory
	 * @param array $urlArgs
	 * @param array $errMsg [optional]
	 * @return bool
	 */
	public static function checkSubCategoryName($elementSubCategory, $urlArgs, &$errMsg = array()){
		$subCategoryNameIsOk = true;
		if(isset($urlArgs['Title']) && is_subclass_of($elementSubCategory, 'AbstractElementSubCategory')){
			//Check sub-category name
			if(traitement_url($urlArgs['Title']) != traitement_url($elementSubCategory->getTitle())){
				$subCategoryNameIsOk = false;
				$errMsg[] = 'LibUrlChecker::checkSubCategoryName() => Wrong sub-category name';
			}
		}
		else{
			$subCategoryNameIsOk = false;
			$errMsg[] = 'LibUrlChecker::checkSubCategoryName() => Wrong arguments';
		}
		return $subCategoryNameIsOk;
	}

	/**
	 * @param ElementKwRef $elementKwRef
	 * @param array $urlArgs
	 * @param array $errMsg [optional]
	 * @return bool
	 */
	public static function checkKwRef($elementKwRef, $urlArgs, &$errMsg = array()){
		$kwRefIsOk = true;
		if(isset($urlArgs['MotCleKWRefID']) && ($elementKwRef instanceof ElementKwRef) && ($urlArgs['MotCleKWRefID'] == $elementKwRef->getKwRefId())){
			if(!$elementKwRef->isElementExistsInDB()){
				$kwRefIsOk = false;
				$errMsg[] = 'LibUrlChecker::checkKwRef() => KwRef ('.$urlArgs['MotCleKWRefID'].') does not exists';
			}
		}
		else{
			$kwRefIsOk = false;
			$errMsg[] = 'LibUrlChecker::checkKwRef() => Wrong arguments';
		}
		return $kwRefIsOk;
	}

	/**
	 * @param ElementKwRef $elementKwRef
	 * @param array $urlArgs
	 * @param array $errMsg [optional]
	 * @return bool
	 */
	public static function checkKwRefName($elementKwRef, $urlArgs, &$errMsg = array()){
		$kwRefNameIsOk = true;
		if(isset($urlArgs['MotCle']) && ($elementKwRef instanceof ElementKwRef)){
			//Check kwRef name
			$kwRefSing = traitement_motcle(str_replace('-', ' ', $elementKwRef->getKwRefSing()), Application::getLanguage());
			$urlArgument = traitement_motcle(str_replace('-', ' ', $urlArgs['MotCle']), Application::getLanguage());
			if(traitement_url($urlArgument) != traitement_url($kwRefSing)){
				$kwRefNameIsOk = false;
				$errMsg[] = 'LibUrlChecker::checkKwRefName() => Wrong kwRef name (arg='.$urlArgument.', kwref='.($kwRefSing).')';
			}
		}
		else{
			$kwRefNameIsOk = false;
			$errMsg[] = 'LibUrlChecker::checkKwRefName() => Wrong arguments';
		}
		return $kwRefNameIsOk;
	}

	/**
	 *
	 * @param ElementListResultSetXXX $elementListResultSet
	 * @param array $urlArgs
	 * @param array $errMsg [optional]
	 * @return bool
	 */
	public static function checkElementListResultSetExists($elementListResultSet, $urlArgs, &$errMsg = array()){
		$resultSetExists = true;
		if((isset($urlArgs['FiltreSousCat']) || isset($urlArgs['MotCle']) || isset($urlArgs['keyWord'])) && is_subclass_of($elementListResultSet, 'AbstractElementList')) {
			if(!count($elementListResultSet->getDataList())){
				$resultSetExists = false;
				$errMsg[] = 'LibUrlChecker::checkElementListResultSetExists => No List Result Set Exists';
			}
		}
		else{
			$resultSetExists = false;
			$errMsg[] = 'LibUrlChecker::checkElementListResultSetExists => Wrong arguments';
		}
		return $resultSetExists;
	}

	/**
	 * @todo use this method to factorize all "public" Element checkers
	 *
	 * @param object $element
	 * @param string $elementClassName
	 * @param array $urlArgs
	 * @param array $checkedArgsNames
	 * @param string $callingMethodName
	 * @param string $elementTypeName
	 * @param array $errMsg [optional]
	 * @return bool
	 */
	private static function _checkElement($element, $elementClassName, $urlArgs, $checkedArgsNames, $callingMethodName, $elementTypeName, &$errMsg = array()){
		$elementIsOk = TRUE;
        $textCleaningHelper = Application::getIocComponent('TextCleaningHelper');

		$elementTypeName = $textCleaningHelper->ucFirst(mb_strtolower($elementTypeName, PROJECT_CHARSET));
		//Check arguments
		$urlArgsIsOk = TRUE;
		foreach($checkedArgsNames as $argName){
			if(isset($urlArgs[$argName])){
				$urlArgsIsOk = FALSE;
				break;
			}
		}
		//Chech Element
		if($urlArgsIsOk && ($element instanceof $elementClassName)){
			if($element->isElementExistsInDB()){
				if(!$element->isOnline()){
					$elementIsOk = FALSE;
					$errMsg[] = 'LibUrlChecker::'.$callingMethodName.'() => '.$elementTypeName.' is offline';
				}
			}
			else{
				$elementIsOk = FALSE;
				$errMsg[] = 'LibUrlChecker::'.$callingMethodName.'() => '.$elementTypeName.' does not exists';
			}
		}
		else{
			$elementIsOk = FALSE;
			$errMsg[] = 'LibUrlChecker::'.$callingMethodName.'() => Wrong arguments';
		}
		return $elementIsOk;
	}
}
?>