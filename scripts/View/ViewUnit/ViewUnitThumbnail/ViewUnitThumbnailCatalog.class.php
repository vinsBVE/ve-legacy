<?php
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/View/ViewUnit/ViewUnitThumbnail/AbstractViewUnitThumbnail.class.php');
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/traitement_motcle.inc.php');

class ViewUnitThumbnailCatalog extends AbstractViewUnitThumbnail {

//from AbstractViewUnitThumbnail
//	protected $source;
//	protected $_title;
//	protected $logo;
	protected $_id;
	protected $_title;
	protected $_companyId;
	protected $_pages;
	protected $_pageCouv;
	protected $_idRegroup;
	protected $_date;
	protected $_companyLanguage;




	public function __construct($id, $language, $additionalData){
		$this->ID = $id;
		$this->_language = $language;
		$this->_id = $additionalData['_id'];
		$this->_companyId = $additionalData['_companyId'];
		$this->_companyName = $additionalData['_companyName'];
		$this->_pages = $additionalData['_pages'];
		$this->_pageCouv = $additionalData['_pageCover'];
		$this->_idRegroup = $additionalData['_idRegroup'];
		$this->_date = $additionalData['_date'];
		$this->_companyLanguage = $additionalData['_pdfLanguage'];
		parent::__construct($additionalData);
	}

	protected function initHtmlContent() {
		$args = array(
						'NomSociete' => $this->_companyName,
						'NomProduit' => $this->_title,
						's'			 => $this->_companyId,
						'IDProduit'	 => $this->_id,
                                                'language' => $this->_companyLanguage,
				);
		$url = Application::getCurrentUrlTool()->getFullUrl('pageCatalog', $args);
                if (Application::getLanguage() == $this->_companyLanguage) {
                    $urlAttr = ' href= "'. $url .'" ';
                } else {
                    $urlAttr = ' rel= "'. $url .'" ';
                }

		return '
			<div class="thumbnail catalog-thumbnail">
				<table>
					<tr style="vertical-align:top">
						<td><img  class="picture" src="'.$this->getSource().'" alt="'.$this->_title.'" /></td>
						<td>
							<p><a '. $urlAttr .'><span>'.$this->_title.'</span></a></p>
							<p class="dark-gray">('.$this->_pages.' '.($this->_pages==1?Translate(379):Translate(653)).')</p>
							<p><img src="/images_'.Application::getSiteId().'/layout/flag-'.strtolower($this->_companyLanguage).'.gif" alt="" /></p>
						</td>
					</tr>
				</table>
			</div>
		';
	}

	protected function getSource() {
		return LibUrl::getUrlCatalogPicture('p', $this->_companyId, $this->_id, $this->_title, $this->_pageCouv);
    }

	protected function includeCSS() {
		parent::includeCSS();
		$this->registerCssFile('/scripts/View/ViewUnit/ViewUnitThumbnail/ViewUnitThumbnailCatalog.tpl.css');
	}

	protected function includeJS(){
		parent::includeJS();
		$this->registerScriptJquery();
		$this->registerScriptFile(array(
			'/lib/jquery/plugins/jquery.formManipulator.js',
			'/lib/jquery/plugins/jquery.hoverize.js',
			'/lib/jquery/plugins/jquery.hrefizer.js'
			)
		);

		$scriptHover = '
			$(".subview-td").hoverize({linkSelector:"a", defaultOverCssClass:"rolloverNoBorders"});
		';

		$this->registerEndEval('hover-catalog-thumbnail-entry', $scriptHover);
		$this->registerEndEval('hrefizer-catalog-thumbnail-entry', '$.hrefizer();');

	}
}
?>