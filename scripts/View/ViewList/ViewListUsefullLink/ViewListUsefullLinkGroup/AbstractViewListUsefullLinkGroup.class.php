<?php
/**
 * created on : February 24, 2010
 * ~ BW ~
 * => Manage display of Useful Link home page
 */
require_once(Application::getPathBeginning().'/scripts/View/ViewList/AbstractViewList.class.php');
require_once(Application::getPathBeginning().'/restricted/lib/LibUrl.class.php');

abstract class AbstractViewListUsefullLinkGroup extends AbstractViewList {

	/**
	 * All type of useful link
	 * @var array
	 */
	protected $_allTypes;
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
	 * language requested as parameter on url
	 * @var string
	 */
	protected $_requestedLanguage;
	/**
	 *
	 * @var string
	 */
	protected $_co;
	/**
	 *
	 * @var string
	 */
	protected $_admin;
	/**
	 * ID Dico of group title
	 * @var string
	 */
	protected $_idDico;
	/**
	 * Total row of images on display
	 * @var int
	 */
	protected $_maxDisplayImagesRow;
	/**
	 * Total column of images on display
	 * @var int
	 */
	protected $_maxDisplayImagesCol;

	public function __construct($type, $language, $countryId, $requestedLanguage=false, $co=false, $admin=false){
		parent::__construct();
		$this->_allTypes = array("TradeShow" => 501, "Press" => 502, "Web" => 500);
		if(Application::getSiteId() == 'ne'){
			$this->_allTypes['Course'] = 647;
		}
		$this->_typeLink = $type;
		if($requestedLanguage){
			$this->_language = $requestedLanguage;
		}
		else{
			$this->_language = $language;
		}
		$this->_countryId = $countryId;
		$this->_co = $co;
		$this->_admin = $admin;
		$this->_idDico = $this->_allTypes[$this->_typeLink];
	}

	protected function getElementData() {
		$this->_listGroupId = array_keys($this->_subGroup);
		$this->_maxDisplayImagesRow = count($this->_listGroupId);
		$this->_maxDisplayImagesCol = 3;
		if($this->_admin){
			$this->_maxDisplayImagesCol = 2;
		}
	}

	public function getHeader(){
		return '
					<div class="link-group">';
	}

	public function getFooter(){
		return '
					</div>';
	}

	public function getBody() {
		$refPartList = $this->_getSlicedRefPartList();

		$html = '
						<div class="group-title">'.Translate($this->_idDico,$this->_language).'</div>';
		if($this->_admin){
			$html .= '
						<input type="button" name="modifyGroup" value="Modify" id="group_'.$this->_idDico.'" />';
		}
		$additionalClass = '';
		if($this->_typeLink == 'Press' || $this->_typeLink == 'Course'){
			$additionalClass = ' ' . mb_strtolower($this->_typeLink, PROJECT_CHARSET);
		}
		$html .= '
						<div class="main-div'.$additionalClass.'">
							<table>';
		$index = 0;
		foreach($this->_subGroup as $id => $detail){
			$html .= '
								<tr>';
			for($i=0;$i<$this->_maxDisplayImagesCol;$i++){
				if(!isset($refPartList[$index])){
					$refPartList[$index] = $refPartList[$index - $this->_maxDisplayImagesCol];
				}
				$html .= '
									<td>
										<a href="'.$this->_getUrlReference($id,false,$refPartList[$index]).'" style="text-decoration: none;">
											<img border="0" alt="" src="'.$this->_getImageUrl($refPartList[$index]).'" />
										</a>
									</td>';
				$index++;
			}
			if($this->_admin){
				$html .= '
									<td>
										<input type="button" value="Modify" name="modifySubGroup" id="subGroup_'.$id.'" />
									</td>';
			}

			$fontClass = '';
			if($this->_admin && $this->_subGroupOk[$id] == 0 ){
				$fontClass = 'class="red"';
			}
			$html .= '
									<td class="sub-group">
										<a href="'.$this->_getUrlReference($id).'">
											<font '.$fontClass.'>'.$detail.'</font>
										</a>
									</td>
									<td class="align-right">
										<span>'.$this->_totalSubGroupDetail[$id].'</span>
									</td>
								</tr>';
		}
		$html .= '
						</table>
					</div>';
		return $html;
	}

	protected function includeCSS(){
		parent::includeCSS();
		$this->registerCssFile('/scripts/View/ViewList/ViewListUsefullLink/ViewListUsefullLinkGroup/AbstractViewListUsefullLinkGroup.tpl.css');
	}

	protected function includeJS(){
		parent::includeJS();
		$this->registerScriptFile('/lib/jquery/plugins/jquery.hrefizer.js');
		$this->registerEndEval('UseFul Links','$.hrefizer()');
		if($this->_admin){
			$this->registerScriptFile('/scripts/View/ViewList/ViewListUsefullLink/ViewListUsefullLinkGroup/AbstractViewListUsefullLinkGroup.js');
		}
	}

	protected function _getSlicedRefPartList(){
		$slicedRefPartList = array();
		foreach($this->_listGroupId as $id){
			$slicedRefPartList = array_merge($slicedRefPartList,array_slice($this->_refPartList[$id],0,$this->_maxDisplayImagesCol));
		}
		return $slicedRefPartList;
	}

	protected function _getUrlReference($subGroupId, $admin=true, $subGroupDetailId=false){
		return 'https://'.make_url_site($this->_language);
	}

	protected function _getImageUrl($id){
		if($this->_typeLink == 'TradeShow'){
			return LibUrl::getUrlExhibitionPicture('pp',$id,false);
		}
		else{
			return LibUrl::getUrlUsefullLinkPicture('pp',$id);
		}
	}

}
?>