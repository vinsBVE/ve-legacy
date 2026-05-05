<?php
require_once Application::getPathBeginning() . '/scripts/View/AbstractView.class.php';
require_once Application::getPathBeginning() . '/scripts/Element/ElementUnit/ElementHeaderCountItem.class.php';
require_once VE_COMMONS_CONFIG_PATH . 'enums/TldEnum.class.php';
require_once VE_COMMONS_CONFIG_PATH . "enums/SiteEnum.class.php";

/**
 * class used to make the header of site.
 * @created 15-Oct-2009 3:16:40 PM
 */
class ViewFooter extends AbstractView {
    /**
     * Définit l'instance du compteur des rubriques
     *
     * @var ElementHeaderCountItem
     */
    protected $_countItemsElement;

    /**
     * Définit les liens médias à afficher
     *
     * @var array
     */
    protected $_liensMediaSociaux = array();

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
     * Initialise le contenu HTML du footer.
     *
     * @param boolean $displayBrandsContainer Définit si on affiche la farandole des marques.
     *
     * @return string
     */
    protected function initHtmlContent($displayBrandsContainer = TRUE) {
        $this->_language =  Application::getLanguage();
        $this->_siteId = mb_strtoupper(Application::getSiteId(), PROJECT_CHARSET);
        $contextBean = Application::getContextBean();

        if (TRUE === LanguageEnum::isExtended($contextBean->getLanguage())) {
            $exhibitorAccountParams = array("lang" => LanguageEnum::getDefault());
        } else {
            $exhibitorAccountParams = array("lang" => strtolower($contextBean->getLanguage()));
        }

        /* @var $urlHelper UrlHelper */
        $urlHelper = Application::getIocComponent("UrlHelper");
        $baseSecureUrl = $urlHelper->getBaseUrlForSiteLang(LanguageEnum::getDefault(),
                                                           $contextBean->getSiteBean()->getName(),
                                                           "secure",
                                                           "https");

        // On génère une url directe vers la page de synthèse statco.
        $exhibitorAccountUrl                  = LibUrl::getJsUrl($baseSecureUrl . "/statsco-backoffice/views/synthesis.xhtml?" . http_build_query($exhibitorAccountParams));
        // Devenir exposant lien JS partout.
        $exhibitWithUsUrl                     = LibUrl::getJsUrl(Application::getCurrentUrlTool()->getFullUrl("aboutExhibitOnVe", array()));
        // Espace MySpace.
        $accountWithUsUrl                     = LibUrl::getJsUrl(Application::getCurrentUrlTool()->getFullUrl("mySpace", array()));
        // Espace visiteur lien JS partout.
        $visitorAccountUrl                    = LibUrl::getJsUrl(Application::getCurrentUrlTool()->getFullUrl("aboutIndex", array()));
        // Inscription newsletter lien JS partout.
        $newsletterSubscriptionUrl            = LibUrl::getJsUrl(Application::getCurrentUrlTool()->getFullUrl("watch", array()));
        // Mentions légales lien JS partout.
        $legalNoticesUrl                      = LibUrl::getJsUrl(Application::getCurrentUrlTool()->getFullUrl("termsIndex", array()));
        // Construction des Url de tous les portails actifs.
        $sitesUrls = new Map();
        /* @var $hostsService HostsService */
        $hostsService = Application::getIocComponent("HostsService");
        $languageToLower = strtolower(Application::getLanguage());
        $exceptedTlds = array(TldEnum::COM, TldEnum::ONLINE);
        foreach (SiteEnum::getAllSites() as $siteName) {
            if (TRUE === SiteEnum::isActive($siteName)) {
                /* @var $hostBean HostBean */
                $hostBean = $hostsService->getBestHostBeanByLangSite($languageToLower, $siteName);

                // Récupération de la partie de l'url pour les langues étendues.
                $localeParameter = "";

                // Si la langue courante n'est pas de l'anglais (langue par défaut) et qu'on est sur un tld générique (.com ou .online).
                // Alors, on ajoute de la locale de l'url.
                if (LanguageEnum::getDefault() !== $languageToLower && TRUE == in_array($hostBean->getTld(), $exceptedTlds)) {
                    $localeParameter = "/" . $languageToLower . '/';
                }

                $portailUrl = LibUrl::getJsUrl('http://www.' . make_fin_url(Application::getLanguage(), $siteName) . $localeParameter);
                $sitesUrls->add($siteName, $portailUrl);
            }
        }

        // Récupération de la partie de l'url pour les langues étendues.
        $localeParameter = "";
        if (TRUE === ParametersValidator::isStringAndNotEmpty($contextBean->getLocale())) {
            $localeParameter = "/" . $contextBean->getLocale();
        }

        // Lien vers annuaire liste des revendeurs.
        $lienListeRevendeur = LibUrl::getBaseUrl('dealers') . $localeParameter . '/A.html';

        $labelManager = Application::getLabelManager();
        $siteBean = $contextBean->getSiteBean();

        // Liste des exposants JS sur les autres pages
        $listOfExhibitorsUrl = Application::getCurrentUrlTool()->getFullUrl("liste_soc", array("Lettre" => "A"));

        // Liste des exposants JS sur les autres pages
        $hrefRel                = 'rel';
        $siteVe    = LibUrl::getJsUrl('http://www.virtual-expo.com');

        // Contruction du lien ICP dans le footer.
        /* @var $siteDomainService SiteDomainService */
        $siteDomainService = IOCManager::getContainerInstance()->getComponent('SiteDomainService');
        $siteDomainBean = $siteDomainService->getSiteDomainBean($siteBean, Application::getLanguage());

        // S'il y a un ICP de définit dans la table SiteDomain, on créé le lien.
        if(TRUE === ParametersValidator::isStringAndNotEmpty($siteDomainBean->getIcp())) {
            $ipcLicence = sprintf('<a rel="%s" class="external">%s</a>', $urlHelper->encrypt($siteDomainBean->getIcpUrl()), $siteDomainBean->getIcp());
        } else {
            // Sinon on récupère celui par défaut.
            /* @var $frontParamService FrontParamService */
            $frontParamService = Application::getIocComponent('FrontParamService');
            $ipcLicence = $frontParamService->getIcpLicence();
        }

        // Construction de l'url de la FAQ.
        $faqUrlTemplate = "https://virtualexpovisiteurs.zendesk.com/hc/%s";
        if(LanguageEnum::isExtended(strtolower($contextBean->getLanguage())) || LanguageEnum::EN === strtolower($contextBean->getLanguage())) {
            $faqUrl = sprintf($faqUrlTemplate, strtolower('en-us'));
        } else {
            $faqUrl = sprintf($faqUrlTemplate, strtolower(strtolower($contextBean->getLanguage())));
        }

        $html = "";
        if (TRUE === $displayBrandsContainer) {
            $html .= '<div id="brands-container">
                        <div class=\'row\'>
                            <script id="VeSliderComponent" type="text/ractive">
                                <VeSliderComponent
                                veSliderOptions="{imagesLoaded: true, cellAlign: \'left\', contain: true, freeScroll: true, wrapAround: false, pageDots: false, prevNextButtons: true, autoPlay: 2000}"
                                class=\'brands\'>
                                </VeSliderComponent>
                            </script>
                        </div>
                    </div>';
        }

        $html .= '
                <div class="footer" id="footer">
                    <div id="footer-content">
                        <div class="footer-top inline-center">
                            <div class="footer-top-item">
                                <div class="visitors left">
                                    <a class="about" ' . $hrefRel . '="'. $visitorAccountUrl .'">' . $labelManager->translate('Fo_Layout_Footer_VisitorAccount', $this->_language, $siteBean->getId()) .'</a>
                                </div>
                                <div class="visitors left">
                                    <a class="exhibit" ' . $hrefRel . '="'. $exhibitWithUsUrl .'">'. Translate(2569, $this->_language) .'</a>
                                </div>
                            </div>
                            <ul class="footer-top-item links inline-left">
                                <li><a href="' . $listOfExhibitorsUrl .'">'. Translate(2573, $this->_language) .'</a></li>
                                <li><a ' . $hrefRel . '="'. $exhibitorAccountUrl .'" target="_blank">'. Translate(2567, $this->_language) .'</a></li>
                                <li><a ' . $hrefRel . '="'. $accountWithUsUrl .'">' . $labelManager->translate('FO_Layout_Footer_MySpace', $this->_language, $siteBean->getId()) . '</a></li>
                                <li><a ' . $hrefRel . '="'. $newsletterSubscriptionUrl .'">' .Translate(2575, $this->_language) .'</a></li>
                                <li>
                                    <a class="external" ' . $hrefRel . '="' . LibUrl::getJsUrl($faqUrl) . '">' . $labelManager->translate("Fo_Layout_Footer_Faq", $this->_language, $siteBean->getId()) . '</a>
                                </li>
                            </ul>
                            <div class="footer-top-item social" id="social-links">
                                <div decorator="cloakRender">
                                    <div class="data-cloak">
                                        <!-- Injection partial template categories -->
                                        {{>socialLinksTemplate}}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="footer-bottom">
                            <div class="logo-group inline-center">
                                <a ' . $hrefRel . '="' . $siteVe .'" target="_blank" class="footer-logos ve logo"></a>';

        foreach($sitesUrls as $siteName => $siteUrl) {
            $html .= '<a ' . $hrefRel . '="' . $siteUrl .'" target="_blank" class="footer-logos ' . $siteName . ' logo"></a>';
        }

        // Pour les portails AR et AG, l'affichage de la listes des revendeurs est inutile
        $siteAllowed = !in_array($siteBean->getName(), array(SiteEnum::AG, SiteEnum::AR));
        $htmlLienRevendeur = "";
        if (TRUE === $siteAllowed) {
            $htmlLienRevendeur = '- <a href="' .$lienListeRevendeur.'">' . $labelManager->translate('fo_global_link_directory', $this->_language, $siteBean->getId()) . ' </a>';
        }

        $html .= '</div>
                            <div class="infos inline-center">'
                                . '&copy; '.date("Y"). ' ' . Translate(1869, $this->_language).'
                                - <a ' . $hrefRel . '="'.$legalNoticesUrl.'">'.Translate(2581, $this->_language).' </a>
                                ' . $htmlLienRevendeur . '
                                - ' . $ipcLicence . '
                                - ' . '<div class="countries-list" id="countrieslist">
                                        <div decorator="cloakRender">
                                            <div class="data-cloak">
                                                <!-- Injection partial template categories -->
                                                {{>countriesTemplate}}
                                            </div>
                                        </div>
                                    </div>
                            </div>
                        </div>';

        return $html;
    }


    /**
     * @return string
     */
    protected function getHtmlFlagsLinks() {
        $currentUrlTool = Application::getCurrentUrlTool();
        $TrueContexte = $currentUrlTool->getKey();
        $html = '';
        $current = Application::getLanguage();
        foreach(Application::getAllLanguage() as $lang) {
            $url = $currentUrlTool->getFullUrl($currentUrlTool->getKey(),$currentUrlTool->getArgs(),$lang);
            if("standListOtherExhibition" == $TrueContexte){
                $url = str_replace($currentUrlTool->getExhibitionsRef($current), $currentUrlTool->getExhibitionsRef($lang), $url);
            }
            //$url = 'https://'.make_url_site($lang).Application::getServerValue('REQUEST_URI');
            $flagImg = LibUrl::getBaseUrl('img',$this->_language).'/layout/flag-'.strtolower($lang).'.gif';
            $img = '<img src="'.$flagImg.'" alt=""';
            if($lang == $current) {
                $img .= ' class="current"';
            }
            $img .= '/>';
            $html .= '<a rel="'.htmlentities(LibUrl::getJsUrl($url), ENT_COMPAT, PROJECT_CHARSET).'">'.$img.'</a>';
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

        $contextBean = WebContextManagerImpl::getContextBean();
        $vengCssFolder = 'css';
        if ('DEV' !== CONTEXT) {
            $vengCssFolder = 'css-minify';
        }
        $this->registerCssFile('/ve-commons-statics/build/' . $vengCssFolder . '/cookieBannerLegacy-' . $contextBean->getSiteBean()->getLabel() . '-' . strtolower($contextBean->getLanguage()) . '.css');

        $this->registerCssFile('/scripts/responsive/jquery.dlmenu.css');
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
        $this->registerScriptFile('/ve-commons-statics/build/' . $vengJsFolder . '/cookieBannerLegacy-' . $contextBean->getSiteBean()->getLabel() . '-' . strtolower($contextBean->getLanguage()) . '.js');

        $this->registerScriptFile('/scripts/responsive/jquery.dlmenu.js');
    }

    /**
     * On définit l'instance du ElementHeaderCountItem
     *
     * @desc pour éviter une fatal erreur avec la sorte de fabrique on instancie cet objet ici
     *
     * @param ElementHeaderCountItem $countItemsElement
     */
    public function setCountItemsElement(ElementHeaderCountItem $countItemsElement = null){
        if(null !== $countItemsElement) {
            $this->_countItemsElement = $countItemsElement;
        } else {
            if(null == $this->_language ) {
                $this->_language = Application::getLanguage();
            }
            $this->_countItemsElement = new ElementHeaderCountItem($this->_language);
        }
    }

    /**
     * Définit le lien des média sociaux à afficher
     *
     * @param array $liensMediaSociaux
     */
    public function setLiensMediaSociaux($liensMediaSociaux)
    {
        $this->_liensMediaSociaux = $liensMediaSociaux;
    }

}
?>
