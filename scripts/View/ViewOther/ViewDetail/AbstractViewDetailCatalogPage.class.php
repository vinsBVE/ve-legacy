<?php
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/View/ViewOther/ViewDetail/AbstractViewDetail.class.php');
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/Element/ElementUnit/ElementCatalogPage.class.php');
/**

 */
abstract class AbstractViewDetailCatalogPage extends AbstractViewDetail{

	protected $_companyId;
	protected $_catalogId;
	protected $_catalogName;
	protected $_pageId;
	protected $_rawText; //necessaire ? face à resume ?
	//protected $_resume;

	public function __construct($id, $l, $additionalData){
		$this->ID = $id;
		$this->_language = $l;
		$this->_companyId 	= $additionalData['_companyId'];
		$this->_catalogId 	= $additionalData['_catalogId'];
		$this->_pageId 		= $additionalData['_pageId'];

		if(isset($additionalData['_catalogName'])){
			$this->_catalogName = $additionalData['_catalogName'];
		} else {
			$catalog = Application::createObject('ElementCatalog', array($this->_catalogId, $this->_language));
			$this->_catalogName = $catalog->getTitle();
		}

		parent::__construct();
	}

	/**
	 * initialize attribute htmlcontent
	 */
	public function initHtmlContent(){
		Application::getPage()->getCSM()->registerScriptJquery();
		$js = '
				$("#toggleRecogTextDisplay")
					.click(
						function(){ $("#recognizedText").slideToggle("slow");}
					)
					.toggle(
						function(){ $("#toggleImg").attr("src", "/images_'.Application::getSiteId().'/2ai/moins.gif");},
						function(){ $("#toggleImg").attr("src", "/images_'.Application::getSiteId().'/2ai/plus.gif");}
					);
				$("#recognizedText").hide();
				$(window).resize(function(){$("#catalog").height($(window).height() - $("#premiereLigne").height() - 3);}).resize();

				$("#dialog").bind("dialogopen", function(event){
					if ( $("#catalogpdfframe").length!=0 ) {
						if($.browser.mozilla) $("#pdfiframe").css("height","0px");
						else $("#catalogpdfframe").hide();
					}
				});

				$("#dialog").bind("dialogclose", function(event){
					if ( $("#catalogpdfframe").length!=0 ) {
						if($.browser.mozilla) $("#pdfiframe").css("height","100%");
						else $("#catalogpdfframe").show();
					}
				});

		';
		$this->registerEndEval('toggleRecognizedText', $js, 'document');
		$urlPdf = $this->_companyId.'/'.$this->_catalogId.'_'.($this->_pageId ? $this->_pageId : '1').'.pdf';
		return false;
	}

	/**
	 * View needs datas and this methos is used to set up data with  Element or
	 * AdditionnalData.
	 */
	protected function getElementData(){
		$additionalData = array(	'_pageId'=>$this->_pageId,
									'_companyId'=>$this->_companyId);
		$ecp = Application::createObject('ElementCatalogPage', array($this->_catalogId, $this->_language, $additionalData));
		$this->_rawText = $ecp->_rawText;
		$this->_wordRefList = $ecp->_wordRefList;
		$this->_companyName = $ecp->_companyName;
		$this->urlPicture = LibUrl::getUrlCatalogPicture('b', $this->_companyId, $this->_catalogId, $this->_catalogName, $this->_pageId);

		if($this->_pageId == 1){
			$this->_altPdfImage = preg_replace("/\'/","&#39;", htmlentities($this->_catalogName. " - " .$this->_companyName, ENT_COMPAT, PROJECT_CHARSET));
		}
		else{
			$this->_altPdfImage = '';
		}
	}

	/**
	 * return an unique ID for each visual
	 */
	public function getUniqueID(){}

	public function includeCSS(){
		parent::includeCSS();
		Application::getPage()->getCSM()->registerCssFile('/scripts/View/ViewOther/ViewDetail/ViewDetailCatalogPage.tpl.css');
	}
	public function getRawText(){
		$additionalData = array(	'_pageId'=>$this->_pageId,
									'_companyId'=>$this->_companyId);
		$ecp = Application::createObject('ElementCatalogPage', array($this->_catalogId, $this->_language, $additionalData));
		return $ecp->_rawText;
	}
}
?>
