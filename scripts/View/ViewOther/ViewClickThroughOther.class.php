<?php
/**
 * As ViewClickThrough, but with a different process on clickthrough
 * This class is meant to display either images or text links that lead to opening a jquery popup div
 * containing an identification form, or redirecting the visitor to a pre-defined URL
 */
require_once Application::getPathBeginning() . '/scripts/View/AbstractView.class.php';
require_once Application::getPathBeginning() . '/scripts/Element/ElementUnit/ElementExhibition.class.php';
require_once Application::getPathBeginning() . '/ve_ng/ve-commons/configs/enums/RequestSourceTypeEnum.class.php';


class ViewClickThroughOther extends AbstractView {
	/**
	 * ID of company on that we call click through
	 */
	protected $_companyId = 0;
	/**
	 * Type of source (EXHIBITION for this moment)
	 */
	protected $_sourceType;
	/**
	 * ID of source
	 */
	protected $_sourceId;
	/**
	 * object company
	 */
	protected $_objCompany;
	/**
	 * optionnal link ?
	 */
	protected $_link = "";

        /**
         * Array
         */
        protected $_script = array();

	/**
	 * @param int $companyId company's id
	 * @param string $language language for text translation
	 * @param string $sourceType "EXHIBITION"
	 */
    public function __construct($companyId,$language,$sourceType,$sourceID="", $link = "") {
		$this->_companyId = $companyId;
		$this->_language = $language;
		$this->_sourceType = $sourceType;
		$this->_sourceId = $sourceID;
		$this->_link = $link;
    }
	/**
	 * View needs datas and this methos is used to set up data with  Element or
	 * AdditionnalData.
	 */
	protected function getElementData() {
		$this->_objCompany 	= Application::createObject("ElementCompany", array($this->_companyId, $this->_language));
	}
	/**
	 * initialize attribute htmlcontent
	 */
	public function initHtmlContent() {
        $html='';
            if ($this->_sourceType == "EXHIBITION" || $this->_sourceType == "LOGOEXHIBITION") {
                $exhibObj = new ElementExhibition($this->_sourceId, $this->_language);
                $data = array(
                    "action"      => "click-through",
                    "elementType" => Application::getViewedContentTypeByKey('Exhibition'),
                    "elementId"   => $this->_sourceId,
                    "sourceID"    => $this->_sourceId,
                    "sourceType"  => RequestSourceTypeEnum::EXHIBITION,
                    "companyId"   => $this->_companyId,
                    "link"        => $exhibObj->getWebLink(),
                    "pageTypeId"  => Application::getCurrentPageTypeId()
                );
                $jsonData = json_encode($data);
                $id = $this->_sourceType . '_' . $this->_sourceId . '_' . $this->_companyId;
                if ($this->_sourceType == "EXHIBITION") {
                        $html='<a id="' . $id . '">
                                    <img class="moreinformation" src="https://'.make_url_site($this->_language,"IMG").'/images_'.Application::getSiteId().'/layout/more.gif" alt="" />
                                    '.Translate(1081, $this->_language).'
                                </a>';

                         $html .= '<script type="text/javascript">
                                    $("#' . $id . '").click(function(){
                                        trackEvent("Exhibition", "ClickThroughExhibition", "Go To Exhibition Area");
                                        jsonData = ' . $jsonData . ';
                                        link = jsonData.link;
                                        jsonData.link = encodeURIComponent(jsonData.link);
                                        window.open(link);
                                        $.ajax({
                                            url: "/click-through.json",
                                            type: "GET",
                                            data: "data=" + JSON.stringify(jsonData) + "&debug=" + statcoDebug,
                                            dataType: "json",
                                            success: function(data){
                                                debugStatco("debug-bar-info-webservice-clickthrough", data.content);
                                            },
                                            error: function(data) {
                                            }
                                        });
                                        return false;
                                    });
                                </script>
                        ';
                }

                if ($this->_sourceType == "LOGOEXHIBITION") {
                    $html  = '<a id="' . $id . '" >
                                <img src="' . LibUrl::getUrlExhibitionPicture('p', $this->_sourceId, $exhibObj->getName()) . '" alt="'.$exhibObj->getName().'" />
                             </a>';
                    $html .= '<script type="text/javascript">
                                $("#' . $id . '").click(function(){
                                    trackEvent("Exhibition", "ClickThroughExhibition", "Go To Exhibition Area");
                                    jsonData = ' . $jsonData . ';
                                    link = "' . $exhibObj->getWebLink() . '"
                                    window.open(link);
                                    $.ajax({
                                        url: "/click-through.json",
                                        type: "GET",
                                        data: "data=" + JSON.stringify(jsonData) + "&debug=" + statcoDebug,
                                        dataType: "json",
                                        success: function(data){
                                            debugStatco("debug-bar-info-webservice-clickthrough", data.content);
                                        },
                                        error: function(data) {
                                        }
                                    });
                                    return false;
                                });
                            </script>
                            ';
                }
            }

            return $html;
	}
	/**
	 * All calls to Client Script Manager  to include CSS files necessary to display
	 * the view.
	 * When overloading it is necessary to call parent method.
	 * @see AbstractView::includeCSS();
	 */
	protected function includeCSS() {
		parent::includeCSS();
	}
	/**
	 * All calls to Client Script Manager  to include JS files necessary to display
	 * the view.
	 * When overloading it is necessary to call parent method.
	 * @see AbstractView::includeJS();
	 */
	protected function includeJS(){
		parent::includeJS();
		$this->registerScriptJquery();

		$doRequestLogging = (LibVisiteur::isGoogleAnalyticsVisitor() && ApplicationConst::$doRequestLogs);
		if($doRequestLogging){
			$this->registerHeadVarRow('HeadGlobalJsVar_sourceDisplayed', 'EXHIBITION', '1');
			$this->registerHeadVarRow('HeadGlobalJsVar_sourceDisplayed', 'ConnectionKey', $this->_companyId.'-'.$this->_sourceId);
			$this->registerHeadVarRow('HeadGlobalJsVar_exhibitionList', $this->_sourceId, '');
		}
	}
}
?>