<?php
// Views
require_once (Application::getPathBeginning().'/scripts/View/ViewList/ViewListCategoryOrSubCategory/AbstractViewListCategory.class.php');

// Elements
require_once(Application::getPathBeginning().'/scripts/Element/ElementList/ElementListCategory/ElementListCategoryProducts.class.php');

//Other
require_once (Application::getPathBeginning().'/restricted/lib/LibUrl.class.php');

/**
 * @created 15-Oct-2009 6:25:14 PM
 */
class ViewListCategoryProducts extends AbstractViewListCategory {
	protected $cols = false;
	protected $_firstLine = true;
	/**
	 * Improvment #3137
	 * hidden section name tag for SEO
	 * @var string
	 */
	protected $seoSectionName;
	protected $_headerTitle;
	protected $separationColumn;
	protected $_universeDescription;
	/**
	 *
	 * @param int $universeId Cat.IDGroupe
	 * @param string $lang Display language
	 * @return void
	 */
	public function __construct($universeId, $lang, $section = '') {
		$this->ID = $universeId;
		$this->_language = $lang;
		$this->seoSectionName = $section;
		parent::__construct();
	}

	protected function getUniqueID() {} //TODO

	protected function getElementData() {
		$universe = Application::createObject('ElementListCategoryProducts', array($this->ID, $this->_language));
		$this->elementData = $universe->getDataList();
		$this->_headerTitle = $universe->getUniverseTitle();
		$this->separationColumn = $universe->getSeparationColumn();
		$this->_universeDescription = $universe->getUniverseDescription();
	}

	// This view stop here. Data to print are simple, so ElementUnit isn't required.
	protected function getViewClass() {
		return null;
	}

	/**
	 * Doesn't return subview but directly html.
	 * @see ViewListCategoryProducts::getViewClass();
	 */
	protected function getSubView($cat) {
		$args = array(
			'Cat' => $cat['ID'],
			'Title' => $cat['title']);
		$url = Application::getCurrentUrlTool()->getFullUrl('souscat', $args, $this->_language);
		$html = '
			<li>
				<img src="'.LibUrl::getBaseUrl('img', $this->_language).'/cat/'.$cat['ID'].'.jpg" alt="'.$cat["singTitle"].'" class="hidden group-list-img" />
				<a href="'.$url.'" class="group-list-home">'.$this->seoSectionName.$cat['title'].'</a>
			</li>';
		return $html;
	}

	public function getHeader() {
		$html = '<div class="group-list hoverizeList">';
		if(mb_strlen($this->_headerTitle, PROJECT_CHARSET) > 0) {
			$moreInfo = '';
			if(!empty($this->_universeDescription)){
				//$moreInfo='<img src="'.LibUrl::getBaseUrl('img').'/new-graphics/main/picto-plus-small.gif" class="more-info" id="'.$this->ID.'" />';
				$moreInfo='<div class="more-info" id="'.$this->ID.'" ></div>';
			}
			
			// Si c'est l'univers 14 sur AE (Architecte & Diseinger).
			$additionnalClass = '';
			if ('ae' == Application::getSiteId() && 14 == $this->ID) {
			    $additionnalClass = ' designer';
			}
			
			$html .= '<h2 id="universe-target-'.$this->ID.'" class="home' . $additionnalClass . '">';
			$html .= '<img src ="'.LibUrl::getBaseUrl('img').'/universe/'.$this->ID.'.jpg" class="universes-thumb" />';
			$html .= '<div class="universe-title">'.$this->_headerTitle.'</div>';
                        $html .= $moreInfo;
			$html .= '</h2>';
			if(!empty($this->_universeDescription)){
    			//Tooltip Univers (la correspondance avec le hover se fait grâce à l'ID (target => content)
    			$html .= '<div id="universe-content-'.$this->ID.'" class="tooltipUniverse">'.$this->_universeDescription.'</div>';
			}
		}
		$html .= '<ul>';

		return $html;
	}

	public function getFooter() {
		return '</ul><div></div></div>';
	}

	public function getSeparationColumn() {
	    return $this->separationColumn;
	}
}
?>
