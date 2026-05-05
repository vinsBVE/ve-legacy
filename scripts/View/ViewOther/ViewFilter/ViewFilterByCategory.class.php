<?php
require_once ('/home/dirind/www/' . Application::getSiteName () . '/scripts/View/ViewOther/ViewFilter/AbstractViewFilter.class.php');
/**
 * @created 23-Oct-2009 12:38:12 AM
 */
class ViewFilterByCategory extends AbstractViewFilter {
	
	protected $categories;
	protected $selectedCat;
	/**
	 * View needs datas and this methos is used to set up data with  Element or
	 * AdditionnalData.
	 */
	protected function getElementData() {
		$this->categories = array (
			'A' => array('label' => 'Pompes, Compresseurs', 'count' => 10),
			'AD' => array('label' => 'Electricité : Alimentations, Générateurs, Transformateurs...', 'count' => 60),
			'AB' => array('label' => 'Manutention, Levage, Convoyage', 'count' => 20),
			'Z' => array('label' => 'cat Z', 'count' => 20),
			'DF' => array('label' => 'Cat DF', 'count' => 90),
			'G' => array('label' => 'Cat G', 'count' => 1),
			'BD' => array('label' => 'Cat BD', 'count' => 40));
		$this->selectedCat = 'AB';
	}
	
	/**
	 * return an unique ID for each visual
	 */
	protected function getUniqueID() {
	}
	
	/**
	 * initialize attribute htmlcontent
	 */
	protected function initHtmlContent() {
		$html = '
			<table class="filter-list-by">
				<thead><tr><th colspan="2">Répartition par catégories</th></tr></thead>
				<tfoot><tr><th colspan="2" class="dark-gray">Voir plus de résultat</th></tr></tfoot>
				<!-- a transformer en lien en javascript avec des "onclick" sur les tr -->
					<tbody>';
		foreach($this->categories as $id => $info) {
			$class = '';
			if($id == $this->selectedCat) {
				$class = 'current';
			}
			$html .= '<tr class="'.$class.'"><td class="text">'.$info['label'].'</td><td class="count">'.$info['count'].'</td></tr>';
		}
		$html .= '</tbody>
			</table>
		';
		return $html;
	}
}
?>
