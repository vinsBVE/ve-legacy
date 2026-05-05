<?php
require_once ('/home/dirind/www/' . Application::getSiteName () . '/scripts/View/ViewOther/ViewFilter/AbstractViewFilter.class.php');
/**
 * @created 23-Oct-2009 12:19:12 AM
 */
class ViewFilterByExhibitor extends AbstractViewFilter {
	protected $exhibitors;
	/**
	 * View needs datas and this methos is used to set up data with  Element or
	 * AdditionnalData.
	 */
	protected function getElementData() {
		$this->categories = array (
			'33767' => array('name' => 'Kernel sistemi', 'count' => 10),
			'12165' => array('name' => 'Powerbox', 'count' => 60),
			'52889' => array('name' => 'AF Datalink', 'count'  => 20),
			'28633' => array('name' => 'Hydro-Space', 'count' => 20),
			'41193' => array('name' => 'Dino bags', 'count' => 90),
			'33401' => array('name' => 'LEADERWAY MACHINERY', 'count' => 1),
			'28797' => array('name' => 'Zippel', 'count' => 40));
		$this->selectedCat = '41193';
	}
	
	/**
	 * return an unique ID for each visual
	 */
	protected function getUniqueID() {
	}

	/**
	 * All calls to Client Script Manager  to include CSS files necessary to display
	 * the view.
	 * When overloading it is necessary to call parent method.
	 * @see AbstractView::includeCSS();
	 */
	protected function includeCSS() {
		parent::includeCSS();
		$this->registerCssFile ( '/scripts/View/ViewOther/ViewFilter/ViewFilterByCategory.css' );
	}
	
	/**
	 * initialize attribute htmlcontent
	 */
	protected function initHtmlContent() {
		$html = '
			<table class="filter-list-by">
				<thead><tr><th colspan="2">Répartition par société</th></tr></thead>
				<tfoot><tr><th colspan="2" class="dark-gray">Voir plus de résultat</th></tr></tfoot>
				<!-- a transformer en lien en javascript avec des "onclick" sur les tr -->
					<tbody>';
		foreach($this->categories as $id => $info) {
			$class = '';
			if($id == $this->selectedCat) {
				$class = 'current';
			}
			$html .= '<tr class="'.$class.'"><td class="text">'.$info['name'].'</td><td class="count">'.$info['count'].'</td></tr>';
		}
		$html .= '</tbody>
			</table>
		';
		return $html;
	}

}
?>
