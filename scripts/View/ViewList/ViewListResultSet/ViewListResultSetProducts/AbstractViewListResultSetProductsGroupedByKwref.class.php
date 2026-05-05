<?php
require_once(Application::getPathBeginning().'/scripts/View/ViewList/ViewListResultSet/AbstractViewListResultSet.class.php');

abstract class AbstractViewListResultSetProductsGroupedByKwref extends AbstractViewListResultSet {

	/**
	 * The keyword searched
	 *
	 * @var string
	 */
	protected $_searchedSentence;

	/**
	 * Counting the number of items in the list
	 * 	Used for displaying and hiding items correctly
	 *
	 * @var int
	 */
	protected $itemCount = 0;

	/**
	 * Retrieves the elements of data to be displayed in the list
	 *
	 * @return array
	 */
	protected function _getElementsToDisplay(){
		$elementsToDisplay = parent::_getElementsToDisplay();
		return $elementsToDisplay;
	}

	/**
	 * Set the string content to be displayed
	 *
	 * @return string
	 */
	protected function initHtmlContent(){
		return '<ul class = "resultset-kwreflist">'.parent::initHtmlContent().'</div>';
	}

	/**
	 * Return the header title of the list
	 *
	 * @return string
	 */
	public function getHeader(){
		$html = '
				<p class="title">'.Translate(1904).'</p>
		';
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
		$html = '';
		$hideEntry = '';
		$this->itemCount++;
		if($this->itemCount > 10){
			$hideEntry = '-hide';
		}
		$url = "#";
        $textCleaningHelper = Application::getIocComponent('TextCleaningHelper');

		//Some Keywords have no URL yet.
		$path_exists = Application::getCurrentUrlTool()->get('recherche_kwref', array('MotCle'=>$data['kwRefName']), $this->_language);
		if($path_exists){
			$url = Application::getCurrentUrlTool()->getFullUrl('recherche_kwref', array('MotCle'=>$data['kwRefName']), $this->_language);
		$html = '
			<li id = "resultset-kwreflist-id'.$data['kwRefID'].'" class = "resultset-kwreflist-entry'.$hideEntry.'">
				<a href="' . $url . '">' . $textCleaningHelper->ucFirst(mb_strtolower($data['kwRefName'], PROJECT_CHARSET)) . '</a>
			</li>
		';
		}
		else {
			$html = '';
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
		if( $this->itemCount > 10){
			$html = '
				<li class = "resultset-kwreflist-more">
					<span class="more"> </span>
				</li>
				<li class = "resultset-kwreflist-hide">
					<span class="no-more"> </span>
				</li>
			';
		}
		return $html;
	}

	/**
	 * Register the css file
	 */
	protected function includeCSS(){
		parent::includeCSS();
		$this->registerCssFile('/scripts/View/ViewList/ViewListResultSet/ViewListResultSetProducts/AbstractViewListResultSetProductsGroupedByKwref.tpl.css');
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
			'/lib/jquery/plugins/jquery.ajaxer.js')
		);

		if( $this->itemCount > 10){
			$scriptShow = '
				$(".resultset-kwreflist-more").css("cursor", "pointer").click(function() {
					$(".resultset-kwreflist-entry-hide").show("fast", function() {
						$(".resultset-kwreflist-more").hide();
						$(".resultset-kwreflist-hide").show();
					});
				}).hover( function(){
						$(".resultset-kwreflist-more").css("background-color", "#E2E3E7");
					}, function(){
						$(".resultset-kwreflist-more").css("background-color", "#FFFFFF");
				});
			';
			$this->registerEndEval('see-more-results-kwref', $scriptShow);

			$scriptHide = '
				$(".resultset-kwreflist-hide").css("cursor", "pointer").click(function() {
					$(".resultset-kwreflist-entry-hide").hide("fast", function() {
						$(".resultset-kwreflist-more").show();
						$(".resultset-kwreflist-hide").hide();
					});
				}).hover( function(){
						$(".resultset-kwreflist-hide").css("background-color", "#E2E3E7");
					}, function(){
						$(".resultset-kwreflist-hide").css("background-color", "#FFFFFF");
				});
			';
			$this->registerEndEval('hide-results-kwref', $scriptHide);
		}
		$scriptHover = '
			$(".resultset-kwreflist-entry").hoverize({linkSelector:"a", defaultOverCssClass:"rolloverNoBorders"});
			$(".resultset-kwreflist-entry-hide").hoverize({linkSelector:"a", defaultOverCssClass:"rolloverNoBorders"});
		';
		$this->registerEndEval('hover-kwreflist-entry', $scriptHover);
		$this->registerEndEval('hrefizer-kwreflist-entry', '$.hrefizer();');
	}

	protected function getElementData(){}
}
?>