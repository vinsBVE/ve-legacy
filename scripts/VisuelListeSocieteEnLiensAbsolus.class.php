<?php

/**
 * Visuel presentant:
 *     - une photo (logo societe)
 *     - le nom de la societe
 *  - le descriptif des premiers produits de la societe
 */

require_once(Application::getPathBeginning()."/scripts/VisuelListeSociete.class.php");

class VisuelListeSocieteEnLiensAbsolus extends VisuelListeSociete {

	/**
	 * list of product keyword, to be used as alt attribute
	 * @var array
	 */
    protected $_tabKWPicture = array();
   	/**
   	 * class name
   	 * @var string
   	 */
	protected $_className = 'VisuelListeSocieteEnLiensAbsolus';


    /**
     * @theme : constructeur de la classe
     *
     * @param array $liste_args
     */
    function VisuelListeSocieteEnLiensAbsolus($liste_args){
        parent::VisuelListeSociete($liste_args);
    }

	function InitElementFromBDD(){
		require_once Application::getPathBeginning() . '/scripts/Element/ElementUnit/' . $this->ListeArgs["NOM"] . '.class.php';
		$objElementKwref = Application::createObject($this->ListeArgs["NOM"],$this->ListeArgs["ARGS"]);

		$this->ResValide = $objElementKwref->ResValide;

		$this->Photo1 = $this->_getFirstPicture('pp');
		$this->_title = $this->_getFirstTitle($objElementKwref->getKwRefSing(), $objElementKwref->getKwRefPl());
		$this->_description = $this->_getKWRefDescription($objElementKwref->getKwRefId());
		$this->_link = $this->_getLink($objElementKwref);

		$nbProd = 4;
		$productIdList = $objElementKwref->getProductIdList();
		if (count($productIdList) < $nbProd) {
		    $nbProd = count($productIdList);
		}

		require_once Application::getPathBeginning() . '/scripts/Element/ElementUnit/ElementProduct.class.php';
		for ($i = 0; $i < $nbProd; $i++) {
			$elementProduct = Application::createObject('ElementProduct', array($productIdList[$i], $this->_language));
			$this->_tabProductPicture[] = $this->_getProductPictureUrl('pp', $productIdList[$i], $elementProduct->getKeywordSing(), $elementProduct->getKeyword());
			$this->_tabKWRefPicture[] = $elementProduct->getNameKWRef();
			$this->_tabKWPicture[] = $elementProduct->getKeywordSing();
		}

		if (!empty($this->_tabProductPicture)) {
			$this->_tabProductPicture = array_unique($this->_tabProductPicture);
		}
		if (!empty($this->_tabKWRefPicture)) {
			$this->_tabKWRefPicture = array_unique($this->_tabKWRefPicture);
		}
		$this->_imagePuce = "https://" . make_url_site($this->_language, "img") . "/images_" . Application::getSiteId() . "/2ai/p-car.gif";

		$this->PrintVisuel();
	}

    /**
     * @theme construction du code HTML correspondant au visuel
     *
     * @return string le code html correspondant
     */
    function PrintVisuel() {
        $html = '
                    <tr class="lineBorderBottom" >
                        <td class="cellTextDescription" >
                            <h2><a href="#lien#"  target="_blank">' . urldecode($this->_title) . '</a></h2>
                            ' . str_replace(array('<br>','&'), array('<br/>','&amp;'), $this->_description) . '
                        </td>';

        if (is_array($this->_tabProductPicture)) {
            $i = 0;
            foreach ($this->_tabProductPicture as $photo) {
                 $html .= '
                        <td class="cellImage">
                            <a href="#lien#"  target="_blank">
                                <img border="0" src="' . $photo . '" alt="' . htmlentities($this->_tabKWPicture[$i], ENT_COMPAT, PROJECT_CHARSET) . '" />
                            </a>
                        </td>';
                $i++;
            }
            if (count($this->_tabProductPicture) < 4 ) {
                for ($j=0; $j < (4-count($this->_tabProductPicture)); $j++) {
                    $html .= '
                    	<td class="cellImage">&nbsp;</td>';
                }
            }
        }
        $html .= '
					</tr>';
        $this->innerHTML = $html;
    }
}