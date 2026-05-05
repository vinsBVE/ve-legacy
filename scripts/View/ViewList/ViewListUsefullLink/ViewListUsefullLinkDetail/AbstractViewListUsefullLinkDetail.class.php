<?php
/**
 * created on : February 23, 2010
 * ~ BW ~
 * => Manage display for Useful link detail page
 */
require_once(Application::getPathBeginning().'/scripts/View/ViewList/AbstractViewList.class.php');

abstract class AbstractViewListUsefullLinkDetail extends AbstractViewList {

	/**
	 * Type of link
	 * @var string
	 */
	protected $_typeLink;
	/**
	 * ID of visitor's current location (country)
	 * @var string
	 */
	protected $_countryId;
	/**
	 * ID of useful link's sub-group
	 * @var string
	 */
	protected $_subGroupId;
	/**
	 * language requested, stated on interface url
	 * @var string
	 */
	protected $_requestedLanguage;
	/**
	 *
	 * @var string
	 */
	protected $_co;
	/**
	 * Admin detail
	 * @var string
	 */
	protected $_admin;
	/**
	 * Result filter ( Tous=All, Online or Offline useful link )
	 * this is restricted for Admin only
	 * @var string
	 */
	protected $_filterAff;
	/**
	 * keyword which is being searched for
	 * @var string
	 */
	protected $_searchKey;


    /**
     * Helper de texte.
     *
     * @var TextCleaningHelper
     */
    protected $_textCleaningHelper;

	public function __construct( $type, $language, $countryId, $subGroupId, $requestedLanguage=false, $co=false, $admin=false, $filter_aff=false, $searchString=false ){
		parent::__construct();
		$this->_typeLink = $type;
		if($requestedLanguage){
			$this->_language = $requestedLanguage;
		}
		else{
			$this->_language = $language;
		}
		$this->_countryId = $countryId;
		$this->_subGroupId = $subGroupId;
		$this->_requestedLanguage = $requestedLanguage;
		$this->_co = $co;
		$this->_admin = $admin;
		$this->_filterAff = $filter_aff;
		$this->_searchKey = $searchString;
        $this->_textCleaningHelper = Application::getIocComponent('TextCleaningHelper');
	}

	protected function getElementData(){
	}

	public function getHeader() {
		$html = '
			<div class="universes-list">
				<div class="list-title">';
		if($this->_typeLink == 'All'){
			$html .= '
					<span class="small bold dark-gray">' . $this->_textCleaningHelper->ucFirst(mb_strtolower(Translate(812,$this->_language), PROJECT_CHARSET)) . '</span>
					<br/>';
		}
		$html .= '
					'.$this->_getGroupNameHtml().'
					'.$this->_getTotalResultHtml().'
				</div>
				<form name="redirect_to_company" method="post" target="_blank" action="/scripts/go_to_link.php">
					<input type="hidden" name="url" value="" />
					<input type="hidden" name="ID" value="" />
				</form>
				<form name="change_link_status" method="post" action="/private/changer_part_status.php">
					<input type="hidden" name="todo" value="" />
					<input type="hidden" name="lg" value="'.$this->_requestedLanguage.'" />
					<input type="hidden" name="co" value="'.$this->_co.'" />
					<input type="hidden" name="idpart" value="" />
					<input type="hidden" name="admin" value="'.$this->_admin.'" />
					<input type="hidden" name="subGroupID" value="'.$this->_subGroupId.'" />
					<input type="hidden" name="type" value="'.$this->_typeLink.'" />
					<input type="hidden" name="filter_aff" value="'.$this->_filterAff.'" />'
					.$this->_getListFilterHtml();
		return $html;
	}

	public function getSubView($linkDetail){
		require_once(Application::getPathBeginning().'/scripts/View/ViewUnit/ViewUnitUsefullLink.class.php');
		$subView = Application::createObject( "ViewUnitUsefullLink", array($this->_language, $linkDetail, $this->_getImageUrl($linkDetail['_linkID'],isset($linkDetail['_baseGroup'])), $this->_admin, $this->_typeLink) );
		return $subView->getRenderedContent();
	}

	public function getFooter() {
		return '
					'.$this->_getStatusValidationButtonHtml().'
				</form>
			</div>';
	}

	protected function includeCSS() {
		parent::includeCSS();
		$this->registerCssFile('/scripts/View/ViewList/ViewListUsefullLink/ViewListUsefullLinkDetail/AbstractViewListUsefullLinkDetail.tpl.css');
	}

	protected function includeJS(){
		parent::includeJS();
		if($this->_admin){
			$this->registerScriptFile('/scripts/View/ViewList/ViewListUsefullLink/ViewListUsefullLinkDetail/AbstractViewListUsefullLinkDetail.js');
			//$this->registerScriptFile('/scripts/View/ViewUnit/ViewUnitUsefullLink.js');
		}
	}

	protected function _getGroupNameHtml(){
		return '
					<h1 class="sub-group-name">'.$this->_groupName.'</h1>';
	}

	protected function _getTotalResultHtml(){
		return '
					<span class="total-links">' . count($this->elementData) . '&nbsp;' . $this->_textCleaningHelper->ucFirst(mb_strtolower(Translate(499,$this->_language), PROJECT_CHARSET)) . '</span>';
	}

	protected function _getListFilterHtml(){
		if($this->_admin && $this->_typeLink != 'TradeShow'){
			return '
					<div class="list-filter">
					    <font>
					        Affichage&nbsp;&nbsp;
					        <select name="filter_aff_list">
					            <option value="All" '.( $this->_filterAff == 'All' ? 'selected="selected"':'').'>Tous</option>
					            <option value="-1" '.( $this->_filterAff == '-1' ? 'selected="selected"':'').'>Online</option>
					            <option value="0" '.( (string)$this->_filterAff == '0' ? 'selected="selected"':'').'>Offline</option>
					        </select>
					    </font>
					</div>';
		}
		return '';
	}

	protected function _getStatusValidationButtonHtml(){
		if($this->_admin && $this->_typeLink != 'TradeShow'){
			return '
					<div class="validation">
						<input type="button" value="Valider les changements de status et priorité" name="validate_status" />
					</div>';
		}
		return '';
	}

	/**
	 * Get image URL based on type link
	 * @param $id string ID of Useful Link
	 * @param $baseGroup boolean ( true if there is detail on _baseGroup )
	 * @return image URL
	 */
	protected function _getImageUrl($id, $baseGroup){
		require_once(Application::getPathBeginning().'/restricted/lib/LibUrl.class.php');
		if( $this->_typeLink == 'TradeShow' || ($this->_typeLink == 'All' && $baseGroup) ){
			return LibUrl::getUrlExhibitionPicture('p',$id,false);
		}
		else{
			return LibUrl::getUrlUsefullLinkPicture('p',$id);
		}
	}

}

?>
