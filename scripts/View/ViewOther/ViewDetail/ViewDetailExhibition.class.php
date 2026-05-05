<?php
require_once (Application::getPathBeginning().'/scripts/View/ViewOther/ViewDetail/AbstractViewDetail.class.php');
require_once (Application::getPathBeginning().'/scripts/Element/ElementUnit/ElementExhibitionParticipation.class.php');
require_once (Application::getPathBeginning().'/restricted/lib/LibDate.class.php');
require_once (Application::getPathBeginning().'/scripts/View/ViewOther/ViewClickThroughOther.class.php');
include_once Application::getPathBeginning().'/const/salon.const.php';

/**
 * @created 15-Oct-2009 2:34:46 PM
 */
class ViewDetailExhibition extends AbstractViewDetail {

    private static $baliseTitle = "h1";
    protected $_id;					//id_salon
	protected $_title;
	protected $_dateStart;
	protected $_dateEnd	;
	protected $_city;
	protected $_country;
	protected $_stand;
	protected $_hall;
	protected $_link;
	protected $_participationId;	//id_participation
	protected $_companyId;
	protected $_confirmOK;
	protected $_online;	// Status du salon

	public function __construct($id, $language, $companyId){
		$this->_participationId = $id;
		$this->ID = $id; //for abstract class
		$this->_language = $language;
		$this->_companyId = $companyId;
	}

	protected function getElementData() {
		parent::getElementData();
		$obj = Application::createObject('ElementExhibitionParticipation', array($this->_participationId, $this->_language));
		$this->_id = $obj->getExhibitionId(); //astuce
		$this->_title = $obj->getTitle();
		$this->_description = $obj->getText();
		$this->_dateStart = $obj->getDateStart();
		$this->_dateEnd	 = $obj->getDateEnd();
		$this->_city = $obj->getCity();
		$this->_country = $obj->getCountry();
		$this->_stand = $obj->getStand();
		$this->_hall = $obj->getHall();
		$this->_link = $obj->getLink();
		$this->_confirmOK = $obj->getConfirmOK();
		// On récupère le status du salon
		$this->_online = $obj->getOnline();
	}
	/**
	 * initialize attribute htmlcontent
	 */
	public function initHtmlContent() {
		$viewMoreInfoClickThrough = new ViewClickThroughOther($this->_companyId,$this->_language,"EXHIBITION",$this->_id, $this->_link);
		$viewMoreInfoClickThroughLogo = new ViewClickThroughOther($this->_companyId,$this->_language,"LOGOEXHIBITION",$this->_id, $this->_link);
		$html = '
                <div class="detail-exhibition clickThroughLinkOther">
					<div class="stand-pictures">
						'.$viewMoreInfoClickThroughLogo->getRenderedContent().'
					</div>
					<div class="stand-actions">
							<' . self::$baliseTitle . ' class="as-title">'.$this->_title.'</' . self::$baliseTitle . '>
							<p class="small dark-gray">
								'.((SALON_STATUS_DATEVALIDATING == $this->_online) ? LibDate::getApproximatedDate($this->_dateStart, $this->_language) : LibDate::getNiceIntervalDate($this->_dateStart, $this->_dateEnd, $this->_language)).'<br/>
								'.$this->_city.' ('.$this->_country.')';

								if(!$this->_confirmOK){
									$html.='<br/>'.Translate(1941).'</p>';
								}else{
									$html.='</p>';
								}

								$html.='<p class="small blue wrapper">
								'.$viewMoreInfoClickThrough->getRenderedContent().'
							</p>
							'. (mb_strlen($this->_hall . $this->_stand, PROJECT_CHARSET) > 0 ? '<p class="bold wrapper">'.Translate(1558, $this->_language) . ' ' . $this->_hall.' - '. Translate(1559, $this->_language) . ' ' . $this->_stand.'</p>' : '').'
					</div>
					<div class="stand-content">
						'.$this->_description.'
					</div>
				</div>
                <div class="clear" />';
		self::$baliseTitle = "h2";
		return $html;
	}
	/**
	 * return an unique ID for each visual
	 */
	public function getUniqueID() {
	}

	protected function includeJS(){
		parent::includeJS();
		$this->registerScriptJquery();
		$this->registerScriptFile(array(
			'/lib/jquery/plugins/jquery.formManipulator.js',
			'/lib/jquery/plugins/jquery.hoverize.js',
			'/lib/jquery/plugins/jquery.hrefizer.js'
			)
		);
		$scriptHover = '
			$(".detail-exhibition").hoverize({defaultOverCssClass:"rolloverNoBorders"});
		';
		$this->registerEndEval('hover-detail-exhibition-entry', $scriptHover);
	}
}
?>
