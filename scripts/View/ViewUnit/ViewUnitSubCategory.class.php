<?php
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/View/ViewUnit/ViewUnitCategory.class.php');

class ViewUnitSubCategory extends ViewUnitCategory {
	
	protected function initHtmlContent() {
		
		$data = $this->getElementData();	
		
		$html = '
		<table border=1>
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
}
?>