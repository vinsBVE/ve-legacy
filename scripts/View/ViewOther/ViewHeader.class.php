<?php
require_once Application::getPathBeginning() . '/scripts/View/AbstractView.class.php';
require_once Application::getPathBeginning() . '/restricted/lib/LibUrl.class.php';
require_once Application::getPathBeginning() . '/lib/dfp/DfpPubListManager.class.php';
require_once Application::getPathBeginning() . '/scripts/Element/ElementUnit/ElementHeaderCountItem.class.php';
require_once VE_COMMONS_CONFIG_PATH . 'enums/TldEnum.class.php';

/**
 * @created 15-Oct-2009 3:16:27 PM
 */
class ViewHeader extends AbstractView {

    /**
     * Contansts for current tab selection. They are correspondant ID Dico.
     * @var int
     */
    const TAB_PRODUCTS = 1118;
    const TAB_CATALOGS = 758;
    const TAB_VIDEOS = 1344;
    const TAB_ADS = 5;
    const TAB_COMPANY = 817;
    const TAB_ABOUT = 1005;
    const TAB_NEWSLETTER = 53;

    /**
     * Word into the search bar
     */
    protected $searchedWord;

    /**
     * Location of visitor
     */
    protected $selectedLocation;

    /**
     * the tab in the header that is selected
     */
    protected $_currentTab = ViewHeader::TAB_PRODUCTS;

    /**
     * Définit les liens médias à afficher
     *
     * @var array
     */
    protected $_liensMediaSociaux = array();

    /**
     * Définit l'instance du compteur des rubriques
     *
     * @var ElementHeaderCountItem
     */
    protected $_countItemsElement;

    /**
     * Définit l'instant du DfpPubListManager
     *
     * @var DfpPubListManager
     */
    protected $_dfpPubListManager;

    /**
     * Gestionnaire des labels ve ng.
     *
     * @var LabelManager
     */
    protected $_labelManager;

    /**
     * Gestionnaire des Emags.
     *
     * @var EmagService
     */
    protected $_emagService;

    /**
     * Helper d'Url.
     *
     * @var UrlHelper
     */
    private $_urlHelper;

    /**
     * Constructeur de la vue.
     *
     * @param LabelManager           $labelManager      Gestionnaire des labels veng.
     * @param EmagService            $emagService       Gestionnaire des Emags.
     * @param string                 $id                ID de la vue.
     * @param string                 $l                 Langue courante.
     * @param array                  $additionnalData   Données supplémentaires.
     * @param DfpPubListManager      $dfpPubListManager Instance du gestionnaire de pub.
     * @param ElementHeaderCountItem $countItemsElement Instance du compteur des éléments (produits, videos, news, PA...).
     */
    public function __construct(LabelManager $labelManager, EmagService $emagService, $id, $l, array $additionnalData = array(), DfpPubListManager $dfpPubListManager = NULL, ElementHeaderCountItem $countItemsElement = NULL) {
        $this->ID = $id;
        $this->_language = $l;
        $this->_labelManager = $labelManager;
        if (isset($additionnalData['tab'])) {
            $this->setCurrentTab($additionnalData['tab']);
        }

        if (NULL == $dfpPubListManager) {
            $this->_dfpPubListManager = new DfpPubListManager();
        } else {
            $this->_dfpPubListManager = $dfpPubListManager;
        }

        if (isset($additionnalData['liensMediaSociaux'])) {
            $this->_liensMediaSociaux = $additionnalData['liensMediaSociaux'];
        }

        if (NULL !== $countItemsElement) {
            $this->_countItemsElement = $countItemsElement;
        } else {
            if (NULL == $this->_language) {
                $this->_language = Application::getLanguage();
            }
            $this->_countItemsElement = new ElementHeaderCountItem($this->_language);
        }

        $this->_emagService = $emagService;
        $this->_urlHelper = Application::getIocComponent('UrlHelper');
    }

    public function getBreadcrumbs() {
        require_once(Application::getPathBeginning() . '/scripts/View/ViewOther/ViewOtherBreadCrumb.class.php');
        $breadCrumb = Application::createObject('ViewOtherBreadCrumb', array(Application::getLanguage(), Application::getCurrentUrlTool()->getKey(), Application::getCurrentUrlTool()->getArgs()));
        return $breadCrumb->getRenderedContent();
    }

    /**
     * View needs datas and this methos is used to set up data with  Element or
     * AdditionnalData.
     */
    protected function getElementData() {

    }

    /**
     * return an unique ID for each visual
     */
    protected function getUniqueID() {

    }

    /**
     * initialize attribute htmlcontent
     */
    protected function initHtmlContent() {
        $TrueContexte = Application::getCurrentUrlTool()->getKey();

        // conjunctions (conjunction word depanding on language, eg in english:"and,or,by..")
        // Adding a space to each item,
        $tabArticles = explode("|", Translate(1141, Application::getLanguage()));
        $tabArticles = array_slice($tabArticles, 1, count($tabArticles) - 2);
        foreach ($tabArticles as $k => $v) {
            $tabArticles[$k] = ' ' . $v . ' ';
        }
        $this->registerHeadVar('HeadGlobalJsVar_article', $tabArticles);
        unset($tabArticles);

        $emagUrl = $this->_emagService->getEmagsUrl(Application::getContextBean()->getSiteBean());

        $baseUrl = array(
            'products' => LibUrl::getBaseUrl('www'),
            'cataloges' => LibUrl::getBaseUrl('pdf'),
            'videos' => LibUrl::getBaseUrl('prodvideo'),
            'exhibitors' => LibUrl::getBaseUrl('www'),
            'ads' => LibUrl::getBaseUrl('classified'),
            'trends' => LibUrl::getBaseUrl('trends'),
            'projects' => LibUrl::getBaseUrl('projects'),
            'emag' => LibUrl::getJsUrl($emagUrl),
        );

        // Choix de l'onglet à activer
        $tabCatalogClass = '';
        $tabNewsClass = '';
        $tabProductsClass = '';

        switch ($this->_currentTab) {
            case self::TAB_CATALOGS:
                $tabCatalogClass = ' class="actif"';
                break;
            case self::TAB_COMPANY:
                break;
            default:
                $tabProductsClass = ' class="actif"';
                break;
        }

        $strBaseLinetitle = Translate(2222, $this->_language);
        $strBaseLine = '<div class="baseline">' . $strBaseLinetitle . '</div>';

        // initialise les blocks dynamiques pour la pub
        $blocksDivPub = '';
        $nbBlocs = $this->_dfpPubListManager->getNbBlocs();

        $trackingGACategory = $this->_dfpPubListManager->getTrackingGACategory($TrueContexte);
        $scriptTrackingGA = '';
        if (NULL != $trackingGACategory) {
            $scriptTrackingGA = '
                                if(\'-1\' != href.indexOf(\'/?s=\')){
                                    // On track l\'action pour GoogleAnalytics.
                                    trackEvent("' . $trackingGACategory . '", \'ClickBanner\', \'Go To Stand\');
                                }
                                ';
        }

        if (0 < $nbBlocs) {
            $pubBlocsName = $this->_dfpPubListManager->getPubBlocsName();
            $counter = 0;
            foreach ($pubBlocsName as $pubName) {
                if (0 == $counter) {
                    $runBannersSlideshow = 'runBannersSlideshow();';

                    $resizeDFP = "
                        // Redimentionnement du DFP à l'affichage de la page.
                        $('#header-banner').frameResize();

                        /***
                        * Dans le cas d'un resize en version MOBILE, on redimmesionne le DFP.
                        * Cela évite les resize du au scroll et au comportement du navigateur, qui,
                        * reduit sa barre d'adresse. Et du coup provoque uhn resize.
                        * */
                       // Pour BugFix #14337 et #14499 : Fonctionnement degradé pour compatibilité IE < 9.
                       if ( isMobileDevice() && window.matchMedia ){
                           var orientationQuery = window.matchMedia('(orientation: portrait)');
                           orientationQuery.addListener(function(m) {
                               $('#header-banner').frameResize();
                           });
                       }else{
                           // Dans le cas d'un resize en version DESKTOP, on redimmesionne le DFP.
                           $(window).on('resize', function () {
                               $('#header-banner').frameResize();
                           });
                       }
                    ";
                    // Fonctionnement degradé pour compatibilité IE < 9
                } else {
                    $runBannersSlideshow = '';
                    $resizeDFP = '';
                }

                $blocksDivPub .= '<div id="' . $pubName . '" class="display-ads-banner display-ads-banner-' . $counter . '">
                		<script type="text/javascript">
                                    $(document).ready(function() {
                                        if ((isTablette()  || !isMobileDevice()) && !isMobileApplication()) {
                                            googletag.cmd.push(function() {
                                                googletag.display("' . $pubName . '");
                                                var ' . $pubName . 'Interval = setInterval(function() {
                                                    // On vérifie si l\iframe contenant l\'image est chargée.
                                                    if( 0 != $(\'#' . $pubName . ' iframe\').length
                                                        && 0 != $(\'#' . $pubName . ' iframe\').contents().find(\'img\').height()
                                                        && null != $(\'#' . $pubName . ' iframe\').contents().find(\'img\').height()){
                                                        // On vérifie si le lien contenant l\'image est chargée.
                                                        var link = $(\'#' . $pubName . ' iframe\').contents().find(\'a\');

                                                            if(0 != link.length){
                                                                // On intercepte le clic sur le lien autour de la bannière.
                                                                link.bind(\'click\',function(e){
                                                                    // Si il y à plusieur bannière alors on utilise le lien pour rediriger sinon on désactive le clic sur le lien.
                                                                    if( 1 != $(\'.display-ads-banner\').length){
                                                                        var target = $(this).attr(\'target\');
                                                                        if(\'_blank\' ==  target){
                                                                            window.open($(this).attr(\'href\'));
                                                                        }else{
                                                                            var href = $(this).attr(\'href\');
                                                                            ' . $scriptTrackingGA . '
                                                                            document.location.href = href;
                                                                        }
                                                                    }

                                                                    return false;
                                                                });
                                                                // Si il n\'y à qu\'une seule image on change le curseur au passage de la souris.
                                                                if( 1 == $(\'.display-ads-banner\').length){
                                                                    link.css({"cursor": "default"});
                                                                }
                                                            }

                                                            // On supprime la bordure sur l\'image pour internet explorer
                                                            link.find(\'img\').css(\'border\',\'none\');
                                                            ' . $runBannersSlideshow . '
                                                            ' . $resizeDFP . '

                                                            clearInterval(' . $pubName . 'Interval);
                                                    }
                                                }, 100);
                                            });
                                        }
                                    });
                		</script>
                	</div>';

                $counter ++;
            }
        }

        // on définit l'affichage des média sociaux en fonction de la config
        $headerSocialMedia = '';
        if (TRUE === $this->_displaySocialMediaBlock()) {
            $headerSocialMedia = '
            <div id="header-social">
              <ul>' .
                    $this->_buildSocialsMediaLinks() .
                    '</ul>
            </div>';
        }

        // Construction des paramètres nécessaires au "labelManager".
        $currentLocale = strtolower($this->_language);
        $siteBean = WebContextManagerImpl::getSiteBean();

        $emagTabHtml = "";
        if ("" !== $baseUrl['emag']) {
            $emagTabHtml = '<li id="header-emag" class="emag">
                                <a name="emag" verel="' . $baseUrl['emag'] . '">' . $this->_labelManager->translate("Fo_Layout_Header_EmagTab", $currentLocale, $siteBean->getId()) . '</a>
                            </li>';
        }

        // On construit l'onglet "projets" uniquement sur di et ae.
        $projectsTabHtml = '';
        if (TRUE === in_array($siteBean->getName(), array(SiteEnum::AE, SiteEnum::DI))) {
            $projectsTabHtml = '
                <li id="header-projects" on-hover="loadMenu(\'projects\')">
                    <div decorator="cloakRender">
                        <div class="data-cloak" id="projectsMenu">
                            <!-- Injection partial template projectsMenu -->
                            {{>projectsMenu}}
                        </div>
                    </div>
                    <a href="' . $baseUrl['projects'] . '">
                        ' . $this->_labelManager->translate('Fo_Layout_Header_ProjectsTab', $currentLocale, $siteBean->getId()) . '
                        <i class="fa fa-angle-down"></i>
                    </a>
                </li>'
            ;
        }

        $trendsTabHtml = '
            <li id="header-trends" on-hover="loadMenu(\'trends\')">
                <div decorator="cloakRender">
                    <div class="data-cloak" id="trendsMenu">
                        <!-- Injection partial template trendsMenu -->
                        {{>trendsMenu}}
                    </div>
                </div>

                <a name ="trends" href="' . $baseUrl['trends'] . '">' .
                    $this->_labelManager->translate('Fo_Layout_Header_TrendsTab', $currentLocale, $siteBean->getId()) . '
                    <i class="fa fa-angle-down"></i>
                </a>

            </li>';

        // Devenir exposant.
        $exhibitWithUsUrl = LibUrl::getJsUrl(Application::getCurrentUrlTool()->getFullUrl("aboutExhibitOnVe", array()));

        $html = '
            <div id="header" class="header">

                <div id="header-content" class="header-top container-wide">
                    <div class="row">
                    ' . $strBaseLine . '

                        <div class="nav-top right">
                            <a class="exhibit right" rel="' . $exhibitWithUsUrl . '">' . Translate(2569, $this->_language) . '</a>

                            <div class="myspace right" id="header-links"></div>

                            <div class="lang right">
                                <div id="header-language">
                            ' .     $this->getHtmlFlagsLinks() . '
                                </div>
                            </div>
                            <div class="corner"></div>
                        </div>
                    </div>
                </div>

                <div class="header-nav container-wide">
                    <div class="row">
                        <div class="logo inline-center">
                            <a href="https://' . make_url_site($this->_language, "www") . '">
                                <img id="header-logo" src="' . LibUrl::getBaseUrlVeNg($this->_language) . Application::getSiteId() . '/header/header-logo.svg" alt="' . Application::getSiteLabel() . " - " . translate(2222, Application::getLanguage()) . '" />
                            </a>
                        </div>
                        <div class="search col-lg-4 col-md-4 col-sm-6 col-xs-8">
                            ' . $this->_getSearchModule() . '
                        </div>
                        <ul class="nav col-lg-6 col-md-7 col-sm-12 col-xs-12 hidden" id="header-nav">
                            <li id="header-products"' . $tabProductsClass . ' on-hover="loadMenu(\'products\')">
                                <div decorator="cloakRender">
                                    <div class="data-cloak">
                                        <!-- Injection partial template categories -->
                                        {{>productsMenu}}
                                    </div>
                                </div>
                                <a name ="products" href="' . $baseUrl['products'] . '">' . Translate(1118) . '<i class="fa fa-angle-down"></i></a>
                            </li>
                            <li id="header-catalogs"' . $tabCatalogClass . '>
                                <a name ="cataloges" href="' . $baseUrl['cataloges'] . '">' . Translate(758) . '</a>
                            </li>' .
                            $projectsTabHtml .
                            $trendsTabHtml .
                            $emagTabHtml . '
                        </ul>
                    </div>
                </div>
                <div id="header-banner">
                    <div id="display-ads-button-list"></div>
                    <div id="display-banner-container">
                        ' . $blocksDivPub . '
                    </div>
                </div>
            </div>';

        unset($baseUrl);
        return $html;
    }

    /**
     * Constuit le bloc de sélection des langues.
     *
     * @return string
     */
    protected function getHtmlFlagsLinks()
    {
        $currentUrlTool = Application::getCurrentUrlTool();
        $trueContexte = $currentUrlTool->getKey();
        $currentLocale = strtolower($this->_language);
        $siteBean = WebContextManagerImpl::getSiteBean();
        $siteId = $siteBean->getId();
        $currentLanguageLabel = $this->_labelManager->translate('global_language_' . $currentLocale, $currentLocale, $siteId);
        $html = '<ul id="header-language-selector">
                    <li class="current-language">
                        <i class="flag-16 ' . $currentLocale . '"></i>
                        <span class="language-item">' . $currentLanguageLabel . '</span>
                        <i class="fa fa-caret-down"></i>
                        <ul id="header-language-list">';

        // On récupère les arguments de l'url pour reconstuire l'url.
        $args = $currentUrlTool->getArgs();

        // On fusionne la liste des langues traditionnelles et étendues en une seule liste.
        $contextBean = Application::getContextBean();
        $arrLanguages = LanguageEnum::getAllLanguages();

        foreach ($arrLanguages as $lang) {
            $langUcFirst = ucfirst($lang);

            // On ajoute les langues à la liste qui ne sont pas celle courante
            // Et si elle est active.
            if ($langUcFirst != $this->_language && TRUE === LanguageEnum::isActive($lang)) {
                $languageLabel = $this->_labelManager->translate('global_language_' . $lang, $langUcFirst, $siteId);
                // Si on est dans le contexte d'une langue étendue, on redirige sur l'accueil de la langue.
                if (TRUE === LanguageEnum::isExtended($lang)) {
                    // On récupère le Tld associée à la langue et au site.
                    $hostsService = Application::getIocComponent("HostsService");
                    $hostBean = $hostsService->getBestHostBeanByLangSite($lang, $siteBean->getName());
                    $currentTld = $hostBean->getTld();

                    // On cherche s'il faut ajouter une locale à l'url dans le cas du ".com/lang".
                    $localeParameter = "";
                    if (TldEnum::COM === $currentTld || TldEnum::ONLINE === $currentTld) {
                        $localeParameter = "/" . $lang;

                    }
                    $baseUrl = $this->_urlHelper->getBaseUrlForSiteLang($lang, $contextBean->getSiteBean()->getName(), "www");
                    $url = $baseUrl . $localeParameter . '/';
                } else {
                    $url = Application::getCurrentUrl($langUcFirst);
                }

                if ($trueContexte === 'standListOtherExhibition') {
                    $url = str_replace($currentUrlTool->getExhibitionsRef($this->_language), $currentUrlTool->getExhibitionsRef($langUcFirst), $url);
                }

                $url = LibUrl::getJsUrl($url);
                $linkProperty = 'rel';

                $languageTpl = '<li>
                                    <a class="language-item" %1$s="%2$s">
                                        <i class="flag-16 ' . $lang . '"></i>
                                        <span>%3$s</span>
                                    </a>
                                </li>';

                $html .= sprintf($languageTpl, $linkProperty, $url, $languageLabel, $lang);
            }
        }

        // On ferme les balises ouvertes.
        $html .= '</ul>
              </li>
          </ul>';

        return $html;
    }

    /**
     * @see AbstractView::includeCSS();
     */
    protected function includeCSS() {
        parent::includeCSS();
        $this->registerCssFile('/lib/jquery/themes/' . Application::getSiteId() . '/ui.theme.css');
        $this->registerCssFile('/lib/jquery/plugins/jquery.autocomplete.hack/jquery.autocomplete.css');
        $this->registerCssFile('/scripts/View/ViewOther/ViewFilter/jquery/ui.theme.css');

        $contextBean = WebContextManagerImpl::getContextBean();
        $vengCssFolder = 'css';
        if ('DEV' !== CONTEXT) {
            $vengCssFolder = 'css-minify';
        }
        $this->registerCssFile('/ve-commons-statics/build/' . $vengCssFolder . '/global-' . $contextBean->getSiteBean()->getLabel() . '-' . strtolower($contextBean->getLanguage()) . '.css');
        $this->registerCssFile('/ve-commons-statics/build/' . $vengCssFolder . '/globalLegacyVeFramworkCompatibility-' . $contextBean->getSiteBean()->getLabel() . '-' . strtolower($contextBean->getLanguage()) . '.css');
        $this->registerCssFile('/ve-commons-statics/build/' . $vengCssFolder . '/myspaceLegacy-' . $contextBean->getSiteBean()->getLabel() . '-' . strtolower($contextBean->getLanguage()) . '.css');

        // Ajout de style pour l'application mobile.
        $this->registerCssFile('/scripts/mobileapp/header.css');
        $this->registerCssFile('/scripts/mobileapp/footer.css');
    }

    /**
     * @see AbstractView::includeJS();
     */
    protected function includeJS() {
        parent::includeJS();
        $contextBean = WebContextManagerImpl::getContextBean();
        $vengJsFolder = 'js';
        if ('DEV' !== CONTEXT) {
            $vengJsFolder = 'js-minify';
        }
        $this->registerScriptJquery();
        $this->registerScriptFile(array(
            '/lib/jquery/ui/ui.core.js',
            '/lib/jquery/ui/ui.dialog.js',
            '/lib/jquery/plugins/jquery.ui.dialog.settings.js',
            '/lib/jquery/plugins/jquery.timers.js',
            '/ve-commons-statics/build/' . $vengJsFolder . '/globalLegacy-' . $contextBean->getSiteBean()->getLabel() . '-' . strtolower($contextBean->getLanguage()) . '.js',
            '/ve-commons-statics/build/' . $vengJsFolder . '/myspaceLegacy-' . $contextBean->getSiteBean()->getLabel() . '-' . strtolower($contextBean->getLanguage()) . '.js'
        ));
        $this->registerScriptFile('/lib/jquery/plugins/jquery.ajaxer.js');
        $this->registerScriptFile('/lib/jquery/plugins/jquery.cycle.all.js');
        $this->registerScriptFile('/scripts/cookies.fun.js');
        $this->registerScriptFile('/lib/jquery/plugins/jquery.bgiframe.js');
        $this->registerScriptFile('/scripts/View/ViewOther/ViewHeader.js');
        $this->registerScriptFile('/scripts/mobileapp/mobileapp.js');

        $urlPath = 'https://' . make_url_site($this->_language, 'static');
        $this->registerHeadVar('HeadGlobalJsVar_myDomain', LibCookies::cherche_domaine());
        $this->registerHeadVar('HeadGlobalJsVar_urlKey', Application::getCurrentUrlTool()->getKey());
        $initDFPPubJs = "
                            function runBannersSlideshow(){
                                $('#display-banner-container')
                                    .cycle({
                                        activePagerClass: 'activeSlideButton',
                                        allowPagerClickBubble: true,
                                        fx: 'scrollHorz',
                                        speed: '600',
                                        timeout: '5000',
                                        pager: '#display-ads-button-list',
                                        pauseOnPagerHover: true
                                    });
                                if( 1 == $('.display-ads-banner').length){
                                    $('.display-ads-banner').css('display','block');
                                }
                                $('#header-banner').css('z-index','1');
                                $('#header-banner').fadeIn(750);
                            }
                        ";
        Application::getPage()->getCSM()->registerHeadEval('initDFPPub', $initDFPPubJs);

        // Initialisation du sélecteur de langue.
        $initLanguageSelector = '$(document).ready(function() {initializeMenuNavigator($("#header-language ul"));});';
        $this->registerEndEval('header-language-selector', $initLanguageSelector);
    }

    /**
     * Sets the currentTab value for tab higlightment.
     *
     * @param int $current One of ViewHeader::TAB_* consts.
     */
    protected function setCurrentTab($current) {
        switch ($current) {
            case self::TAB_CATALOGS:
            case self::TAB_VIDEOS:
            case self::TAB_ADS:
            case self::TAB_COMPANY:
            case self::TAB_ABOUT:
            case self::TAB_NEWSLETTER:
                $this->_currentTab = $current;
                break;
            case self::TAB_PRODUCTS:
            default:
                $this->_currentTab = self::TAB_PRODUCTS;
        }
    }

    /**
     * Définit si le bloc des boutons média sociaux doit être afficher.
     *
     * @return boolean
     */
    private function _displaySocialMediaBlock() {
        // Dés qu'on trouve un lien affichable, on sort de la boucle.
        foreach ($this->_liensMediaSociaux as $datas) {
            if (isset($datas['display']) && TRUE === $datas['display']) {
                return TRUE;
            }
        }

        return FALSE;
    }

    /**
     * Construit les liens media sociaux.
     *
     * @return string
     */
    private function _buildSocialsMediaLinks() {
        $TrueContexte = Application::getCurrentUrlTool()->getKey();
        $hrefRel = 'href';
        // on "javascripte" ces liens partout sauf sur l'accueil
        if ($TrueContexte != "accueil") {
            $hrefRel = 'rel';
        }

        $socialMediaLinks = '';
        foreach ($this->_liensMediaSociaux as $datas) {
            if (isset($datas['display']) && TRUE === $datas['display']) {
                if ($TrueContexte != "accueil") {
                    $urlSocial = LibUrl::getJsUrl($datas['url']);
                } else {
                    $urlSocial = $datas['url'];
                }
                $socialMediaLinks .= '<li>
                                          <a ' . $hrefRel . '="' . $urlSocial . '" target="_blank">' .
                        Translate($datas['iddico'], $this->_language) .
                        '    <span class="' . $datas['class'] . '"></span>
                                         </a>
                                      </li>';
            }
        }

        return $socialMediaLinks;
    }

    /**
     * Récupère le module de recherche
     *
     * @return string
     */
    private function _getSearchModule() {
        require_once(Application::getPathBeginning() . '/scripts/View/ViewOther/ViewOtherSearchModule.class.php');
        $view = new ViewOtherSearchModule('searchModule', Application::getLanguage(), $this->_currentTab, $this->_countItemsElement);
        return $view->getRenderedContent();
    }
}

?>
