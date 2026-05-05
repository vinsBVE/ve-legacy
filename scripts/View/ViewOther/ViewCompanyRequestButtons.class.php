<?php
require_once (Application::getPathBeginning().'/scripts/View/AbstractView.class.php');
require_once (Application::getPathBeginning().'/scripts/Element/ElementUnit/ElementCompany.class.php');
/**
 * @created 12-Jan-2009
 */
class ViewCompanyRequestButtons extends AbstractView {
        protected $_companyId = 0;
        protected $_sourceType = 0;
        protected $_sourceID = 0;
        protected $_sourceName = 0;
        protected $_objCompany;
        protected $_visitorInfo;
        /**
         * Constructor
         *
         * @param int $id societe ID
         * @param string $lang The preview language
         * @param array $additionnalData Additionnal data
         */
        public function __construct($id, $lang, array $additionnalData = array()) {
                $this->ID = get_class($this);
                $this->_language = $lang;
                $this->_companyId = (int)$id;
                $this->_countryId = Application::getVisitor()->getCountryId();
                $this->_sourceType = isset($additionnalData['_sourceType'])?$additionnalData['_sourceType']:0;
                $this->_sourceID = isset($additionnalData['_sourceID'])?$additionnalData['_sourceID']:0;
                $this->_sourceName = isset($additionnalData['_sourceName'])?$additionnalData['_sourceName']:0;
                parent::__construct();
        }
        /**
         * View needs datas and this methos is used to set up data with  Element or
         * AdditionnalData.
         */
        protected function getElementData() {
                // initialization
                $this->_objCompany  = Application::createObject("ElementCompany", array($this->_companyId, $this->_language));
                $this->_visitorInfo = Application::getVisitor();
        }
        /**
         * initialize attribute htmlcontent
         */
        public function initHtmlContent() {
                // checks if page displays buttons
                if(Application::isSearchEngine() && !Application::getRequestParameterValue('__PDF__')) {
                        return "";
                }

                // get the permissions
                $this->_objCompany->_visitorCanPostRequest      = Permissions::getPermission('CAN_VISITOR_POST_VE_DEMANDE', $this->_objCompany->getStatutCom());
                $this->_objCompany->_statutComOnline            = Permissions::isOnLine($this->_objCompany->getStatutCom());
                $this->_objCompany->_statutComAllowsOu          = Permissions::getPermission('SHOW_BTN_DEMANDE_OU', $this->_objCompany->getStatutCom());
                $this->_objCompany->_statutComAllowsDoc         = Permissions::getPermission('SHOW_BTN_DEMANDE_DOC', $this->_objCompany->getStatutCom());
                $this->_objCompany->_statutComAllowsDevis       = Permissions::getPermission('SHOW_BTN_DEMANDE_DEVIS', $this->_objCompany->getStatutCom());

                // generate html

                $this->registerHeadVarRow('HeadGlobalJsVar_sourceDisplayed', 'Doc', '1');
                $this->registerHeadVarRow('HeadGlobalJsVar_sourceDisplayed', 'Devis', '1');
                $this->registerHeadVarRow('HeadGlobalJsVar_sourceDisplayed', 'Ou', '1');

                $docIconeName   = NULL;
                $devisIconeName = NULL;
                $ouIconeName    = NULL;
                $telIconeName   = NULL;

                if ('Press' === $this->_sourceType) {
                    $docIconeName   = 'button-doc-x.gif';
                    $devisIconeName = 'button-quote-x.gif';
                    $ouIconeName    = 'button-wheretobuy-x.gif';
                    $telIconeName   = 'button-contact-x.gif';

                    $docTitle   = Translate(1912);
                    $devisTitle = Translate(1911);
                    $ouTitle    = Translate(1913);
                    $telTitle   = Translate(1914);
                } else {
                    $docTitle   = Translate(2445);
                    $devisTitle = Translate(2447);
                    $ouTitle    = Translate(2449);
                    $telTitle   = Translate(2451);
                }

                return '';
        }

        /**
         * return an unique ID for each visual
         */
        public function getUniqueID() {
        }

        /**
         * All calls to Client Script Manager  to include CSS files necessary to display
         * the view.
         * When overloading it is necessary to call parent method.
         * @see AbstractView::includeCSS();
         */
        protected function includeCSS() {
                parent::includeCSS();
                $this->registerCssFile('/scripts/View/button.tpl.css');
                $this->registerCssFile('/scripts/View/dialog.tpl.css');
                $this->registerCssFile('/scripts/View/ViewOther/ViewCompanyRequestButtons.tpl.css');
                $this->registerCssFile('/lib/jquery/themes/'.Application::getSiteId().'/ui.core.css');
                $this->registerCssFile('/lib/jquery/themes/'.Application::getSiteId().'/ui.resizable.css');
                $this->registerCssFile('/lib/jquery/themes/'.Application::getSiteId().'/ui.dialog.css');
                $this->registerCssFile('/lib/jquery/themes/'.Application::getSiteId().'/ui.theme.css');
                $this->registerCssFile('/scripts/View/ViewOther/ViewRequestForm.tpl.css');
                $this->registerCssFile('/scripts/View/ViewOther/ViewVisitorIdentificationForm.tpl.css');
        }

        protected function includeJS(){
                parent::includeJS();
                $this->registerScriptFile('/lib/jquery/plugins/jquery.inputImage.js');
                $this->registerScriptFile('/lib/jquery/plugins/jquery.ajaxer.js');
                $this->registerScriptFile('/lib/jquery/plugins/jquery.bgiframe.js');
                $this->registerScriptFile(array(
                        '/lib/jquery/ui/ui.core.js',
                        '/lib/jquery/ui/ui.dialog.js',
                        '/lib/jquery/plugins/jquery.ui.dialog.settings.js',
                        '/lib/jquery/plugins/jquery.qtip.js',
                        '/lib/jquery/plugins/jquery.placeholder.js'
                ));

                $this->registerScriptFile('/scripts/form.js');
                $this->registerScriptFile('/scripts/View/ViewOther/ViewVisitorIdentificationForm.js');
                $this->registerScriptFile('/scripts/View/ViewOther/ViewRequestForm.js');
                $this->registerCssFile('/lib/jquery/plugins/jquery.qtip.css');

                $doRequestLogging = (LibVisiteur::isGoogleAnalyticsVisitor() && ApplicationConst::$doRequestLogs);
                if($doRequestLogging){
                        $this->registerHeadVarRow('HeadGlobalJsVar_sourceDisplayed', 'Source', $this->_scourceType);
                        $this->registerHeadVarRow('HeadGlobalJsVar_sourceDisplayed', 'ConnectionKey', $this->_companyId.'-'.$this->_sourceID);
                }

                $script = '
                $(function() {
                    $.ajax({
                        url:"/request/button/' . $this->_companyId . '/' . $this->_sourceID . '/' . $this->_sourceType . '/' . Application::getCurrentPageTypeId() . '/get.html",
                        dataType: "html",
                        type: "POST",
                        success : function(data) {
                            $(".stand-actions").html(data);

                        }
                    });
                });
                ';
                $this->registerEndEval('companyRequestButton.click', $script);
        }

        public function getRenderedContentWithoutCssAndJs(){
                if($this->htmlContent === false){
                        $this->getElementData();
                        $this->htmlContent = $this->initHtmlContent();
                }
                return $this->htmlContent;
        }

        protected function getFlagLinkHtml(){
                $html = '';
                $urlKey = Application::getCurrentUrlTool()->getKey();
                $args = Application::getCurrentUrlTool()->getArgs();

                foreach(Application::getAllLanguage() as $language) {
                        $flagImg = LibUrl::getBaseUrl('img',$this->_language).'/layout/flag-'.strtolower($language).'.gif';
                        $url = Application::getCurrentUrlTool()->getFullUrl($urlKey, $args, $language);
                        $html .= '<a href="'.$url.'" target="_blank" onclick="$(\'#dialog\').dialog(\'close\');"><img src="'.$flagImg.'" alt="" /></a>&nbsp;';
                }
                return addslashes($html);
        }

    /**
     * Construit un bouton des demandes selon une source.
     *
     * @param string $id        Id de la div du bouton.
     * @param string $jsParam   Paramètre JS à passer.
     * @param string $title     Titre du bouton.
     * @param boolean $isValid  Définit s'il est actif ou pas.
     * @param string $iconeName Définit le nom de l'icone (si NULL ne s'affiche pas).
     *
     * @return string
     */
    private function _buildRequestButton($id, $jsParam, $title, $isValid, $iconeName = NULL)
    {
        $buttonAdditionnalsProperties = $this->_getRequestButtonProperties($isValid, $jsParam);

        $iconeTag = '';
        if (NULL !== $iconeName) {
            $iconeTag = '<img src="https://' . make_url_site($this->_language,"IMG") . '/images_' . Application::getSiteId() . '/layout/' . $iconeName . '" alt="" />';
        }

        return '<div class="companyRequestButton new_button" id="' . $id . '">
                    <button type="button"' . $buttonAdditionnalsProperties . '>
                        <span>' . $title . '</span>
                    </button>' .
                    $iconeTag . '
                </div>';
    }

    /**
     * Construit et renvoie les propriétés html selon la source et l'état du bouton.
     *
     * @param boolean $isValid Définit si le bouton est actif ou non.
     * @param string  $jsParam Définit la paramètre JS à appeler en cas de bouton actif.
     *
     * @return string
     */
    private function _getRequestButtonProperties($isValid, $jsParam)
    {
        $htmlProperties = NULL;

        if (TRUE === $isValid) {
            if ('Press' === $this->_sourceType) {
                $htmlProperties = ' class="large-button"';
            }
            if ('Produit' === $this->_sourceType) {
                $htmlProperties = ' class="large-button-p"';
            }
        } else {
            if ('Press' === $this->_sourceType) {
                $htmlProperties = ' class="large-button-x"';
            }

            if ('Produit' === $this->_sourceType) {
                $htmlProperties = ' class="large-button-px"';
            }
            $htmlProperties .= ' disabled="disabled"';
        }

        return $htmlProperties;
    }
}
?>
