<?php
/**
 * Ticket #2488 #3 #6
 * The generic ViewListResultSet for the similar rendered views that "summarized" the all similar view
 * @KCG
 */
require_once(Application::getPathBeginning().'/scripts/View/ViewList/AbstractViewList.class.php');

class ViewListResultSetSummary extends AbstractViewList{

	protected $allLinkCrypted = false;
	protected $originalNonFilteredUrl = false;
	protected $filterType = NULL;
	protected $idPostFormName = '';
	protected $title = '';
	protected $itemCount = 0;
	protected $maxCount = 10;

	/**
	 * Constructor of the class
	 * @param array $datalist
	 * @param bool $allLinkCrypted
	 * @param bool $originalNonFilteredUrl
	 * @param bool $postFormName
	 */
	public function __construct($dataList, $allLinkCrypted = false, $originalNonFilteredUrl = false, $postFormName = false, $title = '', $filterType = NULL){
		$this->elementData = array_slice($dataList,0,30,true);
		$this->allLinkCrypted = $allLinkCrypted;
		$this->originalNonFilteredUrl = $originalNonFilteredUrl;
		if($postFormName){
			$this->idPostFormName = 'id="'.$postFormName.'"';
		}
		$this->title      = $title;
		$this->filterType = $filterType;
		parent::__construct();
	}

	/**
	 * Set the string content to be displayed
	 *
	 * @return string
	 */
	protected function initHtmlContent(){
		return '<ul class = "resultset" '.$this->idPostFormName.'>'.parent::initHtmlContent().'</ul>';
	}

	/**
	 * Retrieves the element data to be used to generate the list of the block
	 */
	public function getElementData(){
		return $this->elementData;
	}

	/**
	 * Return the header title of the list
	 *
	 * @return string
	 */
	public function getHeader(){

		$imgHref = '<img src="'.LibUrl::getBaseUrl('img', $this->_language).'/layout/reset.gif" alt="" class="disable-filter" />';

		if($this->originalNonFilteredUrl){
			$imgHref = '
				<a class="reset-link" href="'.$this->originalNonFilteredUrl.'">'.
					$imgHref.'
				</a>';
		}

		$html = '
			<div class="title">
				'.$this->title.$imgHref.'
			</div>';
		return $html;
	}

	/**
	 * Setup the element and sub view
	 * 	then return the sub view to be displayed in the list
	 *
	 * @param array $data
	 * @return string
	 */
	protected function getSubView($data){
		$id	= $data['id'];
		$name = $data['name'];
                $rel  = '';
		$href = '';
		$idLink = '';

		$highlightSelected = false;
		$currentSelected = false;

		$highlight = '';
		$hideEntry = '-hide';
		$forceHide = 'hidden';


		if( isset($data['url']) ){
			$href = 'href="'.$data['url'].'"';
            $rel = 'rel="'. LibUrl::getJsUrl($data['url']) .'"';
			if($this->allLinkCrypted
                    || (TRUE === isset($data['linkCrypted'])
                            && TRUE === $data['linkCrypted'])){
				$href = 'rel="'.LibUrl::getJsUrl($data['url']).'"';
			}
		}
		if( isset($data['highlightSelected']) ){
			$highlightSelected = $data['highlightSelected'];
		}
		if( isset($data['currentSelected']) ){
			$currentSelected = $data['currentSelected'];
		}

		if($id){
			$idLink = 'id="'.$id.'"';
		}

		//do not show the selected subcat or empty string => returns empty string
		if( $currentSelected || $name == '' ) {
			return "";
			exit;
		}
		else if( ($this->itemCount < $this->maxCount) || $highlightSelected ){
			$hideEntry = '';
		}

		if($hideEntry == '') {
			$forceHide = '';
		}

		//highlight current selected item
		if($highlightSelected){
			$highlight = '-highlight';
		}

		$this->itemCount++;

		$html = '
			<li class = "resultset-entry'.$hideEntry.'">';
                if('-hide' == $hideEntry) {
                    $html .= '<a '.$rel.' >'.LibString::fullUcFirst($name).'</a>';
                } else {
                    $html .= '<a '.$href.' >'.LibString::fullUcFirst($name).'</a>';
                }
		$html .= '</li>';

		if( isset($data['itemsCount']) ){
			$html = '
				<li class = "resultset-entry'.$hideEntry.$highlight.' '.$forceHide.'">';

			if('category' == $this->filterType) {
			    $html .= '
				<div class = "resultset-entry-itemcount">'.$data['itemsCount'].'</div>';
			}

			$html .= '
					<div class = "resultset-entry-itemname">
						<a '.$idLink.' '.$href.'>'.$name.'</a>
					</div>
				</li>';
		}
		return $html;
	}

	/**
	 * Returns the footer to be displayed in the list
	 *
	 * @return string
	 */
	public function getFooter(){
		$html = '';
		if( $this->itemCount > $this->maxCount ){
			$html = '
				<li class="resultset-more">
					<span class="more"> </span>
				</li>
				<li class="resultset-hide">
					<span class="no-more"> </span>
				</li>';
		}
		return $html;
	}

	/**
	 * @see AbstractView::includeCSS();
	 */
	protected function includeCSS(){
		parent::includeCSS();
	}

	/**
	 * Add scripts and javascript files
	 */
	protected function includeJS(){
		parent::includeJS();
		$this->registerScriptJquery();
		$this->registerScriptFile(array(
			'/lib/jquery/plugins/jquery.formManipulator.js',
			'/lib/jquery/plugins/jquery.hoverize.js',
			'/lib/jquery/plugins/jquery.hrefizer.js',
			'/scripts/View/ViewList/ViewListResultSet/ViewListResultSetSummary.js')
		);
	}
}
?>
