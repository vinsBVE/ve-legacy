<?php
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/View/ViewList/AbstractViewList.class.php');
/**
 * @created 15-Oct-2009 3:56:57 PM
 */
class ViewListStandResultExhibition extends AbstractViewList {
	/**
	 * to link Element and sub view
	 */
	public function getSubView($listArgs) {
		$subView = '<div class="exhibitionContainer">
						<div class="exhibitionLogo"><img src="'.$listArgs['ExhibitionLogo'].'" /></div>
						<div class="exhibitionInfo">
							<div class="exhibitionInfoDetails">
								<span>'.$listArgs['ExhibitionTitle'].'</span><br/>
								<span>'.$listArgs['ExhibitionDate'].'</span><br/>
								<span>'.$listArgs['ExhibitionVenue'].'</span><br/><br/>
								<img src="http://img.directindustry.com/images_di/2ai/plus.gif" />&nbsp&nbsp<span>'.$listArgs['ExhibitionMoreInfo'].'</span><br/><br/>
								<span>'.$listArgs['ExhibitionInfo'].'</span>
							</div>
							<div class="exhibitionInfoDescription">'.$listArgs['ExhibitionText'].'</div>
						</div>
					</div>';
		return $subView;
	}
	/**
	 * View needs datas and this methos is used to set up data with  Element or
	 * AdditionnalData.
	 */
	protected function getElementData() {
		$additionnalData=null;
		$listeArgs1	= array(
			'ID' => $this->getUniqueID(), 
			'Name' => 'ElementProduit', 
			'AdditionnalData' => $additionnalData, 
			'ExhibitionLogo' => 'http://img.directindustry.com/images_di/salon/salon-p/metalform-W2152.gif', 
			'ExhibitionTitle' => 'Metalform', 
			'ExhibitionDate' => 'September 3 - October 19, 2009', 
			'ExhibitionVenue' => 'Chicago (USA - Illinois)',
			'ExhibitionInfo' => 'Stand1234', 
			'ExhibitionMoreInfo' => 'More Information...', 
			'ExhibitionText' => 'North America\'s largest metal forming, fabricating, tube & pipe and welding trade show just got bigger!' 
		);
		$this->cols	= 1;
		//fill in sample data
		$this->arrayListArgs = array_fill(0,4,$listeArgs1);
	}
	/**
	 * return an unique ID for each visual
	 */
	protected function getUniqueID() {
		return rand(1000,2000);
	}

	/**
	 * All calls to Client Script Manager  to include CSS files necessary to display
	 * the view.
	 * When overloading it is necessary to call parent method.
	 * @see AbstractView::includeCSS();
	 */
	protected function includeCSS() {
		parent::includeCSS();
	    $this->registerCssFile('/scripts/View/ViewList/ViewListStandResultExhibition.css');
	}
}
?>