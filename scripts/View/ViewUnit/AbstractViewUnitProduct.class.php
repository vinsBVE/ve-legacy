<?php
require_once(Application::getPathBeginning().'/scripts/View/ViewUnit/AbstractViewUnit.class.php');

abstract class AbstractViewUnitProduct extends AbstractViewUnit {

	protected $_productIsNew;
	protected $_productIdVideo;
	protected $_productImgUrl;
	protected $_altImageProduct;
	protected $_productStandLink;
	protected $_productDescription;
	protected $_productModel;
	protected $_companyName;
	protected $_productLength;
	protected $_debugInfo = false;
	protected $_productId;
	protected $_productNameKWRef;
	protected $_productFullDescription;
	protected $_productDescriptionEn;
	protected $_productImgLargeUrl;
	protected $_descriptionTranslation;
	protected $_productImgMediumUrl;

	// #ISS6461 : Couper à 180 les IDP textes dans les tableaux de résultat
	protected function cutIDPText($IDP/*text to cut*/, $linkMore = false /* Link to full text page*/,$txtLengthMax = 400, $displayMoreLink = true, $cut_before_max_length = false) {
		return parent::cutIDPText($IDP, $linkMore, $txtLengthMax, $displayMoreLink, $cut_before_max_length);
	}

	protected function getToolTipTitle($productDescription = "") {
	    $html = '';

	    // Pour éviter le duplicate content, on évite de donner plus de 25% de l'IDP Text à Google
	    $txtLengthMaxDesc = min(ceil(mb_strlen($productDescription, PROJECT_CHARSET) / 4.), 400);

		$productDescription = str_replace(array("<br>","&"),array("<br/>","&amp;"), $productDescription);

		$productDescription = $this->cutIDPText($productDescription, false, $txtLengthMaxDesc);

		$html = '<div class = \'product-zone-preview\'><div class = \'product-zone-description\'><div class = \'product-zone-fulldescription\'>';
		if ((mb_strlen($this->_descriptionTranslation, PROJECT_CHARSET) > 0) && ($this->_productFullDescription != $this->_descriptionTranslation) ) {
			$html .= '<div class=\'toggleTrad small-button\' id=\'toggleTradID_'.$this->_productId.'\'><div class=\'labelToggle fond\'>&nbsp;</div></div>';
		}
		$html .= '<div class=\'description\'><p class=\'descriptionText\'>'.$productDescription.'</p></div></div></div></div>';
		return $html;
	}


}
?>
