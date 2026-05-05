<?php
require_once (Application::getPathBeginning().'/scripts/View/AbstractView.class.php');

class ViewCGV extends AbstractView {
	protected $pdf = false;

	public function __construct($l,$pdf=false){
		$this->pdf = $pdf;
		$this->_language = $l;
	}

	protected function getElementData() {}

	protected function initHtmlContent() {
		$mode = "";
		if($this->pdf){
			$mode = " pdf";
		}
		$html = '
			<div class="headerCGV'.$mode.'">'.Translate(1805,$this->_language).'</div>
			<table id="tableCGV"'.(empty($mode)?'':' class="'.$mode.'"').'>
				<tr>
					<td class="ArticleCGV'.$mode.'" rowspan="3">'.Translate(1806,$this->_language).' 1 - </td>
					<td class="lineTitleCGV'.$mode.'" colspan="2">'.Translate(1807,$this->_language).'</td>
				</tr>
				<tr>
					<td class="subArticleNumberCGV'.$mode.'">1-1</td>
					<td class="subArticleTextCGV'.$mode.'">'.Translate(1808,$this->_language).'</td>
				</tr>
				<tr>
					<td class="subArticleNumberCGV'.$mode.'">1-2</td>
					<td class="subArticleTextCGV'.$mode.'">'.Translate(1809,$this->_language).'</td>
				</tr>
				<tr>
					<td class="ArticleCGV'.$mode.'" rowspan="4">'.Translate(1806,$this->_language).' 2 - </td>
					<td class="lineTitleCGV'.$mode.'" colspan="2">'.Translate(1810,$this->_language).'</td>
				</tr>
				<tr>
					<td class="subArticleNumberCGV'.$mode.'">2-1</td>
					<td class="subArticleTextCGV'.$mode.'">'.Translate(1811,$this->_language).'</td>
				</tr>
				<tr>
					<td class="subArticleNumberCGV'.$mode.'">2-2</td>
					<td class="subArticleTextCGV'.$mode.'">'.Translate(1812,$this->_language).'</td>
				</tr>
				<tr>
					<td class="subArticleNumberCGV'.$mode.'">2-3</td>
					<td class="subArticleTextCGV'.$mode.'">'.Translate(1813,$this->_language).'</td>
				</tr>
				<tr>
					<td class="ArticleCGV'.$mode.'" rowspan="4">'.Translate(1806,$this->_language).' 3 - </td>
					<td class="lineTitleCGV'.$mode.'" colspan="2">'.Translate(1814,$this->_language).'</td>
				</tr>
				<tr>
					<td class="subArticleNumberCGV'.$mode.'">3-1</td>
					<td class="subArticleTextCGV'.$mode.'">'.Translate(1815,$this->_language).'</td>
				</tr>
				<tr>
					<td class="subArticleNumberCGV'.$mode.'">3-2</td>
					<td class="subArticleTextCGV'.$mode.'">'.Translate(1816,$this->_language).'</td>
				</tr>
				<tr>
					<td class="subArticleNumberCGV'.$mode.'">3-3</td>
					<td class="subArticleTextCGV'.$mode.'">'.Translate(1817,$this->_language).'</td>
				</tr>
				<tr>
					<td class="ArticleCGV'.$mode.'" rowspan="3">'.Translate(1806,$this->_language).' 4 - </td>
					<td class="lineTitleCGV'.$mode.'" colspan="2">'.Translate(1818,$this->_language).'</td>
				</tr>
				<tr>
					<td class="subArticleNumberCGV'.$mode.'">4-1</td>
					<td class="subArticleTextCGV'.$mode.'">'.Translate(1819,$this->_language).'</td>
				</tr>
				<tr>
					<td class="subArticleNumberCGV'.$mode.'">4-2</td>
			    	<td class="subArticleTextCGV'.$mode.'">'.Translate(1820,$this->_language).'</td>
				</tr>
				<tr>
					<td class="ArticleCGV'.$mode.'" rowspan="6">'.Translate(1806,$this->_language).' 5 - </td>
					<td class="lineTitleCGV'.$mode.'" colspan="2">'.Translate(1821,$this->_language).'</td>
				</tr>
				<tr>
					<td class="subArticleNumberCGV'.$mode.'">5-1</td>
					<td class="subArticleTextCGV'.$mode.'">'.Translate(1822,$this->_language).'</td>
				</tr>
				<tr>
					<td class="subArticleNumberCGV'.$mode.'">5-2</td>
					<td class="subArticleTextCGV'.$mode.'">'.Translate(1823,$this->_language).'</td>
				</tr>
				<tr>
					<td class="subArticleNumberCGV'.$mode.'">5-3</td>
					<td class="subArticleTextCGV'.$mode.'">'.Translate(1824,$this->_language).'</td>
				</tr>
				<tr>
					<td class="subArticleNumberCGV'.$mode.'">5-4</td>
					<td class="subArticleTextCGV'.$mode.'">'.Translate(2756,$this->_language).'</td>
				</tr>
				<tr>
					<td class="subArticleNumberCGV'.$mode.'">5-5</td>
					<td class="subArticleTextCGV'.$mode.'">'.Translate(2757,$this->_language).'</td>
				</tr>
				<tr>
					<td class="ArticleCGV'.$mode.'" rowspan="3">'.Translate(1806,$this->_language).' 6 - </td>
					<td class="lineTitleCGV'.$mode.'" colspan="2">'.Translate(1825,$this->_language).'</td>
				</tr>
				<tr>
					<td class="subArticleNumberCGV'.$mode.'">6-1</td>
					<td class="subArticleTextCGV'.$mode.'">'.Translate(1826,$this->_language).'</td>
				</tr>
				<tr>
					<td class="subArticleNumberCGV'.$mode.'">6-2</td>
					<td class="subArticleTextCGV'.$mode.'">'.Translate(1827,$this->_language).'</td>
				</tr>
				<tr>
					<td class="ArticleCGV'.$mode.'" rowspan="3">'.Translate(1806,$this->_language).' 7 - </td>
					<td class="lineTitleCGV'.$mode.'" colspan="2">'.Translate(1828,$this->_language).'</td>
				</tr>
				<tr>
					<td class="subArticleNumberCGV'.$mode.'">7-1</td>
					<td class="subArticleTextCGV'.$mode.'">'.Translate(1829,$this->_language).'</td>
				</tr>
				<tr>
					<td class="subArticleNumberCGV'.$mode.'">7-2</td>
					<td class="subArticleTextCGV'.$mode.'">'.Translate(1830,$this->_language).'</td>
				</tr>
			</table>
			<br/><br/>
			<div class="footerCGV">
			    '.Translate(1574,$this->_language).'
			</div>
			<br/>
		';
		return $html;
	}

	protected function includeCSS() {
		parent::includeCSS();
		$this->registerCssFile('/scripts/View/ViewOther/ViewCGV.tpl.css');
	}

}
?>