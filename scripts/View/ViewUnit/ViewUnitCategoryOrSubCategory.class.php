<?php
require_once ('/home/dirind/www/' . Application::getSiteName () . '/scripts/View/ViewUnit/AbstractViewUnit.class.php');
/**
 * used with list of category and sub category
 * @created 15-Oct-2009 3:31:08 PM
 */
class ViewUnitCategoryOrSubCategory extends AbstractViewUnit {
	/**
	 * Name of category or subcategory
	 */
	protected $name='';
	/**
	 * List of sub results (sub category with category and products with sub category)
	 */
	protected $subResultsList='';
	/**
	 * url of decorative picture
	 */
	protected $imgurl='';

	/**
	 * View needs datas and this methos is used to set up data with  Element or
	 * AdditionnalData.
	 */
	protected function getElementData() {
		$this->name = "Logistique - Manutention Securitea";
		$this->subResultsList = array ("Manutention,Levage,Convoyage" => 72, "Stockage,Emballage,Marquage" => 25, "Strahlungsmesagegerate:Radiometer,Pyranometer,Magnetometer" => 18 );
		$this->imgurl = "http://p13.freep.cn/p.aspx?u=v20_p13_p_0911041845437920_0.png";
	
	}
	
	/**
	 * initialize attribute htmlcontent
	 */
	protected function initHtmlContent() {
		$html = '
		<table class="container">
			<tr>
			 	<th colspan="3" align="left"><div class="label"> ' . $this->name . '</div></th>
			</tr>
			<tr>
				<td><img class= "img" src="' . $this->imgurl . '" alt=""/></td>
				<td>
					<div class="list">';
		foreach ( $this->subResultsList as $name => $number ) {
			$html .= '
						<hr class="line" />
						<div class="pos_right">' . $number . '</div><div class="pos_left" >' . $name . '</div>';
		}
		$html .= '
						<hr class="line"  size="2" />
					</div>
				</td>
			</tr>
		</table>';
		return $html;
	}
	
	/**
	 * All calls to Client Script Manager  to include CSS files necessary to display the view.
	 */
	protected function includeCSS() {
		parent::includeCSS();
	    $this->registerCssFile('/scripts/View/ViewUnit/ViewUnitCategoryOrSubCategory.css');
	}
}
?>