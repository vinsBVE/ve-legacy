<?php
require_once Application::getPathBeginning().'/scripts/View/ViewUnit/ViewUnitThumbnail/AbstractViewUnitThumbnail.class.php';

class ViewUnitThumbnailExhibition extends AbstractViewUnitThumbnail {

	protected $_id;
	protected $_text;
	protected $_dateStart;
	protected $_dateEnd	;
	protected $_city;
	protected $_country;
	protected $_stand;
	protected $_hall;

	public function __construct($id, $language, $additionalData){
		$this->ID = $id;
		$this->_language = $language;
		$this->_id = $additionalData['_id'];
		$this->_text = $additionalData['_text'];
		$this->_dateStart = $additionalData['_dateStart'];
		$this->_dateEnd = $additionalData['_dateEnd'];
		$this->_city = $additionalData['_city'];
		$this->_country = $additionalData['_country'];
		$this->_stand = $additionalData['_stand'];
		$this->_hall = $additionalData['_hall'];
		parent::__construct($additionalData);
	}

	protected function initHtmlContent() {
		$url = "#";
		return '
			<div class="ViewUnitThumbnailExhibition">
				<img src="'.$this->getSource().'" alt="" />
				<div class="title"><a href="'.$url.'">'.$this->_title.'</a></div>
				<div class="informations">
					'.$this->_dateStart.' '.$this->_dateEnd.'<br />
					'.$this->_city.' '.$this->_country.'
				</div>
				<div class="moreInfo">+ more info</div>
				<div class="location">'.$this->_hall.' '.$this->_stand.'</div>
				<div class="description">'.$this->_text.'</div>
				<div style="clear:both"></div>
			</div>
		';
	}

	protected function getSource() {
		$return = false;
		$si = Application::getSiteId();

		$file = Application::getPathBeginning() . "/images_" . $si . "/salon/salon-p/W" . $this->_id . ".gif";
		if(file_exists($file)){
			$url = "/images_" . $si . "/salon/salon-p/" . traitement_url($this->_title) . "-W" . $this->_id . ".gif";
			$return = "https://".make_url_site($this->_language,"img").$url;
		}
		return $return;
    }
}
?>