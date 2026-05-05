<?php
require_once(Application::getPathBeginning().'/scripts/View/ViewUnit/ViewUnitThumbnail/AbstractViewUnitThumbnail.class.php');

class ViewUnitThumbnailCompanyLogo extends AbstractViewUnitThumbnail{

	protected $companyId;
	protected $isIE6;
	
	public function __construct($id, $lang, $additionalData){
		$this->ID = 'ViewUnitThumbnailCompanyLogo_'.$id;
		$this->_language = $lang;
		$this->companyId = $id;
		$this->isIE6 = $additionalData['isIE6'];
		parent::__construct(array());
	}	
	
	protected function initHtmlContent() {
		$data = array('s' => $this->companyId);
		$url  = Application::getCurrentUrlTool()->getFullUrl('standListOtherProduct', $data, $this->_language);
				
		if($this->isIE6){
			return '<table class="logo-image" id="logo-image-ie6">
						<tr>
							<td class="logo-container">
								<a href="'.$url.'"><img src="'.$this->getSource().'" alt="" /></a>
							</td>
						</tr>
					</table>';
		}
		
		$html = '
			<div class="company-logo">
				<div class="left-part">
					<table class="logo-image">
						<tr>
							<td class="logo-container">
								<a href="'.$url.'"><img src="'.$this->getSource().'" alt="" /></a>
							</td>
						</tr>
					</table>					
					<div class="border-footer">
						<div class="left-border-footer"></div>							
						<div class="middle-border-footer"></div>
					</div>
				</div>
				<div class="right-border">
					<div class="border-shadow-upper"></div>
					<div class="border-shadow-middle"></div>
					<div class="right-border-footer"></div>
				</div>
			</div>	
			';
				
		return $html;
	}
	
	protected function getSource() {
		return LibUrl::getBaseUrl('img', $this->_language).'/logo-pp/'.'L'.$this->companyId.'.gif';
	}
	
	protected function includeJS(){
		parent::includeJS();
		$this->registerScriptJquery();
		$this->registerScriptFile(array(
			'/lib/jquery/plugins/jquery.hoverize.js',
			'/lib/jquery/plugins/jquery.hrefizer.js'
			)
		);

		$scriptHover = '
			$(".logo-image").hoverize({linkSelector:"a", defaultOverCssClass:"rolloverNoBorders"});
		';
		
		$this->registerEndEval('hover-comapany-logo', $scriptHover);
		$this->registerEndEval('hrefizer-comapany-logo', '$.hrefizer();');
	}
	
	protected function includeCSS() {
		parent::includeCSS();
		$this->registerCssFile('/scripts/View/ViewUnit/ViewUnitThumbnail/ViewUnitThumbnailCompanyLogo.tpl.css');
	}
}
?>