<?php
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/View/AbstractView.class.php');
/*
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/Element/ElementUnit/ElementCatalog.class.php');
require_once ('/home/dirind/www/'.Application::getSiteName().'/scripts/Element/ElementUnit/ElementCompany.class.php');
require_once ('/home/dirind/www/'.Application::getSiteName().'/restricted/lib/LibUrl.class.php');
*/
/**
 * @created 15-Oct-2009 3:15:41 PM
 */
class AbstractViewSearchBar extends AbstractView {

	public $ID;
	public $_language;

	protected $name;
	protected $defaultText;
	protected $actionImage;
	protected $actionText;
	protected $keyword= '';
	protected $keywordMarker = '§§¤¤searchedWords¤¤§§';
	protected $generateUrlBase;
	protected $generateUrlFormat;

	public function __construct($id, $language, $additionalData){
		$this->ID = preg_replace('/[^a-zA-Z0-9]/', '', $id);
		$this->_language = $language;
		$this->name = $additionalData['name'];
		$this->defaultText = $additionalData['defaultText'];
		$this->actionText = $additionalData['actionText'];
		$this->actionImage = $additionalData['actionImage'] ? $additionalData['actionImage'] : '/images_'.Application::getSiteId().'/layout/header-search.gif';
		$this->keyword = $additionalData['keyword'] ? $additionalData['keyword'] : '';
		if(empty($this->keyword)) $this->keyword = $this->defaultText;
		parent::__construct();
	}

	protected function initHtmlContent() {
		$html = '
			<div class="searchBar">
				<input type="text" id="'.$this->ID.'" value="'.$this->keyword.'"  name="'.$this->name.'" class="inputText" />
				<div id="actionDiv'.$this->ID.'" class="actionDiv"   ></div>
				<img id="img'.$this->ID.'" src="/images_'.Application::getSiteId().'/2ai/wait24trans.gif" alt=""/>
			</div>';
		return $html;
	}


	protected function includeJS(){
		parent::includeJS();
		$this->registerScriptFile('/lib/jquery/plugins/jquery.searchEngine.js'); //pour la fonction cleanWord

		$this->registerEndEval('AbstractViewSearchBar_Events', '
		$(
			function () {

				//events
				$("#'.$this->ID.'")
					.css({color:"#555659", "font-style":"normal"})
					.keypress(function(e){if(e.keyCode=="13") {SearchingImg(); UrlRecherche();}});

				$("#actionDiv'.$this->ID.'")
					.bind("click", SearchingImg)
					.bind("click", UrlRecherche);

				$("#'.$this->ID.'")
					.bind("click",	function(){
										if($("#'.$this->ID.'").val()=="'.$this->defaultText.'"){
											$(this).css({color:"#555659", "font-style":"normal"});
											$(this).val("");
										}
									});

				//initialisation
				$("#img'.$this->ID.'").hide();
				if($("#'.$this->ID.'").val()=="'.$this->defaultText.'") $("#'.$this->ID.'").css({});
			}
		);

		function SearchingImg(){
			var motRecherche = $("#'.$this->ID.'").val();
			if(motRecherche !="'.$this->defaultText.'"){
				var motNettoye = SEARCH_ENGINE.cleanWord(motRecherche, "'.$this->_language.'");
				if(motNettoye.length){
					$("#img'.$this->ID.'").fadeIn(600);
				}
			}
		}
		// Renvoi sur la page de recherche après traitment
		// des mots clefs qui ont été saisis dans le formulaire
		function UrlRecherche( ) {
			var motRecherche = $("#'.$this->ID.'").val();
			if(motRecherche !="'.$this->defaultText.'"){
				var motNettoye = SEARCH_ENGINE.cleanWord(motRecherche, "'.$this->_language.'");
				$("#'.$this->ID.'").val(motNettoye);
				if(motNettoye.length){
					while(motNettoye.indexOf( " " )>=0){motNettoye = motNettoye.replace(" ","-");}
					var url = "'.$this->generateUrlFormat.'";
					url = url.replace("'.$this->keywordMarker.'", motNettoye);
					document.location = url;
				}
			}
		}');
	}

	protected function getElementData(){}

	protected function getUniqueID() {} //TODO

}
?>
