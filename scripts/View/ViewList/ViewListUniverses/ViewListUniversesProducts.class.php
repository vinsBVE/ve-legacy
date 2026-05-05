<?php
// Views
require_once(Application::getPathBeginning().'/scripts/View/ViewList/ViewListUniverses/AbstractViewListUniverses.class.php');
require_once(Application::getPathBeginning().'/scripts/View/ViewList/ViewListCategoryOrSubCategory/ViewListCategoryProducts.class.php');

class ViewListUniversesProducts extends AbstractViewListUniverses {
	public function getUniqueID() {}

	public function getElementData() {
		require_once(Application::getPathBeginning().'/scripts/Element/ElementList/ElementListUniverse/ElementListUniversesProducts.class.php');
		$universesList = Application::createObject('ElementListUniversesProducts', array($this->_language));
		$this->elementData = $universesList->getDataList();
	}

	protected function getSubView($categoriesList) {
		return $categoriesList->getRenderedContent();
	}

	/**
	 * All calls to Client Script Manager  to include CSS files necessary to display
	 * the view.
	 * When overloading it is necessary to call parent method.
	 * @see AbstractView::includeCSS();
	 */
	protected function includeCSS() {
		parent::includeCSS();
		$this->registerCssFile('/scripts/View/ViewList/ViewListUniverses/ViewListUniversesProducts.tpl.css');
	}

	public function getBody(){
		$htmlBody = '';
		$categoryListDetail = $this->getCompleteCategoryListDetail();
		$switchColumn = 0;
		if(is_array($categoryListDetail) && count($categoryListDetail)){
			$totalLineAllowedEachColumn = (int)( $categoryListDetail['total'] / 2 );
            $firstTD = array();
            $secondTD = array();
			foreach( $categoryListDetail['detail'] as $index => $detail ){
			    if(0 == $switchColumn) {
			        $totalLineAllowedEachColumn -= $detail['totalLine'];
			        $firstTD[] = $this->getSubView($detail['obj']);
			    }
			    else {
			        $secondTD[] = $this->getSubView($detail['obj']);
			    }
				if( 1 == $detail['obj']->getSeparationColumn()) {
			        $switchColumn = $detail['obj']->getSeparationColumn();
			    }
			}
			$firstTD = implode($this->getSeparator(), $firstTD);
			$secondTD = implode($this->getSeparator(), $secondTD);
			$htmlBody = '
				<table>
					<tr>
						<td valign="top" class="col">
							'.$firstTD.'
						</td>
						<td valign="top" class="col">
							'.$secondTD.'
						</td>
					</tr>
				</table>';
		}
		return $htmlBody;
	}

	protected function getCompleteCategoryListDetail(){
		$categoryListDetail = array();
		if(is_array($this->elementData) && count($this->elementData)){
			$elementToDisplay = $this->_getElementsToDisplay();
			if(is_array($elementToDisplay) && count($elementToDisplay)){
				$totalCategory = 0;
				foreach($elementToDisplay as $index => $data){
					$objCategoryList = Application::createObject("ViewListCategoryProducts",array($data['ID'], $this->_language, $this->_seoSectionName));
					$objCategoryList->getElementData();
					$categoryListDetail['detail'][$index]['obj'] = $objCategoryList;
					$categoryListDetail['detail'][$index]['totalLine'] = count($objCategoryList->elementData);
					$totalCategory += count($objCategoryList->elementData);
				}
				$categoryListDetail['total'] = $totalCategory;
			}
		}


		$script = '$(document).ready(function(){
            var bool = false;
            // Dans le cas d\'un support mobile, on n\'affiche pas les tooltips.
            if ( ! isResponsiveMode() ) {
                $(".more-info").click(function(){
                    var ID = ($(this).attr("id"));

                    if (!bool) {
                        var margin =$("#universe-content-"+ID).height() + 55 ;
                        $("#universe-content-"+ID).css("margin-top" , "-"+margin+"px")
                        $("#universe-content-"+ID).show();
                        bool = true;
                        return false;
                    }
                });
            }

		     $("body").click(function(e){
		        	if (!$(e.target).hasClass("tooltipUniverse") && !$(e.target.parentElement).hasClass("tooltipUniverse")) {
			   		if (bool) {
			        	$(".tooltipUniverse").hide();
			        	bool = false;
			        	return false;
			        }
		        }
		    });

		 });
		 ';

		$this->registerEndEval('Tooltip Universes', $script);

		return $categoryListDetail;
	}

}
?>