<?php
// Views
require_once (Application::getPathBeginning().'/scripts/View/ViewList/ViewListCategoryOrSubCategory/AbstractViewListCategory.class.php');

//Other
require_once (Application::getPathBeginning().'/restricted/lib/LibUrl.class.php');

/**
 * @created 15-Oct-2009 6:25:14 PM
 */
class ViewListCategoryVideos extends AbstractViewListCategory {
	protected $cols = false;
	protected $_firstLine = true;
	/**
	 * Improvment #3137
	 * hidden section name tag for SEO
	 * @var string
	 */
	protected $seoSectionName;

	public function __construct($universeId, $lang, $section = '') {
		$this->ID = $universeId;
		$this->_language = $lang;
		$this->seoSectionName = $section;
		parent::__construct();
	}

	protected function getUniqueID() {} //TODO

	protected function getElementData() {
        $this->elementData = array ();
	}

	// This view stop here. Data to print are simple, so ElementUnit isn't required.
	protected function getViewClass() {
		return null;
	}

	/**
	 * Doesn't return subview but directly html.
	 * @see ViewListCategoryVideos::getViewClass();
	 */
	protected function getSubView($cat) {
		$args = array(
			'Cat' => $cat['ID'],
			'catTitle' => $cat['title']);
		$url = Application::getCurrentUrlTool()->getFullUrl('souscat_prodvideo', $args, $this->_language);
		$html = '
			<li>
				<a href="'.$url.'">
					<span class="count">'.$cat['count'].'</span>
					<img src="'.LibUrl::getBaseUrl('img', $this->_language).'/cat/'.$cat['ID'].'.jpg" alt="'.$cat['singTitle'].'" class="hidden group-list-img" />
					'.$this->seoSectionName.$cat['title'].'
				</a>
			</li>';
		return $html;
	}

	public function getHeader() {
		$html = '<div class="group-list hoverizeList">';
		if(mb_strlen($this->_headerTitle, PROJECT_CHARSET) > 0) {
			$html .= '<h2 class="home">'.$this->_headerTitle.'</h2>';
		}
		$html .= '<ul>';
		return $html;
	}

	public function getFooter() {
		return '</ul><div></div></div>';
	}
}
?>