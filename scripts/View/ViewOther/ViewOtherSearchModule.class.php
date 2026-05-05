<?php
require_once (Application::getPathBeginning() . '/scripts/View/AbstractView.class.php');
require_once(Application::getPathBeginning() . '/scripts/View/ViewOther/ViewHeader.class.php');
require_once(Application::getPathBeginning() . '/restricted/lib/LibUrl.class.php');
require_once(VE_COMMONS_PATH . 'configs/enums/WebSiteSectionEnum.class.php');

class ViewOtherSearchModule extends AbstractView {
    /**
     * Word into the search bar
     */
    protected $searchedWord;

    /**
     * The tab in the header that is selected.
     */
    protected $_currentTab = ViewHeader::TAB_PRODUCTS;

    protected $_countItemsElement;

    public function __construct($id, $l, $currentTab = NULL, ElementHeaderCountItem $countItemsElement = NULL) {
        $this->ID = $id;
        $this->_language = $l;
        if (NULL !== $currentTab) {
            $this->_currentTab = $currentTab;
        }
        if(NULL !== $countItemsElement) {
            $this->_countItemsElement = $countItemsElement;
        }
    }

    /**
     * Récupère les données dynamique du module
     *
     * @see AbstractView::getElementData()
     */
    protected function getElementData() {
    }

    /**
     * Construit le module html.
     *
     * @return string
     */
    protected function initHtmlContent() {
        $contextBean = Application::getContextBean();

        // Récupération des termes recherchés.
        $arrCurrentRequestArgs = Application::getCurrentUrlTool()->getArgs();
        if (isset($arrCurrentRequestArgs['MotCle'])) {
            $searchValueRaw = $arrCurrentRequestArgs['MotCle'];
        } else if (isset($arrCurrentRequestArgs['MotClePDF'])) {
            $searchValueRaw = $arrCurrentRequestArgs['MotClePDF'];
        } else if (isset($arrCurrentRequestArgs['keyWord'])) {
            $searchValueRaw = $arrCurrentRequestArgs['keyWord'];
        } else if (Application::isSetRequestParameter('searchKey')) {
            $searchValueRaw = Application::getRequestParameterValue('searchKey');
        } else {
            $searchValueRaw = '';
        }

        $searchValue = str_replace('-', ' ', $searchValueRaw);

        // Détermination du texte par défaut à afficher et du type de recherche à effectuer.
        switch($this->_currentTab) {
            case ViewHeader::TAB_CATALOGS:
                $placeholderValue = Translate(1896);
                $searchType = WebSiteSectionEnum::TAB_CATALOGS;
                break;

            case ViewHeader::TAB_VIDEOS:
                $placeholderValue = Translate(1898);
                $searchType = WebSiteSectionEnum::TAB_VIDEOS;
                break;

            case ViewHeader::TAB_COMPANY:
                $placeholderValue = Translate(1900);
                $searchType = WebSiteSectionEnum::TAB_COMPANIES;
                break;

            default:
                $placeholderValue = Translate(1895);
                $searchType = WebSiteSectionEnum::TAB_PRODUCTS;
                break;
        }

        $determineSearchUrl = '/ajax/search/define-link.json';

        $labelManager = Application::getLabelManager();

        switch(Application::getLanguage()) {
            case "En":
                $separation = ",";
                break;

            case "Fr":
                $separation = " ";
                break;

            case "De":
                $separation = ".";
                break;

            case "It":
                $separation = ".";
                break;

            case "Es":
                $separation = ".";
                break;

            default:
                $separation = ",";
                break;
        }

        // Formater les nombres au bon format en fonction de la langue.
        $formater = new NumberFormatter($contextBean->getLanguage() , NumberFormatter::DEFAULT_STYLE);

        $totalCatalogsParamMap = new Map(array('catalogCount' => $formater->format($this->_countItemsElement->countItem[ElementCountersTypeEnum::CATALOG])));
        $totalProductsParamMap = new Map(array('productsCount' => $formater->format($this->_countItemsElement->countItem[ElementCountersTypeEnum::PRODUCT])));
        $totalProjectsParamMap = new Map(array('projectCount' => $formater->format($this->_countItemsElement->countItem[ElementCountersTypeEnum::PROJECTS])));
        $totalTrendsParamMap = new Map(array('trendCount' => $formater->format($this->_countItemsElement->countItem[ElementCountersTypeEnum::TRENDS])));

        $productLabel = $this->_countItemsElement->getProductLabel($this->_countItemsElement->countItem[ElementCountersTypeEnum::PRODUCT], Application::getLanguage());
        $labelCountProduct = $labelManager->translate($productLabel, Application::getLanguage(), Application::getSiteCommonId(), $totalProductsParamMap);
        $labelCountCatalog = $labelManager->translate('Fo_Header_Search_CatalogsCount', Application::getLanguage(), Application::getSiteCommonId(), $totalCatalogsParamMap);
        $labelProduct = $labelManager->translate('Fo_Layout_Header_ProductsTab', Application::getLanguage(), Application::getSiteCommonId());
        $projectPlaceholder = $labelManager->translate('Fo_Header_Search_ProjectCount', Application::getLanguage(), Application::getSiteCommonId(), $totalProjectsParamMap);
        $trendsPlaceholder = $labelManager->translate('Fo_Header_Search_TrendsCount', Application::getLanguage(), Application::getSiteCommonId(), $totalTrendsParamMap);

        // Initialisation du bloc de recherche projet.
        $projectSearchHtml = '';
        if (FALSE === in_array(Application::getSiteId(), array(SiteEnum::NE, SiteEnum::ME, SiteEnum::AG, SiteEnum::AR))) {
            $projectSearchHtml = '
                                <li class="search-select-item">
                                    <label for="radioProject">
                                        <span class="item-label">' . $projectPlaceholder . '</span>
                                    </label>
                                    <input id="radioProject" type="radio" name="searchType" value="' . WebSiteSectionEnum::TAB_PROJECTS . '" />
                                    <input type="hidden" class="btn-label" value="' . $labelManager->translate('Fo_Layout_Header_ProjectsTab', Application::getLanguage(), Application::getSiteCommonId()) . '"></input>
                                </li>';
        }

        $trendsSearchHtml = '';
        if (FALSE === in_array(Application::getSiteId(), array(SiteEnum::AG, SiteEnum::AR))) {
            $trendsSearchHtml = '<li class="search-select-item">
                                    <label for="radioTrends">
                                        <span class="item-label">' . $trendsPlaceholder . '</span>
                                    </label>
                                    <input id="radioTrends" type="radio" name="searchType" value="' . WebSiteSectionEnum::TAB_TRENDS . '" />
                                    <input type="hidden" class="btn-label" value="' . $labelManager->translate('Fo_Layout_Header_TrendsTab', Application::getLanguage(), Application::getSiteCommonId()) . '"></input>
                                </li>';
        }

        $productInput = '<input id="radioProduct" type="radio" name="searchType" value="' . WebSiteSectionEnum::TAB_PRODUCTS . '" />';
        $catInput = '<input id="radioCat" type="radio" name="searchType" value="' . WebSiteSectionEnum::TAB_CATALOGS . '" />';

        // Si sur onglet news faire pre selectionné la recherche news. Idem pour page cat.
        if ('pdf' === $contextBean->getSubDom()) {
            $catInput = '<input id="radioCat" type="radio" name="searchType" value="' . WebSiteSectionEnum::TAB_CATALOGS . '" checked="checked"/>';
            $searchSelectText = Translate(758);
        } else {
            $productInput = '<input id="radioProduct" type="radio" name="searchType" value="' . WebSiteSectionEnum::TAB_PRODUCTS . '" checked="checked" />';
            $searchSelectText = $labelProduct;
        }

        $html = ''
                . ' <div id="header-search" class="header-search" >'
                . '     <form action="' . $determineSearchUrl . '" >'
                . '         <div class="input-group">'
                . '             <input class="input ui-autocomplete-input" type="text" name="searchTerms" value="' . $searchValue . '" placeholder="' . $placeholderValue . '" autocomplete="off" />'
                . '             <div class="input-group-item search-select">'
                . '                 <div class="search-select-btn btn"><span>' . $searchSelectText . '</span><i class="fa fa-caret-down"></i></div>'
                . '                 <ul class="search-select-menu">'
                . '                     <li class="search-select-item selected" >'
                . '                         <label for="radioProduct">'
                . '                             <span class="item-label">' . $labelCountProduct . '</span>'
                . '                         </label>'
                .                           $productInput
                . '                         <input type="hidden" class="btn-label" value=' . Translate(1118) . '></input>'
                . '                     </li>'
                . '                     <li class="search-select-item" >'
                . '                         <label for="radioCat">'
                . '                             <span class="item-label">' . $labelCountCatalog . '</span>'
                . '                         </label>'
                .                           $catInput
                . '                         <input type="hidden" class="btn-label" value=' . Translate(758) . '></input>'
                . '                     </li>'
                                        . $projectSearchHtml
                                        . $trendsSearchHtml
                . '                 </ul>'
                . '             </div>'
                . '             <div class="header-search-buttons input-group-item" id="header-search-buttons">'
                . '                 <div id="header-search-delete"></div>'
                . '                 <button id="header-search-launch-button" class ="btn" type="submit">'
                . '                     <i class="fa fa-search"></i>'
                . '                 </button>'
                . '             </div>'
                . '         </div>'
                . '     </form>'
                . ' </div>';

        return $html;
    }

    /**
     * @see AbstractView::includeCSS();
     */
    protected function includeCSS() {
        parent::includeCSS();
    }

    /**
     * @see AbstractView::includeJS();
     */
    protected function includeJS() {
        parent::includeJS();
        $this->registerScriptFile('/lib/jquery/ui/ui.autocomplete.js');
        $this->registerScriptFile('/lib/jquery/plugins/jquery.searchEngineForm.js');

        $loadingProgressMessage = Translate(1218);

        $searchEngineFormOptions = array('loadInProgressMessage' => $loadingProgressMessage);

        $searchEngineFormOptions['autoCompleteUrl'] = '/ajax/search/autocomplete.json';
        $searchEngineFormOptions['autoCompleteCompanyLabel'] = mb_strtolower(Translate(111), PROJECT_CHARSET);

        $initScript = ''
            . ' $(document).ready(function() {'
            . '     $("#header-search").find("form").searchEngineForm(' . json_encode($searchEngineFormOptions, JSON_FORCE_OBJECT) . ');'
            . ' });';

        $this->registerEndEval(__CLASS__, $initScript);
    }

    /**
     * Retourne 'selected' lorsque $tab est la tab courrante.
     *
     * @param integer $tab Identifier de tabulation.
     *
     * @return boolean
     */
    public function isTabSelected($tab)
    {
        if ($this->_currentTab === $tab) {
            return TRUE;
        } else {
            return FALSE;
        }
    }

}

?>
