<?php
/**
 * Created on 17/03/2010
 * Author: Pascal Bancel
 * This class is meant to display either images or text links that lead to opening a jquery popup div
 * containing an identification form, or redirecting the visitor to a pre-defined URL
 */
require_once (Application::getPathBeginning().'/scripts/View/AbstractView.class.php');
require_once (Application::getPathBeginning().'/scripts/Permissions/Permissions.class.php');
require_once (Application::getPathBeginning().'/scripts/Element/ElementUnit/ElementCompany.class.php');
require_once (Application::getPathBeginning().'/scripts/Element/ElementUnit/ElementProduct.class.php');

class ViewClickThrough extends AbstractView {

	protected $_companyId = 0;
	protected $_sourceType;
	protected $_origin;
	protected $_sourceID;
	protected $_link = "";
    private   $_script = array();

    /**
     * Bean des données de la société du produit.
     *
     * @var ShortCompanyBean
     */
    protected $_shortCompanyBean;

	/**
	 * @param int $companyId company's id
	 * @param string $language language for text translation
	 * @param string $sourceType "PRODUCT","PRESS","SALON","LOGO","WEBSITE"
	 */
    public function __construct(ShortCompanyBean $shortCompanyBean, $language, $sourceType, $origin, $sourceID = "", $link = "", $discreetLabel = false) {
		$this->_companyId = $shortCompanyBean->getId();
		$this->_language = $language;
		$this->_sourceType = $sourceType;
		$this->_origin = $origin;
		$this->_sourceID = $sourceID;
		$this->_link = $link;
		$this->_discreetLabel = $discreetLabel;
        $this->_shortCompanyBean = $shortCompanyBean;
    }

    protected function getTypeClickThrough($sourceType){
    	switch($sourceType) {
    		case "PRODUCT"	:
                $typeClickThrough = 'MoreSpec';
                break;
    		case "LOGO"		:
                $typeClickThrough = 'Logo';
                break;
    		case "WEBSITE"	:
                $typeClickThrough = 'Website';
            break;
            default:
                $typeClickThrough = 'Website';
    	}

        return $typeClickThrough;
    }

	/**
	 * View needs datas and this methos is used to set up data with  Element or
	 * AdditionnalData.
	 */
	protected function getElementData() {
		return $this->_shortCompanyBean;
	}

	/**
	 * initialize attribute htmlcontent
	 */
	public function initHtmlContent() {
	    $html='';
		switch($this->_sourceType) {
			case "PRODUCT":
				$productObj = Application::createObject("ElementProduct", array($this->_sourceID, $this->_language));
				$redirectionLink = str_replace('\'', '', $productObj->getLinkMoreInformationProduct());
                                if ($redirectionLink!==false) {
                                    $data = array(
                                        "action"      => "click-through",
                                        "elementType" => Application::getViewedContentTypeByKey('Product'),
                                        "elementId"   => $this->_sourceID,
                                        "companyId"   => $this->_companyId,
                                        "pageTypeId"  => Application::getCurrentPageTypeId()
                                    );
                                    $jsonData = json_encode($data);
                                    $id = sha1($jsonData);
                                    $html='<a href="' . $redirectionLink . '" id="' . $id . '" class="clickThroughLink">'.Translate(52,$this->_language).'</a>';

                                    $this->_script[] = '
                                         clickThrough(\'' .$id . '\',\'' . $jsonData . '\',\'' .WebContextManagerImpl::getSiteLabel(). '\', false, \'' . $this->_origin. '\', \'' . 'ClickThrough'.$this->getTypeClickThrough($this->_sourceType). '\');
                                    ';
                                }else{
                                    $html='';
                                }

			break;
			case "LOGO":
				$companyName = $this->_shortCompanyBean->getName();
				$logo = '<img src="'.LibUrl::getUrlCompanyLogo('p', $this->_companyId).'" alt="'.$companyName.' logo" />';
                                $redirectionLink = str_replace('\'', '', $this->_shortCompanyBean->getWebSiteAdress());
                                $this->_sourceID = $this->_companyId;
				if(Permissions::getPermission('SHOW_LINK_IN_HREF', $this->_shortCompanyBean->getCommercialStatus())){
                                    $data = array(
                                        "action"      => "click-through",
                                        "elementType" => Application::getViewedContentTypeByKey('Logo'),
                                        "elementId"   => $this->_companyId,
                                        "companyId"   => $this->_companyId,
                                        "pageTypeId"  => Application::getCurrentPageTypeId()
                                    );
                                    $jsonData = json_encode($data);
                                    $id = sha1($jsonData . 'LOGO');
                                    $html='<a  id="' . $id . '" rel="'.LibUrl::getJsUrl($redirectionLink).'" class="link-cursor" target="_blank">'.$logo.'</a>';

                                    $this->_script[] = '
                                        clickThrough(\'' .$id . '\',\'' . $jsonData . '\',\'' .WebContextManagerImpl::getSiteLabel(). '\',false, \'' . $this->_origin. '\', \'' . 'ClickThrough'.$this->getTypeClickThrough($this->_sourceType). '\');
                                        ';
				} else {
                                    $data = array(
                                        "action"      => "click-through",
                                        "elementType" => Application::getViewedContentTypeByKey('Logo'),
                                        "elementId"   => $this->_companyId,
                                        "companyId"   => $this->_companyId,
                                        "pageTypeId"  => Application::getCurrentPageTypeId()
                                    );
                                    $jsonData = json_encode($data);
                                    $id = sha1($jsonData . 'LOGO');
                                    $html='<a id="' . $id . '" class="clickThroughLink">'.$logo.'</a>';

                                    $this->_script[] = '
                                             clickThrough(\'' .$id . '\',\'' . $jsonData . '\',\'' .WebContextManagerImpl::getSiteLabel(). '\', \'' . $redirectionLink . '\', \'' . $this->_origin. '\', \'' . 'ClickThrough'.$this->getTypeClickThrough($this->_sourceType). '\');
                                        ';
				}
			break;
			case "WEBSITE":
				$html = '';
				$siteAttrClass = '';
				if($this->_shortCompanyBean->getWebSiteAdress()) {
                                    $redirectionLink = str_replace('\'', '', $this->_shortCompanyBean->getWebSiteAdress());
                                    if($this->_shortCompanyBean->getWebSiteLabel()) {
                                        $siteLabel = $this->_shortCompanyBean->getWebSiteLabel();
                                    } else {
                                        $siteLabel = $this->_shortCompanyBean->getWebSiteAdress();
                                    }
                                    if($this->_discreetLabel){
                                        $siteLabel = $this->_discreetLabel['text'];
                                        $siteAttrClass = $this->_discreetLabel['class'];
                                    }
                                    if(Permissions::getPermission('SHOW_LINK_IN_HREF',$this->_shortCompanyBean->getCommercialStatus())){
                                        $data = array(
                                            "action"      => "click-through",
                                            "elementType" => Application::getViewedContentTypeByKey('Logo'),
                                            "elementId"   => $this->_companyId,
                                            "companyId"   => $this->_companyId,
                                            "pageTypeId"  => Application::getCurrentPageTypeId()
                                        );

                                        $jsonData = json_encode($data);
                                        $id = sha1($jsonData . 'website');
                                        $html .= '<a href="' . $redirectionLink . '" id="' . $id . '" class="clickThroughLink '. $siteAttrClass.'">' . $siteLabel . '</a>';

                                        $this->_script[] = '
                                                     clickThrough(\'' .$id . '\',\'' . $jsonData . '\',\'' .WebContextManagerImpl::getSiteLabel(). '\',false, \'' . $this->_origin. '\', \'' . 'ClickThrough'.$this->getTypeClickThrough($this->_sourceType). '\');
                                                    ';
                                    }else{
                                        $data = array(
                                            "action"      => "click-through",
                                            "elementType" => Application::getViewedContentTypeByKey('Logo'),
                                            "elementId"   => $this->_companyId,
                                            "companyId"   => $this->_companyId,
                                            "pageTypeId"  => Application::getCurrentPageTypeId()
                                        );
                                        $jsonData = json_encode($data);
                                        $id = sha1($jsonData . 'website');

                                        $html .= '<a id="' . $id . '" class="clickThroughLink">' . $siteLabel.'</a>';

                                        $this->_script[] = '
                                                    clickThrough(\'' .$id . '\',\'' . $jsonData . '\',\'' .WebContextManagerImpl::getSiteLabel(). '\', \'' . $redirectionLink . '\', \'' . $this->_origin. '\', \'' . 'ClickThrough'.$this->getTypeClickThrough($this->_sourceType). '\');
                                                    ';
                                    }
				}
			break;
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

        protected function includeJS(){
		parent::includeJS();
		$this->registerScriptJquery();

                $scriptJs = '
                    %s

                    function clickThrough(id, jsonData, siteLabel, link, cat, action){
                        $("#"+id+"").live("click", (function(){
                            cat    = cat;
                            action = action;
                            trackEvent(cat, action, "Go To Exhibitor Area");
                            href = $(this).attr("href");
                            jsonData2 = JSON.parse(jsonData);
                            jsonData2.link = encodeURIComponent(jsonData2.link);
                            jsonData2.sourceID   = HeadGlobalJsVar_sourceId;
                            jsonData2.sourceType = HeadGlobalJsVar_sourceType;
                            if (link) {
                                window.open(link);
                            } else {
                                window.open(href);
                            }
                            $.ajax({
                                url: "/click-through.json",
                                type: "GET",
                                data: "data=" + JSON.stringify(jsonData2) + "&debug=" + statcoDebug,
                                dataType: "json",
                                success: function(data){
                                    debugStatco("debug-bar-info-webservice-clickthrough", data.content);
                                },
                                error: function(data) {
                                }
                            });

                            return false;
                        }));
                     }
                ';

		$doRequestLogging = (LibVisiteur::isGoogleAnalyticsVisitor() && ApplicationConst::$doRequestLogs);
		if($doRequestLogging){
                    $this->registerHeadVarRow('HeadGlobalJsVar_sourceDisplayed', $this->_sourceType, '1');
                    $this->registerHeadVarRow('HeadGlobalJsVar_sourceDisplayed', 'Source', $this->_origin);
                    $scriptJs = sprintf($scriptJs, implode(' ', $this->_script));
		}
                $scriptJs = sprintf($scriptJs, implode(' ', $this->_script));
		$this->registerEndEval(sha1($scriptJs), $scriptJs);
	}

	public function getRenderedContentWithoutCssAndJs(){
            if($this->htmlContent === false){
                    $this->getElementData();
                    $this->htmlContent = $this->initHtmlContent();
            }
            return $this->htmlContent;
	}
}
?>
