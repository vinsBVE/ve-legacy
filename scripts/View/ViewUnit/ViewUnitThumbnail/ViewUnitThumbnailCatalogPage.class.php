<?php
require_once (Application::getPathBeginning().'/scripts/View/ViewUnit/ViewUnitThumbnail/AbstractViewUnitThumbnail.class.php');
require_once (Application::getPathBeginning().'/scripts/Element/ElementUnit/ElementCatalogPage.class.php');
require_once (Application::getPathBeginning().'/scripts/traitement_motcle.inc.php');
require_once (Application::getPathBeginning().'/restricted/lib/LibCataloguePDF.class.php');

class ViewUnitThumbnailCatalogPage extends AbstractViewUnitThumbnail {

	protected $_id;
	protected $_title;
	protected $_companyId;
	protected $_pages;
	protected $_pageToDisplay;
	protected $_idRegroup;
	protected $_date;
	protected $_extendedSentence;

	public function __construct($id, $language, $additionalData){
		$this->ID					= $id;
		$this->_language			= $language;
		$this->_id					= $additionalData['_id'];
		$this->_companyId			= $additionalData['_companyId'];
		$this->_companyName			= $additionalData['_companyName'];
		$this->_catalogTitle		= $additionalData['_catalogTitle'];
		$this->_pages				= $additionalData['_pages'];
		$this->_pageToDisplay		= $additionalData['_pageToDisplay'];
		$this->_extendedSentence	= $additionalData['_extendedSentence'];
		$this->_pageText			= LibCataloguePDF::getTextFileContent($this->_companyId, $this->_id, $this->_pageToDisplay);
		parent::__construct($additionalData);
	}


	protected function initHtmlContent() {
		$this->registerScriptFile('/lib/jquery/plugins/jquery.tipTip.js');
		$this->registerStartEval("ToolTipCatalogPage",' $(".toolTip").tipTip({maxWidth: "390px"});');
		$return = '';
		if($this->_pageToDisplay){
			$href = '/pdf/incat/'.traitement_url($this->_extendedSentence).'-'.$this->_companyId.'-'.$this->_id.($this->_pageToDisplay>1 ? '-_'.$this->_pageToDisplay : '').'.html';
			$return.= '
			<div class="thumbnail catalog-thumbnail">
				<table>
					<tr><td>
						<a target="_blank" rel="'.$href.'"><img class="picture toolTip" src="'.$this->getSource().'" alt="'.$this->_title.'"  title="'.LibString::getResume($this->_pageText, $this->_extendedSentence, 500, 'searchedWordInResume').'" /></a>
					</td></tr>
					<tr><td>'.Translate(379).' '.$this->_pageToDisplay.' </td></tr>
				</table>
			</div>';
		}
		else{
			$return.= '<div class="catalog-thumbnail"><br/><br/>...</div>';
		}
		return $return;
	}



	protected function getSource() {
		$return = false;
		$si = Application::getSiteId();
		$sn = Application::getSiteName();
		$file = "/home/dirind/www/".$sn."/pdf/repository_".$si."/".$this->_companyId."/".$this->_id."_".$this->_pageToDisplay.".jpg";
		if(file_exists($file)){
			$url = "/pdf/repository_".$si."/".$this->_companyId."/".traitement_url($this->_title)."-".$this->_id."_".$this->_pageToDisplay.".jpg";
			$return = "https://".make_url_site($this->_language,"img").$url;
		}
		return $return;
    }

	protected function includeCSS() {
		parent::includeCSS();
		$this->registerCssFile('/lib/jquery/plugins/jquery.tipTip.css');
		$this->registerCssFile('/scripts/View/ViewUnit/ViewUnitThumbnail/ViewUnitThumbnailCatalogPage.tpl.css');
	}

}
?>