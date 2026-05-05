<?php


require_once(Application::getPathBeginning().'/scripts/View/ViewList/AbstractViewList.class.php');

class ViewListPagePart extends AbstractViewList {

	/**
	 * @var string
	 */
	protected $_pagePart;
	public $pageTitle;
	public $pageSubTitle;
	public $pageDescription;
	/**
	 * @var int
	 */
	protected $_firstOffsetBackUp = 0;


	public function __construct($pagePart, $language, $page){
		$this->_pagePart = $pagePart;
		$this->_language = $language;

		require_once(Application::getPathBeginning().'/scripts/Element/ElementList/ElementListPagePart.class.php');
		$elementListPagePart = new ElementListPagePart($this->_pagePart, $this->_language);
		$this->pageTitle = $elementListPagePart->Title;
		$this->pageSubTitle = $elementListPagePart->SubTitle;
		$this->pageDescription = $elementListPagePart->Description;

		parent::__construct();
	}

	protected function getElementData() {
		require_once(Application::getPathBeginning().'/scripts/Element/ElementList/ElementListPagePart.class.php');
		$elementListPagePart = new ElementListPagePart($this->_pagePart, $this->_language);
		$this->elementData = $elementListPagePart->getDataList();
	}

	public function getSubView($listArgs){
		$listParams['NOM'] = 'ElementKwRef';
		$listParams['ID'] = $listArgs['IDKWRef'];
		$listParams['LG'] = $this->_language;
		$listParams['ARGS'] = array($listArgs['IDKWRef'], $this->_language);

		require_once(Application::getPathBeginning().'/scripts/VisuelListeSocieteEnLiensAbsolus.class.php');
		$visuelListeSocieteEnLiensAbsolus = new VisuelListeSocieteEnLiensAbsolus($listParams);

		$kwRefTreated = traitement_url(traitement_motcle($listArgs['Sing'],$this->_language,true,true,false,true));
		$linkRef = Application::getCurrentUrlTool()->getFullUrl('recherche_kwref',array('MotCle' => $kwRefTreated));

		$html = str_replace(array('#lien#'),array($linkRef),$visuelListeSocieteEnLiensAbsolus->innerHTML);

		return $html;
	}

	public function getHeader() {
		return '
		<table class="kwref-list">';
	}

	public function getFooter() {
		require_once (Application::getPathBeginning().'/scripts/View/ViewOther/ViewPagination/ViewPaginationNumeric.class.php');
		$viewPaginationNumeric = Application::createObject('ViewPaginationNumeric',array($this->_getMaxElementToDisplayPerPage(),$this->getTotalElementCount(),$this->_firstOffsetBackUp,'pagepart',array('Lettre' => $this->_pagePart)));

		return '
					</table>
					<div class="pagination-wrapper">
						'.$viewPaginationNumeric->getRenderedContent().'
					</div>';
	}

	protected function includeCSS(){
		parent::includeCSS();
		$this->registerCssFile('/scripts/View/ViewList/ViewListKwRef.tpl.css');
	}

	protected function includeJS(){
		parent::includeJS();
		$this->registerScriptFile('/scripts/View/ViewList/ViewListKwRef.js');
	}

}


?>