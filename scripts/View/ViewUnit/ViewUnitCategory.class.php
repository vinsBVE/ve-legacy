<?php
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/View/ViewUnit/AbstractViewUnit.class.php');
/**
 * used with list of category and sub category
 * @created 15-Oct-2009 3:31:08 PM
 */
class ViewUnitCategory extends AbstractViewUnit {
	/**
	 * View needs datas and this methos is used to set up data with  Element or
	 * AdditionnalData.
	 */
	protected function getElementData() {
		$this->name ="Automobili Lamborghini S.p.A";
		$this->subCats = array(
							"sub1" =>1,
							"Sub2" =>2,
							"sub3" =>3,
							"Sub4" =>4,
							"sub5" =>5,
							"Sub6" =>8
						);
		$this ->imgurl = "http://www.carsc2c.com/uploadfile/product/20081030165045.jpg";
		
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
		
		$data = $this->getElementData();	
		
		$html = '
		<table border=1>
		<tr>
		 	<th colspan="3" align="left">'.$this->name.'</th>
		</tr>
		<tr>
			<td><img src="'.$this ->imgurl.'"/></td>
			<td><div class="container">';
				foreach($this->subCats as $name=>$number ){
				$html .='<hr width="300"  size="2" />';	
				$html .='<div class="pos_right">'.$number.'</div><div class="pos_left" >'.$name.'</div>' ;
				}
				$html .='
			</div></td>
			</tr></table>';
		
		return $html;
	}
	
		
	/**
	 * All calls to Client Script Manager  to include CSS files necessary to display
	 * the view.
	 * When overloading it is necessary to call parent method.
	 * @see AbstractView::includeCSS();
	 */
	protected function includeCSS() {
		parent::includeCSS();
	    $this->registerCssFile('/scripts/View/ViewUnit/ViewUnitCategory.css');
	}
}
?>