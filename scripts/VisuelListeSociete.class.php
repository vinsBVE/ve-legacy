<?php

/**
 * Visuel presentant:
 * 	- une photo (logo societe)
 * 	- le nom de la societe
 *  - le descriptif des premiers produits de la societe
 */

include_once(Application::getPathBeginning()."/scripts/AbstractVisuel.class.php");
require_once(Application::getPathBeginning().'/scripts/KWRef.fun.php');

class VisuelListeSociete extends AbstractVisuel {

	/**
	 * url of first element picture
	 * @var string
	 */
	protected $_firstPicture;
	/**
	 * title of element
	 * @var string
	 */
	protected $_title;
	/**
	 * link of title
	 * @var string
	 */
	protected $_link;
	/**
	 *
	 * @var string
	 */
	protected $_imagePuce;
	/**
	 * description of current element
	 * @var string
	 */
	protected $_description;
	/**
	 * list of product pictures attached to the item displayed
	 * @var array
	 */
	protected $_tabProductPicture;
	/**
	 * list of KWRef to be used on picture's alt attribute
	 * @var array
	 */
	protected $_tabKWRefPicture;
	/**
	 * class name
	 * @var string
	 */
	protected $_className = 'VisuelListeSociete';


	/**
	 * @theme : class constructor
	 *
	 * @param array $liste_args
	 */
	function VisuelListeSociete($liste_args){
		$this->_language = $liste_args["LG"];
		$this->ListeArgs = $liste_args;

		$this->ID = $liste_args["NOM"]."_".$liste_args["ID"];
		$this->IDnum = $liste_args["ID"];
		$this->_tabProductPicture = array();

		$this->AbstractVisuel($this->_className,$this->ID,$liste_args["LG"]);
	}

	function InitElementFromBDD(){
		require_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/'.$this->ListeArgs["NOM"].'.class.php');
		$objElementKwref = Application::createObject($this->ListeArgs["NOM"],$this->ListeArgs["ARGS"]);

		$this->ResValide = $objElementKwref->ResValide;

		$this->_firstPicture = $this->_getFirstPicture();
		$this->_title = $this->_getFirstTitle($objElementKwref->getKwRefSing(),$objElementKwref->getKwRefPl());
		$this->_description = $this->_getKWRefDescription($objElementKwref->getKwRefId());
		$this->_link = $this->_getLink($objElementKwref);

		$nbProd = 4;
		$productIdList = $objElementKwref->getProductIdList();
		if( count($productIdList) < $nbProd ){
		    $nbProd = count($productIdList);
		}

		require_once(Application::getPathBeginning().'/scripts/Element/ElementUnit/ElementProduct.class.php');
		for($i=0;$i<$nbProd;$i++){
			$elementProduct = Application::createObject('ElementProduct',array($productIdList[$i],$this->_language));
			$this->_tabProductPicture[] = $this->_getProductPictureUrl('pp', $productIdList[$i], $elementProduct->getKeywordSing(), $elementProduct->getKeyword());
			$this->_tabKWRefPicture[] = $elementProduct->getNameKWRef();
		}

		$this->_tabProductPicture = array_unique($this->_tabProductPicture);
		$this->_tabKWRefPicture = aarray_unique($this->_tabKWRefPicture);
		$this->_imagePuce = "https://".make_url_site($this->_language,"img")."/images_".Application::getSiteId()."/2ai/p-car.gif";

		$this->PrintVisuel();


	}

	/**
	 * @theme construction du code HTML correspondant au visuel
	 *
	 * @return string le code html correspondant
	 */
	function PrintVisuel() {
		$html = '
				<tr class="lineBorderBottom" onClick="goto_page_direct(¤tablien¤);return false;">';
		if( !empty($this->_firstPicture) ){
			$html .= '
					<td class="cellImagelogo">
						<img src="'.$this->_firstPicture.'" alt="'.$this->_title.'">
					</td>';
		}
		$html .= '
					<td class="cellTextDescription">
						<a href="¤lien¤">'.urldecode($this->_title).'</a>
						<br />'.$this->_description.'
					</td>';
		if( is_array($this->_tabProductPicture) ){
		    $i=0;
		    foreach($this->_tabProductPicture as $photo){
	        	$html .= '
	        		<td class="cellImage">
	        			<img src="'.$photo.'" alt="'.$this->_tabKWRefPicture[$i].'"/>
	        		</td>';
		        $i++;
		    }

			if( count($this->_tabProductPicture) < 4 ){
				for($j=0;$j<(4-count($this->_tabProductPicture));$j++){
		        	$html .= '
		        	<td class="cellImage">&nbsp</td>';
		       	}
		    }
		}
		$html .='
				</tr>';
		$this->innerHTML = $html;
		flush();
	}

	function ScriptsJS(){
		Application::getPage()->getCSM()->registerScriptFile('/restricted/js/fenetre.class.js');
		Application::getPage()->getCSM()->registerScriptFile('/scripts/societe.js');
	}

	protected function _getFirstPicture($size=''){
		return null;
	}

	protected function _getFirstTitle($kwrefSing,$kwrefPl){
		if( empty($kwrefSing) ){
			return $kwrefPl;
		}
		return $kwrefSing;
	}

	protected function _getKWRefDescription($kwRefId){
		return getSortedKWList($kwRefId, $this->_language);
	}

	protected function _getLink($objElementKwref){
		if( $objElementKwref->getUrl() ){
			$objElementKwref->BuildUrl();
		}
		return $objElementKwref->getUrl();
	}

	protected function _getProductFirstTitle($keywordSing, $keywordPlu){
    	if ($keywordSing && $keywordSing != '-' && $keywordSing != '') {
            return $keywordSing;
        }
        return $keywordPlu;
    }

    protected function _getProductPictureUrl($size, $productId, $keywordSing, $keywordPlu)
    {
        $title = traitement_url(strip_tags($this->_getProductFirstTitle($keywordSing, $keywordPlu)));
        return LibUrl::getFrontMainProductPictureUrl($productId, $size, $title);
    }

}
