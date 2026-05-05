<?php
require_once(Application::getPathBeginning().'/scripts/View/ViewList/ViewListResultSet/ViewListResultSetProducts/AbstractViewListResultSetProducts.class.php');

class ViewListResultSetProductsDisplayedAsThumbnail extends AbstractViewListResultSetProducts {
	
	protected $_currentIndex = 0;
	
	/**
	 * To link Element and sub view
	 * @param $listArgs
	 */
	protected function getSubView($productId){
		require_once(Application::getPathBeginning().'/scripts/View/ViewUnit/ViewUnitThumbnail/ViewUnitThumbnailProductToggleZone.class.php');
		$subView = Application::createObject("ViewUnitThumbnailProductToggleZone", array($productId, $this->_language, $this->_currentIndex, $this->_debugInfo[$productId], $this->_ajaxifier));
		return $subView->getRenderedContent();
	}
	
	/**
	 * @return string
	 */
	protected function _getDisplayMode(){
		return 'thumbnail';
	}
	
	/**
	 * Get the body of list
	 * @return string
	 */
	public function getBody(){
		$htmlBody = '';
		if(is_array($this->elementData) && count($this->elementData)){
			$elementsToDisplay = $this->_getElementsToDisplay();
			if(is_array($elementsToDisplay) && count($elementsToDisplay)){
				$this->_currentIndex = 0;
				foreach($elementsToDisplay as $ii=>$data){
					$newline = ($ii%3==2)? $this->getRowSeparator() : "";
					$htmlBody[] = $this->getSubView($data).$newline;
					$this->_currentIndex++;
				}
				$htmlBody = implode($this->getSeparator(), $htmlBody);
			}
		}else{
		    // Aucun produit mais on construit quand même la CSS agrégée correctement.
		    $this->registerCssFile('/lib/jquery/plugins/jquery.tipTip.css');
    		$this->registerCssFile('/scripts/View/ViewUnit/ViewUnitThumbnail/ViewUnitThumbnailCompanyToolTip.tpl.css');
    		$this->registerCssFile('/scripts/View/ViewUnit/ViewUnitThumbnail/ViewUnitThumbnailProductToggleZone.tpl.css');
		}
		return $htmlBody;
	}
	
	private function getRowSeparator() {
		return "<div class='clear-left'></div>";
	}
}
?>
