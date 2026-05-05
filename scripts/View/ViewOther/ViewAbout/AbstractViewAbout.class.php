<?php
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/View/AbstractView.class.php');

class AbstractViewAbout extends AbstractView {
	
	protected $tabNames = array();
	protected $tabUrls = array();
	protected $currentTab = false;
	
	public function __construct($l, $additionalData=false){
		$this->_language = $l;
		if($additionalData && isset($additionalData['currentTab'])) $this->currentTab = $additionalData['currentTab'];
	}
	/**
	 * 
	 */
	protected function getElementData() {
		$this->tabNames = 	array(	
			'Concept'		=>Translate(1111),
			'Advertising'	=>Translate(1112),
			'Contact'		=>Translate(60)
		);
		$this->tabUrls = 	array(
			'Concept'		=> Application::getCurrentUrlTool()->getFullUrl('about',array($this->_language,array('currentTab'=>'Concept'))),
			'Advertising'	=> Application::getCurrentUrlTool()->getFullUrl('about1',array($this->_language,array('currentTab'=>'Advertising'))),
			'Contact'		=> Application::getCurrentUrlTool()->getFullUrl('about2',array($this->_language,array('currentTab'=>'Contact')))
		);
		
	}

	/**
	 * 
	 */
	protected function initHtmlContent() {
		$tabConcept = '
			<li id="onglet_1" '.($this->currentTab=='Concept' ? 'class="current"' : 'class="other"').'>
				<a href="'.$this->tabUrls['Concept'].'">'.$this->tabNames['Concept'].'</a>
				<span>&nbsp;</span>
			</li>';
		$tabAdvertising = '
			<li id="onglet_2" '.($this->currentTab=='Advertising' ? 'class="current"' : 'class="other"').'>
				<a href="'.$this->tabUrls['Advertising'].'">'.$this->tabNames['Advertising'].'</a>
				<span>&nbsp;</span>
			</li>';
		$tabContact = '
			<li id="onglet_3" '.($this->currentTab=='Contact' ? 'class="current"' : 'class="other"').'>
				<a href="'.$this->tabUrls['Contact'].'">'.$this->tabNames['Contact'].'</a>
				<span>&nbsp;</span>
			</li>';
		
		$imgUrl = LibUrl::getBaseUrl('img',$this->_language).'/2ai/logo-about.gif'; 
		$html = '
		<div id="about">
			<img src="'.$imgUrl.'" alt="" />
			<table style="width:800px;" border="0" align="center" cellspacing="15" cellpadding="5">
				<tr>
					<td align="center">
						<div id="onglets">
							<ul id="liste_onglets">
								'.$tabConcept.'
								'.$tabAdvertising.'
								'.$tabContact.'
							</ul>
							<div id="toit_bis"></div>
							<div id="main_bis" style="text-align:center">	
								<div id="contenu"><br />
								'.$this->displayAboutContent().'
								</div><!-- contenu -->
							</div><!-- main -->
							<div id="bas_bis"></div>
						</div><!-- onglets -->
					</td>
				</tr>
			</table>
		</div><!-- about -->
		';
		
		return $html;
	}
	
	protected function includeCSS() {
		parent::includeCSS();
		$this->registerCssFile('/scripts/css/onglet.tpl.css');
		$this->registerCssFile('/scripts/View/ViewOther/ViewAbout/AbstractViewAbout.tpl.css');
 
	}
}